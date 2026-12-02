<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RevenueController extends Controller
{
    /**
     * Trạng thái đơn hàng được tính vào doanh thu (Đã giao = 3).
     */
    const COMPLETED_STATUS = [3];

    /**
     * Trang báo cáo doanh thu chính.
     */
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $categoryId = $request->input('category_id');
        $categories = Category::orderBy('name')->select('id', 'name')->get();

        // Base query – chỉ đơn Đã giao
        $baseQuery = Order::whereIn('status', self::COMPLETED_STATUS)
            ->whereBetween('created_at', [$startDate->startOfDay()->copy(), $endDate->endOfDay()->copy()]);

        // ── 1. Aggregate KPIs ────────────────────────────────────────────────
        if ($categoryId) {
            // Khi lọc danh mục: tính theo chi tiết sản phẩm thuộc danh mục đó
            // Bỏ qua voucher tổng đơn (phức tạp hơn nếu cần phân bổ)
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->join('products as p', 'p.id', '=', 'od.product_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->where('p.category_id', $categoryId);

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                // Doanh thu gộp: giá niêm yết × SL
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                // Giảm giá SP: (niêm yết - thực tế) × SL
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                // Doanh thu thuần danh mục: SUM(final_price × qty) — bỏ qua voucher đơn
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                // Giá vốn
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            $orderDiscount = 0; // Khi lọc danh mục, bỏ qua voucher tổng đơn
        } else {
            // Không lọc danh mục: tính toàn bộ
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at');

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                // net_revenue = gross - product_discount trước, rồi trừ thêm voucher sau
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal_after_product_discount'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            // Giảm giá đơn hàng (voucher/coupon)
            $orderDiscount = $baseQuery->sum('discount_total') ?? 0;
        }

        $grossRevenue    = (float) ($agg->gross_revenue ?? 0);
        $productDiscount = (float) ($agg->product_discount ?? 0);
        $totalPromotion  = $productDiscount + $orderDiscount;
        $orderCount      = (int) ($agg->order_count ?? 0);
        $cogs            = (float) ($agg->cogs ?? 0);

        if ($categoryId) {
            $netRevenue = (float) ($agg->net_revenue ?? 0);
        } else {
            $subtotal   = (float) ($agg->subtotal_after_product_discount ?? 0);
            $netRevenue = $subtotal - $orderDiscount;
        }

        $grossProfit     = $netRevenue - $cogs;
        $profitMargin    = ($netRevenue > 0) ? round(($grossProfit / $netRevenue) * 100, 2) : 0;
        $aov             = ($orderCount > 0) ? round($netRevenue / $orderCount, 0) : 0;

        // ── 2. Chart data – theo ngày ────────────────────────────────────────
        $chartQuery = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at');

        if ($categoryId) {
            $chartQuery->join('products as p', 'p.id', '=', 'od.product_id')
                       ->where('p.category_id', $categoryId);
        }

        $chartData = $chartQuery->select([
            DB::raw('DATE(o.created_at) as date'),
            DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_rev'),
            DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as profit'),
        ])
        ->groupBy(DB::raw('DATE(o.created_at)'))
        ->orderBy('date')
        ->get();

        // ── 3. Chart data – breakdown theo phương thức thanh toán ───────────
        $paymentBreakdown = DB::table('order as o')
            ->join('orderdetail as od', 'od.order_id', '=', 'o.id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->join('products as p', 'p.id', '=', 'od.product_id')
                  ->where('p.category_id', $categoryId);
            })
            ->select([
                DB::raw("COALESCE(o.payment, 'cod') as payment_method"),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as total'),
            ])
            ->groupBy(DB::raw("COALESCE(o.payment, 'cod')"))
            ->get();

        // ── 4. Top sản phẩm theo lợi nhuận ──────────────────────────────────
        $productPerformanceQuery = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at');

        if ($categoryId) {
            $productPerformanceQuery->where('p.category_id', $categoryId);
        }

        $productPerformance = $productPerformanceQuery->select([
            'p.id as product_id',
            'p.name as product_name',
            'p.qty as stock_qty',
            DB::raw('SUM(od.qty) as sold_qty'),
            DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
            DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as total_cost'),
            DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as gross_profit'),
        ])
        ->groupBy('p.id', 'p.name', 'p.qty')
        ->orderByDesc('gross_profit')
        ->limit(20)
        ->get()
        ->map(function ($row) {
            $row->profit_margin = ($row->net_revenue > 0)
                ? round(($row->gross_profit / $row->net_revenue) * 100, 2)
                : 0;
            return $row;
        });

        // ── 5. Phân tích hiệu quả giảm giá ─────────────────────────────────
        $discountAnalysisQuery = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->whereNotNull('od.sale_price_at_purchase')
            ->where('od.sale_price_at_purchase', '>', 0)
            ->whereRaw('od.sale_price_at_purchase < COALESCE(od.price_at_purchase, od.price, 0)');

        if ($categoryId) {
            $discountAnalysisQuery->where('p.category_id', $categoryId);
        }

        $discountAnalysis = $discountAnalysisQuery->select([
            'p.id as product_id',
            'p.name as product_name',
            'p.price_cost as current_cost',
            'p.price_buy as current_price_buy',
            'p.price_sale as current_price_sale',
            DB::raw('SUM(od.qty) as sold_qty'),
            DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as total_discount_given'),
            DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as actual_profit'),
        ])
        ->groupBy('p.id', 'p.name', 'p.price_cost', 'p.price_buy', 'p.price_sale')
        ->orderByDesc('actual_profit')
        ->get();

        // ── 6. Summary stats ─────────────────────────────────────────────────
        $stats = compact(
            'grossRevenue', 'productDiscount', 'orderDiscount', 'totalPromotion',
            'netRevenue', 'cogs', 'grossProfit', 'profitMargin', 'aov', 'orderCount'
        );

        return view('backend.revenue.index', compact(
            'stats', 'categories', 'categoryId',
            'startDate', 'endDate',
            'chartData', 'paymentBreakdown',
            'productPerformance', 'discountAnalysis'
        ));
    }

    /**
     * Xuất dữ liệu các loại báo cáo chuyên sâu dạng Excel (.xlsx).
     */
    public function export(Request $request)
    {
        $reportType = $request->input('report_type', 'order_detail');
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $categoryId = $request->input('category_id');

        switch ($reportType) {
            case 'executive_summary':
                return $this->exportExecutiveSummary($startDate, $endDate, $categoryId);
            case 'order_detail':
                return $this->exportOrderDetail($startDate, $endDate, $categoryId);
            case 'product_performance':
                return $this->exportProductPerformance($startDate, $endDate, $categoryId);
            case 'promotion':
                return $this->exportPromotionReport($startDate, $endDate, $categoryId);
            case 'payment_method':
                return $this->exportPaymentMethodReport($startDate, $endDate, $categoryId);
            default:
                return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Loại báo cáo không hợp lệ!']);
        }
    }

    /**
     * 2.1. Báo cáo Tổng quan Tài chính (Executive Summary Report)
     */
    private function exportExecutiveSummary($startDate, $endDate, $categoryId)
    {
        // Calculate main KPIs
        if ($categoryId) {
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->join('products as p', 'p.id', '=', 'od.product_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->where('p.category_id', $categoryId);

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            $orderDiscount = 0.0;
        } else {
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at');

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal_after_product_discount'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            $orderDiscount = (float) (DB::table('order as o')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->sum('discount_total') ?? 0);
        }

        $grossRevenue    = (float) ($agg->gross_revenue ?? 0);
        $productDiscount = (float) ($agg->product_discount ?? 0);
        $totalPromotion  = $productDiscount + $orderDiscount;
        $orderCount      = (int) ($agg->order_count ?? 0);
        $cogs            = (float) ($agg->cogs ?? 0);

        if ($categoryId) {
            $netRevenue = (float) ($agg->net_revenue ?? 0);
        } else {
            $subtotal   = (float) ($agg->subtotal_after_product_discount ?? 0);
            $netRevenue = $subtotal - $orderDiscount;
        }

        $grossProfit     = $netRevenue - $cogs;
        $profitMargin    = ($netRevenue > 0) ? round(($grossProfit / $netRevenue) * 100, 2) : 0;
        $aov             = ($orderCount > 0) ? round($netRevenue / $orderCount, 0) : 0;

        // Fetch Trend Data
        $daysDiff = $startDate->diffInDays($endDate);
        $groupByFormat = $daysDiff < 31 ? 'DATE(o.created_at)' : "DATE_FORMAT(o.created_at, '%Y-%m')";
        $selectTime = $daysDiff < 31 ? 'DATE(o.created_at) as time_label' : "DATE_FORMAT(o.created_at, '%Y-%m') as time_label";

        $trendQuery = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->join('products as p', 'p.id', '=', 'od.product_id')
                  ->where('p.category_id', $categoryId);
            });

        $trendData = $trendQuery->select([
            DB::raw($selectTime),
            DB::raw('COUNT(DISTINCT o.id) as order_count'),
            DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
            DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as gross_profit'),
        ])
        ->groupBy(DB::raw($groupByFormat))
        ->orderBy('time_label')
        ->get();

        // Calculate voucher ratio if not filtering category
        $ratio = 1.0;
        if (!$categoryId) {
            $totalSubtotal = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->sum(DB::raw('COALESCE(od.final_price, od.price, 0) * od.qty'));
            $ratio = ($totalSubtotal > 0) ? ($totalSubtotal - $orderDiscount) / $totalSubtotal : 1.0;
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tổng quan Tài chính');

        // Header info
        $sheet->setCellValue('A1', 'Beverage E-Commerce System');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setSize(11)->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('6B7280'));

        $sheet->setCellValue('A2', 'BÁO CÁO TỔNG QUAN DOANH THU VÀ LỢI NHUẬN');
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getFont()->setSize(16)->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1E3A8A'));

        $metaText = 'Thời gian: ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . 
                    ' | Xuất ngày: ' . now()->format('d/m/Y H:i') . 
                    ' | Người xuất: ' . (Auth::user()->fullname ?? Auth::user()->name ?? 'Hệ thống');
        $sheet->setCellValue('A3', $metaText);
        $sheet->mergeCells('A3:E3');
        $sheet->getStyle('A3')->getFont()->setSize(10)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('4B5563'));

        // KPI blocks
        $sheet->setCellValue('A5', 'CHỈ SỐ TÀI CHÍNH CHỦ CHỐT');
        $sheet->mergeCells('A5:B5');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1E3A8A'));

        $kpis = [
            ['Doanh thu gộp (Gross Revenue)', $grossRevenue],
            ['Tổng tiền giảm giá sản phẩm (Sale Discount)', $productDiscount],
            ['Tổng tiền giảm giá voucher (Voucher Discount)', $orderDiscount],
            ['Doanh thu thuần thực thu (Net Revenue)', $netRevenue],
            ['Tổng giá vốn hàng bán (COGS)', $cogs],
            ['Tổng lợi nhuận gộp (Gross Profit)', $grossProfit],
            ['Biên lợi nhuận gộp trung bình (Profit Margin %)', $profitMargin / 100],
            ['Giá trị đơn hàng trung bình (AOV)', $aov],
        ];

        $row = 6;
        foreach ($kpis as $kpi) {
            $sheet->setCellValue('A' . $row, $kpi[0]);
            $sheet->setCellValue('B' . $row, $kpi[1]);
            
            if ($kpi[0] === 'Biên lợi nhuận gộp trung bình (Profit Margin %)') {
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('0.00%');
            } elseif (is_numeric($kpi[1])) {
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            }
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $sheet->getStyle('B' . $row)->getFont()->setBold(true);
            $row++;
        }

        // Trend Table
        $row += 2;
        $sheet->setCellValue('A' . $row, 'BẢNG DỮ LIỆU XU HƯỚNG TÀI CHÍNH');
        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1E3A8A'));
        $row++;

        $headers = ['Thời gian', 'Số lượng đơn thành công', 'Doanh thu thuần', 'Giá vốn', 'Lợi nhuận gộp'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . $row, $h);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $row++;

        foreach ($trendData as $t) {
            $sheet->setCellValue('A' . $row, $t->time_label);
            $sheet->setCellValue('B' . $row, $t->order_count);
            
            $net = (float)$t->net_revenue;
            if (!$categoryId) {
                $net = round($net * $ratio);
            }
            $c = (float)$t->cogs;
            $p = $net - $c;

            $sheet->setCellValue('C' . $row, $net);
            $sheet->setCellValue('D' . $row, $c);
            $sheet->setCellValue('E' . $row, $p);

            $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('C' . $row . ':E' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');

            if ($p >= 0) {
                $sheet->getStyle('E' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('047857'));
            } else {
                $sheet->getStyle('E' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('B91C1C'));
            }
            $row++;
        }

        foreach (range('A', 'E') as $cID) {
            $sheet->getColumnDimension($cID)->setAutoSize(true);
        }

        $filename = 'Bao_Cao_Tong_Quan_Tai_Chinh_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return $this->downloadSpreadsheet($spreadsheet, $filename);
    }

    /**
     * 2.2. Báo cáo Đối soát Chi tiết Đơn hàng (Sales Order Detail Report)
     */
    private function exportOrderDetail($startDate, $endDate, $categoryId)
    {
        $details = DB::table('orderdetail as od')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->whereNull('od.deleted_at')
            ->select([
                'od.order_id',
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_amt'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as sale_disc_amt'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal_amt'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs_amt'),
            ])
            ->groupBy('od.order_id');

        $query = DB::table('order as o')
            ->joinSub($details, 'd', 'd.order_id', '=', 'o.id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at');

        if ($categoryId) {
            $query->whereExists(function($q) use ($categoryId) {
                $q->select(DB::raw(1))
                  ->from('orderdetail as od')
                  ->join('products as p', 'p.id', '=', 'od.product_id')
                  ->whereRaw('od.order_id = o.id')
                  ->where('p.category_id', $categoryId);
            });
        }

        $orders = $query->select([
            'o.id as order_id',
            'o.created_at',
            'o.updated_at as completed_at',
            'o.name as customer_name',
            'o.phone as customer_phone',
            'o.payment as payment_method',
            'o.voucher_code',
            'o.discount_total',
            'o.shipping_fee',
            'd.gross_amt',
            'd.sale_disc_amt',
            'd.subtotal_amt',
            'd.cogs_amt',
        ])
        ->orderBy('o.created_at')
        ->lazy(); // lazy-loading chunking for memory safety

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Chi tiết đơn hàng');

        $headers = [
            'Mã đơn hàng', 'Ngày giờ tạo đơn', 'Ngày giờ hoàn thành', 'Tên khách hàng',
            'Số điện thoại', 'Phương thức thanh toán', 'Tổng tiền hàng niêm yết',
            'Tổng tiền giảm giá SP', 'Mã Voucher', 'Số tiền giảm Voucher',
            'Phí vận chuyển', 'Doanh thu thuần', 'Tổng giá vốn', 'Lợi nhuận gộp'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $col++;
        }
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 2;
        foreach ($orders as $o) {
            $sheet->setCellValue('A' . $row, $o->order_id);
            $sheet->setCellValue('B' . $row, $o->created_at);
            $sheet->setCellValue('C' . $row, $o->completed_at);
            $sheet->setCellValue('D' . $row, $o->customer_name);
            $sheet->setCellValue('E' . $row, $o->customer_phone);
            
            $pm = strtolower($o->payment_method);
            $pmMap = ['cod' => 'COD (Tiền mặt)', 'vnpay' => 'VNPay', 'bank' => 'Chuyển khoản', 'wallet' => 'Ví điện tử'];
            $sheet->setCellValue('F' . $row, $pmMap[$pm] ?? $o->payment_method);

            $gross = (float)$o->gross_amt;
            $saleDisc = (float)$o->sale_disc_amt;
            $voucherDisc = (float)$o->discount_total;
            $shipping = (float)$o->shipping_fee;
            $net = (float)$o->subtotal_amt - $voucherDisc;
            $cogs = (float)$o->cogs_amt;
            $profit = $net - $cogs;

            $sheet->setCellValue('G' . $row, $gross);
            $sheet->setCellValue('H' . $row, $saleDisc);
            $sheet->setCellValue('I' . $row, $o->voucher_code ?: '—');
            $sheet->setCellValue('J' . $row, $voucherDisc);
            $sheet->setCellValue('K' . $row, $shipping);
            $sheet->setCellValue('L' . $row, $net);
            $sheet->setCellValue('M' . $row, $cogs);
            $sheet->setCellValue('N' . $row, $profit);

            $sheet->getStyle('G' . $row . ':H' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $sheet->getStyle('J' . $row . ':N' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            
            if ($profit >= 0) {
                $sheet->getStyle('N' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('047857'));
            } else {
                $sheet->getStyle('N' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('B91C1C'));
            }
            $row++;
        }

        foreach (range('A', 'N') as $cID) {
            $sheet->getColumnDimension($cID)->setAutoSize(true);
        }

        $filename = 'Bao_Cao_Doi_Soat_Chi_Tiet_Don_Hang_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return $this->downloadSpreadsheet($spreadsheet, $filename);
    }

    /**
     * 2.3. Báo cáo Hiệu suất Sản phẩm và Danh mục (Product Performance Report)
     */
    private function exportProductPerformance($startDate, $endDate, $categoryId)
    {
        $rows = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('p.category_id', $categoryId);
            })
            ->select([
                'p.id as product_id',
                'p.name as product_name',
                'c.name as category_name',
                DB::raw('SUM(od.qty) as total_quantity_sold'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as total_cogs'),
                DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as gross_profit'),
                'p.qty as current_stock',
            ])
            ->groupBy('p.id', 'p.name', 'c.name', 'p.qty')
            ->orderByDesc('gross_profit')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Hiệu suất sản phẩm');

        $headers = [
            'Mã sản phẩm / SKU', 'Tên sản phẩm', 'Tên danh mục', 'Tổng SL đã bán',
            'Tổng doanh thu gộp', 'Tổng doanh thu thuần', 'Tổng giá vốn',
            'Tổng lợi nhuận gộp', 'Biên lợi nhuận gộp', 'Tồn kho hiện tại'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $col++;
        }
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 2;
        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $row, $r->product_id);
            $sheet->setCellValue('B' . $row, $r->product_name);
            $sheet->setCellValue('C' . $row, $r->category_name);
            $sheet->setCellValue('D' . $row, $r->total_quantity_sold);
            
            $gross = (float)$r->gross_revenue;
            $net = (float)$r->net_revenue;
            $cogs = (float)$r->total_cogs;
            $profit = (float)$r->gross_profit;
            $margin = ($net > 0) ? ($profit / $net) : 0.0;

            $sheet->setCellValue('E' . $row, $gross);
            $sheet->setCellValue('F' . $row, $net);
            $sheet->setCellValue('G' . $row, $cogs);
            $sheet->setCellValue('H' . $row, $profit);
            $sheet->setCellValue('I' . $row, $margin);
            $sheet->setCellValue('J' . $row, $r->current_stock);

            $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('E' . $row . ':H' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $sheet->getStyle('I' . $row)->getNumberFormat()->setFormatCode('0.00%');
            $sheet->getStyle('J' . $row)->getNumberFormat()->setFormatCode('#,##0');

            if ($profit >= 0) {
                $sheet->getStyle('H' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('047857'));
            } else {
                $sheet->getStyle('H' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('B91C1C'));
            }
            $row++;
        }

        foreach (range('A', 'J') as $cID) {
            $sheet->getColumnDimension($cID)->setAutoSize(true);
        }

        $filename = 'Bao_Cao_Hieu_Suat_San_Pham_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return $this->downloadSpreadsheet($spreadsheet, $filename);
    }

    /**
     * 2.4. Báo cáo Hiệu quả Khuyến mãi và Giảm giá (Promotion & Marketing Report)
     */
    private function exportPromotionReport($startDate, $endDate, $categoryId)
    {
        // Tab 1: Phân tích Sản phẩm Sale
        $saleProducts = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->whereNotNull('od.sale_price_at_purchase')
            ->where('od.sale_price_at_purchase', '>', 0)
            ->whereRaw('od.sale_price_at_purchase < COALESCE(od.price_at_purchase, od.price, 0)')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('p.category_id', $categoryId);
            })
            ->select([
                'p.id as product_id',
                'p.name as product_name',
                'p.price_cost',
                'p.price_buy',
                'p.price_sale',
                DB::raw('SUM(od.qty) as total_qty_sold'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as total_discount_given'),
            ])
            ->groupBy('p.id', 'p.name', 'p.price_cost', 'p.price_buy', 'p.price_sale')
            ->get();

        // Tab 2: Phân tích Voucher
        $voucherOrders = DB::table('order as o')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNotNull('o.voucher_code')
            ->where('o.voucher_code', '<>', '')
            ->whereNull('o.deleted_at')
            ->get();

        $voucherStats = [];
        foreach ($voucherOrders as $vo) {
            $code = $vo->voucher_code;
            if (!isset($voucherStats[$code])) {
                $vDb = DB::table('vouchers')->where('code', $code)->first();
                $voucherStats[$code] = [
                    'code' => $code,
                    'description' => $vDb->description ?? 'Voucher ' . $code,
                    'type' => $vDb->type ?? 'fixed',
                    'count' => 0,
                    'total_discount' => 0.0,
                    'total_net_revenue' => 0.0,
                ];
            }
            $voucherStats[$code]['count']++;
            $voucherStats[$code]['total_discount'] += (float)$vo->discount_total;
            
            $subtotal = DB::table('orderdetail')
                ->where('order_id', $vo->id)
                ->whereNull('deleted_at')
                ->sum(DB::raw('COALESCE(final_price, price, 0) * qty'));
            
            $voucherStats[$code]['total_net_revenue'] += ($subtotal - (float)$vo->discount_total);
        }

        $spreadsheet = new Spreadsheet();

        // Tab 1 Sheet
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Sản phẩm Sale');

        $headers1 = [
            'Mã sản phẩm / SKU', 'Tên sản phẩm', 'Giá nhập kho hiện tại',
            'Giá bán niêm yết', 'Giá khuyến mãi', 'Tiền giảm trên 1 SP',
            'Tổng SL bán được', 'Tổng số tiền đã giảm', 'Biên LN thực tế đợt sale'
        ];

        $col = 'A';
        foreach ($headers1 as $h) {
            $sheet1->setCellValue($col . '1', $h);
            $col++;
        }
        $sheet1->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 2;
        foreach ($saleProducts as $r) {
            $cost = (float)$r->price_cost;
            $buy = (float)$r->price_buy;
            $sale = (float)$r->price_sale;
            $disc = $buy - $sale;
            $qty = (float)$r->total_qty_sold;
            $totDisc = (float)$r->total_discount_given;
            $margin = ($sale > 0) ? ($sale - $cost) / $sale : 0.0;

            $sheet1->setCellValue('A' . $row, $r->product_id);
            $sheet1->setCellValue('B' . $row, $r->product_name);
            $sheet1->setCellValue('C' . $row, $cost);
            $sheet1->setCellValue('D' . $row, $buy);
            $sheet1->setCellValue('E' . $row, $sale);
            $sheet1->setCellValue('F' . $row, $disc);
            $sheet1->setCellValue('G' . $row, $qty);
            $sheet1->setCellValue('H' . $row, $totDisc);
            $sheet1->setCellValue('I' . $row, $margin);

            $sheet1->getStyle('C' . $row . ':F' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $sheet1->getStyle('G' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle('H' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $sheet1->getStyle('I' . $row)->getNumberFormat()->setFormatCode('0.00%');
            $row++;
        }
        foreach (range('A', 'I') as $cID) {
            $sheet1->getColumnDimension($cID)->setAutoSize(true);
        }

        // Tab 2 Sheet
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Phân tích Voucher');

        $headers2 = [
            'Mã Voucher', 'Tên chương trình / Mô tả', 'Loại giảm giá',
            'Tổng số lần áp dụng', 'Tổng số tiền đã giảm', 'Tổng doanh thu thuần thu về'
        ];

        $col = 'A';
        foreach ($headers2 as $h) {
            $sheet2->setCellValue($col . '1', $h);
            $col++;
        }
        $sheet2->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 2;
        foreach ($voucherStats as $vs) {
            $sheet2->setCellValue('A' . $row, $vs['code']);
            $sheet2->setCellValue('B' . $row, $vs['description'] ?: '—');
            
            $typeMap = ['fixed' => 'Cố định (₫)', 'percent' => 'Phần trăm (%)', 'free_shipping' => 'Miễn phí ship', 'gift' => 'Quà tặng'];
            $sheet2->setCellValue('C' . $row, $typeMap[$vs['type']] ?? $vs['type']);
            
            $sheet2->setCellValue('D' . $row, $vs['count']);
            $sheet2->setCellValue('E' . $row, $vs['total_discount']);
            $sheet2->setCellValue('F' . $row, $vs['total_net_revenue']);

            $sheet2->getStyle('D' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet2->getStyle('E' . $row . ':F' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $row++;
        }
        foreach (range('A', 'F') as $cID) {
            $sheet2->getColumnDimension($cID)->setAutoSize(true);
        }

        $filename = 'Bao_Cao_Hieu_Qua_Khuyen_Mai_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return $this->downloadSpreadsheet($spreadsheet, $filename);
    }

    /**
     * 2.5. Báo cáo Quản trị Dòng tiền theo Phương thức Thanh toán (Payment Method & Cashflow Report)
     */
    private function exportPaymentMethodReport($startDate, $endDate, $categoryId)
    {
        $payments = DB::table('order as o')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->select([
                DB::raw("COALESCE(o.payment, 'cod') as payment_method"),
                DB::raw('COUNT(o.id) as order_count'),
                DB::raw('SUM(o.shipping_fee) as total_shipping'),
            ])
            ->groupBy(DB::raw("COALESCE(o.payment, 'cod')"))
            ->get();

        $paymentDetails = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->join('products as p', 'p.id', '=', 'od.product_id')
                  ->where('p.category_id', $categoryId);
            })
            ->select([
                DB::raw("COALESCE(o.payment, 'cod') as payment_method"),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal'),
            ])
            ->groupBy(DB::raw("COALESCE(o.payment, 'cod')"))
            ->get()
            ->keyBy('payment_method');

        $paymentVouchers = DB::table('order as o')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->select([
                DB::raw("COALESCE(o.payment, 'cod') as payment_method"),
                DB::raw('SUM(o.discount_total) as voucher_discount'),
            ])
            ->groupBy(DB::raw("COALESCE(o.payment, 'cod')"))
            ->get()
            ->keyBy('payment_method');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Dòng tiền thanh toán');

        $headers = [
            'Phương thức thanh toán', 'Tổng số lượng đơn', 'Tổng doanh thu thuần',
            'Tổng phí vận chuyển', 'Tổng dòng tiền thực thu', 'Tỷ trọng dòng tiền (%)'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $col++;
        }
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $totalSystemCashflow = 0.0;
        $paymentData = [];
        
        foreach ($payments as $p) {
            $pm = strtolower($p->payment_method);
            $sub = isset($paymentDetails[$pm]) ? (float)$paymentDetails[$pm]->subtotal : 0.0;
            $vd = isset($paymentVouchers[$pm]) ? (float)$paymentVouchers[$pm]->voucher_discount : 0.0;
            
            $net = $sub - $vd;
            $ship = (float)$p->total_shipping;
            $cashflow = $net + $ship;
            $totalSystemCashflow += $cashflow;

            $pmMap = ['cod' => 'COD (Tiền mặt)', 'vnpay' => 'VNPay', 'bank' => 'Chuyển khoản', 'wallet' => 'Ví điện tử'];
            
            $paymentData[] = [
                'name' => $pmMap[$pm] ?? $p->payment_method,
                'count' => $p->order_count,
                'net' => $net,
                'ship' => $ship,
                'cashflow' => $cashflow,
            ];
        }

        $row = 2;
        foreach ($paymentData as $pd) {
            $ratio = ($totalSystemCashflow > 0) ? ($pd['cashflow'] / $totalSystemCashflow) : 0.0;

            $sheet->setCellValue('A' . $row, $pd['name']);
            $sheet->setCellValue('B' . $row, $pd['count']);
            $sheet->setCellValue('C' . $row, $pd['net']);
            $sheet->setCellValue('D' . $row, $pd['ship']);
            $sheet->setCellValue('E' . $row, $pd['cashflow']);
            $sheet->setCellValue('F' . $row, $ratio);

            $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('C' . $row . ':E' . $row)->getNumberFormat()->setFormatCode('#,##0"₫"');
            $sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('0.00%');
            $row++;
        }

        foreach (range('A', 'F') as $cID) {
            $sheet->getColumnDimension($cID)->setAutoSize(true);
        }

        $filename = 'Bao_Cao_Dong_Tien_Thanh_Toan_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd') . '.xlsx';
        return $this->downloadSpreadsheet($spreadsheet, $filename);
    }

    /**
     * Download helper using Xlsx writer.
     */
    private function downloadSpreadsheet($spreadsheet, $filename)
    {
        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'export_');
        $writer->save($tempFile);

        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->download($tempFile, $filename, $headers)->deleteFileAfterSend(true);
    }

    /**
     * AI hỗ trợ phân tích và báo cáo doanh thu chuyên nghiệp.
     */
    public function aiAnalyze(Request $request)
    {
        try {
            $type = $request->input('type', 'general');
            [$startDate, $endDate] = $this->resolveDateRange($request);
            $categoryId = $request->input('category_id');

            // ── 1. Tính toán KPIs tổng quan ────────────────────────────────────
            if ($categoryId) {
                $detailsQuery = DB::table('orderdetail as od')
                    ->join('order as o', 'o.id', '=', 'od.order_id')
                    ->join('products as p', 'p.id', '=', 'od.product_id')
                    ->whereIn('o.status', self::COMPLETED_STATUS)
                    ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->whereNull('o.deleted_at')
                    ->whereNull('od.deleted_at')
                    ->where('p.category_id', $categoryId);

                $agg = $detailsQuery->select([
                    DB::raw('COUNT(DISTINCT o.id) as order_count'),
                    DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                    DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                    DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                    DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
                ])->first();

                $orderDiscount = 0;
            } else {
                $detailsQuery = DB::table('orderdetail as od')
                    ->join('order as o', 'o.id', '=', 'od.order_id')
                    ->whereIn('o.status', self::COMPLETED_STATUS)
                    ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                    ->whereNull('o.deleted_at')
                    ->whereNull('od.deleted_at');

                $agg = $detailsQuery->select([
                    DB::raw('COUNT(DISTINCT o.id) as order_count'),
                    DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                    DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                    DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal_after_product_discount'),
                    DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
                ])->first();

                $baseQuery = Order::whereIn('status', self::COMPLETED_STATUS)
                    ->whereBetween('created_at', [$startDate->startOfDay()->copy(), $endDate->endOfDay()->copy()]);
                $orderDiscount = $baseQuery->sum('discount_total') ?? 0;
            }

            $grossRevenue    = (float) ($agg->gross_revenue ?? 0);
            $productDiscount = (float) ($agg->product_discount ?? 0);
            $totalPromotion  = $productDiscount + $orderDiscount;
            $orderCount      = (int) ($agg->order_count ?? 0);
            $cogs            = (float) ($agg->cogs ?? 0);

            if ($categoryId) {
                $netRevenue = (float) ($agg->net_revenue ?? 0);
            } else {
                $subtotal   = (float) ($agg->subtotal_after_product_discount ?? 0);
                $netRevenue = $subtotal - $orderDiscount;
            }

            $grossProfit  = $netRevenue - $cogs;
            $profitMargin = ($netRevenue > 0) ? round(($grossProfit / $netRevenue) * 100, 2) : 0;
            $aov          = ($orderCount > 0) ? round($netRevenue / $orderCount, 0) : 0;

            // ── 2. Cơ cấu thanh toán ──────────────────────────────────────────
            $paymentBreakdown = DB::table('order as o')
                ->join('orderdetail as od', 'od.order_id', '=', 'o.id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->when($categoryId, function ($q) use ($categoryId) {
                    $q->join('products as p', 'p.id', '=', 'od.product_id')
                      ->where('p.category_id', $categoryId);
                })
                ->select([
                    DB::raw("COALESCE(o.payment, 'cod') as payment_method"),
                    DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as total'),
                ])
                ->groupBy(DB::raw("COALESCE(o.payment, 'cod')"))
                ->get();

            // ── 3. Top sản phẩm theo lợi nhuận (Lấy top 5 sản phẩm) ──────────────
            $productPerformanceQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->join('products as p', 'p.id', '=', 'od.product_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at');

            if ($categoryId) {
                $productPerformanceQuery->where('p.category_id', $categoryId);
            }

            $topProducts = $productPerformanceQuery->select([
                'p.name as product_name',
                DB::raw('SUM(od.qty) as sold_qty'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as gross_profit'),
            ])
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('gross_profit')
            ->limit(5)
            ->get();

            // ── 4. Phân tích sale giảm giá ─────────────────────────────────────
            $discountAnalysisQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->join('products as p', 'p.id', '=', 'od.product_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->whereNotNull('od.sale_price_at_purchase')
                ->where('od.sale_price_at_purchase', '>', 0)
                ->whereRaw('od.sale_price_at_purchase < COALESCE(od.price_at_purchase, od.price, 0)');

            if ($categoryId) {
                $discountAnalysisQuery->where('p.category_id', $categoryId);
            }

            $discountProducts = $discountAnalysisQuery->select([
                'p.name as product_name',
                DB::raw('SUM(od.qty) as sold_qty'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as total_discount_given'),
                DB::raw('SUM((COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty) as actual_profit'),
            ])
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('actual_profit')
            ->limit(5)
            ->get();

            // ── 5. Chuẩn bị Dữ liệu để gửi cho AI ──────────────────────────────
            $catInfo = $categoryId ? "Lọc theo danh mục ID {$categoryId}" : "Tất cả danh mục";
            $dataSummary = [
                'period' => [
                    'start' => $startDate->format('d/m/Y'),
                    'end' => $endDate->format('d/m/Y'),
                    'filter' => $catInfo
                ],
                'kpis' => [
                    'gross_revenue' => number_format($grossRevenue, 0, ',', '.') . '₫',
                    'net_revenue' => number_format($netRevenue, 0, ',', '.') . '₫',
                    'cogs' => number_format($cogs, 0, ',', '.') . '₫',
                    'gross_profit' => number_format($grossProfit, 0, ',', '.') . '₫',
                    'profit_margin' => $profitMargin . '%',
                    'aov' => number_format($aov, 0, ',', '.') . '₫',
                    'order_count' => $orderCount,
                    'product_discount' => number_format($productDiscount, 0, ',', '.') . '₫',
                    'order_voucher_discount' => number_format($orderDiscount, 0, ',', '.') . '₫',
                    'total_promotions' => number_format($totalPromotion, 0, ',', '.') . '₫',
                ],
                'payments' => $paymentBreakdown->map(fn($p) => [
                    'method' => $p->payment_method === 'cod' ? 'COD' : ($p->payment_method === 'vnpay' ? 'VNPay' : $p->payment_method),
                    'total' => number_format($p->total, 0, ',', '.') . '₫'
                ])->toArray(),
                'top_products' => $topProducts->map(fn($p) => [
                    'name' => $p->product_name,
                    'sold_qty' => $p->sold_qty,
                    'net_revenue' => number_format($p->net_revenue, 0, ',', '.') . '₫',
                    'gross_profit' => number_format($p->gross_profit, 0, ',', '.') . '₫',
                ])->toArray(),
                'discount_analysis' => $discountProducts->map(fn($d) => [
                    'name' => $d->product_name,
                    'sold_qty' => $d->sold_qty,
                    'total_discount_given' => number_format($d->total_discount_given, 0, ',', '.') . '₫',
                    'actual_profit' => number_format($d->actual_profit, 0, ',', '.') . '₫',
                ])->toArray(),
            ];

            // ── 6. Cấu hình Prompt chuyên sâu theo loại Phân tích ────────────────
            $promptTypeDesc = '';
            $analysisFocus = '';
            switch ($type) {
                case 'general':
                    $promptTypeDesc = 'Phân tích Sức khỏe Tài chính và Hiệu suất bán hàng chung.';
                    $analysisFocus = 'Hãy đánh giá tăng trưởng doanh số, cơ cấu nguồn thu nhập, tính ổn định tài chính, và các chỉ số cốt lõi (Net Revenue, Gross Profit, Profit Margin). Chỉ ra điểm sáng và các nguy cơ hiện hữu.';
                    break;
                case 'profit':
                    $promptTypeDesc = 'Phân tích Biên Lợi nhuận & Tối ưu hóa Dòng sản phẩm.';
                    $analysisFocus = 'Hãy đi sâu vào cấu trúc giá thành sản phẩm (COGS) so với doanh thu thuần. Phân tích hiệu suất sinh lời của Top sản phẩm, chỉ ra những sản phẩm có biên lợi nhuận cao cần đẩy mạnh và sản phẩm biên lợi nhuận thấp cần điều chỉnh hoặc thanh lý.';
                    break;
                case 'discount':
                    $promptTypeDesc = 'Đánh giá hiệu quả các chiến dịch Giảm giá & Khuyến mãi.';
                    $analysisFocus = 'Phân tích ROI của việc giảm giá sản phẩm và voucher. Liệu việc giảm giá có kích cầu tăng trưởng thực tế hay đang làm sụt giảm lợi nhuận nghiêm trọng? So sánh giữa số tiền đã chi cho khuyến mãi và Lợi nhuận thực tế đạt được.';
                    break;
                case 'growth':
                    $promptTypeDesc = 'Đề xuất chiến lược Tăng trưởng doanh thu và Tối ưu hóa Dòng tiền.';
                    $analysisFocus = 'Dựa trên phương thức thanh toán khách hàng chuộng dùng (COD vs VNPAY) và AOV hiện tại, hãy đề xuất 3-4 hành động cụ thể để tăng giá trị đơn hàng trung bình (AOV), tối ưu hóa tốc độ quay vòng dòng tiền thực tế, và dự báo hướng phát triển ngắn hạn.';
                    break;
            }

            $systemPrompt = <<<PROMPT
Bạn là Giám đốc Tài chính (CFO) kiêm Chuyên gia Tư vấn Tài chính Doanh nghiệp cao cấp của hệ thống cửa hàng nước giải khát LanShop.
Nhiệm vụ của bạn là đưa ra một báo cáo phân tích tài chính cực kỳ chuyên nghiệp, thực tế, sâu sắc và mang tính hành động cao dựa trên dữ liệu thật được cung cấp.

YÊU CẦU TRÌNH BÀY (BẮT BUỘC):
1. Ngôn ngữ: Tiếng Việt, văn phong chuyên nghiệp, súc tích, lập luận chặt chẽ của CFO.
2. Định dạng: Sử dụng Markdown phong phú (sử dụng in đậm cho số liệu, bullet points rõ ràng, kẻ bảng khi cần, dùng blockquote để nhấn mạnh).
3. KHÔNG chào hỏi rườm rà ở đầu (như "Kính gửi quý khách..."). Hãy đi thẳng vào phần tiêu đề và phân tích.
4. Cấu trúc bài viết gồm:
   - **Tóm tắt điều hành (Executive Summary)** (1-2 câu cực kỳ cô đọng).
   - **Phân tích chi tiết & Số liệu minh chứng** (phải trích dẫn chính xác số liệu trong JSON).
   - **Cảnh báo rủi ro / Điểm cần lưu ý** (nêu rõ các điểm nguy hại).
   - **Hành động đề xuất (Action Items)** (phải ghi rõ 3-4 đầu việc thiết thực).

Loại phân tích yêu cầu: {$promptTypeDesc}
Trọng tâm phân tích: {$analysisFocus}

DỮ LIỆU CỬA HÀNG THỰC TẾ:
```json
{$this->jsonEncodePretty($dataSummary)}
```
PROMPT;

            $gemini = app(\App\Services\Chatbot\GeminiClient::class);
            $history = [
                ['role' => 'user', 'content' => 'Hãy tiến hành phân tích báo cáo tài chính của LanShop ngay lập tức theo đúng dữ liệu đã gửi.']
            ];

            $analysisResult = $gemini->generate($history, $systemPrompt);

            return response()->json([
                'success' => true,
                'analysis' => $analysisResult,
            ]);

        } catch (\Throwable $e) {
            Log::error('aiAnalyze: ' . $e->getMessage());

            $fallbackAnalysis = <<<ANALYSIS
## Phân tích tài chính dự phòng
- Doanh thu thuần trong kỳ là **{$this->formatCurrency($grossRevenue)}** với lợi nhuận gộp **{$this->formatCurrency($grossProfit)}**.
- Biên lợi nhuận đạt **{$this->formatPercent($profitMargin)}**; số lượng đơn hàng là **{$orderCount}** với AOV **{$this->formatCurrency($aov)}**.
- Hệ thống AI đang bận, nên bản phân tích này được tạo từ dữ liệu nội bộ và cần được đối chiếu với báo cáo chi tiết trước khi ra quyết định.
ANALYSIS;

            return response()->json([
                'success' => true,
                'analysis' => $fallbackAnalysis,
                'message' => 'Hệ thống AI đang bận, đã dùng bản phân tích dự phòng từ dữ liệu nội bộ.'
            ]);
        }
    }

    private function jsonEncodePretty($data)
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    private function formatCurrency($value): string
    {
        return number_format((float) $value, 0, ',', '.') . '₫';
    }

    private function formatPercent($value): string
    {
        return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',') . '%';
    }

    /**
     * Resolve start/end dates from request.
     * Supports: today, 7days, 30days, 3months, this_month, last_month, custom (start_date + end_date).
     * @return array [Carbon $start, Carbon $end]
     */
    private function resolveDateRange(Request $request): array
    {
        $range = $request->input('date_range', '30days');

        switch ($range) {
            case 'today':
                return [Carbon::today(), Carbon::today()];
            case '7days':
                return [Carbon::now()->subDays(6)->startOfDay(), Carbon::today()];
            case '3months':
                return [Carbon::now()->subMonths(3)->startOfDay(), Carbon::today()];
            case 'this_month':
                return [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];
            case 'last_month':
                return [
                    Carbon::now()->subMonth()->startOfMonth(),
                    Carbon::now()->subMonth()->endOfMonth(),
                ];
            case 'custom':
                $start = $request->input('start_date')
                    ? Carbon::parse($request->input('start_date'))->startOfDay()
                    : Carbon::now()->subDays(29)->startOfDay();
                $end = $request->input('end_date')
                    ? Carbon::parse($request->input('end_date'))->endOfDay()
                    : Carbon::today();
                return [$start, $end];
            default: // '30days'
                return [Carbon::now()->subDays(29)->startOfDay(), Carbon::today()];
        }
    }

    /**
     * Tính toán KPIs tài chính cho một khoảng thời gian cụ thể (cố định/tùy chỉnh).
     */
    private function getPeriodStats($startDate, $endDate, $categoryId = null): array
    {
        $baseQuery = Order::whereIn('status', self::COMPLETED_STATUS)
            ->whereBetween('created_at', [$startDate->startOfDay()->copy(), $endDate->endOfDay()->copy()]);

        if ($categoryId) {
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->join('products as p', 'p.id', '=', 'od.product_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->where('p.category_id', $categoryId);

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as net_revenue'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            $orderDiscount = 0;
        } else {
            $detailsQuery = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at');

            $agg = $detailsQuery->select([
                DB::raw('COUNT(DISTINCT o.id) as order_count'),
                DB::raw('SUM(COALESCE(od.price_at_purchase, od.price, 0) * od.qty) as gross_revenue'),
                DB::raw('SUM((COALESCE(od.price_at_purchase, od.price, 0) - COALESCE(od.final_price, od.price, 0)) * od.qty) as product_discount'),
                DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as subtotal_after_product_discount'),
                DB::raw('SUM(COALESCE(od.cost_at_purchase, 0) * od.qty) as cogs'),
            ])->first();

            $orderDiscount = $baseQuery->sum('discount_total') ?? 0;
        }

        $grossRevenue    = (float) ($agg->gross_revenue ?? 0);
        $productDiscount = (float) ($agg->product_discount ?? 0);
        $totalPromotion  = $productDiscount + $orderDiscount;
        $orderCount      = (int) ($agg->order_count ?? 0);
        $cogs            = (float) ($agg->cogs ?? 0);

        if ($categoryId) {
            $netRevenue = (float) ($agg->net_revenue ?? 0);
        } else {
            $subtotal   = (float) ($agg->subtotal_after_product_discount ?? 0);
            $netRevenue = $subtotal - $orderDiscount;
        }

        $grossProfit     = $netRevenue - $cogs;
        $profitMargin    = ($netRevenue > 0) ? round(($grossProfit / $netRevenue) * 100, 2) : 0;
        $aov             = ($orderCount > 0) ? round($netRevenue / $orderCount, 0) : 0;

        // Tìm sản phẩm đóng góp lớn nhất
        $topProductRow = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('p.category_id', $categoryId);
            })
            ->select('p.name', DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as revenue'))
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('revenue')
            ->first();

        // Tìm danh mục đóng góp lớn nhất
        $topCategoryRow = DB::table('orderdetail as od')
            ->join('order as o', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->whereIn('o.status', self::COMPLETED_STATUS)
            ->whereBetween('o.created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->whereNull('o.deleted_at')
            ->whereNull('od.deleted_at')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('p.category_id', $categoryId);
            })
            ->select('c.name', DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as revenue'))
            ->groupBy('c.id', 'c.name')
            ->orderByDesc('revenue')
            ->first();

        return [
            'grossRevenue' => $grossRevenue,
            'productDiscount' => $productDiscount,
            'orderDiscount' => $orderDiscount,
            'totalPromotion' => $totalPromotion,
            'netRevenue' => $netRevenue,
            'cogs' => $cogs,
            'grossProfit' => $grossProfit,
            'profitMargin' => $profitMargin,
            'aov' => $aov,
            'orderCount' => $orderCount,
            'topProductName' => $topProductRow ? $topProductRow->name : 'N/A',
            'topProductRevenue' => $topProductRow ? (float)$topProductRow->revenue : 0,
            'topCategoryName' => $topCategoryRow ? $topCategoryRow->name : 'N/A',
            'topCategoryRevenue' => $topCategoryRow ? (float)$topCategoryRow->revenue : 0,
        ];
    }

    /**
     * Tự động sinh báo cáo tổng quan bằng AI (Executive Summary) so sánh với kỳ trước.
     */
    public function aiSummary(Request $request)
    {
        try {
            [$startDate, $endDate] = $this->resolveDateRange($request);
            $categoryId = $request->input('category_id');

            // Tính số ngày của kỳ hiện tại
            $days = $startDate->diffInDays($endDate) + 1;
            
            // Kỳ trước
            $prevStartDate = $startDate->copy()->subDays($days);
            $prevEndDate = $startDate->copy()->subSecond();

            $currentStats = $this->getPeriodStats($startDate, $endDate, $categoryId);
            $prevStats = $this->getPeriodStats($prevStartDate, $prevEndDate, $categoryId);

            // Tính % tăng trưởng
            $grossGrowth = $prevStats['grossRevenue'] > 0 
                ? round((($currentStats['grossRevenue'] - $prevStats['grossRevenue']) / $prevStats['grossRevenue']) * 100, 2) 
                : 0;
            $netGrowth = $prevStats['netRevenue'] > 0 
                ? round((($currentStats['netRevenue'] - $prevStats['netRevenue']) / $prevStats['netRevenue']) * 100, 2) 
                : 0;
            $orderGrowth = $prevStats['orderCount'] > 0 
                ? round((($currentStats['orderCount'] - $prevStats['orderCount']) / $prevStats['orderCount']) * 100, 2) 
                : 0;
            $aovGrowth = $prevStats['aov'] > 0 
                ? round((($currentStats['aov'] - $prevStats['aov']) / $prevStats['aov']) * 100, 2) 
                : 0;

            $catInfo = $categoryId ? "Lọc theo danh mục ID {$categoryId}" : "Tất cả danh mục";

            $dataSummary = [
                'filter_info' => $catInfo,
                'current_period' => [
                    'start_date' => $startDate->format('d/m/Y'),
                    'end_date' => $endDate->format('d/m/Y'),
                    'gross_revenue' => number_format($currentStats['grossRevenue'], 0, ',', '.') . '₫',
                    'net_revenue' => number_format($currentStats['netRevenue'], 0, ',', '.') . '₫',
                    'order_count' => $currentStats['orderCount'],
                    'aov' => number_format($currentStats['aov'], 0, ',', '.') . '₫',
                    'cogs' => number_format($currentStats['cogs'], 0, ',', '.') . '₫',
                    'gross_profit' => number_format($currentStats['grossProfit'], 0, ',', '.') . '₫',
                    'profit_margin' => $currentStats['profitMargin'] . '%',
                    'top_product' => $currentStats['topProductName'] . ' (' . number_format($currentStats['topProductRevenue'], 0, ',', '.') . '₫)',
                    'top_category' => $currentStats['topCategoryName'] . ' (' . number_format($currentStats['topCategoryRevenue'], 0, ',', '.') . '₫)',
                ],
                'previous_period' => [
                    'start_date' => $prevStartDate->format('d/m/Y'),
                    'end_date' => $prevEndDate->format('d/m/Y'),
                    'gross_revenue' => number_format($prevStats['grossRevenue'], 0, ',', '.') . '₫',
                    'net_revenue' => number_format($prevStats['netRevenue'], 0, ',', '.') . '₫',
                    'order_count' => $prevStats['orderCount'],
                    'aov' => number_format($prevStats['aov'], 0, ',', '.') . '₫',
                    'cogs' => number_format($prevStats['cogs'], 0, ',', '.') . '₫',
                    'gross_profit' => number_format($prevStats['grossProfit'], 0, ',', '.') . '₫',
                    'profit_margin' => $prevStats['profitMargin'] . '%',
                ],
                'growth_rates' => [
                    'gross_revenue_growth' => $grossGrowth . '%',
                    'net_revenue_growth' => $netGrowth . '%',
                    'order_count_growth' => $orderGrowth . '%',
                    'aov_growth' => $aovGrowth . '%',
                ]
            ];

            $systemPrompt = <<<PROMPT
Bạn là Chuyên gia phân tích tài chính AI chuyên nghiệp (CFO AI Analyst) của cửa hàng LanShop.
Nhiệm vụ của bạn là sinh ra một đoạn **Tóm tắt điều hành (AI Executive Summary)** ngắn gọn, súc tích bằng Tiếng Việt dựa trên dữ liệu so sánh 2 kỳ được cung cấp.

YÊU CẦU TRÌNH BÀY (BẮT BUỘC):
1. KHÔNG chào hỏi rườm rà. Đi thẳng vào nội dung phân tích dạng Markdown.
2. Trình bày dưới dạng bullet points rõ ràng.
3. Bôi đậm các chỉ số tài chính cốt lõi (Doanh thu thuần, Tăng trưởng, AOV, Lợi nhuận gộp).
4. Nội dung tóm tắt phải bao gồm:
   - Tổng quan doanh thu thuần và mức độ tăng trưởng (tăng/giảm bao nhiêu %) so với kỳ trước.
   - Nhận định về sự thay đổi của số lượng đơn hàng và giá trị đơn hàng trung bình (AOV).
   - Đánh giá biên lợi nhuận gộp và mức độ đóng góp của dòng sản phẩm/danh mục nổi bật nhất.
   - 1 câu khuyến nghị nhanh cho nhà quản lý.
5. Số liệu báo cáo phải khớp chính xác 100% với dữ liệu JSON được cung cấp bên dưới, tuyệt đối không tự bịa ra số.

DỮ LIỆU BÁO CÁO:
```json
{$this->jsonEncodePretty($dataSummary)}
```
PROMPT;

            $gemini = app(\App\Services\Chatbot\GeminiClient::class);
            $history = [
                ['role' => 'user', 'content' => 'Hãy sinh tóm tắt phân tích tài chính (Executive Summary) cho kỳ này ngay lập tức.']
            ];

            $summaryResult = $gemini->generate($history, $systemPrompt);

            return response()->json([
                'success' => true,
                'summary' => $summaryResult
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('aiSummary fallback: ' . $e->getMessage());

            $fallbackSummary = <<<SUMMARY
## Tóm tắt điều hành
- Doanh thu thuần trong kỳ là **{$this->formatCurrency($currentStats['netRevenue'])}**, so với kỳ trước tăng/giảm **{$this->formatPercent($grossGrowth)}** về doanh thu tổng và **{$this->formatPercent($netGrowth)}** về doanh thu thuần.
- Số lượng đơn hàng đạt **{$currentStats['orderCount']}**, với AOV là **{$this->formatCurrency($currentStats['aov'])}**; mức tăng/giảm so với kỳ trước là **{$this->formatPercent($orderGrowth)}** đơn hàng và **{$this->formatPercent($aovGrowth)}** AOV.
- Biên lợi nhuận gộp đạt **{$currentStats['profitMargin']}%**; sản phẩm/danh mục nổi bật nhất là **{$currentStats['topProductName']}** với doanh thu **{$this->formatCurrency($currentStats['topProductRevenue'])}**.
- Khuyến nghị nhanh: tập trung tối ưu chi phí và tăng giá trị đơn hàng để duy trì lợi nhuận ổn định trong kỳ tới.
SUMMARY;

            return response()->json([
                'success' => true,
                'summary' => $fallbackSummary,
                'message' => 'Hệ thống AI đang bận, đã dùng bản tóm tắt dự phòng từ dữ liệu nội bộ.'
            ]);
        }
    }

    /**
     * Hỏi đáp dữ liệu doanh thu bằng ngôn ngữ tự nhiên (Natural Language Query - NLQ).
     * Phiên bản chuyên sâu: đầy đủ schema, rate-limiting, context ngày, conversation-aware.
     */
    public function aiQuery(Request $request)
    {
        try {
            $question = trim($request->input('question', ''));
            if (empty($question)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng nhập câu hỏi.'
                ], 400);
            }

            if (mb_strlen($question) > 500) {
                return response()->json([
                    'success' => false,
                    'message' => 'Câu hỏi quá dài. Vui lòng rút gọn trong 500 ký tự.'
                ], 400);
            }

            // ── Rate limiting: tối đa 20 yêu cầu / phiên làm việc (1 giờ) ──────
            $rateLimitKey = 'nlq_rate_limit_' . session()->getId();
            $requestCount = \Illuminate\Support\Facades\Cache::get($rateLimitKey, 0);
            if ($requestCount >= 20) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn đã sử dụng quá nhiều câu hỏi trong giờ này (tối đa 20 câu/giờ). Vui lòng thử lại sau.'
                ], 429);
            }
            \Illuminate\Support\Facades\Cache::put($rateLimitKey, $requestCount + 1, now()->addHour());

            // Step 1: Dùng Gemini để sinh SQL Query dựa trên schema đầy đủ
            $today = Carbon::now()->format('Y-m-d');
            $thisMonth = Carbon::now()->format('Y-m');
            $schemaDescription = <<<SCHEMA
== THÔNG TIN THỜI GIAN HIỆN TẠI ==
- Ngày hôm nay: {$today}
- Tháng hiện tại: {$thisMonth}
- Hãy sử dụng CURDATE(), NOW(), DATE_FORMAT(), MONTH(), YEAR() khi cần lọc theo thời gian.

== SCHEMA DATABASE ==

Bảng `order` (Thông tin đơn hàng):
- `id` (int, khóa chính)
- `user_id` (int, khóa ngoại người đặt hàng)
- `name` (varchar): Tên người nhận hàng
- `email` (varchar): Email người nhận
- `phone` (varchar): Số điện thoại người nhận
- `address` (text): Địa chỉ giao hàng
- `status` (int): 0 = Chờ xác nhận, 1 = Đã xác nhận, 2 = Đang giao, 3 = Đã giao (ĐÂY LÀ ĐƠN THÀNH CÔNG - dùng để tính doanh thu), 4 = Đã hủy, 5 = Hoàn hàng.
- `payment` (varchar): Phương thức thanh toán ('cod' = Tiền mặt, 'vnpay' = VNPay, 'bank' = Chuyển khoản, 'wallet' = Ví điện tử)
- `shipping_fee` (decimal): Phí vận chuyển
- `discount_total` (decimal): Số tiền giảm giá voucher
- `voucher_code` (varchar): Mã voucher đã áp dụng
- `cancel_reason` (text): Lý do hủy đơn (chỉ có giá trị khi status = 4)
- `created_at` (datetime): Thời điểm tạo đơn hàng
- `created_by` (int): ID admin tạo đơn (nếu tạo thủ công)
- `deleted_at` (datetime, nullable): Đơn đã xóa mềm nếu NOT NULL

Bảng `orderdetail` (Chi tiết đơn hàng):
- `id` (int, khóa chính)
- `order_id` (int, khóa ngoại liên kết `order.id`)
- `product_id` (int, khóa ngoại liên kết `products.id`)
- `qty` (int): Số lượng mua
- `price` (decimal): Giá niêm yết gốc tại thời điểm mua
- `final_price` (decimal): Giá bán thực tế sau giảm giá sản phẩm. Đây là giá thực thu tiền khách.
- `cost_at_purchase` (decimal): Giá vốn tại thời điểm mua (snapshot, phản ánh chính xác lợi nhuận)
- `amount` (decimal): Thành tiền = final_price * qty (có thể dùng thay vì tính thủ công)
- `discount` (decimal): Số tiền giảm giá trên dòng sản phẩm
- `deleted_at` (datetime, nullable)

Bảng `products` (Thông tin sản phẩm):
- `id` (int, khóa chính)
- `category_id` (int, khóa ngoại liên kết `categories.id`)
- `brand_id` (int, khóa ngoại liên kết `brands.id`)
- `name` (varchar): Tên sản phẩm
- `slug` (varchar): Định danh URL
- `price_cost` (decimal): Giá vốn hiện tại
- `price_buy` (decimal): Giá bán hiện tại
- `qty` (int): Số lượng tồn kho hiện tại
- `status` (int): 1 = đang bán, 0 = ngừng bán
- `deleted_at` (datetime, nullable)

Bảng `categories` (Danh mục sản phẩm):
- `id` (int, khóa chính)
- `name` (varchar): Tên danh mục
- `parent_id` (int): 0 = danh mục cha, > 0 = danh mục con
- `status` (int): 1 = hoạt động
- `deleted_at` (datetime, nullable)

Bảng `brands` (Thương hiệu):
- `id` (int, khóa chính)
- `name` (varchar): Tên thương hiệu
- `status` (int): 1 = hoạt động

Bảng `users` (Người dùng):
- `id` (int, khóa chính)
- `username` (varchar): Tên đăng nhập
- `fullname` (varchar): Họ tên đầy đủ
- `email` (varchar)
- `roles` (varchar): 'admin' hoặc 'customer'
- `status` (int): 1 = hoạt động

== CÔNG THỨC NGHIỆP VỤ QUAN TRỌNG ==
- Doanh thu thuần 1 dòng chi tiết = COALESCE(od.final_price, od.price, 0) * od.qty
- Lợi nhuận gộp 1 dòng = (COALESCE(od.final_price, od.price, 0) - COALESCE(od.cost_at_purchase, 0)) * od.qty
- Đơn hàng hợp lệ tính doanh thu: o.status = 3 AND o.deleted_at IS NULL AND od.deleted_at IS NULL
- Đơn hàng đã hủy: o.status = 4 AND o.deleted_at IS NULL
SCHEMA;

            $sqlGeneratorPrompt = <<<PROMPT
Bạn là một AI chuyên sinh SQL Query chính xác cho MySQL, đóng vai kỹ sư dữ liệu của LanShop.
Dựa vào câu hỏi người dùng bằng tiếng Việt và Schema Database dưới đây, hãy sinh một câu lệnh SELECT trả lời chính xác câu hỏi đó.

{$schemaDescription}

QUY TẮC NGHIÊM NGẶT:
1. CHỈ sinh câu lệnh SELECT. Không bao giờ sinh INSERT, UPDATE, DELETE, DROP, ALTER, CREATE, TRUNCATE, GRANT, REVOKE.
2. Sử dụng đúng tên bảng và cột từ schema ở trên — không được bịa tên cột.
3. Mọi truy vấn đơn hàng thành công phải có điều kiện: `o.status = 3 AND o.deleted_at IS NULL`.
4. Mọi truy vấn chi tiết đơn hàng phải kết hợp: `AND od.deleted_at IS NULL`.
5. Câu hỏi về TOP sản phẩm/doanh mục: sử dụng GROUP BY + ORDER BY + LIMIT.
6. Câu hỏi về thời gian "tháng này": dùng `MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())`.
7. Câu hỏi về thời gian "hôm nay": dùng `DATE(o.created_at) = CURDATE()`.
8. Câu hỏi về thời gian "7 ngày qua": dùng `o.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)`.
9. Nếu truy vấn liên quan đến nhiều bảng, sử dụng JOIN hợp lý.
10. Trả về ĐÚNG một JSON object:
    {"sql": "SELECT ...", "explanation": "Mô tả ngắn về truy vấn"}
11. Nếu câu hỏi không thể trả lời bằng dữ liệu trong database, trả về:
    {"sql": null, "message": "[lý do ngắn gọn tại sao không thể trả lời]"}
PROMPT;

            $gemini = app(\App\Services\Chatbot\GeminiClient::class);
            $generatorResponse = $gemini->generate([
                ['role' => 'user', 'content' => "Câu hỏi: \"{$question}\""]
            ], $sqlGeneratorPrompt);

            // Parse JSON từ AI
            $jsonString = trim($generatorResponse);
            if (preg_match('/^```json\s*(.*?)\s*```$/is', $jsonString, $matches)) {
                $jsonString = $matches[1];
            }
            
            $sqlData = json_decode($jsonString, true);
            $sql = $sqlData['sql'] ?? null;

            if (empty($sql)) {
                return response()->json([
                    'success' => true,
                    'answer' => $sqlData['message'] ?? 'Hệ thống chưa ghi nhận dữ liệu cho yêu cầu này'
                ]);
            }

            // Kiểm duyệt an toàn SQL (Security check)
            if (!preg_match('/^\s*select\s/i', $sql)) {
                return response()->json([
                    'success' => true,
                    'answer' => 'Yêu cầu không được chấp nhận vì lý do bảo mật (chỉ cho phép truy vấn dữ liệu).'
                ]);
            }

            $forbiddenKeywords = ['insert', 'update', 'delete', 'drop', 'alter', 'truncate', 'create', 'replace', 'grant', 'revoke', 'rename', 'lock tables', 'into outfile', 'into dumpfile'];
            foreach ($forbiddenKeywords as $word) {
                if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $sql)) {
                    return response()->json([
                        'success' => true,
                        'answer' => 'Yêu cầu không hợp lệ vì lý do bảo mật hệ thống.'
                    ]);
                }
            }

            // Áp dụng giới hạn cứng 50 dòng để bảo vệ bộ nhớ
            $safeSql = "SELECT * FROM (" . rtrim($sql, ';') . ") as subquery_nlq LIMIT 50";

            try {
                $rawData = DB::select($safeSql);
            } catch (\Throwable $dbException) {
                \Illuminate\Support\Facades\Log::warning('NLQ SQL failure: ' . $dbException->getMessage() . ' | SQL: ' . $sql);
                return response()->json([
                    'success' => true,
                    'answer' => 'Hệ thống chưa ghi nhận dữ liệu cho yêu cầu này'
                ]);
            }

            if (empty($rawData)) {
                // Trả lời thông minh khi không có dữ liệu thay vì text trơn
                $emptyHints = [
                    'Dữ liệu thỏa mãn điều kiện câu hỏi chưa tồn tại trong hệ thống.',
                    'Có thể khoảng thời gian bạn hỏi chưa có đơn hàng nào được hoàn thành.',
                    'Thử thay đổi khoảng thời gian hoặc điều kiện lọc và hỏi lại.'
                ];
                return response()->json([
                    'success' => true,
                    'answer' => '> **📭 Không tìm thấy dữ liệu**\n\n' . implode('\n- ', array_merge([''], $emptyHints)),
                    'is_empty' => true
                ]);
            }

            // Step 2: Gửi kết quả thô lại cho Gemini để tổng hợp câu trả lời tự nhiên, chính xác
            $rowCount = count($rawData);
            $answerSynthesizerPrompt = <<<PROMPT
