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

                $cartItems = CartItem::where('user_id' , auth()->user()->id)->get();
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


    public function paymentSubmit(Request $request , PaymentService $paymentService){
       $request->validate([
        'payment_type' => 'required'
       ]);

       $order = Order::where('user_id' , Auth::user()->id)->where('order_status' , 0)->first();
       $cartItems = CartItem::where('user_id' , Auth::user()->id)->get();
       $cash_receiver = null;



       switch($request->payment_type){
        case 1 :
            $targetModel = OnlinePayment::class;
            $type = 0;
            break;case 2 :
                $targetModel = OfflinePayment::class;
                $type = 1;
            break;
            case 3 :
                $targetModel = CashPayment::class;
                $type = 2;
                $cash_receiver = $order->address->recipient_first_name ? $order->address->recipient_first_name . ' ' . $order->address->recipient_last_name : NULL;

            break;
                default : 
                redirect()->back()->withErrors(['error' => 'خطا']);
       }

       $paymented = $targetModel::create([
            
            'amount' => $order->order_final_amount,
            'user_id' => auth()->user()->id,
            'pay_date' => now(),
            'status' => 1,
            'cash_receiver' => $cash_receiver,
       ]);




       $payment = Payment::create([

            'amount' => $order->order_final_amount,
            'user_id' => auth()->user()->id,
            'pay_date' => now(),
            'type' => $type,
            'paymentable_id' => $paymented->id,
            'paymentable_type' => $targetModel,
            'status' => 1,
       
        ]);

       if($request->payment_type == 1)
       {
            return $paymentService->zarinPal($order->order_final_amount , $order , $paymented);
       }

        $order->update([
            'order_status' => 3,
        ]);

        foreach($cartItems as $cartItem){

$orderItem = OrderItem::where('product_id' , $cartItem->product_id)->first();
            
             $orderItem->update([
                'amazing_sale_id' => $cartItem->product->activeAmazingSales()->id ?? null,
                'amazing_sale_objrct'  => $cartItem->product->activeAmazingSales() ?? null,
                'amazing_sale_discount_amount'  => empty($cartItem->product->activeAmazingSales()) ? 0 : $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100),
                'final_product_price'  => empty($cartItem->product->activeAmazingSales()) ? $cartItem->cartItemProductPrice() : ($cartItem->cartItemProductPrice() - $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100)),
                'final_total_price'  =>  empty($cartItem->product->activeAmazingSales()) ? $cartItem->cartItemProductPrice() : ($cartItem->cartItemProductPrice() - $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100)) * ($cartItem->number),
            ]);
            
            $cartItem->delete();
        }

        return redirect()->route('customer.home')->with('alert-section-success' , 'سفارش شما با موفقیت ثبت شد');


    }

      public function  paymentCallback(Order $order , OnlinePayment $onlinePayment , PaymentService $paymentService){

        $amount = $onlinePayment->amount;
        $result = $paymentService->zarinPalVerify($amount , $onlinePayment);

        $cartItems = CartItem::where('user_id' , auth()->user()->id)->get();


        if($result['message'][0] == 'success'){
         $order->update([
            'order_status' => 3,
            'payment_status' => 1,
        ]);

        
        foreach($cartItems as $cartItem){
            $orderItem = OrderItem::where('product_id' , $cartItem->product_id)->first();
            
             $orderItem->update([
                'amazing_sale_id' => $cartItem->product->activeAmazingSales()->id ?? null,
                'amazing_sale_objrct'  => $cartItem->product->activeAmazingSales() ?? null,
                'amazing_sale_discount_amount'  => empty($cartItem->product->activeAmazingSales()) ? 0 : $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100),
                'final_product_price'  => empty($cartItem->product->activeAmazingSales()) ? $cartItem->cartItemProductPrice() : ($cartItem->cartItemProductPrice() - $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100)),
                'final_total_price'  =>  empty($cartItem->product->activeAmazingSales()) ? $cartItem->cartItemProductPrice() : ($cartItem->cartItemProductPrice() - $cartItem->cartItemProductPrice() * ($cartItem->product->activeAmazingSales()->percentage /100)) * ($cartItem->number),
            ]);

           
            
            $cartItem->delete();
        }

        }else{
            $order->update([
                'order_status' => 2,    
            ]);
        }


          
          if($result['message']){
            return redirect()->route('customer.home')->with('alert-section-' . $result['message'][0] , $result['message'][1]);
          }
  }
}
