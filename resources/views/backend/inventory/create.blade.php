@extends('backend.layouts.app')

@section('title', 'Nhập kho / Điều chỉnh')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <!-- Header -->
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-light rounded-circle p-2 me-3 shadow-sm">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <div>
                    <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Nhập kho / Điều chỉnh</h1>
                    <p class="text-muted mb-0">Cập nhật số lượng tồn kho thủ công.</p>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <!-- Form Card -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-dark py-3">
                    <h6 class="text-white mb-0 font-weight-bold"><i class="bi bi-pencil-square me-2"></i>Thông tin cập nhật</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.inventory.store') }}" method="POST" id="inventoryForm">
                        @csrf
                        <div class="row g-4">
                            <!-- Product -->
                            <div class="col-12">
                                <label class="form-label font-weight-bold">Sản phẩm <span class="text-danger">*</span></label>
                                <select name="product_id" id="product_id" class="form-select form-select-lg rounded-3 @error('product_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn sản phẩm --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} (Hiện tại: {{ $product->qty }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Variant -->
                            <div class="col-12" id="variant_container" style="display: none;">
                                <label class="form-label font-weight-bold">Biến thể (nếu có)</label>
                                <select name="variant_id" id="variant_id" class="form-select rounded-3">
                                    <option value="">Sản phẩm gốc (Không biến thể)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label font-weight-bold">Loại giao dịch <span class="text-danger">*</span></label>
                                <select name="type" class="form-select rounded-3" required>
                                    <option value="in">Nhập kho (+)</option>
                                    <option value="out">Xuất kho (-)</option>
                                    <option value="adjustment">Điều chỉnh (±)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label font-weight-bold">Số lượng thay đổi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="quantity" class="form-control form-control-lg rounded-3 @error('quantity') is-invalid @enderror" 
                                           placeholder="Ví dụ: 50 hoặc -10" required>
                                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <small class="text-muted">Dùng số âm để trừ kho nếu chọn 'Điều chỉnh'.</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label font-weight-bold">Ghi chú</label>
                                <textarea name="note" class="form-control rounded-3" rows="3" placeholder="Nhập lý do nhập/xuất hoặc mã phiếu..."></textarea>
                            </div>

                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-lg">
                                    <i class="bi bi-check-circle-fill me-2"></i>Lưu thay đổi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    const variantContainer = document.getElementById('variant_container');
    const variantSelect = document.getElementById('variant_id');

    async function loadVariants(productId) {
        if (!productId) {
            variantContainer.style.display = 'none';
            return;
        }

        try {
            const response = await fetch(`/admin/inventory/variants/${productId}`);
            const variants = await response.json();

            if (variants.length > 0) {
                variantSelect.innerHTML = '<option value="">-- Chọn biến thể --</option>';
                variants.forEach(v => {
                    variantSelect.innerHTML += `<option value="${v.id}">${v.name || v.type + ' ' + v.volume} (Hiện tại: ${v.qty})</option>`;
                });
                variantContainer.style.display = 'block';
            } else {
                variantContainer.style.display = 'none';
                variantSelect.innerHTML = '<option value="">Sản phẩm gốc (Không biến thể)</option>';
            }
        } catch (error) {
            console.error('Error fetching variants:', error);
        }
    }

    productSelect.addEventListener('change', (e) => loadVariants(e.target.value));

    // Auto-load if product_id is in URL
    if (productSelect.value) {
        loadVariants(productSelect.value);
    }
});
</script>
@endpush
@endsection
