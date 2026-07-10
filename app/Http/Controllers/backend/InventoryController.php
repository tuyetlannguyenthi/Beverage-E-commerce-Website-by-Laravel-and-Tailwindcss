<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'variants'])
            ->withCount(['variants']);

        // Search
        if ($request->filled('query')) {
            $searchTerm = $request->input('query');
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        // Low stock filter
        if ($request->has('low_stock')) {
            $query->where('qty', '<', 10);
        }

        $products = $query->orderBy('qty', 'ASC')->paginate(12);

        return view('backend.inventory.index', compact('products'));
    }

    public function create()
    {
        $products = Product::where('status', 1)->get();
        return view('backend.inventory.create', compact('products'));
    }

    public function getVariants($productId)
    {
        $variants = ProductVariant::where('product_id', $productId)->get();
        return response()->json($variants);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|not_in:0',
            'note' => 'nullable|string|max:255'
        ]);

        DB::beginTransaction();
        try {
            // 1. Create movement
            $movement = StockMovement::create([
                'product_id' => $request->product_id,
                'variant_id' => $request->variant_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'note' => $request->note,
                'created_by' => Auth::id()
            ]);

            // 2. Update actual quantity
            if ($request->variant_id) {
                $variant = ProductVariant::findOrFail($request->variant_id);
                $variant->qty += $request->quantity;
                $variant->save();

                // Also update parent product total qty? 
                // Usually parent qty is sum of variants if variants exist
                $product = Product::findOrFail($request->product_id);
                $product->qty = ProductVariant::where('product_id', $product->id)->sum('qty');
                $product->save();
            } else {
                $product = Product::findOrFail($request->product_id);
                $product->qty += $request->quantity;
                $product->save();
            }

            DB::commit();
            return redirect()->route('admin.inventory.index')->with('success', 'Cập nhật kho thành công!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function history()
    {
        $movements = StockMovement::with(['product', 'variant', 'user'])
            ->latest()
            ->paginate(15);
        return view('backend.inventory.history', compact('movements'));
    }

    public function quickUpdate(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer'
        ]);

        $product = Product::findOrFail($request->product_id);
        $oldQty = $product->qty;
        $newQty = $request->qty;
        $diff = $newQty - $oldQty;

        if ($diff == 0) return response()->json(['success' => true]);

        DB::beginTransaction();
        try {
            $product->qty = $newQty;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'adjustment',
                'quantity' => $diff,
                'note' => 'Cập nhật nhanh từ danh sách',
                'created_by' => Auth::id()
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'new_qty' => $newQty,
                'message' => 'Cập nhật thành công!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
