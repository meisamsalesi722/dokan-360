@extends('admin.layouts.master')



@section('head-tag')
  <title>پرداخت ها </title>
@endsection


@section('content')
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">پرداخت ها</li>
    </ol>
  </nav>


  <section class="row">
    <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
      <h5>پرداخت ها </h5>

      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
      <a href="" class="btn btn-info btn-sm disabled">ایجاد پرداخت جدید</a>
      <div class="max-with-16-rem">
        <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
      </div>
      </scetion>

      <section class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
        <tr>
          <th>#</th>
          <th>کد تراکنش</th>
          <th>بانک</th>
          <th>پرداخت کننده</th>
          <th>وضعیت پرداخت</th>
          <th>نوع پرداخت</th>
          <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($payments as $payment)

          <tr>
            <th>{{ $loop->iteration }}</th>
            <td>{{ $payment->paymentable->transaction_id ?? '--'}}</td>
            <td>{{ $payment->paymentable->gateway ?? '--' }}</td>
            <td>{{ $payment->user->fullName }}</td>
            <td>@if($payment->status == 0) پرداخت نشده @elseif($payment->status == 1) پرداخت ش
      د               ه @elseif($payment->status == 2) باطل شده @else برگشت داده شده @endif</td>
            <td> @if($payment->type == 0) انلاین @elseif($payment->type == 1) افلاین @else پرداخت در محل @endif</td>
            <td class="width-8-rem text-left">

            <a href="{{ route('admin.market.payment.show' , $payment->id) }}" class="btn btn-info btn-sm"><i class="fa fa-edit"></i> مشاهده</a>


            <td class="{{-- width-5-rem --}} text-left">
            <div class="dropdown">
            <a href="" class="btn btn-success btn-sm btn-block dropdown-toggle" role="button"
            id="dropdownMenuLink" data-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-tools"></i>عملیات
            </a>
            <div class="dropdown-menu" aria-label="dropdownMenuLink">
            <form action="{{ route('admin.market.payment.canceled', $payment->id) }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="dropdown-item text-right"><i class="fa fa-window-close "></i> باطل کردن </button>
            </form>
            <form action="{{ route('admin.market.payment.returned', $payment->id) }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="dropdown-item text-right"><i class="fa fa-undo "></i> برگرداندن </button>
            </form>
            <form action="{{ route('admin.market.payment.payed', $payment->id) }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="dropdown-item text-right"><i class="fa fa-check"></i> پرداخت شده </button>
            </form>
            <form action="{{ route('admin.market.payment.notPayed', $payment->id) }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="dropdown-item text-right"><i class="fa fa-edit"></i> پرداخت نشده </button>
            </form>
            </div>
            </div>
            </td>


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