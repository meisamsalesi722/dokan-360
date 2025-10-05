@extends('admin.layouts.master')



@section('head-tag')
  <title>ساخت کالا جدید</title>

  <link rel="stylesheet" href="{{asset('admin-assets/jalalidatepicker/persian-datepicker.min.css')}}">

@endsection


@section('content')

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
      <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
      <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.market.product.index') }}">کالا ها</a></li>
      <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد کالا</li>
    </ol>
  </nav>

  <section class="row">
    <section class="col-12">
      <section class="main-body-container">
        <section class="main-body-container-header">
          <h5>ایجاد کالا</h5>
        </section>
        <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
          <a href="{{route('admin.market.product.index')}}" class="btn btn-info btn-sm">بازگشت</a>
        </scetion>


        <section>
          <form action="{{route('admin.market.product.store')}}" id="form" enctype="multipart/form-data" method="POST">
            @csrf
            <section class="row">

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="name">نام کالا</label>
                  <input type="text" name="name" id="name" class="form-control form-control-sm" value="{{old('name')}}">
                </div>
                @error('name')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="category_id">انتخواب دسته</label>
                  <select name="category_id" data-url="{{ route('admin.market.product.getAttributes', ['id' => ':id']) }}"
                    id="category_id" class="form-control form-control-sm">
                    <option value="">دسته را انتخواب کنید</option>
                    @foreach ($productCategories as $productCategory)
                      <option value="{{$productCategory->id}}" @if(old('category_id') == $productCategory->id) selected
                      @endif>{{$productCategory->name}}</option>

                    @endforeach

                  </select>
                </div>
                @error('category_id')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="brand_id">انتخواب برند</label>
                  <select name="brand_id" id="brand_id" class="form-control form-control-sm">
                    <option value="">برند را انتخواب کنید</option>
                    @foreach ($brands as $brand)
                      <option value="{{$brand->id}}" @if(old('brand_id') == $brand->id) selected @endif>
                        {{$brand->persian_name . ' - ' . $brand->original_name}}
                      </option>

                    @endforeach

                  </select>
                </div>
                @error('brand_id')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="image">تصویر</label>
                  <input type="file" name="image" id="image" class="form-control form-control-sm">
                </div>
                @error('image')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="price">قیمت کالا</label>
                  <input type="text" name="price" id="price" class="form-control form-control-sm"
                    value="{{old('price')}}">
                </div>
                @error('price')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="veight">وزن</label>
                  <input type="text" name="veight" id="veight" class="form-control form-control-sm"
                    value="{{old('veight')}}">
                </div>
                @error('veight')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>



              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="length">طول</label>
                  <input type="text" name="length" id="length" class="form-control form-control-sm"
                    value="{{old('length')}}">
                </div>
                @error('length')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="width">عرض</label>
                  <input type="text" name="width" id="width" class="form-control form-control-sm"
                    value="{{old('width')}}">
                </div>
                @error('width')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6">
                <div class="form-group">
                  <label for="height">ارتفاع</label>
                  <input type="text" name="height" id="height" class="form-control form-control-sm"
                    value="{{old('height')}}">
                </div>
                @error('height')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-6 my-1">
                <div class="form-group">
                  <label for="status">وضعیت</label>
                  <select name="status" id="status" class="form-control form-control-sm">
                    <option value="0" @if (old('status') == 0) selected @endif>غیر فعال</option>
                    <option value="1" @if (old('status') == 0) selected @endif>فعال</option>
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

              <section class="col-12 col-md-6 my-1">
                <div class="form-group">
                  <label for="marketable">قابل فروش بودن</label>
                  <select name="marketable" id="marketable" class="form-control form-control-sm">
                    <option value="0" @if (old('marketable') == 0) selected @endif>غیر فعال</option>
                    <option value="1" @if (old('marketable') == 0) selected @endif>فعال</option>
                  </select>
                </div>
                @error('marketable')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>


              <section class="col-12 col-md-6 my-1">
                <div class="form-group">
                  <label for="tags">تگ ها </label>
                  <input type="hidden" name="tags" id="tags" class="form-control form-control-sm" value="{{old('tags')}}">
                  <select class="select2 form-control form-control-sm" id="select_tags" multiple>

                  </select>
                </div>
                @error('tags')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12">
                <div class="form-group">
                  <label for="">تاریخ انتشار</label>
                  <input type="text" name="published_at" id="published_at" class="form-control form-control-sm d-none">
                  <input type="text" id="published_at_view" class="form-control form-control-sm"
                    value="{{old('published_at')}}">
                </div>
                @error('published_at')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>

              <section class="col-12 col-md-12">
                <div class="form-group">
                  <label for="introduction">توضیحات کالا</label>
                  <textarea name="introduction" id="introduction"
                    class="form-control form-control-file form-control-sm">{{old('introduction')}}</textarea>
                </div>
                @error('introduction')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{ $message }}
                    </strong>
                  </span>
                @enderror
              </section>



              <section class="col-12 border-top border-bottom py-3 mb-3">
                <section class="row" id="copy-p">
                  <section class="col-6 col-md-3">
                    <div class="form-group">
                      <input type="text" name="meta_key[]" placeholder="ویژگی..."
                        class="form-control form-control-sm">
                    </div>
                    @error("meta_key.*")
                      <span class="alert_reqired bg-danger rounded text-white" role="alert">
                        <strong>{{ $message }}</strong></span>
                    @enderror
                  </section>
                  <section class="col-6 col-md-3">
                    <div class="form-group">
                      <input type="text" name="meta_value[]" placeholder="مقدار..." class="form-control form-control-sm">
                    </div>
                    @error("meta_value.*")
                    <span class="alert_reqired bg-danger rounded text-white" role="alert"><strong></strong>
                    {{ $message }}
                  </strong></span>
                  @enderror
                </section>
              </section>
              <section>
                  <button type="button" id="btn-copy" class="btn btn-success btn-sm">افزودن</button>
                </section>
                
              </section>

              
              
              
              
              <section class="col-12">
                <button class="btn btn-primary btn-sm">ثبت</button>
              </section>
            </section>
          </form>
        </section>

              <section class="d-none" id="clone-item">
              <section class="col-6 col-md-3">
                    <div class="form-group">
                      <input type="text" name="meta_key[]" placeholder="ویژگی..."
                        class="form-control form-control-sm">
                    </div>
                    @error("meta_key.*")
                      <span class="alert_reqired bg-danger rounded text-white" role="alert">
                        <strong>{{ $message }}</strong></span>
                    @enderror
                  </section>
                  <section class="col-6 col-md-3">
                    <div class="form-group">
                      <input type="text" name="meta_value[]" placeholder="مقدار..." class="form-control form-control-sm">
                    </div>
                    @error("meta_value.*")
                      <span class="alert_reqired bg-danger rounded text-white" role="alert"><strong></strong>
                        {{ $message }}
                        </strong></span>
                    @enderror
                  </section>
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
    $(document).ready(function () {
      var tags_input = $('#tags');
      var select_tags = $('#select_tags');
      var defult_tags = tags_input.val();
      var defult_data = null;

      if (tags_input.val() !== null && tags_input.val().length > 0) {
        defult_data = defult_tags.split(',');
      }


      select_tags.select2({
        placeholder: 'لطفا تگ های خود را وارد و با اینتر جدا کنید',
        tags: true,
        data: defult_data
      })

      select_tags.children('option').attr('selected', true).trigger('change');

      $('#form').submit(function (event) {
        if (select_tags.val() !== null && select_tags.val().length > 0) {
          var selectedSource = select_tags.val().join(',');
          tags_input.val(selectedSource);
        }
      })

    })
  </script>

  <script>
    $(document).ready(function () {

      $('#published_at_view').persianDatepicker({
        format: 'YYYY/MM/DD',
        altField: '#published_at'

      });

    })
  </script>

  <script>
    $(function () {
      $('#btn-copy').on('click', function () {
        var ele = $('#clone-item').children().clone(true)
        $('#copy-p').append(ele);
      })
    })
  </script>


  <script>
    $(document).ready(function () {
          loadAttributes();
    })
      
    
      $('#category_id').on('change', function () {
          loadAttributes();
      })


