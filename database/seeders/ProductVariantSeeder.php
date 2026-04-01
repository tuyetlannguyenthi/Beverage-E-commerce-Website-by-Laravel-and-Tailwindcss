<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            DB::table('product_variants')->where('product_id', $product->id)->delete();

            $base = (float)($product->price_buy ?? 0);
            $sale = (float)($product->price_sale ?? 0);

            $variants = [
                ['name' => '1l', 'mult' => 0.35],
                ['name' => '5l', 'mult' => 1.0],
                ['name' => '10l', 'mult' => 1.8],
            ];
            foreach ($variants as $v) {
                DB::table('product_variants')->insert([
                    'product_id' => $product->id,
                    'name' => $v['name'],
                    'price_buy' => max(1, round($base * $v['mult'])),
                    'price_sale' => $sale > 0 ? max(1, round($sale * $v['mult'])) : null,
                    'qty' => 20,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

