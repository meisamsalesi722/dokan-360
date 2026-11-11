<?php

namespace App\Http\Controllers\Admin\Market;

use App\Models\Market\Brand;
use Illuminate\Http\Request;
use App\Models\Market\Product;
use App\Models\Market\ProductMeta;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Market\ProductCategory;
use App\Models\Market\CategoryAttribute;
use App\Http\Services\Image\ImageService;
use App\Http\Requests\Admin\Market\ProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->simplePaginate(15);

        return view('admin.market.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $productCategories = ProductCategory::all();
        // $productAttributes = CategoryAttribute::all();
        // dd($productAttributes);
        $brands = Brand::all();
        return view('admin.market.product.create', compact('productCategories', 'brands' ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request, ImageService $imageService)
    {
        $inputs = $request->validated();

        //fix time
        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at, 0, $lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s", (int) $realTimestampStart);



        if ($request->hasFile('image')) {
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'product');
            $result = $imageService->createIndexAndSave($inputs['image']);

        }
        if ($result === false) {
            return redirect()->route('admin.market.product.index')->with('swal-error', 'هنگام آپلود عکس خطایی رخ داده است');

        }
        $inputs['image'] = $result;

        // dd($inputs); 

        DB::transaction(function () use ($inputs, $request) {

            $product = Product::create($inputs);
            
            $meta_value = array_map(function($a, $b) {
                return $a . ' ' . $b;
            }, $request->meta_value, $request->unit);

            $metas = array_combine($request->meta_key, $meta_value + $request->unit);

            foreach ($metas as $key => $value) {
                
                $meta = ProductMeta::create([
                    'meta_key' => $key,
                    'meta_value' => $value,
                    'product_id' => $product->id,
                ]);
            }

        });

        return redirect()->route('admin.market.product.index')->with('swal-success', 'محصول شما با موفقیت ثبت شد');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $atts = [];
        $productCategories = ProductCategory::all();
        $attributes = CategoryAttribute::all();
        foreach($attributes as $attribute ){
            array_push($atts , trim($attribute->name));
        }
        
        // dd($atts);
        // dd(in_array('سایز صفحه نمایش' , $atts));
        // array_push($atts ,$meta->meta_key);


        
        $brands = Brand::all();
        return view('admin.market.product.edit', compact('productCategories', 'brands', 'product', 'atts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, Product $product, ImageService $imageService)
    {
        $inputs = $request->validated();
        $currentImage = $request->input('currentImage');

        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at, 0, $lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s", (int) $realTimestampStart);



        if ($request->hasFile('image') && $currentImage !== null) {
            if (!empty($product->image)) {
                $imageService->deleteDirectoryAndFiles($product->image['directory']);
            }
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'product');
            $result = $imageService->createIndexAndSave($request->file('image'), $currentImage);
            $inputs['image'] = $result;

            if ($result === false) {
                return redirect()->route('admin.market.product.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
            }

        } elseif ($request->hasFile('image')) {


            if (!empty($product->image)) {
                $imageService->deleteDirectoryAndFiles($product->image['directory']);
            }
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'product');
            $result = $imageService->createIndexAndSave($request->file('image'));


            if ($result === false) {
                return redirect()->route('admin.market.product.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
            }
            $inputs['image'] = $result;

        } else {
            if ($currentImage !== null && !empty($product->image)) {
                $image = $product->image;
                $image['currentImage'] = $currentImage;
                $inputs['image'] = $image;
            }
        }
        $result = $product->update($inputs);

        if ($request->meta_key != null) {

            $metas = array_combine($request->meta_key, $request->meta_value);

            $product_metas = $product->metas;



            foreach ($metas as $key => $value) {
                $meta = ProductMeta::where('product_id', $product->id)->forcedelete();

            }
            foreach ($metas as $key => $value) {
                $meta = ProductMeta::create([
                    'meta_key' => $key,
                    'meta_value' => $value,
                    'product_id' => $product->id,
                ]);
            }
        }


        if ($result == true) {
            return redirect()->route('admin.market.product.index')->with('swal-success', 'محصول شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.market.product.index')->with('swal-error', 'ابدیت محصول با شکست مواجه شد');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product, ImageService $imageService)
    {
        if (!empty($product->image)) {
            $imageService->deleteIndex($product->image);
        }
        foreach ($product->images()->get() as $gallery) {
            if (!empty($gallery->image)) {
                $imageService->deleteIndex($gallery->image);
            }
            $gallery->delete();
        }
        $product->delete();
        return redirect()->route('admin.market.product.index')->with('swal-success', 'محصول شما با موفقیت حذف شد');
    }


    public function getAttributes($id){
        $attributes = CategoryAttribute::where('category_id', $id)->get();
        return response()->json($attributes);
    }
}
