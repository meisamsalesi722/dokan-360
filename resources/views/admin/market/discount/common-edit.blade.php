@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش تخفیف عمومی جدید</title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">

@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.discount.commonDiscount') }}">تخفیف عمومی</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش تخفیف عمومی</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد تخفیف عمومی</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.discount.commonDiscount')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{ route('admin.market.discount.commonDiscount.update' , $commonDiscount->id) }}" method="post">
          @csrf
          @method('PUT')
          <section class="row">


          <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="percentage">درصد تخفیف</label>
                <input type="percentage" name="percentage" id="percentage" class="form-control form-control-sm" value="{{old('percentage' , $commonDiscount->percentage)}}">
              </div>
              @error('percentage')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="discount_ceiling">حد اکثر تخفیف</label>
                <input type="text" name="discount_ceiling" id="discount_ceiling" class="form-control form-control-sm" value="{{old('discount_ceiling' , $commonDiscount->discount_ceiling)}}">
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
                <label for="minimal_order_amount">حداقل مبلغ خرید</label>
                <input type="text" name="minimal_order_amount" id="minimal_order_amount" class="form-control form-control-sm" value="{{old('minimal_order_amount' , $commonDiscount->minimal_order_amount)}}">
              </div>
              @error('minimal_order_amount')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="title">عنوان مناسبت</label>
                <input type="text" name="title" id="title" class="form-control form-control-sm" value="{{old('title' , $commonDiscount->title)}}">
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
                <label for="start_date">تاریخ شروع</label>
                <input type="text" name="start_date" id="start_date" class="form-control form-control-sm d-none">
                <input type="text"  id="start_date_view" class="form-control form-control-sm" value="{{old('start_date' , $commonDiscount->start_date)}}">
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
                <input type="text"  id="end_date_view" class="form-control form-control-sm" value="{{old('end_date' , $commonDiscount->end_date)}}">
              </div>
              @error('end_date')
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
                  <option value="0" @if (old('status' , $commonDiscount->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status', $commonDiscount->status) == 1) selected @endif>فعال</option>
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


@endsection 