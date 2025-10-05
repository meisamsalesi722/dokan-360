@extends('admin.layouts.master')


@section('head-tag')
<title>ویرایش بنر جدید</title>

@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.banner.index') }}">بنر ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش بنر</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش پست</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.content.banner.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.content.banner.update' , $banner->id)}}" method="POST" enctype="multipart/form-data" id="form">
          @csrf
          {{method_field('put')}}
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="">عنوان بنر</label>
                <input type="text" name="title" id="title" class="form-control form-control-sm" value="{{old('name',$banner->title)}}">
              </div>
              @error('title')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="image">تصویر</label>
                <input type="file" name="image" id="image" class="form-control form-control-sm">
              </div>
              @error('image')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
              </section>


              

           


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="url">آدرس URl</label>
                <input type="text" name="url" id="url" class="form-control form-control-sm" value="{{old('url',$banner->url)}}">
              </div>
              @error('url')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>



            <section class="col-12 col-md-6 ">
              <div class="form-group">
                <label for="status">وضعیت</label>
                <select name="status" id="status" class="form-control form-control-sm" >
                  <option value="0" @if (old('status' , $banner->status)== 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status' , $banner->status)== 1) selected @endif>فعال</option>
                </select>
              </div>
              @error('status')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>



            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="position">انتخواب موقعیت</label>
                <select name="position" id="position" class="form-control form-control-sm">
                  @foreach ($positions as $key => $position)
                  <option value="{{$key}}"@if(old('position' , $banner->position) == $key) selected @endif>{{$position}}</option>
                      
                  @endforeach
                  
                </select>
              </div>
              @error('position')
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
