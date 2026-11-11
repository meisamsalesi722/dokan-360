<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Content\FaqRequest;
use Illuminate\Http\Request;
use App\Models\Content\Faq;

class FAQController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $faqs = FAQ::orderBy('id')->simplePaginate(15);
        return view('admin.content.faq.index' , compact('faqs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('admin.content.faq.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FaqRequest $request)
    {
        $inputs = $request->validated();

        $faq = Faq::create($inputs);
        if ($faq) {
            return redirect()->route('admin.content.faq.index')->with('swal-success', ' پرسش وپاسخ با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.content.faq.index')->with('swal-error', ' ساخت پرسش و پاسخ با شکست موجه شد');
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
    public function edit(Faq $faq)
    {


        return view('admin.content.faq.edit' , compact('faq'));


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(FaqRequest $request, Faq $faq)
    {
        $inputs = $request->validated(); 
        $result = $faq->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.content.faq.index')->with('swal-success', 'پرسش و پاسخ شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.content.faq.index')->with('swal-error', 'ابدیت پرسش و پاسخ با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Faq $faq)
    {
        $result = $faq->delete();
        if ($result) {
            return redirect()->route('admin.content.faq.index')->with('swal-success', 'دسته پرسش و پاسخ با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.content.faq.index')->with('swal-error', 'حذف پرسش و پاسخ با شکست مواجه شد');
        }
    }

    public function status(Faq $faq)
    {
        $faq->status = $faq->status == 0 ? 1 : 0;
        $result = $faq->save();

        if ($result == true) {
            if ($faq->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }


}
