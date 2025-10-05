@extends('customer.layouts.master-two-col')

@section('head-tag')
<title>افزودن تیکت</title>


@endsection


@section('content')
<!-- start body -->
<section class="">
  <section id="main-body-two-col" class="container-xxl body-container">
    <section class="row">

      @include('customer.layouts.partials.profile-sidebar')


      <main id="main-body" class="main-body col-md-9">
        <section class="content-wrapper bg-white p-3 rounded-2 mb-2">

          <!-- start vontent header -->
          <section class="content-header">
            <section class="d-flex justify-content-between align-items-center">
              <h2 class="content-header-title">
                <span>افزودن تیکت ها</span>
              </h2>
              <section class="content-header-link pb-2">
                <a href="{{ route('customer.profile.my-tickets') }}" class="btn btn-danger text-white">بازگشت</a>
              </section>
            </section>
          </section>
          <!-- end vontent header -->







            <section class="my-2">
              <form action="{{route('customer.profile.my-tickets.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <section class="row">

                <section class="col-4">
                    <div class="form-group">
                      <label for="subject" class="">عنوان</label>
                      <input type="" value="{{old('subject')}}" class="form-control form-control-sm"
                        name="subject"/>
                    </div>
                    @error('subject')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
                    @enderror
                  </section>

            <section class="col-12 col-md-4">
              <div class="form-group">
                <label for="ticketCategory">انتخواب دسته</label>
                <select name="category_id" id="ticketCategory" class="form-control form-control-sm">
                  <option value="">دسته را انتخواب کنید</option>
                  @foreach ($ticketCategories as $ticketCategory)
                  <option value="{{$ticketCategory->id}}"@if(old('category_id') == $ticketCategory->id) selected @endif>{{$ticketCategory->name}}</option>
                      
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
            
            <section class="col-12 col-md-4">
              <div class="form-group">
                <label for="ticketPriority">انتخواب اولویت</label>
                <select name="priority_id" id="ticketPriority" class="form-control form-control-sm">
                  <option value="">اولویت را انتخواب کنید</option>
                  @foreach ($ticketPriorities as $ticketPriority)
                  <option value="{{$ticketPriority->id}}"@if(old('priority_id') == $ticketPriority->id) selected @endif>{{$ticketPriority->name}}</option>
                      
                  @endforeach
                  
                </select>
              </div>
              @error('priority_id')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            
                  <section class="col-12">
                    <div class="form-group">
                      <label for="description" class="my-2">متن تیکت</label>
                      <textarea class="form-control form-control-sm" rows="4"
                        name="description">{{old('description')}}</textarea>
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



                </section>
                  
                </section>

                <section class="col-12 my-2">
                  <button class="btn btn-primary btn-sm">ثبت</button>
                </section>
            </section>
            </form>
          </section>

        </section>


    </section>
    </main>
  </section>
</section>
</section>
<!-- end body -->
@endsection