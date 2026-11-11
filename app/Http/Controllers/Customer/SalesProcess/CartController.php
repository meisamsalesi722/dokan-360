<?php

namespace App\Http\Controllers\Customer\SalesProcess;

use Illuminate\Http\Request;
use App\Models\Market\Product;
use App\Models\Market\CartItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Market\Guarantee;
use App\Models\Market\ProductColor;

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

        $cartItems = CartItem::with('product')->where('user_id' , auth()->id())->get();
        $errors = [];

        foreach($cartItems as $cartItem){

            if(!isset($validated['number'][$cartItem->id])){
                continue;
            }

            $number = (int) $validated['number'][$cartItem->id];
            $product = $cartItem->product;

            if(!$product || !$product->marketable || $number > $product->availableStock()){
                $errors['number.'.$cartItem->id] = 'موجودی این محصول کمتر از تعداد درخواستی است';
                continue;
            }

            $cartItem->update(['number' => $number]);
        }

        if($errors !== []){
            return back()->withErrors($errors)->withInput();
        }

        return redirect()->route('customer.sales-process.address-and-delivery');
    }

    public function addToCart(Product $product ,Request $request ){
        if(!Auth::check()){
            return redirect()->route('auth.customer.login-register-form');
        }

        $validated = $request->validate([
            'color' => 'nullable|exists:product_colors,id',
            'guarantee' => 'nullable|exists:guarantees,id',
            'number' => 'required|numeric|min:1|max:5',
        ]);

        $colorId = $validated['color'] ?? null;
        $guaranteeId = $validated['guarantee'] ?? null;
        $number = (int) $validated['number'];

        if($colorId !== null && !ProductColor::whereKey($colorId)->where('product_id', $product->id)->exists()){
            return back()->withErrors(['color' => 'رنگ انتخاب شده برای این محصول معتبر نیست'])->withInput();
        }

        if($guaranteeId !== null && !Guarantee::whereKey($guaranteeId)->where('product_id', $product->id)->exists()){
            return back()->withErrors(['guarantee' => 'گارانتی انتخاب شده برای این محصول معتبر نیست'])->withInput();
        }

        if(!$product->marketable){
            return back()->with('alert-section-error', 'این محصول در حال حاضر قابل خریداری نیست');
        }

        $result = DB::transaction(function () use ($product, $colorId, $guaranteeId, $number) {
            $product = Product::whereKey($product->id)->lockForUpdate()->first();

            if(!$product || !$product->marketable || $number > $product->availableStock()){
                return 'stock';
            }

            $cartItem = CartItem::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->where('color_id', $colorId)
                ->where('guarantee_id', $guaranteeId)
                ->first();

            if($cartItem){
                $cartItem->update(['number' => $number]);
                return 'updated';
            }

            CartItem::create([
                'color_id' => $colorId,
                'guarantee_id' => $guaranteeId,
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'number' => $number,
            ]);

            return 'created';
        });

        if($result === 'stock'){
            return back()->withErrors(['number' => 'موجودی محصول کمتر از تعداد درخواستی است'])->withInput();
        }

        return back()->with('alert-section-success', $result === 'updated' ? 'محصول شما با موفقیت ویرایش شد' : 'محصول شما با موفقیت به سبد خرید اضافه شد');
    }

    public function removeFromCart(CartItem $cartItem){
        if((int) $cartItem->user_id !== (int) Auth::id()){
            abort(403);
        }

        $cartItem->forceDelete();
        return back();
    }
}
