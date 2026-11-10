<?php

namespace App\Models\Market;

use App\Models\Market\CategoryValue;
use Illuminate\Database\Eloquent\Model;
use App\Models\Market\CategoryAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItemSelectedAttribute extends Model
{
    use HasFactory;

    protected $fillable = ['order_item_id', 'category_attribute_id', 'category_value_id', 'value'];

    public function categoryAttribute(){
        return $this->belongsTo(CategoryAttribute::class);
    }
    public function categoryAttributeValue(){
        return $this->belongsTo(CategoryValue::class , 'category_value_id');
    }
}
