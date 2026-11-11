<?php

namespace App\Http\Controllers\Admin\Ticket;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Ticket\TicketCategory;
use App\Http\Requests\Admin\Ticket\TicketCategoryRequest;

class TicketCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ticketCategories = TicketCategory::all();
        return view('admin.ticket.category.index', compact('ticketCategories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.ticket.category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TicketCategoryRequest $request)
    {
        $inputs = $request->validated();
        $ticketCategory = TicketCategory::create($inputs);
        if ($ticketCategory) {
            return redirect()->route('admin.ticket.category.index')->with('swal-success', 'منو شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.ticket.category.index')->with('swal-error', 'ثبت منو با شکست موجه شد');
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
    public function edit(TicketCategory $ticketCategory)
    {
        return view('admin.ticket.category.edit', compact('ticketCategory'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TicketCategoryRequest $request, TicketCategory $ticketCategory)
    {
        $inputs = $request->validated();
        $result = $ticketCategory->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.ticket.category.index')->with('swal-success', 'منو شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.ticket.category.index')->with('swal-error', 'ابدیت منو با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(TicketCategory $ticketCategory)
    {
        $result = $ticketCategory->delete();
        if ($result) {
            return redirect()->route('admin.ticket.category.index')->with('swal-success', 'منو شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.ticket.category.index')->with('swal-error', 'منو بندی با شکست مواجه شد');
        }
    }


    public function status(TicketCategory $ticketCategory)
    {
        $ticketCategory->status = $ticketCategory->status == 0 ? 1 : 0;
        $result = $ticketCategory->save();

        if ($result == true) {
            if ($ticketCategory->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
}
