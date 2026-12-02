<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class N8nController extends Controller
{
    public function ping(Request $request)
    {
        if (!$this->isAuthorized($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'success' => true,
            'service' => 'laravel-ecommerce',
            'time' => now()->toIso8601String(),
        ]);
    }

    public function order(Request $request, int $order)
    {
        if (!$this->isAuthorized($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $model = Order::with(['details.product', 'histories'])->find($order);
        if (!$model) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $statusMap = Order::statusMap();
        return response()->json([
            'success' => true,
            'order' => [
                'id' => $model->id,
                'name' => $model->name,
                'email' => $model->email,
                'phone' => $model->phone,
                'address' => $model->address,
                'status' => $model->status,
                'status_label' => $statusMap[$model->status] ?? 'Unknown',
                'payment' => $model->payment,
                'shipping_fee' => $model->shipping_fee,
                'created_at' => $model->created_at?->toIso8601String(),
                'details' => $model->details->map(fn ($detail) => [
                    'product_id' => $detail->product_id,
                    'product_name' => $detail->product->name ?? null,
                    'variant_id' => $detail->variant_id,
                    'quantity' => $detail->qty,
                    'price' => (float) $detail->price,
                    'amount' => (float) $detail->amount,
                ]),
            ],
        ]);
    }

    public function subscribe(Request $request)
    {
        if (!$this->isAuthorized($request)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = strtolower(trim($validated['email']));

        $subscriber = Subscriber::firstOrCreate(['email' => $email]);
        return response()->json([
            'success' => true,
            'created' => $subscriber->wasRecentlyCreated,
            'subscriber' => $subscriber,
        ]);
    }

    private function isAuthorized(Request $request): bool
    {
        $configuredSecret = (string) config('n8n.secret');
        if ($configuredSecret === '') {
            return false;
        }

        $providedSecret = $request->header('X-N8N-Secret');
        if (!$providedSecret && $request->bearerToken()) {
            $providedSecret = $request->bearerToken();
        }

        return hash_equals($configuredSecret, (string) $providedSecret);
    }
}
