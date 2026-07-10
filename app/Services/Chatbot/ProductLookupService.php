<?php

namespace App\Services\Chatbot;

use App\Models\Product;

class ProductLookupService
{
    // ─── Tìm kiếm theo từ khoá (semantic search) ─────────────────────────────

    public function search(string $query, int $limit = 3): array
    {
        $keywords = $this->extractKeywords($query);

        $productsQuery = Product::query()
            ->where('status', 1)
            ->with(['variants' => fn ($q) => $q->where('status', 1)]);

        if (!empty($keywords)) {
            $productsQuery->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('name', 'like', '%' . $keyword . '%');
                }
            });
        }

        $products = $productsQuery->limit($limit)->get();

        if ($products->isEmpty() && !empty($keywords)) {
            $products = Product::where('status', 1)
                ->with(['variants' => fn ($q) => $q->where('status', 1)])
                ->where('name', 'like', '%' . $keywords[0] . '%')
                ->limit($limit)
                ->get();
        }

        return $products->map(fn (Product $p) => $this->formatProduct($p))->values()->all();
    }

    public function buildContext(string $query): array
    {
        $products = $this->search($query, 3);

        if (empty($products)) {
            return ['context' => '', 'products' => []];
        }

        $lines = ["=== DỮ LIỆU SẢN PHẨM (SQL REALTIME) ==="];
        foreach ($products as $product) {
            $lines[] = "Sản phẩm: {$product['name']} (ID: {$product['id']})";
            $lines[] = "URL: {$product['url']}";
            if ($product['calories'] !== null) {
                $lines[] = "Calo: {$product['calories']} kcal";
            }
            if ($product['has_variants']) {
                $lines[] = 'Biến thể:';
                foreach ($product['variants'] as $variant) {
                    $priceText = $variant['price_sale'] > 0
                        ? "Giá gốc {$variant['price_buy_formatted']} → Giá sale {$variant['price_sale_formatted']}"
                        : "Giá: {$variant['price_buy_formatted']}";
                    $stockText = $variant['qty'] > 0 ? "Còn {$variant['qty']} sp" : 'HẾT HÀNG (stock=0)';
                    $lines[] = "  - {$variant['label']}: {$priceText} | {$stockText}";
                }
            } else {
                $price = $product['price_sale'] > 0 ? $product['price_sale_formatted'] : $product['price_buy_formatted'];
                $stock = $product['qty'] > 0 ? "Còn {$product['qty']} sp" : 'HẾT HÀNG (stock=0)';
                $lines[] = "  Giá: {$price} | {$stock}";
            }
            $lines[] = '---';
        }

        return [
            'context'  => implode("\n", $lines),
            'products' => $products,
        ];
    }

    // ─── Lớp 2: Lọc theo Calo (Metadata Filtering) ───────────────────────────

    /**
     * Parse số calo từ trường content của sản phẩm.
     * Hỗ trợ các định dạng:
     *   "Năng lượng: 42 kcal"
     *   "Năng lượng: <1 kcal"
     *   "Energy: 45 kcal"
     */
    public function extractCaloriesFromContent(?string $content): ?int
    {
        if (empty($content)) {
            return null;
        }

        // Ưu tiên tìm pattern trong section Giá trị dinh dưỡng (📊)
        // Định dạng: "Năng lượng: 42 kcal" hoặc "Năng lượng: <1 kcal"
        $patterns = [
            '/năng\s*lượng\s*:\s*<?(\d+(?:[.,]\d+)?)\s*kcal/ui',
            '/energy\s*:\s*<?(\d+(?:[.,]\d+)?)\s*kcal/ui',
            '/năng\s*lượng\s*:\s*<?(\d+(?:[.,]\d+)?)\s*cal(?!orie)/ui',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $content, $matches)) {
                return (int) str_replace(',', '.', $matches[1]);
            }
        }

        return null;
    }

    /**
     * Trích xuất ngưỡng calo từ tin nhắn của user.
     * Ví dụ: "dưới 50 calo" → 50, "ít hơn 150 kcal" → 150
     * Fallback: 150 (nhóm giảm cân an toàn)
     */
    public function extractCalorieThresholdFromQuery(string $query): int
    {
        $text = mb_strtolower($query);

        // "dưới X calo/kcal" hoặc "dưới Xcal"
        if (preg_match('/(dưới|duoi|dui|under|ít\s*hơn|it\s*hon|<)\s*(\d+)\s*(calo|kcal|cal)/ui', $text, $m)) {
            return (int) $m[2];
        }

        // "X calo trở xuống / trở lại"
        if (preg_match('/(\d+)\s*(calo|kcal|cal)\s*(trở\s*xuống|tro\s*xuong|trở\s*lại|tro\s*lai|hoặc\s*ít\s*hơn)/ui', $text, $m)) {
            return (int) $m[1];
        }

        // "khoảng X calo" / "dưới Xcal" không có dấu cách
        if (preg_match('/\b(\d+)\s*(calo|kcal|cal)\b/ui', $text, $m)) {
            return (int) $m[1];
        }

        // Mặc định: dưới 150 kcal (nhóm giảm cân an toàn)
        return 150;
    }

    /**
     * Lọc sản phẩm theo ngưỡng calo, đọc calo từ trường content.
     * Lớp 2 của kiến trúc RAG: thay thế tìm kiếm ngữ nghĩa bằng filter chính xác.
     *
     * @param int $maxCalories Ngưỡng calo tối đa (exclusive)
     * @param int $limit       Số sản phẩm trả về
     */
    public function searchByCalories(int $maxCalories, int $limit = 5): array
    {
        // Load tất cả sản phẩm active cùng variants
        $allProducts = Product::where('status', 1)
            ->with(['variants' => fn ($q) => $q->where('status', 1)])
            ->get();

        $result = [];

        foreach ($allProducts as $product) {
            $calories = $this->extractCaloriesFromContent($product->content);

            if ($calories !== null && $calories < $maxCalories) {
                $formatted          = $this->formatProduct($product);
                $formatted['calories'] = $calories; // override với giá trị đã parse
                $result[]           = $formatted;
            }
        }

        // Sắp xếp tăng dần theo calo (ít calo nhất lên đầu)
        usort($result, fn ($a, $b) => ($a['calories'] ?? 999) <=> ($b['calories'] ?? 999));

        return array_slice($result, 0, $limit);
    }

    /**
     * Build context cho intent weight_loss – kết hợp lọc calo + giải thích nhóm dinh dưỡng.
     */
    public function buildWeightLossContext(string $query): array
    {
        $threshold = $this->extractCalorieThresholdFromQuery($query);
        $products  = $this->searchByCalories($threshold, 5);

        if (empty($products)) {
            // Nếu không tìm thấy với ngưỡng đó, thử lại với 150
            $threshold = 150;
            $products  = $this->searchByCalories($threshold, 5);
        }

        if (empty($products)) {
            return [
                'context'   => "=== KẾT QUẢ LỌC CÂN NẶNG ===\nKhông tìm thấy sản phẩm có calo dưới {$threshold} kcal trong hệ thống.",
                'products'  => [],
                'threshold' => $threshold,
            ];
        }

        $lines   = ["=== SẢN PHẨM PHÂN LOẠI THEO CALO (Lọc: < {$threshold} kcal) ==="];
        $lines[] = "Phân loại calo:";
        $lines[] = "  • < 50 kcal  → Giảm cân cấp tốc / Rất ít calo (Cực kỳ phù hợp ăn kiêng nghiêm ngặt)";
        $lines[] = "  • 50-150 kcal → Giảm cân an toàn / Duy trì vóc dáng (Phù hợp uống hàng ngày)";
        $lines[] = "  • > 150 kcal → Năng lượng cao (Không khuyến khích người giảm cân)";
        $lines[] = "";
        $lines[] = "Danh sách sản phẩm phù hợp (sắp xếp ít calo nhất lên đầu):";

        foreach ($products as $product) {
            $cal = $product['calories'];
            if ($cal < 50) {
                $group = "🟢 Giảm cân cấp tốc";
            } elseif ($cal <= 150) {
                $group = "🟡 Giảm cân an toàn";
            } else {
                $group = "🔴 Năng lượng cao";
            }

            $lines[] = "";
            $lines[] = "Sản phẩm: {$product['name']} (ID: {$product['id']})";
            $lines[] = "URL: {$product['url']}";
            $lines[] = "Calo: {$cal} kcal → {$group}";

            if ($product['has_variants']) {
                $lines[] = 'Biến thể:';
                foreach ($product['variants'] as $variant) {
                    $priceText = $variant['price_sale'] > 0
                        ? "Giá sale {$variant['price_sale_formatted']}"
                        : "Giá: {$variant['price_buy_formatted']}";
                    $stockText = $variant['qty'] > 0 ? "Còn hàng" : 'Hết hàng';
                    $lines[] = "  - {$variant['label']}: {$priceText} | {$stockText}";
                }
            } else {
                $price = $product['price_sale'] > 0 ? $product['price_sale_formatted'] : $product['price_buy_formatted'];
                $stock = $product['qty'] > 0 ? "Còn hàng" : 'Hết hàng';
                $lines[] = "  Giá: {$price} | {$stock}";
            }
            $lines[] = '---';
        }

        return [
            'context'   => implode("\n", $lines),
            'products'  => $products,
            'threshold' => $threshold,
        ];
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function formatProduct(Product $product): array
    {
        $url      = route('site.product.detail', ['slug' => $product->slug]);
        $variants = $product->variants->map(function ($v) {
            $buy   = (float) $v->price_buy;
            $sale  = (float) ($v->price_sale ?? 0);
            $parts = array_filter([$v->type, $v->volume]);

            return [
                'id'                   => $v->id,
                'label'                => !empty($parts) ? implode(' ', $parts) : ($v->name ?: "Biến thể #{$v->id}"),
                'type'                 => $v->type,
                'volume'               => $v->volume,
                'price_buy'            => $buy,
                'price_sale'           => $sale,
                'price_buy_formatted'  => $this->formatMoney($buy),
                'price_sale_formatted' => $this->formatMoney($sale),
                'qty'                  => (int) $v->qty,
                'in_stock'             => (int) $v->qty > 0,
            ];
        })->values()->all();

        $buy  = (float) $product->price_buy;
        $sale = (float) ($product->price_sale ?? 0);

        return [
            'id'                   => $product->id,
            'name'                 => $product->name,
            'slug'                 => $product->slug,
            'url'                  => $url,
            'thumbnail'            => asset('images/product/' . ($product->thumbnail ?: 'default.png')),
            'has_variants'         => count($variants) > 0,
            'variants'             => $variants,
            'qty'                  => (int) $product->qty,
            'price_buy'            => $buy,
            'price_sale'           => $sale,
            'price_buy_formatted'  => $this->formatMoney($buy),
            'price_sale_formatted' => $this->formatMoney($sale),
            'in_stock'             => (int) $product->qty > 0,
            // Calories parse từ content (null nếu không tìm thấy trong mô tả)
            'calories'             => $this->extractCaloriesFromContent($product->content),
        ];
    }

    private function extractKeywords(string $query): array
    {
        $text  = mb_strtolower($query);
        $text  = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text) ?? $text;
        $parts = preg_split('/\s+/u', trim($text)) ?: [];

        $stopWords = [
            'giá', 'gia', 'bao', 'nhiêu', 'nhieu', 'có', 'co', 'không', 'khong',
            'mua', 'tìm', 'tim', 'cho', 'mình', 'minh', 'tôi', 'toi', 'shop',
            'em', 'ạ', 'a', 'những', 'nhung', 'loại', 'loai', 'dung', 'tích', 'tich',
            'ml', 'lon', 'chai', 'thùng', 'thung', 'nào', 'nao', 'gì', 'gi', 'về', 've',
            'của', 'cua', 'bên', 'ben', 'hàng', 'hang', 'sản', 'san', 'phẩm', 'pham',
        ];

        $keywords = array_values(array_filter($parts, fn ($w) => mb_strlen($w) > 2 && !in_array($w, $stopWords, true)));

        return array_slice(array_unique($keywords), 0, 5);
    }

    private function formatMoney(float $amount): string
    {
        return '₫' . number_format($amount, 0, ',', '.');
    }
}
