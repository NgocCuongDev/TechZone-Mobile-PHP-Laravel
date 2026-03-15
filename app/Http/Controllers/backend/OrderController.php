<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Order';
        $list = Order::select('name', 'email', 'phone', 'address', 'id', 'status')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.order.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Order';
        $list = Order::select('name', 'email', 'phone', 'address', 'id', 'status')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.order.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $orders = Order::select('id', 'name')->get();
        return view('backend.order.create', compact('orders'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $order = new Order();

        $order->name = $request->name;
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->status = $request->status;
        $order->created_by = Auth::id() ?? 1;
        $order->created_at = now();
        $order->updated_at = now();

        $order->save();

        return redirect()->route('order.index')->with('success', 'Đơn hàng đã được tạo thành công.');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::find($id);
        if (!$order) {
            return redirect()->route('order.index')->with('error', 'Mẫu tin không tồn tại!');
        }
        return view('backend.order.show', compact('order'));
    }

    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::find($id);
        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $list = Order::select('id', 'name')->get();
        return view('backend.order.edit', compact('list', 'order'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($id);
        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $order->name = $request->name;
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->status = $request->status;
        $order->created_by = Auth::id() ?? 1;
        $order->created_at = now();
        $order->updated_at = now();

        $order->save();

        return redirect()->route('order.index')->with('success', 'Đơn hàng đã được tạo thành công.');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::onlyTrashed()->find($id);
        if ($order == null) {
            return redirect()->route('order.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $order->forceDelete();
        return redirect()->route('order.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $order = Order::find($id);
        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $order->created_by = Auth::id() ?? 1;
        $order->created_at = now();
        $order->status = ((int)$order->status + 1) % 3;
        $order->save();

        return redirect()->route('order.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $order = Order::find($id);
        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $order->delete();
        return redirect()->route('order.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $order = Order::onlyTrashed()->find($id);
        if ($order == null) {
            return redirect()->route('order.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $order->restore();
        return redirect()->route('order.trash')->with('success', 'Khôi phục thành công');
    }
}
