<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // ============================================================
        // Tài khoản Admin chính (không được phép mua hàng trực tiếp)
        // username: admin | password: Admin@123456
        // ============================================================
        DB::table('users')->insert([
            'username'   => 'admin',
            'password'   => bcrypt('Admin@123456'),
            'fullname'   => 'Quản trị viên',
            'gender'     => 'Other',
            'thumbnail'  => 'admin-avatar.jpg',
            'email'      => 'admin@lanshop.vn',
            'phone'      => '0901234567',
            'address'    => '123 Nguyễn Trãi, Quận 1, TP. Hồ Chí Minh',
            'roles'      => 'admin',
            'status'     => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 1,
            'deleted_at' => null,
        ]);

        // ============================================================
        // Tài khoản khách hàng mẫu
        // ============================================================
        $customers = [
            ['fullname' => 'Nguyễn Thị Tuyết Lan', 'email' => 'lan@example.com', 'phone' => '0901111111'],
            ['fullname' => 'Trần Minh Tuấn',         'email' => 'tuan@example.com', 'phone' => '0902222222'],
            ['fullname' => 'Lê Thị Hoa',              'email' => 'hoa@example.com',  'phone' => '0903333333'],
            ['fullname' => 'Phạm Văn Đức',            'email' => 'duc@example.com',  'phone' => '0904444444'],
            ['fullname' => 'Đỗ Thị Mai',              'email' => 'mai@example.com',  'phone' => '0905555555'],
            ['fullname' => 'Hoàng Quốc Bảo',          'email' => 'bao@example.com',  'phone' => '0906666666'],
            ['fullname' => 'Vũ Thị Ngọc',             'email' => 'ngoc@example.com', 'phone' => '0907777777'],
            ['fullname' => 'Bùi Minh Khoa',           'email' => 'khoa@example.com', 'phone' => '0908888888'],
            ['fullname' => 'Trịnh Thị Thu',           'email' => 'thu@example.com',  'phone' => '0909999999'],
            ['fullname' => 'Nguyễn Văn Nam',          'email' => 'nam@example.com',  'phone' => '0900000000'],
        ];

        foreach ($customers as $i => $customer) {
            DB::table('users')->insert([
                'username'   => 'user' . ($i + 1),
                'password'   => bcrypt('password' . ($i + 1)),
                'fullname'   => $customer['fullname'],
                'gender'     => ($i % 2 === 0) ? 'Female' : 'Male',
                'thumbnail'  => 'user-' . ($i + 1) . '.jpg',
                'email'      => $customer['email'],
                'phone'      => $customer['phone'],
                'address'    => 'Địa chỉ ' . ($i + 1) . ', Quận ' . (($i % 3) + 1) . ', TP. Hồ Chí Minh',
                'roles'      => 'customer',
                'status'     => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => 1,
                'deleted_at' => null,
            ]);
        }
    }
}
