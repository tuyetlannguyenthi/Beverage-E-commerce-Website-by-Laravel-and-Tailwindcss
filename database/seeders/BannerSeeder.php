<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('banner')->insert([
                'name' => 'Slider show ' . $i,
                'link' => 'slider-show-' . $i,
                'image' => "slider-" . $i . ".png",
                'position' => 'slideshow',
                'description' => 'Mô tả banner ' . $i,
                'sort_order' => $i,
                'created_by' => 1,
                'updated_by' => null,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
