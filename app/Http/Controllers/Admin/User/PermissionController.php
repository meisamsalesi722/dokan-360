<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Requests\Admin\User\PermissionRequest;
use Illuminate\Http\Request;
use App\Models\User\Permission;
use App\Http\Controllers\Controller;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $permissions = Permission::all();
        return view('admin.user.permission.index' , compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.user.permission.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PermissionRequest $request)
    {
        $inputs = $request->validated();
        
        $permission = Permission::create($inputs);

        
        return redirect()->route('admin.user.permission.index')->with('swal-success', 'سطح درسترسی شما با موفقیت ثبت شد');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function show(RoleRequest $request)
    // {

    // }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Permission $permission )
    {
        return view('admin.user.permission.edit', compact('permission'));
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PermissionRequest $request, Permission $permission)
    {
        $inputs = $request->validated();
        $result = $permission->update($inputs);
        if ($result) {
            return redirect()->route('admin.user.permission.index')->with('swal-success', 'درسترسی شما با موفقیت ویرایش شد');
        } else {
            return redirect()->route('admin.user.permission.index')->with('swal-error', 'ویرایش درسترسی با شکست موجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permission $permission)
    {
        $result = $permission->delete();
        
           if ($result) {
            return redirect()->route('admin.user.permission.index')->with('swal-success', 'درسترسی شما با موفقیت حذف شد');
        } else {
            return redirect()->route('admin.user.permission.index')->with('swal-error', 'حذف درسترسی با شکست موجه شد');
        }
    }
}
