@extends('customer.layouts.master-two-col')

@section('head-tag')
    <title>لیست مقایسه های شما</title>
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
                                    <span>لیست مقایسه های من</span>
                                </h2>
                                <section class="content-header-link">
                                    <!--<a href="#">مشاهده همه</a>-->
                                </section>
                            </section>
                        </section>
                        <!-- end vontent header -->

                        <table class="table table-bordered">
                            <thead>
                                <td>عکس محصول</td>
                                <td>نام محصول</td>
                                <td>قیمت محصول</td>
                                <td>ویژگی های محصول</td>

                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr>
                                        <td><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" width="100" height="100" loading="lazy" decoding="async"></td>
                                        <td>
                                            {{ Str::limit($product->name , 40) }}   <br>
                                            <form action="{{ route('customer.market.product.remove-compare', $product) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="border-0 bg-transparent p-0 text-decoration-none ms-4 cart-delete"><i class="fa fa-trash-alt"></i> حذف از سبد</button>
                                            </form>
                                            
                                         </td>
                                        <td>{{ priceFormat($product->price) }} تومان </td>
                                        <td>
        
                                            @foreach ($product->metas()->get() as $meta)
                                            
                                            {{ $meta->meta_key }} :
                                            {{ $meta->meta_value . $meta->unit}}
                                            @if($product->category && $product->category->attributes->isNotEmpty())
                                                {{ $product->category->attributes[0]->unit }}
                                            @endif



                                        </br>
                                            @endforeach
                                        </td>
                                        
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </section>
                </main>
            </section>
        </section>
    </section>
    <!-- end body -->



@endsection