<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Menu';
        $list = Menu::select('type', 'name', 'link', 'position', 'status', 'table_id', 'sort_order', 'parent_id', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.menu.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Menu';
        $list = Menu::select('type', 'name', 'link', 'position', 'status', 'table_id', 'sort_order', 'parent_id', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.menu.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contacts = Menu::select('id', 'name')->get();
        return view('backend.menu.create', compact('contacts'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuRequest $request)
    {
        $menu = new Menu();
        $menu->name       = $request['name'];
        $menu->link       = $request['link'];
        $menu->type       = $request['type'];
        $menu->position   = $request['position'];
        $menu->table_id   = $request['table_id'] ?? null;
        $menu->sort_order = $request['sort_order'] ?? 0;
        $menu->parent_id  = $request['parent_id'] ?? 0;
        $menu->status     = $request['status'];
        $menu->created_by = Auth::id() ?? 1;

        $menu->save();

        return redirect()->route('menu.index')->with('success', 'Thêm menu thành công!');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::find($id);
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.menu.show', compact('menu'));
    }

    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::find($id);
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Menu::select('id', 'name', 'sort_order')->get();
        return view('backend.menu.edit', compact('list', 'menu'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::find($id);
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $menu->name       = $request['name'];
        $menu->link       = $request['link'];
        $menu->type       = $request['type'];
        $menu->position   = $request['position'];
        $menu->table_id   = $request['table_id'] ?? null;
        $menu->sort_order = $request['sort_order'] ?? 0;
        $menu->parent_id  = $request['parent_id'] ?? 0;
        $menu->status     = $request['status'];
        $menu->created_by = Auth::id() ?? 1;

        $menu->save();

        return redirect()->route('menu.index')->with('success', 'Cập nhật danh mục thành công !');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::onlyTrashed()->find($id);
        if ($menu == null) {
            return redirect()->route('menu.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        //xoa anh cu
        $menu->forceDelete();
        return redirect()->route('menu.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $menu = Menu::find($id);
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $menu->created_by = Auth::id() ?? 1;
        $menu->created_at = now();
        $menu->status = ($menu->status == 1) ? 0 : 1;
        $menu->save();

        return redirect()->route('menu.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $menu = Menu::find($id);
        if ($menu == null) {
            return redirect()->route('menu.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $menu = Menu::onlyTrashed()->find($id);
        if ($menu == null) {
            return redirect()->route('menu.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $menu->restore();
        return redirect()->route('menu.trash')->with('success', 'Khôi phục thành công');
    }
}
