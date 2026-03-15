<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $fullname = 'Người Dùng ' . $i;
            $username = 'user' . $i;
            DB::table('user')->insert([
                'username'    => $username,
                'password'    => Hash::make('password123'), // Mã hóa mật khẩu
                'fullname'    => $fullname,
                'gende'       => $i % 2 == 0 ? 'Nam' : 'Nữ',
                'thumbnail'   => 'user-' . $i . '.jpg',
                'email'       => $username . '@example.com',
                'phone'       => '012345678' . $i,
                'address'     => 'Địa chỉ số ' . $i,
                'roles'       => $i == 1 ? 'admin' : 'customer',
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
