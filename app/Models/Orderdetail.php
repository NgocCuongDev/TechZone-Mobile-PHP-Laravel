<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Orderdetail extends Model
{
    
    protected $table = 'orderdetail';
    protected $fillable = ['order_id', 'product_id', 'price', 'qty', 'discount', 'amount'];
    public $timestamps = false; // 👈 Thêm dòng này

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
