<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->truncate();

        $parents = [
            ['name' => 'Nước có ga', 'image' => 'category/ga.png'],
            ['name' => 'Nước trái cây', 'image' => 'category/juice.png'],
            ['name' => 'Unisex', 'image' => 'category/unisex.png'],
        ];

        $subs = [
            'Hương chanh', 'Hương cam chanh', 'Hương lựu', 'Hương nho', 'Hương cam'
        ];

        foreach ($parents as $p) {
            $parentId = DB::table('categories')->insertGetId([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'parent_id' => 0,
                'sort_order' => 1,
                'image' => $p['image'],
                'description' => $p['name'],
                'status' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ]);

            foreach ($subs as $s) {
                $name = $s . ' - ' . $p['name'];
                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'parent_id' => $parentId,
                    'sort_order' => 1,
                    'image' => 'category/sub.png',
                    'description' => $name,
                    'status' => 1,
                    'created_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }
    }
}
