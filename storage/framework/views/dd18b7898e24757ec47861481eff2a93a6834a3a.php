<?php $__env->startSection('title', 'Quản lý Sản Phẩm'); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header mb-4">
        <div class="row align-items-center g-3">
            <div class="col">
                <h1 class="page-title mb-1">Quản lý Sản Phẩm</h1>
                <p class="page-subtitle mb-0">Giá và tồn kho được quản lý theo <strong>biến thể</strong> (phân loại + dung tích)</p>
            </div>
            <div class="col-auto">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo e(route('admin.product.create')); ?>" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm</a>
                    <a href="<?php echo e(route('admin.product.import.form')); ?>" class="btn btn-outline-primary"><i class="bi bi-upload me-1"></i>Import</a>
                    <a href="<?php echo e(route('admin.product.export.csv')); ?>" class="btn btn-outline-secondary"><i class="bi bi-download me-1"></i>Export</a>
                    <a href="<?php echo e(route('admin.product.trash')); ?>" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Thùng rác</a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Tổng sản phẩm</div>
                <div class="stat-num text-primary mt-1"><?php echo e(number_format($stats['total'] ?? 0)); ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Đang hiển thị</div>
                <div class="stat-num text-success mt-1"><?php echo e(number_format($stats['active'] ?? 0)); ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Sắp hết hàng</div>
                <div class="stat-num text-warning mt-1"><?php echo e(number_format($stats['low_stock'] ?? 0)); ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card prod-stat-card h-100"><div class="card-body py-3">
                <div class="text-muted small fw-semibold">Hết hàng</div>
                <div class="stat-num text-danger mt-1"><?php echo e(number_format($stats['out_stock'] ?? 0)); ?></div>
            </div></div>
        </div>
    </div>

    
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.product.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tìm kiếm</label>
                    <input type="text" class="form-control" name="search" value="<?php echo e(request('search')); ?>" placeholder="Tên, slug, mô tả...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Danh mục</label>
                    <select class="form-select" name="category">
                        <option value="">Tất cả</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php if(request('category') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Thương hiệu</label>
                    <select class="form-select" name="brand">
                        <option value="">Tất cả</option>
                        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($brand->id); ?>" <?php if(request('brand') == $brand->id): echo 'selected'; endif; ?>><?php echo e($brand->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select class="form-select" name="status">
                        <option value="">Tất cả</option>
                        <option value="1" <?php if(request('status') == '1'): echo 'selected'; endif; ?>>Hoạt động</option>
                        <option value="2" <?php if(request('status') == '2'): echo 'selected'; endif; ?>>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Tồn kho</label>
                    <select class="form-select" name="stock">
                        <option value="">Tất cả</option>
                        <option value="in" <?php if(request('stock') == 'in'): echo 'selected'; endif; ?>>Còn hàng</option>
                        <option value="low" <?php if(request('stock') == 'low'): echo 'selected'; endif; ?>>Sắp hết (1-10)</option>
                        <option value="out" <?php if(request('stock') == 'out'): echo 'selected'; endif; ?>>Hết hàng</option>
                        <option value="no_variant" <?php if(request('stock') == 'no_variant'): echo 'selected'; endif; ?>>Chưa có biến thể</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                    <a href="<?php echo e(route('admin.product.index')); ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-clockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Danh sách (<?php echo e($products->total()); ?>)</h6>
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
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $hasVariants = ($product->variants_count ?? 0) > 0;
                            $qty = (int) ($product->qty ?? 0);
                            $vCount = $voucherCountByCategory[$product->category_id ?? 0] ?? 0;
                        ?>
                        <tr>
                            <td><input type="checkbox" class="form-check-input product-checkbox" value="<?php echo e($product->id); ?>"></td>
                            <td>
                                <?php if($product->thumbnail): ?>
                                    <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" alt="" class="prod-thumb">
                                <?php else: ?>
                                    <div class="prod-thumb bg-light d-flex align-items-center justify-content-center"><i class="bi bi-image text-muted"></i></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="prod-name"><?php echo e($product->name); ?></div>
                                <small class="text-muted">#<?php echo e($product->id); ?> · <?php echo e(Str::limit($product->slug, 36)); ?></small>
                            </td>
                            <td><?php echo e($product->category->name ?? '—'); ?></td>
                            <td><?php echo e($product->brand->name ?? '—'); ?></td>
                            <td>
                                <?php if($hasVariants): ?>
                                    <span class="variant-chip bg-primary-subtle text-primary border border-primary-subtle"><?php echo e($product->variants_count); ?> biến thể</span>
                                    <?php $range = $product->price_range; ?>
                                    <div class="price-range mt-1">
                                        <?php echo e(number_format($range['min_actual'], 0, ',', '.')); ?>₫
                                        <?php if($range['min_actual'] !== $range['max_actual']): ?>
                                            – <?php echo e(number_format($range['max_actual'], 0, ',', '.')); ?>₫
                                        <?php endif; ?>
                                    </div>
                                    <?php if($range['has_sale']): ?>
                                        <div class="price-range-old"><?php echo e(number_format($range['min_buy'], 0, ',', '.')); ?>₫ – <?php echo e(number_format($range['max_buy'], 0, ',', '.')); ?>₫</div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Chưa có biến thể</span>
                                    <div class="text-muted small mt-1">Thêm biến thể để hiển thị giá</div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge stock-badge <?php echo e($qty > 10 ? 'bg-success' : ($qty > 0 ? 'bg-warning text-dark' : 'bg-danger')); ?>"><?php echo e($qty); ?></span>
                            </td>
                            <td class="text-center">
                                <?php if($vCount > 0): ?>
                                    <span class="badge bg-warning-subtle text-dark"><i class="bi bi-ticket-perforated"></i> <?php echo e($vCount); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($product->status == 1): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary">Ẩn</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?php echo e(route('admin.product.show', $product->id)); ?>" class="btn btn-outline-info action-btn" title="Chi tiết"><i class="bi bi-eye"></i></a>
                                    <a href="<?php echo e(route('admin.product.edit', $product->id)); ?>" class="btn btn-outline-warning action-btn" title="Sửa"><i class="bi bi-pencil"></i></a>
                                    <a href="<?php echo e(route('admin.product.status', $product->id)); ?>" class="btn btn-outline-secondary action-btn" title="Đổi trạng thái"><i class="bi bi-toggle-on"></i></a>
                                    <a href="<?php echo e(route('admin.product.delete', $product->id)); ?>" class="btn btn-outline-danger action-btn single-delete" data-name="<?php echo e($product->name); ?>" title="Xóa"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                Không có sản phẩm phù hợp
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($products->hasPages()): ?>
            <div class="card-footer bg-white"><?php echo e($products->links()); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
        bulkAction('<?php echo e(route('admin.product.bulk.delete')); ?>', ids => ({ ids }))
    );
    document.getElementById('bulkActivate')?.addEventListener('click', () =>
        bulkAction('<?php echo e(route('admin.product.bulk.status')); ?>', ids => ({ ids, status: 1 }))
    );
    document.getElementById('bulkHide')?.addEventListener('click', () =>
        bulkAction('<?php echo e(route('admin.product.bulk.status')); ?>', ids => ({ ids, status: 2 }))
    );
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/product/index.blade.php ENDPATH**/ ?>