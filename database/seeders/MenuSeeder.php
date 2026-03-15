<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['custom', 'category', 'brand', 'topic', 'page'];
        $positions = ['mainmenu', 'footermenu'];

        for ($i = 1; $i <= 10; $i++) {
            DB::table('menu')->insert([
                'name'        => 'Menu ' . $i,
                'link'        => '/link-menu-' . $i,
                'type'        => $types[array_rand($types)],
                'position'    => $positions[array_rand($positions)],
                'table_id'    => null,
                'sort_order'  => $i,
                'parent_id'   => 0,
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
