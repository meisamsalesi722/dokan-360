@extends('admin.layouts.master')


@section('head-tag')
    <title>نمایش تیکت</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش تیکت ها</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.ticket.index') }}">تیکت</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">نمایش تیکت</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5>نمایش تیکت</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.ticket.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section class="card mb-3">
        <section class="card-header text-white bg-primary">
          {{$ticket->user->fullName}} - {{$ticket->id}}
        </section>
        <section class="card-body">
          <h5 class="card-title">{{$ticket->subject}}</h5>
          <p class="card-text">{{$ticket->description}}</p>
        </section>
      </section>

      
            <hr>

            <div class="border rounded my-2">
              @foreach ($ticket->children as $child)

              <section class="card m-4">
                <section class="card-header  bg-light d-flex justify-content-between">
                  <div>{{$child->user->fullName}} - پاسخ دهنده: {{$child->admin ? $child->admin->user->fullName : 'نامشخص'}}</div>
                  
                  <div>
                    <small class="card-title subtitle"> {{ jalaliDate($child->created_at , 'Y-m-d h:i:s') }}</small>
                  </div>
                </section>
                <section class="card-body">
                  
                  <p class="card-text">{{$child->description}}</p>
                </section>
               
              </section>

              @endforeach
            </div>




      <section>
        <form action="{{route('admin.ticket.answer' , $ticket->id)}}" method="post">
          @csrf
          <section class="row">

            <section class="col-12">
              <div class="form-group">
                <label for="description">پاسخ ادمین</label>
                <textarea  class="form-control form-control-sm" rows="4" name="description">{{old('description')}}</textarea>
              </div>
              @error('description')
              <span class="alert_reqired bg-danger rounded text-white" role="alert">
                <strong>
                  {{ $message }}
                </strong>
              </span>
              @enderror
            </section>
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