@extends('admin.layouts.master')



@section('head-tag')
<title>مشتریان</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{route('admin.user.customer.index')}}">بخش کاربران</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">مشتریان</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>مشتریان</h5>

      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.customer.create')}}" class="btn btn-info btn-sm">ایجاد مشتری جدید</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>ایمیل</th>
              <th>شماره تلفن</th>
              <th>نام</th>
              <th>نام خانوادگی</th>
              <th>نقش</th>
              <th>وضعیت</th>
              <th>فعال سازی</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
          @foreach ($customers as $key=> $customer )

            <tr>
            <tr>
              <th>{{$key + 1}}</th>
              <td>{{$customer->email}}</td>
              <td>{{$customer->mobile}}</td>
              <td>{{$customer->first_name}}</td>
              <td>{{$customer->last_name}}</td>
              <td>{{$customer->user_type}}</td>
              <td>
                <button type="button" id="{{$customer->id}}" onclick="changeStatus({{$customer->id}})" data-url="{{ route('admin.user.customer.status' , $customer->id)}}" class="@if($customer->status == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($customer->status == 1)فعال  @else غیرفعال @endif</button>        
            </td>

              <td>
                <button type="button" id="{{$customer->id. '3'}}" onclick="changeStatus({{$customer->id . '3'}})" data-url="{{ route('admin.user.customer.activation' , $customer->id)}}" class="@if($customer->activation == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($customer->activation == 1)فعال  @else غیرفعال @endif</button>        
              </td>
              <td class="width-16-rem text-left">
                
                <a href="{{route('admin.user.customer.destroy', $customer->id)}}" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> ویژگی ها</a>
                <a href="{{route('admin.user.customer.edit', $customer->id)}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.user.customer.destroy', $customer->id)}}" method="post">
                  @csrf
                  {{method_field('delete')}}
                  
                  <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i> حذف</button>
                </form>              </td>
            </tr>
            
            @endforeach
            </thead>
          <tbody>

          </tbody>
        </table>
      </section>

    </section>
  </section>
</section>
@endsection

@section('script')


<script type="text/javascript">
      function changeStatus(id){
        var element = $("#" + id);
        var url = element.attr('data-url');
        
        
        
        
        $.ajax({
          url : url,
          type : "POST",
          data : {_token : "{{ csrf_token() }}"},
          success : function(response){
            if(response.status == true || response.activation == true){
              if(response.checked == true){
                $(element).removeClass('btn btn-danger btn-sm')
                $(element).addClass('btn btn-success btn-sm')
                $(element).text('فعال')
                if(response.status == true){
                  successToast('وضعیت کاربر با موفقیت فعال شد');
                }else{
                  successToast('فعال سازی کاربر با موفقیت انجام شد');
              }
              }else{
                $(element).removeClass('btn btn-success btn-sm')
                $(element).addClass('btn btn-danger btn-sm')
                $(element).text('غیرفعال')
                if(response.status == true){
                  successToast('وضعیت کاربر با موفقیت غیرفعال شد');
                }else{
                  successToast('غیرفعال سازی کاربر با موفقیت انجام شد');
              }
                }
              }else{
                errorToast('هنگام تغییر وضعیت خطایی رخ داده است');
            }
          },
          
          error:function(){
                errorToast('هنگام تغییر وضعیت خطایی رخ داده است');
              }
            })
            
            
            function successToast(message){
              var successToastTag = '<section class="toast" data-delay="5000" >\n' +
                '<section class="toast-body py-2 d-flex bg-success text-white rounded mb-2">\n' +
                  '<strong class="ml-auto px-3">'+message+'</strong>\n' +
                  '<button type="button" class="mr-2 btn-close" data-bs-dismiss="toast" aria-label="Close">\n' +
                    '<span aria-hidden="true">&times;</span>\n'+
                    '</button>\n'+
                    '</section>\n'+
                    '</section>'
                    
                    $('.toast-wrapper').append(successToastTag);
                    $('.toast').toast('show').delay(5000).queue(function(){
                      $(this).remove();
                    })
                  }
                  function errorToast(message){
                    var errorToastTag = '<section class="toast" data-delay="5000" >\n' +
              '<section class="toast-body py-2 d-flex bg-danger text-white rounded mb-2">\n' +
                '<strong class="ml-auto px-3">'+message+'</strong>\n' +
                '<button type="button" class="mr-2 btn-close" data-bs-dismiss="toast" aria-label="Close">\n' +
                  '<span aria-hidden="true">&times;</span>\n'+
                  '</button>\n'+
                  '</section>\n'+
                  '</section>'
                  
                  $('.toast-wrapper').append(errorToastTag);
                  $('.toast').toast('show').delay(5000).queue(function(){
                    $(this).remove();
                  })
                }
                
              }


              
              
              
              </script>
@include('admin.alert.sweetalert.delete-confirm' , ['className' => 'delete'])
@endsection
