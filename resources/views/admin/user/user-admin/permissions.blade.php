@extends('admin.layouts.master')


@section('head-tag')
    <title>ایجاد سطح دسترسی جدید</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.user-admin.index') }}">کاربران ادمین</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد سطح دسترسی جدید</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد سطح دسترسی جدید</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.user-admin.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.user-admin.permissions.store' , $user)}}" method="POST" enctype="multipart/form-data">
          @csrf
          <section class="row">




            <section class="col-12 ">
              <div class="form-group">
                <label for="select_permissions">نقش ها </label>
                <select name="permissions[]" id="select_permissions" class=" form-control form-control-sm" id="select_permissions" multiple>
                  
                  @foreach ($permissions as $permission)

                  <option value="{{ $permission->id }}" @foreach ($user->permissions as $user_permission)
                    @if ($user_permission->id === $permission->id)
                      selected
                    @endif
                  @endforeach
                  >{{$permission->name}}</option>
                  
                  @endforeach


                </select>
              </div>
              @error('permissions')
                    <span class="alert_reqired bg-danger rounded text-white" role="alert">
                      <strong>
                        {{ $message }}
                      </strong>
                    </span>
              @enderror
            </section>

            

            <section class="col-12">
              <button class="btn btn-primary btn-sm">ثبت</button>
            </section>
          </section>
        </form>
      </section>



    </section>
  </section>
</section>



@endsection


@section('script')

  <script>
    var select_permissions = $('#select_permissions');

    select_permissions.select2({
      placeholder : 'لطفا نقش هارا انتخواب کنید',
      multiple:true ,
      tags:true,
    })
  </script>

@endsection