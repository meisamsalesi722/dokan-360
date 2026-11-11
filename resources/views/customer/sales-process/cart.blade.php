@extends('customer.layouts.master-two-col')

@section('head-tag')
  <title>سبد خرید شما</title>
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
                                    <span>سبد خرید شما</span>
                                </h2>
                                <section class="content-header-link">
                                    <!--<a href="#">مشاهده همه</a>-->
                                </section>
                            </section>
                        </section>

                        <section class="row mt-4">
                            <section class="col-md-9 mb-3">
                                <form action="{{ route('customer.sales-process.update-cart') }}" class="content-wrapper bg-white p-3 rounded-2" id="cart_items" method="post">
                                    @csrf
                                    @php
                                        $totalProductPrice = 0;
                                        $totalDiscount = 0;
                                        
                                        @endphp
                        @if($cartItems->count() != 0)

                                        @foreach ($cartItems as $cartItem)

                                        @php
                                        $totalProductPrice += $cartItem->cartItemProductPrice();
                                        $totalDiscount += $cartItem->cartItemProductDiscount();
                                        @endphp
                                        

                                    <section class="cart-item d-md-flex py-3">
                                        <section class="cart-img align-self-start flex-shrink-1">
                                            <img src="{{ $cartItem->product->imageUrl() }}" alt="{{ $cartItem->product->name }}" loading="lazy" decoding="async">
                                        </section>
                                        <section class="align-self-start w-100">
                                            <p class="fw-bold">{{ $cartItem->product->name }}</p>

                                            <p>
                                                @if(!empty($cartItem->color))
                                                <span style="background-color: {{ $cartItem->color->color }};" class="cart-product-selected-color me-1"></span> <span>{{ $cartItem->color->color_name }}</span>
                                                @endif
                                            </p>
                                            <p>
                                                @if(!empty($cartItem->guarantee))
                                                <i class="fa fa-shield-alt cart-product-selected-warranty me-1"></i> <span>{{ $cartItem->guarantee->name }}</span>
                                                @endif
                                            </p>
                                            <p><i class="fa fa-store-alt cart-product-selected-store me-1"></i> <span>کالا موجود در انبار</span></p>
                                            <section>
                                                <section class="cart-product-number d-inline-block ">
                                                    <button class="cart-number cart-number-down" type="button">-</button>
                                                    <input class="number" name="number[{{ $cartItem->id }}]" data-product-discount="{{ $cartItem->cartItemProductDiscount() }}" data-product-price="{{ $cartItem->cartItemProductPrice() }}" type="number" min="1" max="5" step="1" value="{{ $cartItem->number }}" readonly="readonly">
                                                    <button class="cart-number cart-number-up" type="button">+</button>
                                                </section>
                                                <button type="submit" form="remove-cart-{{ $cartItem->id }}" class="border-0 bg-transparent p-0 text-decoration-none cart-delete ms-4"><i class="fa fa-trash-alt"></i> حذف از سبد</button>
                                            </section>
                                        </section>
                                        <section class="align-self-end flex-shrink-1">
                                            @if(!empty($cartItem->product->activeAmazingSales()))
                                            <section class="cart-item-discount text-danger text-nowrap mb-1">{{ priceFormat($cartItem->cartItemProductDiscount()) }} تومان </section>
                                            @endif
                                            <section class="text-nowrap fw-bold">{{ priceFormat($cartItem->cartItemproductprice()) }} تومان </section>
                                        </section>
                                    </section>

                                    @endforeach
                                    
                                    @else
                                    <span>محصولی داخل سبد خرید شما وجود ندارد</span>
                                    @endif
                                    
                                    
                                    
                                    
                                    
                                    
                                </form>

                                @foreach ($cartItems as $cartItem)
                                    <form id="remove-cart-{{ $cartItem->id }}" action="{{ route('customer.sales-process.remove-from-cart', $cartItem) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endforeach
                            </section>
                                    
                            <section class="col-md-3">
                                <section class="content-wrapper bg-white p-3 rounded-2 cart-total-price">
                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">قیمت کالاها (@if(!empty($cartItems)) {{ $cartItems->count() }} @else 0 @endif)</p>
                                        <p class="text-muted" id="total_product_price">{{ priceFormat($totalProductPrice) }} تومان</p>
                                    </section>

                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">تخفیف کالاها</p>
                                        <p class="text-danger fw-bolder" id="total_discount">{{ priceFormat($totalDiscount) }} تومان</p>
                                    </section>
                                    <section class="border-bottom mb-3"></section>
                                    <section class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted">جمع سبد خرید</p>
                                        <p class="fw-bolder" id="total_price">{{priceFormat($totalProductPrice - $totalDiscount)}} تومان</p>
                                    </section>

                                    <p class="my-3">
                                        <i class="fa fa-info-circle me-1"></i>کاربر گرامی  خرید شما هنوز نهایی نشده است. برای ثبت سفارش و تکمیل خرید باید ابتدا آدرس خود را انتخاب کنید و سپس نحوه ارسال را انتخاب کنید. نحوه ارسال انتخابی شما محاسبه و به این مبلغ اضافه شده خواهد شد. و در نهایت پرداخت این سفارش صورت میگیرد.
                                    </p>


                                    <section class="">
                                        <button onclick="document.getElementById('cart_items').submit()"  class="btn btn-danger d-block w-100">تکمیل فرآیند خرید</button>
                                    </section>

                                </section>
                            </section>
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
        bill()

        $('.cart-number').click(function(){
            bill()
        })
    })

    function bill(){
        var total_product_price = 0;
        var total_discount = 0;
        var total_price = 0;

        $('.number').each(function() {
            var prdouctPrice = parseFloat($(this).data('product-price'));
            var prdouctDiscount = parseFloat($(this).data('product-discount')); 
            var number =  parseFloat($(this).val()); 

            total_product_price += prdouctPrice * number;
            total_discount += prdouctDiscount * number;
        })

        total_price = total_product_price - total_discount;

        $('#total_product_price').html(toFarsiNumber(total_product_price)+'تومان');
        $('#total_discount').html(toFarsiNumber(total_discount)+'تومان');
        $('#total_price').html(toFarsiNumber(total_price)+'تومان');
    }

    function toFarsiNumber(number){
                const farsiDigits = ['۰' ,'۱' , '۲' ,'۳' ,'۴' ,'۵' ,'۶' ,'۷' ,'۸' ,'۹'];
                // add comma 
                number = new Intl.NumberFormat().format(number);
                //convert to farsi
                return number.toString().replace(/\d/g, x =>farsiDigits[x])

              }
</script>



<script>
    $('.product-add-to-favorite button').click(function(){
        var url = $(this).attr('data-url');
        var element = $(this);
        $.ajax({
            url : url,
            type : 'POST',
            success : function(result){
                if(result.status == 1){
                    $(element).children().addClass('text-danger');
                    $(element).attr('data-original-title' , 'حذف از علاقه مندی ');
                    $(element).attr('data-bs-original-title' , 'حذف از علاقه مندی ');
                    
                   

                }else if(result.status == 2){
                    $(element).children().removeClass('text-danger');
                    $(element).attr('data-original-title' , 'افزودن به علاقه مندی ');
                    $(element).attr('data-bs-original-title' , 'افزودن به علاقه مندی ');
                    
                    
                }else if(result.status == 3){
                    $('.toast').toast('show')
                }
            }
        })
        
        
    })
</script>

@endsection