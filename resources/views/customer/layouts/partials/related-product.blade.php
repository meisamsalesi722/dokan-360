 

     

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

             @forelse ($relatedProducts as $relatedProduct)

          <section class="item">
            <section class="lazyload-item-wrapper">
              <section class="product">
                <section class="product-add-to-cart">
                  <form action="{{ route('customer.sales-process.add-to-cart', $relatedProduct->slug) }}" method="post" class="d-inline">
                    @csrf
                    <input type="hidden" name="number" value="1">
                    <button type="submit" class="border-0 bg-transparent p-0" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به سبد خرید">
                      <i class="fa fa-cart-plus"></i>
                    </button>
                  </form>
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
                <img class="" src="{{ $relatedProduct->imageUrl() }}" alt="{{ $relatedProduct->name }}" loading="lazy" decoding="async">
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
                      @foreach ($relatedProduct->colors as $color)

                        <section class="product-colors-item" style="background-color: {{ $color->color }};"></section>

                      @endforeach
                    </section>
                  </a>
                </section>
              </section>
            </section>

 
   @empty
     محصولی یافت نشد
 @endforelse

        </section>
        </section>
      </section>
      </section>
    </section>
    </section>
  </section>
  <!-- end product lazy load -->
