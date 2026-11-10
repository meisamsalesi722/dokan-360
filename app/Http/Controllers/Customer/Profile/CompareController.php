<?php

namespace App\Http\Controllers\Customer\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompareController extends Controller
{
     public function index(){
        $products = optional(auth()->user()->compare)->products ?? collect();
        return view('customer.profile.my-compares', compact('products'));
    }
}
