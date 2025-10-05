@extends('customer.layouts.master-two-col')

@section('head-tag')
    <title>تکمیل اطلاعات ارسال کالا</title>
@endsection
@section('content')


<!-- start cart -->
<section class="mb-4">
            <section class="container-xxl" >
                <section class="row">
                    <section class="col">
                        <!-- start vontent header -->
                        <section class="content-header">
                            <section class="d-flex justify-content-between align-items-center">
                                <h2 class="content-header-title">
                                    <span>تکمیل اطلاعات ارسال کالا (آدرس گیرنده، مشخصات گیرنده، نحوه ارسال) </span>
                                </h2>
                                <section class="content-header-link">
                                    <!--<a href="#">مشاهده همه</a>-->
                                </section>
                            </section>
                        </section>

                        <section class="row mt-4">
                            <section class="col-md-9">
                                <section class="content-wrapper bg-white p-3 rounded-2 mb-4">

                                    <!-- start vontent header -->
                                    <section class="content-header mb-3">
                                        <section class="d-flex justify-content-between align-items-center">
                                            <h2 class="content-header-title content-header-title-small">
                                                انتخاب آدرس و مشخصات گیرنده
                                            </h2>
                                            <section class="content-header-link">

                                            </section>
                                        </section>
                                        
                                    </section>
                                    @if($errors->any())

                                    <section class="address-alert alert alert-primary d-flex align-items-center p-2" role="alert">
                                        <i class="fa fa-info-circle flex-shrink-0 me-2"></i>
                                        <secrion>
                                            لطفا اطلاعات خواسته شده را با دقت وارد کنید
                                        </secrion>
                                    </section>

                                    @endif
                                    @if(empty(auth()->user()->addresses))

                                    <section class="address-alert alert alert-primary d-flex align-items-center p-2" role="alert">
                                        <i class="fa fa-info-circle flex-shrink-0 me-2"></i>
                                        <secrion>
                                            پس از ایجاد آدرس، آدرس را انتخاب کنید.
                                        </secrion>
                                    </section>
                                    @endif


                                    <section class="address-select">

                                    @foreach (auth()->user()->addresses as $address)
                                    
                                    <!--checked="checked"-->
                                    <input type="radio" form="myForm" name="address_id" value="{{ $address->id }}" id="a-{{ $address->id }}"/> 
                                    <label for="a-{{ $address->id }}" class="address-wrapper mb-2 p-2">
                                        <section class="mb-2">
                                            <i class="fa fa-map-marker-alt mx-1"></i>
                                            آدرس : {{ $address->address ?? '-' }}
                                        </section>
                                        <section class="mb-2">
                                            <i class="fa fa-user-tag mx-1"></i>
                                            گیرنده : {{ $address->recipient_first_name ?? '-' }} {{ $address->recipient_last_name ?? '-' }}
                                        </section>
                                        <section class="mb-2">
                                            <i class="fa fa-mobile-alt mx-1"></i>
                                            موبایل گیرنده : {{ $address->mobile ?? '-'}}
                                            </section>
                                            <a class="" data-bs-toggle="modal" data-bs-target="#edit-address-{{ $address->id }}" ><i class="fa fa-edit"></i> ویرایش آدرس</a>
                                            <span class="address-selected">کالاها به این آدرس ارسال می شوند</span>
                                        </label>

                                                                                    <!-- start edit address Modal -->
                                            <section class="modal fade" id="edit-address-{{ $address->id }}" tabindex="-1" aria-labelledby="add-address-label" aria-hidden="true">
                                                <section class="modal-dialog">
                                                    <section class="modal-content">
                                                        <section class="modal-header">
                                                            <h5 class="modal-title" id="add-address-label"><i class="fa fa-plus"></i> ویرایش آدرس </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </section>
                                                        <section class="modal-body">
                                                            <form class="row" action="{{ route('customer.sales-process.update-address' , $address->id) }}" method="post">
                                                                @csrf
                                                                @method('PUT')
                                                                <section class="col-6 mb-2">
                                                                    <label for="province" class="form-label mb-1">استان</label>
                                                                    <select name="province_id" class="form-select form-select-sm" id="province-{{ $address->id }}">
                                                                        <option selected>استان را انتخاب کنید</option>
                                                                        @foreach ($provinces as $province)
                                                                        
                                                                        <option  value="{{ $province->id }}" data-url="{{ route('customer.sales-process.get-cities' , $province->id) }}" {{ $address->province_id == $province->id ? 'selected' : ''}} >{{ $province->name }}</option>
                                                                        
                                                                        @endforeach
                                                                        
                                                                    </select>
                                                                    @error('province_id')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="city" class="form-label mb-1">شهر</label>
                                                                    <select name="city_id" class="form-select form-select-sm" id="city-{{ $address->id }}">
                                                                        <option selected>استان را انتخاب کنید</option>
                                                                        
                                                                    </select>
                                                                    @error('city_id')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-12 mb-2">
                                                                    <label for="address" class="form-label mb-1">نشانی</label>
                                                                    <textarea  name="address" class="form-control form-control-sm" id="address" placeholder="نشانی">{{ old('address' , $address->address) }}</textarea>
                                                                    @error('address')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="postal_code" class="form-label mb-1">کد پستی</label>
                                                                    <input type="text" value="{{ old('postal_code' , $address->postal_code) }}" name="postal_code" class="form-control form-control-sm" id="postal_code" placeholder="کد پستی">
                                                                    @error('postal_code')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-3 mb-2">
                                                                    <label for="no" class="form-label mb-1">پلاک</label>
                                                                    <input type="text" name="no" value="{{ old('no' , $address->no) }}" class="form-control form-control-sm" id="no" placeholder="پلاک">
                                                                    @error('no')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-3 mb-2">
                                                                    <label for="unit" class="form-label mb-1">واحد</label>
                                                                    <input type="text" name="unit" value="{{ old('unit' , $address->unit) }}" class="form-control form-control-sm" id="unit" placeholder="واحد">
                                                                    @error('unit')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>
                                                                
                                                                <section class="border-bottom mt-2 mb-3"></section>

                                                                <section class="col-12 mb-2">
                                                                    <section class="form-check">
                                                                        <input name="receiver" {{ old('receiver') == 'on' || $address->recipient_first_name ? 'checked' : ''}} class="form-check-input" type="checkbox" id="receiver">
                                                                        <label class="form-check-label" for="receiver">
                                                                            گیرنده سفارش خودم نیستم(اطلاعات زیر را تکمیل کنید)
                                                                        </label>
                                                                    </section>
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="first_name" class="form-label mb-1">نام گیرنده</label>
                                                                    <input type="text" value="{{ old('recipient_first_name' , $address->recipient_first_name) }}" name="recipient_first_name" class="form-control form-control-sm" id="first_name" placeholder="نام گیرنده">
                                                                    @error('recipient_first_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="last_name" class="form-label mb-1">نام خانوادگی گیرنده</label>
                                                                    <input type="text" value="{{ old('recipient_last_name' , $address->recipient_last_name) }}" name="recipient_last_name" class="form-control form-control-sm" id="last_name" placeholder="نام خانوادگی گیرنده">
                                                                    @error('recipient_last_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="mobile" class="form-label mb-1">شماره موبایل</label>
                                                                    <input type="text" name="mobile" value="{{ old('mobile' ,$address->mobile) }}" class="form-control form-control-sm" id="mobile" placeholder="شماره موبایل">
                                                                    @error('mobile')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>


                                                            </section>
                                                            <section class="modal-footer py-1">
                                                                <button type="submit" class="btn btn-sm btn-primary">ثبت آدرس</button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">بستن</button>
                                                            </section>
                                                        </form>
                                                    </section>
                                                </section>
                                            </section>
                                            <!-- end add address Modal -->
                                        
                                        @endforeach
                                        


                                        <section class="address-add-wrapper">
                                            <button class="address-add-button" type="button" data-bs-toggle="modal" data-bs-target="#add-address" ><i class="fa fa-plus"></i> ایجاد آدرس جدید</button>
                                            <!-- start add address Modal -->
                                            <section class="modal fade" id="add-address" tabindex="-1" aria-labelledby="add-address-label" aria-hidden="true">
                                                <section class="modal-dialog">
                                                    <section class="modal-content">
                                                        <section class="modal-header">
                                                            <h5 class="modal-title" id="add-address-label"><i class="fa fa-plus"></i> ایجاد آدرس جدید</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </section>
                                                        <section class="modal-body">
                                                            <form class="row" action="{{ route('customer.sales-process.add-address') }}" method="post">
                                                                @csrf
                                                                <section class="col-6 mb-2">
                                                                    <label for="province" class="form-label mb-1">استان</label>
                                                                    <select name="province_id" class="form-select form-select-sm" id="province">
                                                                        <option selected>استان را انتخاب کنید</option>
                                                                        @foreach ($provinces as $province)
                                                                        
                                                                        <option value="{{ $province->id }}" data-url="{{ route('customer.sales-process.get-cities' , $province->id) }}">{{ $province->name }}</option>
                                                                        @endforeach
                                                                        
                                                                    </select>
                                                                    @error('province_id')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="city" class="form-label mb-1">شهر</label>
                                                                    <select name="city_id" class="form-select form-select-sm" id="city">
                                                                        <option selected>استان را انتخاب کنید</option>
                                                                        
                                                                    </select>
                                                                    @error('city_id')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>
                                                                <section class="col-12 mb-2">
                                                                    <label for="address" class="form-label mb-1">نشانی</label>
                                                                    <textarea  name="address" class="form-control form-control-sm" id="address" placeholder="نشانی">{{ old('address') }}</textarea>
                                                                    @error('address')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="postal_code" class="form-label mb-1">کد پستی</label>
                                                                    <input type="text" value="{{ old('postal_code') }}" name="postal_code" class="form-control form-control-sm" id="postal_code" placeholder="کد پستی">
                                                                    @error('postal_code')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-3 mb-2">
                                                                    <label for="no" class="form-label mb-1">پلاک</label>
                                                                    <input type="text" name="no" value="{{ old('no') }}" class="form-control form-control-sm" id="no" placeholder="پلاک">
                                                                    @error('no')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-3 mb-2">
                                                                    <label for="unit" class="form-label mb-1">واحد</label>
                                                                    <input type="text" name="unit" value="{{ old('unit') }}" class="form-control form-control-sm" id="unit" placeholder="واحد">
                                                                    @error('unit')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>
                                                                
                                                                <section class="border-bottom mt-2 mb-3"></section>

                                                                <section class="col-12 mb-2">
                                                                    <section class="form-check">
                                                                        <input name="receiver" {{ old('receiver') == 'on' ? 'checked' : ''}} class="form-check-input" type="checkbox" id="receiver">
                                                                        <label class="form-check-label" for="receiver">
                                                                            گیرنده سفارش خودم نیستم(اطلاعات زیر را تکمیل کنید)
                                                                        </label>
                                                                    </section>
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="first_name" class="form-label mb-1">نام گیرنده</label>
                                                                    <input type="text" value="{{ old('recipient_first_name') }}" name="recipient_first_name" class="form-control form-control-sm" id="first_name" placeholder="نام گیرنده">
                                                                    @error('recipient_first_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>

                                                                <section class="col-6 mb-2">
                                                                    <label for="last_name" class="form-label mb-1">نام خانوادگی گیرنده</label>
                                                                    <input type="text" value="{{ old('recipient_last_name') }}" name="recipient_last_name" class="form-control form-control-sm" id="last_name" placeholder="نام خانوادگی گیرنده">
                                                                    @error('recipient_last_name')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>


                                                                <section class="col-6 mb-2">
                                                                    <label for="mobile" class="form-label mb-1">شماره موبایل</label>
                                                                    <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control form-control-sm" id="mobile" placeholder="شماره موبایل">
                                                                    @error('mobile')
                                                                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                                                                            <strong>
                                                                                {{ $message }}
                                                                            </strong>
                                                                        </span>
                                                                    @enderror
                                                                </section>


                                                            </section>
                                                            <section class="modal-footer py-1">
                                                                <button type="submit" class="btn btn-sm btn-primary">ثبت آدرس</button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">بستن</button>
                                                            </section>
                                                        </form>
                                                    </section>
                                                </section>
                                            </section>
                                            <!-- end add address Modal -->
                                        </section>

                                    </section>
                                </section>


                                <section class="content-wrapper bg-white p-3 rounded-2 mb-4">

                                    <!-- start vontent header -->
                                    <section class="content-header mb-3">
                                        <section class="d-flex justify-content-between align-items-center">
                                            <h2 class="content-header-title content-header-title-small">
                                                انتخاب نحوه ارسال
                                            </h2>
                                            <section class="content-header-link">
                                                <!--<a href="#">مشاهده همه</a>-->
                                            </section>
                                        </section>
                                    </section>
                                    <section class="delivery-select ">

                                        <section class="address-alert alert alert-primary d-flex align-items-center p-2" role="alert">
                                            <i class="fa fa-info-circle flex-shrink-0 me-2"></i>
                                            <secrion>
                                                نحوه ارسال کالا را انتخاب کنید. هنگام انتخاب لطفا مدت زمان ارسال را در نظر بگیرید.
                                            </secrion>
                                        </section>

                                        @foreach ($deliveryMethods as $deliveryMethod )
                                        
                                        
                                        <input form="myForm" type="radio" data-delivery-price="{{ $deliveryMethod->amount }}" name="delivery_id" value="{{ $deliveryMethod->id }}" id="d-{{ $deliveryMethod->id }}"/>
                                        <label for="d-{{ $deliveryMethod->id }}" class="col-12 col-md-3 delivery-wrapper mb-2 pt-2">
                                            <section class="mb-2">
                                                <i class="fa fa-shipping-fast mx-1"></i>
                                                {{ $deliveryMethod->name }}
                                            </section>
                                            <section class="mb-2">
                                                <i class="fa fa-calendar-alt mx-1"></i>
                                                تامین کالا از {{ $deliveryMethod->delivery_time . ' ' .$deliveryMethod->delivery_time_unit }} کاری آینده
                                            </section>
                                        </label>
                                        
                                        @endforeach

                                    </section>
                                </section>




                            </section>
                        

                        <!--  -->

                        <section class="col-md-3">
                             @php
                                    $totalProductPrice = 0;
                                    $totalDiscount = 0;
                                
                                @endphp

                                @foreach($cartItems as $cartItem)
                                    @php
                                        $totalProductPrice += $cartItem->cartItemProductPrice() * $cartItem->number;
                                        $totalDiscount += $cartItem->cartItemProductDiscount() * $cartItem->number;
                                    @endphp
                                @endforeach

                                <section class="content-wrapper bg-white p-3 rounded-2 cart-total-price">
                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">قیمت کالاها ({{ $cartItems->count() }})</p>
                                        <p class="text-muted"><span  id="total_product_price">{{ priceFormat($totalProductPrice) }}</span> تومان</p>
                                    </section>

                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">تخفیف کالاها</p>
                                        <p class="text-danger fw-bolder">{{ priceFormat($totalDiscount) }}</span> تومان</p>
                                    </section>

                                    <section class="border-bottom mb-3"></section>

                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">جمع سبد خرید</p>
                                        <p class="fw-bolder"><span id="total_price" data-total-price="{{ $totalProductPrice - $totalDiscount }}">{{ priceFormat($totalProductPrice - $totalDiscount) }}</span> تومان</p>
                                    </section>

                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">هزینه ارسال</p>
                                        <p id="delivery-price" class="text-warning"></p>
                                    </section>

                                    <p class="my-3">
                                        <i class="fa fa-info-circle me-1"></i> کاربر گرامی کالاها بر اساس نوع ارسالی که انتخاب می کنید در مدت زمان ذکر شده ارسال می شود.
                                    </p>

                                    <section class="border-bottom mb-3"></section>

                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">مبلغ قابل پرداخت</p>
                                        <p id="final-total-price" class="fw-bold"></p>
                                    </section>


                                    <form action="{{ route('customer.sales-process.choose-address-and-delivery') }}" method="post" id="myForm">
                                        @csrf
                                    </form>



                                    <section class=""> 
                                        <section id="address-button"  class="text-warning border border-warning text-center py-2 pointer rounded-2 d-block">آدرس و نحوه ارسال را انتخاب کن</section>
                                        <button type="button" onclick="document.getElementById('myForm').submit();" id="next-level"  class="btn btn-danger w-100 d-none">ادامه فرآیند خرید</button>
                                    </section>

                                </section>
                            </section>

                            <!--  -->
                        </section>
                    </section>
                </section>

            </section>
        </section>
        <!-- end cart -->
@endsection


@section('script')
<script>
    $(document).ready(function () {
        $('#province').change(function (){
            var element = $('#province option:selected');
            var url = element.attr('data-url');
        
            $.ajax({
                url : url,
                type: "GET",
                success :function(response){
                    if(response.status){
                        let cities = response.cities;
                        $('#city').empty();
                        cities.map((city) => {
                            $('#city').append($('<option/>').val(city.id).text(city.name));
                        })
                    }else{
                        errorToast('خطا پیش امده است');
                    }
                },
                error : function(){
                    errorToast('خطا پیش امده است');
                    
                }
            
            })
        
        })

        //edit
        var addresses = {!! auth()->user()->addresses !!}

        addresses.map(function(address) {
                var id = address.id;
                var target = `#province-${id}`;
                var selected = `${target} option:selected`;
                
         $(target).change(function (){
            var element = $(selected);
            var url = element.attr('data-url');
        
            $.ajax({
                url : url,
                type: "GET",
                success :function(response){
                    if(response.status){
                        let cities = response.cities;
                        $(`#city-${id}`).empty();
                        cities.map((city) => {
                            $(`#city-${id}`).append($('<option/>').val(city.id).text(city.name));
                        })
                    }else{
                        errorToast('خطا پیش امده است');
                    }
                },
                error : function(){
                    errorToast('خطا پیش امده است');
                    
                }
            
            })
        
        })
    })

})
</script>

<script>
    $(document).ready(function () {


            bill();

            $('input[name="delivery_id"]').change(function(){
                bill();
                
            })


            function bill(){
                

        if($('input[name="delivery_id"]:checked').length != 0 ){
                  var selected_delivery = $('input[name="delivery_id"]:checked');
                  
                }
                
                var selected_delivery_price = 0
                var product_original_price = parseFloat($('#total_price').attr('data-total-price'));

                
                if($('input[name="delivery_id"]:checked').length != 0 ){
                    selected_delivery_price = parseFloat(selected_delivery.attr('data-delivery-price'));
                }
                
                var final_total_price = selected_delivery_price + product_original_price;
                

            
            $('#delivery-price').html(toFarsiNumber(selected_delivery_price)+'تومان');
            $('#final-total-price').html(toFarsiNumber(final_total_price))
            
            
            

        }
    })




    function toFarsiNumber(number){
                const farsiDigits = ['۰' ,'۱' , '۲' ,'۳' ,'۴' ,'۵' ,'۶' ,'۷' ,'۸' ,'۹'];
                // add comma 
                number = new Intl.NumberFormat().format(number);
                //convert to farsi
                return number.toString().replace(/\d/g, x =>farsiDigits[x])

              }
</script>
@endsection

