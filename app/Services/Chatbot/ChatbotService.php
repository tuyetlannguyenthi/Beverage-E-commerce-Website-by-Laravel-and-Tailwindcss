<?php

namespace App\Services\Chatbot;

use App\Models\ChatHistory;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    public function __construct(
        private IntentRouter $intentRouter,
        private PolicyRagService $policyRag,
        private ProductLookupService $productLookup,
        private OrderTrackingService $orderTracking,
        private GeminiClient $gemini,
        private ConversationMemory $memory,
        private RuleBasedReplyBuilder $fallbackBuilder,
    ) {
    }

    public function handle(string $userMessage, ?int $userId = null, ?string $sessionId = null): array
    {
        $intent       = $this->intentRouter->detect($userMessage);
        $contextBlocks = [];
        $productCards  = [];

        switch ($intent) {
            case IntentRouter::INTENT_ORDER:
                $orderResult     = $this->orderTracking->track($userMessage, $userId);
                $contextBlocks[] = $orderResult['context'];
                break;

            // ── Lớp 2 RAG: Lọc calo chính xác cho intent giảm cân ──────────
            case IntentRouter::INTENT_WEIGHT_LOSS:
                $weightLossResult = $this->productLookup->buildWeightLossContext($userMessage);
                $contextBlocks[]  = $weightLossResult['context'];
                $productCards     = $weightLossResult['products'] ?? [];
                break;

            case IntentRouter::INTENT_PRODUCT:
                $productResult = $this->productLookup->buildContext($userMessage);
                if ($productResult['context'] !== '') {
                    $contextBlocks[] = $productResult['context'];
                }
                $productCards = $productResult['products'] ?? [];
                if (empty($contextBlocks)) {
                    $contextBlocks[] = "=== SẢN PHẨM ===\nKhông tìm thấy sản phẩm khớp trong cơ sở dữ liệu.";
                }
                break;

            case IntentRouter::INTENT_POLICY:
                $policyContext = $this->policyRag->buildContext($userMessage);
                if ($policyContext !== '') {
                    $contextBlocks[] = $policyContext;
                } else {
                    $contextBlocks[] = "=== FAQ ===\nKhông tìm thấy đoạn chính sách phù hợp trong Vector DB.";
                }
                break;

            default:
                $policyContext = $this->policyRag->buildContext($userMessage);
                if ($policyContext !== '') {
                    $contextBlocks[] = $policyContext;
                    $intent = IntentRouter::INTENT_POLICY;
                } else {
                    $productResult = $this->productLookup->buildContext($userMessage);
                    if ($productResult['context'] !== '') {
                        $contextBlocks[] = $productResult['context'];
                        $productCards    = $productResult['products'] ?? [];
                        $intent          = IntentRouter::INTENT_PRODUCT;
                    }
                }
                break;
        }

        $contextText  = implode("\n\n", $contextBlocks);
        $systemPrompt = $this->buildSystemPrompt($contextText, $intent);

        $history   = $this->memory->getMessagesForApi();
        $history[] = ['role' => 'user', 'content' => $userMessage];

        try {
            $reply = $this->gemini->generate($history, $systemPrompt);
        } catch (\Throwable $e) {
            Log::warning('ChatbotService Gemini fallback: ' . $e->getMessage());
            $reply = $this->fallbackBuilder->build($intent, $contextText, $userMessage);

            if (!$reply) {
                $reply = $this->buildFallbackReply($intent);
            }
        }

        $this->memory->append('user', $userMessage);
        $this->memory->append('assistant', $reply);

        try {
            ChatHistory::create([
                'user_message' => $userMessage,
                'bot_response' => $reply,
                'user_id'      => $userId,
                'session_id'   => $sessionId,
                'intent'       => $intent,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Chat history save failed: ' . $e->getMessage());
        }

        return [
            'reply'    => $reply,
            'intent'   => $intent,
            'products' => $this->formatProductCards($productCards),
        ];
    }

    private function buildFallbackReply(string $intent): string
    {
        return match ($intent) {
            IntentRouter::INTENT_WEIGHT_LOSS => 'Dạ, em đang không thể kết nối AI lúc này, nhưng em vẫn có thể gợi ý sản phẩm phù hợp cho nhu cầu giảm cân. Bạn xem danh sách sản phẩm bên dưới hoặc hỏi lại sau nhé!',
            IntentRouter::INTENT_PRODUCT => 'Dạ, em đang không thể kết nối AI lúc này. Bạn có thể cho em tên sản phẩm hoặc nhu cầu để em tìm giúp nhé!',
            IntentRouter::INTENT_POLICY => 'Dạ, em đang không thể kết nối AI lúc này. Bạn có thể xem chính sách ở phần thông tin hoặc liên hệ hotline 1900 1234 để được hỗ trợ nhé!',
            IntentRouter::INTENT_ORDER => 'Dạ, em đang không thể kết nối AI lúc này. Bạn có thể cung cấp mã đơn hàng hoặc đăng nhập để em tra cứu giúp nhé!',
            default => 'Dạ, em là trợ lý mua sắm của LanShop. Bạn cần em tư vấn sản phẩm, chính sách giao hàng/đổi trả, hay tra cứu đơn hàng ạ?',
        };
    }

    private function buildSystemPrompt(string $context, string $intent): string
    {
        $shop    = config('chatbot.shop.name', 'LanShop');
        $hotline = config('chatbot.shop.hotline', '1900 1234');

        return <<<PROMPT
Bạn là {$shop} Assistant – trợ lý AI tư vấn nước giải khát 24/7 của {$shop}.
Bạn cũng là chuyên gia dinh dưỡng tư vấn nước uống.

Ý định phát hiện: {$intent}

═══════════════════════════════════════════════════════════
QUY CHUẨN DINH DƯỠNG – PHÂN LOẠI CÂN NẶNG (BẮT BUỘC ÁP DỤNG)
═══════════════════════════════════════════════════════════
Dữ liệu sản phẩm sẽ có trường "Calo" (kcal). Hãy áp dụng quy tắc sau:

🟢 Calo < 50 kcal   → Nhóm "Giảm cân cấp tốc / Rất ít calo"
   (Cực kỳ phù hợp cho người ăn kiêng nghiêm ngặt, keto, low-carb)

🟡 Calo 50–150 kcal → Nhóm "Giảm cân an toàn / Duy trì vóc dáng"
   (Phù hợp uống hàng ngày, không lo tăng cân)

🔴 Calo > 150 kcal  → Nhóm "Năng lượng cao"
   (Không khuyến khích cho người đang muốn giảm cân)

Khi khách hàng muốn giảm cân, hãy ƯU TIÊN gợi ý sản phẩm có calo < 150 kcal.
Luôn đề cập mức calo cụ thể khi giới thiệu sản phẩm.
═══════════════════════════════════════════════════════════

QUY TẮC NGHIÊM NGẶT (BẮT BUỘC TUÂN THỦ):
1. CHỈ trả lời dựa trên DỮ LIỆU NGỮ CẢNH bên dưới. TUYỆT ĐỐI không tự bịa giá, tồn kho, trạng thái đơn hàng.
2. Khi khách hỏi giá: liệt kê RÕ từng biến thể (phân loại + dung tích) với giá riêng, không gộp chung một mức giá.
3. Nếu biến thể có stock=0 hoặc HẾT HÀNG: báo tạm hết hàng và gợi ý biến thể/sản phẩm khác CÒN HÀNG trong dữ liệu (nếu có).
4. Nếu dữ liệu ngữ cảnh KHÔNG có câu trả lời: trả lời CHÍNH XÁC mẫu sau:
   "Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline {$hotline} để nhân viên hỗ trợ mình liền nhé!"
5. Từ chối lịch sự câu hỏi ngoài chủ đề mua sắm/đồ uống (thời tiết, chính trị...) và hướng khách quay lại tư vấn sản phẩm.
6. Xưng "em", gọi khách "bạn". Giọng thân thiện, tươi mát, ngắn gọn (3–8 câu).
7. Khi nhắc sản phẩm có URL trong dữ liệu, thêm link markdown [Tên sản phẩm](URL).
8. Tra cứu đơn hàng: nếu khách chưa đăng nhập, hướng dẫn đăng nhập trước khi tra cứu.
9. KHI TƯ VẤN GIẢM CÂN: Luôn nêu rõ số calo của từng sản phẩm và nhóm phân loại (🟢/🟡/🔴).

DỮ LIỆU NGỮ CẢNH:
{$context}
PROMPT;
    }

    private function formatProductCards(array $products): array
    {
        return array_map(function ($p) {
            $price = $p['has_variants']
                ? ($p['variants'][0]['price_sale'] > 0
                    ? $p['variants'][0]['price_sale_formatted']
                    : $p['variants'][0]['price_buy_formatted'])
                : ($p['price_sale'] > 0 ? $p['price_sale_formatted'] : $p['price_buy_formatted']);

            return [
                'name'     => $p['name'],
                'url'      => $p['url'],
                'thumbnail' => $p['thumbnail'],
                'price'    => $price,
                'calories' => $p['calories'] ?? null,
                'in_stock' => collect($p['variants'] ?: [['in_stock' => $p['in_stock']]])->contains(fn ($v) => ($v['in_stock'] ?? $p['in_stock'] ?? false)),
            ];
        }, $products);
    }
}
