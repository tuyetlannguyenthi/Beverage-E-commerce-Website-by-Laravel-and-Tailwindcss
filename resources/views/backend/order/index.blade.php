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
                                    <select class="form-select form-select-sm status-select" data-id="{{ $order->id }}" style="max-width: 180px;"
                                            {{ $order->status == 3 ? 'disabled' : '' }}>
                                        <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>Đang xác nhận</option>
                                        <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>Đang giao</option>
                                        <option value="3" {{ $order->status == 3 ? 'selected' : '' }}>Đã giao</option>
                                    </select>
                                    @if($order->status == 3)
                                        <small class="text-muted ms-2" title="Đơn hàng đã giao, không thể thay đổi trạng thái">
                                            <i class="fa-solid fa-lock text-warning"></i>
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    {{-- Xem chi tiết --}}
                                    <a href="{{ route('admin.order.show', $order->id) }}" class="btn btn-outline-info btn-sm" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    {{-- Edit button (chỉ khi chưa giao) --}}
                                    @if($order->status != 3)
                                        <a href="{{ route('admin.order.edit', $order->id) }}" class="btn btn-outline-warning btn-sm" title="Cập nhật">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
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
                <div>{{ $orders->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 260px;';
        toast.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(toast);
        setTimeout(() => { toast.remove(); }, 3000);
    }

    document.querySelectorAll('.status-select').forEach(sel => {
        sel.addEventListener('change', async function () {
            const id = this.dataset.id;
            const status = this.value;
            this.disabled = true;
            try {
                const res = await fetch(`/admin/order/${id}/update`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: new URLSearchParams({ _method: 'PUT', status })
                });
                if (res.ok) {
                    showToast('Cập nhật trạng thái thành công!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('Cập nhật thất bại. Vui lòng thử lại!', 'danger');
                }
            } catch (e) {
                showToast('Có lỗi mạng. Vui lòng thử lại!', 'danger');
            } finally {
                this.disabled = false;
            }
        });
    });
});
</script>
@endpush
