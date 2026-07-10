@extends('backend.layouts.app')

@section('title', 'Chỉnh sửa Voucher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Chỉnh sửa Voucher: {{ $voucher->name }}</h3>
                    <a href="{{ route('admin.voucher.index') }}" class="btn btn-secondary float-end">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.voucher.update', $voucher) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Mã Voucher <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           id="code" name="code" value="{{ old('code', $voucher->code) }}" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Mã voucher duy nhất, không chứa khoảng trắng</div>
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label">Tên Voucher <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name', $voucher->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Mô tả</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description" name="description" rows="3">{{ old('description', $voucher->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="type" class="form-label">Loại Voucher <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Chọn loại voucher</option>
                                        <option value="fixed" {{ old('type', $voucher->type) == 'fixed' ? 'selected' : '' }}>Giảm giá cố định (VNĐ)</option>
                                        <option value="percent" {{ old('type', $voucher->type) == 'percent' ? 'selected' : '' }}>Giảm giá theo phần trăm (%)</option>
                                        <option value="free_shipping" {{ old('type', $voucher->type) == 'free_shipping' ? 'selected' : '' }}>Miễn phí vận chuyển</option>
                                        <option value="gift" {{ old('type', $voucher->type) == 'gift' ? 'selected' : '' }}>Quà tặng sản phẩm</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="valueField">
                                    <label for="value" class="form-label">Giá trị <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('value') is-invalid @enderror"
                                           id="value" name="value" value="{{ old('value', $voucher->value) }}" min="0" step="0.01">
                                    @error('value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text" id="valueHelp">Nhập giá trị voucher</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="min_order_amount" class="form-label">Giá trị đơn hàng tối thiểu</label>
                                    <input type="number" class="form-control @error('min_order_amount') is-invalid @enderror"
                                           id="min_order_amount" name="min_order_amount" value="{{ old('min_order_amount', $voucher->min_order_amount) }}" min="0">
                                    @error('min_order_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Đơn hàng phải đạt giá trị tối thiểu này để áp dụng voucher</div>
                                </div>

                                <div class="mb-3">
                                    <label for="max_discount_amount" class="form-label">Giảm giá tối đa</label>
                                    <input type="number" class="form-control @error('max_discount_amount') is-invalid @enderror"
                                           id="max_discount_amount" name="max_discount_amount" value="{{ old('max_discount_amount', $voucher->max_discount_amount) }}" min="0">
                                    @error('max_discount_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Giới hạn số tiền giảm giá tối đa (chỉ áp dụng cho %)</div>
                                </div>

                                <div class="mb-3">
                                    <label for="remaining_quantity" class="form-label">Số lượng còn lại</label>
                                    <input type="number" class="form-control @error('remaining_quantity') is-invalid @enderror"
                                           id="remaining_quantity" name="remaining_quantity" value="{{ old('remaining_quantity', $voucher->remaining_quantity) }}" min="0">
                                    @error('remaining_quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Để trống nếu không giới hạn số lượng</div>
                                </div>

                                <div class="mb-3">
                                    <label for="per_user_limit" class="form-label">Giới hạn sử dụng mỗi khách</label>
                                    <input type="number" class="form-control @error('per_user_limit') is-invalid @enderror"
                                           id="per_user_limit" name="per_user_limit" value="{{ old('per_user_limit', $voucher->per_user_limit) }}" min="1">
                                    @error('per_user_limit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Số lần mỗi khách hàng có thể sử dụng voucher này</div>
                                </div>

                                <div class="mb-3">
                                    <label for="customer_type" class="form-label">Đối tượng khách hàng <span class="text-danger">*</span></label>
                                    <select class="form-select @error('customer_type') is-invalid @enderror" id="customer_type" name="customer_type" required>
                                        <option value="">Chọn đối tượng</option>
                                        <option value="all" {{ old('customer_type', $voucher->customer_type) == 'all' ? 'selected' : '' }}>Tất cả khách hàng</option>
                                        <option value="new" {{ old('customer_type', $voucher->customer_type) == 'new' ? 'selected' : '' }}>Khách hàng mới</option>
                                        <option value="dormant" {{ old('customer_type', $voucher->customer_type) == 'dormant' ? 'selected' : '' }}>Khách hàng không hoạt động</option>
                                        <option value="vip" {{ old('customer_type', $voucher->customer_type) == 'vip' ? 'selected' : '' }}>Khách hàng VIP</option>
                                    </select>
                                    @error('customer_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="categoryField" style="display: none;">
                                    <label for="category_id" class="form-label">Danh mục sản phẩm</label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                        <option value="">Chọn danh mục</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $voucher->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Chỉ áp dụng cho voucher quà tặng</div>
                                </div>

                                <div class="mb-3">
                                    <label for="expires_at" class="form-label">Ngày hết hạn <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror"
                                           id="expires_at" name="expires_at" value="{{ old('expires_at', $voucher->expires_at ? \Carbon\Carbon::parse($voucher->expires_at)->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('expires_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input @error('status') is-invalid @enderror"
                                               type="checkbox" id="status" name="status" value="1" {{ old('status', $voucher->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">
                                            Kích hoạt voucher
                                        </label>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Cập nhật Voucher
                                </button>
                                <a href="{{ route('admin.voucher.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Hủy
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const valueField = document.getElementById('valueField');
    const valueInput = document.getElementById('value');
    const valueHelp = document.getElementById('valueHelp');
    const categoryField = document.getElementById('categoryField');
    const categorySelect = document.getElementById('category_id');

    function updateFormFields() {
        const selectedType = typeSelect.value;

        // Reset fields
        valueField.style.display = 'block';
        valueInput.required = true;
        categoryField.style.display = 'none';
        categorySelect.required = false;

        switch(selectedType) {
            case 'fixed':
                valueHelp.textContent = 'Nhập số tiền giảm giá cố định (VNĐ)';
                valueInput.min = '0';
                valueInput.step = '1';
                break;
            case 'percent':
                valueHelp.textContent = 'Nhập phần trăm giảm giá (0-100%)';
                valueInput.min = '0';
                valueInput.max = '100';
                valueInput.step = '0.1';
                break;
            case 'free_shipping':
                valueField.style.display = 'none';
                valueInput.required = false;
                valueInput.value = '';
                break;
            case 'gift':
                valueHelp.textContent = 'Nhập ID sản phẩm quà tặng';
                valueInput.min = '1';
                valueInput.step = '1';
                categoryField.style.display = 'block';
                categorySelect.required = true;
                break;
            default:
                valueField.style.display = 'none';
                valueInput.required = false;
        }
    }

    typeSelect.addEventListener('change', updateFormFields);
    updateFormFields(); // Initialize on page load
});
</script>
@endsection