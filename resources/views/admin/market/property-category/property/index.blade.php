@extends('admin.layouts.master')



@section('head-tag')
    <title>فرم کالا</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">فرم کالا</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>فرم کالا</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.property.create' , $category->id)}}" class="btn btn-info btn-sm">ایجاد فرم کالا جدید</a>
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
              <th>واحد اندازه گیری</th>
              <th>دسته والد</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($category_attributes as $category_attribute)
            
            <tr>
              <th>{{$loop->iteration}}</th>
              <td>{{$category_attribute->name}}</td>
              <td>{{$category_attribute->unit}}</td>
              <td>{{$category_attribute->category->name}}</td>
              <td class="width-16-rem text-left">
                
                <a href="{{route('admin.market.value.index' , ['category' => $category->id , 'categoryAttribute' => $category_attribute->id])}}" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> ویژگی ها</a>
                <a href="{{route('admin.market.property.edit' , [ 'category' => $category->id , 'categoryAttribute' => $category_attribute->id])}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.market.property.destroy', [ 'category' => $category->id , 'categoryAttribute' => $category_attribute->id])}}" method="post">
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
