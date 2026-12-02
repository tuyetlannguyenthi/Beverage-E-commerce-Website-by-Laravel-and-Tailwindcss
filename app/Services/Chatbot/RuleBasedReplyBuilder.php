<?php

namespace App\Services\Chatbot;

class RuleBasedReplyBuilder
{
    public function build(string $intent, string $context, string $userMessage): ?string
    {
        return match ($intent) {
            IntentRouter::INTENT_POLICY => $this->buildPolicyReply($context),
            IntentRouter::INTENT_PRODUCT => $this->buildProductReply($context),
            IntentRouter::INTENT_ORDER => $this->buildOrderReply($context),
            IntentRouter::INTENT_WEIGHT_LOSS => $this->buildWeightLossReply($context),
            default => null,
        };
    }

    private function buildPolicyReply(string $context): ?string
    {
        if (str_contains($context, 'Không tìm thấy')) {
            return 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!';
        }

        $lines = array_values(array_filter(array_map('trim', preg_split('/\n---\n/u', $context) ?: [])));
        $body = $lines[1] ?? $context;
        $body = preg_replace('/^===.*?===\n/mu', '', $body) ?? $body;
        $body = preg_replace('/^\[Nguồn:.*?\]\n/mu', '', $body) ?? $body;

        return "Dạ, em tóm tắt chính sách cho bạn nhé:\n\n" . trim($body);
    }

    private function buildProductReply(string $context): ?string
    {
        if (str_contains($context, 'Không tìm thấy')) {
            return 'Dạ, hiện tại em chưa có thông tin chính xác về phần này, bạn vui lòng để lại số điện thoại hoặc liên hệ hotline 1900 1234 để nhân viên hỗ trợ mình liền nhé!';
        }

        if (!preg_match('/Sản phẩm: (.+?) \(ID:/u', $context, $nameMatch)) {
            return null;
        }

        $productName = trim($nameMatch[1]);
        $reply = "Dạ, thông tin **{$productName}** bên em như sau:\n\n";

        if (preg_match_all('/- (.+?): Giá gốc (.+?) → Giá sale (.+?) \| (.+)/u', $context, $saleMatches, PREG_SET_ORDER)) {
            foreach ($saleMatches as $m) {
                $stockNote = str_contains($m[4], 'HẾT HÀNG')
                    ? '⚠️ Tạm hết hàng'
                    : $m[4];
                $reply .= "• **{$m[1]}**: {$m[2]} → **{$m[3]}** ({$stockNote})\n";
            }
        } elseif (preg_match_all('/- (.+?): Giá: (.+?) \| (.+)/u', $context, $variantMatches, PREG_SET_ORDER)) {
            foreach ($variantMatches as $m) {
                $stockNote = str_contains($m[3], 'HẾT HÀNG') ? '⚠️ Tạm hết hàng' : $m[3];
                $reply .= "• **{$m[1]}**: **{$m[2]}** ({$stockNote})\n";
            }
        } elseif (preg_match('/Giá: (.+?) \| (.+)/u', $context, $simpleMatch)) {
            $stockNote = str_contains($simpleMatch[2], 'HẾT HÀNG') ? '⚠️ Tạm hết hàng' : $simpleMatch[2];
            $reply .= "• Giá: **{$simpleMatch[1]}** ({$stockNote})\n";
        }

        if (preg_match('/URL: (\S+)/u', $context, $urlMatch)) {
            $reply .= "\nXem chi tiết: [{$productName}]({$urlMatch[1]})";
        }

        if (str_contains($context, 'HẾT HÀNG') && preg_match('/- (.+?): Giá.+?Còn \d+ sp/u', $context, $altMatch)) {
            $reply .= "\n\nBạn có thể tham khảo phiên bản **{$altMatch[1]}** còn hàng ạ!";
        }

        return trim($reply);
    }

    private function buildWeightLossReply(string $context): ?string
    {
        if (str_contains($context, 'Không tìm thấy')) {
            return 'Dạ, hiện tại em chưa tìm thấy sản phẩm phù hợp với nhu cầu giảm cân. Bạn có thể cho em biết mức calo hoặc loại đồ uống bạn muốn để em gợi ý thêm nhé!';
        }

        if (preg_match_all('/Sản phẩm: (.+?) \(ID:/u', $context, $matches)) {
            $products = array_slice(array_unique($matches[1]), 0, 3);
            $list = implode(', ', array_map(fn ($name) => "**{$name}**", $products));
            return "Dạ, em thấy một số lựa chọn phù hợp cho mục tiêu giảm cân với mức calo phù hợp, gồm {$list}. Bạn có thể xem chi tiết và giá ở danh sách sản phẩm bên dưới ạ!";
        }

        return 'Dạ, em có một số gợi ý phù hợp cho mục tiêu giảm cân với mức calo phù hợp. Bạn xem danh sách sản phẩm bên dưới để chọn loại phù hợp nhất nhé!';
    }

    private function buildOrderReply(string $context): ?string
    {
        if (str_contains($context, 'CHƯA đăng nhập')) {
            return 'Dạ, để tra cứu đơn hàng cá nhân, bạn vui lòng **đăng nhập** tài khoản rồi hỏi lại mã đơn (ví dụ: #123) nhé!';
        }

        if (str_contains($context, 'Không tìm thấy đơn')) {
            return 'Dạ, em không tìm thấy đơn hàng này trong tài khoản của bạn. Bạn kiểm tra lại mã đơn giúp em nhé!';
        }

        if (str_contains($context, 'chưa cung cấp mã đơn')) {
            return 'Dạ, bạn vui lòng cung cấp **mã đơn hàng** (ví dụ: #123 hoặc #HD123) để em tra cứu giúp bạn nhé!';
        }

        if (preg_match('/Mã đơn: #(\d+)/u', $context, $idMatch)
            && preg_match('/Trạng thái: (.+)/u', $context, $statusMatch)) {
            return "Dạ, đơn hàng **#{$idMatch[1]}** của bạn đang ở trạng thái: **{$statusMatch[1]}**. Bạn vào mục Đơn hàng của tôi để xem chi tiết nhé!";
        }

        return null;
    }
}
