@extends('backend.layouts.app')

@section('title', 'Thêm Đơn Hàng Mới')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thêm Đơn Hàng Mới</h1>
                <p class="page-subtitle">Tạo đơn hàng thủ công cho khách hàng</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.order.store') }}" method="POST" id="orderForm">
        @csrf
        <input type="hidden" name="order_items" id="order_items_json">
        
        <div class="row g-4">
            <!-- Customer Information -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary"><i class="bi bi-person-circle me-2"></i>Thông tin khách hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Chọn thành viên (Tùy chọn)</label>
                                <select class="form-select" id="user_select">
                                    <option value="">Khách vãng lai</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-phone="{{ $user->phone }}" data-address="{{ $user->address }}">
                                            {{ $user->name }} - {{ $user->phone }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="customer_name" class="form-control" required placeholder="Nhập tên khách hàng">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="customer_phone" class="form-control" required placeholder="Nhập số điện thoại">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" id="customer_email" class="form-control" placeholder="Nhập địa chỉ email">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea name="address" id="customer_address" class="form-control" rows="3" required placeholder="Nhập địa chỉ chi tiết"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Ghi chú đơn hàng</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Ghi chú thêm về đơn hàng này..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary"><i class="bi bi-cart-check me-2"></i>Sản phẩm trong đơn</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm
                        </button>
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
                                        <th class="text-end pe-4">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="orderItemsTable">
                                    <tr id="emptyRow">
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            Chưa có sản phẩm nào được chọn.
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Tổng tiền hàng:</td>
                                        <td colspan="2" class="ps-3"><span id="total_amount" class="fw-bold text-primary">0₫</span></td>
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
                            <label class="form-label fw-bold">Trạng thái đơn hàng <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="0" selected>Chờ xác nhận (Mặc định)</option>
                                <option value="1">Đã xác nhận</option>
                                <option value="2">Đang giao</option>
                                <option value="3">Đã giao</option>
                                <option value="4">Đã hủy</option>
                                <option value="5">Hoàn hàng</option>
                            </select>
                            <div class="form-text text-muted"><i class="bi bi-info-circle me-1"></i>Đơn tạo thủ công thường bắt đầu từ "Chờ xác nhận".</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hình thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                <option value="vnpay">Chuyển khoản (VNPay)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phí vận chuyển (₫)</label>
                            <input type="number" name="shipping_fee" id="shipping_fee" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="card-footer bg-light p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <span id="subtotal_display">0₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Phí vận chuyển:</span>
                            <span id="shipping_display">0₫</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">TỔNG CỘNG:</span>
                            <span class="fw-bold text-primary fs-5" id="final_total_display">0₫</span>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i>Tạo đơn hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm sản phẩm vào đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Chọn sản phẩm</label>
                    <select class="form-select" id="modal_product_select">
                        <option value="">-- Chọn sản phẩm --</option>
                        @foreach($products as $product)
                            @if($product->variants->count() > 0)
                                @foreach($product->variants as $variant)
                                    <option value="{{ $variant->id }}" 
                                            data-product-name="{{ $product->name }}" 
                                            data-variant-name="{{ $variant->type }} {{ $variant->volume }}"
                                            data-price="{{ $variant->price_sale ?? $variant->price_buy }}"
                                            data-image="{{ asset('images/product/' . $product->thumbnail) }}">
                                        {{ $product->name }} ({{ $variant->type }} {{ $variant->volume }}) - {{ number_format($variant->price_sale ?? $variant->price_buy) }}₫
                                    </option>
                                @endforeach
                            @else
                                <option value="p-{{ $product->id }}" 
                                        data-product-name="{{ $product->name }}" 
                                        data-variant-name=""
                                        data-price="{{ $product->price_sale ?? $product->price_buy }}"
                                        data-image="{{ asset('images/product/' . $product->thumbnail) }}">
                                    {{ $product->name }} - {{ number_format($product->price_sale ?? $product->price_buy) }}₫
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number" class="form-control" id="modal_qty" value="1" min="1">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="add_to_order_btn">Thêm vào đơn</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let orderItems = [];

document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user_select');
    const customerName = document.getElementById('customer_name');
    const customerPhone = document.getElementById('customer_phone');
    const customerEmail = document.getElementById('customer_email');
    const customerAddress = document.getElementById('customer_address');
    const addToOrderBtn = document.getElementById('add_to_order_btn');
    const orderForm = document.getElementById('orderForm');

    // Auto-fill customer info when selecting a user
    userSelect.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (this.value) {
            customerName.value = option.dataset.name;
            customerPhone.value = option.dataset.phone;
            customerEmail.value = option.dataset.email;
            customerAddress.value = option.dataset.address;
        } else {
            customerName.value = '';
            customerPhone.value = '';
            customerEmail.value = '';
            customerAddress.value = '';
        }
    });

    // Add item to order
    addToOrderBtn.addEventListener('click', function() {
        const select = document.getElementById('modal_product_select');
        const option = select.options[select.selectedIndex];
        const qty = parseInt(document.getElementById('modal_qty').value);
        
        if (!select.value) {
            alert('Vui lòng chọn sản phẩm');
            return;
        }

        const id = select.value;
        const name = option.dataset.productName;
        const variant = option.dataset.variantName;
        const price = parseFloat(option.dataset.price);
        const image = option.dataset.image;

        // Check if already exists
        const existing = orderItems.find(item => item.id === id);
        if (existing) {
            existing.qty += qty;
        } else {
            orderItems.push({ id, name, variant, price, qty, image });
        }

        renderItems();
        bootstrap.Modal.getInstance(document.getElementById('addProductModal')).hide();
        
        // Reset modal
        select.value = '';
        document.getElementById('modal_qty').value = '1';
    });

    // Update totals when shipping fee changes
    document.getElementById('shipping_fee').addEventListener('input', function() {
        document.getElementById('shipping_display').innerText = numberFormat(this.value || 0) + '₫';
        calculateFinalTotal();
    });

    orderForm.addEventListener('submit', function() {
        if (orderItems.length === 0) {
            alert('Vui lòng thêm ít nhất một sản phẩm');
            event.preventDefault();
            return;
        }
        document.getElementById('order_items_json').value = JSON.stringify(orderItems);
    });
});

function calculateFinalTotal() {
    let subtotal = 0;
    orderItems.forEach(item => {
        subtotal += item.price * item.qty;
    });
    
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
        container.innerHTML = '<tr id="emptyRow"><td colspan="5" class="text-center py-5 text-muted">Chưa có sản phẩm nào được chọn.</td></tr>';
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
                    <input type="number" class="form-control form-control-sm" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)">
                </td>
                <td class="fw-bold">${numberFormat(amount)}₫</td>
                <td class="text-end pe-4">
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `);
    });
    
    calculateFinalTotal();
}

function updateQty(index, qty) {
    orderItems[index].qty = parseInt(qty);
    renderItems();
}

function removeItem(index) {
    orderItems.splice(index, 1);
    renderItems();
}

function numberFormat(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}
</script>
@endpush
