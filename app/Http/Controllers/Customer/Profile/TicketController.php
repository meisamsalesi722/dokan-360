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
        $this->ensureOwnership($ticket);

        return view('customer.profile.tickets.show-ticket', compact('ticket'));
    }

    public function change(Ticket $ticket)
    {
        $this->ensureOwnership($ticket);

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
        $this->ensureOwnership($ticket);

        Ticket::create([
            'subject' => $ticket->subject,
            'description' => $request->validated('description'),
            'seen' => 0,
            'refernce_id' => $ticket->refernce_id,
            'user_id' => auth()->id(),
            'category_id' => $ticket->category_id,
            'priority_id' => $ticket->priority_id,
            'ticket_id' => $ticket->id,
        ]);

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
        $inputs = $request->validated();

        DB::transaction(function () use ($request, $fileService, $inputs) {

            $ticket = Ticket::create([
                'subject' => $inputs['subject'],
                'description' => $inputs['description'],
                'priority_id' => $inputs['priority_id'],
                'category_id' => $inputs['category_id'],
                'user_id' => auth()->id(),
            ]);

            if ($request->hasFile('file')) {
                $fileService->setexclusiveDirectory('files' . DIRECTORY_SEPARATOR . 'ticket-files');
                $fileService->setFileSize($request->file('file'));
                $fileSize = $fileService->getFileSize();
                $result = $fileService->moveToPublic($request->file('file'));
                $fileFormat = $fileService->getFileFormat();

                TicketFile::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => auth()->id(),
                    'file_path' => $result,
                    'file_size' => $fileSize,
                    'file_type' => $fileFormat,
                ]);
            }
        });



        return redirect()->route('customer.profile.my-tickets')->with('swal-success', 'تیکت شما با موفقیت ثبت شد');
    }

    public function fileDownload(TicketFile $file)
    {
        if ((int) $file->user_id !== (int) auth()->id()) {
            abort(403);
        }

        abort_unless(is_file($file->file_path), 404);

        return response()->download($file->file_path);
    }

    private function ensureOwnership(Ticket $ticket): void
    {
        if ((int) $ticket->user_id !== (int) auth()->id()) {
            abort(403);
        }
    }

}
