@extends('admin.layouts.master')


@section('head-tag')
    <title>ویرایش نقش </title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.role.index') }}">نقش ها</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد نقش </li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد نقش </h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.role.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.role.update-permission' , $role->id)}}" method="post">
          @csrf
          @method('PUT')
          <section class="row">

            <section class="col-12 col-md-5">
              <div class="form-group">
                <label for="name">عنوان نقش</label>
                <p id="name">{{$role->name}}</p>
              </div>
              
            </section>
            <section class="col-12 col-md-5">
              <div class="form-group">
                <label for="description">توضیح نقش</label>
                <p id="description">{{$role->description}}</p>
              </div>
             
            </section>
            
            <section class="col-12 col-md-2">
              <button class="btn btn-primary btn-sm mt-md-4 ">ثبت</button>
            </section>

            <section class="col-12">
              <section class="row border-top mt-3 py-3">

              @php
                $rolePermissionsArray = $role->permissions->pluck('id')->toArray()
              @endphp


              @foreach ($permissions as $key => $permission)
              <section class="col-md-3">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="permissions[]" id="{{$permission->id}}" value="{{$permission->id}}" @if(in_array($permission->id , $rolePermissionsArray)) checked @endif>
                  <label for="{{$permission->id}}" class="form-check-label mr-3 mt-1">{{$permission->name}}</label>
                </div>
                @error('permissions')
                  <span class="alert_reqired bg-danger rounded text-white" role="alert">
                    <strong>
                      {{$message}}
                    </strong>
                  </span>
            @enderror
              </section>
              @endforeach
            </section>
            
            </section>

          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection