@extends('admin.layouts.master')


@section('head-tag')
    <title>نمایش نظر</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.content.comment.index') }}">نظرات</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">نمایش نظر</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5>نمایش نظر</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.content.comment.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section class="card mb-3">
        <section class="card-header text-white bg-custom-yellow">
          {{$comment->user->FullName}} - {{$comment->user->id }}
        </section>
        <section class="card-body">
          <h5 class="card-title">مشخصات پست : {{$comment->commentable->title}} کد پست : {{$comment->commentable->id}}</h5>
          <p class="card-text">{{$comment->body}}</p>
        </section>
      </section>


      @if ($comment->parent_id == null)
      <section>
        <form action="{{route('admin.content.comment.answer' , $comment->id)}}" method="POST">
          @csrf
          <section class="row">

                
            <section class="col-12">
              <div class="form-group">
                <label for="">پاسخ ادمین</label>
                <textarea name="body" class="form-control form-control-sm" rows="4">{{old('body')}}</textarea>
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
              <button type="submit" class="btn btn-primary btn-sm">ثبت</button>
            </section>
          </section>
        </form>
      </section>
      
      @endif


    </section>
  </section>
</section>



@endsection