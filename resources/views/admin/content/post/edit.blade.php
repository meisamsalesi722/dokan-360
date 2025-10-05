@extends('admin.layouts.master')


@section('head-tag')
<title>ویرایش پست جدید</title>

<link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.post.index') }}">پست ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش برند</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش پست</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.content.post.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.content.post.update' , $post->id)}}" method="POST" enctype="multipart/form-data" id="form">
          @csrf
          {{method_field('put')}}
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="">عنوان پست</label>
                <input type="text" name="title" id="title" class="form-control form-control-sm" value="{{old('title',$post->title)}}">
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
                <label for="">انتخواب دسته</label>
                <select name="category_id" id="" class="form-control form-control-sm">
                  <option value="">دسته را انتخواب کنید</option>
                  @foreach ($postCategories as $postCategory)
                  <option value="{{$postCategory->id}}"@if(old('category_id' , $post->category_id) == $postCategory->id) selected @endif>{{$postCategory->name}}</option>
                      
                  @endforeach
                  
                </select>
              </div>
              @error('category_id')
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
                  <option value="0" @if (old('status' , $post->status)== 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status' , $post->status)== 1) selected @endif>فعال</option>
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
                <label for="commentable">امکان درج کامنت</label>
                <select name="commentable" id="commentable" class="form-control form-control-sm" >
                  <option value="0" @if (old('commentable' , $post->commentable ) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('commentable' , $post->commentable) == 1) selected @endif>فعال</option>
                </select>
              </div>
              @error('commentable')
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


              <section class="row">
                @php
                 $number = 1;
                 @endphp


                 @foreach ($post->image['indexArray'] as $key => $value)



                <section class="col-md-{{ 6/$number}}">
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="currentImage" id="{{$number}}" value="{{$key}}"@if ($post->image['currentImage'] === $key) checked @endif>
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

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="published_at_view">تاریخ انتشار</label>
                <input type="text" name="published_at" id="published_at" class="form-control form-control-sm d-none">
                <input type="text"  id="published_at_view" class="form-control form-control-sm"value="{{old('published_at' , $post->published_at)}}">
              </div>
              @error('published_at')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 ">
              <div class="form-group">
                <label for="tags">تگ ها </label>
                <input type="hidden" name="tags" id="tags" class="form-control form-control-sm" value="{{old('tags' ,$post->tags)}}">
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

            <section class="col-12">
              <div class="form-group">
                <label for="">متن پست</label>
                <textarea type="text" name="body" id="body" class="form-control form-control-sm">{{old('body' , $post->body)}}</textarea>
              </div>
              @error('body')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12">
              <div class="form-group">
                <label for="">خلاصه پست</label>
                <textarea type="text" name="summary" id="summary" class="form-control form-control-sm">{{old('summary' , $post->summary)}}</textarea>
              </div>
              @error('summary')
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
<script src="{{asset('admin-assets/jalalidatepicker/persian-date.min.js')}}"></script>
<script src="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.js')}}"></script>

<script>
  
  CKEDITOR.replace('body');
  CKEDITOR.replace('summary');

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

<script>
    $(document).ready(function(){

        $('#published_at_view').persianDatepicker({
          format: 'YYYY/MM/DD',
          altField: '#published_at'
          
        });

    })
</script>


@endsection 