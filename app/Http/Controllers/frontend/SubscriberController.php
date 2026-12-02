<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\Voucher;
use App\Mail\WelcomeNewsletterMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SubscriberController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => ['required', 'max:255', new \App\Rules\ValidEmail(false)],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'email.max' => 'Địa chỉ email quá dài.',
        ]);

        $email = trim($request->input('email'));

        // Check if already subscribed
        $existing = Subscriber::where('email', $email)->first();
        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Email này đã đăng ký nhận tin trước đó rồi!'
            ]);
        }

        // Save new subscriber
        $subscriber = Subscriber::create([
            'email' => $email
        ]);

        // Find or create WELCOME10 voucher
        $voucher = Voucher::where('code', 'WELCOME10')->first();
        if (!$voucher) {
            $voucher = new Voucher();
            $voucher->code = 'WELCOME10';
            $voucher->type = 'fixed';
            $voucher->value = 50000;
            $voucher->description = 'Mã giảm giá chào mừng 50.000đ dành cho thành viên mới đăng ký tin khuyến mãi';
            $voucher->minimum_order_amount = 200000;
            $voucher->max_quantity = 9999;
            $voucher->remaining_quantity = 9999;
            $voucher->per_user_limit = 1;
            $voucher->target_customer_type = 'all';
            $voucher->status = 'active';
            $voucher->expires_at = Carbon::now()->addYear();
            $voucher->save();
        }

        // Send email
        try {
            Mail::to($email)->send(new WelcomeNewsletterMail($voucher));
        } catch (\Exception $e) {
            Log::error("Failed to send welcome newsletter email to {$email}: " . $e->getMessage());
        }

        app(\App\Services\N8nWebhookService::class)->dispatch('subscriber-created', [
            'subscriber' => [
                'email' => $email,
                'created_at' => $subscriber->created_at?->toIso8601String(),
            ],
            'voucher' => [
                'code' => $voucher->code,
                'value' => (float) $voucher->value,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký thành công! Vui lòng kiểm tra Gmail để nhận mã giảm giá 50k chào mừng nhé!'
        ]);
    }
}
