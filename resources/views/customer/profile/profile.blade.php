@extends('customer.layouts.master-two-col')

@section('head-tag')
  <title>ویرایش حساب کاربری</title>
@endsection


@section('content')

    <!-- start body -->
    <section class="">
        <section id="main-body-two-col" class="container-xxl body-container">
            <section class="row">

                 @include('customer.layouts.partials.profile-sidebar')

                <main id="main-body" class="main-body col-md-9">
                    <section class="content-wrapper bg-white p-3 rounded-2 mb-2">

                        <!-- start vontent header -->
                        <section class="content-header mb-4">
                            <section class="d-flex justify-content-between align-items-center">
                                <h2 class="content-header-title">
                                    <span>اطلاعات حساب</span>
                                </h2>
                                <section class="content-header-link">
                                    <!--<a href="#">مشاهده همه</a>-->
                                </section>
                            </section>
                        </section>
                        <!-- end vontent header -->


                        <section class="d-flex justify-content-end my-4">
                            <a class="btn btn-link btn-sm text-info text-decoration-none mx-1" data-bs-toggle="modal" data-bs-target="#edit-profile"><i class="fa fa-edit px-1"></i>ویرایش حساب</a>
                        </section>


                        <section class="row">
                            <section class="col-6 border-bottom mb-2 py-2">
                                <section class="field-title">نام</section>
                                <section class="field-value overflow-auto">{{ auth()->user()->first_name ?? '-' }}</section>
                            </section>

                            <section class="col-6 border-bottom my-2 py-2">
                                <section class="field-title">نام خانوادگی</section>
                                <section class="field-value overflow-auto">{{ auth()->user()->last_name ?? '-' }}</section>
                            </section>

                            <section class="col-6 border-bottom my-2 py-2">
                                <section class="field-title">شماره تلفن همراه</section>
                                <section class="field-value overflow-auto">0{{ auth()->user()->mobile ?? '-' }}</section>
                            </section>

                            <section class="col-6 border-bottom my-2 py-2">
                                <section class="field-title">ایمیل</section>
                                <section class="field-value overflow-auto">{{ auth()->user()->email ?? '-' }}</section>
                            </section>

                            <section class="col-6 my-2 py-2">
                                <section class="field-title">کد ملی</section>
                                <section class="field-value overflow-auto">{{ auth()->user()->national_code  ?? '-' }}</section>
                            </section>


                        </section>




                    </section>
                </main>
            </section>
        </section>
    </section>
    <!-- end body -->

    <section class="modal fade" id="edit-profile" tabindex="-1" aria-labelledby="edit-profile-label" aria-hidden="true">
                                                <section class="modal-dialog">
                                                    <section class="modal-content">
                                                        <section class="modal-header">
                                                            <h5 class="modal-title" id="edit-profile-label"><i class="fa fa-plus"></i> ویرایش حساب </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </section>
                                                        <section class="modal-body">
                                                            <form class="row" action="{{ route('customer.profile.profile.update') }}" method="post">
                                                                @csrf
                                                                @method('PUT')

                                                                <section class="col-6 mb-2">
                                                                    <label for="first_name" class="form-label mb-1">نام</label>
                                                                    <input type="text" value="{{ old('first_name' , auth()->user()->first_name) }}" name="first_name" class="form-control form-control-sm" id="first_name" placeholder="نام">
                                                                    @error('first_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="last_name" class="form-label mb-1">نام خانوادگی </label>
                                                                    <input type="text" value="{{ old('last_name' , auth()->user()->last_name) }}" name="last_name" class="form-control form-control-sm" id="last_name" placeholder="نام خانوادگی ">
                                                                    @error('last_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="national_code" class="form-label mb-1">شماره ملی</label>
                                                                    <input type="text" name="national_code" value="{{ old('national_code' ,auth()->user()->national_code) }}" class="form-control form-control-sm" id="national_code" placeholder="شماره ملی">
                                                                    @error('national_code')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>


                                                            </section>
                                                            <section class="modal-footer py-1">
                                                                <button type="submit" class="btn btn-sm btn-primary">ویرایش حساب</button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">بستن</button>
                                                            </section>
                                                        </form>
                                                    </section>
                                                </section>
                                            </section>
                                            <!-- end add profile Modal -->



@endsection


