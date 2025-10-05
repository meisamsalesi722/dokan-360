@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش دسته بندی </title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">
 
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش تیکت ها</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.ticket.category.index') }}">دسته بندی ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش دسته بندی </li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5>ویرایش دسته بندی </h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.ticket.category.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>
      <section>
        <form action="{{route('admin.ticket.category.update',$ticketCategory->id)}}" method="POST">
          @csrf
          @method('PUT')
          <section class="row">


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="name">عنوان دسته بندی</label>
                <input type="text" name="name" class="form-control form-control-sm" value="{{old('name' , $ticketCategory->name)}}">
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
                <label for="status">وضعیت</label>
                <select name="status" id="status" class="form-control form-control-sm" >
                  <option value="0" @if (old('status' , $ticketCategory->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status' , $ticketCategory->status) == 1) selected @endif>فعال</option>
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