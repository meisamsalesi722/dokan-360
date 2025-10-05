@extends('customer.layouts.master-two-col')

@section('head-tag')
  <title>{{ $product->name }}</title>
  <style>
    /***
 *  Simple Pure CSS Star Rating Widget Bootstrap 4 
 * 
 *  www.TheMastercut.co
 *  
 ***/

@import url(//netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css);



.starrating > input {display: none;}  /* Remove radio buttons */

.starrating > label:before { 
  content: "\f005"; /* Star */
  margin: 2px;
  font-size: 2em;
  font-family: FontAwesome;
  display: inline-block; 
}

.starrating > label
{
  color: #222222; /* Start color when not clicked */
}

.starrating > input:checked ~ label
{ color: #ffca08 ; } /* Set yellow color when star checked */

.starrating > input:hover ~ label
{ color: #ffca08 ;  } /* Set yellow color when star hover */


    .font-10 {
    font-size: .8rem;

    }
    .opacity-65{
        opacity: 65%;
        transition: all 0.5s;
    }
    .opacity-65 > i{
        font-size: 1rem;
    }
    .opacity-65:hover{
        opacity: 100%;
    }
  </style>
@endsection
@section('content')

  <!-- start cart -->
  <form action="{{ route('customer.sales-process.add-to-cart' , $product) }}" method="post" class="product-info">
          @csrf
  <section class="mb-4">
    <section class="container-xxl">
    <section class="row">
      <section class="col">
      <!-- start vontent header -->
      <section class="content-header">
        <section class="d-flex justify-content-between align-items-center">
        <h2 class="content-header-title">
          <span>{{ $product->name }}</span>
        </h2>
        <section class="content-header-link">
          <!--<a href="#">مشاهده همه</a>-->
        </section>
        </section>
      </section>

      <section class="row mt-4">
        <!-- start image gallery -->
        <section class="col-md-4">
        <section class="content-wrapper bg-white p-3 rounded-2 mb-4">
          <section class="product-gallery">
          <section class="product-gallery-selected-image mb-3">

            @php
              $imageGalleries = $product->images()->get();
              $images = collect();
              $images->push($product->image);
              foreach($imageGalleries as $image){
              $images->push($image->image);
              }
            @endphp

              


            <img src="{{ asset($images->first()['indexArray'][$images->first()['currentImage']]) }}" alt="">
          </section>


          <section class="product-gallery-thumbs">

            @foreach ($images as $key => $image)
            <img class="product-gallery-thumb"
        src="{{ asset($image['indexArray'][$image['currentImage']]) }}"
        alt="{{ asset($image['indexArray'][$image['currentImage']]) . '-' . ($key + 1) }}"
        data-input="{{ asset($image['indexArray'][$image['currentImage']]) }}">
      @endforeach

          </section>
          </section>
        </section>
        </section>
        <!-- end image gallery -->

        <!-- start product info -->
        <section class="col-md-5">

        <section class="content-wrapper bg-white p-3 rounded-2 mb-4">

          <!-- start vontent header -->
          <section class="content-header mb-3">
          <section class="d-flex justify-content-between align-items-center">
            <h2 class="content-header-title content-header-title-small">
            {{ $product->name }}
            </h2>
            <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
            </section>
          </section>
          </section>

          <section class="product-info">



            @php
              $colors = $product->colors()->get();
            @endphp


            @if ($colors->count() != 0)

              <p><span>رنگ انتخواب شده  :<span id="selected_color_name">{{ $colors->first()->color_name }}</span></span></p>


              <p>
                @foreach ($colors as $key => $color)

                  <label for="{{ 'color_' . $color->id }}" style="background-color: {{$color->color ?? '#fffff'}};" class="product-info-colors me-1"
                  data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $color->color_name }}"></label>

                  <input class="d-none" type="radio" name="color" id="{{ 'color_' . $color->id }}" value="{{ $color->id }}" data-color-name="{{ $color->color_name }}" data-color-price="{{ $color->price_increase }}" @if($key == 0) checked @endif>

                @endforeach
              </p>
            @endif



            @php
              $guarantees = $product->guarantees()->get();
            @endphp

            @if ($guarantees->count() != 0)

              <p><i class="fa fa-shield-alt cart-product-selected-warranty me-1"></i>
                <select name="guarantee" id="guarantee">
                    @foreach ($guarantees as $guarantee)
                      <option value="{{ $guarantee->id }}" data-guarantee-price="{{ $guarantee->price_increase }}">{{ $guarantee->name }}</option>
                    @endforeach
                </select>
              </p>

            @endif
            <p>
            <i class="fa fa-store-alt cart-product-selected-store me-1"></i>
            @if ($product->marketable_number > 0 )

            <span>کالا موجود در انبار</span>

            @else
            <span>کالا ناموجود </span>
            @endif
            </p>

            <section class="d-flex">
              <!-- favorite -->
          <section class="product-add-to-favorite-top position-relative top-0 ">
            @guest
            <button type="button" class="btn btn-light  btn-sm text-decoration-none"   data-url="{{ route('customer.market.product.add-to-favorite',$product) }}">
              <i class="fa fa-heart text-dark"></i>
               افزودن به علاقه مندی
            </button>
            @endguest

              @auth
                @if($product->users->contains(auth()->user()->id))
                <button type="button" class="btn btn-light  btn-sm text-decoration-none"  data-url="{{ route('customer.market.product.add-to-favorite',$product) }}" >
                  <i class="fa fa-heart text-danger"></i>
                    حذف از علاقه مندی
                </button>
                @else
                <button type="button" class="btn btn-light  btn-sm text-decoration-none"   data-url="{{ route('customer.market.product.add-to-favorite',$product) }}">
                  <i class="fa fa-heart"></i>
                    افزودن به علاقه مندی
                </button>
                @endif
             @endauth
        </section>
          


              <!-- compare -->
          <section class="product-add-to-compare position-relative top-0 px-2">
            @guest
            <button type="button" class="btn btn-light  btn-sm text-decoration-none"   data-url="{{ route('customer.market.product.add-to-compare',$product) }}">
              <i class="fa fa-exchange-alt text-dark"></i>
               افزودن به مقایسه 
            </button>
            @endguest

              @auth

                @if($product->compares->contains(function($compare , $key){ 
                   if(auth()->user()->compare){
                    return $compare->id === auth()->user()->compare->id;
                   }else{
                    return false;
                   };
                  
                }))
                <button type="button" class="btn btn-light  btn-sm text-decoration-none"  data-url="{{ route('customer.market.product.add-to-compare',$product) }}" >
                  <i class="fa fa-exchange-alt text-danger"></i>
                    حذف از مقایسه
                </button>
                @else
                <button type="button" class="btn btn-light  btn-sm text-decoration-none"   data-url="{{ route('customer.market.product.add-to-compare',$product) }}">
                  <i class="fa fa-exchange-alt"></i>
                    افزودن به مقایسه
                </button>
                @endif
             @endauth
        </section>
</section>


          <section>
            <section class="cart-product-number d-inline-block my-2">
              <button class="cart-number cart-number-down" type="button">-</button>
              <input type="number" id="number" name="number" min="1" max="5" step="1" value="1" readonly="readonly">
              <button class="cart-number cart-number-up" type="button">+</button>
            </section>
          </section>


          <p class="mb-3 mt-5">
            <i class="fa fa-info-circle me-1"></i>کاربر گرامی خرید شما هنوز نهایی نشده است. برای ثبت سفارش و تکمیل
            خرید باید ابتدا آدرس خود را انتخاب کنید و سپس نحوه ارسال را انتخاب کنید. نحوه ارسال انتخابی شما محاسبه
            و به این مبلغ اضافه شده خواهد شد. و در نهایت پرداخت این سفارش صورت میگیرد. پس از ثبت سفارش کالا بر
            اساس نحوه ارسال که شما انتخاب کرده اید کالا برای شما در مدت زمان مذکور ارسال می گردد.
          </p>
          </section>
        </section>

        </section>
        <!-- end product info -->

        <section class="col-md-3">
        <section class="content-wrapper bg-white p-3 rounded-2 cart-total-price">
          <section class="d-flex justify-content-between align-items-center">
          <p class="text-muted">قیمت کالا</p>
          <p class="text-muted"><span id="product_price" data-product-original-price="{{ $product->price }}">{{ priceFormat($product->price) }}</span><span class="small">تومان</span></p>
          </section>

@php
$amazingSale = $product->activeAmazingSales();
@endphp

@if(!empty($amazingSale))

<section class="d-flex justify-content-between align-items-center">
          <p class="text-muted">تخفیف کالا</p>
          <p class="text-danger fw-bolder"><span id="product-discount-percentage" data-product-discount-percentage="{{ ($amazingSale->percentage/100) }}">{{ priceFormat($product->price * ($amazingSale->percentage/100)) }}</span><span class="small"> تومان </span></p>
          </section>
          @endif

@if ($guarantees->count() != 0)


<section class="d-flex justify-content-between align-items-center">
          <p class="text-muted">گارانتی</p>
          <p class="text-danger fw-bolder"><span id="product-guarantee-price"></span><span class="small"> تومان </span></p>
          </section>
          @endif

          <section class="border-bottom mb-3"></section>

          <section class="d-flex justify-content-end align-items-center">
          <p class="fw-bolder"><span id="final-price"></span><span class="small"> تومان </span></p>
          </section>

          <section class="">
          @if ($product->marketable_number > 0)
          <button id="next-level"  class="btn btn-danger d-block w-100" type="submit"">افزودن به سبد خرید</button>
            @else
            <a id="next-level" class="btn btn-secondary d-block disabled">کالا ناموجود</a>

            @endif
          </section>
        </section>
        </section>
      </section>
      </section>
    </section>

    </section>
    </form>

    <!-- end cart -->



  <!-- start product lazy load -->
  <section class="mb-4">
    <section class="container-xxl">
    <section class="row">
      <section class="col">
      <section class="content-wrapper bg-white p-3 rounded-2">
        <!-- start vontent header -->
        <section class="content-header">
        <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title">
          <span>کالاهای مرتبط</span>
          </h2>
          <section class="content-header-link">
          <!--<a href="#">مشاهده همه</a>-->
          </section>
        </section>
        </section>
        <!-- start vontent header -->
        <section class="lazyload-wrapper">
        <section class="lazyload light-owl-nav owl-carousel owl-theme">

          @foreach ($relatedProducts as $relatedProduct)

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
                    <button type="button"  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite' ,$relatedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                      <i class="fa fa-heart "></i>
                    </button>
                  </section>

                @endguest

                @auth

                  @if ($relatedProduct->users->contains(auth()->user()->id))

                    <section class="product-add-to-favorite">
                      <button type="button"  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite',$relatedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="حذف از علاقه مندی">
                        <i class="fa fa-heart text-danger "></i>
                      </button>
                    </section>

                  @else

                    <section class="product-add-to-favorite">
                      <button type="button"  class="btn bg-light btn-sm text-decoration-none opacity-65" data-url="{{ route('customer.market.product.add-to-favorite' ,$relatedProduct) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی">
                        <i class="fa fa-heart "></i>
                      </button>
                    </section>

                  @endif



                @endauth
              <a class="product-link" href="{{ route('customer.market.product' , $relatedProduct->slug) }}">
              <section class="product-image">
                <img class="" src="{{ asset($relatedProduct->image['indexArray'][$relatedProduct->image['currentImage']]) }}" alt="{{ $relatedProduct->title }}">
              </section>
              <section class="product-colors"></section>
              <section class="product-name"><h3>{{ Str::limit($relatedProduct->name ,20 ) }}</h3></section>
                <section class="product-price-wrapper">
                  <section class="product-discount">
                    <!-- <span class="product-old-price">6,895,000 </span>
                    <span class="product-discount-amount">10%</span> -->
                  </section>
                  <section class="product-price">{{ priceFormat($relatedProduct->price) }} تومان</section>
                  </section>
                    <section class="product-colors">
                      @foreach ($relatedProduct->colors()->get() as $color)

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

  <!-- start description, features and comments -->
  <section class="mb-4">
    <section class="container-xxl">
    <section class="row">
      <section class="col">
      <section class="content-wrapper bg-white p-3 rounded-2">
        <!-- start content header -->
        <section id="introduction-features-comments" class="introduction-features-comments">
        <section class="content-header">
          <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title">
            <span class="me-2"><a class="text-decoration-none text-dark" href="#introduction">معرفی</a></span>
            <span class="me-2"><a class="text-decoration-none text-dark" href="#features">ویژگی ها</a></span>
            <span class="me-2"><a class="text-decoration-none text-dark" href="#comments">دیدگاه ها</a></span>
            <span class="me-2"><a class="text-decoration-none text-dark" href="#rating">امتیاز ها</a></span>
          </h2>
          <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
          </section>
          </section>
        </section>
        </section>
        <!-- start content header -->

        <section class="py-4">

        <!-- start vontent header -->
        <section id="introduction" class="content-header mt-2 mb-4">
          <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title content-header-title-small">
            معرفی
          </h2>
          <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
          </section>
          </section>
        </section>
        <section class="product-introduction mb-4">
        {!! $product->introduction !!}

        </section>

        <!-- start vontent header -->
        <section id="features" class="content-header mt-2 mb-4">
          <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title content-header-title-small">
            ویژگی ها
          </h2>
          <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
          </section>
          </section>
        </section>
        <section class="product-features mb-4 table-responsive">

          <table class="table table-bordered border-white">
            <!-- @foreach ($product->values()->get() as $value)

            <tr>
              <td>{{ $value->attribute->name }}</td>
              <td>{{ json_decode($value->value)->value . ' ' . $value->attribute->unit }}</td>
            </tr>
            @endforeach -->

            @foreach ($product->metas()->get() as $meta)

            <tr>
              <td>{{ $meta->meta_key }}</td>
              <td>{{ $meta->meta_value }}</td>
            </tr>
            @endforeach
          </table>

        </section>

        <!-- start vontent header -->
        <section id="comments" class="content-header mt-2 mb-4">
          <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title content-header-title-small">
            دیدگاه ها
          </h2>
          <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
          </section>
          </section>
        </section>
        <section class="product-comments mb-4">

          <section class="comment-add-wrapper">
          <button class="comment-add-button" type="button" data-bs-toggle="modal" data-bs-target="#add-comment"><i
            class="fa fa-plus"></i> افزودن دیدگاه</button>
          <!-- start add comment Modal -->
          <section class="modal fade" id="add-comment" tabindex="-1" aria-labelledby="add-comment-label"
            aria-hidden="true">
            <section class="modal-dialog">
            <section class="modal-content">
              <section class="modal-header">
              <h5 class="modal-title" id="add-comment-label"><i class="fa fa-plus"></i> افزودن دیدگاه</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </section>
              @guest
              <section class="modal-body">
                <p>کاربر گرامی برای ثبت نظر ابتدا وارد حساب کاربری خود شوید</p>
                <p>لینک ثبت نام/ورود
                  <a href="{{ route('auth.customer.login-register-form') }}">اینجا کلیک کنید</a>
                </p>
              </section>
              @endguest
              @auth
                <section class="modal-body">
                <form class="row" action="{{ route('customer.market.addCcomment' , $product) }}" method="post">
                @csrf

                  <!-- <section class="col-6 mb-2">
                  <label for="first_name" class="form-label mb-1">نام</label>
                  <input type="text" class="form-control form-control-sm" id="first_name"
                    placeholder="نام ...">
                  </section>

                  <section class="col-6 mb-2">
                  <label for="last_name" class="form-label mb-1">نام خانوادگی</label>
                  <input type="text" class="form-control form-control-sm" id="last_name"
                    placeholder="نام خانوادگی ...">
                  </section> -->

                  <section class="col-12 mb-2">
                  <label for="comment" class="form-label mb-1">دیدگاه شما</label>
                  <textarea class="form-control form-control-sm" id="comment" placeholder="دیدگاه شما ..."
                    rows="4" name="body"></textarea>
                  </section>

                </section>
                <section class="modal-footer py-1">
                  <button type="submit" class="btn btn-sm btn-primary">ثبت دیدگاه</button>
                  <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">بستن</button>
                </section>

              </form>
              @endauth

            </section>
            </section>
          </section>
          </section>

          @foreach($product->activeComments() as $comment)

          <section class="product-comment">
          <section class="product-comment-header d-flex justify-content-start">
            <section class="product-comment-date">{{ jalaliDate($comment->created_at) }}</section>
            @php
              $author = $comment->user;
            @endphp
            <section class="product-comment-title">
              @if (empty($author->first_name) && empty($author->last_name))
              ناشناس
              @else
              {{ $author->fullName }}

              @endif

            </section>
          </section>
          <section class="product-comment-body @if($comment->answers()->count() > 0) border-bottom @endif">
            {!! $comment->body !!}
          </section>


           @foreach($comment->answers()->get() as $commentAnswer)

          <section class="product-comment ms-5">
          <section class="product-comment-header d-flex justify-content-start">
            <section class="product-comment-date">{{ jalaliDate($commentAnswer->created_at) }} در جواب به{{ $author->fullName }}</section>
            @php
              $author = $commentAnswer->user;
            @endphp
            <section class="product-comment-title">
              @if (empty($author->first_name) && empty($author->last_name))
              ناشناس
              @else
              {{ $author->fullName }}

              @endif

            </section>
          </section>
          <section class="product-comment-body @if($commentAnswer->answers()->count() > 0) border-bottom @endif">
            {!! $commentAnswer->body !!}
          </section>
          </section>

          @endforeach
          </section>

          @endforeach




        </section>

              <!-- ------------------------------------------ -->
        

        <!-- start rating -->
        <section id="rating" class="content-header mt-2 mb-4">
          <section class="d-flex justify-content-between align-items-center">
          <h2 class="content-header-title content-header-title-small">
            امتیاز ها
          </h2>
          <section class="content-header-link">
            <!--<a href="#">مشاهده همه</a>-->
          </section>
          </section>
        </section>

        @auth
        <section class="product-rating mb-4">
          
          <div class="container">
            
            @if(auth()->user()->isUserPurchedProduct($product->id)->count() > 0)
            <h5 class="text-danger ">امتیاز خود را به این محصول را انتخواب نمایید</h5>
            <form class="starrating risingstar d-flex justify-content-end flex-row-reverse align-items-center" action="{{ route('customer.market.addRate' , $product) }}" method="post">
              @csrf
              <div class="mx-3">
                <button class="btn btn-info btn-sm ">ثبت امتیاز</button>
              </div> 
              <input type="radio" id="star5" name="rating" value="5" /><label for="star5" title="5 star"></label>
              <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 star"></label>
                <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 star"></label>
                <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 star"></label>
                <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"></label>
                
              </form>
              <hr>
              @else
              <h6 class="text-danger my-2">شما اجازه ثبت امتیاز ندارید - ابتدا باید محصول را خریداری نمایید</h6>
              <hr>
              @endif
              
              <div>
                <h6>میانگین امتیاز : {{$product->ratingsAvg() == null ? 'برای این محصول امتیازی ثبت نشده است' : number_format($product->ratingsAvg() , 1 , '/')}}</h6>

                <h6>میانگین امتیاز : {{$product->ratingsAvg() == null ? 'شما اولین امتیاز را ثبت نمایید' : number_format($product->ratingsCount() , 1 , '/')}}</h6>
              </div>
            </div>	
            

        </section>
        
        @endauth

        @guest
              <section class="modal-body">
                <p>کاربر گرامی برای ثبت امتیاز ابتدا وارد حساب کاربری خود شوید</p>
                <p>لینک ثبت نام/ورود
                  <a href="{{ route('auth.customer.login-register-form') }}">اینجا کلیک کنید</a>
                </p>
              </section>
              @endguest
        


        
        </section>

      </section>
      </section>
    </section>
    </section>
  </section>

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

  <!-- end description, features and comments -->

@endsection

@section('script')
          <script>
              $(document).ready(function(){
                bill();

              //input color
              $('input[name="color"]').change(function(){
                bill();
              })
              //input guarantee
              $('select[name="guarantee"]').change(function(){
                bill();
              })
              //input cart-number
              $('.cart-number').click(function(){
                bill();
              })
            })

              function bill(){
                if($('input[name="color"]:checked').length != 0 ){
                  var selected_color = $('input[name="color"]:checked');
                  $("#selected_color_name").html(selected_color.attr('data-color-name'))
                }

                //price cumputing
                var selected_color_price = 0
                var selected_guarantee_price = 0
                var number = 1
                var product_discount_price= 0
                var product_original_price = parseFloat($('#product_price').attr('data-product-original-price'));


                if($('input[name="color"]:checked').length != 0 ){
                  selected_color_price = parseFloat(selected_color.attr('data-color-price'));
                }

                if($('#guarantee option:selected').length != 0 ){
                  selected_guarantee_price = parseFloat($('#guarantee option:selected').attr('data-guarantee-price'));
                }

                if($('#number').val() > 0){
                    number = parseFloat($('#number').val());
                }

                if($('#product-discount-percentage').length != 0){
                  product_discount_percentage = parseFloat($('#product-discount-percentage').attr('data-product-discount-percentage'));
                }

                // finall price
                var product_price = product_original_price + selected_color_price + selected_guarantee_price;
                var product_discount_peice = product_price * product_discount_percentage
                var final_price = number * (product_price - product_discount_peice);



                $('#product_price').html(toFarsiNumber(product_price))
                $('#product-discount-percentage').html(toFarsiNumber(product_discount_peice))
                $('#final-price').html(toFarsiNumber(final_price))
                $('#product-guarantee-price').html(toFarsiNumber(selected_guarantee_price))
              }

              function toFarsiNumber(number){
                const farsiDigits = ['۰' ,'۱' , '۲' ,'۳' ,'۴' ,'۵' ,'۶' ,'۷' ,'۸' ,'۹'];
                // add comma
                number = new Intl.NumberFormat().format(number);
                //convert to farsi
                return number.toString().replace(/\d/g, x =>farsiDigits[x])

              }
          </script>

<script>
        $('.product-add-to-favorite button').click(function(){
          alert('hi')
            var url = $(this).attr('data-url');
            var element = $(this);
            $.ajax({
                url : url,
                success : function(result){
                    if(result.status == 1){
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

<script>
    $('.product-add-to-favorite-top button').click(function(){
        var url = $(this).attr('data-url');
        var element = $(this);
        $.ajax({
            url : url,
            success : function(result){
                if(result.status == 1){
                    $(element).html('<i class="fa fa-heart text-danger"></i> حذف از علاقه مندی ها');
                    $(element).children().addClass('text-danger');



                }else if(result.status == 2){
                  $(element).html('<i class="fa fa-heart text-danger"></i> افزودن به علاقه مندی ها');
                  $(element).children().removeClass('text-danger');



                }else if(result.status == 3){
                    $('.toast').toast('show')
                }
            }
        })


    })
</script>

<script>
    $('.product-add-to-compare button').click(function(){
        var url = $(this).attr('data-url');
        var element = $(this);
        $.ajax({
            url : url,
            success : function(result){
                if(result.status == 1){
                    $(element).html('<i class="fa fa-exchange-alt text-danger"></i> حذف از مقایسه');
                    $(element).children().addClass('text-danger');



                }else if(result.status == 2){
                  $(element).html('<i class="fa fa-exchange-alt text-danger"></i> افزودن به مقایسه');
                  $(element).children().removeClass('text-danger');



                }else if(result.status == 3){
                    $('.toast').toast('show')
                }
            }
        })


    })
</script>

<script>

//start product introduction, features and comment
$(document).ready(function() {
    var s = $("#introduction-features-comments");
    var pos = s.position();
    $(window).scroll(function() {
        var windowpos = $(window).scrollTop();

        if (windowpos >= pos.top) {
            s.addClass("stick");
        } else {
            s.removeClass("stick");
        }
    });
});
//end product introduction, features and comment
</script>


@endsection
