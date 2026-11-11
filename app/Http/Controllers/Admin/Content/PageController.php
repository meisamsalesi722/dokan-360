<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Content\PageRequest;
use Illuminate\Http\Request;
use App\Models\Content\Page;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pages = Page::orderBy('id' , 'desc')->simplePaginate('15');
        return view('admin.content.page.index' , compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.content.page.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PageRequest $request)
    {
        $inputs = $request->validated();

        $page = Page::create($inputs);
        if ($page) {
            return redirect()->route('admin.content.page.index')->with('swal-success', ' صفحه با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.content.page.index')->with('swal-error', '  ساخت صفحه با شکست موجه شد');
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
    public function edit(Page $page)
    {
        return view('admin.content.page.edit' , compact('page'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PageRequest $request, Page $page)
    {
        $inputs = $request->validated(); 
        $result = $page->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.content.page.index')->with('swal-success', 'صفحه با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.content.page.index')->with('swal-error', 'ابدیت صفحه با شکست مواجه شد');
        }    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Page $page)
    {
        $result = $page->delete();
        if ($result) {
            return redirect()->route('admin.content.page.index')->with('swal-success', 'صفحه با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.content.page.index')->with('swal-error', 'صفحه با شکست مواجه شد');
        }
    }

    public function status(Page $page)
    {
        $page->status = $page->status == 0 ? 1 : 0;
        $result = $page->save();

        if ($result == true) {
            if ($page->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }


}
