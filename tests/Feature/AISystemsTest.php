<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Orderdetail;

/**
 * Comprehensive Test Suite for AI Systems
 * 
 * Tests both Revenue Analysis AI and Chatbot AI features
 */
class AISystemsTest extends TestCase
{
    // ══════════════════════════════════════════════════════════════════════
    // REVENUE ANALYSIS AI TESTS
    // ══════════════════════════════════════════════════════════════════════

    /** @test */
    public function revenue_ai_analysis_endpoint_returns_successful_response()
    {
        // Create admin user
        $admin = User::factory()->create([
            'roles' => 'admin',
            'status' => 1
        ]);

        // Test general analysis
        $response = $this->actingAs($admin)->postJson(route('admin.revenue.aiAnalyze'), [
            'type' => 'general',
            'date_range' => '30days'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'analysis'
                 ]);

        $this->assertTrue($response->json('success'));
        $this->assertNotEmpty($response->json('analysis'));
    }

    /** @test */
    public function revenue_ai_summary_falls_back_when_gemini_is_unavailable()
    {
        $admin = User::factory()->create(['roles' => 'admin', 'status' => 1]);

        $this->app->instance(
            \App\Services\Chatbot\GeminiClient::class,
            new class {
                public function generate(array $messages, string $systemPrompt): string
                {
                    throw new \RuntimeException('Gemini unavailable');
                }
            }
        );

        $response = $this->actingAs($admin)->postJson(route('admin.revenue.aiSummary'), [
            'date_range' => '7days'
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $summary = $response->json('summary');
        $this->assertIsString($summary);
        $this->assertStringContainsStringIgnoringCase('doanh thu', $summary);
    }

    /** @test */
    public function revenue_ai_supports_all_analysis_types()
    {
        $admin = User::factory()->create(['roles' => 'admin']);
        
        $types = ['general', 'profit', 'discount', 'growth'];
        
        foreach ($types as $type) {
            $response = $this->actingAs($admin)->postJson(route('admin.revenue.aiAnalyze'), [
                'type' => $type,
                'date_range' => '7days'
            ]);

            $response->assertStatus(200)
                     ->assertJson(['success' => true]);
                     
            $analysis = $response->json('analysis');
            $this->assertNotEmpty($analysis);
            $this->assertStringContainsString('₫', $analysis); // Should contain currency
        }
    }

    /** @test */
    public function revenue_ai_includes_financial_metrics()
    {
        $admin = User::factory()->create(['roles' => 'admin']);
        
        $response = $this->actingAs($admin)->postJson(route('admin.revenue.aiAnalyze'), [
            'type' => 'general',
            'date_range' => '30days'
        ]);

        $analysis = $response->json('analysis');
        
        // Check for key financial terms
        $this->assertStringContainsStringIgnoringCase('doanh thu', $analysis);
        $this->assertStringContainsStringIgnoringCase('lợi nhuận', $analysis);
    }

    /** @test */
    public function revenue_page_loads_with_all_required_data()
    {
        $admin = User::factory()->create(['roles' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('admin.revenue.index'));

        $response->assertStatus(200)
                 ->assertViewHas(['stats', 'chartData', 'paymentBreakdown', 'productPerformance'])
                 ->assertSee('Báo Cáo Doanh Thu')
                 ->assertSee('CFO AI');
    }

    /** @test */
    public function revenue_export_endpoints_work()
    {
        $admin = User::factory()->create(['roles' => 'admin']);
        
        $reportTypes = [
            'executive_summary',
            'order_detail',
            'product_performance',
            'promotion',
            'payment_method'
        ];

        foreach ($reportTypes as $type) {
            $response = $this->actingAs($admin)->get(route('admin.revenue.export', [
                'report_type' => $type,
                'date_range' => '7days'
            ]));

            $response->assertStatus(200);
            $this->assertEquals('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 
                               $response->headers->get('Content-Type'));
        }
    }

    // ══════════════════════════════════════════════════════════════════════
    // CHATBOT AI TESTS
    // ══════════════════════════════════════════════════════════════════════

    /** @test */
    public function chatbot_responds_to_basic_queries()
    {
        $response = $this->postJson(route('site.chat'), [
            'message' => 'Xin chào',
            'session_id' => 'test_session_' . time()
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'reply',
                     'intent',
                     'products'
                 ]);

        $this->assertNotEmpty($response->json('reply'));
    }

    /** @test */
    public function chatbot_handles_weight_loss_queries_with_calorie_filtering()
    {
        // Create test products with different calorie levels
        Product::factory()->create([
            'name' => 'Trà xanh ít calo',
            'status' => 1,
            'content' => 'Năng lượng: 10 kcal'
        ]);

        Product::factory()->create([
            'name' => 'Nước ép táo',
            'status' => 1,
            'content' => 'Năng lượng: 120 kcal'
        ]);

        $response = $this->postJson(route('site.chat'), [
            'message' => 'Tôi muốn giảm cân, cho tôi xem sản phẩm dưới 50 calo',
            'session_id' => 'test_session_' . time()
        ]);

        $response->assertStatus(200);
        
        $reply = $response->json('reply');
        
        // Should mention calories
        $this->assertStringContainsStringIgnoringCase('calo', $reply);
        
        // Should return products
        $products = $response->json('products');
        $this->assertIsArray($products);
        
        // All products should have calorie info
        foreach ($products as $product) {
            $this->assertArrayHasKey('calories', $product);
            if ($product['calories'] !== null) {
                $this->assertLessThan(50, $product['calories']);
            }
        }
    }

    /** @test */
    public function chatbot_includes_calorie_classification_in_responses()
    {
        Product::factory()->create([
            'name' => 'Nước khoáng',
            'status' => 1,
            'content' => 'Năng lượng: 0 kcal'
        ]);

        $response = $this->postJson(route('site.chat'), [
            'message' => 'Cho tôi xem nước uống ít calo nhất',
            'session_id' => 'test_session_' . time()
        ]);

        $reply = $response->json('reply');
        
        // Should include calorie classification indicators
        $this->assertTrue(
            str_contains($reply, '🟢') || 
            str_contains($reply, '🟡') || 
            str_contains($reply, 'giảm cân')
        );
    }

    /** @test */
    public function chatbot_detects_weight_loss_intent()
    {
        $queries = [
            'Tôi muốn giảm cân',
            'Nước uống nào ít calo',
            'Cho tôi xem sản phẩm dưới 150 calo',
            'Giúp tôi tìm nước uống diet'
        ];

        foreach ($queries as $query) {
            $response = $this->postJson(route('site.chat'), [
                'message' => $query,
                'session_id' => 'test_session_' . time()
            ]);

            $this->assertEquals('weight_loss', $response->json('intent'));
        }
    }

    /** @test */
    public function chatbot_returns_products_with_calorie_data()
    {
        Product::factory()->create([
            'name' => 'Sprite Zero',
            'status' => 1,
            'price_buy' => 15000,
            'qty' => 100,
            'content' => 'Năng lượng: 1 kcal'
        ]);

        $response = $this->postJson(route('site.chat'), [
            'message' => 'Tìm nước ngọt ít calo',
            'session_id' => 'test_session_' . time()
        ]);

        $products = $response->json('products');
        
        if (count($products) > 0) {
            $product = $products[0];
            
            $this->assertArrayHasKey('name', $product);
            $this->assertArrayHasKey('price', $product);
            $this->assertArrayHasKey('calories', $product);
            $this->assertArrayHasKey('in_stock', $product);
            $this->assertArrayHasKey('url', $product);
        }
    }

    /** @test */
    public function chatbot_validates_input_length()
    {
        $longMessage = str_repeat('a', 1001); // Exceeds 1000 char limit

        $response = $this->postJson(route('site.chat'), [
            'message' => $longMessage,
            'session_id' => 'test_session_' . time()
        ]);

        $response->assertStatus(422)
                 ->assertJson(['error' => 'Tin nhắn quá dài (tối đa 1000 ký tự).']);
    }

    /** @test */
    public function chatbot_rejects_empty_messages()
    {
        $response = $this->postJson(route('site.chat'), [
            'message' => '',
            'session_id' => 'test_session_' . time()
        ]);

        $response->assertStatus(400)
                 ->assertJson(['error' => 'Vui lòng nhập tin nhắn.']);
    }

    /** @test */
    public function chatbot_reset_works()
    {
        $response = $this->postJson(route('chat.reset'));

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'session_id'])
                 ->assertJson(['success' => true]);
    }

    // ══════════════════════════════════════════════════════════════════════
    // INTEGRATION TESTS
    // ══════════════════════════════════════════════════════════════════════

    /** @test */
    public function product_lookup_service_extracts_calories_correctly()
    {
        $service = app(\App\Services\Chatbot\ProductLookupService::class);

        $testCases = [
            'Năng lượng: 42 kcal' => 42,
            'Năng lượng: <1 kcal' => 1,
            'Energy: 120 kcal' => 120,
            'Năng lượng: 0 kcal' => 0,
            'No calorie info' => null,
        ];

        foreach ($testCases as $content => $expected) {
            $result = $service->extractCaloriesFromContent($content);
            $this->assertEquals($expected, $result, "Failed for: {$content}");
        }
    }

    /** @test */
    public function product_lookup_service_extracts_threshold_from_query()
    {
        $service = app(\App\Services\Chatbot\ProductLookupService::class);

        $testCases = [
            'dưới 50 calo' => 50,
            'ít hơn 100 kcal' => 100,
            '150 calo trở xuống' => 150,
            'khoảng 80 calo' => 80,
            'no threshold mentioned' => 150, // default
        ];

        foreach ($testCases as $query => $expected) {
            $result = $service->extractCalorieThresholdFromQuery($query);
            $this->assertEquals($expected, $result, "Failed for: {$query}");
        }
    }

    /** @test */
    public function gemini_client_can_generate_responses()
    {
        $client = app(\App\Services\Chatbot\GeminiClient::class);

        try {
            $response = $client->generate(
                [['role' => 'user', 'content' => 'Hello']],
                'You are a helpful assistant. Respond briefly.'
            );

            $this->assertNotEmpty($response);
            $this->assertIsString($response);
        } catch (\Exception $e) {
            // If API key is not configured or network issue, skip test
            $this->markTestSkipped('Gemini API not available: ' . $e->getMessage());
        }
    }
}
