<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $name = 'Chủ đề ' . $i;
            DB::table('topic')->insert([
                'name'        => $name,
                'slug'        => Str::slug($name),
                'sort_order'  => $i,
                'description' => 'Mô tả cho chủ đề ' . $i,
                'created_by'  => 1,
                'updated_by'  => null,
                'deleted_at'  => null,
                'status'      => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
