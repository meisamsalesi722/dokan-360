<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Requests\Admin\Content\PostRequest;
use App\Models\Content\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Content\PostCategory;
use App\Http\Services\Image\ImageService;
use App\Http\Requests\Admin\Content\PostCategoryRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->simplePaginate(15);
        return view('admin.content.post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $postCategories = PostCategory::all();

        return view('admin.content.post.create' , compact('postCategories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostRequest $request, ImageService $imageService)
    {

        $inputs = $request->validated();
        //fixed time

        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);
        

        if ($request->hasFile('image')) {


            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'post');

            $result = $imageService->createIndexAndSave($request->file('image'));

            if ($result === false) {
                return redirect()->route('admin.content.psot.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
    
            }

            $inputs['image'] = $result;

        }

        $inputs['author_id'] = auth()->id();

        $post = Post::create($inputs);
        if ($post) {
            return redirect()->route('admin.content.post.index')->with('swal-success', 'پست شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.content.post.index')->with('swal-error', 'ثبت پست با شکست موجه شد');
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
    public function edit(Post $post)
    {

        $postCategories = PostCategory::all();
        

        return view('admin.content.post.edit' , compact('post','postCategories'));
       
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PostRequest $request, Post $post , ImageService $imageService)
    {
        $inputs = $request->validated();  

        $currentImage = $request->input('currentImage');

        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);

        
        
        if ($request->hasFile('image')) {

            if (!empty($post->image)) {
                $imageService->deleteDirectoryAndFiles($post->image['directory']);
            }
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'post');
            $result = $imageService->createIndexAndSave($request->file('image'));


            if ($result === false) {
                return redirect()->route('admin.content.post.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
            }
            $inputs['image'] = $result;

        } else {
            if ($currentImage !== null && !empty($post->image)) {
                $image = $post->image;
                $image['currentImage'] = $currentImage;
                $inputs['image'] = $image;
            }
        }
        $result = $post->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.content.post.index')->with('swal-success', 'دسته بندی شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.content.post.index')->with('swal-error', 'ابدیت دسته بندی با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Post $post)
    {
        $result = $post->delete();
        if ($result) {
            return redirect()->route('admin.content.post.index')->with('swal-success', 'دسته بندی شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.content.post.index')->with('swal-error', 'حذف دسته بندی با شکست مواجه شد');
        }
    }

    public function status(Post $post)
    {
        $post->status = $post->status == 0 ? 1 : 0;
        $result = $post->save();

        if ($result == true) {
            if ($post->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
    public function commentable(Post $post)
    {
        $post->commentable = $post->commentable == 0 ? 1 : 0;
        $result = $post->save();

        if ($result == true) {
            if ($post->commentable == 0) {
                return response()->json(['commentable' => true, 'checked' => false]);
            } else {
                return response()->json(['commentable' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['commentable' => false]);
        }
    }
}
