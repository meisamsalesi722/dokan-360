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
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>دسته والد</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($categories as $category)
            
            <tr>
              <th>{{$loop->iteration}}</th>
              <td>{{$category->name}}</td>
              <td class="width-16-rem text-left">
                    <a href="{{route('admin.market.property.index' , $category->id)}}" class="btn btn-light btn-sm"><i class="fa fa-edit"></i> ویژگی های دسته</a>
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
