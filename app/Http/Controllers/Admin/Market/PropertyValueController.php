<?php

namespace App\Http\Controllers\Admin\Market;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Market\CategoryValue;
use App\Models\Market\CategoryAttribute;
use App\Http\Requests\Admin\Market\CategoryValueRequest;

class PropertyValueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CategoryAttribute $categoryAttribute)
    {
        $categoryId = request()->category;
        return view("admin.market.property-category.value.index", compact('categoryAttribute' , 'categoryId'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(CategoryAttribute $categoryAttribute)
    {
        $categoryId = request()->category;
        return view("admin.market.property-category.value.create", compact('categoryAttribute', 'categoryId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryValueRequest $request,CategoryAttribute $categoryAttribute)
    {
        $categoryId = request()->category;

        $inputs = $request->validated();
        $inputs['value'] = json_encode(['value' => $request->value , 'price_increase' => $request->price_increase]);
        $inputs['category_attribute_id'] = $categoryAttribute->id ;
        $value = CategoryValue::create($inputs);
        return redirect()->route('admin.market.value.index' , [$categoryAttribute->id , 'category' => $categoryId])->with('swal-success','مقدار فرم شما با موفقیت ثبت شد ');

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
    public function edit(CategoryAttribute $categoryAttribute , CategoryValue $value) 
    {
        $categoryId = request()->category;

        return view('admin.market.property-category.value.edit', compact('categoryAttribute' , 'value', 'categoryId'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryValueRequest $request , CategoryAttribute $categoryAttribute , CategoryValue $value)
    {
        $categoryId = request()->category;

        $inputs = $request->validated();
        $inputs['value'] = json_encode(['value' => $request->value , 'price_increase' => $request->price_increase]);
        $inputs['category_attribute_id'] = $categoryAttribute->id ;
        $value->update($inputs);
        return redirect()->route('admin.market.value.index' , [$categoryAttribute->id , 'category' => $categoryId])->with('swal-success','مقدار فرم شما با موفقیت ویرایش شد ');
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( CategoryAttribute $categoryAttribute , CategoryValue $value)
    {
        $categoryId = request()->category;

        $value->delete();
        return redirect()->route('admin.market.value.index' , [$categoryAttribute->id , 'category' => $categoryId])->with('swal-success','مقدار فرم شما با موفقیت حذف شد ');

    }
}
