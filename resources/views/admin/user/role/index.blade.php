@extends('admin.layouts.master')



@section('head-tag')
    <title>نقش ها</title>
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">نقش ها</li>
  </ol>
</nav>


<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>نقش ها</h5>
        
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.role.create')}}" class="btn btn-info btn-sm">ایجاد نقش جدید</a>
        <div class="max-with-16-rem">
          <input type="text" class="form-control form-text form-control-sm" name="" id="" placeholder="جستجو">
        </div>
      </scetion>

      <section class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>نام نقش</th>
              <th>دسترسی ها</th>
              <th class="max-width-16-rem text-center"><i class="fa fa-cogs"></i> تنظیمات</th>
            </tr>
          </thead>
          <tbody>


            @foreach ($roles as $role)
            
            <tr class="line-h-01rem">
              <th>{{$loop->iteration}}</th>
              <td>{{$role->name}}</td>
              <td class="d-flex flex-column">
                @if (empty($role->permissions()->get()->toArray()))
                <span class="text-danger" > برای این نقش هیچ سطح دسترسی تعریف نشده است</span>
                @else
                @foreach ($role->permissions as $permission)
                <p>{{$loop->iteration}}-{{$permission->name}}</p>
                
                @endforeach
                @endif
              </td>
              <td class="width-22-rem text-left">
                
                <a href="{{route('admin.user.role.edit-permission' , $role->id)}}" class="btn btn-warning btn-sm text-white"><i class="fa fa-user-graduate"></i> دسترسی ها</a>
                <a href="{{route('admin.user.role.edit' , $role->id)}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> ویرایش</a>
                <form class="d-inline" action="{{route('admin.user.role.destroy', $role->id)}}" method="post">
                  @csrf
                  {{method_field('delete')}}
                  
                  <button class="btn btn-danger btn-sm delete" type="submit"><i class="fa fa-trash-alt"></i> حذف</button>
                </form>              </td>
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

@include('admin.alert.sweetalert.delete-confirm' , ['className' => 'delete'])

@endsection