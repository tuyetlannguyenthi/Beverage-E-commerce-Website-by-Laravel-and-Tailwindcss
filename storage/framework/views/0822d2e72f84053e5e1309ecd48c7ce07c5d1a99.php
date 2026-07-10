<?php $__env->startSection('title', 'Quản lý Người Dùng'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Quản lý Người Dùng</h1>
            <p class="page-subtitle">Danh sách thành viên và quản trị viên</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.user.create')); ?>" class="btn btn-primary">
                <i class="bi bi-person-plus me-2"></i>Thêm người dùng
            </a>
            <a href="<?php echo e(route('admin.user.trash')); ?>" class="btn btn-outline-danger">
                <i class="bi bi-trash3 me-2"></i>Thùng rác
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 rounded-lg" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Search and Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('admin.user.index')); ?>" method="GET" class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm tên, email, SĐT..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tất cả vai trò --</option>
                        <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Quản trị viên</option>
                        <option value="customer" <?php echo e(request('role') == 'customer' ? 'selected' : ''); ?>>Khách hàng</option>
                    </select>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button type="submit" class="btn btn-primary w-100">Lọc dữ liệu</button>
                </div>
                <?php if(request()->anyFilled(['search', 'role'])): ?>
                    <div class="col-md-3 col-lg-2">
                        <a href="<?php echo e(route('admin.user.index')); ?>" class="btn btn-outline-secondary w-100">Xóa lọc</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">Hình</th>
                            <th>Họ tên / Tài khoản</th>
                            <th>Liên hệ</th>
                            <th>Vai trò</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-end pe-4" style="width: 200px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-4">
                                    <img src="<?php echo e(asset('images/user/' . ($user->thumbnail ?: 'default-user.png'))); ?>" 
                                         class="rounded-circle shadow-sm" style="width: 48px; height: 48px; object-fit: cover;"
                                         onerror="this.src='<?php echo e(asset('images/user/default-user.png')); ?>'">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo e($user->fullname); ?></div>
                                    <div class="text-muted small">@ <?php echo e($user->username); ?></div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope me-1"></i><?php echo e($user->email); ?></div>
                                    <div class="small"><i class="bi bi-telephone me-1"></i><?php echo e($user->phone); ?></div>
                                </td>
                                <td>
                                    <?php if($user->roles == 'admin'): ?>
                                        <span class="badge bg-danger px-3">Quản trị viên</span>
                                    <?php else: ?>
                                        <span class="badge bg-info px-3">Khách hàng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('admin.user.status', $user->id)); ?>" class="btn btn-sm btn-<?php echo e($user->status == 1 ? 'outline-success' : 'outline-danger'); ?> rounded-pill px-3">
                                        <?php if($user->status == 1): ?>
                                            <i class="bi bi-check2-circle me-1"></i>Hoạt động
                                        <?php else: ?>
                                            <i class="bi bi-x-circle me-1"></i>Đã khóa
                                        <?php endif; ?>
                                    </a>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white">
                                        <a href="<?php echo e(route('admin.user.show', $user->id)); ?>" class="btn btn-sm btn-light border-0" title="Chi tiết">
                                            <i class="bi bi-eye text-primary"></i>
                                        </a>
                                        <a href="<?php echo e(route('admin.user.edit', $user->id)); ?>" class="btn btn-sm btn-light border-0" title="Chỉnh sửa">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </a>
                                        <a href="<?php echo e(route('admin.user.delete', $user->id)); ?>" class="btn btn-sm btn-light border-0" title="Xóa">
                                            <i class="bi bi-trash text-danger"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                                    Chưa có người dùng nào được tạo.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if($users->hasPages()): ?>
            <div class="card-footer bg-white border-0 py-3">
                <?php echo e($users->appends(request()->query())->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/user/index.blade.php ENDPATH**/ ?>