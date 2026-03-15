<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('frontend.cart.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'required|email|max:255', // Thêm dòng này
            'address' => 'required|string',
            'created_by' => 'nullable|integer|exists:users,id',
        ]);

        $cart = session('cart', []);
        if (count($cart) === 0) {
            return redirect()->route('frontend.cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $total = collect($cart)->reduce(fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);

        // ✅ Lưu đơn hàng
        $order = Order::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email ?? null,
            'created_by' => Auth::id() ?: 1, // 👈 luôn có giá trị
            'status' => '1', // Trạng thái đơn hàng, có thể là 'pending', 'completed', 'cancelled', v.v.
            'total' => $total,
        ]);


        // ✅ Lưu chi tiết đơn hàng
        foreach ($cart as $item) {
            if (empty($item['product_id'])) {
                continue; // Bỏ qua nếu thiếu product_id
            }

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'qty' => $item['quantity'],
                'discount' => $item['discount'] ?? 0, // Giả sử không có giảm giá, nếu có thì cần thêm logic
                'amount' => $item['quantity'] * $item['price'], // Tính tổng tiền cho sản phẩm
                'price' => $item['price'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('frontend.cart.index')->with('success', 'Đặt hàng thành công!');
    }
}
