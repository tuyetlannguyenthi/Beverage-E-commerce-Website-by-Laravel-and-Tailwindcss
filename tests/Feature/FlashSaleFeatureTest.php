<?php

namespace Tests\Feature;

use App\Models\FlashSaleCampaign;
use App\Models\FlashSaleProduct;
use App\Models\FlashSaleSlot;
use App\Models\Product;
use App\Models\User;
use App\Services\FlashSaleService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashSaleFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlapping_slots_are_detected()
    {
        FlashSaleSlot::create([
            'name' => 'Khung sáng',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
        ]);

        $slot = new FlashSaleSlot([
            'name' => 'Khung trùng',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
        ]);

        $this->assertTrue($slot->hasOverlap('10:00:00', '12:00:00'));
    }

    public function test_purchase_validation_blocks_when_user_limit_reached()
    {
        $slot = FlashSaleSlot::create([
            'name' => 'Khung test',
            'start_time' => '08:00:00',
            'end_time' => '22:00:00',
        ]);

        $campaign = FlashSaleCampaign::create([
            'date' => today()->toDateString(),
            'slot_id' => $slot->id,
            'status' => 'active',
        ]);

        $product = Product::create([
            'name' => 'Flash test',
            'slug' => 'flash-test-' . time(),
            'category_id' => 1,
            'brand_id' => 1,
            'price_cost' => 10000,
            'price_buy' => 20000,
            'price_sale' => 15000,
            'qty' => 10,
            'status' => 1,
            'content' => 'content',
            'description' => 'desc',
            'thumbnail' => 'prod.jpg',
            'created_by' => 1,
        ]);

        $flashProduct = FlashSaleProduct::create([
            'campaign_id' => $campaign->id,
            'product_id' => $product->id,
            'flash_sale_price' => 15000,
            'flash_sale_stock' => 3,
            'sold_count' => 0,
            'user_limit' => 1,
        ]);

        $user = User::create([
            'username' => 'flashuser1',
            'email' => 'flashuser1@example.com',
            'password' => bcrypt('password'),
            'fullname' => 'Flash User',
            'gender' => 'male',
            'thumbnail' => 'avatar.jpg',
            'phone' => '0123456789',
            'address' => 'HCM',
            'roles' => 'customer',
            'created_by' => 0,
            'status' => 1,
        ]);
        $service = app(FlashSaleService::class);

        $first = $service->validatePurchase($flashProduct, $user->id, 1, Carbon::now());
        $this->assertTrue($first['allowed']);

        $service->recordPurchase($flashProduct, $user->id, 1, Carbon::now());

        $second = $service->validatePurchase($flashProduct, $user->id, 1, Carbon::now());
        $this->assertFalse($second['allowed']);
        $this->assertStringContainsString('giới hạn', $second['message']);
    }

    public function test_purchase_validation_blocks_when_stock_exhausted()
    {
        $slot = FlashSaleSlot::create([
            'name' => 'Khung test 2',
            'start_time' => '08:00:00',
            'end_time' => '22:00:00',
        ]);

        $campaign = FlashSaleCampaign::create([
            'date' => today()->toDateString(),
            'slot_id' => $slot->id,
            'status' => 'active',
        ]);

        $product = Product::create([
            'name' => 'Flash test 2',
            'slug' => 'flash-test-2-' . time(),
            'category_id' => 1,
            'brand_id' => 1,
            'price_cost' => 10000,
            'price_buy' => 22000,
            'price_sale' => 18000,
            'qty' => 10,
            'status' => 1,
            'content' => 'content',
            'description' => 'desc',
            'thumbnail' => 'prod.jpg',
            'created_by' => 1,
        ]);

        $flashProduct = FlashSaleProduct::create([
            'campaign_id' => $campaign->id,
            'product_id' => $product->id,
            'flash_sale_price' => 18000,
            'flash_sale_stock' => 0,
            'sold_count' => 1,
            'user_limit' => 2,
        ]);

        $user = User::create([
            'username' => 'flashuser2',
            'email' => 'flashuser2@example.com',
            'password' => bcrypt('password'),
            'fullname' => 'Flash User 2',
            'gender' => 'female',
            'thumbnail' => 'avatar2.jpg',
            'phone' => '0987654321',
            'address' => 'HN',
            'roles' => 'customer',
            'created_by' => 0,
            'status' => 1,
        ]);
        $service = app(FlashSaleService::class);

        $result = $service->validatePurchase($flashProduct, $user->id, 1, Carbon::now());
        $this->assertFalse($result['allowed']);
        $this->assertStringContainsString('hết hàng', $result['message']);
    }
}
