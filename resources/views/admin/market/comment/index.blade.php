@extends('admin.layouts.master')



@section('head-tag')
    <title>نظرات</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش محتوی</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">نظرات</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>نظرات</h5>
        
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
              <th>کد کاربر</th>
              <th>نویسنده نظر</th>
              <th>متن نظر</th>
              <th>پاسخ به</th>
              <th>کد کالا</th>
              <th>کالا</th>
              <th>وضعیت تایید</th>
              <th>وضعیت کامنت</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($comments as $key => $comment)
                
            <tr>
              <th>{{$key + 1}}</th>
              <td>{{$comment->author_id}}</td>
              <td>{{$comment->user->FullName}}</td>
              <td>{{Str::limit($comment->body , 20)}}</td>
              <td>{{$comment->parent_id ? Str::limit($comment->parent->body , 20) : ''}}</td>
              <td>{{$comment->commentable_id}}</td>
              <td>{{$comment->commentable->name ?? 'محصول پیدا نشد و یا حذف شده است'}}</td>
              <td id="{{$comment->id}}-approved_text">
                @if($comment->approved === 1)
                <p>تایید شده</p>
                @elseif($comment->approved === 0)
                 <p>تایید نشده </p>
                @else
                  <p>در انتظار تایید</p>
                  @endif
              </td>
              <td>
                

                <button type="button" id="{{$comment->id}}" onclick="changeStatus({{$comment->id}})" data-url="{{ route('admin.market.comment.status' , $comment->id)}}" class="@if($comment->status == 1) btn btn-success btn-sm @else btn btn-danger btn-sm @endif">@if($comment->status == 1)فعال  @else غیرفعال @endif</button>
              
            
            </td>
              <td class="width-16-rem text-left">
                <a href="{{route('admin.market.comment.show', $comment->id)}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> نمایش</a>
                @if ($comment->approved === 1)
                <button type="button" id="{{$comment->id}}-approved" onclick="changeApprove({{$comment->id}})" data-url="{{ route('admin.market.comment.approved' , $comment->id)}}" class="btn btn-success btn-sm"><i class="fa fa-check"></i> تایید</button>

                @elseif($comment->approved === 0)
                <button type="button" id="{{$comment->id}}-approved" onclick="changeApprove({{$comment->id}})" data-url="{{ route('admin.market.comment.approved' , $comment->id)}}" class="btn btn-danger btn-sm"><i class="fa fa-close"></i> عدم تایید</button>
                
                @else

                <button type="button" id="{{$comment->id}}-approved" onclick="changeApprove({{$comment->id}})" data-url="{{ route('admin.market.comment.approved' , $comment->id)}}" class="btn btn-warning btn-sm"><i class="fa fa-clock"></i> در انتظار تایید</button>
                    
                @endif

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
            if(response.status == true){
              if(response.checked == true){
                $(element).removeClass('btn btn-danger btn-sm')
                $(element).addClass('btn btn-success btn-sm')
                $(element).text('فعال')
                successToast('نظر با موقیت فعال شد');
                
              }else{
                $(element).removeClass('btn btn-success btn-sm')
                $(element).addClass('btn btn-danger btn-sm')
                $(element).text('غیرفعال')
                  successToast('نظر با موقیت غیرفعال شد');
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


<script type="text/javascript">



      function changeApprove(id){
        var element = $("#" + id + '-approved');
        var elementText = $("#" + id + '-approved_text');
        var url = element.attr('data-url');
        var success = '<i class="fa fa-check"></i> تایید'
        var btn_error = '<i class="fa fa-close"></i> عدم تایید'
        
        
        $.ajax({
          url : url,
          type : "POST",
          data : {_token : "{{ csrf_token() }}"},
          success : function(response){
           if(response.approved === true){
              if(response.checked === true){
                $(element).removeClass('btn btn-danger btn-sm')
                $(element).removeClass('btn btn-warning btn-sm')
                $(element).addClass('btn btn-success btn-sm')
                $(element).text('')
                $(element).append(success)
                $(elementText).text('تایید شده')
                successToast('نظر تایید شد');
                
              }else{
                $(element).removeClass('btn btn-success btn-sm')
                $(element).addClass('btn btn-danger btn-sm')
                $(element).text('')
                $(element).append(btn_error)
                $(elementText).text('تایید نشده')
                  successToast('نظر تایید نشد');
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
              @endsection