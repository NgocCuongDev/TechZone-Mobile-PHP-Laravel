<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Category';
        $list = Category::select('image', 'slug', 'parent_id', 'name', 'description', 'sort_order', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.category.index', compact('title', 'list'));
    }
    //---------------------------------------------------------------------------------------------------------------
    public function trash()
    {
        $title = 'Quản lý xóa Category';
        $list = Category::select('image', 'slug', 'parent_id', 'name', 'description', 'sort_order', 'status', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.category.trash', compact('title', 'list'));
    }
    //---------------------------------------------------------------------------------------------------------------
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $list = Category::select('id', 'name', 'sort_order')->get();
        return view('backend.category.create', compact('list'));
    }
    //---------------------------------------------------------------------------------------------------------------
    public function store(StoreCategoryRequest $request)
    {
        $category = new Category();

        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        $category->name = $request->name;
        $category->slug = $slug;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '.' . $extension;
            $file->move(public_path('images/category'), $imageName);
            $category->image = $imageName;
        }

        $category->parent_id = $request->parent_id;
        $category->sort_order = $request->sort_order;
        $category->description = $request->description;
        $category->created_by = Auth::id() ?? 1;
        $category->created_at = now();
        $category->status = $request->status;
        $category->save();

        return redirect()->route('category.index')->with('success', 'Thêm danh mục thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.category.show', compact('category'));
    }
    //---------------------------------------------------------------------------------------------------------------
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::find($id);
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Category::select('id', 'name', 'sort_order')->get();
        return view('backend.category.edit', compact('list', 'category'));
    }
    //---------------------------------------------------------------------------------------------------------------
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        $category->name = $request->name;
        $category->slug = $slug;

        if ($request->hasFile('image')) {
            // XÓA ẢNH CŨ nếu tồn tại
            if ($category->image) {
                $oldImagePath = public_path('images/category/' . $category->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // UPLOAD ẢNH MỚI
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '.' . $extension;
            $file->move(public_path('images/category'), $imageName);
            $category->image = $imageName;
        }

        $category->parent_id = $request->parent_id;
        $category->sort_order = $request->sort_order;
        $category->description = $request->description;
        $category->created_by = Auth::id() ?? 1;
        $category->created_at = now();
        $category->status = $request->status;
        $category->save();

        return redirect()->route('category.index')->with('success', 'Cập nhật danh mục thành công !');
    }
    //---------------------------------------------------------------------------------------------------------------
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::onlyTrashed()->find($id);
        if ($category == null) {
            return redirect()->route('category.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/category/' . $category->image);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        $category->forceDelete();
        return redirect()->route('category.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $category = Category::find($id);
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $category->created_by = Auth::id() ?? 1;
        $category->created_at = now();
        $category->status = ($category->status == 1) ? 0 : 1;
        $category->save();

        return redirect()->route('category.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $category = Category::find($id);
        if ($category == null) {
            return redirect()->route('category.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $category = Category::onlyTrashed()->find($id);
        if ($category == null) {
            return redirect()->route('category.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $category->restore();
        return redirect()->route('category.trash')->with('success', 'Khôi phục thành công');
    }
}
