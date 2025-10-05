@extends('admin.layouts.master')


@section('head-tag')
    <title>ساخت فایل ایمیل جدید</title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">
 
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش اطلاع رسانی</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.notify.email-file.index' , $email->id) }}">ایمیل ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ساخت فایل ایمیل جدید</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">  
        <h5>ساخت فایل ایمیل جدید</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.notify.email-file.index' , $email->id)}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>
      <section>
        <form action="{{route('admin.notify.email-file.store' , $email->id)}}" method="POST" enctype="multipart/form-data">
          @csrf
          <section class="row">


            <section class="col-12">
              <div class="form-group">
                <label for="file">فایل</label>
                <input type="file" name="file" id="file" class="form-control form-control-sm" value="{{old('file')}}" >
              </div>
              @error('file')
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
                  <option value="0" @if (old('status') == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status') == 1) selected @endif>فعال</option>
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


            <section class="col-md-12">
              <label for="">اهمیت</label><br> 
              <div class="form-check border rounded">
                <label for="public" class="mx-2">غیرمحرمانه</label>
                <input type="radio" class="form-check-input" name="importance" id="public" value="0" checked>
                <br>
                <label for="storage" class="mx-2">محرمانه</label>
                <input type="radio" class="form-check-input" name="importance" id="storage" value="1">
              </div>
              @error('importance')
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
  
  CKEDITOR.replace('body');
</script>
<script src="{{asset('admin-assets/jalalidatepicker/persian-date.min.js')}}"></script>
<script src="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.js')}}"></script>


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