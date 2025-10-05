@extends('admin.layouts.master')


@section('head-tag')
    <title>ساخت مقدار فرم کالا</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.market.property.index' , $categoryId)}}">فرم کالا</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.market.value.index' , [$categoryAttribute->id , 'category' => $categoryId])}}">مقدار فرم کالا</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ساخت مقدارفرم کالا</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد مقدار فرم کالا</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.value.index' , [$categoryAttribute->id , 'category' => $categoryId])}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.market.value.store' , [$categoryAttribute->id , 'category' => $categoryId])}}" method="post">
          @csrf
          <section class="row">

          <section class="col-12">
              <div class="form-group">
                <label for="product_id">انتخواب محصول</label>
                <select name="product_id" id="product_id" class="form-control form-control-sm">
                  <option value="">محصول را انتخواب کنید</option>
                  @foreach ($categoryAttribute->category->products as $product)
                  <option value="{{$product->id}}"@if(old('product_id') == $product->id) selected @endif>{{$product->name}}</option>
                      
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
                <label for="value">مقدار</label>
                <input type="text" name="value" id="value" value="{{old('value')}}" class="form-control form-control-sm">
              </div>
              @error('value')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="price_increase">افزایش قیمت</label>
                <input type="text" name="price_increase" id="price_increase" class="form-control form-control-sm" value="{{old('price_increase')}}">
              </div>
              @error('price_increase')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            
            <section class="col-12">
              <div class="form-group">
                <label for="type">نوع</label>
                <select name="type" id="type" class="form-control form-control-sm" >
                  <option value="0"@if (old('type') == 0) selected @endif>ساده </option>
                  <option value="1"@if (old('type') == 0) selected @endif>انتخوابی</option>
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