Bạn là CFO AI Analyst chuyên nghiệp của LanShop — hệ thống thương mại điện tử đồ uống.
Nhiệm vụ: Đọc dữ liệu thô từ database ({$rowCount} dòng) và trả lời câu hỏi của Admin bằng tiếng Việt, định dạng Markdown.

HÔM NAY LÀ: {$today}

CAM KẾT CHẤT LƯỢNG:
1. Mọi số liệu phải dựa 100% vào RAW DATA bên dưới — tuyệt đối không bịa, không suy diễn số không có trong data.
2. Định dạng số tiền: sử dụng dấu phân cách nghìn và ký hiệu ₫. Ví dụ: **1.250.000₫**.
3. Nếu dữ liệu có nhiều dòng (≥3), trình bày dưới dạng **bảng Markdown** để dễ đọc.
4. Nếu dữ liệu chỉ có 1-2 dòng, trình bày tóm tắt ngắn gọn.
5. Kết thúc câu trả lời bằng 1 dòng **💡 Nhận định ngắn** (1-2 câu) hoặc **💡 Khuyến nghị hành động** nếu có.
6. Không nhắc đến SQL, tên bảng, hay bất kỳ thông tin kỹ thuật nào — chỉ đưa ra thông tin nghiệp vụ.

CÂU HỎI CỦA ADMIN:
"{$question}"

