@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش فرم کالا</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.property.index' , $category->id) }}">فرم کالا</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش فرم کالا</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش فرم کالا</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.property.index' , $category->id)}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.market.property.update' , ['category' => $category->id , 'categoryAttribute' => $categoryAttribute->id])}}" method="post">
          @csrf
          @method('PUT')
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="name">عنوان فرم کالا</label>
                <input type="text" name="name" id="name" value="{{old('name' , $categoryAttribute->name)}}" class="form-control form-control-sm">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="unit">واحد اندازه گیری</label>
                <input type="text" name="unit" id="unit" value="{{old('unit' , $categoryAttribute->unit)}}" class="form-control form-control-sm">
              </div>
              @error('unit')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12">
              <button class="btn btn-primary btn-sm">ثبت</button>
            </section>
          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection