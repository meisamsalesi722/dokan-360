@extends('customer.layouts.master-two-col')

@section('head-tag')
  <title>لیست علاقه مندی های شما</title>
@endsection


@section('content')
     <!-- start body -->
    <section class="">
        <section id="main-body-two-col" class="container-xxl body-container">
            <section class="row">
                
                 @include('customer.layouts.partials.profile-sidebar')

                <main id="main-body" class="main-body col-md-9">
                    <section class="content-wrapper bg-white p-3 rounded-2 mb-2">

                        <!-- start vontent header -->
                        <section class="content-header mb-4">
                            <section class="d-flex justify-content-between align-items-center">
                                <h2 class="content-header-title">
                                    <span>لیست علاقه های من</span>
                                </h2>
                                <section class="content-header-link">
                                    <!--<a href="#">مشاهده همه</a>-->
                                </section>
                            </section>
                        </section>
                        <!-- end vontent header -->

                        @forelse(auth()->user()->products as $product)

                        <section class="cart-item d-flex py-3">
                            <section class="cart-img align-self-start flex-shrink-1"><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async"></section>
                            <section class="align-self-start w-100">
                                <p class="fw-bold">{{ $product->name }}</p>

                                    @if ($product->marketable_number > 0)
                                        <p><i class="fa fa-store-alt cart-product-selected-store me-1"></i> <span>کالا موجود در انبار</span></p>
                                            @else 
                                            <p><i class="fa fa-store-alt cart-product-selected-store me-1"></i> <span>کالا ناموجود</span></p>

                                    @endif                                
                                
                                <section>
                                    <form action="{{ route('customer.profile.my-favorites.delete', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="border-0 bg-transparent p-0 text-decoration-none cart-delete"><i class="fa fa-trash-alt"></i> حذف از لیست علاقه ها</button>
                                    </form>
                                </section>
                            </section>


                            <section class="align-self-end flex-shrink-1">

                                @if($product->activeAmazingSales() != null)
                                <section class="cart-item-discount text-danger text-nowrap mb-1">تخفیف {{ $product->activeAmazingSales()->percentage }}%</section>

                                <section class="text-nowrap fw-bold">
                                    <del>{{ priceFormat($product->price) }}</del>
                                    <span> | {{ priceFormat( $product->price -  $product->price * ($product->activeAmazingSales()->percentage /100))  }}</span> تومان</section>
                                    @else

                                    
                                <section class="text-nowrap fw-bold">
                                    <span>{{ priceFormat( $product->price)  }}</span> تومان</section>


                                @endif


                            </section>
                        </section>

                        @empty

                            <section class="order-item">
                              <section class="d-flex justify-content-between">
                                <p>محصولی یافت نشد </p>
                              </section>
                            </section>

                        @endforelse



                    </section>
                </main>
            </section>
        </section>
    </section>
    <!-- end body -->



@endsection


