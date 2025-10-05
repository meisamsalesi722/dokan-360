@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش تخفیف شگفت انگیز</title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">

@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.discount.amazingSale') }}">تخفیف شگفت انگیز</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ویرایش کوپن</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>تخفیف شگفت انگیز</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{ route('admin.market.discount.amazingSale')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>
      
      
      <section>
        <form action="{{ route('admin.market.discount.amazingSale.update',  $amazingSale->id ) }}" method="post">
          @csrf
          @method('PUT')
          <section class="row">
            
          <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="product_id">انتخواب کالا</label>
                <select name="product_id" id="product_id" class="form-control form-control-sm">
                  <option value="">کالا را انتخواب کنید</option>
                  @foreach ($products as $product)
                  <option value="{{$product->id}}"@if(old('product_id' , $amazingSale->product_id) == $product->id) selected @endif>{{$product->name}}</option>
                      
                  @endforeach
                  
                </select>
              </div>
              @error('product_id')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="percentage">درصد تخفیف</label>
                <input type="percentage" name="percentage" id="percentage" class="form-control form-control-sm" value="{{old('percentage' , $amazingSale->percentage)}}">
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
                <label for="start_date">تاریخ شروع</label>
                <input type="text" name="start_date" id="start_date" class="form-control form-control-sm d-none">
                <input type="text"  id="start_date_view" class="form-control form-control-sm" value="{{old('start_date' , $amazingSale->start_date)}}">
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
                <input type="text"  id="end_date_view" class="form-control form-control-sm" value="{{old('end_date',$amazingSale->end_date)}}">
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
                  <option value="0" @if (old('status' ,$amazingSale->status) == 0) selected @endif>غیر فعال</option>
                  <option value="1" @if (old('status', $amazingSale->status) == 1) selected @endif>فعال</option>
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