<?php

namespace App\Http\Controllers\Customer\Market;

use Illuminate\Http\Request;
use App\Models\Market\Compare;
use App\Models\Market\Product;
use App\Models\Content\Comment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function product(Product $product){
        abort_unless((int) $product->status === 1, 404);

        $product->load([
            'brand',
            'colors',
            'guarantees',
            'images',
            'approvedComments.user',
            'approvedComments.answers.user',
        ]);

        $relatedProducts = Product::with([
            'colors',
            'users' => function ($query) {
                $query->where('users.id', auth()->id());
            },
        ])
            ->where('status', 1)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(10)
            ->get();

        return view('customer.market.product.product', compact('product' , 'relatedProducts'));
    }

    public function addComment(Product $product , Request $request){
        $request->validate([
            'body' => 'required|max:5000',
        ]);

        $inputs['body'] = str_replace(PHP_EOL , '<br/>' , $request->body);
        $inputs['author_id'] = Auth::user()->id;
        $inputs['commentable_id'] = $product->id;
        $inputs['commentable_type'] = Product::class;
        $inputs['seen'] = 0;
        Comment::create($inputs);
        return back();
    }

    public function addToFavorite(Product $product){
        if(Auth::check()){
            $product->users()->toggle([Auth::user()->id]);
            if($product->users->contains(Auth::user()->id)){

                return response()->json(['status' => 1]);

            }else{
                return response()->json(['status' => 2]);

            }

        }else{
            return response()->json(['status' => 3]);
        }
    }
    public function addToCompare(Product $product){
        if(!Auth::check()){
            return response()->json(['status' => 3]);
        }

        $user = Auth::user();

        if($user->compare()->count() > 0){
            $userCompareList = $user->compare;
        }else{
            $userCompareList = Compare::create([
                'user_id' => $user->id
            ]);
        }
        $product->compares()->toggle([$userCompareList->id]);
        if($product->compares->contains($userCompareList->id)){

            return response()->json(['status' => 1]);

        }else{
            return response()->json(['status' => 2]);

        }
    }

    public function removeCompare(Product $product){
        if(!Auth::check()){
            return redirect()->route('auth.customer.login-register-form');
        }

        $userCompareList = Auth::user()->compare;

        if($userCompareList != null){
            $product->compares()->detach($userCompareList->id);
        }

        return redirect()->back();
    }

    public function addRate(Product $product , Request $request){
        $inputs = $request->validate([
            'rating' => 'required|integer|between:1,5',
        ]);

        $productIds = auth()->user()->isUserPurchedProduct($product->id);
        if(Auth::check() && $productIds->count() > 0){
            $user = Auth::user();
            $user->rate($product , $inputs['rating']);
            return redirect()->back()->with('alert-section-success' , 'امتیاز شما با موفقیت ثبت گردید');
        }else{
            return redirect()->back()->with('alert-section-error' , 'شما اجازه ثبت امتیاز ندارید - ابتدا باید محصول را خریداری نمایید');

        }
    }
}
