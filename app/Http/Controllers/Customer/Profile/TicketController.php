<?php

namespace App\Http\Controllers\Customer\Profile;

use Illuminate\Http\Request;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketFile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Ticket\TicketCategory;
use App\Models\Ticket\TicketPriority;
use App\Http\Services\File\FileService;
use App\Http\Requests\Customer\Profile\StoreTicketRequest;
use App\Http\Requests\Customer\Profile\StoreAnswerTicketRequest;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->tickets()->whereNull('ticket_id')->get();

        return view('customer.profile.tickets.tickets', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {

        return view('customer.profile.tickets.show-ticket', compact('ticket'));
    }

    public function change(Ticket $ticket)
    {
        $ticket->status = $ticket->status == 1 ? 0 : 1;
        $result = $ticket->save();
        if ($result) {
            return redirect()->back()->with('toast-success', 'وضعیت تیکت شما با موفقیت تغییر کرد ');
        } else {
            return redirect()->back()->with('toast-error', 'تغییر وضعیت تیکت شما با شکست مواجه شد');
        }
    }


    public function answer(StoreAnswerTicketRequest $request, Ticket $ticket)
    {

        $inputs = $request->all();
        $inputs['subject'] = $ticket->subject;
        $inputs['description'] = $request->description;
        $inputs['seen'] = 0;
        $inputs['refernce_id'] = $ticket->refernce_id;
        $inputs['user_id'] = auth()->user()->id;
        $inputs['category_id'] = $ticket->category_id;
        $inputs['priority_id'] = $ticket->priority_id;
        $inputs['ticket_id'] = $ticket->id;
        $ticket = Ticket::create($inputs);
        return redirect()->back()->with('swal-success', 'پاسخ شما با موفقیت ثبت شد');
    }

    public function create()
    {

        $ticketCategories = TicketCategory::all();
        $ticketPriorities = TicketPriority::all();
        return view('customer.profile.tickets.create', compact('ticketCategories', 'ticketPriorities'));
    }

    public function store(StoreTicketRequest $request, FileService $fileService)
    {

        DB::transaction(function () use ($request, $fileService) {


            $inputs = $request->all();
            $inputs['user_id'] = auth()->user()->id;
            $ticket = Ticket::create($inputs);



            if ($request->hasFile('file')) {
                $fileService->setexclusiveDirectory('files' . DIRECTORY_SEPARATOR . 'ticket-files');
                $fileService->setFileSize($request->file('file'));
                $fileSize = $fileService->getFileSize();
                $fileName = pathinfo($request->file->getClientOriginalName(), PATHINFO_FILENAME);
                // $result = $fileService->moveToStorage($request->file('file'));
                $result = $fileService->moveToPublic($request->file('file'));
                $fileFormat = $fileService->getFileFormat();
                $inputs['ticket_id'] = $ticket->id;
                $inputs['file_path'] = $result;
                $inputs['file_size'] = $fileSize;
                $inputs['file_type'] = $fileFormat;
                $file = TicketFile::create($inputs);
            }




        });



        return redirect()->route('customer.profile.my-tickets')->with('swal-success', 'تیکت شما با موفقیت ثبت شد');
    }

    public function fileDownload(TicketFile $file)
    {
        return response()->download($file->file_path);
    }

}
