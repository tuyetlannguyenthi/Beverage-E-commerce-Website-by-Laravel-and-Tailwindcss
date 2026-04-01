<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            // Keep existing reviews if any
            $count = DB::table('product_reviews')->where('product_id', $product->id)->count();
            if ($count > 0) continue;

            $samples = [
                ['rating' => 5, 'author_name' => 'Minh Anh', 'content' => 'Mùi hương sang trọng và lưu hương rất lâu.'],
                ['rating' => 4, 'author_name' => 'Thanh Hương', 'content' => 'Chất lượng tuyệt vời, đáng tiền.'],
                ['rating' => 5, 'author_name' => 'Đức Minh', 'content' => 'Đóng gói đẹp, giao nhanh.'],
            ];
            foreach ($samples as $s) {
                DB::table('product_reviews')->insert([
                    'product_id' => $product->id,
                    'user_id' => null,
                    'rating' => $s['rating'],
                    'author_name' => $s['author_name'],
                    'content' => $s['content'],
                    'created_at' => now()->subDays(rand(1,14)),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
