<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('contact')->insert([
                'name'        => 'Người dùng ' . $i,
                'email'       => 'user' . $i . '@example.com',
                'phone'       => '09876543' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'title'       => 'Tiêu đề liên hệ ' . $i,
                'content'     => 'Nội dung liên hệ mẫu số ' . $i,
                'reply_id'    => 0, // 0 nghĩa là chưa được phản hồi
                'user_id'     => $i, // giả sử liên kết với bảng users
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
