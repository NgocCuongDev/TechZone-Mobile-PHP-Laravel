<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Product';
        $list = Product::select('category_id', 'brand_id', 'name', 'slug', 'status', 'content', 'description', 'price_buy', 'price_sale', 'qty', 'thumbnail', 'id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.product.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Product';
        $list = Product::select('category_id', 'brand_id', 'name', 'slug', 'status', 'content', 'description', 'price_buy', 'price_sale', 'qty', 'thumbnail', 'id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.product.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('backend.product.create', compact('categories', 'brands'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $product = new Product();

        $slug = Str::slug($request->slug);

        $product->category_id = $request->category_id;
        $product->brand_id    = $request->brand_id;
        $product->name        = $request->name;
        $product->slug        = $slug;
        $product->description = $request->description;
        $product->content     = $request->content;
        $product->price_buy   = $request->price_buy;
        $product->price_sale  = $request->price_sale;
        $product->qty         = $request->qty;
        $product->status      = $request->status;
        $product->created_by  = Auth::id() ?? 1;
        $product->created_at  = now();
        $product->updated_at  = now();

        // Xử lý ảnh thumbnail nếu có
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '_' . time() . '.' . $extension;
            $file->move(public_path('images/products'), $imageName);
            $product->thumbnail = $imageName;
        }

        $product->save();

        return redirect()->route('product.index')->with('success', 'Thêm sản phẩm thành công');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.product.show', compact('product'));
    }

    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $product = product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = product::select('id', 'name')->get();
        return view('backend.product.edit', compact('list', 'product', 'categories', 'brands'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $slug = Str::slug($request->slug);

        $product->category_id = $request->category_id;
        $product->brand_id    = $request->brand_id;
        $product->name        = $request->name;
        $product->slug        = $slug;
        $product->description = $request->description;
        $product->content     = $request->content;
        $product->price_buy   = $request->price_buy;
        $product->price_sale  = $request->price_sale;
        $product->qty         = $request->qty;
        $product->status      = $request->status;
        $product->created_by  = Auth::id() ?? 1;
        $product->created_at  = now();
        $product->updated_at  = now();

        // Xử lý ảnh thumbnail nếu có
        if ($request->hasFile('thumbnail')) {
            // XÓA ẢNH CŨ nếu tồn tại
            if ($product->image) {
                $oldImagePath = public_path('images/products/' . $product->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $imageName = $slug . '_' . time() . '.' . $extension;
            $file->move(public_path('images/products'), $imageName);
            $product->thumbnail = $imageName;
        }

        $product->save();

        return redirect()->route('product.index')->with('success', 'Cập nhật danh mục thành công !');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = product::onlyTrashed()->find($id);
        if ($product == null) {
            return redirect()->route('product.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        // Xóa ảnh nếu tồn tại
        $imagePath = public_path('images/products/' . $product->image);
        if (file_exists($imagePath)) {
            unlink($imagePath); // Xóa ảnh vật lý trên ổ đĩa
        }

        $product->forceDelete();
        return redirect()->route('product.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $product = product::find($id);    //----------------------------------------------------------------

        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $product->created_by = Auth::id() ?? 1;
        $product->created_at = now();
        $product->status = ($product->status == 1) ? 0 : 1;
        $product->save();

        return redirect()->route('product.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $product = product::find($id);
        if ($product == null) {
            return redirect()->route('product.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $product = product::onlyTrashed()->find($id);
        if ($product == null) {
            return redirect()->route('product.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $product->restore();
        return redirect()->route('product.trash')->with('success', 'Khôi phục thành công');
    }
}
