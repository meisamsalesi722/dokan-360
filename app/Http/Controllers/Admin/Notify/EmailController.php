<?php

namespace App\Http\Controllers\Admin\Notify;

use App\Models\User;
use App\Models\Notify\Email;
use Illuminate\Http\Request;
use App\Jobs\SendMailToUsers;
use App\Http\Controllers\Controller;
use App\Http\Services\Message\MessageService;
use App\Http\Requests\Admin\Notify\EmailRequest;
use App\Http\Services\Message\Email\EmailService;

class EmailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $emails = Email::orderBy('published_at')->simplePaginate(15);
        return view('admin.notify.email.index' , compact('emails'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.notify.email.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmailRequest $request)
    {
        $inputs = $request->validated();
        //fixed time

        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);
        

    
        $email = Email::create($inputs);
        if ($email) {
            return redirect()->route('admin.notify.email.index')->with('swal-success', 'ایمیل شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.notify.email.index')->with('swal-error', 'ثبت ایمیل با شکست موجه شد');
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
    public function edit(Email $email)
    {
        return view('admin.notify.email.edit' , compact('email'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EmailRequest $request, Email $email)
    {
        $inputs = $request->validated();
        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);

        
        $result = $email->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.notify.email.index')->with('swal-success', 'ایمیل شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.notify.email.index')->with('swal-error', 'آبدیت ایمیل با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Email $email)
    {
        $result = $email->delete();
        if ($result) {
            return redirect()->route('admin.notify.email.index')->with('swal-success', 'ایمیل شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.notify.email.index')->with('swal-error', 'حذف ایمیل با شکست مواجه شد');
        }    
    }

    public function status(Email $email)
    {
        $email->status = $email->status == 0 ? 1 : 0;
        $result = $email->save();

        if ($result == true) {
            if ($email->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }

    public function sendMail(Email $email)  {


            SendMailToUsers::dispatch($email);

            

            return back()->with('swal-success', 'ایمیل شما با موفقیت ارسال شد');

    }

}
