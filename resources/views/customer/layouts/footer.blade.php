    <!-- start footer -->
    <footer class="footer">
        <section class="container-xxl my-4">
            <section class="row">
                <section class="col">
                    <section class="footer-shop-features d-md-flex justify-content-md-around align-items-md-center">

                        <section class="footer-shop-features-item">
                            <img src="{{ asset('customer-assets/images/footer/1.png') }}" alt="">
                            <section class="text-center">امکان تحویل اکسپرس</section>
                        </section>

                        <section class="footer-shop-features-item">
                            <img src="{{ asset('customer-assets/images/footer/2.png') }}" alt="">
                            <section class="text-center">امکان پرداخت در محل</section>
                        </section>

                        <section class="footer-shop-features-item">
                            <img src="{{ asset('customer-assets/images/footer/3.png') }}" alt="">
                            <section class="text-center">7 روز هفته، 24 ساعته</section>
                        </section>

                        <section class="footer-shop-features-item">
                            <img src="{{ asset('customer-assets/images/footer/4.png') }}" alt="">
                            <section class="text-center">7 روز ضمانت بازگشت کالا</section>
                        </section>

                        <section class="footer-shop-features-item">
                            <img src="{{ asset('customer-assets/images/footer/5.png') }}" alt="">
                            <section class="text-center">ضمانت اصل بودن کالا</section>
                        </section>

                    </section>
                </section>
            </section>
            <section class="row">
                <section class="col-md">
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.home') }}">صفحه اصلی</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.products') }}">فروشگاه</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.sales-process.cart') }}">سبد خرید</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.my-favorites') }}">لیست علاقه‌مندی</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.my-compare') }}">مقایسه محصولات</a></section>
                </section>

                <section class="col-md">
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.profile') }}">پروفایل کاربری</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.orders') }}">سفارشات من</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.my-favorites') }}">علاقه‌مندی‌ها</a></section>
                    <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.profile.my-compare') }}">لیست مقایسه</a></section>
                </section>

                <section class="col-md">
                    @foreach ($footerCategories as $footerCategory)
                        <section><a class="text-decoration-none text-muted d-inline-block my-2" href="{{ route('customer.products', ['category' => $footerCategory->slug]) }}">{{ $footerCategory->name }}</a></section>
                    @endforeach
                </section>

                <section class="col-md-5">
                    <section>
                        <section class="text-dark fw-bold">خرید با اطمینان</section>
                        <section class="text-muted footer-intro my-3">
                            پرداخت امن، ضمانت اصل بودن کالا و ۷ روز بازگشت وجه؛ پشتیبانی ۲۴ ساعته در تمام روزهای هفته.
                        </section>
                        <a class="btn btn-danger btn-sm" href="{{ route('customer.products') }}">شروع خرید</a>
                    </section>
                </section>
            </section>
            <section class="row my-5">
                <section class="col">
                    <section class="fw-bold">شرکت آمازون</section>
                    <section class="text-muted footer-intro">ما همواره تلاش می کنیم بهترین خدمات را به مشتریان آمازون ارائه کنیم. به شما کمک می کنیم بهترین انتخاب را داشته باشید و با اطمینان خاطر خرید را انجام بدهید و در کوتاه ترین زمان ممکن کالای خود را دریافت کنید. همچنین ما 24 ساعته در هفت روز هفته به مشتریان مان خدمات ارائه می دهیم. و 7 روز ضمانت برگشت برای تمامی کالاها داریم.</section>
                </section>
            </section>

            <section class="row border-top pt-4">
                <section class="col">
                    <section class="text-muted footer-intro text-center">کلیه حقوق این وبسایت متعلق به شرکت آمازون می باشد.</section>
                </section>
            </section>
        </section>
    </footer>
    <!-- end footer -->