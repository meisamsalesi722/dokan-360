@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش تنظیمات  </title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.category.index') }}">تنظیمات</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش تنظیمات</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش تنظیمات</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.setting.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{ route('admin.setting.update', $setting->id)}}" method="POST" enctype="multipart/form-data" id="form">
          @csrf
          {{method_field('put')}}
          <section class="row">

            <section class="col-12">
              <div class="form-group">
                <label for="title">عنون سایت</label>
                <input type="text" name="title" id="title" class="form-control form-control-sm" value="{{old('title',$setting->title)}}">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger text-white rounded" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            
            <section class="col-12">
              <div class="form-group">
                <label for="description">توضیحات سایت</label>
                <input type="text" name="description" id="description" class="form-control form-control-sm" value="{{old('description',$setting->description)}}">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger text-white rounded" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            
            <section class="col-12">
              <div class="form-group">
                <label for="keyword">کلمات کلیدی سایت</label>
                <input type="text" name="keyword" id="keyword" class="form-control form-control-sm" value="{{old('keyword',$setting->keyword)}}">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger text-white rounded" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            
             

           
            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="logo">لوگو</label>
                <input type="file" name="logo" id="logo" class="form-control form-control-sm">
                <img src="{{asset($setting->logo)}}" width="100" height="100" alt="">
              </div>
              @error('logo')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="icon">ایکون</label>
                <input type="file" name="icon" id="icon" class="form-control form-control-sm">
                <img src="{{asset($setting->icon)}}" width="100" height="100" alt="">

              </div>
              @error('icon')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror

            </section>

            

            <section class="col-12 my-2">
              <button class="btn btn-primary btn-sm">ثبت</button>
            </section>
          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection
