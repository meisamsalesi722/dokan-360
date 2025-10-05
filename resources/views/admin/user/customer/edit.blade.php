@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش کاربران مشتری  </title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.customer.index') }}">کاربران مشتری</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش کاربران مشتری </li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش کاربران مشتری </h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.customer.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.customer.update' , $customer->id)}}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="first_name">نام</label>
                <input type="text" name="first_name" id="" class="form-control form-control-sm" value="{{old('first_name' , $customer->first_name)}}">
              </div>
              @error('first_name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="last_name">نام خانوادگی</label>
                <input type="text" name="last_name" id="" class="form-control form-control-sm" value="{{old('last_name' , $customer->last_name)}}">
              </div>
              @error('last_name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12">
              <div class="form-group">
                <label for="profile_photo_path">تصویر</label>
                <input type="file" name="profile_photo_path" id="" class="form-control form-control-sm">
                <img src="{{asset($customer->profile_photo_path)}}" width="80" height="80"  alt="" class="rounded-circle mt-2 border">
              </div>
              @error('profile_photo_path')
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