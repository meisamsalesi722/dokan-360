<?php

namespace App\Http\Controllers\Admin\Ticket;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Ticket\TicketPriorityRequest;
use App\Models\Ticket\TicketPriority;

class TicketPriorityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ticketPriorities = TicketPriority::all();
        return view('admin.ticket.priority.index', compact('ticketPriorities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.ticket.priority.create');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TicketPriorityRequest $request)
    {
        $inputs = $request->validated();
        $ticketPriority = TicketPriority::create($inputs);
        if ($ticketPriority) {
            return redirect()->route('admin.ticket.priority.index')->with('swal-success', 'تیکت شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.ticket.priority.index')->with('swal-error', 'ثبت تیکت با شکست موجه شد');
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
    public function edit(TicketPriority $ticketPriority)
    {
        return view('admin.ticket.priority.edit', compact('ticketPriority'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TicketPriorityRequest $request, TicketPriority $ticketPriority)
    {
        $inputs = $request->validated();
        $result = $ticketPriority->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.ticket.priority.index')->with('swal-success', 'تیکت شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.ticket.priority.index')->with('swal-error', 'ابدیت تیکت با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(TicketPriority $ticketPriority)
    {
        $result = $ticketPriority->delete();
        if ($result) {
            return redirect()->route('admin.ticket.priority.index')->with('swal-success', 'تیکت شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.ticket.priority.index')->with('swal-error', 'تیکت بندی با شکست مواجه شد');
        }    }



    public function status(TicketPriority $ticketPriority){

        $ticketPriority->status = $ticketPriority->status == 0 ? 1 : 0;
        $result = $ticketPriority->save();
        if($result){
                if($ticketPriority->status == 0){
                    return response()->json(['status' => true, 'checked' => false]);
                }
                else{
                    return response()->json(['status' => true, 'checked' => true]);
                }
        }
        else{
            return response()->json(['status' => false]);
        }

    }


}
