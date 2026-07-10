@extends('backend.layouts.app')

@section('title', 'Quản lý Sản Phẩm')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Sản Phẩm</h1>
                <p class="page-subtitle">Quản lý tất cả sản phẩm trong hệ thống</p>
            </div>
            <div class="col-auto">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-lg me-2"></i>Thêm Sản Phẩm
                    </a>
                    <a href="{{ route('admin.product.import.form') }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>Import CSV
                    </a>
                    <a href="{{ route('admin.product.export.csv') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-file-earmark-arrow-down me-2"></i>Export CSV
                    </a>
                    <a href="{{ route('admin.product.trash') }}" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Thùng Rác
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
        <form action="{{ route('admin.product.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Tìm kiếm</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Tên sản phẩm, mô tả...">
                </div>
                <div class="col-md-2">
                    <label for="category" class="form-label">Danh mục</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="brand" class="form-label">Thương hiệu</label>
                    <select class="form-select" id="brand" name="brand">
                        <option value="">Tất cả thương hiệu</option>
                        @foreach($brands ?? [] as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <label for="status" class="form-label">Trạng thái</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tất cả</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
            </div>
        </div>

    <!-- Products Table Card -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-box me-2"></i>
                Danh sách sản phẩm
                <span class="badge bg-primary ms-2">{{ $products->total() }}</span>
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-danger btn-sm" id="bulkDelete">
                    <i class="bi bi-trash me-2"></i>Xóa đã chọn
                </button>
                <button type="button" class="btn btn-outline-success btn-sm" id="bulkActivate">
                    <i class="bi bi-check-circle me-2"></i>Kích hoạt
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="50">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th width="88">Ảnh</th>
                            <th width="260">Tên Sản Phẩm</th>
                            <th>Danh Mục</th>
                            <th>Thương Hiệu</th>

                            <th width="150">Giá</th>
                            <th width="90" class="text-center">Tồn Kho</th>
                            <th width="90" class="text-center">Voucher</th>
                            <th width="90">Trạng thái</th>
                            <th width="140">Chức năng</th>
                    </tr>
                </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input product-checkbox" type="checkbox" 
                                           value="{{ $product->id }}"
                                           data-delete-url="{{ route('admin.product.delete', ['product' => $product->id]) }}"
                                           data-status-url="{{ route('admin.product.status', ['product' => $product->id]) }}">
                                </div>
                            </td>
                            <td>
                                <div class="product-image">
                                    @if($product->thumbnail)
                                        <img src="{{ asset('images/product/' . $product->thumbnail) }}" 
                                             alt="{{ $product->name }}" 
                                             class="img-thumbnail" 
                                             style="width: 72px; height: 72px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                             style="width: 72px; height: 72px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="product-info">
                                    <h6 class="mb-1 fw-bold" style="font-size:.88rem;line-height:1.3">{{ $product->name }}</h6>
                                    <small class="text-muted">ID: {{ $product->id }}</small>
                                    @if($product->slug)
                                        <br><small class="text-muted text-truncate d-block" style="max-width:220px">{{ $product->slug }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($product->category)
                                    <span class="cell-strong">{{ $product->category->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($product->brand)
                                    <span class="cell-strong">{{ $product->brand->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                @if($product->has_variants)
                                    @php $range = $product->price_range; @endphp
                                    <div class="price-strong" style="font-size: 0.85rem;">
                                        {{ number_format($range['min_actual']) }}₫ - {{ number_format($range['max_actual']) }}₫
                                    </div>
                                    @if($range['has_sale'])
                                        <small class="text-muted text-decoration-line-through">
                                            {{ number_format($range['min_buy']) }}₫ - {{ number_format($range['max_buy']) }}₫
                                        </small>
                                    @endif
                                @else
                                    @php $displayPrice = $product->price_sale ?: $product->price_buy; @endphp
                                    @if($displayPrice)
                                        <div class="price-strong">{{ number_format($displayPrice) }}₫</div>
                                        @if($product->price_sale && $product->price_sale < $product->price_buy)
                                            <small class="text-muted text-decoration-line-through">{{ number_format($product->price_buy) }}₫</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Chưa có giá</span>
                                    @endif
                                @endif
                            </td>
                            {{-- TỒN KHO --}}
                            <td class="text-center">
                                @php $qty = $product->qty ?? 0; @endphp
                                <span class="badge {{ $qty > 10 ? 'bg-success' : ($qty > 0 ? 'bg-warning text-dark' : 'bg-danger') }}" style="font-size:.8rem;min-width:36px">
                                    {{ $qty }}
                                </span>
                                @if($product->has_variants)
                                    <div class="text-muted mt-1" style="font-size:0.7rem; line-height: 1.1;">({{ $product->variants->count() }} biến thể)</div>
                                @endif
                            </td>
                            {{-- VOUCHER count --}}
                            <td class="text-center">
                                @php $vCount = $voucherCountByCategory[$product->category_id ?? 0] ?? 0; @endphp
                                @if($vCount > 0)
                                    <span class="badge bg-warning text-dark" style="font-size:.8rem;min-width:36px" title="Voucher áp dụng">
                                        <i class="bi bi-ticket-perforated me-1"></i>{{ $vCount }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary" style="font-size:.8rem;min-width:36px">0</span>
                                @endif
                            </td>
                            <td>
                                @if($product->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.product.show', $product->id) }}" 
                                       class="btn btn-outline-info btn-icon" 
                                       title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.product.edit', $product->id) }}" 
                                       class="btn btn-outline-warning btn-icon" 
                                       title="Chỉnh sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="#" 
                                       class="btn btn-outline-danger btn-icon single-delete" 
                                       title="Xóa" 
                                       data-name="{{ $product->name }}"
                                       data-url="{{ route('admin.product.delete', ['product' => $product->id]) }}">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4"></i>
                                    <h5 class="mt-3">Không có sản phẩm nào</h5>
                                    <p>Hãy thêm sản phẩm đầu tiên để bắt đầu</p>
                                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm sản phẩm
                                    </a>
                                </div>
                        </td>
                    </tr>
                        @endforelse
                </tbody>
            </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Hiển thị {{ $products->firstItem() }} đến {{ $products->lastItem() }} 
                    trong tổng số {{ $products->total() }} kết quả
                </div>
                <div>
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa sản phẩm "<strong id="productName"></strong>"?</p>
                <p class="text-danger mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Hành động này không thể hoàn tác!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </form>
            </div>
        </div>
    </div>
        </div>

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận hành động</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="bulkMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="confirmBulkAction">Xác nhận</button>
            </div>
        </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select all functionality
    const selectAll = document.getElementById('selectAll');
    const productCheckboxes = document.querySelectorAll('.product-checkbox');
    
    selectAll.addEventListener('change', function() {
        productCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Individual checkbox change
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (!this.checked) {
                selectAll.checked = false;
            } else {
                const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                selectAll.checked = allChecked;
            }
        });
    });
    
    // Delete product functionality (single)
    const singleDeleteButtons = document.querySelectorAll('.single-delete');
    singleDeleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.dataset.url;
            const name = this.dataset.name || '';
            if (confirm(`Bạn có chắc chắn muốn xóa sản phẩm "${name}"?`)) {
                window.location.href = url;
            }
        });
    });
    
    // Bulk actions
    const bulkDelete = document.getElementById('bulkDelete');
    const bulkActivate = document.getElementById('bulkActivate');
    const bulkModal = new bootstrap.Modal(document.getElementById('bulkModal'));
    const bulkMessage = document.getElementById('bulkMessage');
    const confirmBulkAction = document.getElementById('confirmBulkAction');
    
    bulkDelete.addEventListener('click', function() {
        const selectedIds = getSelectedProductIds();
        if (selectedIds.length === 0) {
            alert('Vui lòng chọn ít nhất một sản phẩm');
            return;
        }
        
        bulkMessage.textContent = `Bạn có chắc chắn muốn xóa ${selectedIds.length} sản phẩm đã chọn?`;
        confirmBulkAction.onclick = () => performBulkDelete(selectedIds);
        bulkModal.show();
    });
    
    bulkActivate.addEventListener('click', function() {
        const selectedIds = getSelectedProductIds();
        if (selectedIds.length === 0) {
            alert('Vui lòng chọn ít nhất một sản phẩm');
            return;
        }
        
        bulkMessage.textContent = `Bạn có chắc chắn muốn kích hoạt ${selectedIds.length} sản phẩm đã chọn?`;
        confirmBulkAction.onclick = () => performBulkActivate(selectedIds);
        bulkModal.show();
    });
    
    function getSelectedProductIds() {
        return Array.from(productCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => ({ id: cb.value, deleteUrl: cb.dataset.deleteUrl, statusUrl: cb.dataset.statusUrl }));
    }
    
    function performBulkDelete(ids) {
        const proceed = confirm(`Xóa ${ids.length} sản phẩm đã chọn?`);
        if (!proceed) return;
        let completed = 0;
        ids.forEach((item) => {
            fetch(item.deleteUrl).finally(() => {
                completed += 1;
                if (completed === ids.length) {
                    location.reload();
                }
            });
        });
        bulkModal.hide();
    }
    
    function performBulkActivate(ids) {
        const proceed = confirm(`Kích hoạt ${ids.length} sản phẩm đã chọn?`);
        if (!proceed) return;
        let completed = 0;
        ids.forEach((item) => {
            fetch(item.statusUrl).finally(() => {
                completed += 1;
                if (completed === ids.length) {
                    location.reload();
                }
            });
        });
        bulkModal.hide();
    }
});
</script>
@endpush
