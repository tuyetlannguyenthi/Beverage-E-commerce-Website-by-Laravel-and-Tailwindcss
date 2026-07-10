<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FlashSaleSeeder extends Seeder
{
    /**
     * Tạo dữ liệu mẫu cho Flash Sale:
     * - Các khung giờ flash sale trong ngày
     * - Các chiến dịch giảm giá (hôm qua, hôm nay, ngày mai)
     * - Sản phẩm flash sale với giá ưu đãi
     */
    public function run(): void
    {
        // ─────────────────────────────────────────────
        // 1. SLOTS – Khung giờ flash sale trong ngày
        // ─────────────────────────────────────────────
        $slotsAlreadyExist = DB::table('flash_sale_slots')->count() > 0;

        if (!$slotsAlreadyExist) {
            $slots = [
                ['name' => 'Bình Minh Ưu Đãi',  'start_time' => '00:00:00', 'end_time' => '06:00:00'],
                ['name' => 'Sáng Sớm Giá Sốc',  'start_time' => '06:00:00', 'end_time' => '10:00:00'],
                ['name' => 'Trưa Vàng Flash',    'start_time' => '10:00:00', 'end_time' => '14:00:00'],
                ['name' => 'Chiều Hot Deal',     'start_time' => '14:00:00', 'end_time' => '18:00:00'],
                ['name' => 'Tối Siêu Rẻ',       'start_time' => '18:00:00', 'end_time' => '22:00:00'],
                ['name' => 'Đêm Khuya Sale',     'start_time' => '22:00:00', 'end_time' => '24:00:00'],
            ];

            foreach ($slots as $slot) {
                DB::table('flash_sale_slots')->insert(array_merge($slot, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        // ─────────────────────────────────────────────
        // 2. CAMPAIGNS – Chiến dịch flash sale
        // ─────────────────────────────────────────────
        $campaignsAlreadyExist = DB::table('flash_sale_campaigns')->count() > 0;

        if (!$campaignsAlreadyExist) {
            $today     = Carbon::today();
            $yesterday = Carbon::yesterday();
            $tomorrow  = Carbon::tomorrow();

            // Lấy tất cả slot IDs
            $slotIds = DB::table('flash_sale_slots')->pluck('id')->toArray();
            if (empty($slotIds)) return;

            // Cấu hình chiến dịch: [date, slot_index (0-based), status]
            $campaignConfigs = [
                // Hôm qua – đã kết thúc
                [$yesterday, 1, 'ended'],
                [$yesterday, 2, 'ended'],
                [$yesterday, 3, 'ended'],
                // Hôm nay – đang chạy + sắp tới
                [$today, 0, 'ended'],
                [$today, 1, 'ended'],
                [$today, 2, 'active'],
                [$today, 3, 'upcoming'],
                [$today, 4, 'upcoming'],
                // Ngày mai – nháp + sắp tới
                [$tomorrow, 1, 'draft'],
                [$tomorrow, 2, 'upcoming'],
                [$tomorrow, 3, 'upcoming'],
            ];

            foreach ($campaignConfigs as $cfg) {
                [$date, $slotIdx, $status] = $cfg;
                $slotId = $slotIds[$slotIdx % count($slotIds)];

                // Kiểm tra không trùng (date + slot_id)
                $exists = DB::table('flash_sale_campaigns')
                    ->where('date', $date->toDateString())
                    ->where('slot_id', $slotId)
                    ->exists();

                if (!$exists) {
                    DB::table('flash_sale_campaigns')->insert([
                        'date'       => $date->toDateString(),
                        'slot_id'    => $slotId,
                        'status'     => $status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // ─────────────────────────────────────────────
        // 3. FLASH SALE PRODUCTS – Sản phẩm giảm giá
        // ─────────────────────────────────────────────
        $flashProductsAlreadyExist = DB::table('flash_sale_products')->count() > 0;

        if (!$flashProductsAlreadyExist) {
            $campaigns = DB::table('flash_sale_campaigns')->get();
            $products  = DB::table('products')
                ->whereNull('deleted_at')
                ->where('status', 1)
                ->take(15)
                ->get();

            if ($campaigns->isEmpty() || $products->isEmpty()) return;

            // Tỷ lệ giảm giá theo từng chiến dịch (%)
            $discountRates = [30, 40, 50, 35, 45, 25, 55, 60, 20, 35, 40];

            foreach ($campaigns as $cIdx => $campaign) {
                // Mỗi chiến dịch có 3–5 sản phẩm flash sale
                $numProducts   = rand(3, 5);
                $startProdIdx  = ($cIdx * 3) % max(1, count((array)$products));
                $discountRate  = $discountRates[$cIdx % count($discountRates)] / 100;

                for ($j = 0; $j < $numProducts; $j++) {
                    $prodIdx = ($startProdIdx + $j) % count((array)$products);
                    $product = collect($products)->values()[$prodIdx];

                    // Tính giá flash sale từ price_buy hoặc price_sale
                    $basePrice = (float)($product->price_sale > 0
                        ? $product->price_sale
                        : $product->price_buy);

                    if ($basePrice <= 0) {
                        $basePrice = 50000; // giá mặc định nếu chưa có giá
                    }

                    $flashPrice = max(5000, round($basePrice * (1 - $discountRate) / 1000) * 1000);
                    $flashStock = rand(20, 100);
                    $soldCount  = ($campaign->status === 'ended')
                        ? rand(10, $flashStock) // đã bán nhiều nếu ended
                        : (($campaign->status === 'active') ? rand(2, 15) : 0);

                    // Tránh trùng product trong cùng 1 campaign
                    $exists = DB::table('flash_sale_products')
                        ->where('campaign_id', $campaign->id)
                        ->where('product_id', $product->id)
                        ->exists();

                    if (!$exists) {
                        DB::table('flash_sale_products')->insert([
                            'campaign_id'      => $campaign->id,
                            'product_id'       => $product->id,
                            'flash_sale_price' => $flashPrice,
                            'flash_sale_stock' => $flashStock,
                            'sold_count'       => $soldCount,
                            'user_limit'       => rand(1, 3),
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ]);
                    }
                }
            }
        }
    }
}
