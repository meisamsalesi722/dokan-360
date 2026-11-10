<?php

namespace App\Models\Market;

use App\Models\User;
use App\Models\Market\City;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Adress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'province_id', 'city_id', 'postal_code', 'adress', 'no', 'unit',
        'recipient_first_name', 'recipient_last_name', 'mobile', 'status',
    ];

    public function city(){
        return $this->belongsTo(City::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    

}
