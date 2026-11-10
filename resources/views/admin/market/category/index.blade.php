@extends('admin.layouts.master')



@section('head-tag')
    <title>دسته بندی ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش فروش</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">دسته بندی ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>دسته‌بندی ها</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.market.category.create')}}" class="btn btn-info btn-sm">ایجاد دسته بندی</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>نام دسته‌بندی</th>
              <th>دسته والد</th>
              <th>عکس دسته بندی</th>
              <th>وضعیت</th>
              <th> نمایش در دسته بندی</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>

          @foreach ($productCategories as $productCategory)
          
          <tr>
            <th>{{$loop->iteration}}</th>
            <td>{{$productCategory->name}}</td>
            <td>{{$productCategory->parent_id ? $productCategory->parent->name : 'دسته اصلی'}}</td>
            <td>
              @if($productCategory->image)
              <img width="40" height="40" class="rounded-circle" src="{{asset($productCategory->image['indexArray'][$productCategory->image['currentImage']] )}}" alt="" width="40" height="40">
              @else
              تصویری وارد نشده است  
              @endif  
              </td>

            <td>
                <button type="button" id="{{$productCategory->id}}" onclick="changeStatus({{$productCategory->id}})" data-url="{{ route('admin.market.category.status' , $productCategory->id)}}" class="@if($productCategory->status == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($productCategory->status == 1)فعال  @else غیرفعال @endif</button>        
            </td>

              <td>
                <button type="button" id="{{$productCategory->id. '3'}}" onclick="changeStatus({{$productCategory->id . '3'}})" data-url="{{ route('admin.market.category.show_in_menu' , $productCategory->id)}}" class="@if($productCategory->show_in_menu == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($productCategory->show_in_menu == 1)فعال  @else غیرفعال @endif</button>        
              </td>

            <td class="width-16-rem text-left">

            
              
              <a href="{{route('admin.market.category.edit' , $productCategory->id)}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
              <form class="d-inline" action="{{route('admin.market.category.destroy', $productCategory->id)}}" method="post">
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
            if(response.status == true || response.show_in_menu == true){
              if(response.checked == true){
                $(element).removeClass('btn btn-danger btn-sm')
                $(element).addClass('btn btn-success btn-sm')
                $(element).text('فعال')
                if(response.status == true){
                successToast('دسته بندی با موقیت فعال شد');
              }else{
                successToast('امکان نمایش در دسته بندی با موقیت فعال شد');
              }
              }else{
                $(element).removeClass('btn btn-success btn-sm')
                $(element).addClass('btn btn-danger btn-sm')
                $(element).text('غیرفعال')
                if(response.status == true){
                successToast('دسته بندی با موقیت غیرفعال شد');
              }else{
                successToast('امکان نمایش در دسته بندی با موقیت غیرفعال شد');
              }
                }
              }else{
                errorToast('1هنگام تغییر وضعیت خطایی رخ داده است');
            }
          },
          
          error:function(){
                errorToast('3هنگام تغییر وضعیت خطایی رخ داده است');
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
