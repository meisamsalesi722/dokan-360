<?php

namespace Tests\Feature;

use App\Models\Market\Brand;
use App\Models\Market\Gallery;
use App\Models\Market\ProductCategory;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class MediaCleanupTest extends TestCase
{
    use CreatesProducts;

    private string $testingRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testingRoot = 'images/testing-cleanup-' . uniqid();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path($this->testingRoot));

        parent::tearDown();
    }

    public function test_deleting_a_category_removes_its_image_directory()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $image = $this->createImagePayload('category');

        $category = ProductCategory::create([
            'name' => 'دسته تست',
            'description' => 'توضیحات دسته تست',
            'image' => $image,
            'status' => 1,
            'tags' => 'test',
            'show_in_menu' => 1,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.market.category.destroy', $category))
            ->assertRedirect(route('admin.market.category.index'));

        $this->assertSoftDeleted('product_categories', ['id' => $category->id]);
        $this->assertDirectoryDoesNotExist(public_path($image['directory']));
    }

    public function test_deleting_a_product_removes_its_main_image_and_gallery_directories()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $mainImage = $this->createImagePayload('product');
        $galleryImage = $this->createImagePayload('gallery');

        $product = $this->createProduct([
            'name' => 'محصول تست',
            'slug' => 'test-product-cleanup',
            'image' => $mainImage,
        ]);

        $gallery = Gallery::create([
            'image' => $galleryImage,
            'product_id' => $product->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.market.product.destroy', $product))
            ->assertRedirect(route('admin.market.product.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertSoftDeleted('product_images', ['id' => $gallery->id]);
        $this->assertDirectoryDoesNotExist(public_path($mainImage['directory']));
        $this->assertDirectoryDoesNotExist(public_path($galleryImage['directory']));
    }

    public function test_deleting_a_brand_removes_its_logo_directory()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $logo = $this->createImagePayload('brand');

        $brand = Brand::create([
            'persian_name' => 'برند تست',
            'original_name' => 'Test Brand Cleanup',
            'logo' => $logo,
            'status' => 1,
            'tags' => 'test',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.market.brand.destroy', $brand))
            ->assertRedirect(route('admin.market.brand.index'));

        $this->assertSoftDeleted('brands', ['id' => $brand->id]);
        $this->assertDirectoryDoesNotExist(public_path($logo['directory']));
    }

    public function test_deleting_a_gallery_image_removes_its_directory()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $galleryImage = $this->createImagePayload('gallery-image');

        $product = $this->createProduct([
            'name' => 'محصول گالری تست',
            'slug' => 'test-product-gallery-cleanup',
        ]);

        $gallery = Gallery::create([
            'image' => $galleryImage,
            'product_id' => $product->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.market.gallery.destroy', [$product, $gallery]))
            ->assertRedirect(route('admin.market.gallery.index', $product->id));

        $this->assertSoftDeleted('product_images', ['id' => $gallery->id]);
        $this->assertDirectoryDoesNotExist(public_path($galleryImage['directory']));
    }

    private function createImagePayload(string $folder): array
    {
        $directory = $this->testingRoot . '/' . $folder;
        $file = $directory . '/large.png';

        File::ensureDirectoryExists(public_path($directory));
        File::put(public_path($file), 'placeholder');

        return [
            'indexArray' => ['large' => $file],
            'directory' => $directory,
            'currentImage' => 'large',
        ];
    }
}
