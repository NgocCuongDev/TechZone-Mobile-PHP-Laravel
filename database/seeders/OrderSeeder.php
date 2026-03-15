<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('order')->insert([
                'name'        => 'Khách hàng ' . $i,
                'email'       => 'khach' . $i . '@example.com',
                'phone'       => '09123456' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'address'     => 'Số ' . $i . ' Đường ABC, Quận XYZ, TP.HCM',
                'created_by'  => 1,
                'updated_by'  => null,
                'deleted_at'  => null,
                'status'      => 1,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
        }
    }
}
