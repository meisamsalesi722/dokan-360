@extends('customer.layouts.master-two-col')

@section('head-tag')
<title>تیکت های شما</title>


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
                <span>تاریخچه تیکت ها</span>
              </h2>
              <section class="content-header-link pb-2">
                <a href="{{ route('customer.profile.my-tickets') }}" class="btn btn-danger text-white">بازگشت</a>
              </section>
            </section>
          </section>
          <!-- end vontent header -->





          <section class="order-wrapper">

            <section class="card mb-3">
              <section class="card-header text-white bg-primary">
                {{$ticket->user->fullName}}
              </section>
              <section class="card-body">
                <h5 class="card-title">{{$ticket->subject}}</h5>
                <p class="card-text">{{$ticket->description}}</p>
              </section>
              @if ($ticket->file()->count() > 0)
              
              <section class="card-footer">
                 <a class="btn btn-success m-1" href="{{ route('customer.profile.my-tickets.download' , $ticket->file) }}">دانلود ضمیمه</a>
             </section>

              @endif
            </section>

            <hr>

            <div class="border rounded my-2">
              @foreach ($ticket->children as $child)

              <section class="card m-4">
                <section class="card-header  bg-light d-flex justify-content-between">
                  <div>{{$child->user->fullName}} - پاسخ دهنده: {{$child->admin ? $child->admin->user->fullName : 'نامشخص'}}</div>
                  
                  <div>
                    <small class="card-title subtitle"> {{ jalaliDate($child->created_at , 'Y-m-d h:i:s') }}</small>
                  </div>
                </section>
                <section class="card-body">
                  
                  <p class="card-text">{{$child->description}}</p>
                </section>
               
              </section>

              @endforeach
            </div>



            <section class="my-2">
              <form action="{{route('customer.profile.my-tickets.answer', $ticket->id)}}" method="post">
                @csrf
                <section class="row">

                  <section class="col-12">
                    <div class="form-group">
                      <label for="description" class="my-2">پاسخ ادمین</label>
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