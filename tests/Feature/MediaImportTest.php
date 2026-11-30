<?php

namespace Tests\Feature;

use App\Models\Content\Banner;
use App\Models\Setting\Setting;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class MediaImportTest extends TestCase
{
    private string $sourceDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sourceDirectory = 'storage/framework/testing/media-import-' . uniqid();
    }

    protected function tearDown(): void
    {
        foreach (Banner::withTrashed()->pluck('image') as $image) {
            $this->deleteGeneratedFile((string) $image);
        }

        $setting = Setting::first();

        if ($setting !== null && ! empty($setting->logo)) {
            $this->deleteGeneratedFile($setting->logo);
        }

        File::deleteDirectory(base_path($this->sourceDirectory));

        parent::tearDown();
    }

    public function test_import_registers_banners_and_site_logo_in_the_database()
    {
        $this->createSourceDirectory();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);

        $this->assertDatabaseCount('banners', 5);
        $this->assertSame([0, 0, 1, 2, 3], Banner::orderBy('id')->pluck('position')->all());
        $this->assertSame([1, 1, 1, 1, 1], Banner::orderBy('id')->pluck('status')->all());
        $this->assertSame(
            ['اسلاید 1', 'اسلاید 2', 'بنر کنار اسلایدشو 1', 'بنر تبلیغی میانی 1', 'بنر تبلیغی پایین اسلایدشو 1'],
            Banner::orderBy('id')->pluck('title')->all()
        );

        foreach (Banner::all() as $banner) {
            $this->assertStringStartsWith('images/banner/', $banner->image);
            $this->assertFileExists(public_path($banner->image));
            $this->assertSame(route('customer.home'), $banner->url);
        }

        $setting = Setting::first();

        $this->assertNotNull($setting);
        $this->assertStringStartsWith('images/setting/', $setting->logo);
        $this->assertFileExists(public_path($setting->logo));
    }

    public function test_import_is_idempotent()
    {
        $this->createSourceDirectory();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);
        $firstRun = Banner::orderBy('id')->pluck('image', 'id')->all();
        $firstLogo = Setting::first()->logo;

        $this->artisan('media:import', ['--source' => $this->sourceDirectory])->assertExitCode(0);

        $this->assertDatabaseCount('banners', 5);
        $this->assertSame($firstRun, Banner::orderBy('id')->pluck('image', 'id')->all());
        $this->assertSame($firstLogo, Setting::first()->logo);
    }

    public function test_dry_run_writes_nothing()
    {
        $this->createSourceDirectory();
        $before = $this->bannerFileCount();

        $this->artisan('media:import', ['--source' => $this->sourceDirectory, '--dry-run' => true])
            ->assertExitCode(0);

        $this->assertDatabaseCount('banners', 0);
        $this->assertDatabaseCount('settings', 0);
        $this->assertSame($before, $this->bannerFileCount());
    }

    public function test_home_page_renders_banners_and_logo_from_the_database()
    {
        $banners = [
            ['title' => 'اسلاید تست', 'image' => 'images/banner/testing/slide.jpg', 'position' => 0],
            ['title' => 'بنر کنار اسلاید تست', 'image' => 'images/banner/testing/top.jpg', 'position' => 1],
            ['title' => 'بنر میانی تست', 'image' => 'images/banner/testing/middle.jpg', 'position' => 2],
            ['title' => 'بنر پایین تست', 'image' => 'images/banner/testing/bottom.jpg', 'position' => 3],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner + [
                'url' => route('customer.home'),
                'status' => 1,
            ]);
        }

        Setting::create([
            'title' => 'عنوان سایت',
            'description' => 'توضیحات سایت',
            'keyword' => 'کلمات کلیدی سایت',
            'logo' => 'images/setting/testing-logo.png',
        ]);

        $response = $this->get(route('customer.home'));

        $response->assertOk()
            ->assertSee(asset('images/banner/testing/slide.jpg'), false)
            ->assertSee(asset('images/banner/testing/top.jpg'), false)
            ->assertSee(asset('images/banner/testing/middle.jpg'), false)
            ->assertSee(asset('images/banner/testing/bottom.jpg'), false)
            ->assertSee(asset('images/setting/testing-logo.png'), false)
            ->assertDontSee('customer-assets/images/logo/8.png');
    }

    public function test_home_page_falls_back_to_the_static_logo_without_settings()
    {
        $this->assertDatabaseCount('settings', 0);

        $this->get(route('customer.home'))
            ->assertOk()
            ->assertSee('customer-assets/images/logo/dokan360-logo.png');
    }

    public function test_login_page_uses_the_configured_site_logo()
    {
        Setting::create([
            'title' => 'Dokan360',
            'description' => 'فروشگاه',
            'keyword' => 'فروشگاه',
            'logo' => 'images/setting/testing-login-logo.png',
        ]);

        $this->get(route('auth.customer.login-register-form'))
            ->assertOk()
            ->assertSee(asset('images/setting/testing-login-logo.png'), false)
            ->assertDontSee('customer-assets/images/logo/4.png');
    }

    public function test_login_page_uses_dokan360_logo_without_settings()
    {
        $this->get(route('auth.customer.login-register-form'))
            ->assertOk()
            ->assertSee('customer-assets/images/logo/dokan360-logo.png')
            ->assertSee('alt="Dokan360"', false)
            ->assertDontSee('customer-assets/images/logo/4.png');
    }

    public function test_admin_banner_list_renders_imported_string_image_paths()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        Banner::create([
            'title' => 'بنر ادمین',
            'url' => route('customer.home'),
            'image' => 'images/banner/testing/admin.jpg',
            'position' => 0,
            'status' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.content.banner.index'))
            ->assertOk()
            ->assertSee('بنر ادمین')
            ->assertSee(asset('images/banner/testing/admin.jpg'), false);
    }

    public function test_deleting_a_banner_removes_its_image_file()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $relative = 'images/banner/testing/delete-me-' . uniqid() . '.jpg';
        $absolute = public_path($relative);

        File::ensureDirectoryExists(dirname($absolute));
        File::put($absolute, 'placeholder');

        $banner = Banner::create([
            'title' => 'بنر حذف',
            'url' => route('customer.home'),
            'image' => $relative,
            'position' => 0,
            'status' => 1,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.content.banner.destroy', $banner))
            ->assertRedirect(route('admin.content.banner.index'));

        $this->assertSoftDeleted('banners', ['id' => $banner->id]);
        $this->assertFileDoesNotExist($absolute);
    }

    public function test_admin_setting_page_renders_the_imported_logo()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        Setting::create([
            'title' => 'عنوان سایت',
            'description' => 'توضیحات سایت',
            'keyword' => 'کلمات کلیدی سایت',
            'logo' => 'images/setting/imported-logo.png',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.setting.index'))
            ->assertOk()
            ->assertSee(asset('images/setting/imported-logo.png'), false);
    }

    private function createSourceDirectory(): void
    {
        $base = base_path($this->sourceDirectory);

        File::ensureDirectoryExists($base . '/slideshow');
        File::ensureDirectoryExists($base . '/ads');
        File::ensureDirectoryExists($base . '/logo');

        File::put($base . '/slideshow/one.jpg', $this->jpegBytes());
        File::put($base . '/slideshow/two.gif', $this->gifBytes());
        File::put($base . '/ads/four-col-1.jpg', $this->jpegBytes());
        File::put($base . '/ads/two-col-1.jpg', $this->jpegBytes());
        File::put($base . '/ads/one-col-1.jpg', $this->jpegBytes());
        File::put($base . '/logo/8.png', $this->pngBytes());
    }

    private function jpegBytes(): string
    {
        return base64_decode(
            '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a'
            . 'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAALCAABAAEBAREA/8QAFAABAAAAAAAA'
            . 'AAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q=='
        );
    }

    private function gifBytes(): string
    {
        return base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
    }

    private function pngBytes(): string
    {
        return base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );
    }

    private function deleteGeneratedFile(string $relativePath): void
    {
        if (! Str::startsWith($relativePath, ['images/banner/', 'images/setting/'])) {
            return;
        }

        $absolute = public_path($relativePath);
        File::delete($absolute);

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

    private function bannerFileCount(): int
    {
        $directory = public_path('images/banner');

        return is_dir($directory) ? count(File::allFiles($directory)) : 0;
    }
}
