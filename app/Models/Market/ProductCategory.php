<?php

namespace App\Models\Market;

use App\Models\Market\Product;
use Illuminate\Database\Eloquent\Model;
use App\Models\Market\CategoryAttribute;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductCategory extends Model
{
    use HasFactory , SoftDeletes, Sluggable;

    protected $casts = [
        'image' => 'array',
    ];


    public function sluggable(): array{
        return[
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    protected $fillable = ['name' , 'description', 'slug' , 'image' ,'status' , 'tags', 'show_in_menu' , 'parent_id'];

    public function getRouteKeyName()
    {
        return 'slug';
    }


    public function parent(){
        return $this->BelongsTo($this,'parent_id')->with('parent');
    }
    public function children(){
        return $this->hasMany($this,'parent_id')->with('children');
    }
    public function products(){
        return $this->hasMany(Product::class , 'category_id');
    }

    public function attributes(){
        
        return $this->hasMany(CategoryAttribute::class , 'category_id');
        
    }

    public function imageUrl(?string $size = null): string
    {
        $image = $this->image;
        if (! is_array($image)) {
            return asset('customer-assets/images/product-placeholder.svg');
        }
        $size = $size ?: ($image['currentImage'] ?? 'medium');
        $path = $image['indexArray'][$size] ?? null;

        return asset($path ?: 'customer-assets/images/product-placeholder.svg');
    }
        
}
