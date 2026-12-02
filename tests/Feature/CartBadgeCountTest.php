<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartBadgeCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_badge_counts_distinct_items_not_total_quantity(): void
    {
        $product = Product::factory()->create();

        $response = $this->postJson(route('site.addcart', ['id' => $product->id]), [
            'quantity' => 2,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('cart_count', 1);
    }
}
