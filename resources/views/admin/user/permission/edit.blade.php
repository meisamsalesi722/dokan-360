@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش دسترسی </title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.permission.index') }}">دسترسی ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش دسترسی </li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش دسترسی </h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.permission.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.permission.update' , $permission->id)}}" method="post">
          @csrf
          @method('PUT')
          <section class="row">

            <section class="col-12 col-md-5">
              <div class="form-group">
                <label for="name">عنوان</label>
                <input type="text" name="name" id="name" class="form-control form-control-sm" value="{{old('name' , $permission->name)}}">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            <section class="col-12 col-md-5">
              <div class="form-group">
                <label for="description">توضیح</label>
                <input type="text" name="description" id="description" class="form-control form-control-sm" value="{{old('description' , $permission->description)}}">
              </div>
              @error('description')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            
            <section class="col-12 col-md-2">
              <button class="btn btn-primary btn-sm mt-md-4 ">ثبت</button>
            </section>

            

          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection