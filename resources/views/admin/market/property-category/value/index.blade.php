@extends('admin.layouts.master')



@section('head-tag')
    <title>مقدار فرم کالا</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.market.property.index' , request()->category)}}">فرم کالا</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">مقدار فرم کالا</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5> مقدار فرم کالا</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <div>
        <a href="{{route('admin.market.value.create' , ['category'=> request()->category,$categoryAttribute->id])}}" class="btn btn-info btn-sm">ایجاد مقدار فرم کالا جدید</a>
        <a href="{{route('admin.market.property.index' , request()->category)}}" class="btn btn-info btn-sm">برگشت</a>
        </div>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>عنوان فرم</th>
              <th>نام محصول</th>
              <th>مقدار</th>
              <th>افزایش قیمت</th>
              <th>نوع</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($categoryAttribute->values as $value)
            
            <tr>
              <th>{{$loop->iteration}}</th>
              <td>{{$categoryAttribute->name}}</td>
              <td>{{$value->product->name}}</td>
              <td>{{json_decode($value->value)->value}}</td>
              <td>{{json_decode($value->value)->price_increase}}</td>
              <td>{{$value->type == 0 ? 'ساده' : 'انتخابی'}}</td>
              <td class="width-16-rem text-left">
                
                
                <a href="{{route('admin.market.value.edit' , ['categoryAttribute' => $categoryAttribute->id, 'value' => $value->id , 'category' => request()->category])}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.market.value.destroy' , ['categoryAttribute' => $categoryAttribute->id, 'value' => $value->id , 'category' => request()->category])}}" method="post"> 
                  @csrf
                  {{method_field('delete')}}
                  
                  <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i> حذف</button>
                </form>          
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
