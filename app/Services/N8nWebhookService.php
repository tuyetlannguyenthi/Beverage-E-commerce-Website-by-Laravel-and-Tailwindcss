<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8nWebhookService
{
    public function dispatch(string $event, array $payload): bool
    {
        if (!config('n8n.enabled')) {
            return false;
        }

        $url = config('n8n.webhook_url');
        if (!$url) {
            return false;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'X-N8N-Secret' => (string) config('n8n.secret'),
                    'Accept' => 'application/json',
                ])
                ->post($url . '/webhook/ecommerce/' . $event, array_merge([
                    'event' => $event,
                    'source' => 'laravel-ecommerce',
                    'occurred_at' => now()->toIso8601String(),
                ], $payload));

            if (!$response->successful()) {
                Log::warning("n8n webhook '{$event}' failed", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning("n8n webhook '{$event}' could not be reached", [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
