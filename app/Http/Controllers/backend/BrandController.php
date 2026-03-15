<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Brand';
        $list = Brand::select('image', 'slug', 'name', 'description', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.brand.index', compact('title', 'list'));
    }
    //---------------------------------------------------------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Brand';
        $list = Brand::select('image', 'slug', 'name', 'description', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.brand.trash', compact('title', 'list'));
    }
    //---------------------------------------------------------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $list = Brand::select('id', 'name', 'sort_order')->get();
        return view('backend.brand.create', compact('list'));
    }
    //---------------------------------------------------------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandRequest $request)
    {
        // ✅ Bước 1: Tạo slug (nếu không nhập thì dùng name)
        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        // ✅ Bước 2: Xử lý upload hình ảnh
        $imageName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '.' . $extension;
            $file->move(public_path('images/brands'), $imageName);
        }

        // ✅ Bước 3: Lưu brand mới
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = $slug;
        $brand->image = $imageName;
        $brand->description = $request->description;
        $brand->sort_order = $request->sort_order ?? 0;
        $brand->status = $request->status;
        $brand->created_by = Auth::id() ?? 1;
        $brand->created_at = now();
        $brand->save();

        return redirect()->route('brand.index')->with('success', 'Thêm brand thành công!');
    }
    //---------------------------------------------------------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brand = Brand::find($id);
        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Mẫu tin không tồn tại!');
        }

        return view('backend.brand.show', compact('brand'));
    }
    //---------------------------------------------------------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $brand = Brand::find($id);
        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Brand::select('id', 'name', 'sort_order')->get();
        return view('backend.brand.edit', compact('list', 'brand'));
    }
    //---------------------------------------------------------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::find($id);
        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        // ✅ Tạo slug (nếu không nhập thì dùng name)
        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        // ✅ Xử lý upload ảnh mới và xóa ảnh cũ nếu có
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu tồn tại
            if ($brand->image) {
                $oldImagePath = public_path('images/brands/' . $brand->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Upload ảnh mới
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '.' . $extension;
            $file->move(public_path('images/brands'), $imageName);
            $brand->image = $imageName;
        }

        // ✅ Cập nhật thông tin brand
        $brand->name = $request->name;
        $brand->slug = $slug;
        $brand->description = $request->description;
        $brand->sort_order = $request->sort_order ?? 0;
        $brand->status = $request->status;
        $brand->created_by = Auth::id() ?? 1;
        $brand->created_at = now();
        $brand->save();

        return redirect()->route('brand.index')->with('success', 'Cập nhật thương hiệu thành công !');
    }

    //---------------------------------------------------------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::onlyTrashed()->find($id);
        if ($brand == null) {
            return redirect()->route('brand.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/brands/' . $brand->image);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        $brand->forceDelete();
        return redirect()->route('brand.trash')->with('success', 'Xóa vĩnh viễn thành côngg');
    }
    //---------------------------------------------------------------------------------------------------------------

    public function stastus(string $id)
    {
        $brand = brand::find($id);
        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $brand->created_by = Auth::id() ?? 1;
        $brand->created_at = now();
        $brand->status = ($brand->status == 1) ? 0 : 1;
        $brand->save();

        return redirect()->route('brand.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $brand = Brand::find($id);
        if ($brand == null) {
            return redirect()->route('brand.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $brand->delete();
        return redirect()->route('brand.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $brand = Brand::onlyTrashed()->find($id);
        if ($brand == null) {
            return redirect()->route('brand.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $brand->restore();
        return redirect()->route('brand.trash')->with('success', 'Khôi phục thành công');
    }
}
