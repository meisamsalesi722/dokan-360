@extends('admin.layouts.master')



@section('head-tag')
    <title>کاربران ادمین</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">کاربران ادمین</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>کاربران ادمین</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.user-admin.create')}}" class="btn btn-info btn-sm">ایجاد ادمین جدید</a>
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
              <th>سطوح دسترسی</th>
              <th>وضعیت</th>
              <th>فعال سازی</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($admins as $key=> $admin )
              
            <tr>
              <th>{{$key + 1}}</th>
              <td>{{$admin->email}}</td>
              <td>{{$admin->mobile}}</td>
              <td>{{$admin->first_name}}</td>
              <td>{{$admin->last_name}}</td>
              <td>@forelse ($admin->roles as $role)
                <div>{{$role->name}}</div>
              @empty
              <div>برای این کاربر نقشی وجود ندارد</div>
              @endforelse</td>
              <td>@forelse ($admin->permissions as $permission)
                <div>{{$permission->name}}</div>
              @empty
              <div>برای این کاربر نقشی وجود ندارد</div>
              @endforelse</td>
              <td>
                <button type="button" id="{{$admin->id}}" onclick="changeStatus({{$admin->id}})" data-url="{{ route('admin.user.user-admin.status' , $admin->id)}}" class="@if($admin->status == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($admin->status == 1)فعال  @else غیرفعال @endif</button>        
            </td>

              <td>
                <button type="button" id="{{$admin->id. '3'}}" onclick="changeStatus({{$admin->id . '3'}})" data-url="{{ route('admin.user.user-admin.activation' , $admin->id)}}" class="@if($admin->activation == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($admin->activation == 1)فعال  @else غیرفعال @endif</button>        
              </td>
              <td class="width-16-rem text-left">
                
                <a href="{{route('admin.user.user-admin.roles', $admin->id)}}" class="btn btn-warning btn-sm"><i class="fa fa-user-shield"></i> ویژگی ها</a>
                <a href="{{route('admin.user.user-admin.permissions', $admin->id)}}" class="btn btn-warning btn-sm"><i class="fa fa-user-check"></i> سطوح دسترسی</a>
                <a href="{{route('admin.user.user-admin.edit', $admin->id)}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.user.user-admin.destroy', $admin->id)}}" method="post">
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
