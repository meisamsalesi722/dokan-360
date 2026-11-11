<?php

namespace App\Http\Controllers\Admin\Ticket;

use Illuminate\Http\Request;
use App\Models\Ticket\Ticket;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Ticket\TicketRequest;
use App\Http\Requests\Admin\Ticket\TicketCategoryRequest;

class TicketController extends Controller
{

    public function newTickets()
    {
        $tickets = Ticket::with(['user', 'category', 'priority', 'admin.user', 'parent'])->where("seen",0)->get();
        Ticket::whereIn('id', $tickets->pluck('id'))->update(['seen' => 1]);
        return view('admin.ticket.index' , compact('tickets'));
    }

    public function openTickets()
    {
        $tickets = Ticket::with(['user', 'category', 'priority', 'admin.user', 'parent'])->where("status",0)->get();

        return view('admin.ticket.index' , compact('tickets'));
    }

    public function closeTickets()
    {
        $tickets = Ticket::with(['user', 'category', 'priority', 'admin.user', 'parent'])->where("status",1)->get();
        return view('admin.ticket.index' , compact('tickets'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tickets = Ticket::whereNull('ticket_id')->get();

        return view('admin.ticket.index' , compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function show(Ticket $ticket)
    {

        return view('admin.ticket.show' , compact('ticket'));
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


    public function answer(TicketRequest $request , Ticket $ticket){

        $ticketAdmin = auth()->user()->TicketAdmin;
        $inputs = $request->validated();
        $inputs['subject'] = $ticket->subject;
        $inputs['description'] = $request->description;
        $inputs['seen'] = 1;
        $inputs['refernce_id'] = $ticketAdmin->id;
        $inputs['user_id'] = $ticket->user_id;
        $inputs['category_id'] =  $ticket->category_id;
        $inputs['priority_id'] =  $ticket->priority_id;
        $inputs['ticket_id'] = $ticket->id;
        $ticket = Ticket::create($inputs);
        return redirect()->route('admin.ticket.index')->with('swal-success','پاسخ شما با موفقیت ثبت شد');
    }

    public function change(Ticket $ticket){
        $ticket->status = $ticket->status == 1 ? 0 : 1;
        $result = $ticket->save();
        if ($result) {
            return redirect()->back()->with('toast-success', 'وضعیت تیکت شما با موفقیت تغییر کرد ');
        } else {
            return redirect()->back()->with('toast-error', 'تغییر وضعیت تیکت شما با شکست مواجه شد');
        }
    }



}
