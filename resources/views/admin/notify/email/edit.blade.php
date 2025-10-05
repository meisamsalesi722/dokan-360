@extends('admin.layouts.master')


@section('head-tag')
    <title> ویرایش ایمیل  </title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">
 
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش اطلاع رسانی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.notify.email.index') }}">ایمیل ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page"> ویرایش ایمیل  </li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5> ویرایش ایمیل  </h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.notify.email.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>
      <section>
        <form action="{{route('admin.notify.email.update' , $email->id)}}" method="POST">
          @csrf
          {{method_field('put')}}
          <section class="row">
            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="">عنوان ایمیل</label>
                <input type="text" name="subject" class="form-control form-control-sm" value="{{old('subject', $email->subject)}}">
              </div>
              @error('subject')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="">تاریخ انتشار</label>
                <input type="text" name="published_at" id="published_at" value="{{old('published_at' , $email->published_at)}}"  class="form-control form-control-sm d-none">
                <input type="text"  id="published_at_view" class="form-control form-control-sm" value="{{old('published_at' , $email->published_at)}}">
              </div>
              @error('published_at')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            

            <section class="col-12">
              <div class="form-group">
                <label for="status">وضعیت</label>
                <select name="status" id="status" class="form-control form-control-sm" >
                  <option value="0" @if (old('status', $email->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status', $email->status) == 1) selected @endif>فعال</option>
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
              <div class="form-group">
                <label for="">متن ایمیل</label>
                <textarea name="body" id="body" class="form-control form-control-sm" rows="4">{{old('body', $email->body)}}</textarea>
              </div>
              @error('body')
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


<script src="{{asset('admin-assets/jalalidatepicker/persian-date.min.js')}}"></script>
<script src="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.js')}}"></script>

<script src="{{asset('admin-assets/ckeditor/ckeditor.js')}}"></script>

<script>
  
  CKEDITOR.replace('body');
</script>
<script>

  
  $(document).ready(function(){

      $('#published_at_view').persianDatepicker({
        format: 'YYYY/MM/DD H:m:s',
        altField: '#published_at',
        timePicker: {
        enabled: true,
        meridiem: {
            enabled: true
        }
    }
      });

  })
</script>

@endsection 