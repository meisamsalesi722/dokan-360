@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش کوپن جدید</title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">

@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.discount.copan') }}">کوپن تخفیف</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش کوپن</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ویرایش کوپن</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.discount.copan')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{ route('admin.market.discount.copan.update' , $copan->id) }}" method="post">
          @csrf
          @method('PUT')
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="v">کد کوپن</label>
                <input type="text" name="code" value="{{ old('code' , $copan->code) }}" id="code" class="form-control form-control-sm">
              </div>
              @error('code')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="type">نوع کوپن</label>
                <select name="type" id="type" class="form-control form-control-sm">
                  <option @if (old('type' ,$copan->type) == 0) selected @endif value="0">عمومی</option>
                  <option @if (old('type' , $copan->type) == 1) selected @endif value="1">خصوصی</option>
                </select>
              </div>
              @error('type')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section id="users" class="col-12  d-none">
              <div class="form-group">
                <label for="user_id">کاربران</label>
                <select name="user_id" id="user_id" class="form-control form-control-sm">

                  @foreach ($users as $user)
                  
                  <option value="{{ $user->id }}" @if(old('user_id' , $copan->user_id) == $user->id) selected @endif>{{ $user->fullName }}</option>
                  
                  @endforeach
                </select>
              </div>
              @error('user_id')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="amount_type">نوع تخفیف</label>
                <select name="amount_type" id="amount_type" class="form-control form-control-sm">
                  <option @if (old('amount_type' , $copan->amount_type) == 0) selected @endif value="0">درصدی</option>
                  <option @if (old('amount_type' , $copan->amount_type) == 1) selected @endif value="1">عددی</option>
                </select>
              </div>
              @error('amount_type')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="amount">میزان تخفیف</label>
                <input type="text" value="{{ old('amount' , $copan->amount) }}" name="amount" id="amount" class="form-control form-control-sm">
              </div>
              @error('amount')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="discount_ceiling">حداکثر تخفیف</label>
                <input type="text" name="discount_ceiling" value="{{ old('discount_ceiling' , $copan->discount_ceiling) }}" id="discount_ceiling" class="form-control form-control-sm">
              </div>
              @error('discount_ceiling')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>



            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="start_date">تاریخ شروع</label>
                <input type="text" name="start_date" id="start_date" class="form-control form-control-sm d-none">
                <input type="text"  id="start_date_view" class="form-control form-control-sm" value="{{old('start_date'  , $copan->start_date)}}">
              </div>
              @error('start_date')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="end_date">تاریخ پایان</label>
                <input type="text" name="end_date" id="end_date" class="form-control form-control-sm d-none">
                <input type="text"  id="end_date_view" class="form-control form-control-sm" value="{{old('end_date' , $copan->end_date)}}">
              </div>
              @error('end_date')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6" id="colStatus">
              <div class="form-group">
                <label for="status">وضعیت</label>
                <select name="status" id="status" class="form-control form-control-sm" >
                  <option value="0" @if (old('status' , $copan->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status' , $copan->status) == 1) selected @endif>فعال</option>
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

@section('script')

<script src="{{asset('admin-assets/jalalidatepicker/persian-date.min.js')}}"></script>
<script src="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.js')}}"></script>



<script>
    $(document).ready(function(){

        $('#end_date_view').persianDatepicker({
          format: 'YYYY/MM/DD',
          altField: '#end_date'
          
        });
        $('#start_date_view').persianDatepicker({
          format: 'YYYY/MM/DD',
          altField: '#start_date'
          
        });

    })
</script>

  <script>
    $(document).ready(function(){
      if($('#type').find(':selected').val() == '1' ){
        $('#users').removeClass('d-none');
      
      }else{
        $('#users').addClass('d-none');
      }
    })
    $('#type').change(function() {
      if($('#type').find(':selected').val() == '1' ){
        $('#users').removeClass('d-none');
      }else{
        $('#users').addClass('d-none');
      }
    })

  </script>

  

@endsection