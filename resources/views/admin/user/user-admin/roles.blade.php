@extends('admin.layouts.master')


@section('head-tag')
    <title>ایجاد نقش جدید</title>
@endsection


@section('content')

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.home') }}">خانه</a></li>
    <li class="breadcrumb-item font-size-12"><a href="">بخش کاربران</a></li>
    <li class="breadcrumb-item font-size-12"><a href="{{ route('admin.user.user-admin.index') }}">کاربران ادمین</a></li>
    <li class="breadcrumb-item active font-size-12" aria-current="page">ایجاد نقش جدید</li>
  </ol>
</nav>

<section class="row">
  <section class="col-12">
    <section class="main-body-container">
      <section class="main-body-container-header">
        <h5>ایجاد نقش جدید</h5>
      </section>
      <scetion class="d-flex justify-content-between align-items-center mt-4 mb-2 pb-2 border-bottom">
        <a href="{{route('admin.user.user-admin.index')}}" class="btn btn-info btn-sm">بازگشت</a>
      </scetion>


      <section>
        <form action="{{route('admin.user.user-admin.roles.store' , $user)}}" method="POST" enctype="multipart/form-data">
          @csrf
          <section class="row">




            <section class="col-12 ">
              <div class="form-group">
                <label for="select_roles">نقش ها </label>
                <select name="roles[]" id="select_roles" class=" form-control form-control-sm" multiple>
                  @foreach ($roles as $role)

                  <option value="{{ $role->id }}" @foreach ($user->roles as $user_role)
                    @if ($user_role->id === $role->id)
                      selected
                    @endif
                  @endforeach
                  >{{$role->name}}</option>
                  
                  @endforeach


                </select>
              </div>
              @error('roles')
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
    var select_roles = $('#select_roles');

    select_roles.select2({
      placeholder : 'لطفا نقش هارا انتخواب کنید',
      multiple:true ,
      tags:true,
    })
  </script>

@endsection