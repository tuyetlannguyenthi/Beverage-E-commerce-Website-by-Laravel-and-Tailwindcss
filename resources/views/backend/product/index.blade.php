@extends('backend.layouts.app')

@section('title', 'Quản lý Sản Phẩm')

@push('scripts')
<style>
    .prod-stat-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(15,23,42,.06); }
    .prod-stat-card .stat-num { font-size: 1.65rem; font-weight: 800; line-height: 1; }
    .prod-thumb { width: 64px; height: 64px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0; }
    .prod-name { font-weight: 700; font-size: .9rem; line-height: 1.35; color: #0f172a; }
    .variant-chip { font-size: .68rem; font-weight: 700; padding: .2rem .55rem; border-radius: 999px; }
    .price-range { font-size: .82rem; font-weight: 800; color: #0d9488; }
    .price-range-old { font-size: .72rem; color: #94a3b8; text-decoration: line-through; }
    .stock-badge { min-width: 42px; font-size: .78rem; font-weight: 700; }
    .action-btn { width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; }
    .filter-card { border: 0; border-radius: 14px; box-shadow: 0 1px 8px rgba(15,23,42,.05); }
    .table-products thead th { font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .table-products tbody td { vertical-align: middle; font-size: .86rem; }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="page-header mb-4">
        <div class="row align-items-center g-3">
            <div class="col">
                <h1 class="page-title mb-1">Quản lý Sản Phẩm</h1>
                <p class="page-subtitle mb-0">Giá và tồn kho được quản lý theo <strong>biến thể</strong> (phân loại + dung tích)</p>
            </div>
            <div class="col-auto">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.product.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm</a>
                    <a href="{{ route('admin.product.import.form') }}" class="btn btn-outline-primary"><i class="bi bi-upload me-1"></i>Import</a>
                    <a href="{{ route('admin.product.export.csv') }}" class="btn btn-outline-secondary"><i class="bi bi-download me-1"></i>Export</a>
                    <a href="{{ route('admin.product.trash') }}" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Thùng rác</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Tổng sản phẩm</div>
                <div class="stat-num text-primary mt-1">{{ number_format($stats['total'] ?? 0) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Đang hiển thị</div>
                <div class="stat-num text-success mt-1">{{ number_format($stats['active'] ?? 0) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Sắp hết hàng</div>
                <div class="stat-num text-warning mt-1">{{ number_format($stats['low_stock'] ?? 0) }}</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Hết hàng</div>
                <div class="stat-num text-danger mt-1">{{ number_format($stats['out_stock'] ?? 0) }}</div>
            </div></div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.product.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tìm kiếm</label>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Tên, slug, mô tả...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Danh mục</label>
                    <select class="form-select" name="category">
                        <option value="">Tất cả</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Thương hiệu</label>
                    <select class="form-select" name="brand">
                        <option value="">Tất cả</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(request('brand') == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select class="form-select" name="status">
                        <option value="">Tất cả</option>
                        <option value="1" @selected(request('status') == '1')>Hoạt động</option>
                        <option value="2" @selected(request('status') == '2')>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Tồn kho</label>
                    <select class="form-select" name="stock">
                        <option value="">Tất cả</option>
                        <option value="in" @selected(request('stock') == 'in')>Còn hàng</option>
                        <option value="low" @selected(request('stock') == 'low')>Sắp hết (1-10)</option>
                        <option value="out" @selected(request('stock') == 'out')>Hết hàng</option>
                        <option value="no_variant" @selected(request('stock') == 'no_variant')>Chưa có biến thể</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                    <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Danh sách ({{ $products->total() }})</h6>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-success" id="bulkActivate"><i class="bi bi-check2-circle me-1"></i>Kích hoạt</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="bulkHide"><i class="bi bi-eye-slash me-1"></i>Ẩn</button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="bulkDelete"><i class="bi bi-trash me-1"></i>Xóa</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-products table-hover mb-0">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                        <th width="72">Ảnh</th>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Thương hiệu</th>
                        <th>Biến thể / Giá</th>
                        <th class="text-center" width="90">Tồn kho</th>
                        <th class="text-center" width="70">Voucher</th>
                        <th width="100">Trạng thái</th>
                        <th width="130" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php
                            $hasVariants = ($product->variants_count ?? 0) > 0;
                            $qty = (int) ($product->qty ?? 0);
                            $vCount = $voucherCountByCategory[$product->category_id ?? 0] ?? 0;
                        @endphp
                        <tr>
                            <td><input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}"></td>
                            <td>
                                @if($product->thumbnail)
                                    <img src="{{ asset('images/product/' . $product->thumbnail) }}" alt="" class="prod-thumb">
                                @else
                                    <div class="prod-thumb bg-light d-flex align-items-center justify-content-center"><i class="bi bi-image text-muted"></i></div>
                                @endif
                            </td>
                            <td>
                                <div class="prod-name">{{ $product->name }}</div>
                                <small class="text-muted">#{{ $product->id }} · {{ Str::limit($product->slug, 36) }}</small>
                            </td>
                            <td>{{ $product->category->name ?? '—' }}</td>
                            <td>{{ $product->brand->name ?? '—' }}</td>
                            <td>
                                @if($hasVariants)
                                    <span class="variant-chip bg-primary-subtle text-primary border border-primary-subtle">{{ $product->variants_count }} biến thể</span>
                                    @php $range = $product->price_range; @endphp
                                    <div class="price-range mt-1">
                                        {{ number_format($range['min_actual'], 0, ',', '.') }}₫
                                        @if($range['min_actual'] !== $range['max_actual'])
                                            – {{ number_format($range['max_actual'], 0, ',', '.') }}₫
                                        @endif
                                    </div>
                                    @if($range['has_sale'])
                                        <div class="price-range-old">{{ number_format($range['min_buy'], 0, ',', '.') }}₫ – {{ number_format($range['max_buy'], 0, ',', '.') }}₫</div>
                                    @endif
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chưa có biến thể</span>
                                    <div class="text-muted small mt-1">Thêm biến thể để hiển thị giá</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge stock-badge {{ $qty > 10 ? 'bg-success' : ($qty > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $qty }}</span>
                            </td>
                            <td class="text-center">
                                @if($vCount > 0)
                                    <span class="badge bg-warning-subtle text-dark"><i class="bi bi-ticket-perforated"></i> {{ $vCount }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($product->status == 1)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Ẩn</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.product.show', $product->id) }}" class="btn btn-outline-info action-btn" title="Chi tiết"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-outline-warning action-btn" title="Sửa"><i class="bi bi-pencil"></i></a>
                                    <a href="{{ route('admin.product.status', $product->id) }}" class="btn btn-outline-secondary action-btn" title="Đổi trạng thái"><i class="bi bi-toggle-on"></i></a>
                                    <a href="{{ route('admin.product.delete', $product->id) }}" class="btn btn-outline-danger action-btn single-delete" data-name="{{ $product->name }}" title="Xóa"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                Không có sản phẩm phù hợp
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="card-footer bg-white">{{ $products->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const selectAll = document.getElementById('selectAll');

    selectAll?.addEventListener('change', () => checkboxes.forEach(cb => cb.checked = selectAll.checked));

    document.querySelectorAll('.single-delete').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm(`Chuyển "${btn.dataset.name}" vào thùng rác?`)) e.preventDefault();
        });
    });

    function selectedIds() {
        return Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
    }

    async function bulkAction(url, body) {
        const ids = selectedIds();
        if (!ids.length) return alert('Chọn ít nhất một sản phẩm');
        if (!confirm('Xác nhận thao tác cho ' + ids.length + ' sản phẩm?')) return;

        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify(body(ids))
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.message || 'Có lỗi xảy ra');
    }

    document.getElementById('bulkDelete')?.addEventListener('click', () =>
        bulkAction('{{ route('admin.product.bulk.delete') }}', ids => ({ ids }))
    );
    document.getElementById('bulkActivate')?.addEventListener('click', () =>
        bulkAction('{{ route('admin.product.bulk.status') }}', ids => ({ ids, status: 1 }))
    );
    document.getElementById('bulkHide')?.addEventListener('click', () =>
        bulkAction('{{ route('admin.product.bulk.status') }}', ids => ({ ids, status: 2 }))
    );
});
</script>
@endpush
