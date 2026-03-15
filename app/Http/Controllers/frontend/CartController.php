<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = (int) $request->input('quantity', 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "product_id" => $product->id,
                "name" => $product->name,
                "thumbnail" => $product->thumbnail,
                "price" => $product->price_sale ?? $product->price_buy,
                "discount" => $product->price_sale ?? 0,
                "quantity" => $quantity,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('frontend.cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ!');
    }


    public function index()
    {
        $cart = session('cart', []);
        return view('frontend.cart.index', compact('cart'));
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->route('frontend.cart.index')->with('success', 'Đã xoá sản phẩm khỏi giỏ!');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->route('frontend.cart.index')->with('error', 'Sản phẩm không tồn tại trong giỏ.');
        }

        if ($request->action === 'increase') {
            $cart[$id]['quantity'] += 1;
        } elseif ($request->action === 'decrease') {
            $cart[$id]['quantity'] -= 1;
            if ($cart[$id]['quantity'] < 1) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);
        return redirect()->route('frontend.cart.index')->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);

        $cart = [
            $id => [
                "product_id" => $product->id,
                "name" => $product->name,
                "thumbnail" => $product->thumbnail,
                "price" => $product->price_sale ?? $product->price_buy,
                "discount" => $product->price_sale ?? 0,
                "quantity" => $quantity,
            ]
        ];

        session()->put('cart', $cart);
        return redirect()->route('frontend.cart.checkout');
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'like', "%{$query}%")->paginate(12);

        return view('frontend.products.search-results', compact('products', 'query'));
    }
}
