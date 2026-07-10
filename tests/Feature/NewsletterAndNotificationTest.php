<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Subscriber;
use App\Models\Voucher;
use App\Mail\WelcomeNewsletterMail;
use App\Mail\OrderStatusChangedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class NewsletterAndNotificationTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Test newsletter subscription.
     */
    public function test_newsletter_subscription_sends_email_and_saves_db()
    {
        Mail::fake();

        $testEmail = 'new_subscriber_' . time() . '@example.com';

        // 1. Post to /subscribe
        $response = $this->postJson(route('site.subscribe'), [
            'email' => $testEmail,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        // 2. Check DB
        $this->assertDatabaseHas('subscribers', [
            'email' => $testEmail
        ]);

        // 3. Check Voucher WELCOME10 exists
        $this->assertDatabaseHas('vouchers', [
            'code' => 'WELCOME10',
            'status' => 'active'
        ]);

        // 4. Check email sent
        Mail::assertSent(WelcomeNewsletterMail::class, function ($mail) use ($testEmail) {
            return $mail->hasTo($testEmail) && 
                   $mail->voucher->code === 'WELCOME10' &&
                   $mail->voucher->value == 50000;
        });

        // 5. Test duplicate subscription
        $duplicateResponse = $this->postJson(route('site.subscribe'), [
            'email' => $testEmail,
        ]);

        $duplicateResponse->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Email này đã đăng ký nhận tin trước đó rồi!'
            ]);
    }

    /**
     * Test sending email when admin changes order status.
     */
    public function test_admin_changes_order_status_triggers_email()
    {
        Mail::fake();

        // 1. Setup mock order
        $order = new Order();
        $order->id = 999123; // custom test ID
        $order->user_id = 1;
        $order->name = 'Subscriber Buyer';
        $order->email = 'buyer_status_test@example.com';
        $order->phone = '0901234567';
        $order->address = '123 Test Street';
        $order->status = 0; // Chờ xác nhận
        $order->payment = 'cod';
        $order->created_by = 1;
        $order->save();

        // 2. Mock Admin User login
        $admin = User::where('roles', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'username' => 'testadmin_' . time(),
                'fullname' => 'Test Admin',
                'email' => 'admin_test_' . time() . '@test.com',
                'password' => bcrypt('password'),
                'roles' => 'admin',
                'status' => 1,
                'gender' => 'male',
                'thumbnail' => '',
                'phone' => '0901234567',
                'address' => 'Test Admin Address',
                'created_by' => 1,
            ]);
        }
        $this->actingAs($admin);

        // 3. Put request to change status from 0 -> 1 (Chờ xác nhận -> Đã xác nhận)
        $response = $this->postJson(route('admin.order.changeStatus', ['order' => $order->id]), [
            'status' => 1,
            'reason' => 'Đã xác minh thông tin đơn hàng'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        // 4. Assert status updated in DB
        $this->assertDatabaseHas('order', [
            'id' => $order->id,
            'status' => 1
        ]);

        // 5. Assert status change email was sent
        Mail::assertSent(OrderStatusChangedMail::class, function ($mail) use ($order) {
            return $mail->hasTo($order->email) &&
                   $mail->statusLabel === 'Đã xác nhận' &&
                   $mail->statusNote === 'Đã xác minh thông tin đơn hàng';
        });

        // Clean up test order
        DB::table('orderdetail')->where('order_id', $order->id)->delete();
        DB::table('order')->where('id', $order->id)->delete();
    }
}
