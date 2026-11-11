<?php

namespace Tests\Feature;

use App\Models\Market\Brand;
use App\Models\Market\Gallery;
use App\Models\Market\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogImportTest extends TestCase
{
    private string $sourceDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sourceDirectory = 'storage/framework/testing/catalog-import-' . uniqid();
    }

    protected function tearDown(): void
    {
        foreach (Brand::withTrashed()->get() as $brand) {
            if (is_array($brand->logo) && isset($brand->logo['directory'])) {
                $this->deleteDirectory($brand->logo['directory']);
            }
        }

        foreach (Product::withTrashed()->get() as $product) {
            if (is_array($product->image) && isset($product->image['directory'])) {
                $this->deleteDirectory($product->image['directory']);
            }
        }

        foreach (Gallery::withTrashed()->get() as $gallery) {
            if (is_array($gallery->image) && isset($gallery->image['directory'])) {
                $this->deleteDirectory($gallery->image['directory']);
            }
        }

        File::deleteDirectory(base_path($this->sourceDirectory));

        parent::tearDown();
    }

    public function test_import_uses_the_panel_index_array_image_structure()
    {
        $this->seedCategory(195);
        $this->createSourceDirectory();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);

        $brand = Brand::where('original_name', 'Pakshoma')->first();

        $this->assertNotNull($brand);
        $this->assertSame('medium', $brand->logo['currentImage']);
        $this->assertArrayHasKey('large', $brand->logo['indexArray']);
        $this->assertArrayHasKey('medium', $brand->logo['indexArray']);
        $this->assertArrayHasKey('small', $brand->logo['indexArray']);
        $this->assertStringStartsWith('images' . DIRECTORY_SEPARATOR . 'brand', $brand->logo['directory']);

        foreach ($brand->logo['indexArray'] as $path) {
            $this->assertFileExists(public_path($path));
        }

        $product = Product::where('slug', 'test-product-1')->first();

        $this->assertNotNull($product);
        $this->assertSame('کتاب انرژی متمرکز', $product->name);
        $this->assertSame(450000, (int) $product->price);
        $this->assertSame($brand->id, $product->brand_id);
        $this->assertSame(195, (int) $product->category_id);
        $this->assertSame('medium', $product->image['currentImage']);
        $this->assertStringStartsWith('images' . DIRECTORY_SEPARATOR . 'product', $product->image['directory']);

        foreach ($product->image['indexArray'] as $path) {
            $this->assertFileExists(public_path($path));
        }

        $this->assertSame(5, $product->images()->count());

        foreach ($product->images as $gallery) {
            $this->assertStringStartsWith('images' . DIRECTORY_SEPARATOR . 'prodcut-gallery', $gallery->image['directory']);

            foreach ($gallery->image['indexArray'] as $path) {
                $this->assertFileExists(public_path($path));
            }
        }
    }

    public function test_catalog_import_is_idempotent()
    {
        $this->seedCategory(195);
        $this->createSourceDirectory();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);
        $productImage = Product::where('slug', 'test-product-1')->first()->image;

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);

        $this->assertDatabaseCount('brands', 1);
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseCount('product_images', 5);
        $this->assertSame($productImage, Product::where('slug', 'test-product-1')->first()->image);
    }

    public function test_admin_catalog_pages_render_imported_and_legacy_images()
    {
        $this->seedCategory(195);
        $this->createSourceDirectory();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);

        $brand = Brand::where('original_name', 'Pakshoma')->firstOrFail();
        $product = Product::where('slug', 'test-product-1')->firstOrFail();

        DB::table('products')->insert([
            'name' => 'محصول قدیمی',
            'introduction' => 'توضیح تست',
            'slug' => 'legacy-admin-product',
            'image' => 'products/legacy-admin.jpg',
            'veight' => 1,
            'length' => 1,
            'width' => 1,
            'height' => 1,
            'status' => 1,
            'marketable' => 1,
            'price' => 1000,
            'tags' => 'legacy',
            'brand_id' => $brand->id,
            'category_id' => 195,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->get(route('admin.market.product.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee(asset($product->image['indexArray']['medium']), false)
            ->assertSee(asset('products/legacy-admin.jpg'), false);

        $this->actingAs($admin)
            ->get(route('admin.market.brand.index'))
            ->assertOk()
            ->assertSee('پاکشوما')
            ->assertSee(asset($brand->logo['indexArray']['medium']), false);

        $this->actingAs($admin)
            ->get(route('admin.market.product.edit', $product))
            ->assertOk()
            ->assertSee(asset($product->image['indexArray']['medium']), false);

        $this->actingAs($admin)
            ->get(route('admin.market.gallery.index', $product))
            ->assertOk()
            ->assertSee(asset($product->images()->first()->image['indexArray']['medium']), false);
    }

    public function test_repair_option_rebuilds_legacy_product_images_in_the_panel_format()
    {
        $this->seedCategory(195);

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
            'slug' => 'legacy-repair',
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
            'category_id' => 195,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->createSourceDirectory();

        $this->artisan('media:import', [
            '--source' => $this->sourceDirectory,
            '--repair-legacy-products' => true,
        ])->assertExitCode(0);

        $product = Product::where('slug', 'legacy-repair')->firstOrFail();

        $this->assertSame('medium', $product->image['currentImage']);
        $this->assertArrayHasKey('directory', $product->image);
        $this->assertStringStartsWith('images' . DIRECTORY_SEPARATOR . 'product', $product->image['directory']);
        $this->assertCount(3, $product->image['indexArray']);

        foreach ($product->image['indexArray'] as $path) {
            $this->assertFileExists(public_path($path));
        }

        $raw = DB::table('products')->where('slug', 'legacy-repair')->value('image');
        $this->assertStringStartsWith('{"indexArray"', $raw);

        $this->get('/product/legacy-repair')->assertOk();

        $filesBefore = $this->catalogFileCount();

        $this->artisan('media:import', [
            '--source' => $this->sourceDirectory,
            '--repair-legacy-products' => true,
        ])->assertExitCode(0);

        $this->assertSame($product->image, Product::where('slug', 'legacy-repair')->first()->image);
        $this->assertSame($filesBefore, $this->catalogFileCount());
    }

    public function test_catalog_dry_run_writes_nothing()
    {
        $this->seedCategory(195);
        $this->createSourceDirectory();
        $filesBefore = $this->catalogFileCount();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory, '--dry-run' => true])
            ->assertExitCode(0);

        $this->assertDatabaseCount('brands', 0);
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('product_images', 0);
        $this->assertSame($filesBefore, $this->catalogFileCount());
    }

    private function seedCategory(int $id): void
    {
        DB::table('product_categories')->insert([
            'id' => $id,
            'name' => 'کتاب روانشناسی',
            'description' => 'دسته تست',
            'status' => 1,
            'show_in_menu' => 1,
            'tags' => 'test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createSourceDirectory(): void
    {
        $base = base_path($this->sourceDirectory);

        File::ensureDirectoryExists($base . '/brand');
        File::ensureDirectoryExists($base . '/products');
        File::ensureDirectoryExists($base . '/single-product');

        File::put($base . '/brand/pakshoma.png', $this->pngBytes());
        File::put($base . '/products/1.jpg', $this->jpegBytes());

        foreach (range(1, 5) as $index) {
            File::put($base . '/single-product/' . $index . '.jpg', $this->jpegBytes());
        }
    }

    private function jpegBytes(): string
    {
        return base64_decode(
            '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
            . 'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
            . 'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
        );
    }

    private function pngBytes(): string
    {
        return base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );
    }

    private function catalogFileCount(): int
    {
        $count = 0;

        foreach (['brand', 'product', 'prodcut-gallery'] as $directory) {
            $path = public_path('images' . DIRECTORY_SEPARATOR . $directory);

            if (is_dir($path)) {
                $count += count(File::allFiles($path));
            }
        }

        return $count;
    }

    private function deleteDirectory(string $relativePath): void
    {
        $absolute = public_path($relativePath);
        File::deleteDirectory($absolute);

        $imagesRoot = str_replace('\\', '/', public_path('images'));
        $directory = dirname($absolute);

        while (str_replace('\\', '/', $directory) !== $imagesRoot
            && Str::startsWith(str_replace('\\', '/', $directory), $imagesRoot . '/')
            && is_dir($directory)
            && count(File::files($directory)) === 0
            && count(File::directories($directory)) === 0) {
            @rmdir($directory);
            $directory = dirname($directory);
        }
    }
}
