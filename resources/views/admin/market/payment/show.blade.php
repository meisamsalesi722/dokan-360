@extends('admin.layouts.master')


@section('head-tag')
    <title>نمایش پرداخت</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.comment.index') }}">پرداخت</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">نمایش پرداخت</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5>نمایش پرداخت</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.payment.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section class="card mb-3">
        <section class="card-header text-white bg-custom-yellow">
          {{$payment->user->FullName}} - {{$payment->user->id }}
        </section>
        <section class="card-body">
          <h5 class="card-title">مبلغ(تومان) : {{$payment->paymentable->amount}}</h5>
          <p class="card-title"> درگاه : {{$payment->paymentable->gateway?? '--'}}</p>
          <p class="card-text">شماره پرداخت : {{$payment->paymentable->transaction_id ?? '--'}}</p>
          <p class="card-text">تاریخ پرداخت : {{$payment->paymentable->pay_date ?? '--'}}</p>
          <p class="card-text">دریافت کننده : {{$payment->paymentable->cash_receiver ?? '--'}}</p>
        </section>
      </section>




    </section>
  </section>
</section>



@endsection