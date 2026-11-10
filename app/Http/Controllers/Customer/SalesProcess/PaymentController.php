<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use App\Models\Market\Copan;
use App\Models\Market\Order;
use Illuminate\Http\Request;
use App\Models\Market\Payment;
use App\Models\Market\CartItem;
use App\Models\Market\OrderItem;
use App\Models\Market\CashPayment;
use App\Http\Controllers\Controller;
use App\Models\Market\OnlinePayment;
use Illuminate\Support\Facades\Auth;
use App\Models\Market\OfflinePayment;
use App\Http\Services\Payment\PaymentService;

class PaymentController extends Controller
{
    public function payment(){

                $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();
                        $order = Order::where('user_id' , Auth::user()->id)->where('order_status' , 0)->first();



        return view('customer.sales-process.payment' , compact('cartItems' , 'order')); 

    }


    public function copan(Request $request){
        $request->validate([
            'copan' => 'required',
        ]);

        
        $copan = Copan::where([ ['code' , $request->copan] , ['status' , 1 ] ,['type' , 0] , ['start_date' , '<' , now() ] , ['end_date' , '>' , now()]])->first();
        
        if($copan != null){
            
            if($copan->user_id != null){
                $copan = Copan::where([ ['code' , $request->copan] , ['status' , 1 ] , ['start_date' , '<' , now() ] , ['end_date' , '>' , now()], ['user_id' , auth()->user()->id ]])->first();
                if($copan == null){
                    return redirect()->back()->withErrors(['copan' => ['کد وارد شده معتبر نمیباشد']]);
                }
                
            }
        

        $order = Order::where('user_id' , Auth::user()->id)->where('order_status' , 0)->first();

        if($order){
            
            if($copan->amount_type == 0){
                $copanDiscountAmount = $order->original_price  * ($copan->amount / 100 );
                if($copanDiscountAmount > $copan->discount_ceiling){
                    $copanDiscountAmount = $copan->discount_ceiling;

                }
                
                
            }else{
                $copanDiscountAmount = $copan->amount;
                
                }

                $finalAmount = $order->original_price - $copanDiscountAmount;
                $finalDiscount = $order->order_total_products_discount_amount - $order->order_copan_discount_amount + $copanDiscountAmount;

                

                $order->update([
                    'copan_id' => $copan->id,
                    'order_final_amount' => $finalAmount,
                    'order_copan_discount_amount' => $copanDiscountAmount,
                    'order_total_products_discount_amount' => $finalDiscount

                ]);

                return redirect()->back()->with('alert-section-success' , 'کد تخفیف شما با موفقیت اعمال شد');
        }else{
                return redirect()->back()->withErrors(['copan' => ['کد وارد شده نامعتبر است']]);

        }
        } else{
            return redirect()->back()->withErrors(['copan' => ['کد وارد شده نا معتبر است']]);
            
        }

    }


    public function paymentSubmit(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'payment_type' => 'required|in:1,2,3',
        ]);

        $userId = auth()->id();
        $order = Order::where('user_id', $userId)->where('order_status', 0)->first();

        if (! $order) {
            return redirect()->route('customer.sales-process.cart')->withErrors(['error' => 'سبد خرید یا سفارش فعالی یافت نشد']);
        }

        $cartItems = CartItem::with('product')->where('user_id', $userId)->get();
        $cashReceiver = null;

        switch ((int) $request->payment_type) {
            case 1:
                $targetModel = OnlinePayment::class;
                $type = 0;
                break;
            case 2:
                $targetModel = OfflinePayment::class;
                $type = 1;
                break;
            default:
                $targetModel = CashPayment::class;
                $type = 2;
                $address = $order->address;
                if ($address) {
                    $cashReceiver = trim(($address->recipient_first_name ?? '') . ' ' . ($address->recipient_last_name ?? ''));
                    $cashReceiver = $cashReceiver === '' ? null : $cashReceiver;
                }
                break;
        }

        $paymentableInputs = [
            'amount' => $order->order_final_amount,
            'user_id' => $userId,
            'status' => 1,
        ];

        if ($type !== 0) {
            $paymentableInputs['pay_date'] = now();
        }

        if ($type === 2) {
            $paymentableInputs['cash_receiver'] = $cashReceiver;
        }

        $paymented = $targetModel::create($paymentableInputs);

        $payment = Payment::create([
            'amount' => $order->order_final_amount,
            'user_id' => $userId,
            'type' => $type,
            'paymentable_id' => $paymented->id,
            'paymentable_type' => $targetModel,
            'status' => 1,
        ]);

        $order->update([
            'payment_id' => $payment->id,
            'payment_type' => $type,
        ]);

        if ($type === 0) {
            return $paymentService->zarinPal($order->order_final_amount, $order, $paymented);
        }

        $order->update([
            'order_status' => 3,
        ]);

        $this->finalizeOrder($order, $cartItems);

        return redirect()->route('customer.home')->with('alert-section-success', 'سفارش شما با موفقیت ثبت شد');
    }

    public function paymentCallback(Request $request, Order $order, OnlinePayment $onlinePayment, PaymentService $paymentService)
    {
        if ((int) $order->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $payment = Payment::where('paymentable_id', $onlinePayment->id)
            ->where('paymentable_type', OnlinePayment::class)
            ->where('user_id', auth()->id())
            ->first();

        if (! $payment || (int) $order->payment_id !== (int) $payment->id) {
            abort(403);
        }

        if (number_format((float) $order->order_final_amount, 3, '.', '') !== number_format((float) $onlinePayment->amount, 3, '.', '')) {
            abort(403);
        }

        if ((int) $order->payment_status === 1) {
            return redirect()->route('customer.home')->with('alert-section-success', 'این سفارش قبلاً پرداخت شده است');
        }

        $result = $paymentService->zarinPalVerify($onlinePayment->amount, $onlinePayment, $request->query('Authority'));

        if ($result['message'][0] === 'success') {
            $order->update([
                'order_status' => 3,
                'payment_status' => 1,
            ]);

            $this->finalizeOrder($order, CartItem::with('product')->where('user_id', auth()->id())->get());
        } else {
            $order->update([
                'order_status' => 2,
            ]);
        }

        return redirect()->route('customer.home')->with('alert-section-' . $result['message'][0], $result['message'][1]);
    }

    private function finalizeOrder(Order $order, $cartItems): void
    {
        foreach ($cartItems as $cartItem) {
            $amazingSale = $cartItem->product?->activeAmazingSales();
            $unitPrice = $cartItem->cartItemProductPrice();
            $discountAmount = $amazingSale ? $unitPrice * ($amazingSale->percentage / 100) : 0;
            $finalUnitPrice = $unitPrice - $discountAmount;

            $orderItem = OrderItem::where('order_id', $order->id)
                ->where('product_id', $cartItem->product_id)
                ->where('color_id', $cartItem->color_id)
                ->where('guarantee_id', $cartItem->guarantee_id)
                ->first();

            if ($orderItem) {
                $orderItem->update([
                    'amazing_sale_id' => $amazingSale->id ?? null,
                    'amazing_sale_objrct' => $amazingSale ? json_encode($amazingSale) : null,
                    'amazing_sale_discount_amount' => $discountAmount * $cartItem->number,
                    'final_product_price' => $finalUnitPrice,
                    'final_total_price' => $finalUnitPrice * $cartItem->number,
                ]);
            }

            $cartItem->delete();
        }
    }
}
