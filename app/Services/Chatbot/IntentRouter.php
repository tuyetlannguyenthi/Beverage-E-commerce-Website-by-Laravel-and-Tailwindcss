<?php

namespace App\Services\Chatbot;

class IntentRouter
{
    public const INTENT_ORDER      = 'order';
    public const INTENT_PRODUCT    = 'product';
    public const INTENT_POLICY     = 'policy';
    public const INTENT_GENERAL    = 'general';
    public const INTENT_WEIGHT_LOSS = 'weight_loss';

    public function detect(string $message): string
    {
        $text = mb_strtolower(trim($message));

        if ($this->matchesOrderIntent($text)) {
            return self::INTENT_ORDER;
        }

        // Weight-loss intent được kiểm tra TRƯỚC product intent
        // để đảm bảo lọc theo calo chính xác thay vì tìm kiếm từ khóa thông thường
        if ($this->matchesWeightLossIntent($text)) {
            return self::INTENT_WEIGHT_LOSS;
        }

        if ($this->matchesProductIntent($text)) {
            return self::INTENT_PRODUCT;
        }

        if ($this->matchesPolicyIntent($text)) {
            return self::INTENT_POLICY;
        }

        return self::INTENT_GENERAL;
    }

    private function matchesOrderIntent(string $text): bool
    {
        $patterns = [
            '/\b(?:đơn|don)\s*(?:hàng|hang)?\s*#?\s*(?:hd)?\s*\d+/u',
            '/#?\s*hd\s*\d+/u',
            '/\b(?:mã|ma)\s*(?:đơn|don)\b/u',
            '/\b(?:tra\s*cứu|trac\s*cuu)\s*(?:đơn|don)/u',
            '/\b(?:giao|ship)\s*(?:tới|den|đến)\s*đâu/u',
            '/\b(?:tình\s*trạng|trang\s*thai)\s*(?:đơn|don)/u',
            '/\b(?:đơn|don)\s*(?:của|cua)\s*(?:tôi|toi|mình|minh)/u',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }

    private function matchesProductIntent(string $text): bool
    {
        $keywords = [
            'giá', 'gia', 'bao nhiêu', 'bao nhieu', 'dung tích', 'dung tich',
            'ml', 'lon', 'chai', 'thùng', 'thung', 'loại', 'loai', 'phân loại',
            'variant', 'còn hàng', 'con hang', 'hết hàng', 'het hang', 'tồn kho',
            'ton kho', 'sprite', 'coca', 'pepsi', 'sting', 'revive', 'aquafina',
            'tìm', 'tim', 'mua', 'gợi ý', 'goi y', 'sản phẩm', 'san pham',
            'nước', 'nuoc', 'đồ uống', 'do uong', 'kho', 'stock',
        ];

        foreach ($keywords as $keyword) {
            if (mb_strpos($text, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    private function matchesPolicyIntent(string $text): bool
    {
        $keywords = [
            'chính sách', 'chinh sach', 'đổi trả', 'doi tra', 'hoàn tiền', 'hoan tien',
            'bảo hành', 'bao hanh', 'ship cod', 'cod', 'miễn phí ship', 'mien phi ship',
            'vận chuyển', 'van chuyen', 'giao hàng', 'giao hang', 'thanh toán', 'thanh toan',
            'hotline', 'shop ở đâu', 'shop o dau', 'địa chỉ', 'dia chi', 'liên hệ', 'lien he',
            'hướng dẫn mua', 'huong dan mua', 'quy trình', 'quy trinh', 'cọc vỏ', 'coc vo',
        ];

        foreach ($keywords as $keyword) {
            if (mb_strpos($text, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    private function matchesWeightLossIntent(string $text): bool
    {
        // Từ khóa trực tiếp về giảm cân / ăn kiêng
        $keywords = [
            'giảm cân', 'giam can', 'ăn kiêng', 'an kien', 'diet',
            'ít calo', 'it calo', 'calo thấp', 'calo thap', 'ít năng lượng',
            'it nang luong', 'low calorie', 'ít kcal', 'it kcal',
            'duy trì vóc dáng', 'duy tri voc dang', 'kiểm soát cân nặng',
            'kiem soat can nang', 'cân nặng', 'can nang', 'vóc dáng', 'voc dang',
            'không béo', 'khong beo', 'healthy', 'lành mạnh', 'lanh manh',
            'detox', 'thanh lọc', 'thanh loc',
        ];

        foreach ($keywords as $keyword) {
            if (mb_strpos($text, $keyword) !== false) {
                return true;
            }
        }

        // Regex nhận dạng "dưới X calo/kcal" hoặc "<X calo"
        $patterns = [
            '/dưới\s*\d+\s*(calo|kcal|cal)/ui',
            '/duoi\s*\d+\s*(calo|kcal|cal)/ui',
            '/\b(calo|kcal)\s*(thấp|thap|dưới|duoi|ít|it|nhỏ|nho)/ui',
            '/\bunder\s*\d+\s*(calori|kcal|cal)/ui',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }
}