function loadAttributes() {

      var element = $('#category_id')
      var catId = $(element).val();
      $('#copy-p').empty();
      var url = $(element).attr('data-url').replace(':id', catId);

        if (catId) {
          $.ajax({
            url: url,
            method: 'GET',
            success: function (data) {
              data.forEach(function (attr) {
                console.log(attr);

                var inputs = `
                      <section class="col-6 col-md-3">
                        <div class="form-group">
                          <input type="text" value="${attr.name}" readonly name="meta_key[]" placeholder="ویژگی..."
                            class="form-control form-control-sm">
                        </div>
                        @error("meta_key.*")
                          <span class="alert_reqired bg-danger rounded text-white" role="alert">
                            <strong>{{ $message }}</strong></span>
                        @enderror
                      </section>
                      <section class="col-6 col-md-3">
                        <div class="form-group">
                          <input type="text" name="meta_value[]" placeholder="${attr.unit}" class="form-control form-control-sm">
                          <input type="text" readonly name="unit[]" value="${attr.unit}" class="d-none form-control form-control-sm">

                        </div>
                        @error("meta_value.*")
                          <span class="alert_reqired bg-danger rounded text-white" role="alert"><strong></strong>
                            {{ $message }}
                            </strong></span>
                        @enderror
                      </section>`
                $('#copy-p').append(inputs);
              })
            }
          })
        }

        }

  </script>

@endsection