<?php

namespace App\Http\Controllers\Admin\Market;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Market\ProductCategory;
use App\Models\Market\CategoryAttribute;
use App\Http\Requests\Admin\Market\CategoryAttributeRequest;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexCategory()
    {
        $categories = ProductCategory::all();
        return view('admin.market.property-category.index' , compact('categories'));
    }
    
    
    public function index(ProductCategory $category)
    {
        $category_attributes = CategoryAttribute::where('category_id' , $category->id)->get();
        return view('admin.market.property-category.property.index' , compact('category_attributes' , 'category'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(ProductCategory $category)
    {
        $productCategories = ProductCategory::all();
        return view('admin.market.property-category.property.create' , compact('productCategories' , 'category'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryAttributeRequest $request , ProductCategory $category)
    {
        $inputs = $request->validated();
        $inputs['category_id'] = $category->id;
        $category_attributes = CategoryAttribute::create($inputs);
        return redirect()->route('admin.market.property.index' , $category->id)->with('swal-success','فرم شما با موفقیت ثبت شد ');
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
    public function edit( ProductCategory $category ,CategoryAttribute $categoryAttribute)
    {
        $productCategories = ProductCategory::all();
        return view('admin.market.property-category.property.edit' , compact('productCategories' , 'categoryAttribute' , 'category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryAttributeRequest $request , ProductCategory $category , CategoryAttribute $categoryAttribute)
    {
        $inputs = $request->validated();
        $categoryAttribute->update($inputs);
        return redirect()->route('admin.market.property.index' , $category->id)->with('swal-success','فرم شما با موفقیت ثبت شد ');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductCategory $category ,CategoryAttribute $categoryAttribute )
    {
        $categoryAttribute->delete();
        return redirect()->route('admin.market.property.index' , $category->id)->with('swal-success','فرم شما با موفقیت حذف شد ');

    }
}
