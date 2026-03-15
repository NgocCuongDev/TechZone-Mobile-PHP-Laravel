<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('category')->insert([
                'name'        => 'Danh mục ' . $i,
                'slug'        => Str::slug('Danh mục ' . $i),
                'parent_id'   => 0, // hoặc bạn có thể random hoặc set theo logic
                'sort_order'  => $i,
                'description' => 'Mô tả danh mục ' . $i,
                'image'       => 'category-' . $i . '.png',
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
