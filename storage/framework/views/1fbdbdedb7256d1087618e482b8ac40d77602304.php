<?php $__env->startSection('title', 'Quản lý Thương Hiệu'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Thương Hiệu</h1>
                <p class="page-subtitle">Quản lý tất cả thương hiệu sản phẩm trong hệ thống</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="<?php echo e(route('admin.brand.create')); ?>" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Thương Hiệu
                </a>
                <a href="<?php echo e(route('admin.brand.trash')); ?>" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Thùng Rác
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.brand.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" name="search" class="form-control" id="search"
                               placeholder="Tên thương hiệu..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="statusFilter" class="form-label">Trạng thái</label>
                        <select class="form-select" name="status" id="statusFilter">
                            <option value="">Tất cả</option>
                            <option value="1" <?php echo e(request('status') == '1' ? 'selected' : ''); ?>>Hoạt động</option>
                            <option value="0" <?php echo e(request('status') == '0' ? 'selected' : ''); ?>>Ẩn</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        <a href="<?php echo e(route('admin.brand.index')); ?>" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Brands Grid -->
    <div class="row" id="brandsContainer">
        <?php $__empty_1 = true; $__currentLoopData = $brands ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card brand-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="brand-logo mb-3">
                            <?php if($brand->image): ?>
                                <img src="<?php echo e(asset('images/brand/' . $brand->image)); ?>"
                                     alt="<?php echo e($brand->name); ?>"
                                     class="img-fluid rounded"
                                     style="max-width: 120px; max-height: 80px; object-fit: contain;">
                            <?php elseif($brand->logo): ?>
                                <img src="<?php echo e(asset('images/brand/' . $brand->logo)); ?>"
                                     alt="<?php echo e($brand->name); ?>"
                                     class="img-fluid rounded"
                                     style="max-width: 120px; max-height: 80px; object-fit: contain;">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto"
                                     style="width: 120px; height: 80px;">
                                    <i class="bi bi-award text-muted fs-1"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h5 class="card-title fw-bold mb-2"><?php echo e($brand->name); ?></h5>

                        <?php if($brand->description): ?>
                            <p class="card-text text-muted small"><?php echo e(Str::limit($brand->description, 80)); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="brand-stats row text-center mb-3">
                        <div class="col-4">
                            <div class="stat-number fw-bold text-primary"><?php echo e($brand->products_count ?? 0); ?></div>
                            <div class="stat-label small text-muted">Sản phẩm</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number fw-bold text-warning"><?php echo e($brand->sort_order ?? 0); ?></div>
                            <div class="stat-label small text-muted">Thứ tự</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number fw-bold text-info"><?php echo e($brand->id); ?></div>
                            <div class="stat-label small text-muted">ID</div>
                        </div>
                    </div>

                    <div class="brand-meta">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-<?php echo e($brand->status == 1 ? 'success' : 'danger'); ?>">
                                <i class="bi bi-<?php echo e($brand->status == 1 ? 'check-circle' : 'x-circle'); ?> me-1"></i>
                                <?php echo e($brand->status == 1 ? 'Hoạt động' : 'Ẩn'); ?>

                            </span>
                            <?php if($brand->slug): ?>
                                <small class="text-muted text-truncate" style="max-width:120px;"><?php echo e($brand->slug); ?></small>
                            <?php endif; ?>
                        </div>
                        <div>
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <?php echo e($brand->created_at ? $brand->created_at->format('d/m/Y') : '—'); ?>

                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('admin.brand.edit', $brand->id)); ?>" class="btn btn-outline-warning btn-sm flex-fill">
                            <i class="bi bi-pencil me-1"></i>Sửa
                        </a>
                        <a href="<?php echo e(route('admin.brand.show', $brand->id)); ?>" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?php echo e(route('admin.brand.status', $brand->id)); ?>" class="btn btn-outline-secondary btn-sm" title="Đổi trạng thái">
                            <i class="bi bi-toggle-on"></i>
                        </a>
                        <a href="<?php echo e(route('admin.brand.delete', $brand->id)); ?>"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Xóa thương hiệu \"<?php echo e($brand->name); ?>\"?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-award display-4"></i>
                        <h5 class="mt-3">Không có thương hiệu nào</h5>
                        <p>Hãy thêm thương hiệu đầu tiên để bắt đầu</p>
                        <a href="<?php echo e(route('admin.brand.create')); ?>" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i>Thêm thương hiệu
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if(isset($brands) && $brands->hasPages()): ?>
    <div class="d-flex justify-content-center mt-4">
        <?php echo e($brands->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<style>
.brand-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.brand-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}
.stat-number { font-size: 1.4rem; }
.brand-logo img { transition: transform 0.3s ease; }
.brand-card:hover .brand-logo img { transform: scale(1.05); }
.brand-meta {
    border-top: 1px solid #dee2e6;
    padding-top: 1rem;
    margin-top: 1rem;
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/brand/index.blade.php ENDPATH**/ ?>