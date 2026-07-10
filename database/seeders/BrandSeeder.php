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
            [
                'name' => 'Coca-Cola Official',
                'slug' => 'coca-cola-official',
                'image' => 'coca-cola.png',
                'banner' => 'coca-cola-banner.png',
                'description' => 'Cửa hàng chính thức của Coca-Cola - Thương hiệu nước uống hàng đầu thế giới',
                'rating' => 4.8,
                'response_rate' => 98,
                'total_products' => 15,
                'total_followers' => 5250,
                'is_verified' => true,
                'joined_date' => now()->subYears(2),
            ],
            [
                'name' => 'Red Bull Vietnam',
                'slug' => 'red-bull-vietnam',
                'image' => 'redbull.png',
                'banner' => 'redbull-banner.png',
                'description' => 'Red Bull Việt Nam - Năng lượng cho bạn',
                'rating' => 4.7,
                'response_rate' => 96,
                'total_products' => 12,
                'total_followers' => 3820,
                'is_verified' => true,
                'joined_date' => now()->subYears(1)->subMonths(6),
            ],
            [
                'name' => 'Vfresh Store',
                'slug' => 'vfresh-store',
                'image' => 'vfresh.png',
                'banner' => 'vfresh-banner.png',
                'description' => 'Vfresh - Nước trái cây tươi mát và dinh dưỡng',
                'rating' => 4.6,
                'response_rate' => 95,
                'total_products' => 18,
                'total_followers' => 2150,
                'is_verified' => true,
                'joined_date' => now()->subMonths(9),
            ],
        ];

        foreach ($brands as $b) {
            DB::table('brands')->insert([
                'name' => $b['name'],
                'slug' => $b['slug'],
                'image' => $b['image'],
                'banner' => $b['banner'],
                'description' => $b['description'],
                'rating' => $b['rating'],
                'response_rate' => $b['response_rate'],
                'total_products' => $b['total_products'],
                'total_followers' => $b['total_followers'],
                'is_verified' => $b['is_verified'],
                'joined_date' => $b['joined_date'],
                'sort_order' => 1,
                'status' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ]);
        }
    }
}


