<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Services\Chatbot\ChatbotService;
use App\Services\Chatbot\ConversationMemory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function __construct(
        private ChatbotService $chatbot,
        private ConversationMemory $memory,
    ) {
    }

    public function index()
    {
        return view('frontend.chat');
    }

    public function handleChat(Request $request)
    {
        $userMessage = trim((string) $request->input('message', ''));

        if ($userMessage === '') {
            return response()->json(['error' => 'Vui lòng nhập tin nhắn.'], 400);
        }

        if (mb_strlen($userMessage) > 1000) {
            return response()->json(['error' => 'Tin nhắn quá dài (tối đa 1000 ký tự).'], 422);
        }

        $user = session()->get('user_site');
        $userId = $user['id'] ?? null;
        $sessionId = $request->input('session_id') ?: session()->getId();

        try {
            $result = $this->chatbot->handle($userMessage, $userId, $sessionId);

            app(\App\Services\N8nWebhookService::class)->dispatch('chat-message', [
                'chat' => [
                    'session_id' => $sessionId,
                    'user_id' => $userId,
                    'message' => $userMessage,
                    'intent' => $result['intent'] ?? null,
                    'reply' => $result['reply'] ?? null,
                ],
            ]);

            return response()->json([
                'reply' => $result['reply'],
                'intent' => $result['intent'],
                'products' => $result['products'] ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('ChatbotController: ' . $e->getMessage());

            $message = config('app.debug')
                ? $e->getMessage()
                : 'Hệ thống AI đang bận, bạn vui lòng thử lại sau vài giây nhé!';

            return response()->json(['error' => $message], 500);
        }
    }

    public function resetChat(Request $request)
    {
        $this->memory->clear();

        return response()->json([
            'success' => true,
            'session_id' => Str::uuid()->toString(),
        ]);
    }
}
