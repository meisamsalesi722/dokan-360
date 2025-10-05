@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش منو جدید</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.menu.index') }}">منو ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش منوی جدید</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش منو</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.content.menu.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.content.menu.update',$menu->id)}}" method="POST" id="form">
          @csrf
          {{method_field('put')}}
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="name">نام منو</label>
                <input type="text" name="name" id="name" class="form-control form-control-sm" value="{{old('name',$menu->name)}}">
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
                <label for="parent_id">منو والد</label>
                <select name="parent_id" id="parent_id" class="form-control form-control-sm">
                  <option value="">منوی اصلی</option>
                  @foreach ($parent_menus as $parent_menu)
                      
                  <option value="{{$parent_menu->id}}" @if (old('parent_id' , $menu->parent_id) == $parent_menu->id) selected @endif>{{$parent_menu->name}}</option>
                  @endforeach
                </select>
              </div>
              @error('parent_id')
              <span class="alert_reqired bg-danger rounded text-white" role="alert">
                <strong>
                  {{ $message }}
                </strong>
              </span>
        @enderror
            </section>
            
            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="url">لینک منو</label>
                <input type="text" name="url" id="url" class="form-control form-control-sm" value="{{old('url' , $menu->url)}}" placeholder="sample: toplern.com">
              </div>
              @error('url')
              <span class="alert_reqired bg-danger rounded text-white" role="alert">
                <strong>
                  {{ $message }}
                </strong>
              </span>
        @enderror
            </section>

            <section class="col-12 col-md-6  ">
              <div class="form-group">
                <label for="status">وضعیت</label>
                <select name="status" id="status" class="form-control form-control-sm" >
                  <option value="0" @if (old('status' , $menu->status)== 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status', $menu->status)== 1) selected @endif>فعال</option>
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
              <button class="btn btn-primary btn-sm my-2">ثبت</button>
            </section>
          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection