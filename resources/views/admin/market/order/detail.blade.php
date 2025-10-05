@extends('admin.layouts.master')



@section('head-tag')
    <title> جزئیات سفارشات</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.order.all') }}">سفارشات</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">جزئیات سفارشات</li>
  </ol>

  
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>جزئیات سفارشات</h5>


      <section class="table-responsive">
        <table class="table table-striped table-hover h-150px">
          <thead>
            <tr>
              <th>#</th>
              <th>نام محصول</th>
              <th>درصد فروش فوق‌العالده</th>
              <th>مبلغ فروش فوق‌العاده</th>
              <th>تعداد</th>
              <th>جمع قیمت محصول</th>
              <th>مبلغ نهایی</th>
              <th>رنگ</th>
              <th>گارانتی</th>
              <th>ویژگی ها</th>
             
            </tr>
          </thead>
          <tbody>

@foreach ($order->orderItems as $item)

            <tr>
              <th>{{$loop->iteration}}</th>
              <th>{{ $item->singleProduct->name ?? '--'}}</th>
              <th>{{ $item->amazingSale->percentage ?? '--'}}</th>
              <th>{{ $item->amazing_sale_discount_amount ?? '--' }} تومان</th>
              <th>{{ $item->number }}</th>
              <th>{{ $item->final_product_price ?? '--'}}تومان</th>
              <th>{{ $item->final_total_price ?? '--'}}تومان</th>
              <th>{{ $item->color->color_name ?? '--'}}</th>
              <th>{{ $item->guarantee->name ?? '--'}}</th>
              <th>
                @forelse($item->orderItemAttributes as $attribute)

                {{ $attribute->categoryAttribute->name ?? '--' }} : {{ json_decode($attribute->categoryAttributeValue->value)->value ?? '--'}} <br>
                

                @empty
                --

                @endforelse
              </th>
              
              
              
            </tr>
            
            @endforeach
            
          </tbody>
        </table>
      </section>

    </section>
  </section>
</section>
@endsection