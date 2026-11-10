<?php

namespace App\Http\Controllers\Admin\Notify;

use App\Jobs\SendSMSToUsers;
use App\Models\Notify\SMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Notify\SMSRequest;

class SMSController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $sms = SMS::orderBy('published_at')->simplePaginate(15);
        return view('admin.notify.sms.index' , compact('sms'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.notify.sms.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SMSRequest $request)
    {
        $inputs = $request->validated();
        //fixed time

        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);
        

    
        $sms = SMS::create($inputs);
        if ($sms) {
            return redirect()->route('admin.notify.sms.index')->with('swal-success', 'پیامک شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.notify.sms.index')->with('swal-error', 'ثبت پیامک با شکست موجه شد');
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
    public function edit(SMS $sms)
    {
        
         return view('admin.notify.sms.edit' , compact('sms'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SMSRequest $request,SMS $sms)
    {
        $inputs = $request->validated();
        $lenth = strlen($request->published_at) - 3;
        $realTimestampStart = substr($request->published_at,0,$lenth);
        $inputs['published_at'] = date("Y-m-d H:i:s" , (int)$realTimestampStart);

        
        $result = $sms->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.notify.sms.index')->with('swal-success', 'پیامک شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.notify.sms.index')->with('swal-error', 'آبدیت پیامک با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SMS $sms)
    {
        $result = $sms->delete();
        if ($result) {
            return redirect()->route('admin.notify.sms.index')->with('swal-success', 'پیامک شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.notify.sms.index')->with('swal-error', 'حذف پیامک با شکست مواجه شد');
        }    
    }

    public function status(SMS $sms)
    {
        $sms->status = $sms->status == 0 ? 1 : 0;
        $result = $sms->save();

        if ($result == true) {
            if ($sms->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }

        public function sendSMS(SMS $sms)  {


            SendSMSToUsers::dispatch($sms);

            

            return back()->with('swal-success', 'پیامک شما با موفقیت ارسال شد');

    }
}
