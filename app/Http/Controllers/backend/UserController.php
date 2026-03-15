<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý User';
        $list = User::select('username', 'password', 'fullname', 'gende', 'thumbnail', 'email', 'phone', 'address', 'roles', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.user.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý User';
        $list = User::select('username', 'password', 'fullname', 'gende', 'thumbnail', 'email', 'phone', 'address', 'roles', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.user.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.user.create');
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = new User();

        $user->username   = $request->username;
        $user->password   = bcrypt($request->password);
        $user->fullname   = $request->fullname;
        $user->gende      = $request->gende;
        $user->email      = $request->email;
        $user->phone      = $request->phone;
        $user->address    = $request->address;
        $user->roles      = $request->roles;
        $user->status     = $request->status;
        $user->created_by = Auth::id() ?? 1;
        $user->created_at = now();
        $user->updated_at = now();

        // Xử lý ảnh đại diện nếu có
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $user->username . '.' . time() . '.' . $extension;
            $file->move(public_path('images/users'), $imageName);
            $user->thumbnail = $imageName;
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Người dùng đã được tạo thành công.');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('user.index')->with('error', 'Mẫu tin không tồn tại!');
        }
        return view('backend.user.show', compact('user'));
    }

    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = user::find($id);
        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = user::select('id', 'username')->get();
        return view('backend.user.edit', compact('list', 'user'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = user::find($id);
        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $user->username   = $request->username;
        $user->password   = bcrypt($request->password);
        $user->fullname   = $request->fullname;
        $user->gende      = $request->gende;
        $user->email      = $request->email;
        $user->phone      = $request->phone;
        $user->address    = $request->address;
        $user->roles      = $request->roles;
        $user->status     = $request->status;
        $user->created_by = Auth::id() ?? 1;
        $user->created_at = now();
        $user->updated_at = now();

        // Xử lý ảnh đại diện nếu có
        if ($request->hasFile('thumbnail')) {
            // XÓA ẢNH CŨ nếu tồn tại
            if ($user->thumbnail) {
                $oldImagePath = public_path('images/user/' . $user->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $user->username . '.' . time() . '.' . $extension;
            $file->move(public_path('images/users'), $imageName);
            $user->thumbnail = $imageName;
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Người dùng đã được cập nhật thành công.');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = user::onlyTrashed()->find($id);
        if ($user == null) {
            return redirect()->route('user.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/user/' . $user->thumbnail);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        $user->forceDelete();
        return redirect()->route('user.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $user = user::find($id);
        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $user->created_by = Auth::id() ?? 1;
        $user->created_at = now();
        $user->status = ($user->status == 1) ? 0 : 1;
        $user->save();

        return redirect()->route('user.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $user = user::find($id);
        if ($user == null) {
            return redirect()->route('user.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $user->delete();
        return redirect()->route('user.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $user = user::onlyTrashed()->find($id);
        if ($user == null) {
            return redirect()->route('user.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $user->restore();
        return redirect()->route('user.trash')->with('success', 'Khôi phục thành công');
    }
}
