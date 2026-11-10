@extends('customer.layouts.master-two-col')

@section('head-tag')
  <title>تیکت های شما</title>

  <style>
    body{
        font-size: 10px;
    }
  </style>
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
                                    <a href="{{ route('customer.profile.my-tickets.create') }}" class="btn btn-success text-white">ارسال تیکت جدید</a>
                                </section>
                            </section>
                        </section>
                        <!-- end vontent header -->


                       


                        <section class="order-wrapper">

                       <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr">
              <th>#</th>
              <th>نویسنده تیکت</th>
              <th>عنوان تیکت</th>
              <th>متن تیکت</th>
              <th>دسته تیکت</th>
              <th>اولویت تیکت</th>
              <th>وضعیت تیکت</th>
              <th class="text-center px-5"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($tickets as $ticket )
            <tr>
              <th>{{$loop->iteration}}</th>
              <td>{{$ticket->user->fullName}}</td>
              <td>{{$ticket->subject}}</td>
              <td>{{Str::limit($ticket->description , 30)}}</td>
              <td>{{$ticket->category->name}}</td>
              <td>{{$ticket->priority->name}}</td>
              <td>{{$ticket->status == 0 ?'باز' : 'بسته'}}</td>
              <td class=" text-left d-flex">
                <a href="{{route('customer.profile.my-tickets.show' , $ticket->id)}}" class="btn btn-info btn-sm mx-2"><i class="fas fa-eye"></i> مشاهده</a>
                <form action="{{ route('customer.profile.my-tickets.change', $ticket->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-check"></i>{{$ticket->status == 1 ? 'باز کردن' : 'بستن'}}</button>
                </form>
              </td>
            </tr>
            
            
            @endforeach
            
          </tbody>
        </table>
      </section>

                        </section>


                    </section>
                </main>
            </section>
        </section>
    </section>
    <!-- end body -->
@endsection


