<?php

namespace App\Models\Market;

use App\Models\Market\CategoryValue;
use App\Models\Market\ProductCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\admin\content\CategoryController;

class CategoryAttribute extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = ['name' , 'type' , 'unit' , 'category_id'];


    public function category(){
        return $this->belongsTo(ProductCategory::class , 'category_id');
    }

    public function values(){
        return $this->hasMany(CategoryValue::class);
    }
}
