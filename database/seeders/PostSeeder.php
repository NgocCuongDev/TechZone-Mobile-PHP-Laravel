<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['post', 'page'];

        for ($i = 1; $i <= 10; $i++) {
            $title = 'Bài viết mẫu số ' . $i;

            DB::table('post')->insert([
                'topic_id'    => rand(1, 5),
                'title'       => $title,
                'slug'        => Str::slug($title),
                'content'     => 'Nội dung chi tiết của ' . $title,
                'description' => 'Mô tả ngắn cho ' . $title,
                'thumbnail'   => 'post-thumbnail-' . $i . '.jpg',
                'type'        => $types[array_rand($types)],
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
