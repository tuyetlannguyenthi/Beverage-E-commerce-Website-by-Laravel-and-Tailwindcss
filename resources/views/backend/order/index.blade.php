@extends('backend.layouts.app')

@section('title', 'Quản lý Đơn Hàng')

@section('content')
<div class="main-content order-page">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Đơn Hàng</h1>
                <p class="page-subtitle">Xem, cập nhật trạng thái và xóa đơn hàng</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.order.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Thêm đơn hàng
                </a>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.order.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tìm kiếm</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="query" class="form-control" placeholder="Tìm theo tên khách hàng..." value="{{ request('query') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Từ ngày</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Đến ngày</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2">
                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-filter me-1"></i>Lọc
                            </button>
                            <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary" title="Đặt lại">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Danh sách đơn hàng</h6>
            <a href="{{ route('admin.order.trash') }}" class="btn btn-outline-secondary btn-sm">Xem thùng rác</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="80">Mã</th>
                            <th>Tên khách</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Địa chỉ</th>
                            <th width="220">Trạng thái</th>
                            <th width="180">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->address }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @php
                                        $isFinal = in_array($order->status, [4, 5]);
                                        // Luồng chính: 0->1->2->3 (->5 hoàn hàng)
                                        // Hủy (4) có thể từ bất kỳ trạng thái nào trừ cuối
                                        // Các trạng thái hợp lệ tiếp theo từ trạng thái hiện tại
                                        $allowedNextStatuses = match((int)$order->status) {
                                            0 => [0, 1, 4],       // Chờ xác nhận -> Đã xác nhận hoặc Hủy
                                            1 => [1, 2, 4],       // Đã xác nhận -> Đang giao hoặc Hủy
                                            2 => [2, 3, 4],       // Đang giao -> Đã giao hoặc Hủy
                                            3 => [3, 5],          // Đã giao -> Hoàn hàng (không được hủy sau khi giao)
                                            4 => [4],             // Đã hủy - khóa
                                            5 => [5],             // Hoàn hàng - khóa
                                            default => [(int)$order->status]
                                        };
                                    @endphp
                                    <select class="form-select form-select-sm status-select" 
                                            data-id="{{ $order->id }}"
                                            data-current="{{ $order->status }}"
                                            style="max-width: 190px;"
                                            {{ $isFinal ? 'disabled' : '' }}>
                                        @foreach(\App\Models\Order::statusMap() as $val => $label)
                                            <option value="{{ $val }}" 
                                                {{ $order->status == $val ? 'selected' : '' }}
                                                {{ !in_array($val, $allowedNextStatuses) ? 'disabled' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($isFinal)
                                        <i class="bi bi-lock-fill ms-2 text-muted" title="Trạng thái cuối, không thể thay đổi"></i>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    {{-- Xem chi tiết --}}
                                    <a href="{{ route('admin.order.show', $order->id) }}" class="btn btn-outline-info btn-sm" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    {{-- Edit button (luôn cho phép sửa theo yêu cầu) --}}
                                    <a href="{{ route('admin.order.edit', $order->id) }}" class="btn btn-outline-warning btn-sm" title="Cập nhật">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    {{-- Xóa vào thùng rác --}}
                                    <form action="{{ route('admin.order.delete', $order->id) }}" method="GET" style="display:inline-block;" onsubmit="return confirm('Xóa đơn hàng #{{ $order->id }} vào thùng rác?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa vào thùng rác">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Chưa có đơn hàng</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($orders->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $orders->firstItem() }}–{{ $orders->lastItem() }} / {{ $orders->total() }}</div>
                <div>{{ $orders->appends(request()->all())->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';

    document.querySelectorAll('.status-select').forEach(sel => {
        // Store initial value when page loads
        sel.setAttribute('data-old-value', sel.value);

        sel.addEventListener('change', async function () {
            const id = this.dataset.id;
            const newStatus = parseInt(this.value);
            const oldStatus = parseInt(this.getAttribute('data-old-value'));
            
            // Hủy (4) và Hoàn hàng (5) yêu cầu nhập lý do -> chuyển sang trang chi tiết
            if (newStatus === 4 || newStatus === 5) {
                Swal.fire({
                    title: 'Cần nhập lý do',
                    html: newStatus === 4 
                        ? 'Vui lòng vào <b>trang chi tiết</b> để nhập lý do <b>hủy đơn</b>.'
                        : 'Vui lòng vào <b>trang chi tiết</b> để nhập lý do và phân loại <b>hoàn hàng</b>.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Đến chi tiết đơn hàng',
                    cancelButtonText: 'Đóng'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ url("admin/order") }}/' + id;
                    } else {
                        this.value = oldStatus;
                    }
                });
                return;
            }

            const statusLabels = @json(\App\Models\Order::statusMap());
            
            Swal.fire({
                title: 'Xác nhận cập nhật trạng thái?',
                html: `Chuyển sang: <b>${statusLabels[newStatus]}</b>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    this.disabled = true;
                    try {
                        const res = await fetch('{{ url("admin/order") }}/' + id + '/change-status', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ status: newStatus })
                        });
                        const data = await res.json();
                        if (data.success) {
                            Swal.fire({icon: 'success', title: 'Thành công', text: data.message, timer: 1500, showConfirmButton: false})
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Lỗi', data.message, 'error');
                            this.value = oldStatus;
                        }
                    } catch (e) {
                        Swal.fire('Lỗi', 'Có lỗi kết nối. Vui lòng thử lại!', 'error');
                        this.value = oldStatus;
                    } finally {
                        this.disabled = false;
                    }
                } else {
                    this.value = oldStatus;
                }
            });
        });
    });
});
</script>
@endpush
