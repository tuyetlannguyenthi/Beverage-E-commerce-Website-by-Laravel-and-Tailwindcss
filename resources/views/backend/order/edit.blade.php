@extends('backend.layouts.app')

@section('title', 'Cập nhật Đơn Hàng')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Cập nhật Đơn Hàng #{{ $order->id }}</h1>
                <p class="page-subtitle">Chỉnh sửa thông tin và sản phẩm trong đơn hàng</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.order.update', $order->id) }}" method="POST" id="orderForm">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <!-- Customer Information -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary"><i class="bi bi-person-circle me-2"></i>Thông tin nhận hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name', $order->name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required value="{{ old('phone', $order->phone) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $order->email) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $order->address) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Ghi chú đơn hàng</label>
                                <textarea name="note" class="form-control" rows="2">{{ old('note', $order->note) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary"><i class="bi bi-cart-check me-2"></i>Sản phẩm trong đơn</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Sản phẩm</th>
                                        <th>Giá</th>
                                        <th style="width: 120px;">Số lượng</th>
                                        <th>Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody id="orderItemsTable">
                                    <!-- Items will be loaded by JS -->
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Tổng tiền hàng:</td>
                                        <td class="ps-3"><span id="total_amount" class="fw-bold text-primary">0₫</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Settings -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary"><i class="bi bi-gear-fill me-2"></i>Thiết lập</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Trạng thái đơn hàng</label>
                            @php
                                $isFinalEdit = in_array($order->status, [\App\Models\Order::STATUS_DA_HUY, \App\Models\Order::STATUS_HOAN_HANG]);
                                $allowedEditStatuses = match((int)$order->status) {
                                    0 => [0, 1, 4],
                                    1 => [1, 2, 4],
                                    2 => [2, 3, 4],
                                    3 => [3, 5],
                                    4 => [4],
                                    5 => [5],
                                    default => [(int)$order->status]
                                };
                            @endphp
                            <select name="status" class="form-select" disabled>
                                @foreach(\App\Models\Order::statusMap() as $val => $label)
                                    <option value="{{ $val }}" 
                                        {{ $order->status == $val ? 'selected' : '' }}
                                        {{ !in_array($val, $allowedEditStatuses) ? 'disabled' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isFinalEdit)
                                <div class="form-text text-danger"><i class="bi bi-lock-fill me-1"></i>Đơn đã ở trạng thái cuối.</div>
                            @else
                                <div class="form-text text-muted"><i class="bi bi-info-circle me-1"></i>Để cập nhật trạng thái đơn hàng, vui lòng sử dụng chức năng trong trang Chi tiết.</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hình thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="cod" {{ $order->payment == 'cod' ? 'selected' : '' }}>Thanh toán khi nhận hàng (COD)</option>
                                <option value="vnpay" {{ $order->payment == 'vnpay' ? 'selected' : '' }}>Chuyển khoản (VNPay)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phí vận chuyển (₫)</label>
                            <input type="number" name="shipping_fee" id="shipping_fee" class="form-control" value="{{ $order->shipping_fee ?? 0 }}" min="0">
                        </div>
                    </div>
                    <div class="card-footer bg-light p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <span id="subtotal_display">0₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Phí vận chuyển:</span>
                            <span id="shipping_display">{{ number_format($order->shipping_fee ?? 0) }}₫</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">TỔNG CỘNG:</span>
                            <span class="fw-bold text-primary fs-5" id="final_total_display">0₫</span>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm">
                            <i class="bi bi-save2 me-2"></i>Lưu thay đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Remove Modal -->

@push('scripts')
<script>
// Hydrate initial items from PHP
let orderItems = [
    @foreach($order->details as $detail)
    {
        id: "{{ $detail->product_id }}", // Note: This might need adjustment if using variants
        name: "{{ $detail->product->name ?? 'Sản phẩm đã xóa' }}",
        variant: "{{ $detail->meta ?? '' }}",
        price: {{ $detail->price }},
        qty: {{ $detail->qty }},
        image: "{{ asset('images/product/' . ($detail->product->thumbnail ?? 'default.png')) }}"
    },
    @endforeach
];

document.addEventListener('DOMContentLoaded', function() {
    renderItems();
    
    document.getElementById('shipping_fee').addEventListener('input', function() {
        document.getElementById('shipping_display').innerText = numberFormat(this.value || 0) + '₫';
        calculateFinalTotal();
    });
});

function calculateFinalTotal() {
    let subtotal = 0;
    orderItems.forEach(item => subtotal += item.price * item.qty);
    const shipping = parseFloat(document.getElementById('shipping_fee').value) || 0;
    const finalTotal = subtotal + shipping;
    
    document.getElementById('subtotal_display').innerText = numberFormat(subtotal) + '₫';
    document.getElementById('final_total_display').innerText = numberFormat(finalTotal) + '₫';
    document.getElementById('total_amount').innerText = numberFormat(subtotal) + '₫';
}

function renderItems() {
    const container = document.getElementById('orderItemsTable');
    container.innerHTML = '';
    
    if (orderItems.length === 0) {
        container.innerHTML = '<tr><td colspan="5" class="text-center py-5 text-muted">Trống</td></tr>';
        calculateFinalTotal();
        return;
    }

    orderItems.forEach((item, index) => {
        const amount = item.price * item.qty;
        container.insertAdjacentHTML('beforeend', `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <img src="${item.image}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                        <div>
                            <div class="fw-bold">${item.name}</div>
                            <small class="text-muted">${item.variant}</small>
                        </div>
                    </div>
                </td>
                <td>${numberFormat(item.price)}₫</td>
                <td>
                    ${item.qty}
                </td>
                <td class="fw-bold">${numberFormat(amount)}₫</td>
            </tr>
        `);
    });
    calculateFinalTotal();
}

function numberFormat(num) { return new Intl.NumberFormat('vi-VN').format(num); }
</script>
@endpush
