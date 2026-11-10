<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\AdminUserRequest;
use App\Http\Services\Image\ImageService;
use App\Models\User\Permission;
use App\Models\User\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $admins = User::where('user_type','1')->get();
        return view('admin.user.user-admin.index' , compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.user.user-admin.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdminUserRequest $request , ImageService $imageService)
    {
        $inputs = $request->validated();
        if($request->hasFile('profile_photo_path')){
            
            $imageService->setExclusiveDirectory('images' . DIRECTORY_SEPARATOR . 'users');

            $result = $imageService->save($request->file('profile_photo_path'));

            if ($result === false) {
                return redirect()->route('admin.user.user-admin.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
    
            }

            $inputs['profile_photo_path'] = $result;
        }


        $inputs['password'] = Hash::make($request->password);
        $inputs['user_type'] = 1;

        $userAdmin = User::create($inputs);

        if ($userAdmin) {
            return redirect()->route('admin.user.user-admin.index')->with('swal-success', 'کاربر شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.user.user-admin.index')->with('swal-error', 'ثبت کاربر با شکست موجه شد');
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
    public function edit(User $user)
    {
        return view('admin.user.user-admin.edit', compact('user'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AdminUserRequest $request, User $user , ImageService $imageService)
    {
        $inputs = $request->validated();
        if($request->hasFile('profile_photo_path')){
            if(!empty($user->profile_photo_path)){
                $imageService->deleteImage($user->profile_photo_path);
            }
            $imageService->setExclusiveDirectory('images' .DIRECTORY_SEPARATOR . 'users');
            $result = $imageService->save($request->file('profile_photo_path'));

            if ($result === false) {
                return redirect()->route('admin.user.user-admin.index')->with('swal-error', 'اپلود تصویر با خطا مواجه شد');
            }
            $inputs['profile_photo_path'] = $result;
        }
        $user->update($inputs);
        if ($user) {
            return redirect()->route('admin.user.user-admin.index')->with('swal-success', 'کاربر شما با موفقیت ویرایش شد');
        } else {
            return redirect()->route('admin.user.user-admin.index')->with('swal-error', 'ویرایش کاربر با شکست موجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $result = $user->delete();
        if ($result) {
            return redirect()->route('admin.user.user-admin.index')->with('swal-success', 'کاربر شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.user.user-admin.index')->with('swal-error', 'حذف کاربر با شکست مواجه شد');
        }
        }
    public function status(User $user)
    {
        $user->status = $user->status == 0 ? 1 : 0;
        $result = $user->save();

        if ($result == true) {
            if ($user->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
    public function activation(User $user)
    {
        $user->activation = $user->activation == 0 ? 1 : 0;
        $result = $user->save();

        if ($result == true) {
            if ($user->activation == 0) {
                return response()->json(['activation' => true, 'checked' => false]);
            } else {
                return response()->json(['activation' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['activation' => false]);
        }
    }


    public function roles(User $user){


        $roles = Role::all();
        return view('admin.user.user-admin.roles' , compact('user' , 'roles'));   
    }

    public function rolesStore(User $user , Request $request){
        $validate = $request->validate([
            'roles' => 'exists:roles,id|array',
        ]);

        $user->roles()->sync($request->roles);

        return redirect()->route('admin.user.user-admin.index')->with('swal-success', 'نقش های کاربر با موفقیت ویرایش شد');
    }
    public function permissions(User $user){


        $permissions = Permission::all();
        
        return view('admin.user.user-admin.permissions' , compact('user' , 'permissions'));   
    }

    public function permissionsStore(User $user , Request $request){
        $validate = $request->validate([
            'permissions' => 'exists:permissions,id|array',
        ]);

        $user->permissions()->sync($request->permissions);

        return redirect()->route('admin.user.user-admin.index')->with('swal-success', 'سطوح درسترسی کاربر با موفقیت ویرایش شد');
    }

}
