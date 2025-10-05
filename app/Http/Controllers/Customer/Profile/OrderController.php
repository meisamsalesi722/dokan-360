<?php

namespace App\Http\Controllers\Customer\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(){

        

        if(isset(request()->type)){
            $orders = auth()->user()->orders()->where('order_status' , request()->type)->orderBy('id' , 'desc')->get();

            switch(request()->type){
            case 0 :
                $result = 'پرداخت نشده';
                break;
            case 1 :
                $result = 'در انتظار تایید';
                break;
            case 2 :
                $result = 'تایید نشده';
                break;
            case 4 :
                $result = 'باطل شده';
                break;
            case 5 :
                $result = 'مرجوع شده';
                break;
            default :
                $result = 'تایید شده';
                break;

        }
        

        }else{

            $orders = auth()->user()->orders()->orderBy('id' , 'desc')->get();
            $result = 'همه';
        }


        return view('customer.profile.orders' , compact('orders' , 'result'));
    }
}
