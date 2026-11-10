<?php

namespace App\Models\Market;

use App\Models\Market\Adress;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'province_id'];

    public function addresses(){
        return $this->hasMany(Adress::class);
    }
}
