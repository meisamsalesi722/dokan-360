<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use App\Models\Province;
use App\Models\Market\Order;
use Illuminate\Http\Request;
use App\Models\Market\Adress;
use App\Models\Market\CartItem;
use App\Models\Market\Delivery;
use App\Models\Market\OrderItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Market\CommonDiscount;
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
        $cartItems = CartItem::where('user_id' , auth()->user()->id)->get();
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
    
    public function addAddress(StoreAddressRequest $request){


        $inputs = $request->all();
        $inputs['user_id'] = auth()->user()->id;
        $inputs['postal_code'] = convertArabicToEnglish($request->postal_cod);
        $inputs['postal_code'] = convertPersianToEnglish($inputs['postal_code']);
        $address = Adress::create($inputs);

        return redirect()->back();

    }

    public function updateAddress( Adress $adress , UpdateAddressRequest $request ){


        $inputs = $request->all();
        $inputs['user_id'] = auth()->user()->id;
        $inputs['postal_cod'] = convertArabicToEnglish($request->postal_cod);
        $inputs['postal_cod'] = convertPersianToEnglish( $inputs['postal_cod']);
        $address = $adress->update($inputs);

        return redirect()->back();



    }

    public function chooseAddressAndDelivery( ChoosAddressAndDeliveryRequest $request){
        $user = auth()->user();
        $inputs = $request->all();

        //calc price 
        $cartItems = CartItem::where('user_id' , $user->id)->get();
        $delivery = Delivery::where('id' , $request->delivery_id)->first();
        $delivery_amount = $delivery->amount;

        $totalProductPrice = 0;
        $totalDiscount = 0 ;
        $totalFinalPrice = 0;
        $totalFinalDiscountPriceWithNumbers = 0;


        foreach($cartItems as $cartItem){
            $totalProductPrice += $cartItem->cartItemProductPrice();
            $totalDiscount += $cartItem->cartItemProductDiscount();
            $totalFinalPrice += $cartItem->cartItemFinalPrice();
            $totalFinalDiscountPriceWithNumbers += $cartItem->cartItemFinalDiscount();
        }

        //common discount

        $commonDiscount = CommonDiscount::where([['status' , 1 ] , ['start_date' , '<' , now() ] , ['end_date' , '>' , now()]])->first();
        if($commonDiscount){
        $inputs['common_discountt_id'] = $commonDiscount->id;

            $commonPercentageDiscountAmount = $totalFinalPrice * ($commonDiscount->percentage /100);
            if($commonPercentageDiscountAmount > $commonDiscount->discount_ceiling){
                $commonPercentageDiscountAmount = $commonDiscount->discount_ceiling;
            }
            if($commonDiscount != null && $totalFinalPrice >= $commonDiscount->minimal_order_amount){

                $totalFinalPrice = $totalFinalPrice - $commonPercentageDiscountAmount; 

            }
        }else{
            $commonPercentageDiscountAmount = null;
        }


            

        $inputs['order_copan_discount_amount'] = 0;
        $inputs['copan_id'] = null;
        $inputs['user_id'] = $user->id;
        $inputs['order_status'] = 0;
        $inputs['delivery_amount'] = $delivery_amount;
        $inputs['order_final_amount'] = $totalFinalPrice + $inputs['delivery_amount'];
        $inputs['original_price'] = $totalFinalPrice + $inputs['delivery_amount'];
        $inputs['order_discount_amount'] = $totalFinalDiscountPriceWithNumbers;
        $inputs['order_common_discount_amount'] = $commonPercentageDiscountAmount;
        $inputs['order_total_products_discount_amount'] = $inputs['order_common_discount_amount'] + $inputs['order_discount_amount'];
        $order = Order::updateOrCreate(
            ['user_id' => $user->id , 'order_status' => 0 ],
            $inputs
        );

        foreach($cartItems as $cartItem){
             OrderItem::create([
                 'number'  => $cartItem->number,
                'prodcut' => $cartItem->product,
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'guarantee_id'  => $cartItem->guarantee_id ,
                'color_id'  => $cartItem->color_id,
            ]);
        }

        return redirect()->route('customer.sales-process.payment');
    }
}
