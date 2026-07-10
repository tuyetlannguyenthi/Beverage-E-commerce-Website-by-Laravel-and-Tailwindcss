<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Order;
use App\Models\Orderdetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RevenueReportTest extends TestCase
{
    /**
     * Test price snapshot and revenue report page calculations.
     */
    public function test_price_snapshot_and_revenue_calculations()
    {
        // Clear order tables completely for exact financial math calculations
        DB::table('orderdetail')->delete();
        DB::table('order')->delete();

        // 1. Setup mock customer user
        $user = User::where('roles', 'customer')->first();
        if (!$user) {
            $user = new User();
            $user->username = 'john_' . time();
            $user->fullname = 'John Buyer';
            $user->email = 'john_' . time() . '@example.com';
            $user->password = bcrypt('password');
            $user->roles = 'customer';
            $user->status = 1;
            $user->gender = 'male';
            $user->thumbnail = '';
            $user->phone = '0912345678';
            $user->address = '123 Test St';
            $user->created_by = 1;
            $user->save();
        }

        // 2. Setup mock products and variants
        // Product 1: Has variants
        $productWithVariants = Product::create([
            'name' => 'Trà sữa có Variant',
            'slug' => 'tra-sua-co-variant-' . time(),
            'category_id' => 1,
            'brand_id' => 1,
            'price_cost' => 10000,
            'price_buy' => 30000,
            'price_sale' => 25000,
            'qty' => 50,
            'status' => 1,
            'content' => 'content',
            'description' => 'desc',
            'thumbnail' => 'prod1.jpg',
            'created_by' => 1,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $productWithVariants->id,
            'name' => 'Lon 330ml',
            'type' => 'Lon',
            'volume' => '330ml',
            'price_cost' => 12000, // variant specific cost
            'price_buy' => 32000,  // variant specific buy
            'price_sale' => 27000, // variant specific sale
            'qty' => 30,
            'status' => 1,
            'thumbnail' => 'var1.jpg',
        ]);

        // Product 2: Single product without variants
        $singleProduct = Product::create([
            'name' => 'Trà sữa Single',
            'slug' => 'tra-sua-single-' . time(),
            'category_id' => 1,
            'brand_id' => 1,
            'price_cost' => 15000,
            'price_buy' => 35000,
            'price_sale' => 0, // no sale
            'qty' => 100,
            'status' => 1,
            'content' => 'content',
            'description' => 'desc',
            'thumbnail' => 'prod2.jpg',
            'created_by' => 1,
        ]);

        // 3. Make checkout post request to test CartController snapshot
        $cart = [
            $productWithVariants->id . ':' . $variant->id => [
                'product_id' => $productWithVariants->id,
                'name' => $productWithVariants->name,
                'variant_id' => $variant->id,
                'variant' => 'Lon 330ml',
                'price' => 27000, // actual price
                'qty' => 2,
                'thumbnail' => 'var1.jpg',
            ],
            (string)$singleProduct->id => [
                'product_id' => $singleProduct->id,
                'name' => $singleProduct->name,
                'variant_id' => null,
                'variant' => null,
                'price' => 35000, // actual price
                'qty' => 3,
                'thumbnail' => 'prod2.jpg',
            ]
        ];

        $response = $this->withSession([
            'user_site' => [
                'id' => $user->id,
                'fullname' => $user->fullname,
                'email' => $user->email,
            ],
            'cart' => $cart,
            'checkout_selected' => [
                $productWithVariants->id . ':' . $variant->id,
                (string)$singleProduct->id
            ],
        ])->post(route('site.checkout'), [
            'delivery_name' => 'John Buyer',
            'delivery_email' => 'buyer@example.com',
            'delivery_phone' => '0912345678',
            'delivery_address' => '123 Test St',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();

        // 4. Retrieve order and check frozen prices
        $order = Order::where('email', 'buyer@example.com')->latest()->first();
        $this->assertNotNull($order);

        $details = Orderdetail::where('order_id', $order->id)->get();
        $this->assertCount(2, $details);

        foreach ($details as $detail) {
            if ($detail->product_id == $productWithVariants->id) {
                // Priority variant pricing
                $this->assertEquals(12000, $detail->cost_at_purchase);
                $this->assertEquals(32000, $detail->price_at_purchase);
                $this->assertEquals(27000, $detail->sale_price_at_purchase);
                $this->assertEquals(27000, $detail->final_price);
            } else {
                // Standard product pricing
                $this->assertEquals(15000, $detail->cost_at_purchase);
                $this->assertEquals(35000, $detail->price_at_purchase);
                $this->assertNull($detail->sale_price_at_purchase);
                $this->assertEquals(35000, $detail->final_price);
            }
        }

        // 5. Update order status to success (completed = 3) to test Revenue reporting index
        $order->status = 3;
        $order->save();

        // 6. Test Revenue Report Controller Index calculations
        // We login as an admin
        $admin = User::where('roles', 'admin')->first();
        if (!$admin) {
            $admin = new User();
            $admin->username = 'admin_' . time();
            $admin->fullname = 'Admin User';
            $admin->email = 'admin_' . time() . '@example.com';
            $admin->password = bcrypt('password');
            $admin->roles = 'admin';
            $admin->status = 1;
            $admin->gender = 'male';
            $admin->thumbnail = '';
            $admin->phone = '0912345678';
            $admin->address = '123 Test St';
            $admin->created_by = 1;
            $admin->save();
        }

        $this->actingAs($admin);

        // Fetch index view and verify data
        $revenueResponse = $this->get(route('admin.revenue.index'));
        $revenueResponse->assertStatus(200);

        // Assert calculated numbers
        // Total Gross Revenue: 32000 * 2 + 35000 * 3 = 64000 + 105000 = 169000
        // Total Product Discount: (32000 - 27000) * 2 + (35000 - 35000) * 3 = 10000 + 0 = 10000
        // Total COGS: 12000 * 2 + 15000 * 3 = 24000 + 45000 = 69000
        // Total Net Revenue: Gross (169000) - discount (10000) = 159000
        // Total Profit: Net (159000) - COGS (69000) = 90000
        $stats = $revenueResponse->viewData('stats');
        $this->assertEquals(169000, $stats['grossRevenue']);
        $this->assertEquals(10000, $stats['productDiscount']);
        $this->assertEquals(159000, $stats['netRevenue']);
        $this->assertEquals(69000, $stats['cogs']);
        $this->assertEquals(90000, $stats['grossProfit']);
        $this->assertEquals(56.6, $stats['profitMargin']); // 90000/159000 * 100 = 56.60%
    }
}
