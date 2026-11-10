@extends('admin.layouts.master')



@section('head-tag')
    <title>پیامک ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش اطلاع رسانی</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">پیامک ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>پیامک ها</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.notify.sms.create')}}" class="btn btn-info btn-sm">ایجاد پیامک جدید</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>عنوان اطلاعیه</th>
              <th>متن پیامک</th>
              <th>تاریخ ارسال</th>  
              <th>وضعیت</th>  
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($sms as $key => $single_sms)
                
            <tr>
              <th>{{$key + 1}}</th>
              <td>{{$single_sms->title}}</td>
              <td>{{$single_sms->body}}</td>
              <td>{{jalaliDate($single_sms->published_at , '%A, %d %B %y _ H:i:s')}}</td>
              <td>
                <button type="button" id="{{$single_sms->id}}" onclick="changeStatus({{$single_sms->id}})" data-url="{{ route('admin.notify.sms.status' , $single_sms->id)}}" class="@if($single_sms->status == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($single_sms->status == 1)فعال  @else غیرفعال @endif</button>        
            </td>

              <td class="width-16-rem text-left">
                
                <a href="{{route('admin.notify.sms.edit' , $single_sms->id)}}" class="btn btn-info btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form action="{{route('admin.notify.sms.send-sms' , $single_sms)}}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ارسال</button>
                </form>

                <form class="d-inline" action="{{route('admin.notify.sms.destroy', $single_sms->id)}}" method="post">
                  @csrf
                  {{method_field('delete')}}
                  
                  <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i> حذف</button>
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
            if(response.status == true ){
              if(response.checked == true){
                $(element).removeClass('btn btn-danger btn-sm')
                $(element).addClass('btn btn-success btn-sm')
                $(element).text('فعال')
                successToast('ارسال پیامک با موقیت فعال شد');
              }else{
                $(element).removeClass('btn btn-success btn-sm')
                $(element).addClass('btn btn-danger btn-sm')
                $(element).text('غیرفعال')
                successToast('ارسال پیامک با موقیت غیرفعال شد');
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
