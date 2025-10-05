<?php

namespace App\Http\Controllers\Customer\Profile;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Customer\Profile\UpdateProfileRequest;

class ProfileController extends Controller
{
    public function index(){
        return view('customer.profile.profile');
    }

    public function update(UpdateProfileRequest $request){

        $inputs = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'national_code' => $request->national_code,
        ];
        // dd($inputs);

        $user = Auth::user();

        $user->update($inputs);

        return redirect()->route('customer.profile.profile')->with('alert-section-success' , 'حساب کاربری با موفقیت ویرایش شد');


    }
}
