<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FlashSaleCampaign;
use App\Models\FlashSaleProduct;
use App\Models\FlashSaleSlot;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $slots = FlashSaleSlot::orderBy('start_time')->get();
        $campaigns = FlashSaleCampaign::with(['slot', 'products.product'])->latest('date')->get();
        $products = Product::where('status', 1)->orderBy('name')->get();
        $stats = [
            'slots' => $slots->count(),
            'campaigns' => $campaigns->count(),
            'products' => $campaigns->sum(fn ($campaign) => $campaign->products->count()),
        ];

        return view('backend.flash-sale.index', compact('slots', 'campaigns', 'products', 'stats'));
    }

    public function storeSlot(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
        FlashSaleSlot::create([
            'name' => $validated['name'],
            'start_time' => substr($validated['start_time'], 0, 8),
            'end_time' => substr($validated['end_time'], 0, 8),
        ]);

        return back()->with('success', 'Đã tạo khung giờ flash sale.');
    }

    public function storeCampaign(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'slot_id' => 'required|exists:flash_sale_slots,id',
        ]);
        FlashSaleCampaign::create([
            'date' => $validated['date'],
            'slot_id' => $validated['slot_id'],
            'status' => 'draft',
        ]);

        return back()->with('success', 'Đã tạo chiến dịch flash sale.');
    }

    public function addProduct(Request $request, int $campaign)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'flash_sale_price' => 'required|numeric|min:1',
            'flash_sale_stock' => 'required|integer|min:0',
            'user_limit' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $regularPrice = (float) ($product->price_sale > 0 ? $product->price_sale : $product->price_buy);
        if ((float) $validated['flash_sale_price'] >= $regularPrice) {
            return back()->with('error', 'Giá flash sale phải thấp hơn giá bán thường.');
        }

        FlashSaleProduct::create([
            'campaign_id' => $campaign,
            'product_id' => $validated['product_id'],
            'flash_sale_price' => $validated['flash_sale_price'],
            'flash_sale_stock' => $validated['flash_sale_stock'],
            'sold_count' => 0,
            'user_limit' => $validated['user_limit'],
        ]);

        return back()->with('success', 'Đã thêm sản phẩm vào flash sale.');
    }

    public function addProductsBulk(Request $request, int $campaign)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'integer|exists:products,id',
            'flash_sale_price' => 'required|numeric|min:1',
            'flash_sale_stock' => 'required|integer|min:0',
            'user_limit' => 'required|integer|min:1',
        ]);

        foreach ($validated['product_ids'] as $productId) {
            $this->addProduct($request->merge([
                'product_id' => $productId,
            ]), $campaign);
        }

        return back()->with('success', 'Đã thêm các sản phẩm vào flash sale.');
    }

    public function updateStatus(Request $request, int $campaign)
    {
        $model = FlashSaleCampaign::with('products')->findOrFail($campaign);
        $validated = $request->validate([
            'status' => 'required|in:draft,active,inactive',
        ]);

        if ($validated['status'] === 'active' && $model->products->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Chiến dịch chưa có sản phẩm'], 422);
        }

        $model->update(['status' => $validated['status']]);
        return response()->json(['success' => true, 'message' => 'Đã cập nhật trạng thái']);
    }
}
