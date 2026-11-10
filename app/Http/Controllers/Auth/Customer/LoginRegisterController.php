<?php

namespace App\Http\Controllers\Auth\Customer;

use Carbon\Carbon;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use App\Http\Services\Message\MessageService;
use App\Http\Services\Message\SMS\SmsService;
use App\Http\Services\Message\Email\EmailService;
use App\Http\Requests\Auth\Customer\LoginRegisterRequest;
use Illuminate\Validation\Concerns\FilterEmailValidation;

class LoginRegisterController extends Controller
{
    public function loginRegisterForm(){
        return view('customer.auth.login-register'); 
    }

    public function loginRegister(LoginRegisterRequest $request){

        $inputs = $request->validated();
        //chek id is email or mobile number
        if(filter_var($inputs['id'] , FILTER_VALIDATE_EMAIL)){

            $type = 1;//type = 1 => id is email
            $user = User::where('email' , $inputs['id'])->first();
            if(empty($user)){
                $newUser['email'] = $inputs['id'];
            } 

        }elseif(preg_match('/^(\+98|98|0)9\d{9}$/' ,$inputs['id'])){
            $type = 0 ;//type = 0 => id is mobile number

            //all mobile number are in format 9** *** ***
            $inputs['id'] = ltrim($inputs['id'] , 0);
            $inputs['id'] = substr($inputs['id'] , 0  , 2) === 98 ? substr($inputs['id'] , 2): $inputs['id'] ;
            $inputs['id'] = str_replace('+98' , '' , $inputs['id']);

            $user = User::where('mobile' , $inputs['id'])->first();
            if(empty($user)){
                $newUser['mobile'] = $inputs['id'];
            } 
        }
        else{
            $errorText = 'شناسه ورودی شما نه ایمیل است نه موبایل';
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id', $errorText]);
        }

        if(empty($user)){
            // OTP-authenticated accounts get an unguessable password instead of a shared one.
            $newUser['password'] = Hash::make(Str::random(40));
            $newUser['activation'] = 1 ;
            $user = User::create($newUser);
        }

        // invalidate any previous unused codes before issuing a new one
        Otp::where('user_id' , $user->id)->where('used' , 0)->update(['used' => 1]);

        // create otp code
        $otpCode = (string) random_int(100000 , 999999);
        $token = Str::random(60);
        $otpInputs = [
            'token' => $token,
            'user_id' => $user->id,
            'otp_code' => Hash::make($otpCode),
            'login_id' => $inputs['id'],
            'type' => $type
        ];

        Otp::create($otpInputs);

        $this->sendOtpCode($type , $inputs['id'] , $otpCode , $user->mobile);

        return redirect()->route('auth.customer.login-confirm-form' , $token);
    }

    private function sendOtpCode(int $type , string $loginId , string $otpCode , ?string $mobile): void
    {
        if($type === 0){
            $smsService = new SmsService();
            $smsService->setFrom(Config::get('sms.otp_from'));
            $smsService->setTo(["0" . $mobile]);
            $smsService->setText("مجموعه آمازون \n کد تایید شما : $otpCode\n لغو11");
            $smsService->setIsFlash(true);

            $messageService = new MessageService($smsService);
        }
        else{
            $emailService = new EmailService();
            $details = [
                'title' => 'ایمیل فعالسازی',
                'body' => "کد فعالسازی شما :$otpCode"
            ];
            $emailService->setDetails($details);
            $emailService->setFrom('noreply@example.com' , 'example');
            $emailService->setSubject('کد احراز هویت');
            $emailService->setTo($loginId);

            $messageService = new MessageService($emailService);
        }

        $messageService->send();
    }

    public function loginConfirmForm($token){
        $otp = Otp::where('token' , $token)->first();
        if(empty($otp)){
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id'=>'آدرس وارد شده نامعتبر میباشد']);
        }
        return view('customer.auth.login-confirm' , compact('token' , 'otp'));
    }

    public function loginConfirm($token , LoginRegisterRequest $request){

        $inputs = $request->validated();

        $otp = Otp::where('token' , $token)->where('used' , 0)->where('created_at', '>=' , Carbon::now()->subMinute(5)->toDateTimeString())->first();

        if(empty($otp)){
            return redirect()->route('auth.customer.login-confirm-form' , $token)->withErrors(['id'=>'آدرس وارد شده نامعتبر میباشد']);
        }

        $attemptsKey = 'otp-attempts:' . $token;
        $attempts = (int) Cache::get($attemptsKey , 0);

        if($attempts >= 5){
            $otp->update(['used' => 1]);
            Cache::forget($attemptsKey);
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id'=>'تعداد تلاش‌های ناموفق بیش از حد مجاز است. لطفا دوباره درخواست کد کنید.']);
        }

        $enteredCode = convertPersianToEnglish(convertArabicToEnglish((string) $inputs['otp']));

        //if otp code not match
        if(! Hash::check($enteredCode , $otp->otp_code)){
            Cache::put($attemptsKey , $attempts + 1 , Carbon::now()->addMinutes(10));
            return redirect()->route('auth.customer.login-confirm-form' , $token)->withErrors(['id'=>'کد وارد شده صحیح نمیباشد']);
        }

        Cache::forget($attemptsKey);

        //if everything is ok:
        $otp->update(['used' => 1]);
        $user = $otp->user()->first();
        if(! $user){
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id'=>'کاربر مورد نظر یافت نشد']);
        }
        if($otp->type == 0 && empty($user->mobile_verified_at)){
            $user->update(['mobile_verified_at' => Carbon::now()]);
        }elseif($otp->type == 1 && empty($user->email_verified_at)){
            $user->update(['email_verified_at' => Carbon::now()]);
        }
        Auth::login($user);
        return redirect()->route('customer.home');
    }

    public function loginResendOtp($token){
        $otp = Otp::where('token' , $token)->where('used' , 0)->first();

        if(empty($otp)){
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id'=>'ادرس وارد شده نامعتبر است']);
        }

        $user = $otp->user()->first();
        if(! $user){
            return redirect()->route('auth.customer.login-register-form')->withErrors(['id'=>'کاربر مورد نظر یافت نشد']);
        }

        $type = $otp->type;
        $loginId = $otp->login_id;

        // the token can only be used once
        Otp::where('user_id' , $user->id)->where('used' , 0)->update(['used' => 1]);

        $otpCode = (string) random_int(100000 , 999999);
        $token = Str::random(60);
        Otp::create([
            'token' => $token,
            'user_id' => $user->id,
            'otp_code' => Hash::make($otpCode),
            'login_id' => $loginId,
            'type' => $type
        ]);

        $this->sendOtpCode($type , $loginId , $otpCode , $user->mobile);

        return redirect()->route('auth.customer.login-confirm-form' , $token);
    }

    public function logout(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('customer.home');
    }


}
