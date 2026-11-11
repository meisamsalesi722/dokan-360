<?php

namespace App\Http\Controllers\Admin\Notify;

use App\Http\Controllers\Controller;
use App\Http\Services\File\FileService;
use Illuminate\Http\Request;
use App\Models\Notify\Email;
use App\Models\Notify\EmailFile;
use App\Http\Requests\Admin\Notify\EmailFileRequest;

class EmailFileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Email $email)
    {
        return view('admin.notify.email-file.index', compact('email'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Email $email)
    {
        return view('admin.notify.email-file.create', compact('email'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmailFileRequest $request, Email $email, FileService $fileService)
    {

        $inputs = $request->validated();
        if ($request->hasFile('file')) {
            $fileService->setexclusiveDirectory('files' . DIRECTORY_SEPARATOR . 'email-files');
            $fileService->setFileSize($request->file('file'));
            $fileSize = $fileService->getFileSize();
            $fileName = pathinfo($request->file->getClientOriginalName(), PATHINFO_FILENAME);
            if ($request->importance == 1) {
                $result = $fileService->moveToStorage($request->file('file'));
            } elseif ($request->importance == 0) {
                $result = $fileService->moveToPublic($request->file('file'));
            }
            $fileFormat = $fileService->getFileFormat();
        }
        ;
        if ($result === false) {
            return redirect()->route('admin.notify.email-file.index', $email->id)->with('swal-success', 'ثبت فایل با شکست مواجه شد');
        }
        $inputs['public_mail_id'] = $email->id;
        $inputs['file_path'] = $result;
        $inputs['file_size'] = $fileSize;
        $inputs['file_type'] = $fileFormat;
        $inputs['file_name'] = $fileName;

        // dd($inputs);

        $file = EmailFile::create($inputs);
        if ($file) {
            return redirect()->route('admin.notify.email-file.index', $email->id)->with('swal-success', 'فایل شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.notify.email-file.index', $email->id)->with('swal-error', 'ثبت فایل با شکست موجه شد');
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
    public function edit(EmailFile $file)
    {
        return view('admin.notify.email-file.edit', compact('file'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EmailFileRequest $request, EmailFile $file, FileService $fileService)
    {
        $inputs = $request->validated();
        if ($request->hasFile('file')) {
            if (!empty($file->file_path)) {
                $fileService->deleteFile($file->file_path, $file->importance);
            }
            $fileService->setexclusiveDirectory('files' . DIRECTORY_SEPARATOR . 'email-files');
            $fileService->setFileSize($request->file('file'));
            $fileSize = $fileService->getFileSize();

            if ($request->importance == 1) {
                $result = $fileService->moveToStorage($request->file('file'));
            } elseif ($request->importance == 0) {
                $result = $fileService->moveToPublic($request->file('file'));
            }

            $fileFormat = $fileService->getFileFormat();

            $inputs['file_path'] = $result;
            $inputs['file_size'] = $fileSize;
            $inputs['file_type'] = $fileFormat;
            
            if ($result === false) {
                return redirect()->route('admin.notify.email-file.index', $file->email->id)->with('swal-success', 'ویرایش فایل با شکست مواجه شد');
            }
        }




        $file->update($inputs);
        if ($file) {
            return redirect()->route('admin.notify.email-file.index', $file->email->id)->with('swal-success', 'ویاریش فایل شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.notify.email-file.index', $file->email->id)->with('swal-error', ',ویرایش فایل با شکست موجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmailFile $file, FileService $fileService)
    {
        $result = $file->delete();

        if ($result) {
            return redirect()->route('admin.notify.email-file.index', $file->email->id)->with('swal-success', 'فایل ایمیل شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.notify.email-file.index', $file->email->id)->with('swal-error', 'حذف فایل ایمیل با شکست مواجه شد');
        }
    }

    public function status(EmailFile $file)
    {
        $file->status = $file->status == 0 ? 1 : 0;
        $result = $file->save();

        if ($result == true) {
            if ($file->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }

}
