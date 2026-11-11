<?php

namespace App\Http\Controllers\Admin\User;

use App\Models\User\Role;
use Illuminate\Http\Request;
use App\Models\User\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\RoleRequest;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.user.role.index' , compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.user.role.create', compact('permissions'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoleRequest $request)
    {
        $inputs = $request->validated();
        
        $role = Role::create($inputs);

        $inputs['permissions'] = $inputs['permissions'] ?? [];

        $role->permissions()->sync($inputs['permissions']);
        if ($role) {
            return redirect()->route('admin.user.role.index')->with('swal-success', 'نقش شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.user.role.index')->with('swal-error', 'ثبت نقش با شکست موجه شد');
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
    public function edit(Role $role)
    {
        return view('admin.user.role.edit', compact('role'));
    }
    public function editPermission(Role $role)
    {
        $permissions = Permission::all();
        return view('admin.user.role.edit-permission', compact('role' ,'permissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RoleRequest $request, Role $role)
    {
        $inputs = $request->validated();
        $result = $role->update($inputs);
        if ($result) {
            return redirect()->route('admin.user.role.index')->with('swal-success', 'نقش شما با موفقیت ویرایش شد');
        } else {
            return redirect()->route('admin.user.role.index')->with('swal-error', 'ویرایش نقش با شکست موجه شد');
        }
    }
    public function updatePermission(RoleRequest $request, Role $role)
    {
        $inputs = $request->validated();
        $inputs['permissions'] = $inputs['permissions'] ?? [];
        
        $result = $role->permissions()->sync($inputs['permissions']);
        if ($result) {
            return redirect()->route('admin.user.role.index')->with('swal-success', 'نقش شما با موفقیت ویرایش شد');
        } else {
            return redirect()->route('admin.user.role.index')->with('swal-error', 'ویرایش نقش با شکست موجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        $result = $role->delete();
        if ($result) {
            return redirect()->route('admin.user.role.index')->with('swal-success', 'نقش شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.user.role.index')->with('swal-error', 'حذف نقش با شکست مواجه شد');
        }
    }
}
