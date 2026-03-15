<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Topic';
        $list = Topic::select('sort_order', 'slug', 'name', 'description', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.topic.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Topic';
        $list = Topic::select('sort_order', 'slug', 'name', 'description', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.topic.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('id', 'username')->get();
        return view('backend.topic.create', compact('users'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $topic = new Topic();

        $slug = Str::slug($request->slug);

        $topic->name        = $request->name;
        $topic->slug        = $slug;
        $topic->sort_order  = $request->sort_order;
        $topic->description = $request->description;
        $topic->status      = $request->status;
        $topic->created_by  = $request->created_by;
        $topic->updated_by  = Auth::id() ?? 1;
        $topic->created_at  = now();
        $topic->updated_at  = now();

        $topic->save();

        return redirect()->route('topic.index')->with('success', 'Đã thêm topic thành công!');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $topic = Topic::find($id);
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.topic.show', compact('topic'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $topic = Topic::find($id);
        $users = User::select('id', 'username')->get();
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Topic::select('id', 'name', 'sort_order')->get();
        return view('backend.topic.edit', compact('list', 'topic', 'users'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topic = Topic::find($id);
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $slug = Str::slug($request->slug);
        $topic->name        = $request->name;
        $topic->slug        = $slug;
        $topic->sort_order  = $request->sort_order;
        $topic->description = $request->description;
        $topic->status      = $request->status;
        $topic->created_by  = $request->created_by;
        $topic->updated_by  = Auth::id() ?? 1;
        $topic->created_at  = now();
        $topic->updated_at  = now();

        $topic->save();

        return redirect()->route('topic.index')->with('success', 'Cập nhật danh mục thành công !');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $topic = Topic::onlyTrashed()->find($id);
        if ($topic == null) {
            return redirect()->route('topic.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        return redirect()->route('topic.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $topic = Topic::find($id);
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $topic->created_by = Auth::id() ?? 1;
        $topic->created_at = now();
        $topic->status = ($topic->status == 1) ? 0 : 1;
        $topic->save();

        return redirect()->route('topic.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $topic = Topic::find($id);
        if ($topic == null) {
            return redirect()->route('topic.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $topic->delete();
        return redirect()->route('topic.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $topic = Topic::onlyTrashed()->find($id);
        if ($topic == null) {
            return redirect()->route('topic.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $topic->restore();
        return redirect()->route('topic.trash')->with('success', 'Khôi phục thành công');
    }
}
