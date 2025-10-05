@extends('admin.layouts.master')


@section('head-tag')
    <title>ساخت دسته بندی جدید</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.category.index') }}">دسته بندی ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد دسته‌بندی</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد دسته بندی</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.content.category.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{ route('admin.content.category.update', $postCategory->id)}}" method="POST" enctype="multipart/form-data" id="form">
          @csrf
          {{method_field('put')}}
          <section class="row">

            <section class="col-12 col-md-6  ">
              <div class="form-group">
                <label for="name">نام دسته</label>
                <input type="text" name="name" id="name" class="form-control form-control-sm" value="{{old('name',$postCategory->name)}}">
              </div>
              @error('name')
                    <span class="alert_reqired bg-danger text-white rounded" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>
            <section class="col-12 col-md-6  ">
              <div class="form-group">
                <label for="tags">تگ ها </label>
                <input type="hidden" name="tags" id="tags" class="form-control form-control-sm" value="{{old('tags',$postCategory->tags)}}">
                <select  class="select2 form-control form-control-sm" id="select_tags" multiple>

                </select>
              </div>
              @error('tags')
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
                  <option value="0"@if (old('status',$postCategory->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1"@if (old('status',$postCategory->status) == 1) selected @endif>فعال</option>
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

            <section class="col-12 col-md-6  ">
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


              <section class="row">
                @php
                 $number = 1;
                 @endphp


                 @foreach ($postCategory->image['indexArray'] as $key => $value)



                <section class="col-md-{{ 6/$number}}">
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="currentImage" id="{{$number}}" value="{{$key}}"@if ($postCategory->image['currentImage'] === $key) checked @endif>
                    <label class="form-check-label mx-2" for="{{$number}}">
                      <img src="{{asset($value)}}" class="w-100" alt="">
                    </label>
                  </div>
                </section>
                @php
                 $number++  ; 
                @endphp
                @endforeach
              </section>


            </section>

            <section class="col-12 mb-2">
              <div class="form-group">
                <label for="description">توضیحات</label>
                <textarea type="text" name="description" id="description" class="form-control form-control-sm">{{old('description' , $postCategory->description)}}</textarea>
              </div>
              @error('description')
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

@section('script')
<script src="{{asset('admin-assets/ckeditor/ckeditor.js')}}"></script>

<script>
  
  CKEDITOR.replace('description');
</script>

<script>
  $(document).ready(function(){
    var tags_input = $('#tags');
    var select_tags = $('#select_tags');
    var defult_tags = tags_input.val();
    var defult_data = null;

    if(tags_input.val() !== null && tags_input.val().length > 0){
      defult_data = defult_tags.split(',');
    }


    select_tags.select2({
      placeholder : 'لطفا تگ های خود را وارد و با اینتر جدا کنید',
      tags : true,
      data:defult_data
    })
    
    select_tags.children('option').attr('selected' , true).trigger('change');

    $('#form').submit(function ( event ){
      if(select_tags.val() !== null && select_tags.val().length > 0){
        var selectedSource = select_tags.val().join(',');
        tags_input.val(selectedSource); 
      }
    })

  })
</script>
@endsection