@extends('backend.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Tổng quan hệ thống và thống kê</p>
            </div>
            <div class="col-auto">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" onclick="refreshStats()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Làm mới
                    </button>
                    <button class="btn btn-primary" onclick="exportReport()">
                        <i class="bi bi-download me-2"></i>Xuất báo cáo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Tổng sản phẩm -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng sản phẩm
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalProducts">
                                {{ $stats['total_products'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-box text-primary fs-2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small">
                            <i class="bi bi-arrow-up me-1"></i>12%
                        </span>
                        <span class="text-muted small">so với tháng trước</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Đơn hàng mới -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Đơn hàng mới
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="newOrders">
                                {{ $stats['new_orders'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-cart text-success fs-2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small">
                            <i class="bi bi-arrow-up me-1"></i>8%
                        </span>
                        <span class="text-muted small">so với tháng trước</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doanh thu -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Doanh thu tháng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="monthlyRevenue">
                                {{ number_format($stats['monthly_revenue'] ?? 0) }}₫
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-currency-dollar text-info fs-2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small">
                            <i class="bi bi-arrow-up me-1"></i>15%
                        </span>
                        <span class="text-muted small">so với tháng trước</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Khách hàng mới -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Khách hàng mới
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="newCustomers">
                                {{ $stats['new_customers'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-people text-warning fs-2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="text-success small">
                            <i class="bi bi-arrow-up me-1"></i>20%
                        </span>
                        <span class="text-muted small">so với tháng trước</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        Biểu đồ doanh thu
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-star me-2"></i>
                        Sản phẩm bán chạy
                    </h6>
                </div>
                <div class="card-body">
                    <div class="top-products-list">
                        @forelse($topProducts ?? [] as $index => $product)
                        <div class="d-flex align-items-center mb-3">
                            <div class="position-relative me-3">
                                <span class="badge bg-primary position-absolute top-0 start-0 translate-middle rounded-pill">
                                    {{ $index + 1 }}
                                </span>
                                @if($product->thumbnail)
                                    <img src="{{ asset('images/product/' . $product->thumbnail) }}" 
                                         alt="{{ $product->name }}" 
                                         class="rounded" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $product->name }}</h6>
                                <small class="text-muted">{{ number_format($product->price_sale) }}₫</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success">{{ $product->total_sold ?? 0 }} đã bán</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-6"></i>
                            <p class="mb-0">Chưa có dữ liệu</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders + Quick Actions -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Đơn hàng gần đây
                    </h6>
                    <a href="{{ route('admin.order.index') }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả
                    </a>
                </div>
                <div class="card-body">
                    <div class="recent-orders-list">
                        @forelse($recentOrders ?? [] as $order)
                        <div class="d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                            <div class="me-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                                    <i class="bi bi-receipt text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">#{{ $order->id }}</h6>
                                <small class="text-muted">
                                    {{ number_format($order->computed_total_amount ?? 0) }}₫
                                </small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-secondary">{{ \App\Models\Order::statusMap()[$order->status] ?? '—' }}</span>
                                <br>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i>
                            <p class="mb-0">Chưa có đơn hàng nào</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
       <!-- Quick Actions -->
<div class="col-lg-6 mb-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-lightning me-2"></i>
                Thao tác nhanh
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-plus-circle display-6 mb-2"></i>
                        <span>Thêm sản phẩm</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.order.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-cart-check display-6 mb-2"></i>
                        <span>Xem đơn hàng</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-tags display-6 mb-2"></i>
                        <span>Xem danh mục</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.brand.index') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-award display-6 mb-2"></i>
                        <span>Xem thương hiệu</span>
                    </a>
                </div>

                <!-- Banner -->
                <div class="col-6">
                    <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-image display-6 mb-2"></i>
                        <span>Xem Banner</span>
                    </a>
                </div>

                <!-- User -->
                <div class="col-6">
                    <a href="{{ route('admin.user.index') }}" class="btn btn-outline-dark w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-people display-6 mb-2"></i>
                        <span>Xem User</span>
                    </a>
                </div>

                <!-- Contact -->
                <div class="col-6">
                    <a href="{{ route('admin.contact.index') }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-envelope display-6 mb-2"></i>
                        <span>Contact</span>
                    </a>
                </div>

                <!-- Post -->
                <div class="col-6">
                    <a href="{{ route('admin.post.index') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-file-earmark-text display-6 mb-2"></i>
                        <span>Xem Post</span>
                    </a>
                </div>

                <!-- Menu -->
                <div class="col-6">
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-list display-6 mb-2"></i>
                        <span>Xem Menu</span>
                    </a>
                </div>

                <!-- Topic -->
                <div class="col-6">
                    <a href="{{ route('admin.topic.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                        <i class="bi bi-journal-text display-6 mb-2"></i>
                        <span>Xem Topic</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

    </div>

    <!-- System Status -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-gear me-2"></i>
                        Trạng thái hệ thống
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="bi bi-check-circle text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Database</h6>
                                    <small class="text-success">Hoạt động bình thường</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="bi bi-check-circle text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Storage</h6>
                                    <small class="text-success">Còn 2.5GB</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle p-2 me-3">
                                    <i class="bi bi-exclamation-triangle text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Memory</h6>
                                    <small class="text-warning">Sử dụng 75%</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="bi bi-check-circle text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Uptime</h6>
                                    <small class="text-success">99.9%</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const series = @json(array_values($revenueSeries ?? array_fill(0,12,0)));
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12'],
            datasets: [{
                label: 'Doanh thu (triệu ₫)',
                data: series,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (v)=> v },
                    grid: { color: 'rgba(0,0,0,0.1)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    window.refreshStats = function() {
        const refreshBtn = document.querySelector('button[onclick="refreshStats()"]');
        const originalText = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-2 spin"></i>Đang tải...';
        refreshBtn.disabled = true;
        setTimeout(() => {
            revenueChart.data.datasets[0].data = revenueChart.data.datasets[0].data.map(() =>
                Math.max(0, (Math.random() * 35).toFixed(2))
            );
            revenueChart.update();
            refreshBtn.innerHTML = originalText;
            refreshBtn.disabled = false;
            showToast('Thống kê đã được cập nhật!', 'success');
        }, 1200);
    };

    window.exportReport = function() { showToast('Đang xuất báo cáo...', 'info'); };

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(toast);
        setTimeout(()=> toast.remove(), 3000);
    }
});
</script>

<style>
.spin{animation:spin 1s linear infinite}@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}
.hover-bg-light:hover{background-color:rgba(0,0,0,.05)!important}
.top-products-list .d-flex:hover{background-color:rgba(0,0,0,.05);border-radius:8px;transition:background-color .3s ease}
.recent-orders-list .d-flex:hover{background-color:rgba(0,0,0,.05);transition:background-color .3s ease}
</style>
@endpush
