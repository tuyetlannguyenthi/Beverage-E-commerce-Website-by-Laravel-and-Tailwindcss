<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Orderdetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    function index() {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Totals
        $totalProducts = Product::count();

        $ordersThisMonth = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth]);
        $newOrders = $ordersThisMonth->count();

        // Delivered orders for revenue (this month)
        $deliveredOrderIds = Order::where('status', Order::STATUS_DA_GIAO)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->pluck('id');

        // Helper to sanitize number strings like "7,775"
        $toInt = function ($value) {
            if ($value === null) return 0;
            if (is_numeric($value)) return (int)$value;
            return (int)preg_replace('/[^0-9]/', '', (string)$value);
        };

        $monthlyRevenue = Orderdetail::whereIn('order_id', $deliveredOrderIds)
            ->get(['qty','price','discount','amount'])
            ->sum(function ($d) use ($toInt) {
                $amount = $toInt($d->amount);
                if ($amount > 0) return $amount;
                $price = $toInt($d->price);
                $discount = $toInt($d->discount);
                return max(0, $d->qty * $price - $discount);
            });

        // Recent orders (latest 6)
        $recentOrders = Order::orderBy('created_at', 'DESC')
            ->with('details')
            ->take(6)
            ->get()
            ->map(function ($order) use ($toInt) {
                $total = $order->details->sum(function ($d) use ($toInt) {
                    $amount = $toInt($d->amount);
                    if ($amount > 0) return $amount;
                    $price = $toInt($d->price);
                    $discount = $toInt($d->discount);
                    return max(0, $d->qty * $price - $discount);
                });
                $order->computed_total_amount = $total;
                return $order;
            });

        // Top products by quantity sold in delivered orders (top 5)
        $topProducts = Orderdetail::whereIn('order_id', function ($q) use ($startOfMonth, $endOfMonth) {
                $q->select('id')->from('order')
                  ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                  ->where('status', Order::STATUS_DA_GIAO);
            })
            ->select(['product_id', 'qty'])
            ->get()
            ->groupBy('product_id')
            ->map(function ($rows) {
                return $rows->sum('qty');
            })
            ->sortDesc()
            ->take(5);

        $productsMap = Product::whereIn('id', $topProducts->keys())->get()->keyBy('id');
        $topProducts = $topProducts->map(function ($qty, $productId) use ($productsMap) {
            $p = $productsMap[$productId] ?? null;
            if (!$p) return null;
            $p->total_sold = $qty;
            return $p;
        })->filter()->values();

        // Build revenue series for the current year (by month)
        $year = now()->year;
        $byMonth = Orderdetail::join('order as o', 'o.id', '=', 'orderdetail.order_id')
            ->whereYear('o.created_at', $year)
            ->whereIn('o.status', [1, 2, 3]) // Hiển thị tất cả đơn hàng chưa hủy
            ->selectRaw('MONTH(o.created_at) as m, SUM(COALESCE(orderdetail.amount, (orderdetail.qty * orderdetail.price - COALESCE(orderdetail.discount, 0)))) as total')
            ->groupBy('m')
            ->pluck('total', 'm');
            
        $series = array_fill(1, 12, 0);
        foreach ($byMonth as $m => $total) {
            $series[(int)$m] = (int)$total;
        }
        // Hiển thị giá trị nguyên (VNĐ) thay vì triệu để dễ nhìn với số lượng ít
        $revenueSeries = array_values($series);

        // Defective Stats
        $totalDefective = Product::sum('qty_defective');
        $totalStock = Product::sum('qty');
        $defectRate = ($totalStock + $totalDefective) > 0 ? ($totalDefective / ($totalStock + $totalDefective)) * 100 : 0;

        $stats = [
            'total_products'  => $totalProducts,
            'new_orders'      => $newOrders,
            'monthly_revenue' => $monthlyRevenue,
            'total_defective' => $totalDefective,
            'defect_rate'     => round($defectRate, 2),
        ];

        return view('backend.dashboard.index', compact('stats', 'recentOrders', 'topProducts', 'revenueSeries'));
    }
}