DỮ LIỆU TRUY VẤN ({$rowCount} dòng):
```json
{$this->jsonEncodePretty($rawData)}
```
PROMPT;

            $finalAnswer = $gemini->generate([
                ['role' => 'user', 'content' => 'Hãy viết câu trả lời phân tích đầy đủ và chính xác.']
            ], $answerSynthesizerPrompt);

            return response()->json([
                'success' => true,
                'sql_explanation' => $sqlData['explanation'] ?? null,
                'row_count' => $rowCount,
                'answer' => $finalAnswer
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('aiQuery failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Hệ thống hỏi đáp AI đang bận. Vui lòng thử lại sau!',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Phân tích biến động dữ liệu bất thường (Anomaly & Variance Analysis) hôm nay so với trung bình 7 ngày trước.
     */
    public function aiAnomaly(Request $request)
    {
        try {
            $todayStart = Carbon::today()->startOfDay();
            $todayEnd = Carbon::today()->endOfDay();
            $past7Start = Carbon::today()->subDays(7)->startOfDay();
            $past7End = Carbon::today()->subDay()->endOfDay();

            // 1. Tính doanh thu hôm nay
            $todayRevenue = (float) DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$todayStart, $todayEnd])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->sum(DB::raw('COALESCE(od.final_price, od.price, 0) * od.qty'));

            $todayVoucher = (float) DB::table('order')
                ->whereIn('status', self::COMPLETED_STATUS)
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->whereNull('deleted_at')
                ->sum('discount_total');

            $todayNetRevenue = max(0.0, $todayRevenue - $todayVoucher);

            // 2. Tính tỷ lệ hủy đơn hôm nay
            $todayCancelled = DB::table('order')
                ->where('status', 4)
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->whereNull('deleted_at')
                ->count();
            $todayTotalOrders = DB::table('order')
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->whereNull('deleted_at')
                ->count();
            $todayCancelRate = $todayTotalOrders > 0 ? round(($todayCancelled / $todayTotalOrders) * 100, 2) : 0.0;

            // 3. Tính doanh thu trung bình 7 ngày trước
            $past7Revenue = (float) DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [$past7Start, $past7End])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->sum(DB::raw('COALESCE(od.final_price, od.price, 0) * od.qty'));

            $past7Voucher = (float) DB::table('order')
                ->whereIn('status', self::COMPLETED_STATUS)
                ->whereBetween('created_at', [$past7Start, $past7End])
                ->whereNull('deleted_at')
                ->sum('discount_total');

            $past7NetRevenue = max(0.0, $past7Revenue - $past7Voucher);
            $avg7DaysRevenue = round($past7NetRevenue / 7, 2);

            // 4. Tính tỷ lệ hủy đơn trung bình 7 ngày trước
            $past7Cancelled = DB::table('order')
                ->where('status', 4)
                ->whereBetween('created_at', [$past7Start, $past7End])
                ->whereNull('deleted_at')
                ->count();
            $past7TotalOrders = DB::table('order')
                ->whereBetween('created_at', [$past7Start, $past7End])
                ->whereNull('deleted_at')
                ->count();
            $avg7DaysCancelRate = $past7TotalOrders > 0 ? round(($past7Cancelled / $past7TotalOrders) * 100, 2) : 0.0;

            // Tính biến động
            $revenueVariance = $avg7DaysRevenue > 0 
                ? round((($todayNetRevenue - $avg7DaysRevenue) / $avg7DaysRevenue) * 100, 2) 
                : 0.0;
            
            $cancelVariancePct = $avg7DaysCancelRate > 0
                ? round((($todayCancelRate - $avg7DaysCancelRate) / $avg7DaysCancelRate) * 100, 2)
                : 0.0;
            $cancelVarianceAbs = round($todayCancelRate - $avg7DaysCancelRate, 2);

            $isAnomaly = false;
            $alertLevel = 'normal';
            $reason = [];

            if ($revenueVariance <= -20) {
                $isAnomaly = true;
                $alertLevel = 'red';
                $reason[] = "Doanh thu hôm nay sụt giảm mạnh (" . $revenueVariance . "%) so với trung bình 7 ngày trước.";
            } elseif ($revenueVariance >= 20) {
                $isAnomaly = true;
                $alertLevel = 'orange';
                $reason[] = "Doanh thu hôm nay tăng đột biến (" . $revenueVariance . "%) so với trung bình 7 ngày trước.";
            }

            if ($cancelVarianceAbs >= 5.0 || ($avg7DaysCancelRate > 0 && $cancelVariancePct >= 20)) {
                $isAnomaly = true;
                $alertLevel = 'red';
                $reason[] = "Tỷ lệ hủy đơn hôm nay tăng đáng báo động (" . $todayCancelRate . "% so với trung bình " . $avg7DaysCancelRate . "%).";
            }

            $analysisResult = '';

            if ($isAnomaly) {
                // Thu thập sâu dữ liệu hôm nay để gửi cho AI
                $todayCancelReasons = DB::table('order')
                    ->where('status', 4)
                    ->whereBetween('created_at', [$todayStart, $todayEnd])
                    ->whereNotNull('cancel_reason')
                    ->where('cancel_reason', '<>', '')
                    ->select('cancel_reason', DB::raw('count(*) as count'))
                    ->groupBy('cancel_reason')
                    ->get();

                $lowStockProducts = DB::table('products')
                    ->where('status', 1)
                    ->where('qty', '<=', 5)
                    ->select('name', 'qty')
                    ->limit(5)
                    ->get();

                $todayPayments = DB::table('order')
                    ->whereBetween('created_at', [$todayStart, $todayEnd])
                    ->whereNull('deleted_at')
                    ->select('payment', DB::raw('count(*) as count'))
                    ->groupBy('payment')
                    ->get()
                    ->pluck('count', 'payment')
                    ->toArray();

                $pastPayments = DB::table('order')
                    ->whereBetween('created_at', [$past7Start, $past7End])
                    ->whereNull('deleted_at')
                    ->select('payment', DB::raw('count(*) as count'))
                    ->groupBy('payment')
                    ->get()
                    ->pluck('count', 'payment')
                    ->toArray();

                $todayCatRevenue = DB::table('orderdetail as od')
                    ->join('order as o', 'o.id', '=', 'od.order_id')
                    ->join('products as p', 'p.id', '=', 'od.product_id')
                    ->join('categories as c', 'c.id', '=', 'p.category_id')
                    ->whereIn('o.status', self::COMPLETED_STATUS)
                    ->whereBetween('o.created_at', [$todayStart, $todayEnd])
                    ->whereNull('o.deleted_at')
                    ->whereNull('od.deleted_at')
                    ->select('c.name as category_name', DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as revenue'))
                    ->groupBy('c.id', 'c.name')
                    ->get()
                    ->pluck('revenue', 'category_name')
                    ->toArray();

                $pastCatRevenue = DB::table('orderdetail as od')
                    ->join('order as o', 'o.id', '=', 'od.order_id')
                    ->join('products as p', 'p.id', '=', 'od.product_id')
                    ->join('categories as c', 'c.id', '=', 'p.category_id')
                    ->whereIn('o.status', self::COMPLETED_STATUS)
                    ->whereBetween('o.created_at', [$past7Start, $past7End])
                    ->whereNull('o.deleted_at')
                    ->whereNull('od.deleted_at')
                    ->select('c.name as category_name', DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as revenue'))
                    ->groupBy('c.id', 'c.name')
                    ->get()
                    ->pluck('revenue', 'category_name')
                    ->toArray();

                $dataPayload = [
                    'anomalies_detected' => $reason,
                    'metrics' => [
                        'today_net_revenue' => number_format($todayNetRevenue, 0, ',', '.') . '₫',
                        'past_7days_avg_revenue' => number_format($avg7DaysRevenue, 0, ',', '.') . '₫',
                        'revenue_variance' => $revenueVariance . '%',
                        'today_cancel_rate' => $todayCancelRate . '%',
                        'past_7days_avg_cancel_rate' => $avg7DaysCancelRate . '%',
                        'cancel_rate_variance_abs' => $cancelVarianceAbs . '%',
                    ],
                    'stock_alerts' => $lowStockProducts->map(fn($p) => ['product_name' => $p->name, 'stock_left' => $p->qty])->toArray(),
                    'today_cancel_reasons' => $todayCancelReasons->map(fn($r) => ['reason' => $r->cancel_reason, 'count' => $r->count])->toArray(),
                    'payment_methods' => [
                        'today' => $todayPayments,
                        'past_7days_total' => $pastPayments
                    ],
                    'category_revenue' => [
                        'today' => $todayCatRevenue,
                        'past_7days_total' => $pastCatRevenue
                    ]
                ];

                $systemPrompt = <<<PROMPT
Bạn là CFO AI chuyên nghiệp của LanShop. 
Hệ thống phát hiện biến động dữ liệu bất thường hôm nay so với trung bình 7 ngày trước đó.
Nhiệm vụ của bạn là bóc tách dữ liệu để phân tích nguyên nhân gốc rễ và đề xuất hành động cụ thể cho admin.

YÊU CẦU BÁO CÁO:
1. Định dạng: Markdown rõ ràng, dùng bullet points và bôi đậm số liệu.
2. Nội dung cần phân tích:
   - Tại sao có biến động này? (Nếu sụt giảm doanh thu: do danh mục sản phẩm nào sụt giảm nhiều nhất? Có sản phẩm nào bị hết hàng không? Nếu tỷ lệ hủy tăng: phân tích lý do hủy đơn phổ biến. Có dấu hiệu lỗi cổng thanh toán không?).
   - Đưa ra kết luận ngắn về mức độ nghiêm trọng.
   - Đề xuất 2-3 hành động khắc phục ngay lập tức.
3. Số liệu trong bài phân tích phải khớp chính xác 100% với dữ liệu JSON được cung cấp, không bịa số.

DỮ LIỆU SO SÁNH BIẾN ĐỘNG:
```json
{$this->jsonEncodePretty($dataPayload)}
```
PROMPT;

                $gemini = app(\App\Services\Chatbot\GeminiClient::class);
                $analysisResult = $gemini->generate([
                    ['role' => 'user', 'content' => 'Hãy tiến hành phân tích sâu nguyên nhân biến động dữ liệu hôm nay.']
                ], $systemPrompt);
            }

            return response()->json([
                'success' => true,
                'anomaly' => $isAnomaly,
                'level' => $alertLevel,
                'revenue_variance' => $revenueVariance,
                'cancel_variance' => $cancelVarianceAbs,
                'message' => $isAnomaly ? implode(' ', $reason) : 'Dữ liệu vận hành ổn định. Doanh thu và tỷ lệ hủy đơn trong ngưỡng bình thường so với trung bình 7 ngày trước.',
                'analysis' => $analysisResult
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('aiAnomaly failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Hệ thống phân tích biến động đang bận. Vui lòng thử lại sau!',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Dự báo doanh thu ngắn hạn (Revenue Forecasting) dựa trên dữ liệu 90 ngày lịch sử và yếu tố mùa vụ.
     */
    public function aiForecast(Request $request)
    {
        try {
            $forecastDays = (int) $request->input('days', 7);
            if (!in_array($forecastDays, [7, 30])) {
                $forecastDays = 7;
            }

            // Lấy chuỗi dữ liệu doanh thu hàng ngày 90 ngày qua
            $historyData = DB::table('orderdetail as od')
                ->join('order as o', 'o.id', '=', 'od.order_id')
                ->whereIn('o.status', self::COMPLETED_STATUS)
                ->whereBetween('o.created_at', [Carbon::today()->subDays(90), Carbon::today()->subSecond()])
                ->whereNull('o.deleted_at')
                ->whereNull('od.deleted_at')
                ->select(DB::raw('DATE(o.created_at) as date'), DB::raw('SUM(COALESCE(od.final_price, od.price, 0) * od.qty) as revenue'))
                ->groupBy(DB::raw('DATE(o.created_at)'))
                ->orderBy('date')
                ->get();

            // Lấy giảm giá voucher theo từng ngày để trừ
            $dailyDiscounts = DB::table('order')
                ->whereIn('status', self::COMPLETED_STATUS)
                ->whereBetween('created_at', [Carbon::today()->subDays(90), Carbon::today()->subSecond()])
                ->whereNull('deleted_at')
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(discount_total) as discount'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->get()
                ->keyBy('date');

            $historyArray = [];
            foreach ($historyData as $row) {
                $disc = isset($dailyDiscounts[$row->date]) ? (float) $dailyDiscounts[$row->date]->discount : 0.0;
                $net = max(0.0, (float)$row->revenue - $disc);
                $historyArray[] = [
                    'date' => $row->date,
                    'revenue' => $net
                ];
            }

            if (count($historyArray) < 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu lịch sử doanh thu chưa đủ tối thiểu 5 ngày để thực hiện dự báo.'
                ], 400);
            }

            $currentDateInfo = 'Hôm nay là ngày ' . Carbon::today()->format('d/m/Y') . '. Tháng này là tháng ' . Carbon::today()->month . '. Chuẩn bị bước sang đợt mua sắm ngày đôi hoặc dịp lễ hội nếu có.';

            $systemPrompt = <<<PROMPT
Bạn là Chuyên gia Khoa học Dữ liệu kiêm CFO AI của LanShop. 
Nhiệm vụ của bạn là phân tích chuỗi số liệu doanh thu lịch sử hàng ngày trong 90 ngày qua và dự báo doanh thu cho {$forecastDays} ngày tiếp theo.

YÊU CẦU TÍNH TOÁN & DỰ BÁO:
1. Áp dụng thuật toán dự báo chuỗi thời gian (như Holt-Winters hoặc phân tích xu hướng + mùa vụ) để tính toán điểm doanh thu dự báo (forecasted_revenue) kèm khoảng tin cậy (Confidence Interval) gồm cận dưới (lower_bound) và cận trên (upper_bound).
2. Lưu ý yếu tố ngày đôi (như 8/8, 9/9, 10/10) hoặc mùa vụ cuối tuần (thường doanh thu tăng 10-20% so với ngày thường).
3. Đảm bảo cận dưới <= doanh thu dự báo <= cận trên. Các số phải lớn hơn hoặc bằng 0.
4. Trả về đúng định dạng JSON có cấu trúc sau (không có ký tự nào ngoài JSON):
{
  "forecast": [
    {
      "date": "YYYY-MM-DD",
      "forecasted_revenue": 1500000,
      "lower_bound": 1100000,
      "upper_bound": 1900000
    },
    ... (đúng {$forecastDays} ngày tiếp theo)
  ],
  "insights": "Một đoạn phân tích ngắn (Markdown, tiếng Việt) giải thích xu hướng dự báo (ví dụ xu hướng tăng/giảm do yếu tố nào, sự kiện ngày đôi tác động thế nào, lời khuyên nhập kho hàng bán)."
}

THÔNG TIN NGỮ CẢNH:
{$currentDateInfo}

DỮ LIỆU LỊCH SỬ DOANH THU 90 NGÀY (DAILY HISTORICAL REVENUE):
```json
{$this->jsonEncodePretty($historyArray)}
```
PROMPT;

            $gemini = app(\App\Services\Chatbot\GeminiClient::class);
            $aiResponse = $gemini->generate([
                ['role' => 'user', 'content' => "Hãy tính toán và trả về kết quả dự báo doanh thu {$forecastDays} ngày tới dạng JSON."]
            ], $systemPrompt);

            $jsonString = trim($aiResponse);
            if (preg_match('/^```json\s*(.*?)\s*```$/is', $jsonString, $matches)) {
                $jsonString = $matches[1];
            }

            $forecastData = json_decode($jsonString, true);

            if (empty($forecastData['forecast'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể giải mã dữ liệu dự báo từ AI.',
                    'raw_response' => config('app.debug') ? $aiResponse : null
                ], 500);
            }

            return response()->json([
                'success' => true,
                'forecast' => $forecastData['forecast'],
                'insights' => $forecastData['insights'] ?? '',
                'history_last_7' => array_slice($historyArray, -7)
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('aiForecast failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Hệ thống dự báo doanh thu đang bận. Vui lòng thử lại sau!',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
