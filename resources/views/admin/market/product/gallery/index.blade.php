@extends('admin.layouts.master')



@section('head-tag')
<title>گالری محصول</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.market.product.index')}}">کالا ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">گالری محصول</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>گالری محصول</h5>

      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <div>
          <a href="{{route('admin.market.gallery.create', $product->id)}}" class="btn btn-info btn-sm">افزودن عکس</a>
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
              <th>تصویر</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>

            @foreach ($product->images as $image)
        <tr>
          <th>{{$loop->iteration}}</th>
          <th>{{$product->name}}</th>
          <th><img src="{{asset($image->image['indexArray'][$image->image['currentImage']])}}" alt="" width="80" height="40"></th>


          <th class="{{-- width-5-rem --}} text-left">

          <form class="d-inline"
            action="{{route('admin.market.gallery.destroy', ['product' => $product->id, 'gallery' => $image->id])}}"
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