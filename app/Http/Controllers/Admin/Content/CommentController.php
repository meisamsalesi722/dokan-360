<?php

namespace App\Http\Controllers\Admin\Content;

use Illuminate\Http\Request;
use App\Models\Content\Comment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Content\CommentRequest;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $unSeenComments = Comment::where('commentable_type' , 'App\Models\Content\Post')->where('seen' , 0)->get();
        foreach($unSeenComments as $unSeenComment){
            $unSeenComment->seen = 1;
            $unSeenComment->save();
        }


        $comments = Comment::orderBy('id' , 'desc')->where('commentable_type' , 'App\Models\Content\Post')->simplePaginate('15');
        return view('admin.content.comment.index' , compact('comments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.content.comment.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Comment $comment)
    {
        return view('admin.content.comment.show', compact('comment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function status(Comment $comment)
    {
        $comment->status = $comment->status == 0 ? 1 : 0;
        $result = $comment->save();

        if ($result == true) {
            if ($comment->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }

    public function approved(Comment $comment)
    {
        if($comment->approved === null){
            $comment->approved = 1;
        }else{
            $comment->approved = $comment->approved === 0 ? 1 : 0;
        }
        $result = $comment->save();

        if ($result == true) {
        if($comment->approved === 0) {
                return response()->json(['approved' => true, 'checked' => false]);
            }else {
                return response()->json(['approved' => true, 'checked' => true]);
            }
             
            }else {
                return response()->json(['approved' => false]);
            }
        } 


        public function answer(CommentRequest $request,Comment $comment){

            if($comment->parent_id == null){

            $inputs = $request->validated();
            $inputs['author_id'] = auth()->id();
            $inputs['parent_id'] = $comment->id;
            $inputs['commentable_id'] = $comment->commentable_id;
            $inputs['commentable_type'] = $comment->commentable_type;
            $inputs['seen'] = 0;
            $inputs['approved'] = 1;
            $inputs['status'] = 1;

            
            $comment = Comment::create($inputs);

            if ($comment) {
                return redirect()->route('admin.content.comment.index')->with('swal-success', ' پاسخ با موفقیت ثبت شد');
            } else {
                return redirect()->route('admin.content.comment.index')->with('swal-error', ' ساخت پاسخ نظر با شکست موجه شد');
            }

            }else{
            return redirect()->route('admin.content.comment.index')->with('swal-error', 'خطا');
            }

    }

}
