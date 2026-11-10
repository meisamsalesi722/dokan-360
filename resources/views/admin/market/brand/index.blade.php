@extends('admin.layouts.master')



@section('head-tag')
<title>برند ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">برند ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>برند ها</h5>

      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.brand.create')}}" class="btn btn-info btn-sm">ایجاد برند</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>نام فارسی برند</th>
              <th>نام انگلیسی برند</th>
              <th>لوگو</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($brands as $brand)

        <tr>
          <th>{{$loop->iteration}}</th>
          <td>{{$brand->persian_name ?? ''}}</td>
          <td>{{$brand->original_name ?? ''}}</td>
<td>
    @if($brand->logo)
        <img
            src="{{ asset($brand->logo['indexArray'][$brand->logo['currentImage']]) }}"
            class="max-height-2rem"
            alt="{{ $brand->persian_name }}"
            width="100"
            height="50"
        >
        @else
        تصویری وارد نشده است
    @endif
</td>

          <td class="width-16-rem text-left">

          <a href="{{route('admin.market.brand.edit', $brand->id)}}"
            class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
          <form class="d-inline" action="{{route('admin.market.brand.destroy', $brand->id)}}"
            method="post">
            @csrf
            {{method_field('delete')}}

            <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i>
            حذف</button>
          </form> \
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

@section('script')

@include('admin.alert.sweetalert.delete-confirm' , ['className' => 'delete'])
@endsection
