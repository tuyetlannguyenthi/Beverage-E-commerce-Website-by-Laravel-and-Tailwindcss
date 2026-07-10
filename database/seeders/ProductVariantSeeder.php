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
        
        $variantTypes = [
            ['type' => 'Lon', 'volume' => '330ml', 'capacity' => 330, 'qty_mult' => 1.0],
            ['type' => 'Hộp chai', 'volume' => '500ml', 'capacity' => 500, 'qty_mult' => 1.5],
            ['type' => 'Hộp carton', 'volume' => '1L', 'capacity' => 1000, 'qty_mult' => 2.0],
        ];

        foreach ($products as $product) {
            // Delete existing variants
            DB::table('product_variants')->where('product_id', $product->id)->delete();

            foreach ($variantTypes as $idx => $v) {
                // Generate base price (minimum 1000)
                $price_buy = max(1000, rand(1000, 5000));
                $price_sale = $price_buy > 0 ? max(900, round($price_buy * 0.8)) : null;
                
                DB::table('product_variants')->insert([
                    'product_id' => $product->id,
                    'type' => $v['type'],
                    'volume' => $v['volume'],
                    'name' => $v['type'] . ' ' . $v['volume'],  // Fallback name
                    'capacity_ml' => $v['capacity'],
                    'price_buy' => $price_buy,
                    'price_sale' => $price_sale,
                    'qty' => max(10, (int)($v['qty_mult'] * rand(20, 100))),
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

