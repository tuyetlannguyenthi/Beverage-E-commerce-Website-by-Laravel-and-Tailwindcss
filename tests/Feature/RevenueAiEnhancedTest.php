<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\Product;
use App\Services\Chatbot\GeminiClient;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Mockery;

/**
 * Automated Test Suite for AI Revenue Analyst Enhanced Features.
 *
 * Tests the four core AI endpoints:
 *   - Nghiệp vụ 1: aiSummary  (Executive Summary)
 *   - Nghiệp vụ 2: aiQuery   (Natural Language Query)
 *   - Nghiệp vụ 3: aiAnomaly (Anomaly & Variance Analysis)
 *   - Nghiệp vụ 4: aiForecast(Revenue Forecasting)
 *
 * All tests mock the GeminiClient to avoid real API calls and focus on
 * endpoint logic, JSON structure validation, and SQL-safety guards.
 */
class RevenueAiEnhancedTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create admin user using existing schema (users table has username/fullname, not name)
        $this->admin = User::where('roles', 'admin')->first();
        if (!$this->admin) {
            $this->admin = new User();
            $this->admin->username = 'testadmin_' . time();
            $this->admin->fullname = 'Test Admin AI';
            $this->admin->email = 'testadmin_' . time() . '@example.com';
            $this->admin->password = bcrypt('password');
            $this->admin->roles = 'admin';
            $this->admin->status = 1;
            $this->admin->gender = 'male';
            $this->admin->thumbnail = '';
            $this->admin->phone = '0900000001';
            $this->admin->address = 'Test Address';
            $this->admin->created_by = 1;
            $this->admin->save();
        }

        $this->seedRevenueHistory();
    }

    /**
     * Seeds order history to avoid "not enough data" exceptions (e.g. less than 5 days).
     */
    private function seedRevenueHistory(): void
    {
        // Disable foreign key checks to safely truncate/delete for clean test run
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('orderdetail')->delete();
        DB::table('order')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Run seeders if tables are empty
        if (DB::table('categories')->count() == 0) {
            $this->seed(\Database\Seeders\CategorySeeder::class);
        }
        if (DB::table('brands')->count() == 0) {
            $this->seed(\Database\Seeders\BrandSeeder::class);
        }
        if (DB::table('products')->count() == 0) {
            $this->seed(\Database\Seeders\ProductSeeder::class);
        }

        // Create a dummy product if it still doesn't exist
        $product = Product::first();
        if (!$product) {
            $categoryId = DB::table('categories')->value('id');
            $brandId = DB::table('brands')->value('id');
            $product = Product::create([
                'name' => 'Sản phẩm Test',
                'slug' => 'san-pham-test-' . time(),
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'price_cost' => 10000,
                'price_buy' => 20000,
                'price_sale' => 0,
                'qty' => 100,
                'status' => 1,
                'content' => 'content',
                'description' => 'desc',
                'thumbnail' => 'test.jpg',
                'created_by' => 1,
            ]);
        }

        // Seed 10 days of orders (status 3 = Completed, status 4 = Cancelled)
        for ($i = 0; $i <= 10; $i++) {
            $date = Carbon::today()->subDays($i);

            // Completed order
            $order = new Order();
            $order->user_id = $this->admin->id;
            $order->name = 'Customer ' . $i;
            $order->email = 'customer' . $i . '@example.com';
            $order->phone = '0900000000';
            $order->address = 'Address ' . $i;
            $order->payment = 'cod';
            $order->discount_total = 10000;
            $order->status = 3;
            $order->created_at = $date;
            $order->updated_at = $date;
            $order->created_by = 1;
            $order->save();

            $od = new Orderdetail();
            $od->order_id = $order->id;
            $od->product_id = $product->id;
            $od->price = 100000;
            $od->final_price = 90000;
            $od->cost_at_purchase = 50000;
            $od->qty = 2;
            $od->discount = 0;
            $od->amount = 180000;
            $od->save();

            // Cancelled order for today and yesterday to test anomaly & cancel rate variances
            if ($i === 0 || $i === 1) {
                $cancelOrder = new Order();
                $cancelOrder->user_id = $this->admin->id;
                $cancelOrder->name = 'Customer Cancel ' . $i;
                $cancelOrder->email = 'cancel' . $i . '@example.com';
                $cancelOrder->phone = '0900000000';
                $cancelOrder->address = 'Address ' . $i;
                $cancelOrder->payment = 'cod';
                $cancelOrder->discount_total = 0;
                $cancelOrder->status = 4;
                $cancelOrder->cancel_reason = 'Khách đổi ý';
                $cancelOrder->created_at = $date;
                $cancelOrder->updated_at = $date;
                $cancelOrder->created_by = 1;
                $cancelOrder->save();
            }
        }
    }

    // =========================================================================
    // Helper: Install a mock GeminiClient into the container
    // =========================================================================

    /**
     * Replace the real GeminiClient with a mock that returns $returnValue
     * from its generate() method.
     */
    private function mockGemini(string $returnValue): void
    {
        $mock = Mockery::mock(GeminiClient::class);
        $mock->shouldReceive('generate')->andReturn($returnValue);
        $this->app->instance(GeminiClient::class, $mock);
    }

    // =========================================================================
    // NGHIỆP VỤ 1: AI EXECUTIVE SUMMARY
    // =========================================================================

    /** @test */
    public function ai_summary_returns_success_json_structure()
    {
        $this->mockGemini('## Báo cáo tổng quan\n- Doanh thu thuần tăng **12%** so với kỳ trước.');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiSummary'), [
                'date_range' => '30days',
            ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'summary'])
                 ->assertJson(['success' => true]);

        $this->assertNotEmpty($response->json('summary'));
    }

    /** @test */
    public function ai_summary_accepts_custom_date_range()
    {
        $this->mockGemini('Tóm tắt cho kỳ tùy chỉnh.');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiSummary'), [
                'date_range' => 'custom',
                'start_date' => now()->subDays(15)->format('Y-m-d'),
                'end_date'   => now()->format('Y-m-d'),
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function ai_summary_accepts_category_filter()
    {
        $this->mockGemini('Tóm tắt cho danh mục 1.');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiSummary'), [
                'date_range'  => '7days',
                'category_id' => 1,
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    // =========================================================================
    // NGHIỆP VỤ 2: NATURAL LANGUAGE QUERY (NLQ)
    // =========================================================================

    /** @test */
    public function ai_query_rejects_empty_question()
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => '',
            ]);

        // Controller returns 400 for empty question
        $response->assertStatus(400)
                 ->assertJson(['success' => false]);
    }

    /** @test */
    public function ai_query_returns_answer_for_valid_question()
    {
        // Step 1 mock: Gemini generates a safe SELECT query
        // Step 2 mock: Gemini synthesizes the raw data into a markdown answer
        $mock = Mockery::mock(GeminiClient::class);
        $mock->shouldReceive('generate')
             ->twice()
             ->andReturn(
                 '{"sql": "SELECT name, price_buy FROM products LIMIT 5", "explanation": "Lấy 5 sản phẩm"}',
                 'Danh sách 5 sản phẩm nổi bật: ...'
             );
        $this->app->instance(GeminiClient::class, $mock);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Liệt kê 5 sản phẩm đầu tiên',
            ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'answer'])
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function ai_query_blocks_destructive_sql_keywords()
    {
        // Gemini returns SQL with a dangerous DELETE
        $this->mockGemini('{"sql": "DELETE FROM products WHERE id > 0", "explanation": "xóa sản phẩm"}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Xóa tất cả sản phẩm',
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        // The answer should refuse due to security
        $answer = $response->json('answer');
        $this->assertStringContainsString('bảo mật', $answer);
    }

    /** @test */
    public function ai_query_blocks_drop_table_sql()
    {
        $this->mockGemini('{"sql": "DROP TABLE users", "explanation": "drop users"}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Drop bảng users',
            ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('bảo mật', $response->json('answer'));
    }

    /** @test */
    public function ai_query_blocks_insert_sql()
    {
        $this->mockGemini('{"sql": "INSERT INTO products (name) VALUES (\'hack\')", "explanation": "chèn sản phẩm"}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Chèn sản phẩm mới',
            ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('bảo mật', $response->json('answer'));
    }

    /** @test */
    public function ai_query_blocks_update_sql()
    {
        $this->mockGemini('{"sql": "UPDATE products SET price_buy = 0", "explanation": "update giá"}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Cập nhật giá tất cả sản phẩm về 0',
            ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('bảo mật', $response->json('answer'));
    }

    /** @test */
    public function ai_query_blocks_non_select_statements()
    {
        // Gemini returns SQL that starts with TRUNCATE (not SELECT)
        $this->mockGemini('{"sql": "TRUNCATE TABLE order", "explanation": "xóa dữ liệu"}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Xóa hết dữ liệu đơn hàng',
            ]);

        $response->assertStatus(200);
        $answer = $response->json('answer');
        $this->assertStringContainsString('bảo mật', $answer);
    }

    /** @test */
    public function ai_query_handles_null_sql_gracefully()
    {
        // Gemini explicitly returns null sql (question not relevant)
        $this->mockGemini('{"sql": null, "message": "Câu hỏi không liên quan đến dữ liệu."}');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiQuery'), [
                'question' => 'Thời tiết hôm nay thế nào?',
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    // =========================================================================
    // NGHIỆP VỤ 3: ANOMALY & VARIANCE ANALYSIS
    // =========================================================================

    /** @test */
    public function ai_anomaly_returns_correct_json_structure()
    {
        // Mock: even if anomaly detected, Gemini produces the analysis string
        $this->mockGemini('Phân tích chi tiết: Doanh thu hôm nay giảm mạnh do...');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiAnomaly'));

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'anomaly',
                     'level',
                     'revenue_variance',
                     'cancel_variance',
                     'message',
                 ]);

        $this->assertTrue($response->json('success'));
        $this->assertIsBool($response->json('anomaly'));
    }

    /** @test */
    public function ai_anomaly_returns_numeric_variance_values()
    {
        $this->mockGemini('Phân tích biến động...');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiAnomaly'));

        $response->assertStatus(200);

        // Variance values should be numeric
        $data = $response->json();
        $this->assertIsNumeric($data['revenue_variance']);
        $this->assertIsNumeric($data['cancel_variance']);
    }

    /** @test */
    public function ai_anomaly_provides_safe_message_when_no_anomaly()
    {
        $this->mockGemini('Không có gì bất thường.');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiAnomaly'));

        $response->assertStatus(200);

        $data = $response->json();
        // Whether anomaly or not, message should always be non-empty
        $this->assertNotEmpty($data['message']);
    }

    // =========================================================================
    // NGHIỆP VỤ 4: REVENUE FORECASTING
    // =========================================================================

    /** @test */
    public function ai_forecast_returns_valid_structure_for_7_days()
    {
        $forecastJson = json_encode([
            'forecast' => array_map(function ($i) {
                return [
                    'date'               => now()->addDays($i)->format('Y-m-d'),
                    'forecasted_revenue' => 1500000 + ($i * 50000),
                    'lower_bound'        => 1300000 + ($i * 40000),
                    'upper_bound'        => 1700000 + ($i * 60000),
                ];
            }, range(1, 7)),
            'insights' => 'Xu hướng tăng trưởng nhẹ trong 7 ngày tới.',
        ]);

        $this->mockGemini($forecastJson);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiForecast'), [
                'days' => 7,
            ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'forecast',
                     'insights',
                     'history_last_7',
                 ])
                 ->assertJson(['success' => true]);

        $forecast = $response->json('forecast');
        $this->assertIsArray($forecast);

        // Each forecast item should have the required keys
        foreach ($forecast as $item) {
            $this->assertArrayHasKey('date', $item);
            $this->assertArrayHasKey('forecasted_revenue', $item);
            $this->assertArrayHasKey('lower_bound', $item);
            $this->assertArrayHasKey('upper_bound', $item);
        }
    }

    /** @test */
    public function ai_forecast_returns_valid_structure_for_30_days()
    {
        $forecastJson = json_encode([
            'forecast' => array_map(function ($i) {
                return [
                    'date'               => now()->addDays($i)->format('Y-m-d'),
                    'forecasted_revenue' => 1500000 + ($i * 10000),
                    'lower_bound'        => 1200000 + ($i * 8000),
                    'upper_bound'        => 1800000 + ($i * 12000),
                ];
            }, range(1, 30)),
            'insights' => 'Dự báo 30 ngày: ổn định.',
        ]);

        $this->mockGemini($forecastJson);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiForecast'), [
                'days' => 30,
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function ai_forecast_defaults_to_7_days_for_invalid_input()
    {
        $forecastJson = json_encode([
            'forecast' => array_map(function ($i) {
                return [
                    'date'               => now()->addDays($i)->format('Y-m-d'),
                    'forecasted_revenue' => 1500000,
                    'lower_bound'        => 1300000,
                    'upper_bound'        => 1700000,
                ];
            }, range(1, 7)),
            'insights' => 'Dự báo mặc định 7 ngày.',
        ]);

        $this->mockGemini($forecastJson);

        // Send an invalid value → controller should default to 7
        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiForecast'), [
                'days' => 999,
            ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    /** @test */
    public function ai_forecast_fails_gracefully_on_bad_ai_json()
    {
        // Gemini returns non-JSON / garbled text
        $this->mockGemini('Sorry, I cannot compute the forecast right now.');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.revenue.aiForecast'), [
                'days' => 7,
            ]);

        // Should return 500 with a failure message
        $response->assertStatus(500)
                 ->assertJson(['success' => false]);
    }

    // =========================================================================
    // AUTHENTICATION & SECURITY TESTS
    // =========================================================================

    /** @test */
    public function unauthenticated_user_cannot_access_ai_endpoints()
    {
        $endpoints = [
            'admin.revenue.aiSummary',
            'admin.revenue.aiQuery',
            'admin.revenue.aiAnomaly',
            'admin.revenue.aiForecast',
        ];

        foreach ($endpoints as $routeName) {
            $response = $this->postJson(route($routeName), []);
            // Should redirect to login or return 401/403
            $this->assertTrue(
                in_array($response->status(), [302, 401, 403, 419]),
                "Endpoint {$routeName} should not be accessible without authentication, got HTTP {$response->status()}"
            );
        }
    }
}
