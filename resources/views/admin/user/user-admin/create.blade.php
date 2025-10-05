@extends('admin.layouts.master')


@section('head-tag')
    <title>ایجاد ادمین جدید</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.user-admin.index') }}">کاربران ادمین</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد ادمین جدید</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجادادمین جدید</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.user-admin.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.user-admin.store')}}" method="POST" enctype="multipart/form-data">
          @csrf
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="first_name">نام</label>
                <input type="text" name="first_name" id="" class="form-control form-control-sm" value="{{old('first_name')}}">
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
                <input type="text" name="last_name" id="" class="form-control form-control-sm" value="{{old('last_name')}}">
              </div>
              @error('last_name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="email">ایمیل</label>
                <input type="text" name="email" id="" class="form-control form-control-sm" value="{{old('email')}}">
              </div>
              @error('email')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="mobile">شماره موبایل</label>
                <input type="text" name="mobile" id="" class="form-control form-control-sm" value="{{old('mobile')}}">
              </div>
              @error('mobile')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="password">کلمه عبور</label>
                <input type="password"  name="password" id="" class="form-control form-control-sm" value="{{old('password')}}">
              </div>
              @error('password')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="password_confirmation">تکرار کلمه عبور</label>
                <input type="password" name="password_confirmation" id="" value="{{old('password_confirmation')}}" class="form-control form-control-sm">
              </div>
              @error('password_confirmation')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="profile_photo_path">تصویر</label>
                <input type="file" name="profile_photo_path" id="" class="form-control form-control-sm">
              </div>
              @error('profile_photo_path')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="activation">وضعیت کاربر</label>
                <select name="activation" id="activation" class="form-control form-control-sm" >
                  <option value="0"@if (old('activation') == 0) selected @endif>غیر فعال</option>
                  <option value="1"@if (old('activation') == 0) selected @endif>فعال</option>
                </select>
              </div>
              @error('activation')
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