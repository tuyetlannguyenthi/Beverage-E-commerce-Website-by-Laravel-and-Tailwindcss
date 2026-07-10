<?php

namespace App\Http\Controllers\backend;

use App\Models\Voucher;
use App\Models\Category;
use App\Models\User;
use App\Models\VoucherRedemption;
use App\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Voucher::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            if ($request->status === 'active') {
                $query->where('status', 1)->where('expires_at', '>', now());
            } elseif ($request->status === 'expired') {
                $query->where('expires_at', '<=', now());
            } elseif ($request->status === 'inactive') {
                $query->where('status', 0);
            }
        }

        $vouchers = $query->orderBy('created_at', 'DESC')->paginate(10);

        // Get analytics data
        $analytics = $this->getVoucherAnalytics();

        return view('backend.voucher.index', compact('vouchers', 'analytics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        return view('backend.voucher.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:vouchers,code|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:fixed,percent,free_shipping,gift',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'remaining_quantity' => 'nullable|integer|min:0',
            'per_user_limit' => 'nullable|integer|min:1',
            'customer_type' => 'required|in:all,new,dormant,vip',
            'category_id' => 'nullable|exists:categories,id',
            'expires_at' => 'required|date|after:today',
            'status' => 'required|boolean',
        ]);

        // Validate value based on type
        if ($request->type === 'percent' && $request->value > 100) {
            return back()->withErrors(['value' => 'Phần trăm giảm giá không được vượt quá 100%'])->withInput();
        }

        if ($request->type === 'gift' && !$request->category_id) {
            return back()->withErrors(['category_id' => 'Voucher quà tặng phải chọn danh mục sản phẩm'])->withInput();
        }

        Voucher::create($request->all());

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher đã được tạo thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Voucher $voucher)
    {
        $redemptions = VoucherRedemption::with(['user', 'order'])
            ->where('voucher_id', $voucher->id)
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        $usageStats = [
            'total_redemptions' => $redemptions->total(),
            'total_discount' => $redemptions->sum('discount_amount'),
            'unique_users' => VoucherRedemption::where('voucher_id', $voucher->id)->distinct('user_id')->count(),
            'conversion_rate' => $this->calculateConversionRate($voucher),
        ];

        return view('backend.voucher.show', compact('voucher', 'redemptions', 'usageStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Voucher $voucher)
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        return view('backend.voucher.edit', compact('voucher', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'code' => 'required|string|unique:vouchers,code,' . $voucher->id . '|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:fixed,percent,free_shipping,gift',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'remaining_quantity' => 'nullable|integer|min:0',
            'per_user_limit' => 'nullable|integer|min:1',
            'customer_type' => 'required|in:all,new,dormant,vip',
            'category_id' => 'nullable|exists:categories,id',
            'expires_at' => 'required|date',
            'status' => 'required|boolean',
        ]);

        // Validate value based on type
        if ($request->type === 'percent' && $request->value > 100) {
            return back()->withErrors(['value' => 'Phần trăm giảm giá không được vượt quá 100%'])->withInput();
        }

        if ($request->type === 'gift' && !$request->category_id) {
            return back()->withErrors(['category_id' => 'Voucher quà tặng phải chọn danh mục sản phẩm'])->withInput();
        }

        $voucher->update($request->all());

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher đã được cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voucher $voucher)
    {
        // Check if voucher has been used
        $hasRedemptions = VoucherRedemption::where('voucher_id', $voucher->id)->exists();

        if ($hasRedemptions) {
            return back()->with('error', 'Không thể xóa voucher đã được sử dụng!');
        }

        $voucher->delete();

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher đã được xóa thành công!');
    }

    /**
     * Toggle voucher status
     */
    public function status(Voucher $voucher)
    {
        $voucher->status = !$voucher->status;
        $voucher->save();

        return redirect()->back()->with('success', 'Trạng thái voucher đã được cập nhật!');
    }

    /**
     * Send voucher to targeted customers
     */
    public function sendToCustomers(Request $request, Voucher $voucher)
    {
        $request->validate([
            'customer_type' => 'required|in:new,dormant,vip',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $customers = $this->getTargetedCustomers($request->customer_type);

        $sentCount = 0;
        foreach ($customers as $customer) {
            try {
                Mail::to($customer->email)->send(new \App\Mail\VoucherEmail($voucher, $customer, $request->subject, $request->message));
                $sentCount++;
            } catch (\Exception $e) {
                // Log error but continue
                \Log::error('Failed to send voucher email to ' . $customer->email . ': ' . $e->getMessage());
            }
        }

        return back()->with('success', "Đã gửi voucher đến {$sentCount} khách hàng!");
    }

    /**
     * Get voucher analytics data
     */
    private function getVoucherAnalytics()
    {
        $totalVouchers = Voucher::count();
        $activeVouchers = Voucher::where('status', 1)->where('expires_at', '>', now())->count();
        $expiredVouchers = Voucher::where('expires_at', '<=', now())->count();

        $totalRedemptions = VoucherRedemption::count();
        $totalDiscount = VoucherRedemption::sum('discount_amount');

        // Monthly usage for chart
        $monthlyUsage = VoucherRedemption::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count, SUM(discount_amount) as total_discount')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Top performing vouchers
        $topVouchers = VoucherRedemption::selectRaw('voucher_id, COUNT(*) as redemptions, SUM(discount_amount) as total_discount')
            ->with('voucher')
            ->groupBy('voucher_id')
            ->orderBy('redemptions', 'desc')
            ->limit(5)
            ->get();

        return [
            'total_vouchers' => $totalVouchers,
            'active_vouchers' => $activeVouchers,
            'expired_vouchers' => $expiredVouchers,
            'total_redemptions' => $totalRedemptions,
            'total_discount' => $totalDiscount,
            'monthly_usage' => $monthlyUsage,
            'top_vouchers' => $topVouchers,
        ];
    }

    /**
     * Calculate conversion rate for a voucher
     */
    private function calculateConversionRate(Voucher $voucher)
    {
        // This is a simplified calculation - in reality you'd track impressions vs conversions
        $redemptions = VoucherRedemption::where('voucher_id', $voucher->id)->count();
        $totalUsers = User::count();

        return $totalUsers > 0 ? round(($redemptions / $totalUsers) * 100, 2) : 0;
    }

    /**
     * Get targeted customers based on type
     */
    private function getTargetedCustomers($type)
    {
        $query = User::whereNotNull('email');

        switch ($type) {
            case 'new':
                // Users registered in the last 30 days
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case 'dormant':
                // Users who haven't ordered in the last 90 days
                $query->whereDoesntHave('orders', function($q) {
                    $q->where('created_at', '>=', now()->subDays(90));
                });
                break;
            case 'vip':
                // Users with membership level 'vip' or high order count
                $query->where(function($q) {
                    $q->where('membership_level', 'vip')
                      ->orWhereHas('orders', function($orderQuery) {
                          $orderQuery->havingRaw('COUNT(*) >= 5');
                      }, '>=', 5);
                });
                break;
        }

        return $query->get();
    }
}