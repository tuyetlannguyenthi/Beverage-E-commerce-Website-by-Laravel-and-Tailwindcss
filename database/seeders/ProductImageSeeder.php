<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            // Wipe existing to avoid duplicates when re-seeding
            DB::table('product_images')->where('product_id', $product->id)->delete();

            $images = [
                $product->thumbnail,
                $product->thumbnail,
                $product->thumbnail,
            ];
            $order = 1;
            foreach ($images as $img) {
                DB::table('product_images')->insert([
                    'product_id' => $product->id,
                    'image' => $img,
                    'sort_order' => $order++,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
