<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderDetailSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $qty = rand(1, 5);
            $price = rand(100, 1000);
            $discount = rand(0, 20); // %
            $amount = $qty * $price * (1 - $discount / 100);

            DB::table('orderdetail')->insert([
                'order_id'  => rand(1, 10),
                'product_id'=> rand(1, 10),
                'qty'       => $qty,
                'price'     => $price,
                'discount'  => $discount,
                'amount'    => $amount,
            ]);
        }
    }
}
