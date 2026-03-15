<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // public $products;
    // public function __construct()
    // {
    //     $this->products = config('products');  // Lấy từ file config/products.php
    // }

    public function index(Request $request)
    {
        $query = Product::where('status', 1);

        // Lọc theo danh mục nếu có
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Lọc theo thương hiệu nếu có
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand_id', $request->brand);
        }

        // Phân trang sản phẩm mới nhất
        $product_list = $query->orderBy('created_at', 'desc')->paginate(10);

        // Trả về view với sản phẩm và giữ lại category, brand đang chọn
        return view('frontend.product', compact('product_list'))
            ->with('selectedCategory', $request->category)
            ->with('selectedBrand', $request->brand);
    }


    public function detail($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        // Lấy sản phẩm liên quan cùng danh mục, loại trừ sản phẩm hiện tại
        $related_products = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->whereNotNull('slug') // Đảm bảo có slug để route không lỗi
            ->where('status', 1)
            ->limit(4)
            ->get();

        return view('frontend.product-detail', compact('product', 'related_products'));
    }



    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = [];

        // Thêm sản phẩm vào giỏ hàng mới (chỉ 1 sp)
        $cart[$id] = [
            "name" => $product->name,
            "thumbnail" => $product->thumbnail,
            "price" => $product->price_sale ?? $product->price_buy,
            "quantity" => 1,
        ];

        // Ghi đè giỏ hàng
        session()->put('cart', $cart);

        return redirect()->route('frontend.checkout')->with('success', 'Mua ngay thành công!');
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.category', compact('products', 'category'));
    }

    public function ajaxproduct()
    {
        $strlistcat = $_GET['strlistcat'];
        $strlistbrand = $_GET['strlistbrand'];
        $array_cat = json_decode($strlistcat, true);
        $array_brand = json_decode($strlistbrand, true);
        $product_list = Product::where('status', '=', 1)

            ->orderBy('created_at', 'desc');
        if (count($array_cat) > 0) {
            $product_list = $product_list->whereIn('category_id', $array_cat);
        }
        if (count($array_brand) > 0) {
            $product_list = $product_list->whereIn('brand_id', $array_brand);
        }
        $product_list = $product_list->paginate(6);
        $html = view('frontend.product_list', ['product_list' => $product_list]);
        echo $html;
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'like', "%{$query}%")->paginate(12);

        return view('frontend.products.search-results', compact('products', 'query'));
    }
}
