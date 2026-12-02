<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class N8nIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_n8n_ping_requires_secret_and_accepts_valid_secret(): void
    {
        config(['n8n.secret' => 'test-n8n-secret']);

        $this->getJson('/api/n8n/ping')
            ->assertStatus(401)
            ->assertJson(['success' => false]);

        $this->withHeader('X-N8N-Secret', 'test-n8n-secret')
            ->getJson('/api/n8n/ping')
            ->assertOk()
            ->assertJson(['success' => true, 'service' => 'laravel-ecommerce']);
    }

    public function test_n8n_can_read_order_and_subscribe(): void
    {
        config(['n8n.secret' => 'test-n8n-secret']);

        $order = new Order();
        $order->user_id = 1;
        $order->name = 'N8N Test Customer';
        $order->email = 'n8n-test-' . time() . '@example.com';
        $order->phone = '0901234567';
        $order->address = 'Test Address';
        $order->created_by = 1;
        $order->status = Order::STATUS_CHO_XAC_NHAN;
        $order->payment = 'cod';
        $order->save();

        $this->withHeader('X-N8N-Secret', 'test-n8n-secret')
            ->getJson('/api/n8n/orders/' . $order->id)
            ->assertOk()
            ->assertJsonPath('order.id', $order->id)
            ->assertJsonPath('order.status', 0);

        $email = 'n8n-sub-' . time() . '@example.com';
        $this->withHeader('X-N8N-Secret', 'test-n8n-secret')
            ->postJson('/api/n8n/subscribers', ['email' => $email])
            ->assertOk()
            ->assertJson(['success' => true, 'created' => true]);

        $this->assertDatabaseHas('subscribers', ['email' => $email]);
    }

    public function test_webhook_dispatch_posts_event_without_blocking(): void
    {
        config([
            'n8n.enabled' => true,
            'n8n.webhook_url' => 'http://127.0.0.1:5678',
            'n8n.secret' => 'test-n8n-secret',
        ]);
        Http::fake([
            'http://127.0.0.1:5678/webhook/ecommerce/test-event' => Http::response(['accepted' => true], 200),
        ]);

        $sent = app(\App\Services\N8nWebhookService::class)->dispatch('test-event', [
            'order' => ['id' => 123],
        ]);

        $this->assertTrue($sent);
        Http::assertSent(function ($request) {
            return $request->url() === 'http://127.0.0.1:5678/webhook/ecommerce/test-event'
                && $request->hasHeader('X-N8N-Secret', 'test-n8n-secret')
                && $request['event'] === 'test-event';
        });
    }
}
