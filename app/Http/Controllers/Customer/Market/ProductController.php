<?php

namespace App\Http\Controllers\Customer\Market;

use Illuminate\Http\Request;
use App\Models\Market\Compare;
use App\Models\Market\Product;
use App\Models\Content\Comment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class ProductController extends Controller
{
    public function product(Product $product){
        $product->load([
            'colors',
            'approvedComments.user',
            'approvedComments.answers.user',
        ]);

        $relatedProducts = Product::with([
            'colors',
            'users' => function ($query) {
                $query->where('users.id', auth()->id());
            },
        ])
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
        $user = Auth::user();

        $route = Route::current();

        if($route->getName() == 'customer.market.product.remove-compare'){

            if(Auth::check()){
            $userCompareList = $user->compare;
            $product->compares()->toggle([$userCompareList->id]);
            return redirect()->back();

            }

        }


        if($user->compare()->count() > 0){
            $userCompareList = $user->compare;
        }else{
            $userCompareList = Compare::create([
                'user_id' => $user->id
            ]);
        }
        if(Auth::check()){
            $product->compares()->toggle([$userCompareList->id]);
            if($product->compares->contains($userCompareList->id)){

                return response()->json(['status' => 1]);

            }else{
                return response()->json(['status' => 2]);

            }

        }else{
            return response()->json(['status' => 3]);
        }
    }

    public function addRate(Product $product , Request $request){

        $productIds = auth()->user()->isUserPurchedProduct($product->id);
        if(Auth::check() && $productIds->count() > 0){
            $user = Auth::user();
            $user->rate($product , $request->rating);
            return redirect()->back()->with('alert-section-success' , 'امتیاز شما با موفقیت ثبت گردید');
        }else{
            return redirect()->back()->with('alert-section-error' , 'شما اجازه ثبت امتیاز ندارید - ابتدا باید محصول را خریداری نمایید');

        }
    }
}
