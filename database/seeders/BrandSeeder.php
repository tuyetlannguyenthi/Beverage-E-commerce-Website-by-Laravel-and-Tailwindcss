<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('brands')->truncate();

        $brands = [
            ['name' => 'Coca-cola', 'image' => 'brand/coca-cola.png'],
            ['name' => 'Red Bull', 'image' => 'brand/redbull.png'],
            ['name' => 'Vfresh', 'image' => 'brand/vfresh.png'],
            ['name' => 'Vĩnh Hảo', 'image' => 'brand/vinh-hao.png'],
            
        ];

        foreach ($brands as $b) {
            DB::table('brands')->insert([
                'name' => $b['name'],
                'slug' => Str::slug($b['name']),
                'image' => $b['image'],
                'description' => $b['name'].' chính hãng',
                'sort_order' => 1,
                'status' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ]);
        }
    }
}

