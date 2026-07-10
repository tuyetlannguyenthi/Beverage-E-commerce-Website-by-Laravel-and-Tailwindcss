<?php

namespace App\Services\Chatbot;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductLookupService
{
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
            'context' => implode("\n", $lines),
            'products' => $products,
        ];
    }

    private function formatProduct(Product $product): array
    {
        $url = route('site.product.detail', ['slug' => $product->slug]);
        $variants = $product->variants->map(function ($v) {
            $buy = (float) $v->price_buy;
            $sale = (float) ($v->price_sale ?? 0);
            $parts = array_filter([$v->type, $v->volume]);

            return [
                'id' => $v->id,
                'label' => !empty($parts) ? implode(' ', $parts) : ($v->name ?: "Biến thể #{$v->id}"),
                'type' => $v->type,
                'volume' => $v->volume,
                'price_buy' => $buy,
                'price_sale' => $sale,
                'price_buy_formatted' => $this->formatMoney($buy),
                'price_sale_formatted' => $this->formatMoney($sale),
                'qty' => (int) $v->qty,
                'in_stock' => (int) $v->qty > 0,
            ];
        })->values()->all();

        $buy = (float) $product->price_buy;
        $sale = (float) ($product->price_sale ?? 0);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'url' => $url,
            'thumbnail' => asset('images/product/' . ($product->thumbnail ?: 'default.png')),
            'has_variants' => count($variants) > 0,
            'variants' => $variants,
            'qty' => (int) $product->qty,
            'price_buy' => $buy,
            'price_sale' => $sale,
            'price_buy_formatted' => $this->formatMoney($buy),
            'price_sale_formatted' => $this->formatMoney($sale),
            'in_stock' => (int) $product->qty > 0,
        ];
    }

    private function extractKeywords(string $query): array
    {
        $text = mb_strtolower($query);
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text) ?? $text;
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
