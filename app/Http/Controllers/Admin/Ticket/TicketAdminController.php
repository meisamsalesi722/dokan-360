<?php

namespace App\Http\Controllers\Admin\Ticket;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Ticket\TicketAdmin;
use App\Http\Controllers\Controller;

class TicketAdminController extends Controller
{
    public function index(){
        $admins = User::where('user_type' , 1)->get();
        return view('admin.ticket.admin.index',compact('admins'));
    }

    public function set(User $admin){
        $result = TicketAdmin::where('user_id',$admin->id)->first() ? TicketAdmin::where('user_id',$admin->id)->forceDelete() : TicketAdmin::create(['user_id' => $admin->id]);

        if ($result) {
            return redirect()->route('admin.ticket.admin.index')->with('toast-success', 'تغییر شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.ticket.admin.index')->with('swal-error', 'ثبت تغییر با شکست موجه شد');
        }
    }
}
