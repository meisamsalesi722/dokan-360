<?php

namespace App\Http\Controllers\Customer;

use App\Models\Content\Page;
use App\Models\Market\Brand;
use Illuminate\Http\Request;
use App\Models\Content\Banner;
use App\Models\Market\Product;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Market\ProductCategory;

class HomeController extends Controller
{

    public function Home()
    {

        Auth::loginUsingId(125);


        $slideShowImages = Banner::where('position', 0)->where('status', 1)->get();
        $topBanners = Banner::where('position', 1)->where('status', 1)->take('2')->get();
        $middleBanners = Banner::where('position', 2)->where('status', 1)->take('2')->get();
        $bottomBanner = Banner::where('position', 3)->where('status', 1)->first();

        $brands = Brand::all();
        // $mostVisitedProducts = Product::latest()->take(10)->get();
$mostVisitedProducts = Product::with('colors')
    ->withExists([
        'users as is_favorite' => function ($query) {
            $query->where('users.id', auth()->id());
        }
    ])
    ->latest()
    ->take(10)
    ->get();
        $offerVisitedProducts = Product::latest()->take(10)->get();
        return view('customer.home', compact('slideShowImages', 'topBanners', 'middleBanners', 'bottomBanner', 'brands', 'mostVisitedProducts', 'offerVisitedProducts'));
    }


    public function products(Request $request , ProductCategory $category)
    {
        
    //    if($category->products->isNotEmpty()){
    //         $productModel = $category->products();
    //     // dd('hi');
    // }else{
    //     $productModel = new Product();
    //     // dd('hi 1');
    //    }
    $categoryIds = collect([$category->id]);

$findChildren = function ($categoryId) use (&$findChildren, &$categoryIds) {

    $children = ProductCategory::where('parent_id', $categoryId)
        ->pluck('id');

    foreach ($children as $childId) {
        $categoryIds->push($childId);

        $findChildren($childId);
    }
};

$findChildren($category->id);

$productModel = Product::whereIn('category_id', $categoryIds);

        //get brands
        $brands = Brand::all();
        $categories = ProductCategory::whereNull('parent_id')->get();


        //switch for set sort filtering
        switch ($request->sort) {
            case '1':
                $column = 'created_at';
                $direction = 'DESC';
                break;
            case '2':
                $column = 'price';
                $direction = 'DESC';
                break;
            case '3':
                $column = 'price';
                $direction = 'ASC';
                break;
            case '4':
                $column = 'view';
                $direction = 'DESC';
                break;
            case '5':
                $column = 'sold_number';
                $direction = 'DESC';
                break;

            default:
                $column = 'created_at';
                $direction = 'DESC';
        }
        
        if ($request->search) {
            $query = $productModel->where('name', 'LIKE', '%' . $request->search . '%')->orderBy($column, $direction);
        } else {
            $query = $productModel->orderBy($column, $direction);
        }
        //apply filter for price range
        $products = $request->min_price && $request->max_price ? $query->wherebetween('price', [$request->min_price, $request->max_price]) : $query->when($request->min_price, function ($query) use ($request) {
            $query->where('price', '>=', $request->min_price)->get();
        })->when($request->max_price, function ($query) use ($request) {
            $query->where('price', '<=', $request->max_price)->get();
        })->when(!($request->min_price && $request->max_price), function ($query) {
            $query->get();
        });

        $products = $products->when($request->brands , function() use ($request , $products){
            $products->whereIn('brand_id' , $request->brands);
        });
        $products = $products->paginate(12);
        $products->appends($request->query());
        


        //get selected brands and convert them to array for view
        $sellectedBrandsArray = [];
        if($request->brands){
            $sellectedBrands = Brand::find($request->brands);
            foreach ($sellectedBrands as $sellectedBrand) {
                array_push($sellectedBrandsArray, $sellectedBrand->original_name);
            }
        }

        return view('customer.market.product.products', compact('products' , 'brands' , 'sellectedBrandsArray' , 'categories'));
    }

    public function page(Page $page)
    {
        return view('customer.page' , compact('page'));
    }

    
}
