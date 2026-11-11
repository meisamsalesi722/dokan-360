<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Brand extends Model
{
    use HasFactory , SoftDeletes, Sluggable;

    protected $casts = [
        'logo' => 'array',
    ];


    public function sluggable(): array{
        return[
            'slug' => [
                'source' => 'original_name'
            ]
        ];
    }

    protected $fillable = ['persian_name' , 'original_name', 'slug' , 'logo' ,'status' , 'tags'];

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function logoUrl(): string
    {
        $logo = $this->logo;

        if (! is_array($logo)) {
            return asset($logo ?: 'customer-assets/images/product-placeholder.svg');
        }

        $size = $logo['currentImage'] ?? 'medium';
        $path = $logo['indexArray'][$size] ?? $logo['indexArray']['medium'] ?? null;

        return asset($path ?: 'customer-assets/images/product-placeholder.svg');
    }

    public function displayName(): string
    {
        return $this->persian_name ?: $this->original_name ?: '';
    }
}
