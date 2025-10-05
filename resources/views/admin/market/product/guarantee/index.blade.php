@extends('admin.layouts.master')



@section('head-tag')
<title>گارانتی ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.market.product.index')}}">کالا ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">گارانتی ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>گارانتی ها</h5>

      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <div>
          <a href="{{route('admin.market.guarantee.create', $product->id)}}" class="btn btn-info btn-sm">ایجاد گارانتی</a>
          <a href="{{route('admin.market.product.index')}}" class="btn btn-info btn-sm">برگشت</a>
        </div>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover ">
          <thead>
            <tr>
              <th>#</th>
              <th>نام کالا</th>
              <th>گارانتی کالا</th>
              <th>قیمت</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>

            @foreach ($product->guarantees as $guarantee)
        <tr>
          <th>{{$loop->iteration}}</th>
          <th>{{$product->name}}</th>
          <td>{{$guarantee->name}}</td>
          <th>{{$guarantee->price_increase}} تومان</th>

          <th class="{{-- width-5-rem --}} text-left">

          <form class="d-inline"
            action="{{route('admin.market.guarantee.destroy', ['product' => $product->id, 'guarantee' => $guarantee->id])}}"
            method="post">

            @csrf
            {{method_field('delete')}}
            <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i>
            حذف</button>
          </form>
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

@section('script')

@include('admin.alert.sweetalert.delete-confirm', ['className' => 'delete'])
@endsection