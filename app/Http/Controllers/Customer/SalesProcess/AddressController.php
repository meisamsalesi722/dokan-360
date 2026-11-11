<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use App\Models\Province;
use App\Models\Market\Order;
use App\Models\Market\Adress;
use App\Models\Market\Product;
use App\Models\Market\CartItem;
use App\Models\Market\Delivery;
use App\Models\Market\OrderItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Market\CommonDiscount;
use RuntimeException;
use App\Http\Requests\Customer\SalesProcess\StoreAddressRequest;
use App\Http\Requests\Customer\SalesProcess\UpdateAddressRequest;
use App\Http\Requests\Customer\SalesProcess\ChoosAddressAndDeliveryRequest;

class AddressController extends Controller
{
    public function addressAndDelivery(){
        $user = Auth::user();
        
        if(empty(CartItem::where('user_id' , $user->id)->count())){
            return redirect()->route('customer.sales-process.cart');
        }
        $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();
        $deliveryMethods = Delivery::where('status' , 1)->get();
        
        $provinces = Province::all();
        
        return view('customer.sales-process.address-and-delivery' , compact('cartItems' ,'provinces' , 'deliveryMethods'));
    }
    
    public function getCities(Province $province){
        
        $cities = $province->cities;
        if($cities != null){
            return response()->json(['status' => true, 'cities' => $cities]);
        }else{
            return response()->json(['status' => false, null]);

        }
        
    }
    
    public function addAddress(StoreAddressRequest $request)
    {
        $inputs = $request->validated();

        Adress::create([
            'user_id' => auth()->id(),
            'province_id' => $inputs['province_id'],
            'city_id' => $inputs['city_id'],
            'adress' => $inputs['address'],
            'postal_code' => convertPersianToEnglish(convertArabicToEnglish($inputs['postal_code'])),
            'no' => $inputs['no'],
            'unit' => $inputs['unit'],
            'recipient_first_name' => $inputs['recipient_first_name'] ?? null,
            'recipient_last_name' => $inputs['recipient_last_name'] ?? null,
            'mobile' => $inputs['mobile'] ?? null,
        ]);

        return redirect()->back();
    }

    public function updateAddress(Adress $adress, UpdateAddressRequest $request)
    {
        if ((int) $adress->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $inputs = $request->validated();

        $adress->update([
            'province_id' => $inputs['province_id'],
            'city_id' => $inputs['city_id'],
            'adress' => $inputs['address'],
            'postal_code' => convertPersianToEnglish(convertArabicToEnglish($inputs['postal_code'])),
            'no' => $inputs['no'],
            'unit' => $inputs['unit'],
            'recipient_first_name' => $inputs['recipient_first_name'] ?? null,
            'recipient_last_name' => $inputs['recipient_last_name'] ?? null,
            'mobile' => $inputs['mobile'] ?? null,
        ]);

        return redirect()->back();
    }

    public function chooseAddressAndDelivery(ChoosAddressAndDeliveryRequest $request)
    {
        $user = auth()->user();
        $address = Adress::where('id', $request->validated('address_id'))
            ->where('user_id', $user->id)
            ->firstOrFail();
        $delivery = Delivery::where('id', $request->validated('delivery_id'))->firstOrFail();
        $delivery_amount = $delivery->amount;

        $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.sales-process.cart');
        }

        try {
            DB::transaction(function () use ($user, $address, $delivery, $delivery_amount, $cartItems) {
                $products = Product::whereIn('id', $cartItems->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cartItems as $cartItem) {
                    $product = $products->get($cartItem->product_id);

                    if (! $product || ! $product->marketable || $cartItem->number > $product->availableStock()) {
                        throw new RuntimeException('insufficient_stock');
                    }
                }

                $totalFinalPrice = 0;
                $totalFinalDiscountPriceWithNumbers = 0;

                foreach ($cartItems as $cartItem) {
                    $totalFinalPrice += $cartItem->cartItemFinalPrice();
                    $totalFinalDiscountPriceWithNumbers += $cartItem->cartItemFinalDiscount();
                }

                $commonDiscount = CommonDiscount::where([['status', 1], ['start_date', '<', now()], ['end_date', '>', now()]])->first();
                $commonPercentageDiscountAmount = 0;

                if ($commonDiscount && $totalFinalPrice >= $commonDiscount->minimal_order_amount) {
                    $commonPercentageDiscountAmount = $totalFinalPrice * ($commonDiscount->percentage / 100);
                    if ($commonPercentageDiscountAmount > $commonDiscount->discount_ceiling) {
                        $commonPercentageDiscountAmount = $commonDiscount->discount_ceiling;
                    }

                    $totalFinalPrice -= $commonPercentageDiscountAmount;
                }

                $order = Order::updateOrCreate(
                    ['user_id' => $user->id, 'order_status' => 0],
                    [
                        'adress_id' => $address->id,
                        'payment_status' => 0,
                        'delivery_id' => $delivery->id,
                        'delivery_amount' => $delivery_amount,
                        'delivery_status' => 0,
                        'copan_id' => null,
                        'order_copan_discount_amount' => 0,
                        'common_discount_id' => $commonDiscount?->id,
                        'order_final_amount' => $totalFinalPrice + $delivery_amount,
                        'original_price' => $totalFinalPrice + $delivery_amount,
                        'order_discount_amount' => $totalFinalDiscountPriceWithNumbers,
                        'order_common_discount_amount' => $commonPercentageDiscountAmount,
                        'order_total_products_discount_amount' => $commonPercentageDiscountAmount + $totalFinalDiscountPriceWithNumbers,
                    ]
                );

                foreach ($cartItems as $cartItem) {
                    OrderItem::updateOrCreate(
                        [
                            'order_id' => $order->id,
                            'product_id' => $cartItem->product_id,
                            'color_id' => $cartItem->color_id,
                            'guarantee_id' => $cartItem->guarantee_id,
                        ],
                        [
                            'number' => $cartItem->number,
                            'prodcut' => json_encode($cartItem->product),
                            'amazing_sale_objrct' => json_encode(null),
                        ]
                    );
                }
            });
        } catch (RuntimeException $exception) {
            return redirect()->route('customer.sales-process.cart')
                ->with('alert-section-error', 'موجودی برخی از محصولات سبد خرید کافی نیست');
        }

        return redirect()->route('customer.sales-process.payment');
    }
}
