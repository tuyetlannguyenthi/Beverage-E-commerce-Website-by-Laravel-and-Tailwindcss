<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Distribution: 
        // Coca-Cola Official (brand_id=1): products 1-5
        // Red Bull Vietnam (brand_id=2): products 6-10
        // Vfresh Store (brand_id=3): products 11-15
        
        $productNames = [
            // Coca-Cola products (1-5)
            'Coca-Cola Classic',
            'Coca-Cola Diet',
            'Coca-Cola Zero Sugar',
            'Sprite Lemonade',
            'Fanta Orange',
            
            // Red Bull products (6-10)
            'Red Bull Energy',
            'Red Bull Tropical Edition',
            'Red Bull Sugar Free',
            'Red Bull Pear Edition',
            'Red Bull Blueberry Edition',
            
            // Vfresh products (11-15)
            'Vfresh Orange Juice',
            'Vfresh Apple Juice',
            'Vfresh Mango Juice',
            'Vfresh Mixed Fruit',
            'Vfresh Lemon Mint',
        ];
        
        for ($i = 1; $i <= 15; $i++) {
            // Determine brand_id based on product number
            if ($i <= 5) {
                $brand_id = 1; // Coca-Cola
            } elseif ($i <= 10) {
                $brand_id = 2; // Red Bull
            } else {
                $brand_id = 3; // Vfresh
            }
            
            DB::table('products')->insert([
                'category_id' => rand(1, 5),
                'brand_id' => $brand_id,
                'name' => $productNames[$i - 1],
                'slug' => Str::slug($productNames[$i - 1]),
                'content' => 'Chi tiết sản phẩm: ' . $productNames[$i - 1],
                'description' => 'Mô tả: Đây là ' . $productNames[$i - 1] . ' - Sản phẩm chất lượng cao, an toàn sử dụng',
                'thumbnail' => 'product-' . $i . '.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => 1,
                'status' => 1,
                'deleted_at' => null,
            ]);
        }
    }
}
