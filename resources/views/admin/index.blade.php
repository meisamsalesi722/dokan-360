@extends('admin.layouts.master')


@section('head-tag')
<title>داشبورد اصلی</title>
@endsection


@section('content')

<section class="row">
  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.market.order.all') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-custom-yellow text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['paid_revenue']) }} تومان</h5>
              <p>درآمد پرداخت شده</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-chart-line"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.market.order.all') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-custom-green text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['orders_today']) }}</h5>
              <p>سفارش‌های امروز</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-shopping-cart"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.market.order.all') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-custom-pink text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['orders_awaiting']) }}</h5>
              <p>سفارش در انتظار بررسی</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-hourglass-half"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.market.order.unpaid') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-custom-blue text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['orders_unpaid']) }}</h5>
              <p>سفارش پرداخت نشده</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-credit-card"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.market.product.index') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-danger text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['products']) }}</h5>
              <p>محصولات</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-box-open"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.user.customer.index') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-success text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['customers']) }}</h5>
              <p>مشتریان</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-users"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.content.comment.index') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-warning text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['comments_pending']) }}</h5>
              <p>دیدگاه در انتظار تایید</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-comments"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>

  <section class="col-lg-3 col-md-6 col-12 box-body">
    <a href="{{ route('admin.ticket.openTickets') }}" class="text-decoration-none d-block mb-4">
      <section class="card bg-primary text-white">
        <section class="card-body">
          <section class="d-flex justify-content-between">
            <section class="info-box-body">
              <h5>{{ priceFormat($stats['tickets_open']) }}</h5>
              <p>تیکت باز</p>
            </section>
            <section class="info-box-icon">
              <i class="fas fa-headset"></i>
            </section>
          </section>
        </section>
        <section class="card-footer info-box-footer">
          <i class="fas fa-clock mx-2"></i>بروز رسانی در : {{ jalaliDate(now(), '%Y/%m/%d - %H:%M') }}
        </section>
      </section>
    </a>
  </section>
</section>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>دسترسی سریع</h5>
        <p>مدیریت بخش‌های اصلی فروشگاه</p>
      </section>
      <section class="body-content">
        <a href="{{ route('admin.market.order.all') }}" class="btn btn-info btn-sm m-1">سفارش‌ها</a>
        <a href="{{ route('admin.market.product.index') }}" class="btn btn-info btn-sm m-1">محصولات</a>
        <a href="{{ route('admin.market.brand.index') }}" class="btn btn-info btn-sm m-1">برندها</a>
        <a href="{{ route('admin.market.category.index') }}" class="btn btn-info btn-sm m-1">دسته‌بندی‌ها</a>
        <a href="{{ route('admin.user.customer.index') }}" class="btn btn-info btn-sm m-1">مشتریان</a>
        <a href="{{ route('admin.content.comment.index') }}" class="btn btn-info btn-sm m-1">دیدگاه‌ها</a>
        <a href="{{ route('admin.ticket.index') }}" class="btn btn-info btn-sm m-1">تیکت‌ها</a>
        <a href="{{ route('admin.setting.index') }}" class="btn btn-info btn-sm m-1">تنظیمات</a>
      </section>
    </section>
  </section>
</section>

@endsection
