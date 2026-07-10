@extends('backend.layouts.app')

@section('title', 'Thùng rác Đơn hàng')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thùng rác Đơn hàng</h1>
                <p class="page-subtitle">Danh sách các đơn hàng đã bị xóa tạm thời</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-trash me-2"></i>Đơn hàng đã xóa</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="80">Mã</th>
                            <th>Khách hàng</th>
                            <th>Phone</th>
                            <th>Ngày đặt</th>
                            <th>Ngày xóa</th>
                            <th width="200" class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $order->name }}</div>
                                <small class="text-muted">{{ $order->email }}</small>
                            </td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.order.restore', $order->id) }}" 
                                       class="btn btn-outline-success btn-sm" 
                                       title="Khôi phục">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                    <form action="{{ route('admin.order.destroy', $order->id) }}" 
                                          method="POST" 
                                          style="display:inline-block;"
                                          onsubmit="return confirm('Xóa vĩnh viễn đơn hàng #{{ $order->id }}? Thao tác này không thể hoàn tác!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa vĩnh viễn">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                Thùng rác trống
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
        <div class="card-footer">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
