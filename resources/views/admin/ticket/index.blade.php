@extends('admin.layouts.master')



@section('head-tag')
    <title>تیکت</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش تیکت ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">تیکت </li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>تیکت</h5>
        
      </section>
      <scetion class="d-flex justify-content-end align-items-center mt-4 mb-2 pb-2 border-bottom">
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>نویسنده تیکت</th>
              <th>عنوان تیکت</th>
              <th>متن تیکت</th>
              <th>دسته تیکت</th>
              <th>اولویت تیکت</th>
              <th>ارجاع شده از</th>
              <th>تیکت مرجع</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($tickets as $ticket )
            <tr>
              <th>{{$loop->iteration}}</th>
              <td>{{$ticket->user->fullName}}</td>
              <td>{{$ticket->subject}}</td>
              <td>{{substr($ticket->description , '0' , '30') . ' . . .'}}</td>
              <td>{{$ticket->category->name}}</td>
              <td>{{$ticket->priority->name}}</td>
              <td>{{$ticket->admin ? $ticket->admin->user->fullName : 'نامشخص'}}</td>
              <td>{{$ticket->parent->subject ?? '--'}}</td>
              <td class="width-16-rem text-left">
                <a href="{{route('admin.ticket.show' , $ticket->id)}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> مشاهده</a>
                <form action="{{route('admin.ticket.change' , $ticket->id)}}" method="POST" class="d-inline">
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
</section>
@endsection