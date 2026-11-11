<?php

namespace Tests\Concerns;

use App\Models\Market\Brand;
use App\Models\Market\Product;
use App\Models\Market\ProductCategory;

trait CreatesProducts
{
    protected function imagePayload(): array
    {
        return [
            'indexArray' => [
                'original' => 'customer-assets/images/products/test.png',
                'large' => 'customer-assets/images/products/test.png',
                'medium' => 'customer-assets/images/products/test.png',
                'small' => 'customer-assets/images/products/test.png',
            ],
            'currentImage' => 'medium',
            'directory' => 'customer-assets/images/products',
        ];
    }

    protected function createProduct(array $overrides = []): Product
    {
        $category = ProductCategory::firstOrCreate(
            ['slug' => 'test-category'],
            [
                'name' => 'Test Category',
                'description' => 'Test category description',
                'status' => 1,
                'tags' => 'test',
                'show_in_menu' => 1,
            ]
        );

        $brand = Brand::firstOrCreate(
            ['slug' => 'test-brand'],
            [
                'persian_name' => 'Test Brand',
                'original_name' => 'Test Brand',
                'logo' => $this->imagePayload(),
                'status' => 1,
                'tags' => 'test',
            ]
        );

        return Product::create(array_merge([
            'name' => 'Test Product',
            'introduction' => 'Test product introduction',
            'slug' => 'test-product',
            'image' => $this->imagePayload(),
            'veight' => 1,
            'length' => 1,
            'width' => 1,
            'height' => 1,
            'price' => 1000000,
            'status' => 1,
            'marketable' => 1,
            'sold_number' => 0,
            'frozen_number' => 0,
            'marketable_number' => 10,
            'tags' => 'test',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'published_at' => now(),
        ], $overrides));
    }
}
