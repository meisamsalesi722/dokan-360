<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OnlinePayment extends Model
{
    use HasFactory ,SoftDeletes;

    protected $fillable = [
        'amount', 'user_id', 'gateway', 'transaction_id',
        'bank_first_responce', 'bank_second_responce', 'status',
    ];


    protected $table = "product_online_payments";
    public function payments(){
        return $this->morphMany(Payment::class,"paymentable");
    }
    
}
