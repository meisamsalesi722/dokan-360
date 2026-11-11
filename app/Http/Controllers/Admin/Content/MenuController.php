<?php

namespace App\Http\Controllers\Admin\Content;

use App\Models\Content\Menu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Content\MenuRequest;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $menus = Menu::orderBy('id')->simplePaginate(15);

        return view('admin.content.menu.index' , compact('menus'));       
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $menus = Menu::where('parent_id' , null)->get();

        return view('admin.content.menu.create' , compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MenuRequest $request)
    {
        $inputs = $request->validated();
        
    
        $menu = Menu::create($inputs);
        if ($menu) {
            return redirect()->route('admin.content.menu.index')->with('swal-success', 'منو شما با موفقیت ثبت شد');
        } else {
            return redirect()->route('admin.content.menu.index')->with('swal-error', 'ثبت منو با شکست موجه شد');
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
    public function edit(Menu $menu)
    {
        $parent_menus = Menu::where('parent_id' , null)->get()->except($menu->id);

        return view('admin.content.menu.edit' , compact('parent_menus' , 'menu'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MenuRequest $request, Menu $menu)
    {
        $inputs = $request->validated();  

        
        $result = $menu->update($inputs);
        if ($result == true) {
            return redirect()->route('admin.content.menu.index')->with('swal-success', 'منو شما با موفقیت آبدیت شد');
        } else {
            return redirect()->route('admin.content.post.index')->with('swal-error', 'ابدیت منو با شکست مواجه شد');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Menu $menu)
    {
        $result = $menu->delete();
        if ($result) {
            return redirect()->route('admin.content.menu.index')->with('swal-success', 'منو شما با موفقیت حذف شد');
        } else {

            return redirect()->route('admin.content.menu.index')->with('swal-error', 'حذف منو با شکست مواجه شد');
        }
    }
    public function status(Menu $menu)
    {
        $menu->status = $menu->status == 0 ? 1 : 0;
        $result = $menu->save();

        if ($result == true) {
            if ($menu->status == 0) {
                return response()->json(['status' => true, 'checked' => false]);
            } else {
                return response()->json(['status' => true, 'checked' => true]);
            }
        } else {
            return response()->json(['status' => false]);
        }
    }
}
