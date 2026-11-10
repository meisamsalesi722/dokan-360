@extends('admin.layouts.master')



@section('head-tag')
    <title>سفارشات</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">سافرشات</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>سفارشات</h5>
        
      </section>
      <scetion class="d-flex justify-content-end align-items-center mt-4 mb-2 pb-2 border-bottom">
        {{-- <a href="{{route('admin.market.brand.create')}}" class="btn btn-info btn-sm">ایجاد برند</a> --}}
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover h-150px">
          <thead>
            <tr>
              <th>#</th>
              <th>کد سفارش</th>
              <th>مجموع مبلغ سفارش (بدون تخفیف)</th>
              <th>مجموع تمامی مبالغ تخفیف</th>
              <th>مبلغ تخفیف همه محصولات</th>
              <th>مبلغ نهایی</th>
              <th>وضعیت پرداخت</th>
              <th>شیوه پرداخت</th>
              <th>بانک</th>
              <th>وضعیت ارسال</th>
              <th>شیوه ارسال</th>
              <th>وضعیت سفارش</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>

@foreach ($orders as $order)

<tr>
              <th>{{$loop->iteration}}</th>
              <th>{{ $order->id }}</th>
              <th>{{ $order->order_final_amount }}تومان</th>
              <th>{{ $order->order_discount_amount }}تومان</th>
              <th>{{ $order->order_total_products_discount_amount }}تومان</th>
              <th>{{ $order->order_final_amount -  $order->order_discount_amount}}تومان</th>
              <th>{{ $order->payment_status_value }}</th>
              <th>{{ $order->payment_type_value }}</th>
              <th>{{ $order->payment->paymentable->gateway ?? '--' }}</th>
              
              <th>{{ $order->delivery_status_value }}</th>
              <th>{{ $order->delivery->name }}</th>
              <td>{{ $order->order_status_value }}</td>
              
              <td class="{{-- width-5-rem --}} text-left">
                <div class="dropdown">
                  <a href="" class="btn btn-success btn-sm btn-block dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-tools"></i>عملیات
                  </a>
                  <div class="dropdown-menu" aria-label="dropdownMenuLink">
                    <a href="{{ route('admin.market.order.show' , $order->id) }}" class="dropdown-item text-right"><i class="fa fa-images"></i>مشاهده فاکتور</a>
                    <form action="{{ route('admin.market.order.changeSendStatus' , $order->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="dropdown-item text-right"><i class="fa fa-list-ul"></i> تغییر وضعیت ارسال</button>
                    </form>
                    <form action="{{ route('admin.market.order.changeOrderStatus' , $order->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="dropdown-item text-right"><i class="fa fa-edit"></i> تغییر وضعیت سفارش</button>
                    </form>
                    <form action="{{ route('admin.market.order.cancelOrder' , $order->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="dropdown-item text-right"><i class="fa fa-window-close"></i> باطل کردن سفارش</button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
            
            @endforeach
            
          </tbody>
        </table>
      </section>

    </section>
  </section>
</section>
@endsection