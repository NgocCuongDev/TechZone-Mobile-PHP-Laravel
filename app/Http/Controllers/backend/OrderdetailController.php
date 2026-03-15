<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Orderdetail;

class OrderdetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý Orderdetail';
        $list = Orderdetail::select('order_id', 'product_id', 'qty', 'price', 'discount', 'amount', 'id')
            ->get();
        return view('backend.orderdetail.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        echo "FROM Thêm";
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo "Trang Show";
    }
    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        echo "Trang Edit";
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
