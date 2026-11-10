<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use Illuminate\Http\Request;
use App\Models\Market\Product;
use App\Models\Market\CartItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function cart(){

        $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();
        if(Auth::check()){
            $relatedProducts = Product::all();
            return view('customer.sales-process.cart' , compact('cartItems' , 'relatedProducts'));
        }else{
            return redirect()->route('auth.customer.login-register-form');
        }

    }

    public function updateCart(Request $request){
        $validated = $request->validate([
            'number' => 'array',
            'number.*' => 'numeric|min:1|max:5',
        ]);

        $cartItems = CartItem::where('user_id' , auth()->id())->get();

        foreach($cartItems as $cartItem){

            if(isset($validated['number'][$cartItem->id])){
                $cartItem->update(['number' => $validated['number'][$cartItem->id]]);
            }
        }
        return redirect()->route('customer.sales-process.address-and-delivery');
    }

    public function addToCart(Product $product ,Request $request ){
        if(Auth::check()){

            $request->validate([
                'color' => 'nullable|exists:product_colors,id',
                'guarantee' => 'nullable|exists:guarantees,id',
                'number' => 'numeric|min:1|max:5',
            ]);

            $cartItems = CartItem::where('user_id' , auth()->user()->id)->where('product_id' ,$product->id)->get();

            if(!isset($request->color)){
                $request['color'] = null;
            }
            if(!isset($request->guarantee)){
                $request['guarantee'] = null;
            }

            foreach($cartItems as $cartItem){
                if($request->color == $cartItem->color_id && $request->guarantee == $cartItem->guarantee_id){
                    if($cartItem->number != $request->number){

                        $cartItem->update(['number' => $request->number]);

                    }
                        return back()->with('alert-section-success' , 'محصول شما با موفقت ویرایش شد');
                    
                }
            }

            
            $inputs = [];
            $inputs['color_id'] = $request->color;
            $inputs['guarantee_id'] = $request->guarantee;
            $inputs['user_id'] = auth()->user()->id;
            $inputs['product_id'] = $product->id;
            $inputs['number'] = $request->number;
            
            CartItem::create($inputs);
            
            return back()->with('alert-section-success' , 'محصول شما با موفقت به سبد خرید اضافه شد');


        }else{
            return redirect()->route('auth.customer.login-register-form');
        }
    }

    public function removeFromCart(CartItem $cartItem){
        if((int) $cartItem->user_id !== (int) Auth::id()){
            abort(403);
        }

        $cartItem->forceDelete();
        return back();
    }
}
