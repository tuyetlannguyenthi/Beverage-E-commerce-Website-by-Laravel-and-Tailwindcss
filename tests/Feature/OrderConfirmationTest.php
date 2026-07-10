<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\Product;
use App\Models\User;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

class OrderConfirmationTest extends TestCase
{
    /**
     * Test sending email after checkout.
     */
    public function test_order_confirmation_email_is_sent_on_checkout()
    {
        Mail::fake();

        // 1. Get or create user
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'fullname' => 'Test User',
                'username' => 'testuser_' . time(),
                'email' => 'user_' . time() . '@test.com',
                'password' => bcrypt('password'),
                'roles' => 'customer',
                'status' => 1,
                'gender' => 'male',
                'thumbnail' => '',
                'phone' => '0912345678',
                'address' => '123 Test Street',
                'created_by' => 1,
            ]);
        }

        $product = Product::first();
        if (!$product) {
            $product = Product::create([
                'name' => 'Trà sữa trân châu',
                'slug' => 'tra-sua-tran-chau',
                'category_id' => 1,
                'brand_id' => 1,
                'price_buy' => 30000,
                'price_sale' => 25000,
                'qty' => 100,
                'status' => 1,
                'content' => 'Chi tiet san pham',
                'description' => 'Mota',
                'thumbnail' => 'test.jpg',
                'created_by' => 1,
            ]);
        }

        $cartKey = (string)$product->id;
        $cart = [
            $cartKey => [
                'product_id' => $product->id,
                'variant_id' => null,
                'name' => $product->name,
                'variant' => null,
                'price' => (float)($product->price_sale > 0 ? $product->price_sale : $product->price_buy),
                'qty' => 2,
                'thumbnail' => $product->thumbnail ?? 'test.jpg'
            ]
        ];

        // 3. Make post request to checkout route
        $response = $this->withSession([
            'user_site' => [
                'id' => $user->id,
                'fullname' => $user->fullname ?? $user->name ?? 'Test User',
                'email' => $user->email,
            ],
            'cart' => $cart,
            'checkout_selected' => [$cartKey],
        ])->post(route('site.checkout'), [
            'delivery_name' => 'Nguyễn Văn A',
            'delivery_email' => 'test_buyer@gmail.com',
            'delivery_phone' => '0912345678',
            'delivery_address' => '123 Đường ABC, Hà Nội',
            'payment_method' => 'cod'
        ]);

        // 4. Assert order was created and email was sent
        $response->assertRedirect();
        
        // Assert order was saved in database
        $order = Order::where('email', 'test_buyer@gmail.com')->latest()->first();
        $this->assertNotNull($order);

        // Assert mail was sent to test_buyer@gmail.com
        Mail::assertSent(OrderConfirmationMail::class, function ($mail) use ($order) {
            return $mail->hasTo('test_buyer@gmail.com') &&
                   $mail->order->id === $order->id;
        });
    }

    /**
     * Test order confirmation mail content.
     */
    public function test_order_confirmation_mail_content()
    {
        $order = Order::first();
        if (!$order) {
            $user = User::first() ?? User::create([
                'fullname' => 'Test User',
                'username' => 'testuser_' . time(),
                'email' => 'user_test@test.com',
                'password' => bcrypt('password'),
                'roles' => 'customer',
                'status' => 1,
                'gender' => 'male',
                'thumbnail' => '',
                'phone' => '0912345678',
                'address' => '123 Test Street',
                'created_by' => 1,
            ]);
            $order = Order::create([
                'user_id' => $user->id,
                'name' => 'Test Customer',
                'email' => 'customer@test.com',
                'phone' => '0912345678',
                'address' => 'Test Address',
                'payment' => 'cod',
                'status' => 0,
                'created_by' => $user->id,
            ]);
        }

        $mailable = new OrderConfirmationMail($order);

        $mailable->assertSeeInHtml(e($order->name));
        $mailable->assertSeeInHtml('Chi Tiết Đơn Hàng #' . $order->id);
    }
}
