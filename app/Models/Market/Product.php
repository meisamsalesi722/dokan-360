<?php

namespace App\Models\Market;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Market\Brand;
use App\Models\Market\Compare;
use App\Models\Market\Gallery;
use App\Models\Market\OrderItem;
use App\Models\Market\ProductMeta;
use App\Models\Market\ProductColor;
use App\Models\Market\ProductCategory;
use Illuminate\Database\Eloquent\Model;
use Nagy\LaravelRating\Traits\Rateable;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory , SoftDeletes, Sluggable , Rateable;

    protected $casts = [
        'image' => 'array',
    ];

    public function getImageAttribute($value)
    {
        $decoded = is_string($value) ? json_decode($value, true) : null;

        if (is_array($decoded)) {
            return $decoded;
        }

        // Older rows stored a single public path instead of the panel index array.
        if (is_string($value) && $value !== '') {
            return [
                'indexArray' => ['large' => $value, 'medium' => $value, 'small' => $value],
                'currentImage' => 'medium',
            ];
        }

        return $value;
    }

    public function sluggable(): array{
        return[
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    protected $fillable = ['name' , 'introduction', 'slug' , 'image' ,'status' , 'tags', 'veight' , 'length', 'width', 'height', 'price', 'marketable', 'sold_number', 'frozen_number', 'marketable_number', 'brand_id', 'category_id', 'published_at'];

    
    public function availableStock(): int
    {
        return max(0, (int) $this->marketable_number - (int) $this->frozen_number);
    }

    public function imageUrl(?string $size = null): string
    {
        $image = $this->image;

        if (! is_array($image)) {
            return asset('customer-assets/images/product-placeholder.svg');
        }

        $size = $size ?: ($image['currentImage'] ?? 'medium');
        $path = $image['indexArray'][$size] ?? $image['indexArray']['medium'] ?? null;

        return asset($path ?: 'customer-assets/images/product-placeholder.svg');
    }

    public function category(){
        return $this->BelongsTo(ProductCategory::class);
    }
    public function brand(){
        return $this->BelongsTo(Brand::class);
    }

    public function metas(){
        return $this->hasMany(ProductMeta::class);
    }

    public function colors(){
        return $this->hasMany(ProductColor::class);
    }

    public function images(){
        return $this->hasMany(Gallery::class);
    }

    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }

    public function comments(){
        return $this->morphMany('App\Models\Content\Comment', 'commentable');
    }

    public function guarantees(){
        return $this->hasMany(Guarantee::class);
    }

    public function amazingSales(){
        return $this->hasMany(AmazingSale::class);
    }

    public function activeAmazingSales(){
        return $this->amazingSales()->where('start_date' , '<' , Carbon::now())->where('end_date' , '>' , Carbon::now())->first();
    }

    public function values(){
        return $this->hasMany(CategoryValue::class);
    }

    public function activeComments(){
        return $this->comments()->where('approved' , 1)->where('parent_id' , null)->get();
    }

    public function approvedComments(){
        return $this->morphMany('App\Models\Content\Comment', 'commentable')
            ->where('approved', 1)
            ->whereNull('parent_id');
    }

    public function users(){
        return $this->belongsToMany(User::class);
    }

    public function compares(){
       return $this->belongsToMany(Compare::class );
    }

}
