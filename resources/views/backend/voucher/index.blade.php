@extends('backend.layouts.app')

@section('title', 'Quản lý Voucher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quản lý Voucher</h3>
                </div>
                <div class="card-body">
                    <!-- Analytics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Tổng Voucher</h5>
                                    <h3>{{ $analytics['total_vouchers'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Voucher Hoạt động</h5>
                                    <h3>{{ $analytics['active_vouchers'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Tổng Sử dụng</h5>
                                    <h3>{{ number_format($analytics['total_redemptions']) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Tổng Giảm giá</h5>
                                    <h3>{{ number_format($analytics['total_discount']) }}đ</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Thống kê sử dụng Voucher theo tháng</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="usageChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Top Voucher hiệu quả</h5>
                                </div>
                                <div class="card-body">
                                    @if($analytics['top_vouchers']->count() > 0)
                                        @foreach($analytics['top_vouchers'] as $topVoucher)
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span>{{ $topVoucher->voucher->code ?? 'N/A' }}</span>
                                            <span class="badge bg-primary">{{ $topVoucher->redemptions }} lần</span>
                                        </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted">Chưa có dữ liệu</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters and Actions -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm voucher..." value="{{ request('search') }}">
                                <select name="type" class="form-select">
                                    <option value="">Tất cả loại</option>
                                    <option value="fixed" {{ request('type') == 'fixed' ? 'selected' : '' }}>Giảm giá cố định</option>
                                    <option value="percent" {{ request('type') == 'percent' ? 'selected' : '' }}>Giảm giá %</option>
                                    <option value="free_shipping" {{ request('type') == 'free_shipping' ? 'selected' : '' }}>Miễn phí vận chuyển</option>
                                    <option value="gift" {{ request('type') == 'gift' ? 'selected' : '' }}>Quà tặng</option>
                                </select>
                                <select name="status" class="form-select">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Hết hạn</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                                </select>
                                <button type="submit" class="btn btn-primary">Lọc</button>
                                <a href="{{ route('admin.voucher.index') }}" class="btn btn-secondary">Xóa lọc</a>
                            </form>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('admin.voucher.create') }}" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Tạo Voucher mới
                            </a>
                        </div>
                    </div>

                    <!-- Voucher Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Mã</th>
                                    <th>Tên</th>
                                    <th>Loại</th>
                                    <th>Giá trị</th>
                                    <th>Đã sử dụng</th>
                                    <th>Còn lại</th>
                                    <th>Hết hạn</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vouchers as $voucher)
                                <tr>
                                    <td>{{ $voucher->id }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $voucher->code }}</span>
                                    </td>
                                    <td>{{ $voucher->name }}</td>
                                    <td>
                                        @switch($voucher->type)
                                            @case('fixed')
                                                <span class="badge bg-success">Giảm {{ number_format($voucher->value) }}đ</span>
                                                @break
                                            @case('percent')
                                                <span class="badge bg-info">Giảm {{ $voucher->value }}%</span>
                                                @break
                                            @case('free_shipping')
                                                <span class="badge bg-warning">Miễn phí vận chuyển</span>
                                                @break
                                            @case('gift')
                                                <span class="badge bg-danger">Quà tặng</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($voucher->type === 'fixed' || $voucher->type === 'percent')
                                            {{ $voucher->type === 'percent' ? $voucher->value . '%' : number_format($voucher->value) . 'đ' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $voucher->used_quantity ?? 0 }}</td>
                                    <td>
                                        @if($voucher->remaining_quantity)
                                            {{ $voucher->remaining_quantity }}
                                        @else
                                            <span class="text-muted">Không giới hạn</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($voucher->expires_at)
                                            {{ \Carbon\Carbon::parse($voucher->expires_at)->format('d/m/Y') }}
                                            @if($voucher->expires_at < now())
                                                <br><small class="text-danger">Đã hết hạn</small>
                                            @endif
                                        @else
                                            <span class="text-muted">Không giới hạn</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($voucher->status && $voucher->expires_at > now())
                                            <span class="badge bg-success">Hoạt động</span>
                                        @elseif(!$voucher->status)
                                            <span class="badge bg-secondary">Không hoạt động</span>
                                        @else
                                            <span class="badge bg-danger">Hết hạn</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.voucher.show', $voucher) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.voucher.edit', $voucher) }}" class="btn btn-sm btn-warning" title="Chỉnh sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('admin.voucher.status', $voucher) }}" class="btn btn-sm {{ $voucher->status ? 'btn-secondary' : 'btn-success' }}" title="Thay đổi trạng thái">
                                                <i class="bi {{ $voucher->status ? 'bi-pause' : 'bi-play' }}"></i>
                                            </a>
                                            <form action="{{ route('admin.voucher.destroy', $voucher) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa voucher này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">Không có voucher nào</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($vouchers->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $vouchers->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly usage chart
    const ctx = document.getElementById('usageChart').getContext('2d');
    const monthlyData = @json($analytics['monthly_usage']);

    const labels = monthlyData.map(item => `${item.month}/${item.year}`);
    const usageCounts = monthlyData.map(item => item.count);
    const discountAmounts = monthlyData.map(item => item.total_discount);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số lần sử dụng',
                data: usageCounts,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                yAxisID: 'y',
            }, {
                label: 'Tổng giảm giá (VNĐ)',
                data: discountAmounts,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                yAxisID: 'y1',
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            stacked: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Thống kê sử dụng Voucher'
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Số lần sử dụng'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Tổng giảm giá (VNĐ)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});
</script>
@endsection