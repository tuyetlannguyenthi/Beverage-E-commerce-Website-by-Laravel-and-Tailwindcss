<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\FlashSaleCampaign;
use App\Models\FlashSaleProduct;
use App\Models\FlashSaleSlot;
use App\Services\FlashSaleService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $slots = FlashSaleSlot::orderBy('start_time')->get();
        $now = Carbon::now();
        $currentSlot = $slots->first(function (FlashSaleSlot $slot) use ($now) {
            return $now->format('H:i:s') >= $slot->start_time
                && $now->format('H:i:s') <= $slot->end_time;
        });

        $campaign = null;
        $products = collect();
        if ($currentSlot) {
            $campaign = FlashSaleCampaign::where('slot_id', $currentSlot->id)
                ->whereDate('date', $now->toDateString())
                ->where('status', 'active')
                ->first();
            if ($campaign) {
                $products = $campaign->products()->with('product')->get();
            }
        }

        return view('frontend.flash-sale.index', compact('slots', 'currentSlot', 'campaign', 'products'));
    }

    public function checkAvailability(Request $request, FlashSaleService $service)
    {
        $validated = $request->validate([
            'flash_sale_product_id' => 'required|integer|exists:flash_sale_products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $flashProduct = FlashSaleProduct::with('campaign')->findOrFail($validated['flash_sale_product_id']);
        $userId = (int) (session('user_site.id') ?? auth()->id() ?? 0);

        $result = $service->validatePurchase($flashProduct, $userId, (int) $validated['qty']);
        if (!$result['allowed']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        return response()->json(['success' => true, 'message' => $result['message']]);
    }
}
