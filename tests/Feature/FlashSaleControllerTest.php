<?php

namespace Tests\Feature;

use App\Models\FlashSaleCampaign;
use App\Models\FlashSaleProduct;
use App\Models\FlashSaleSlot;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashSaleControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Product $product;
    private FlashSaleSlot $slot;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin user matching schema
        $this->admin = User::create([
            'username'   => 'admin_' . time(),
            'fullname'   => 'Admin Flash Sale',
            'email'      => 'admin_fs_' . time() . '@example.com',
            'password'   => bcrypt('password'),
            'roles'      => 'admin',
            'status'     => 1,
            'gender'     => 'male',
            'thumbnail'  => '',
            'phone'      => '0901234567',
            'address'    => 'Test Address',
            'created_by' => 1,
        ]);

        // Create customer user matching schema
        $this->customer = User::create([
            'username'   => 'customer_' . time(),
            'fullname'   => 'Customer Flash Sale',
            'email'      => 'customer_fs_' . time() . '@example.com',
            'password'   => bcrypt('password'),
            'roles'      => 'customer',
            'status'     => 1,
            'gender'     => 'female',
            'thumbnail'  => '',
            'phone'      => '0907654321',
            'address'    => 'Test Address',
            'created_by' => 0,
        ]);

        // Create product
        $this->product = Product::create([
            'name'        => 'Nước ngọt Pepsi',
            'slug'        => 'pepsi-test-' . time(),
            'category_id' => 1,
            'brand_id'    => 1,
            'price_cost'  => 5000,
            'price_buy'   => 12000,
            'price_sale'  => 10000,
            'qty'         => 100,
            'status'      => 1,
            'content'     => 'Pepsi ngọt ngào sảng khoái.',
            'description' => 'Pepsi lon 330ml',
            'thumbnail'   => 'pepsi.jpg',
            'created_by'  => 1,
        ]);

        // Create a default slot
        $this->slot = FlashSaleSlot::create([
            'name'       => 'Khung giờ trưa',
            'start_time' => '12:00:00',
            'end_time'   => '14:00:00',
        ]);
    }

    // =========================================================================
    // ADMIN ENDPOINTS
    // =========================================================================

    /** @test */
    public function admin_can_access_flash_sale_index()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.flash-sale.index'));

        $response->assertStatus(200)
                 ->assertViewIs('backend.flash-sale.index')
                 ->assertViewHasAll(['slots', 'campaigns', 'products', 'stats']);
    }

    /** @test */
    public function admin_can_create_flash_sale_slot()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.flash-sale.slots.store'), [
                'name'       => 'Khung giờ tối',
                'start_time' => '20:00',
                'end_time'   => '22:00',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sale_slots', [
            'name'       => 'Khung giờ tối',
            'start_time' => '20:00:00',
            'end_time'   => '22:00:00',
        ]);
    }

    /** @test */
    public function admin_can_create_flash_sale_campaign()
    {
        $date = today()->addDay()->format('Y-m-d');

        $response = $this->actingAs($this->admin)
            ->post(route('admin.flash-sale.campaigns.store'), [
                'date'    => $date,
                'slot_id' => $this->slot->id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sale_campaigns', [
            'date'    => $date,
            'slot_id' => $this->slot->id,
            'status'  => 'draft',
        ]);
    }

    /** @test */
    public function admin_can_add_product_to_flash_sale_campaign()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'draft',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.flash-sale.campaigns.products.store', $campaign->id), [
                'product_id'        => $this->product->id,
                'flash_sale_price'  => 8000,
                'flash_sale_stock'  => 20,
                'user_limit'        => 2,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sale_products', [
            'campaign_id'      => $campaign->id,
            'product_id'       => $this->product->id,
            'flash_sale_price' => 8000,
            'flash_sale_stock' => 20,
            'user_limit'       => 2,
        ]);
    }

    /** @test */
    public function admin_cannot_add_product_with_price_higher_than_regular()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'draft',
        ]);

        // Gốc là 12000, thêm flash sale 13000 -> phải lỗi
        $response = $this->actingAs($this->admin)
            ->post(route('admin.flash-sale.campaigns.products.store', $campaign->id), [
                'product_id'        => $this->product->id,
                'flash_sale_price'  => 13000,
                'flash_sale_stock'  => 20,
                'user_limit'        => 2,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('flash_sale_products', [
            'campaign_id' => $campaign->id,
            'product_id'  => $this->product->id,
        ]);
    }

    /** @test */
    public function admin_can_update_campaign_status()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'draft',
        ]);

        // Add a product first since active status requires >= 1 product
        FlashSaleProduct::create([
            'campaign_id'      => $campaign->id,
            'product_id'       => $this->product->id,
            'flash_sale_price' => 8000,
            'flash_sale_stock' => 20,
            'user_limit'       => 2,
        ]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.flash-sale.campaigns.status', $campaign->id), [
                'status' => 'active',
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        $this->assertEquals('active', $campaign->fresh()->status);
    }

    /** @test */
    public function admin_cannot_active_campaign_without_products()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'draft',
        ]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.flash-sale.campaigns.status', $campaign->id), [
                'status' => 'active',
            ]);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);
    }

    // =========================================================================
    // FRONTEND ENDPOINTS
    // =========================================================================

    /** @test */
    public function client_can_access_frontend_flash_sale_page()
    {
        $response = $this->get(route('site.flash-sale.index'));

        $response->assertStatus(200)
                 ->assertViewIs('frontend.flash-sale.index')
                 ->assertViewHasAll(['slots', 'currentSlot', 'campaign', 'products']);
    }

    /** @test */
    public function check_availability_success_for_valid_slot()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'active',
        ]);

        $fsp = FlashSaleProduct::create([
            'campaign_id'      => $campaign->id,
            'product_id'       => $this->product->id,
            'flash_sale_price' => 8000,
            'flash_sale_stock' => 10,
            'sold_count'       => 0,
            'user_limit'       => 5,
        ]);

        $response = $this->actingAs($this->customer)
            ->postJson(route('site.flash-sale.check'), [
                'flash_sale_product_id' => $fsp->id,
                'qty'                   => 2,
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function check_availability_blocks_when_qty_exceeds_stock()
    {
        $campaign = FlashSaleCampaign::create([
            'date'    => today()->format('Y-m-d'),
            'slot_id' => $this->slot->id,
            'status'  => 'active',
        ]);

        $fsp = FlashSaleProduct::create([
            'campaign_id'      => $campaign->id,
            'product_id'       => $this->product->id,
            'flash_sale_price' => 8000,
            'flash_sale_stock' => 5,
            'sold_count'       => 3, // Only 2 remaining
            'user_limit'       => 5,
        ]);

        $response = $this->actingAs($this->customer)
            ->postJson(route('site.flash-sale.check'), [
                'flash_sale_product_id' => $fsp->id,
                'qty'                   => 3, // Request 3
            ]);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);
    }
}
