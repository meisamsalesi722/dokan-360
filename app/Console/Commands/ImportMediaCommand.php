<?php

namespace App\Console\Commands;

use App\Http\Services\Image\ImageService;
use App\Models\Content\Banner;
use App\Models\Market\Brand;
use App\Models\Market\Gallery;
use App\Models\Market\Product;
use App\Models\Setting\Setting;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class ImportMediaCommand extends Command
{
    protected $signature = 'media:import
                            {--source=images : Source directory, relative to the project root}
                            {--dry-run : Show what would be imported without changing files or the database}
                            {--repair-legacy-products : Re-store product images that use plain paths or missing files}
                            {--force : Allow the command to run in the production environment}';

    protected $description = 'Import store media from the source folder into banners, settings, brands and products';

    private const UPLOAD_LIMIT_KB = 2048;

    private const SUPPORTED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];

    private array $bannerGroups = [
        'slideshow' => ['position' => 0, 'label' => 'اسلاید'],
        'ads/four-col' => ['position' => 1, 'label' => 'بنر کنار اسلایدشو'],
        'ads/two-col' => ['position' => 2, 'label' => 'بنر تبلیغی میانی'],
        'ads/one-col' => ['position' => 3, 'label' => 'بنر تبلیغی پایین اسلایدشو'],
    ];

    private array $brandSources = [
        'adata.png' => ['آدیتا', 'Adata'],
        'casio.jpg' => ['کاسیو', 'Casio'],
        'gplus.jpg' => ['جی پلاس', 'GPlus'],
        'huawei.jpg' => ['هوآوی', 'Huawei'],
        'images.png' => ['اپل', 'Apple'],
        'logitech.jpg' => ['لاجیتک', 'Logitech'],
        'nokia.jpg' => ['نوکیا', 'Nokia'],
        'pakshoma.png' => ['پاکشوما', 'Pakshoma'],
        'panasonic.png' => ['پاناسونیک', 'Panasonic'],
        'parskhazar.png' => ['پارس خزر', 'Pars Khazar'],
        'samsung.png' => ['سامسونگ', 'Samsung'],
        'snowa.png' => ['اسنوا', 'Snowa'],
        'xvision.png' => ['ایکس ویژن', 'Xvision'],
    ];

    private array $productSources = [
        ['1.jpg', 'کتاب انرژی متمرکز', 'test-product-1', 195, 'Pakshoma', 450000],
        ['2.jpg', 'اسپیکر بلوتوثی دنور', 'test-product-2', 81, 'Sony', 2850000],
        ['3.jpg', 'نرم افزار پک 2021', 'test-product-3', 83, 'Logitech', 1200000],
        ['4.jpg', 'مجموعه کتاب سرمایه', 'test-product-4', 186, 'Pakshoma', 1800000],
        ['5.jpg', 'کتاب عادات اتمی', 'test-product-5', 195, 'Pakshoma', 520000],
        ['6.jpg', 'کتاب شیوه گرایی', 'test-product-6', 195, 'Pakshoma', 480000],
        ['7.jpg', 'مجموعه کتاب کودک', 'test-product-7', 186, 'Pakshoma', 750000],
        ['8.jpg', 'کتاب آموزش زبان سفر', 'test-product-8', 193, 'Pakshoma', 390000],
        ['9.jpg', 'کتاب آدم های سمی', 'test-product-9', 195, 'Pakshoma', 430000],
        ['10.jpg', 'مجموعه کتاب موفقیت مالی', 'test-product-10', 195, 'Pakshoma', 1250000],
        ['11.jpg', 'کتاب راز', 'test-product-11', 195, 'Pakshoma', 460000],
        ['12.jpg', 'کتاب بیندیشید و ثروتمند شوید', 'test-product-12', 195, 'Pakshoma', 440000],
        ['13.jpg', 'کتاب تختخوابت را مرتب کن', 'test-product-13', 195, 'Pakshoma', 410000],
        ['14.jpg', 'گوشی موبایل اپل سری 15', 'test-product-14', 78, 'Apple', 32000000],
        ['15.jpg', 'گوشی موبایل اپل سری 14', 'test-product-15', 78, 'Apple', 27000000],
        ['16.jpg', 'گوشی موبایل با قاب پاستلی', 'test-product-16', 78, 'Samsung', 8900000],
        ['17.jpg', 'کیف پول و جاکارتی چرمی', 'test-product-17', 191, 'Nike', 850000],
        ['18.jpg', 'کیف دوشی زنانه', 'test-product-18', 183, 'Adidas', 1650000],
        ['19.jpg', 'گوشی موبایل مشکی', 'test-product-19', 78, 'Samsung', 9800000],
        ['20.jpg', 'گوشی موبایل رنگی', 'test-product-20', 78, 'Xiaomi', 7600000],
        ['21.jpg', 'گوشی موبایل پوکو X3 پرو', 'test-product-21', 78, 'Xiaomi', 10500000],
        ['22.jpg', 'گوشی موبایل بنفش', 'test-product-22', 78, 'Samsung', 11200000],
        ['23.jpg', 'گوشی موبایل با قاب رنگی', 'test-product-23', 78, 'Xiaomi', 7200000],
    ];

    public function handle(): int
    {
        if (app()->environment('production') && ! $this->option('force')) {
            $this->error('Refusing to run in production. Re-run with --force if this is intentional.');

            return 1;
        }

        $source = $this->resolveSourceDirectory();

        if ($source === null) {
            return 1;
        }

        $this->info("Source directory: {$source}");

        $banners = $this->importBanners($source);
        $brands = $this->importBrands($source);
        $setting = $this->importSiteLogo($source);
        $products = $this->importProducts($source, $brands['ids']);
        $repaired = $this->repairLegacyProductImages($source);

        $this->reportUnmappedAssets($source);

        $this->newLine();
        $this->info($this->option('dry-run') ? 'Dry run finished. Nothing was written.' : 'Import finished.');
        $this->line("Banners imported: {$banners['imported']}, already present: {$banners['skipped']}, invalid: {$banners['invalid']}");
        $this->line("Brands created: {$brands['imported']}, updated: {$brands['updated']}, already present: {$brands['skipped']}, invalid: {$brands['invalid']}");
        $this->line("Products created: {$products['imported']}, already present: {$products['skipped']}, invalid: {$products['invalid']}, gallery images: {$products['gallery']}");

        if ($this->option('repair-legacy-products')) {
            $this->line("Product images repaired: {$repaired['repaired']}, already valid: {$repaired['skipped']}");
        }

        $this->line("Site logo: {$setting}");

        return 0;
    }

    private function resolveSourceDirectory(): ?string
    {
        $path = base_path(trim((string) $this->option('source')));

        if (! is_dir($path)) {
            $this->error("Source directory not found: {$path}");

            return null;
        }

        $realPath = realpath($path);
        $publicPath = realpath(public_path());

        if ($realPath === false || ($publicPath !== false && Str::startsWith($realPath, $publicPath))) {
            $this->error('The source directory must live outside the public directory.');

            return null;
        }

        return $realPath;
    }

    private function importBanners(string $source): array
    {
        $summary = ['imported' => 0, 'skipped' => 0, 'invalid' => 0];
        $url = route('customer.home');
        $dayPath = 'images/banner/' . date('Y/m/d');

        foreach ($this->bannerGroups as $group => $definition) {
            $files = $this->groupFiles($source, $group);

            foreach ($files as $index => $file) {
                $title = $definition['label'] . ' ' . ($index + 1);
                $label = $this->relativePath($source, $file);

                if (! $this->isSupportedImage($file)) {
                    $this->warn("Skipped invalid image: {$label}");
                    $summary['invalid']++;

                    continue;
                }

                if ($this->bannerExists($title, $definition['position'])) {
                    $this->line("Already imported: {$title} (position {$definition['position']})");
                    $summary['skipped']++;

                    continue;
                }

                $this->warnIfTooLarge($file, $label);

                if ($this->option('dry-run')) {
                    $this->line("Would import: {$label} -> {$title} (position {$definition['position']})");
                    $summary['imported']++;

                    continue;
                }

                $image = $this->copyMedia($file, $dayPath);

                Banner::create([
                    'title' => $title,
                    'url' => $url,
                    'image' => $image,
                    'position' => $definition['position'],
                    'status' => 1,
                ]);

                $this->line("Imported: {$label} -> banners.image = {$image}");
                $summary['imported']++;
            }
        }

        return $summary;
    }

    private function importSiteLogo(string $source): string
    {
        $file = $source . DIRECTORY_SEPARATOR . 'logo' . DIRECTORY_SEPARATOR . '8.png';

        if (! is_file($file)) {
            return 'source file logo/8.png not found';
        }

        $setting = Setting::first();

        if ($setting !== null && ! empty($setting->logo)) {
            return 'already configured (' . $setting->logo . ')';
        }

        if ($this->option('dry-run')) {
            return 'would import logo/8.png into settings.logo';
        }

        $image = $this->copyMedia($file, 'images/setting');

        if ($setting === null) {
            Setting::create([
                'title' => 'عنوان سایت',
                'description' => 'توضیحات سایت',
                'keyword' => 'کلمات کلیدی سایت',
                'logo' => $image,
            ]);
        } else {
            $setting->update(['logo' => $image]);
        }

        return "imported ({$image})";
    }

    private function importBrands(string $source): array
    {
        $summary = ['imported' => 0, 'updated' => 0, 'skipped' => 0, 'invalid' => 0, 'ids' => Brand::pluck('id', 'original_name')->all()];

        if (! is_dir($source . DIRECTORY_SEPARATOR . 'brand')) {
            return $summary;
        }

        foreach ($this->brandSources as $file => [$persianName, $originalName]) {
            $path = $source . DIRECTORY_SEPARATOR . 'brand' . DIRECTORY_SEPARATOR . $file;
            $label = 'brand/' . $file;

            if (! is_file($path) || ! $this->isSupportedImage($path)) {
                $this->warn("Skipped missing or invalid brand logo: {$label}");
                $summary['invalid']++;

                continue;
            }

            $brand = Brand::withTrashed()->where('original_name', $originalName)->first();

            if ($brand !== null) {
                if (! $brand->trashed()) {
                    $summary['ids'][$originalName] = $brand->id;
                }

                if (! $brand->trashed() && empty($brand->logo)) {
                    if ($this->option('dry-run')) {
                        $this->line("Would attach logo to existing brand: {$originalName}");
                        $summary['updated']++;
                    } else {
                        $brand->update(['logo' => $this->storeIndexedImage($path, 'images' . DIRECTORY_SEPARATOR . 'brand', $originalName)]);
                        $this->line("Attached logo to existing brand: {$originalName}");
                        $summary['updated']++;
                    }
                } else {
                    $this->line("Brand already exists, logo kept: {$originalName}");
                    $summary['skipped']++;
                }

                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("Would create brand: {$originalName} ({$persianName})");
                $summary['ids'][$originalName] = 0;
                $summary['imported']++;

                continue;
            }

            $brand = Brand::create([
                'persian_name' => $persianName,
                'original_name' => $originalName,
                'logo' => $this->storeIndexedImage($path, 'images' . DIRECTORY_SEPARATOR . 'brand', $originalName),
                'status' => 1,
                'tags' => 'برند تست',
            ]);

            $summary['ids'][$originalName] = $brand->id;
            $this->line("Created brand: {$originalName} ({$label})");
            $summary['imported']++;
        }

        return $summary;
    }

    private function importProducts(string $source, array $brandIds): array
    {
        $summary = ['imported' => 0, 'skipped' => 0, 'invalid' => 0, 'gallery' => 0];

        if (! is_dir($source . DIRECTORY_SEPARATOR . 'products')) {
            return $summary;
        }

        foreach ($this->productSources as [$file, $name, $slug, $categoryId, $brandName, $price]) {
            $path = $source . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR . $file;
            $label = 'products/' . $file;

            if (! is_file($path) || ! $this->isSupportedImage($path)) {
                $this->warn("Skipped missing or invalid product image: {$label}");
                $summary['invalid']++;

                continue;
            }

            if (Product::withTrashed()->where('slug', $slug)->exists()) {
                $this->line("Product already exists: {$slug}");
                $summary['skipped']++;

                continue;
            }

            $brandWillExist = isset($brandIds[$brandName])
                || in_array($brandName, array_column($this->brandSources, 1), true);

            if (! $brandWillExist) {
                $this->warn("Skipped {$label}: brand {$brandName} is not available");
                $summary['invalid']++;

                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("Would create product: {$name} ({$slug})");
                $summary['imported']++;

                if ($slug === 'test-product-1') {
                    $summary['gallery'] = $this->countFiles($source, 'single-product');
                }

                continue;
            }

            if (! isset($brandIds[$brandName])) {
                $this->warn("Skipped {$label}: brand {$brandName} could not be resolved");
                $summary['invalid']++;

                continue;
            }

            $product = Product::create([
                'name' => $name,
                'introduction' => 'این محصول نمونه برای تست نمایش تصاویر وارد شده است.',
                'slug' => $slug,
                'image' => $this->storeIndexedImage($path, 'images' . DIRECTORY_SEPARATOR . 'product', $slug),
                'veight' => 1,
                'length' => 1,
                'width' => 1,
                'height' => 1,
                'price' => $price,
                'status' => 1,
                'marketable' => 1,
                'tags' => 'تست محصول نمونه',
                'marketable_number' => 10,
                'brand_id' => $brandIds[$brandName],
                'category_id' => $categoryId,
                'published_at' => now(),
            ]);

            $this->line("Created product: {$name} ({$label})");
            $summary['imported']++;

            if ($slug === 'test-product-1') {
                $summary['gallery'] = $this->importGallery($source, $product);
            }
        }

        return $summary;
    }

    private function importGallery(string $source, Product $product): int
    {
        $count = 0;

        foreach (range(1, 5) as $index) {
            $path = $source . DIRECTORY_SEPARATOR . 'single-product' . DIRECTORY_SEPARATOR . $index . '.jpg';

            if (! is_file($path) || ! $this->isSupportedImage($path)) {
                continue;
            }

            Gallery::create([
                'image' => $this->storeIndexedImage($path, 'images' . DIRECTORY_SEPARATOR . 'prodcut-gallery', $product->slug . '-gallery-' . $index),
                'product_id' => $product->id,
            ]);

            $count++;
        }

        return $count;
    }

    private function repairLegacyProductImages(string $source): array
    {
        $summary = ['repaired' => 0, 'skipped' => 0];

        if (! $this->option('repair-legacy-products')) {
            return $summary;
        }

        $sources = array_values(array_filter(
            $this->groupFiles($source, 'products'),
            fn (string $path): bool => $this->isSupportedImage($path)
        ));

        if ($sources === []) {
            $this->warn('Skipped product image repair: no supported images in the products folder.');

            return $summary;
        }

        $index = 0;

        foreach (Product::query()->orderBy('id')->get() as $product) {
            if ($this->hasCompleteIndexedImage($product->image)) {
                $summary['skipped']++;

                continue;
            }

            $path = $sources[$index % count($sources)];
            $index++;

            if ($this->option('dry-run')) {
                $this->line("Would repair image for product: {$product->slug}");
                $summary['repaired']++;

                continue;
            }

            $product->image = $this->storeIndexedImage(
                $path,
                'images' . DIRECTORY_SEPARATOR . 'product',
                $product->slug
            );
            $product->save();

            $this->line("Repaired image for product: {$product->slug}");
            $summary['repaired']++;
        }

        return $summary;
    }

    private function hasCompleteIndexedImage($image): bool
    {
        if (! is_array($image) || ! isset($image['indexArray']) || ! is_array($image['indexArray'])) {
            return false;
        }

        foreach ($image['indexArray'] as $path) {
            if (! is_string($path) || ! is_file(public_path($path))) {
                return false;
            }
        }

        return true;
    }

    private function groupFiles(string $source, string $group): array
    {
        $subDirectory = strpos($group, '/') === false ? $group : dirname($group);
        $directory = $source . DIRECTORY_SEPARATOR . $subDirectory;

        if (! is_dir($directory)) {
            return [];
        }

        $prefix = strpos($group, '/') === false ? '' : basename($group) . '-';
        $files = [];

        foreach (File::files($directory) as $file) {
            if ($prefix !== '' && ! Str::startsWith($file->getFilename(), $prefix)) {
                continue;
            }

            $files[] = $file->getPathname();
        }

        usort($files, 'strnatcasecmp');

        return $files;
    }

    private function bannerExists(string $title, int $position): bool
    {
        return Banner::withTrashed()
            ->where('title', $title)
            ->where('position', $position)
            ->exists();
    }

    private function copyMedia(string $source, string $directory): string
    {
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $name = Str::slug(pathinfo($source, PATHINFO_FILENAME)) ?: 'image';
        $hash = substr((string) hash_file('sha256', $source), 0, 12);
        $relative = trim($directory, '/') . '/' . $name . '-' . $hash . '.' . $extension;
        $absolute = public_path($relative);

        if (! File::exists($absolute)) {
            File::ensureDirectoryExists(dirname($absolute));
            File::copy($source, $absolute);
        }

        return $relative;
    }

    private function storeIndexedImage(string $source, string $exclusiveDirectory, string $name): array
    {
        $slug = Str::slug($name) ?: 'image';
        $hash = substr((string) hash_file('sha256', $source), 0, 8);
        $imageDirectory = date('Y') . DIRECTORY_SEPARATOR . date('m') . DIRECTORY_SEPARATOR . date('d')
            . DIRECTORY_SEPARATOR . $slug . '-' . $hash;

        if ($this->supportsImageProcessing()) {
            $imageService = app(ImageService::class);
            $imageService->setExclusiveDirectory($exclusiveDirectory);
            $imageService->setImageDirectory($imageDirectory);
            $imageService->setImageName($slug);

            $upload = new UploadedFile(
                $source,
                basename($source),
                mime_content_type($source) ?: 'application/octet-stream',
                null,
                true
            );

            // The image service creates directories relative to the current working
            // directory, which is public/ for web requests but the project root in CLI.
            $workingDirectory = getcwd();
            chdir(public_path());

            try {
                $images = $imageService->createIndexAndSave($upload);
            } finally {
                chdir($workingDirectory);
            }

            if ($images === false) {
                throw new RuntimeException("Could not store image: {$source}");
            }

            return $images;
        }

        return $this->copyIndexedImageFallback($source, $exclusiveDirectory, $imageDirectory, $slug);
    }

    private function copyIndexedImageFallback(string $source, string $exclusiveDirectory, string $imageDirectory, string $slug): array
    {
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $directory = trim($exclusiveDirectory, '/\\') . DIRECTORY_SEPARATOR . $imageDirectory . DIRECTORY_SEPARATOR . time();
        $indexArray = [];

        foreach (['large', 'medium', 'small'] as $size) {
            $relative = $directory . DIRECTORY_SEPARATOR . $slug . '_' . $size . '.' . $extension;
            $absolute = public_path($relative);

            if (! File::exists($absolute)) {
                File::ensureDirectoryExists(dirname($absolute));
                File::copy($source, $absolute);
            }

            $indexArray[$size] = $relative;
        }

        return [
            'indexArray' => $indexArray,
            'directory' => $directory,
            'currentImage' => 'medium',
        ];
    }

    private function supportsImageProcessing(): bool
    {
        return extension_loaded('gd') || extension_loaded('imagick');
    }

    private function isSupportedImage(string $file): bool
    {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        return in_array($extension, self::SUPPORTED_EXTENSIONS, true) && @getimagesize($file) !== false;
    }

    private function warnIfTooLarge(string $file, string $label): void
    {
        if (filesize($file) > self::UPLOAD_LIMIT_KB * 1024) {
            $this->warn("{$label} is larger than the " . self::UPLOAD_LIMIT_KB . ' KB admin upload limit.');
        }
    }

    private function reportUnmappedAssets(string $source): void
    {
        $unmapped = [
            'footer' => $this->countFiles($source, 'footer'),
            'logo variants (unused)' => max($this->countFiles($source, 'logo') - 1, 0),
            'free-standing screenshots' => (int) (count(File::files($source)) > 0),
        ];

        $this->newLine();
        $this->info('Assets left untouched (no safe database relation):');

        foreach ($unmapped as $group => $count) {
            $this->line(" - {$group}: {$count}");
        }

        $this->reportDuplicates($source);
    }

    private function countFiles(string $source, string $directory): int
    {
        $path = $source . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directory);

        return is_dir($path) ? count(File::files($path)) : 0;
    }

    private function reportDuplicates(string $source): void
    {
        $groups = [];

        foreach (File::allFiles($source) as $file) {
            if (! in_array(strtolower($file->getExtension()), self::SUPPORTED_EXTENSIONS, true)) {
                continue;
            }

            $groups[hash_file('sha256', $file->getPathname())][] = $this->relativePath($source, $file->getPathname());
        }

        $duplicates = array_filter($groups, function ($files) {
            return count($files) > 1;
        });

        $this->line('Duplicate file groups inside the source folder: ' . count($duplicates));

        foreach ($duplicates as $files) {
            $this->line(' - ' . implode(', ', $files));
        }
    }

    private function relativePath(string $source, string $file): string
    {
        return ltrim(str_replace('\\', '/', substr($file, strlen($source))), '/');
    }
}
