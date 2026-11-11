<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = ['image' , 'product_id'];

    protected $table = 'product_images';

    protected $casts = [
        'image'=> 'array',
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function imageUrl(): string
    {
        $image = $this->image;

        if (! is_array($image)) {
            return asset($image ?: 'customer-assets/images/product-placeholder.svg');
        }

        $size = $image['currentImage'] ?? 'medium';
        $path = $image['indexArray'][$size] ?? $image['indexArray']['medium'] ?? null;

        return asset($path ?: 'customer-assets/images/product-placeholder.svg');
    }

}
