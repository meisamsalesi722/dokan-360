# گزارش بررسی جامع پروژه Dokan-360

- **مسیر پروژه:** `C:\Users\anass\Desktop\dokan-360`
- **تاریخ بررسی:** 2026-11-10
- **شاخه:** `master` — **Commit مبنا:** `4493bd3`
- **دامنه:** فقط بررسی و گزارش‌گیری. هیچ تغییری در کد، دیتابیس، تصاویر، پکیج‌ها یا تنظیمات اعمال نشده است.

---

## فهرست

1. [وضعیت Git](#1-وضعیت-git)
2. [مشخصات فنی و نسخه‌ها](#2-مشخصات-فنی-و-نسخهها)
3. [مشکلات بحرانی و امنیتی](#3-مشکلات-بحرانی-و-امنیتی)
4. [باگ‌های عملکردی](#4-باگهای-عملکردی)
5. [مشکلات ظاهری و تصاویر](#5-مشکلات-ظاهری-و-تصاویر)
6. [مشکلات کدنویسی و معماری](#6-مشکلات-کدنویسی-و-معماری)
7. [مشکلات تنظیمات](#7-مشکلات-تنظیمات)
8. [وضعیت تست‌ها](#8-وضعیت-تستها)
9. [موانع ارتقا به Laravel 13](#9-موانع-ارتقا-به-laravel-13)
10. [اولویت‌بندی اصلاحات](#10-اولویتبندی-اصلاحات)
11. [برنامه مرحله‌بندی‌شده](#11-برنامه-مرحلهبندیشده)
12. [جمع‌بندی](#12-جمعبندی)

---

## 1) وضعیت Git

| مورد | مقدار |
|---|---|
| Branch | `master` (هم‌گام با `origin/master`) |
| Commit ایجادشده در این مرحله | `4493bd3` — Guard missing product images, optimize home product data |
| فایل‌های ثبت‌شده | 14 فایل (276 افزودن / 117 حذف) |

**ثبت شد:** کنترلر خانه، `ProductRequest`، `config/database.php`، `style.css`، 6 ویوی ادمین، `home.blade.php`، `header.blade.php`، `products.blade.php` و دو پارشال جدید `h-category` و `h-sub-category`.

**ثبت نشد (عمدی):**

| مورد | دلیل |
|---|---|
| `composer.lock` | بازنویسی 132 بسته و تغییر URLها به میرور `mirror-composer.runflare.com`؛ علاوه بر آن `laravel/framework` روی `9.x-dev` قفل شده است. |
| `public/images/{brand,product-category,product}/2026/` | آپلودهای زمان اجرا با منشأ کاربری (~1.5MB). |

---

## 2) مشخصات فنی و نسخه‌ها

| مورد | مقدار |
|---|---|
| PHP | 8.5.0 (Herd Lite) |
| Laravel | 9.52.22 در runtime — اما در lock روی `9.x-dev` |
| Composer | 2.9.2 |
| Node / npm | 26.3.0 / 11.16.0 |
| دیتابیس | MySQL — `laravel_project` |
| Queue / Cache / Session | `sync` / `file` / `database` |
| Asset pipeline | هم `laravel-mix` و هم `@vite` پیکربندی شده — **بدون هیچ بیلد** |
| حجم کد | 182 فایل PHP، 181 ویو، 49 کنترلر، 46 مدل، 65 مایگریشن، 321 روت |
| حجم `public` | 180MB — 4,198 فایل تصویری |

**پکیج‌های کلیدی:** `jetstream ^2.9`، `fortify`، `sanctum ^2.11`، `livewire ^2.5`، `intervention/image 3.11.8`، `cviebrock/eloquent-sluggable 9.0`، `biscolab/laravel-recaptcha 6.1`، `nagy/laravel-rating 1.0`، `fruitcake/laravel-cors 3.0`.

---

## 3) مشکلات بحرانی و امنیتی

### 3.1 ورود خودکار همه‌ی بازدیدکنندگان با کاربر 125 — **بحرانی**

- **فایل:** `app/Http/Controllers/Customer/HomeController.php:20`
- **توضیح:** `Auth::loginUsingId(125)` در اکشن `Home` اجرا می‌شود. هر بازدیدکننده با هویت کاربر 125 وارد می‌شود؛ نتیجه سبد خرید مشترک، سفارش‌های مشترک و دسترسی به پروفایل و تیکت‌های فرد دیگر است.
- **راهکار:** حذف کامل خط.
- **ریسک اصلاح:** صفر برای کد؛ فقط محیط دمو نیاز به لاگین دستی پیدا می‌کند.

### 3.2 پنل مدیریت بدون احراز هویت و مجوز — **بحرانی**

- **فایل:** `routes/web.php:74`
- **توضیح:** گروه `Route::prefix('admin')` هیچ میدل‌وری ندارد. کل 321 روت فقط `web` می‌گیرند. تنها استثنا `routes/web.php:254` است (`role:operator` روی دسته‌بندی محتوا). مدیریت کاربران، نقش‌ها و مجوزها (`routes/web.php:335`) برای همه باز است.
- **ریشه‌ی دوم:** هر 37 کلاس `FormRequest` مقدار `authorize()` را `true` برمی‌گردانند (نمونه: `app/Http/Requests/Admin/Market/ProductRequest.php:16`) و هیچ Policy ثبت نشده است.
- **راهکار:** `->middleware(['auth', 'role:admin'])` روی گروه ادمین + اصلاح `RoleMiddleware` + پیاده‌سازی واقعی `authorize()`.
- **ریسک:** متوسط — اگر داده‌ی نقش‌ها آماده نباشد، پنل قفل می‌شود.

### 3.3 منطق معیوب `RoleMiddleware` — **بالا**

- **فایل:** `app/Http/Middleware/RoleMiddleware.php:19`
- **توضیح:** شرط `!$request->user()->hasRole($role) && $permission == null` باعث می‌شود وقتی هم نقش و هم مجوز پاس داده شود، بررسی نقش نادیده گرفته شود. اگر کاربر لاگین نباشد، فراخوانی روی `null` خطای 500 می‌دهد.
- **راهکار:** `abort_unless($request->user(), 403)` در ابتدا و بررسی مستقل نقش و مجوز.
- **ریسک:** پایین.

### 3.4 اعتبارنامه‌های واقعی داخل مخزن — **بحرانی**

- **فایل‌ها:** `config/sms.php:5` (نام کاربری و رمز پنل پیامک) و `config/payment.php:4` (کلید مرچنت زرین‌پال)
- **توضیح:** هر دو Track‌شده و داخل تاریخچه‌ی گیت هستند. ریموت: `github.com/meisamsalesi722/dokan-360`.
- **راهکار:** چرخش فوری کلیدها، انتقال به `.env` با `env()`، پاک‌سازی تاریخچه در صورت عمومی بودن مخزن.
- **ریسک:** بالا در صورت بی‌توجهی.

### 3.5 رمز عبور ثابت مشترک برای کاربران جدید — **بحرانی**

- **فایل:** `app/Http/Controllers/Auth/Customer/LoginRegisterController.php:56`
- **توضیح:** مقدار `'98355154'` برای همه‌ی کاربران ثبت‌نام‌شده یکسان است. کد OTP هم با `rand(111111, 999999)` در خطوط 63 و 153 ساخته می‌شود (CSPRNG نیست).
- **راهکار:** رمز تصادفی (`Str::password()` یا `Hash::make(Str::random(32))`)، تولید OTP با `random_int()` و ذخیره‌ی هش‌شده.
- **ریسک:** پایین برای کد؛ نیاز به تست جریان ورود.

### 3.6 IDOR در تیکت، آدرس و بازگشت پرداخت — **بالا**

- **تیکت:** `app/Http/Controllers/Customer/Profile/TicketController.php:25` — متدهای `show`، `change` و `fileDownload` بررسی مالکیت ندارند.
- **آدرس:** `AddressController::updateAddress` (حدود خط 60) — هر کاربر آدرس دیگری را با ID ویرایش می‌کند.
- **پرداخت:** `app/Http/Controllers/Customer/SalesProcess/PaymentController.php:176` — `paymentCallback(Order $order, OnlinePayment $onlinePayment)` بدون بررسی مالکیت، سفارش را پرداخت‌شده می‌کند.
- **راهکار:** Policy یا `abort_unless($model->user_id === auth()->id(), 403)`.
- **ریسک:** پایین.

### 3.7 Mass Assignment گسترده — **بالا**

- **توضیح:** 11 مدل `$guarded = ['id']` دارند (`Order`, `OrderItem`, `Payment`, `OnlinePayment`, `OfflinePayment`, `CashPayment`, `Adress`, `Otp` و…) و ده‌ها نقطه `$request->all()` مستقیم به `create/update` داده می‌شود — نمونه: `app/Http/Controllers/Admin/Market/ProductController.php:52` و `app/Http/Controllers/Admin/Setting/SettingController.php:83`.
- **نمونه‌ی خطرناک:** `TicketFile::create($request->all())` اجازه‌ی جعل `file_path`، `file_size` و `file_type` می‌دهد.
- **راهکار:** `$request->validated()` و تعریف `$fillable` دقیق.
- **ریسک:** متوسط (وابستگی بعضی فرم‌ها به فیلدهای اضافی).

### 3.8 شکستن ساختار کامنت‌ها (Morph) — **بالا**

- **فایل:** `database/migrations/2024_10_30_153215_create_comments_table.php:22`
- **توضیح:** `commentable_type` از نوع `unsignedBigInteger` ساخته شده، اما کد با `'App\Models\Market\Product'` کوئری می‌زند (`app/Http/Controllers/Admin/Market/CommentController.php:19`). نتیجه: کامنت‌ها هرگز نمایش داده نمی‌شوند.
- **راهکار:** مایگریشن تغییر ستون به `string` (`morphs`).
- **ریسک:** متوسط — نیاز به مهاجرت داده و بکاپ.

### 3.9 Rate Limiter تعریف‌نشده در ورود — **بالا**

- **فایل:** `routes/web.php:488` از `throttle:customer-login-confirm-limiter` استفاده می‌کند، اما در `RouteServiceProvider::configureRateLimiting` نام `customer-login-confirm-otp-limiter` تعریف شده است.
- **نتیجه:** `POST /login-confirm/{token}` با `InvalidArgumentException` می‌شکند و ورود دومرحله‌ای کار نمی‌کند.
- **راهکار:** یکسان‌سازی نام.
- **ریسک:** صفر.

### 3.10 وابستگی به نسخه‌ی dev لاراول — **بالا**

- **فایل:** `composer.json:73` (`"minimum-stability": "dev"`) و `composer.lock` (`laravel/framework: 9.x-dev`)
- **توضیح:** اجرای پروژه روی شاخه‌ی توسعه؛ بیلد غیرقابل تکرار. Laravel 9 از فوریه 2024 پشتیبانی امنیتی ندارد.
- **راهکار:** قفل روی `^9.52` و حذف `minimum-stability: dev`.
- **ریسک:** متوسط.

---

## 4) باگ‌های عملکردی

### 4.1 جستجوی سایت نتیجه نمی‌دهد — **بالا**

- **فایل:** `app/Http/Controllers/Customer/HomeController.php:54` و `resources/views/customer/layouts/header.blade.php:28`
- **توضیح:** فرم جستجو دسته را `null` می‌فرستد؛ URL `/products?search=...` ساخته می‌شود. اکشن `products()` با `ProductCategory $category` تایپ‌هینت شده و `$category->id` را می‌خواند؛ نتیجه `whereIn('category_id', [null])` و صفر نتیجه. عملاً جستجوی سراسری و صفحه «همه محصولات» خالی است.
- **راهکار:** مبنای `Product::query()` وقتی دسته‌ای نیست + nullable کردن تایپ‌هینت.
- **ریسک:** پایین.

### 4.2 حذف رفتار «همه محصولات» در دسته‌های خالی — **متوسط**

- **فایل:** `app/Http/Controllers/Customer/HomeController.php:47-70`
- **توضیح:** کد قبلی در نبود محصول به `new Product()` برمی‌گشت؛ نسخه‌ی فعلی همیشه به دسته و فرزندانش محدود است.
- **راهکار:** تصمیم محصولی و بازگرداندن شرط در صورت نیاز.

### 4.3 رابطه‌ی آدرس سفارش همیشه `null` — **بالا**

- **فایل:** `app/Models/Market/Order.php:32` در برابر `database/migrations/2024_11_09_103209_create_orders_table.php:19`
- **توضیح:** مدل کلید خارجی را `address_id` می‌داند اما ستون جدول `adress_id` است.
- **راهکار:** اصلاح آرگومان مدل به `adress_id`.
- **ریسک:** پایین.

### 4.4 صفحات `/login` و Jetstream خطای 500 — **بالا**

- **فایل:** `resources/views/layouts/guest.blade.php:14`
- **توضیح:** Fortify با `'views' => true` روت‌های `/login`، `/register` و `/forgot-password` را ثبت می‌کند و این ویوها `@vite(...)` دارند، اما `public/build` وجود ندارد → `ViteManifestNotFoundException`.
- **راهکار:** حذف Jetstream/Fortify (فروشگاه مسیر سفارشی دارد) یا اجرای بیلد.
- **ریسک:** متوسط.

### 4.5 اجرای همگام جاب ایمیل/پیامک انبوه — **بالا**

- **فایل:** `.env:21` (`QUEUE_CONNECTION=sync`) و `app/Jobs/SendMailToUsers.php`
- **توضیح:** جاب روی همه‌ی کاربران حلقه می‌زند و `EmailService` جدید می‌سازد؛ با صف `sync` این عملیات داخل درخواست HTTP انجام می‌شود و timeout می‌دهد. `timeout = 600` روی صف sync بی‌اثر است.
- **راهکار:** صف `database`/`redis` + worker + پردازش دسته‌ای (chunk).
- **ریسک:** متوسط.

### 4.6 خروجی `echo` داخل سرویس پیامک — **متوسط**

- **فایل:** `app/Http/Services/Message/SMS/MeliPayamakService.php:44` و خطوط 62، 74، 89، 104، 119
- **توضیح:** نتایج SOAP مستقیم در بدنه‌ی پاسخ HTTP چاپ می‌شوند؛ بدنه‌ی redirect/JSON خراب می‌شود.
- **راهکار:** `Log::debug`.
- **ریسک:** صفر.

### 4.7 کوئری‌های هدررفته در فیلتر قیمت — **پایین**

- **فایل:** `app/Http/Controllers/Customer/HomeController.php:111-117`
- **توضیح:** چند `->get()` داخل `when()` که نتیجه‌شان دور ریخته می‌شود.
- **راهکار:** حذف `get()`ها.

---

## 5) مشکلات ظاهری و تصاویر

### 5.1 تصاویر شکسته در هدر و فوتر — **بالا**

- **فایل‌ها:** `resources/views/customer/layouts/footer.blade.php:9` (خطوط 9، 14، 19، 24، 29) و `resources/views/customer/layouts/header.blade.php:12` و خط 909
- **توضیح:** مسیرها نسبی و بدون `asset()` هستند (`src="assets/images/footer/1.png"`). `<base>` وجود ندارد و `public/assets` هم موجود نیست؛ هر 7 تصویر (لوگو + 5 آیکون پرداخت) شکسته است. فایل‌های واقعی در `public/customer-assets/images/...` هستند.
- **راهکار:** `{{ asset('customer-assets/images/footer/1.png') }}`.
- **ریسک:** صفر.

### 5.2 فاوآیکون صفر بایت — **متوسط**

- **فایل:** `public/favicon.ico` (0 بایت).

### 5.3 آواتار کاربران 1920×1080 — **متوسط**

- چهار PNG با ابعاد 1920×1080 و حجم 1.58 تا 1.66MB برای آواتار دایره‌ای کوچک.
- **راهکار:** محدودسازی ابعاد در `ImageService` هنگام آپلود (حداکثر 256px).

### 5.4 فونت‌ها

- فقط وزن Light در `public/customer-assets/css/style.css:1` تعریف شده و همان فایل دو بار در `src` تکرار شده (بار دوم با `format('truetype')` برای WOFF). چهار وزن دیگر (~250KB) بی‌استفاده و Bold مصنوعی رندر می‌شود.
- در ادمین `font-family: IranianSans` تعریف شده اما فایل Yekan بارگذاری می‌شود.

### 5.5 دارایی‌های مرده و حجیم

| مورد | حجم |
|---|---|
| `public/admin-assets/font/` — 468 فایل، فقط Yekan استفاده می‌شود | **34MB** |
| `font/collection-persian-web-font-(www.pixelboy.ir).rar` داخل webroot | **13.2MB** |
| `public/customer-assets/images/slideshow/` — 8 فایل، اسلایدر DB-driven است | 5.4MB |
| `customer-assets/images/{products,brand,ads,single-product}` | ~1MB |
| `public/1.png` | 1.36MB |

وجود فایل RAR در `public` علاوه بر حجم، ریسک افشای محتوا دارد.

### 5.6 تصاویر تکراری

- گروه 26 فایلی یکسان 800×450 PNG (104KB هرکدام، ~2.7MB) در `post-category/2024` و `product/2025`.
- `customer-assets/images/logo/` چهار فایل تکراری دارد (`1≡5`، `2≡6`، `3≡7`).

### 5.7 سه سیستم آیکون هم‌زمان

- FontAwesome 5 در پوسته مشتری، FontAwesome 6 در ادمین و FA 3.2.1 از CDN در `resources/views/customer/market/product/product.blade.php:14`.
- هر دو نسخه‌ی محلی فایل‌های `less/scss/sprites` (~2MB) را حمل می‌کنند که استفاده نمی‌شوند.

---

## 6) مشکلات کدنویسی و معماری

| # | مشکل | مکان | اهمیت |
|---|---|---|---|
| 6.1 | مسیر پروفایل مشتری بدون `auth`؛ مهمان‌ها 500 می‌گیرند | `routes/web.php:519` و `routes/web.php:543` | بالا |
| 6.2 | عملیات تغییر وضعیت روی `GET` (logout، حذف از سبد، علاقه‌مندی، وضعیت سفارش) — در معرض CSRF | `routes/web.php` خطوط 490، 504، 516، 91-92، 163-165 | متوسط |
| 6.3 | روت `remove-compare` به `addToCompare` وصل است؛ متد حذف وجود ندارد | `routes/web.php:506` | بالا |
| 6.4 | تایپو در namespaceها: `'Profiel'`، `'market'`، `permissionController::class` — خطا روی Linux | `routes/web.php:500`، `543`، `378` | متوسط |
| 6.5 | `$query->get()` داخل `when()` در فیلتر قیمت | `HomeController.php:112-116` | پایین |
| 6.6 | N+1 در `colors()` داخل حلقه‌ی Blade و در related-product | `resources/views/customer/home.blade.php:262`، `related-product.blade.php:83` | بالا |
| 6.7 | چهار متد قیمت در `CartItem` که هر کدام دوباره کوئری می‌زنند؛ محاسبه‌ی دوباره در کنترلر و ویو | `app/Models/Market/CartItem.php:37-65` | بالا |
| 6.8 | `answers()->count()` + `answers()->get()` + `$comment->user` بدون eager load | `product.blade.php` حدود 571 و 594 | متوسط |
| 6.9 | ایندکس غایب روی `comments.commentable_*`، `products.status/published_at`، `banners.position/status`، `orders.order_status` | مایگریشن‌ها | بالا |
| 6.10 | تایپوهای اسکیما: `order_items.prodcut`، `amazing_sale_objrct`، `address_id`↔`adress_id` | `2024_11_12_081642_create_order_items_table.php:7,9` | بالا |
| 6.11 | `ProductColor` فیلد `' frozen_number'` با فاصله‌ی ابتدایی | `app/Models/Market/ProductColor.php:14` | متوسط |
| 6.12 | ساخت کاربر Fortify با `'name'` که نه ستون است نه در `$fillable` | `app/Actions/Fortify/CreateNewUser.php:35-41` | بالا |
| 6.13 | سه مدل بدون `$fillable`/`$guarded`: `Province`، `City`، `OrderItemSelectedAttribute` | — | متوسط |
| 6.14 | `DatabaseSeeder` خالی و `SettingSeeder` فراخوانی نمی‌شود | `database/seeders/DatabaseSeeder.php:16` | بالا |
| 6.15 | `UserFactory` ستون حذف‌شده‌ی `name` و مدل ناموجود `Team` را ارجاع می‌دهد | `database/factories/UserFactory.php:48,71` | بالا |
| 6.16 | کد مرده: `ImageCashService` کامنت‌شده، `dd()`های کامنت‌شده، پوشه‌ی `app/Traites` | — | پایین |
| 6.17 | 49 کنترلر با مسئولیت درهم؛ `UserAdminController` کاربر+نقش+مجوز | — | متوسط |
| 6.18 | نام‌گذاری: `galley`، `/destroy/destroy/`، نام‌های ناسازگار رنگ | `routes/web.php:198-199,233` | پایین |

---

## 7) مشکلات تنظیمات

| # | مشکل | مکان | اهمیت |
|---|---|---|---|
| 7.1 | عملگر سه‌گانه به‌عنوان کلید آرایه قبل از `=>` در `config/database.php` — کار می‌کند ولی شکننده و با بررسی تکراری `extension_loaded` | `config/database.php:59-65` | متوسط |
| 7.2 | `APP_DEBUG=true` و `APP_ENV=local` | `.env:2,4` | بالا روی سرور عمومی |
| 7.3 | پیکربندی سراسری Composer نامعتبر (خطای schema) | `%APPDATA%\Composer\config.json` | متوسط |
| 7.4 | `composer audit` کار نمی‌کند — میرور runflare مشاوره‌های امنیتی را برنمی‌گرداند | `composer.lock` | بالا |
| 7.5 | هم‌زمانی mix و vite بدون بیلد؛ `package-lock` قدیمی | `webpack.mix.js`، `vite.config.js` | متوسط |
| 7.6 | `public/favicon.ico` صفر بایت | — | پایین |
| 7.7 | `style-jadid.css` به مسیر فونت ناموجود `../fonts/...` اشاره دارد (بارگذاری نمی‌شود) | `public/admin-assets/css/style-jadid.css:3` | پایین |

**نکته‌ی مثبت:** `.env` در `.gitignore` است و در مخزن نیست.

---

## 8) وضعیت تست‌ها

**تست‌ها اجرا نشدند — عمداً.**

- `phpunit.xml:24-25` تعریف `DB_CONNECTION=sqlite` و `DB_DATABASE=:memory:` را کامنت کرده است.
- تمام 14 فایل `tests/Feature` از `RefreshDatabase` استفاده می‌کنند و تست‌ها به دیتابیس MySQL واقعی وصل می‌شوند؛ اجرا کل جداول را drop و بازسازی می‌کند.

| مورد | وضعیت |
|---|---|
| تعداد تست | 32 (31 Feature + 1 Unit) |
| پوشش قابلیت‌های پروژه | صفر — همه تست‌های پیش‌فرض Jetstream |
| تست فروشگاه/سبد/سفارش/پرداخت | وجود ندارد |
| `php artisan route:list` | موفق — 321 روت |
| بوت اپ | موفق (پس از رفع `config/database.php`) |
| `composer audit` | شکست (میرور) |

---

## 9) موانع ارتقا به Laravel 13

**نیازمندی‌ها:** PHP حداقل 8.3 (محدوده 8.3–8.5) — سرور 8.5 است، OK. مسیر ارتقا اجباری: **9 → 10 → 11 → 12 → 13**.

### بسته‌های ناسازگار

| بسته | فعلی | مانع |
|---|---|---|
| `livewire/livewire` | 2.12 | حداکثر Laravel 10؛ نیاز به Livewire 4 (بازنویسی کامل) |
| `laravel/jetstream` | 2.x | فقط `illuminate ^9.21/^10`؛ نیاز به Jetstream 6 |
| `laravel/sanctum` | 2.11 | حداکثر Laravel 9؛ نیاز به Sanctum 5 |
| `laravel/tinker` | 2.x | L13 صریحاً `^3.0` |
| `phpunit/phpunit` | 9.6 | L13 صریحاً `^12.0` |
| `nunomaduro/collision` | 6.4 | نیاز به نسخه 9 |
| `spatie/laravel-ignition` | 1.x | رهاشده؛ فقط تا Laravel 9.27 |
| `fruitcake/laravel-cors` | 3.0 | رهاشده؛ از Laravel 9.2 در فریم‌ورک ادغام شده — حذف شود |
| `cviebrock/eloquent-sluggable` | 9.0 | فقط `illuminate ^9` |
| `biscolab/laravel-recaptcha` | 6.1 | حداکثر Laravel 11 |
| `nagy/laravel-rating` | 1.0 | رهاشده (2019) بدون require — باید جایگزین یا فورک شود |
| `intervention/image-laravel` | 1.3 | ✅ `^13` را پشتیبانی می‌کند |
| `barryvdh/laravel-debugbar` | 3.16 | نیاز به نسخه‌ی سازگار با 13 |

### تغییرات شکستنی مرتبط با این پروژه

1. **حذف `app/Http/Kernel.php`** در اسکلت Laravel 11+ و انتقال میدل‌ورها به `bootstrap/app.php` — این پروژه `role` و `profile.completion` را در Kernel ثبت کرده است.
2. **حذف `$namespace` از `RouteServiceProvider`** — پروژه به `Route::namespace('Admin')` و `Route::namespace('market')` تکیه دارد.
3. حذف فایل‌های config اضافی و تغییرات ساختاری `config/*` در اسکلت 11.
4. **L13:** تغییر نام `VerifyCsrfToken` به `PreventRequestForgery` و افزودن بررسی `Sec-Fetch-Site`.
5. **L13:** `session.serialization` پیش‌فرض `json` → باطل شدن نشست‌ها.
6. **L13:** تغییر پیشوند کلید کش و کوکی نشست.
7. **L10:** حداقل PHP 8.1 و تغییرات Carbon/اعتبارسنجی.
8. **L11:** تغییرات `Route::controller()` و امضای متدها؛ بازبینی `app/Providers`.
9. **PHPUnit 9→12:** بازنویسی همه‌ی تست‌ها (attribute به‌جای annotation).

### نیاز به تغییر معماری

- **Jetstream/Fortify/Livewire:** فروشگاه از `LoginRegisterController` سفارشی استفاده می‌کند، `app/Http/Livewire` وجود ندارد و هیچ ویوی فروشگاه از `x-jet-` استفاده نمی‌کند. **پیشنهاد: حذف کامل این سه** به‌جای ارتقای آن‌ها.
- **`nagy/laravel-rating`:** جایگزینی با پیاده‌سازی داخلی یا بسته‌ی فعال.

### ریسک‌ها

| ریسک | شدت |
|---|---|
| رفتار پنهان در 181 ویو بدون تست | بالا |
| تایپوهای اسکیما (`adress_id`، `prodcut`) هنگام مایگریشن | متوسط |
| شکستن جریان پرداخت زرین‌پال (وابسته به `$_GET` و SOAP) | بالا |
| از دست رفتن نشست/کش در L13 | پایین |
| نبود تست تأیید صحت پس از هر پله | بالا |

---

## 10) اولویت‌بندی اصلاحات

| اولویت | مورد | اهمیت | تلاش |
|---|---|---|---|
| P0 | حذف `Auth::loginUsingId(125)` | بحرانی | 1 دقیقه |
| P0 | چرخش کلیدهای SMS و زرین‌پال + انتقال به `.env` | بحرانی | 30 دقیقه + عملیات خارجی |
| P0 | قفل گروه `/admin` با `auth` + `role` و اصلاح `RoleMiddleware` | بحرانی | 2 ساعت |
| P0 | حذف رمز ثابت `98355154` و OTP با `random_int` | بحرانی | 1 ساعت |
| P0 | بستن IDOR تیکت/آدرس/پرداخت با Policy | بحرانی | 3 ساعت |
| P1 | اصلاح نام Rate Limiter ورود | بالا | 5 دقیقه |
| P1 | اصلاح `commentable_type` | بالا | 1 ساعت + بکاپ |
| P1 | اصلاح رابطه‌ی آدرس سفارش | بالا | 15 دقیقه |
| P1 | جستجو و صفحه «همه محصولات» | بالا | 2 ساعت |
| P1 | `validated()` + `$fillable` | بالا | 1 روز |
| P1 | تصاویر شکسته + فاوآیکون | بالا | 30 دقیقه |
| P1 | رفع `@vite` (حذف Jetstream یا بیلد) | بالا | 2 ساعت |
| P1 | قفل Laravel روی نسخه‌ی پایدار | بالا | 1 ساعت |
| P2 | ایندکس‌ها + تایپوهای اسکیما | متوسط | 2 ساعت |
| P2 | N+1 سبد/علاقه‌مندی/کامنت/related-product | متوسط | 1 روز |
| P2 | صف واقعی + chunk جاب‌ها | متوسط | 4 ساعت |
| P2 | حذف `echo`های سرویس پیامک | متوسط | 15 دقیقه |
| P2 | تبدیل GETهای مخرب به POST/DELETE | متوسط | 4 ساعت |
| P2 | `sqlite` در `phpunit.xml` + اولین تست‌ها | متوسط | 4 ساعت |
| P3 | بهینه‌سازی تصاویر و فونت‌ها (~55MB) | پایین | 4 ساعت |
| P3 | یکسان‌سازی FontAwesome | پایین | 2 ساعت |
| P3 | پاک‌سازی کد مرده و نام‌گذاری | پایین | 1 روز |
| P4 | ارتقا به Laravel 13 | بلندمدت | هفته‌ها |

---

## 11) برنامه مرحله‌بندی‌شده

**مرحله 1 — توقف خطر (1 روز)**
ورود خودکار، چرخش اعتبارنامه‌ها، بستن روت‌های ادمین، رمز ثابت، Rate Limiter.

**مرحله 2 — صحت عملکرد (2–3 روز)**
IDORها، جستجو، رابطه‌ی آدرس، کامنت‌ها، تصاویر شکسته، فاوآیکون، خطای `@vite`.

**مرحله 3 — داده و مدل (2–3 روز)**
`commentable_type`، تایپوهای `prodcut`/`objrct`، ایندکس‌ها، `$fillable`، `validated()`، Seeder و Factory. **بکاپ کامل قبل از هر مایگریشن.**

**مرحله 4 — کارایی (2 روز)**
Eager loading، کش دسته‌بندی بازگشتی، صف و worker، ارسال دسته‌ای.

**مرحله 5 — دارایی‌ها و رابط (1–2 روز)**
حذف 34MB فونت مرده و فایل RAR، حذف اسلایدر بی‌استفاده، بهینه‌سازی آواتارها، وزن‌های IRANSans، یکسان‌سازی آیکون‌ها.

**مرحله 6 — پایداری و تست (3–4 روز)**
قفل وابستگی‌ها، سالم‌سازی `composer.lock`، `sqlite` برای تست، تست مسیرهای اصلی، CI.

**مرحله 7 — ارتقا (پروژه‌ی جدا)**
حذف Jetstream/Livewire/Fortify، سپس 9→10→11→12→13 با تست در هر پله و محیط staging.

---

## 12) جمع‌بندی

سه مانع اصلی پیش از هر کار دیگری باید برطرف شود:

1. **دسترسی کامل بدون احراز هویت** به پنل مدیریت و ورود خودکار همه به یک حساب.
2. **اعتبارنامه‌های واقعی داخل مخزن** (SMS و درگاه پرداخت).
3. **نبود تست برای قابلیت‌های واقعی** همراه با وابستگی به شاخه‌ی `9.x-dev` لاراول.

ارتقا به Laravel 13 پیش از پاک‌سازی این سه مورد، ریسک را چند برابر می‌کند و توصیه نمی‌شود.

---

### منابع

- Laravel 13.x Release Notes — https://laravel.com/framework/docs/releases
- Laravel 13.x Upgrade Guide — https://laravel.com/framework/docs/upgrade
- Laravel 13: New Features, PHP Version & Upgrade Guide — https://laracopilot.com/blog/laravel-13/
