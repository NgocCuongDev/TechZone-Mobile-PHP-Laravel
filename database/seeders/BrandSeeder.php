<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('brand')->insert([
                'name'        => 'Thương hiệu ' . $i,
                'slug'        => Str::slug('Thương hiệu ' . $i),
                'image'       => 'brand-' . $i . '.png',
                'description' => 'Mô tả thương hiệu ' . $i,
                'sort_order'  => $i,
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
