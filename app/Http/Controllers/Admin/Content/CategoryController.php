<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Services\Image\ImageService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Content\PostCategory;
use App\Http\Requests\Admin\Content\PostCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $user = auth()->user();
        // if($user->can('edit-category')){
            
            $postCategories = PostCategory::orderBy('created_at', 'desc')->simplePaginate(15);
            return view('admin.content.category.index', compact('postCategories'));
        // }else{
        //     abort(404);
        // }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {


        return view('admin.content.category.create');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostCategoryRequest $request, ImageService $imageService)
    {
        $inputs = $request->validated();
        if ($request->hasFile('image')) {


            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'post-category');

            $result = $imageService->createIndexAndSave($request->file('image'));

        };


        if ($result === false) {
            return redirect()->route('admin.content.category.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');

        }
        $inputs['image'] = $result;
        $postCategory = PostCategory::create($inputs);
        if ($postCategory) {
            return redirect()->route('admin.content.category.index')->with('swal-success', 'دسته بندی شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.content.category.index')->with('swal-error', 'ثبت دسته بندی با شکست موجه شد');
        }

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
    public function edit(PostCategory $postCategory)
    {
        return view('admin.content.category.edit', compact('postCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PostCategoryRequest $request, PostCategory $postCategory, ImageService $imageService){
        $inputs = $request->validated();
        $currentImage = $request->input('currentImage');


        if ($request->hasFile('image')) {

            if (!empty($postCategory->image)) {
                $imageService->deleteDirectoryAndFiles($postCategory->image['directory']);
            }
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'post-category');
            $result = $imageService->createIndexAndSave($request->file('image'));


            if ($result === false) {
                return redirect()->route('admin.content.category.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
            }
            $inputs['image'] = $result;

        } else {
            if ($currentImage !== null && !empty($postCategory->image)) {
                $image = $postCategory->image;
                $image['currentImage'] = $currentImage;
                $inputs['image'] = $image;
            }
        }


        /* ------------------------------------------------------------------*/
        $result = $postCategory->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.content.category.index')->with('swal-success', 'دسته بندی شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.content.category.index')->with('swal-error', 'ابدیت دسته بندی با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PostCategory $postCategory)
    {
        $result = $postCategory->delete();
        if ($result) {
            return redirect()->route('admin.content.category.index')->with('swal-success', 'دسته بندی شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.content.category.index')->with('swal-error', 'حذف دسته بندی با شکست مواجه شد');
        }
    }


    public function status(PostCategory $postCategory)
    {
        $postCategory->status = $postCategory->status == 0 ? 1 : 0;
        $result = $postCategory->save();

        if ($result == true) {
            if ($postCategory->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
}
