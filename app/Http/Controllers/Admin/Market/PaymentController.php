<?php

namespace App\Http\Controllers\Admin\Market;

use Illuminate\Http\Request;
use App\Models\Market\Payment;
use App\Models\Market\Product;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    public function index(){
        $payments = Payment::all();
        return view('admin.market.payment.index' , compact('payments'));
    }

    public function online(){
        $payments = Payment::where('type','0')->where('paymentable_type' , 'App\Models\Market\OnlinePayment')->get();
        return view('admin.market.payment.index' , compact('payments'));
    }

    public function offline(){
        $payments = Payment::where('type','1')->where('paymentable_type' , 'App\Models\Market\OfflinePayment')->get();
        return view('admin.market.payment.index' , compact('payments'));
    }

    public function cash(){
        $payments = Payment::where('type','2')->where('paymentable_type' , 'App\Models\Market\CashPayment')->get();
        return view('admin.market.payment.index' , compact('payments'));
    }

    public function canceled(Payment $payment){
        $payment->status = 2;
        $payment->save();
        return redirect()->back()->with('swal-success','تغییر شما با موفقیت انجام شد');
    }
    public function returned(Payment $payment){
        $payment->status = 3;
        $payment->save();
        return redirect()->back()->with('swal-success','تغییر شما با موفقیت انجام شد');
    }
    public function Payed(Payment $payment){
        $payment->status = 1;
        $payment->save();
        return redirect()->back()->with('swal-success','تغییر شما با موفقیت انجام شد');
    }
    public function notPayed(Payment $payment){
        $payment->status = 0;
        $payment->save();
        return redirect()->back()->with('swal-success','تغییر شما با موفقیت انجام شد');
    }

    public function show(Payment $payment){
        return view('admin.market.payment.show', compact('payment'));
    }

}