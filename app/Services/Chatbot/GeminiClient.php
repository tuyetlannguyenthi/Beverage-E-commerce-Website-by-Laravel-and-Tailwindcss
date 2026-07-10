<?php

namespace App\Services\Chatbot;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    public function generate(array $messages, string $systemPrompt): string
    {
        $apiKey = config('chatbot.gemini.api_key');
        if (empty($apiKey)) {
            throw new \RuntimeException('Chưa cấu hình GEMINI_API_KEY trong file .env');
        }

        $models = array_unique(array_filter([
            config('chatbot.gemini.model'),
            config('chatbot.gemini.fallback_model'),
        ]));

        $lastError = null;

        foreach ($models as $model) {
            try {
                return $this->callModel($model, $apiKey, $messages, $systemPrompt);
            } catch (\Throwable $e) {
                $lastError = $e;
                Log::warning("Gemini model {$model} failed: " . $e->getMessage());
            }
        }

        throw $lastError ?? new \RuntimeException('Không thể kết nối Gemini API');
    }

    private function callModel(string $model, string $apiKey, array $messages, string $systemPrompt): string
    {
        $baseUrl = rtrim(config('chatbot.gemini.base_url'), '/');
        $url = "{$baseUrl}/models/{$model}:generateContent?key={$apiKey}";

        $contents = [];
        foreach ($messages as $message) {
            $role = $message['role'] === 'assistant' ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $message['content']]],
            ];
        }

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => config('chatbot.gemini.temperature', 0.4),
                'maxOutputTokens' => config('chatbot.gemini.max_output_tokens', 1200),
            ],
        ];

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->timeout(45)
            ->post($url, $payload);

        $json = $response->json();

        if ($response->failed()) {
            $message = $json['error']['message'] ?? $response->body();
            throw new \RuntimeException($message);
        }

        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (!$text) {
            throw new \RuntimeException('AI không trả về nội dung hợp lệ');
        }

        return trim($text);
    }
}
