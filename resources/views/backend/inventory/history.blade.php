@extends('backend.layouts.app')

@section('title', 'Lịch sử Biến động Kho')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-light rounded-circle p-2 me-3 shadow-sm">
            <i class="bi bi-arrow-left fs-4"></i>
        </a>
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Lịch sử Biến động Kho</h1>
            <p class="text-muted mb-0">Nhật ký chi tiết các giao dịch nhập xuất tồn.</p>
        </div>
    </div>

    <!-- Timeline Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="ps-4 py-3">Thời gian</th>
                        <th class="py-3">Sản phẩm</th>
                        <th class="py-3 text-center">Loại</th>
                        <th class="py-3 text-center">Thay đổi</th>
                        <th class="py-3">Người thực hiện</th>
                        <th class="py-3 pe-4">Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="font-weight-bold text-gray-900">{{ $movement->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $movement->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-2 bg-light me-2 border d-flex align-items-center justify-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-box small"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold">{{ $movement->product->name ?? 'N/A' }}</div>
                                    @if($movement->variant)
                                        <small class="text-primary">{{ $movement->variant->display_name }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if($movement->type == 'in')
                                <span class="badge rounded-pill bg-soft-success text-success px-3">Nhập kho</span>
                            @elseif($movement->type == 'out')
                                <span class="badge rounded-pill bg-soft-danger text-danger px-3">Xuất kho</span>
                            @else
                                <span class="badge rounded-pill bg-soft-info text-info px-3">Điều chỉnh</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="h6 mb-0 font-weight-bold {{ $movement->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs rounded-circle bg-gray-200 me-2 d-flex align-items-center justify-center" style="width: 24px; height: 24px;">
                                    <i class="bi bi-person small"></i>
                                </div>
                                <span>{{ $movement->user->name ?? 'Admin' }}</span>
                            </div>
                        </td>
                        <td class="pe-4">
                            <small class="text-muted italic">{{ $movement->note ?? '-' }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted italic">Chưa có lịch sử biến động nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 border-0">
            {{ $movements->links() }}
        </div>
    </div>
</div>

<style>
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
</style>
@endsection
