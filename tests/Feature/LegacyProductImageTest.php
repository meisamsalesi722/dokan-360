<?php

namespace Tests\Feature;

use App\Models\Market\Product;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LegacyProductImageTest extends TestCase
{
    public function test_legacy_string_image_is_normalized_to_the_panel_index_structure()
    {
        $categoryId = DB::table('product_categories')->insertGetId([
            'name' => 'دسته قدیمی',
            'description' => 'دسته تست',
            'slug' => 'legacy-category',
            'status' => 1,
            'show_in_menu' => 1,
            'tags' => 'legacy',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $brandId = DB::table('brands')->insertGetId([
            'persian_name' => 'برند قدیمی',
            'original_name' => 'LegacyBrand',
            'slug' => 'legacy-brand',
            'logo' => 'brands/legacy.png',
            'status' => 1,
            'tags' => 'legacy',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'name' => 'محصول قدیمی',
            'introduction' => 'توضیح تست',
            'slug' => 'legacy-product',
            'image' => 'products/legacy.jpg',
            'veight' => 1,
            'length' => 1,
            'width' => 1,
            'height' => 1,
            'status' => 1,
            'marketable' => 1,
            'price' => 1000,
            'tags' => 'legacy',
            'brand_id' => $brandId,
            'category_id' => $categoryId,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $product = Product::where('slug', 'legacy-product')->firstOrFail();

        $this->assertSame('products/legacy.jpg', $product->image['indexArray']['medium']);
        $this->assertSame('products/legacy.jpg', $product->image['indexArray']['large']);
        $this->assertSame('medium', $product->image['currentImage']);

        $this->get('/product/legacy-product')
            ->assertOk()
            ->assertSee('products/legacy.jpg');
    }
}
