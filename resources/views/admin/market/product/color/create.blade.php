@extends('admin.layouts.master')



@section('head-tag')
    <title>ساخت رنگ جدید</title>

    <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">

@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.product.index') }}">کالا ها</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.color.index' , $product->id) }}">رنگ ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد رنگ</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد رنگ</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.color.index' , $product->id)}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.market.color.store' ,$product->id)}}"  method="POST">
          @csrf
          <section class="row">

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="color_name">نام رنگ</label>
                <input type="text" name="color_name" id="color_name" class="form-control form-control-sm" value="{{old('color_name')}}">
              </div>
              @error('color_name')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            <section class="col-12 col-md-6">
              <div class="form-group">
                <label for="color">رنگ</label>
                <input type="color" name="color" id="color" class="form-control form-control-sm form-control-color" value="{{old('color')}}">
              </div>
              @error('color')
                    <span class="alert_reqired bg-danger rounded  text-white" role="alert">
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
  
  CKEDITOR.replace('introduction');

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

<script>
  $(function () {
    $('#btn-copy').on('click' , function(){
      var ele = $(this).parent().prev().clone(true)
      $(this).before(ele);
    })
  })
</script>

@endsection 