<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'order';

    protected $fillable = ['name', 'phone', 'email', 'address', 'created_by', 'status'];

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
