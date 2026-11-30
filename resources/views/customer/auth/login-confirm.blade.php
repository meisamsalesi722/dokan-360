@extends('customer.layouts.master-simple')

@section('head-tag')
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<style>
  #recend-otp{
    font-size: 0.8rem;
  }
  #timer{
    font-size: 0.8rem;
  }
</style>
@endsection

@section('content')

<section class="vh-100 d-flex justify-content-center align-items-center pb-5">
  <form action="{{ route('auth.customer.login-confirm' , $token) }}" method="post">
    @csrf
        <section class="login-wrapper mb-5">
            <section class="login-logo">
                <a href="{{ route('customer.home') }}"><img src="{{ $siteLogo }}" width="794" height="180" alt="Dokan360"></a>
            </section>
            <section class="login-title mb-2">
              <a href="{{ route('auth.customer.login-register-form') }}" >
                <i class="fa fa-arrow-right"></i>
              </a>
            </section>
            <section class="login-title">
              کد تایید را وارد نمایید 
            </section>            
            <section class="login-info">{{ $otp->type == 0 ? "کد تایید برای شماره موبایل $otp->login_id ارسال گردید" : "کد تایید برای ایمیل $otp->login_id ارسال گردید" }}</section>
            <section class="login-input-text">
                <input type="text" name="otp" value="{{ old('otp') }}" >
                @error('otp')
                        <span class="alert_reqired bg-danger text-white rounded" role="alert">
                          <strong>
                            {{ $message }}
                          </strong>
                        </span>
                  @enderror
            </section>
            <section class="login-btn d-grid g-2"><button class="btn btn-danger">تایید</button></section>

            <section id="recend-otp" class="d-none">
              <button type="submit" formaction="{{ route('auth.customer.login-resend-otp' , $otp->token) }}" formmethod="post" class="btn btn-link p-0 text-decoration-none text-primary">دریافت مجدد کد تایید</button>
            </section>
            <section id="timer"></section>
        </section>
      </form>
    </section>
@endsection

@section('script')


  @php
    $timer = (( new \Carbon\Carbon($otp->created_at))->addMinute(5)->timestamp - \Carbon\Carbon::now()->timestamp) * 1000;
  @endphp

  <script>
    var countDownDate = new Date().getTime() + {{ $timer }};
    var timer = $('#timer');
    var recendOtp = $('#recend-otp');

    var x = setInterval(function(){

      var now = new Date().getTime();
      var distance = countDownDate - now;
      var minutes = Math.floor((distance % (1000 * 60 * 60))/ (1000 * 60));
      var seconds = Math.floor((distance % (1000 * 60))/ (1000));

      if(minutes == 0){
        timer.html('ارسال مجدد کد تایید تا : ' + seconds + 'ثانیه دیگر');
      }
      else{
        timer.html('ارسال دوباره کد تایید تا  ' + minutes + ':' + seconds + '  دقیقه دیگر');

      }
      if(distance < 0){
        clearInterval(x);
        timer.addClass('d-none');
        recendOtp.removeClass('d-none');
      }
      
    },1000)
    
  </script>


@endsection