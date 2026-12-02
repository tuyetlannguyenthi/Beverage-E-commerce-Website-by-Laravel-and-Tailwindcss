<?php

namespace App\Services;

use App\Models\FlashSaleProduct;
use App\Models\FlashSaleUserPurchase;
use Carbon\Carbon;

class FlashSaleService
{
    public function validatePurchase(FlashSaleProduct $flashSaleProduct, int $userId, int $quantity = 1, ?Carbon $now = null): array
    {
        $now = $now ?? Carbon::now();

        if ($flashSaleProduct->available_stock <= 0) {
            return [
                'allowed' => false,
                'message' => 'Sản phẩm đã hết hàng trong flash sale.',
            ];
        }

        if ($quantity > $flashSaleProduct->available_stock) {
            return [
                'allowed' => false,
                'message' => 'Số lượng yêu cầu vượt quá tồn kho còn lại trong flash sale.',
            ];
        }

        $purchases = FlashSaleUserPurchase::where('flash_sale_product_id', $flashSaleProduct->id)
            ->where('user_id', $userId)
            ->sum('quantity');

        if ($purchases + $quantity > $flashSaleProduct->user_limit) {
            return [
                'allowed' => false,
                'message' => 'Bạn đã đạt giới hạn mua cho sản phẩm này.',
            ];
        }

        return [
            'allowed' => true,
            'message' => 'Được phép mua.',
        ];
    }

    public function recordPurchase(FlashSaleProduct $flashSaleProduct, int $userId, int $quantity = 1, ?Carbon $now = null): FlashSaleUserPurchase
    {
        $now = $now ?? Carbon::now();

        $purchase = FlashSaleUserPurchase::create([
            'flash_sale_product_id' => $flashSaleProduct->id,
            'user_id' => $userId,
            'campaign_date' => $flashSaleProduct->campaign->date ?? $now->toDateString(),
            'slot_id' => $flashSaleProduct->campaign->slot_id ?? 0,
            'quantity' => $quantity,
            'purchased_at' => $now,
        ]);

        $flashSaleProduct->increment('sold_count', $quantity);

        return $purchase;
    }

    public function getActiveCampaigns(): \Illuminate\Database\Eloquent\Collection
    {
        return FlashSaleProduct::query()
            ->whereHas('campaign', function ($query) {
                $query->where('status', 'active');
            })
            ->with(['campaign.slot', 'product'])
            ->get();
    }
}
