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
              <th>نام ادمین</th>
              <th>ایمیل ادمین</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
           @foreach ($admins as $key => $admin )
           
           <tr>
             <th>{{$key + 1}}</th>
             <td>{{$admin->fullName}}</td>
              <td>{{$admin->email}}</td>
              <td class="width-16-rem text-left">
                <form action="{{route('admin.ticket.admin.set' , $admin->id)}}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-{{$admin->ticketAdmin == null ? 'success' : 'danger'}} btn-sm"><i class="fas fa-{{$admin->ticketAdmin == null ? 'check' : 'close'}}"></i>
                    {{$admin->ticketAdmin == null ? ' اضافه ' : ' حذف '}}
                  </button>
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