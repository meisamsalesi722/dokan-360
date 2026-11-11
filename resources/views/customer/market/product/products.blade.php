@extends('customer.layouts.master-one-col' )

@php
    $pageTitle = $category ? $category->name : 'فروشگاه';
    if (request()->search) {
        $pageTitle = 'جستجو برای ' . request()->search . ' | ' . $pageTitle;
    }
    $pageDescription = $category && $category->description
        ? Str::limit(strip_tags($category->description), 155)
        : 'خرید آنلاین ' . ($category ? $category->name : 'محصولات') . ' با قیمت مناسب و ارسال سریع';
@endphp

@section('head-tag')
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
@endsection

@section('content')
     <!-- start body -->
    <section class="">
        <section id="main-body-two-col" class="container-xxl body-container">
            <section class="row">
            @include('customer.layouts.partials.sidebar')
                <main id="main-body" class="main-body col-md-9">
                    <section class="content-wrapper bg-white p-3 rounded-2 mb-2">


                        <section class="filters mb-3">
                            @if (request()->search)
                            
                            <span class="d-inline-block border p-1 rounded bg-light">
                                نتیجه جستجو برای : 
                                <span class="badge bg-info text-dark">"{{ request()->search }}"</span>
                            </span>

                            @endif
                            
                            @if (request()->brands)
                            <span class="d-inline-block border p-1 rounded bg-light">
                                برند : 
                                <span class="badge bg-info text-dark">{{ implode(' , ' ,  $sellectedBrandsArray) }}</span>
                            </span>
                            @endif

                            @if ($category)
                            <span class="d-inline-block border p-1 rounded bg-light">
                                دسته : <span class="badge bg-info text-dark">{{ $category->name }}</span>
                            </span>
                            @endif

                            @if (request()->min_price)
                            <span class="d-inline-block border p-1 rounded bg-light">
                                قیمت از : <span class="badge bg-info text-dark">{{ request()->min_price }} تومان</span>
                            </span>
                            @endif

                            @if (request()->max_price)
                            <span class="d-inline-block border p-1 rounded bg-light">
                                قیمت تا : <span class="badge bg-info text-dark">{{ request()->max_price }} تومان</span>
                            </span>
                            @endif

                        </section>

                        @php
                            $sortQuery = array_filter([
                                'category' => $category?->slug,
                                'search' => request()->search,
                                'min_price' => request()->min_price,
                                'max_price' => request()->max_price,
                                'brands' => request()->brands,
                            ], fn ($value) => $value !== null && $value !== '');

                            $sortOptions = [
                                '2' => 'گران ترین',
                                '1' => 'جدیدترین',
                                '3' => 'ارزان ترین',
                                '4' => 'پربازدیدترین',
                                '5' => 'پرفروش ترین',
                            ];
                        @endphp
                        <section class="sort ">
                            <span>مرتب سازی بر اساس : </span>
                            @foreach ($sortOptions as $sortValue => $sortLabel)
                                <a class="btn {{ (string) request()->sort === (string) $sortValue ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products', array_merge($sortQuery, ['sort' => $sortValue])) }}">{{ $sortLabel }}</a>
                            @endforeach
                        </section>


                        <section class="main-product-wrapper row my-4" >

                        @forelse($products as $product)

                        <section class="col-md-3 p-0">
                            
                                <section class="product">
                                    <section class="product-add-to-cart">
                                        <form action="{{ route('customer.sales-process.add-to-cart', $product->slug) }}" method="post" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="number" value="1">
                                            <button type="submit" class="border-0 bg-transparent p-0" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به سبد خرید"><i class="fa fa-cart-plus"></i></button>
                                        </form>
                                    </section>
                                    <section class="product-add-to-favorite">
                                        <button type="button" class="border-0 bg-transparent p-0" data-url="{{ route('customer.market.product.add-to-favorite', $product) }}" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی"><i class="fa fa-heart"></i></button>
                                    </section>
                                    <a class="product-link" href="{{ route('customer.market.product' ,  $product->slug) }}">
                                        <section class="product-image">
                                            <img class="" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
                                        </section>
                                        <section class="product-colors"></section>
                                        <section class="product-name"><h3>{{ $product->name }}</h3></section>
                                        <section class="product-price-wrapper">
                                            <section class="product-price">{{ priceFormat($product->price) }}</section>
                                        </section>
                                    </a>
                                </section>
                        </section>


                        @empty
                          <h2 class="text-danger">محصولی یافت نشد</h2>
                        @endforelse


                            

                            


                            

                            <section class="col-12">
                                <section class="my-4 d-flex justify-content-center">
                                    <nav>
                                        <!-- <ul class="pagination">
                                            <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        </ul> -->
                                        {{ $products->links() }}
                                    </nav>
                                </section>
                            </section>

                        </section>


                    </section>
                </main>
            </section>
        </section>
    </section>
    <!-- end body -->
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

