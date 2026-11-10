@extends('customer.layouts.master-one-col' )

@section('head-tag')
<title>فروشگاه آمازون</title>
<style>
    .font-10{
        font-size: .8rem;
    }
    .opacity-65{
        opacity: 65%;
        transition: all 0.5s;
    }
    .opacity-65:hover{
        opacity: 100%;
    }
    .opacity-65 > i{
        font-size: 1rem;
    }
</style>
@endsection
@section('content')
        <!-- start slideshow -->
        <section class="container-xxl my-4">
            <section class="row">
                <section class="col-md-8 pe-md-1 ">
                    <section id="slideshow" class="owl-carousel owl-theme">

                    @foreach ($slideShowImages as $slideShowImage)
                    
                    
                        <section class="item">
                            <a class="w-100 d-block h-auto text-decoration-none" href="{{ urldecode($slideShowImage->url) }}">
                                <img class="w-100 rounded-2 d-block h-auto" src="{{ asset($slideShowImage->image) }}" alt="{{ $slideShowImage->title }}">
                            </a>
                        </section>
                    
                    @endforeach
                    
                    
                </section>
                </section>
                <section class="col-md-4 ps-md-1 mt-2 mt-md-0">
                    @foreach ($topBanners as $topBanner)
                    
                    <section class="mb-2">
                        <a href="{{ urldecode($topBanner->url) }}" class="d-block">
                            <img class="w-100 rounded-2" src="{{ asset($topBanner->image) }}" alt="{{$topBanner->title}}">
                        </a>
                    </section>
                    
                    @endforeach
                </section>
            </section>
        </section>
        <!-- end slideshow -->



        <!-- start product lazy load -->
        <section class="mb-3">
            <section class="container-xxl" >
                <section class="row">
                    <section class="col">
                        <section class="content-wrapper bg-white p-3 rounded-2">
                            <!-- start vontent header -->
                            <section class="content-header">
                                <section class="d-flex justify-content-between align-items-center">
                                    <h2 class="content-header-title">
                                        <span>پربازدیدترین کالاها</span>
                                    </h2>
                                    <section class="content-header-link">
                                        <a href="{{ route('customer.products' , ['sort' => 4]) }}">مشاهده همه</a>
                                    </section>
                                </section>
                            </section>
                            <!-- start vontent header -->
                            <section class="lazyload-wrapper" >
                                <section class="lazyload light-owl-nav owl-carousel owl-theme">
                                    @foreach ($mostVisitedProducts as $mostVisitedProduct)
                                    

                                    <section class="item">
                                        <section class="lazyload-item-wrapper">
                                            <section class="product">
                                                <section class="product-add-to-cart">
                                                    <a href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به سبد خرید">
                                                        <i class="fa fa-cart-plus"></i>
                                                    </a>
                                                </section>
                                                @guest

                                                    <section class="product-add-to-favorite">
                                                        <button  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite' ,$mostVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                                                            <i class="fa fa-heart "></i>
                                                        </button>
                                                    </section>

                                                @endguest

                                                @auth

                                                @if ($mostVisitedProduct->is_favorite)
                                                
                                                    <section class="product-add-to-favorite">
                                                        <button  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite',$mostVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="حذف از علاقه مندی">
                                                            <i class="fa fa-heart text-danger "></i>
                                                        </button>
                                                    </section>

                                                @else

                                                    <section class="product-add-to-favorite">
                                                            <button  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite' ,$mostVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                                                                <i class="fa fa-heart "></i>
                                                            </button>
                                                    </section>

                                                @endif

                                            

                                                @endauth 
                                                <a class="product-link" href="{{ route('customer.market.product' , $mostVisitedProduct->slug) }}">
                                                    <section class="product-image">
                                                        @if($mostVisitedProduct->image)
                                                            <img class="" src="{{ asset($mostVisitedProduct->image['indexArray'][$mostVisitedProduct->image['currentImage']]) }}" alt="{{ $mostVisitedProduct->title }}">
                                                        @endif
                                                    </section>
                                                    <section class="product-colors"></section>
                                                    <section class="product-name"><h3>{{ Str::limit($mostVisitedProduct->name ,20 ) }}</h3></section>
                                                    <section class="product-price-wrapper">
                                                        <section class="product-discount">
                                                            <!-- <span class="product-old-price">6,895,000 </span>
                                                            <span class="product-discount-amount">10%</span> -->
                                                        </section>
                                                        <section class="product-price">{{ priceFormat($mostVisitedProduct->price) }} تومان</section>
                                                    </section>
                                                    <section class="product-colors">
                                                        @foreach ($mostVisitedProduct->colors as $color)
                                                        
                                                        <section class="product-colors-item" style="background-color: {{ $color->color }};"></section>
                                                        
                                                        @endforeach
                                                    </section>
                                                </a>
                                            </section>
                                        </section>
                                    </section>
                                    
                                    @endforeach
                                    

                                </section>
                            </section>
                        </section>
                    </section>
                </section>
            </section>
        </section>
        <!-- end product lazy load -->



        <!-- start ads section -->
        <section class="mb-3">
            <section class="container-xxl">
                <!-- two column-->
                <section class="row py-4">
                    @foreach ($middleBanners as $middleBanner)
                    <section class="col-12 col-md-6 mt-2 mt-md-0">
                        <a href="{{ urldecode($middleBanner->url) }}" class="d-block">
                            <img class="d-block rounded-2 w-100" src="{{ $middleBanner->image }}" alt="{{ $middleBanner->title }}">
                        </a>
                    </section>
                    
                    @endforeach
                </section>

            </section>
        </section>
        <!-- end ads section -->


        <!-- start product lazy load -->
        <section class="mb-3">
            <section class="container-xxl" >
                <section class="row">
                    <section class="col">
                        <section class="content-wrapper bg-white p-3 rounded-2">
                            <!-- start vontent header -->
                            <section class="content-header">
                                <section class="d-flex justify-content-between align-items-center">
                                    <h2 class="content-header-title">
                                        <span>پیشنهاد آمازون به شما</span>
                                    </h2>
                                    <section class="content-header-link">
                                        <a href="{{ route('customer.products' , ['sort' => 5]) }}">مشاهده همه</a>
                                    </section>
                                </section>
                            </section>
                            <!-- start vontent header -->
                            <section class="lazyload-wrapper" >
                                <section class="lazyload light-owl-nav owl-carousel owl-theme">

                                    
                                @foreach ($offerVisitedProducts as $offerVisitedProduct)
                                    

                                    <section class="item">
                                        <section class="lazyload-item-wrapper">
                                            <section class="product">
                                                <!-- <section class="product-add-to-cart"><a href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به سبد خرید"><i class="fa fa-cart-plus"></i></a></section> -->
                                                @guest

                                                    <section class="product-add-to-favorite">
                                                        <button  class="btn bg-light btn-sm text-decoration-none opacity-65 " data-url="{{ route('customer.market.product.add-to-favorite' ,$offerVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                                                            <i class="fa fa-heart "></i>
                                                        </button>
                                                    </section>

                                                @endguest

                                                @auth

                                                @if (@$offerVisitedProduct->users->contains(auth()->user()->id))
                                                
                                                    <section class="product-add-to-favorite">
                                                        <button  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite',$offerVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="حذف از علاقه مندی">
                                                            <i class="fa fa-heart text-danger "></i>
                                                        </button>
                                                    </section>

                                                @else

                                                    <section class="product-add-to-favorite">
                                                            <button  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite' ,$offerVisitedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                                                                <i class="fa fa-heart "></i>
                                                            </button>
                                                    </section>

                                                @endif

                                            

                                                @endauth
                                                <a class="product-link" href="{{ route('customer.market.product' , $offerVisitedProduct->slug) }}">
                                                    <section class="product-image">
                                                        @if($offerVisitedProduct->image)
                                                            <img class="" src="{{ asset($offerVisitedProduct->image['indexArray'][$offerVisitedProduct->image['currentImage']]) }}" alt="{{ $offerVisitedProduct->title }}">
                                                        @endif
                                                    </section>
                                                    <section class="product-colors"></section>
                                                    <section class="product-name"><h3>{{ Str::limit($offerVisitedProduct->name ,20 ) }}</h3></section>
                                                    <section class="product-price-wrapper">
                                                        <section class="product-discount">
                                                            <!-- <span class="product-old-price">6,895,000 </span>
                                                            <span class="product-discount-amount">10%</span> -->
                                                        </section>
                                                        <section class="product-price">{{ priceFormat($offerVisitedProduct->price) }} تومان</section>
                                                    </section>
                                                    <section class="product-colors">
                                                        @foreach ($offerVisitedProduct->colors as $color)
                                                        
                                                        <section class="product-colors-item" style="background-color: {{ $color->color }};"></section>
                                                        
                                                        @endforeach
                                                        
                                                    </section>
                                                </a>
                                            </section>
                                        </section>
                                    </section>
                                    
                                    @endforeach

                                </section>
                            </section>
                        </section>
                    </section>
                </section>
            </section>
        </section>
        <!-- end product lazy load -->


        <!-- start ads section -->

        @if (!empty($bottomBanner))
        
        
        <section class="mb-3">
            <section class="container-xxl">
                <!-- one column -->
                <section class="row py-4">
                    <section class="col">
                    <a href="{{ urldecode($bottomBanner->url) }}" class="d-block">
                        <img class="d-block rounded-2 w-100" src="{{ $bottomBanner->image }}" alt="{{ $bottomBanner->title }}">
                    </a>
                    </section>
                </section>
                
            </section>
        </section>

        @endif

        <!-- end ads section -->



        <!-- start brand part-->
        <section class="brand-part mb-4 py-4">
            <section class="container-xxl">
                <section class="row">
                    <section class="col">
                        <!-- start vontent header -->
                        <section class="content-header">
                            <section class="d-flex align-items-center">
                                <h2 class="content-header-title">
                                    <span>برندهای ویژه</span>
                                </h2>
                            </section>
                        </section>
                        <!-- start vontent header -->
                        <section class="brands-wrapper py-4" >
                            <section class="brands dark-owl-nav owl-carousel owl-theme">
                                @foreach ($brands as $brand)
                                
                                <section class="item">
                                    <section class="brand-item">
                                        <a href="{{ route('customer.products' , ['brands[]' => $brand->id]) }}">
                                            @if($brand->logo)
                                                <img class="rounded-2" src="{{ $brand->logo['indexArray'][$brand->logo['currentImage']] }}" alt="{{ $brand->title }}">
                                            @endif
                                        </a>
                                    </section>
                                </section>
                                
                                @endforeach
                                
                            </section>
                        </section>
                    </section>
                </section>
            </section>
        </section>
        <!-- end brand part-->

        {{-- <section class="position-fixed p-4 flex-row-reverse" style="z-index: 1000000; left: 0; top: 3rem; width: 26rem; max-width: 80%;">
            <section class="toast" data-delay="7000">
                <section class="toast-body py-3 d-flex text-dark bg-info">
                    <strong class="ml-auto">
                        <p>برای افرودن کالا به لیست علاقه مندی ها باید ابتدا وارد حساب کاربری خود شوید</p> <br>
                    <a href="{{ route('auth.customer.login-register-form') }}" class="text-dark">ثبت نام/ورود</a>
                    </strong>
                   
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </section>

            </section>
        </section> --}}

        <section class="position-fixed p-4 flex-row-reverse" style="z-index: 1000000; right: 0; top: 3rem; width: 26rem; max-width: 80%;">

            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 10000000000;" >
                <div id="liveToast" class="toast" role="alert" data-delay="7000" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-info">
                        <strong class="me-auto text-dark">فروشگاه</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        <p class="text-dark">برای افرودن کالا به لیست علاقه مندی ها باید ابتدا وارد حساب کاربری خود شوید</p>
                        <a href="{{ route('auth.customer.login-register-form') }}" class="text-dark">ثبت نام/ورود</a>
                    </div>
                </div>
            </div>

        </section>


@endsection



@section('script')

    <script>
        $('.product-add-to-favorite button').click(function(){
            var url = $(this).attr('data-url');
            var element = $(this);
            $.ajax({
                url : url,
                type : 'POST',
                success : function(result){
                    if(result.status == 1){;
                        $(element).children().addClass('text-danger');
                        $(element).attr('data-original-title' , 'حذف از علاقه مندی ');
                        $(element).attr('data-bs-original-title' , 'حذف از علاقه مندی ');
                       

                    }else if(result.status == 2){
                        $(element).children().removeClass('text-danger');
                        $(element).attr('data-original-title' , 'افزودن به علاقه مندی ');
                        $(element).attr('data-bs-original-title' , 'افزودن به علاقه مندی ');
                        
                    }else if(result.status == 3){
                        $('.toast').toast('show')
                    }
                }
            })
            
            
        })
    </script>

@endsection

