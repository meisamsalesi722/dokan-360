<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Services\Image\ImageService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Market\ProductCategory;
use App\Http\Requests\Admin\Market\CategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productCategories = ProductCategory::all();
        return view('admin.market.category.index' , compact('productCategories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = ProductCategory::all();
        return view('admin.market.category.create' , compact('categories'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request , ImageService $imageService)
    {
        $inputs = $request->validated();
        if($request->hasFile('image')){
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'product-category');
            $result = $imageService->createIndexAndSave($inputs['image']);

        }
        if($result === false){
            return redirect()->route('admin.market.category.index')->with('swal-error', 'هنگام آپلود عکس خطایی رخ داده است');

        }
        $inputs['image'] = $result;
        $productCategory = ProductCategory::create($inputs);

        return redirect()->route('admin.market.category.index')->with('swal-success', 'دسته بندی شما با موفقیت ثبت شد');

        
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
    public function edit(ProductCategory $productCategory)
    {
        $parent_categories = ProductCategory::where('parent_id', null)->get()->except($productCategory->id);
        return view('admin.market.category.edit' , compact('productCategory' , 'parent_categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, ProductCategory $productCategory , ImageService $imageService)
    {
        $inputs = $request->validated();
        $currentImage = $request->input('currentImage');
        if($request->hasFile('image')){
            if(!empty($productCategory->image)){
                $imageService->deleteDirectoryAndFiles($productCategory->image['directory']);
            }
            $imageService->setExclusiveDirectory('images'. DIRECTORY_SEPARATOR . 'product-category');
            $result = $imageService->createIndexAndSave( $inputs['image']);
            if($result === false){
                return redirect()->route('admin.market.category.index')->with('swal-error', 'هنگام آپلود عکس خطایی رخ داده است');
                
            }
            $inputs['image'] = $result;
            
        }else{
            if($currentImage !== null && !empty($productCategory->image)){
                $image = $productCategory->image;
                $image['currentImage'] = $currentImage;
                $inputs['image'] = $image;
            }
        }
            $productCategory->update($inputs);
            return redirect()->route('admin.market.category.index')->with('swal-success', 'دسته بندی شما با موفقیت ویرایش شد');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductCategory $productCategory, ImageService $imageService)
    {
        if (!empty($productCategory->image)) {
            $imageService->deleteIndex($productCategory->image);
        }
        $result = $productCategory->delete();
        if ($result) {
            return redirect()->route('admin.market.category.index')->with('swal-success', 'دسته بندی شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.market.category.index')->with('swal-error', 'حذف دسته بندی با شکست مواجه شد');
        }
    }
    public function status(ProductCategory $productCategory)
    {
        $productCategory->status = $productCategory->status == 0 ? 1 : 0;
        $result = $productCategory->save();

        if ($result == true) {
            if ($productCategory->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
    public function show_in_menu(ProductCategory $productCategory)
    {
        $productCategory->show_in_menu = $productCategory->show_in_menu == 0 ? 1 : 0;
        $result = $productCategory->save();

        if ($result == true) {
            if ($productCategory->show_in_menu == 0) {
                return response()->json(['show_in_menu' => true, 'checked' => false]);
            } else {
                return response()->json(['show_in_menu' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['show_in_menu' => false]);
        }
    }
}
