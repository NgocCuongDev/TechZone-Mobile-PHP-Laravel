<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Banner';
        $list = Banner::select('image', 'name', 'link', 'position', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.banner.index', compact('title', 'list'));
    }
    public function trash()
    {
        $title = 'Quản lý xóa Banner';
        $list = Banner::select('image', 'name', 'link', 'position', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.banner.trash', compact('title', 'list'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $list = Banner::select('id', 'name', 'sort_order')->get();
        return view('backend.banner.create', compact('list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBannerRequest $request)
    {
        $banner = new Banner();
        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            // Tạo tên ảnh từ name (slug)
            $slugName = Str::slug($request->name); // dùng Str::slug để tạo tên file an toàn
            $imageName = $slugName . '-' . time() . '.' . $extension;

            $file->move(public_path('images/banners'), $imageName);
            $banner->image = $imageName;
        }

        // Tạo banner mới

        $banner->name = $request->name;
        $banner->link = $request->link;
        $banner->position = $request->position;
        $banner->description = $request->description;
        $banner->sort_order = $request->sort_order ?? 0;
        $banner->status = $request->status;
        $banner->created_by = Auth::id() ?? 1; // hoặc 1 nếu chưa có auth
        $banner->created_at = now();

        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Thêm banner thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $banner = Banner::findOrFail($id);
        return view('backend.banner.show', compact('banner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $banner = Banner::find($id);
        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Banner::select('id', 'name', 'sort_order')->get();
        return view('backend.banner.edit', compact('list', 'banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $banner = Banner::find($id);
        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Mẫu tin không tồn tại!');
        }

        // Xử lý upload ảnh mới và xóa ảnh cũ
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            $oldImagePath = public_path('images/banners/' . $banner->image);
            if ($banner->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Lưu ảnh mới
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = time() . '.' . $extension;
            $file->move(public_path('images/banners'), $imageName);

            // Cập nhật tên ảnh mới
            $banner->image = $imageName;
        }

        // Cập nhật thông tin banner
        $banner->name = $request->name;
        $banner->link = $request->link;
        $banner->position = $request->position;
        $banner->description = $request->description;
        $banner->sort_order = $request->sort_order ?? 0;
        $banner->status = $request->status;
        $banner->updated_by = Auth::id() ?? 1;
        $banner->updated_at = now();

        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Cập nhật banner thành công!');
    }

    //----------------------------------------------------------------
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = Banner::onlyTrashed()->find($id);
        if ($banner == null) {
            return redirect()->route('banner.trash')->with('error', 'Mẫu tin không tồn tại !');
        }

        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/banners/' . $banner->image);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        // Xóa vĩnh viễn banner
        $banner->forceDelete();

        return redirect()->route('banner.trash')->with('success', 'Xóa vĩnh viễn thành công!');
    }
    //---------------------------------------------------------------
    public function status(string $id)
    {
        $banner = Banner::find($id);
        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $banner->created_by = Auth::id() ?? 1;
        $banner->created_at = now();
        $banner->status = ($banner->status == 1) ? 0 : 1;
        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------

    public function delete(string $id)
    {
        $banner = Banner::find($id);
        if ($banner == null) {
            return redirect()->route('banner.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $banner->delete();
        return redirect()->route('banner.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $banner = Banner::onlyTrashed()->find($id);
        if ($banner == null) {
            return redirect()->route('banner.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $banner->restore();
        return redirect()->route('banner.trash')->with('success', 'Khôi phục thành công');
    }
}
