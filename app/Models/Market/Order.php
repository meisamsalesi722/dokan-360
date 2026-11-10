<?php

namespace App\Models\Market;

use App\Models\User;
use App\Models\Market\Adress;
use App\Models\Market\Payment;
use App\Models\Market\Delivery;
use App\Models\Market\OrderItem;
use App\Models\Market\CommonDiscount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'user_id', 'adress_id', 'adress_object', 'payment_id', 'payment_object', 'payment_type',
        'payment_status', 'delivery_id', 'delivery_object', 'delivery_amount', 'delivery_status',
        'delivery_date', 'original_price', 'order_final_amount', 'order_discount_amount', 'copan_id',
        'copan_object', 'order_copan_discount_amount', 'common_discount_id', 'common_discount_object',
        'order_common_discount_amount', 'order_total_products_discount_amount', 'order_status',
    ];
     
    public function  payment(){
        return $this->belongsTo(Payment::class);
    }

    public function delivery(){
        return $this->belongsTo(Delivery::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function address(){
        return $this->belongsTo(Adress::class , 'adress_id');
    }

    //  public function addresss(){
    //     return $this->hasOne(Adress::class , 'address_id');
    // }
    public function copan(){
        return $this->belongsTo(Copan::class);
    }
    public function commonDiscount(){
        return $this->belongsTo(CommonDiscount::class);
    }
    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }

    public function getPaymentStatusValueAttribute(){
        switch($this->payment_status){
            case 0 :
                $result = 'پرداخت نشده';
                break;
            case 1 :
                $result = 'پرداخت شده';
                break;
            case 2 :
                $result = 'باطل شده';
                break;
           default:
           $result = 'برگشت داده شده';

        }
        return $result;
    }
    public function getPaymentTypeValueAttribute(){
        switch($this->payment_type){
            case 0 :
                $result = 'انلاین';
                break;
            case 1 :
                $result = 'افلاین';
                break;
            default :
                $result = 'پرداخت در محل';
                break;

        }
        return $result;
    }
    public function getDeliveryStatusValueAttribute(){
        switch($this->delivery_status){
            case 0 :
                $result = 'ارسال نشده';
                break;
            case 1 :
                $result = 'درحال ارسال';
                break;
            case 2 :
                $result = 'ارسال شده';
                break;
            default :
                $result = 'تحویل شده';
                break;
        }
        return $result;
    }
    public function getOrderStatusValueAttribute(){
        switch($this->order_status){
            case 0 :
                $result = 'بررسی نشده';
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
        return $result;
    }
}
