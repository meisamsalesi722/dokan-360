@extends('customer.layouts.master-one-col' )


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

                            @if (request()->categories)
                            <span class="d-inline-block border p-1 rounded bg-light">
                                دسته : <span class="badge bg-info text-dark">"کتاب"</span>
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

                        <section class="sort ">
                            <span>مرتب سازی بر اساس : </span>
                            <a class="btn {{ request()->sort == 2 ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products' , ['category' => request()->category ? request()->category->id : null ,'search' => request()->search , 'sort' => '2' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}">گران ترین</a>
                            <a class="btn {{ request()->sort == 1 ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products' , ['category' => request()->category ? request()->category->id : null,'search' => request()->search , 'sort' => '1' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}">جدیدترین</a>
                            <a class="btn {{ request()->sort == 3 ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products' , ['category' => request()->category ? request()->category->id : null,'search' => request()->search , 'sort' => '3' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}">ارزان ترین</a>
                            <a class="btn {{ request()->sort == 4 ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products' , ['category' => request()->category ? request()->category->id : null,'search' => request()->search , 'sort' => '4' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}">پربازدیدترین</a>
                            <a class="btn {{ request()->sort == 5 ? 'btn-info' : 'btn-light' }} btn-sm px-1 py-0" href="{{ route('customer.products' , ['category' => request()->category ? request()->category->id : null,'search' => request()->search , 'sort' => '5' , 'min_price' => request()->min_price , 'max_price' => request()->max_price , 'brands' => request()->brands]) }}">پرفروش ترین</a>
                        </section>


                        <section class="main-product-wrapper row my-4" >

                        @forelse($products as $product)

                        <section class="col-md-3 p-0">
                            
                                <section class="product">
                                    <section class="product-add-to-cart"><a href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به سبد خرید"><i class="fa fa-cart-plus"></i></a></section>
                                    <section class="product-add-to-favorite"><a href="#" data-bs-toggle="tooltip" data-bs-placement="left" title="افزودن به علاقه مندی"><i class="fa fa-heart"></i></a></section>
                                    <a class="product-link" href="{{ route('customer.market.product' ,  $product->slug) }}">
                                        <section class="product-image">
                                            @if($product->image)
                                                <img class="" src="{{ asset($product->image['indexArray'][$product->image['currentImage']]) }}" alt="">
                                            @endif    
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

