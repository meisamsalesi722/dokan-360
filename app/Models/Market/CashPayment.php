<?php

namespace App\Models\Market;

use App\Models\Market\Payment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CashPayment extends Model
{
    use HasFactory ,SoftDeletes;

    protected $fillable = ['amount', 'user_id', 'cash_receiver', 'pay_date', 'status'];

    protected $table = "product_cash_payments";
    public function payments(){
        return $this->morphMany(Payment::class,"paymentable");
    }
}
