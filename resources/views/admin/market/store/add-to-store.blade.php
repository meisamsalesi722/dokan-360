@extends('admin.layouts.master')


@section('head-tag')
    <title>افزودن به انبار</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.store.index') }}">انبار</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">اضافه کردن به انبار</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>اضافه کردن به انبار</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.store.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{ route('admin.market.store.store' , $product->id) }}" method="post">
          @csrf
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="receiver">نام تحویل گیرنده</label>
                <input type="text" name="receiver" id="receiver" value="{{ old('receiver') }}" class="form-control form-control-sm">
              </div>
              @error('receiver')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="deliverer">نام تحویل دهنده</label>
                <input type="text" name="deliverer" id="deliverer" {{ old('deliverer') }} class="form-control form-control-sm">
              </div>
              @error('deliverer')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>


            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="marketable_number">تعداد</label>
                <input type="text" name="marketable_number" id="marketable_number" value="{{ old('marketable_number') }}" class="form-control form-control-sm">
              </div>
              @error('marketable_number')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>



            <section class="col-12">
              <div class="form-group">
                <label for="description">توضیحات</label>
                <textarea type="text" name="description" id="description" class="form-control form-control-sm" >{{ old('description') }}</textarea>
              </div>
              @error('description')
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