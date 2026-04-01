<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('contact')->insert([
            [
                'name' => 'Sara-san',
                'email' => 'sara@gmail.com',
                'phone' => '0203749382',
                'title' => 'Đề xuất về sane phẩm',
                'content' => 'Bạn có đề nghị nào về sản phảm của chúng tôi',
                'reply_id' => 0,
                'user_id' => 1,
               
              
                'status' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => 1,
                'deleted_at' => null,
            ],
        ]);
    }
}
