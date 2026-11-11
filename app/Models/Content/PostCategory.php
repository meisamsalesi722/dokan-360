<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
class PostCategory extends Model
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

    
    protected $fillable = ['name' , 'description', 'slug' , 'image' ,'status' , 'tags'];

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
