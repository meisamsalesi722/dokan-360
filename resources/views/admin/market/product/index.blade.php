@extends('admin.layouts.master')



@section('head-tag')
    <title>کالا ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">کالا ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>کالا ها</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.product.create')}}" class="btn btn-info btn-sm">ایجاد کالا</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>نام کالا</th>
              <th>تصویر کالا</th>
              <th>قیمت</th>
              <th>دسته</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>

          @foreach ($products as $product)
          
          <tr>
            <th>{{$loop->iteration}}</th>
            <th>{{$product->name}}</th>
            <td>
              @if($product->image)
                <img src="{{asset($product->image['indexArray'][$product->image['currentImage']])}}" class="max-height-2rem" alt="">
              
                @else
                  تصویری وارد نشده است
                @endif
            </td>
            <th>{{$product->price}} تومان</th>
            <th>{{$product->category->name}}</th>
              
            <td class="{{-- width-5-rem --}} text-left">
              <div class="dropdown">
                <a href="" class="btn btn-success btn-sm btn-block dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-expanded="false">
                  <i class="fa fa-tools"></i>عملیات
                </a>
                <div class="dropdown-menu" aria-label="dropdownMenuLink">
                  <a href="{{route('admin.market.gallery.index' , $product->id)}}" class="dropdown-item text-right"><i class="fa fa-images"></i>گالری</a>
                  <a href="{{route('admin.market.color.index' , $product->id)}}" class="dropdown-item text-right"><i class="fa fa-list-ul"></i> رنگ کالا</a>
                  <a href="{{route('admin.market.guarantee.index' , $product->id)}}" class="dropdown-item text-right"><i class="fa fa-shield-alt"></i> گارانتی کالا</a>
                  <a href="{{route('admin.market.product.edit' , $product->id)}}" class="dropdown-item text-right"><i class="fa fa-edit"></i> ویرایش</a>
                  <form action="{{route('admin.market.product.destroy', $product->id)}}" method="post">
                  
                  @csrf
                  {{method_field('delete')}}
                    <button type="submit" class="dropdown-item text-right delete"><i class="fa fa-window-close"></i> حذف</button>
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

@section('script')

@include('admin.alert.sweetalert.delete-confirm' , ['className' => 'delete'])
@endsection
