<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $name = 'Sản phẩm ' . $i;
            $price_buy = rand(100, 500);
            $price_sale = $price_buy + rand(50, 200);
            $qty = rand(10, 100);

            DB::table('product')->insert([
                'category_id'  => rand(1, 5),
                'brand_id'     => rand(1, 5),
                'name'         => $name,
                'slug'         => Str::slug($name),
                'content'      => 'Chi tiết sản phẩm ' . $i,
                'description'  => 'Mô tả sản phẩm ' . $i,
                'price_buy'    => $price_buy,
                'price_sale'   => $price_sale,
                'qty'          => $qty,
                'thumbnail'    => 'product-' . $i . '.jpg',
                'created_by'   => 1,
                'updated_by'   => null,
                'deleted_at'   => null,
                'status'       => 1,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ]);
        }
    }
}
