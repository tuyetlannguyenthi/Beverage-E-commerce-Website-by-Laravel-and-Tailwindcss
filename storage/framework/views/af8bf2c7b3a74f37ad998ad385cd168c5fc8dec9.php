<?php $__env->startSection('title', 'Quản Lý Đánh Giá'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Quản Lý Đánh Giá</h1>
            <p class="page-subtitle">Kiểm duyệt, ẩn/hiển thị và phản hồi các đánh giá từ khách hàng.</p>
        </div>
    </div>

    <!-- Alert thông báo -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Bộ lọc & Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('admin.review.index')); ?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tìm kiếm</label>
                    <input type="text" name="search" class="form-control" placeholder="Nội dung, người viết..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sản phẩm</label>
                    <select name="product_id" class="form-select">
                        <option value="">-- Tất cả sản phẩm --</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($prod->id); ?>" <?php echo e(request('product_id') == $prod->id ? 'selected' : ''); ?>><?php echo e($prod->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Số sao</label>
                    <select name="rating" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <?php for($i = 5; $i >= 1; $i--): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(request('rating') == $i ? 'selected' : ''); ?>><?php echo e($i); ?> sao</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="1" <?php echo e(request('status') === '1' ? 'selected' : ''); ?>>Hiển thị</option>
                        <option value="0" <?php echo e(request('status') === '0' ? 'selected' : ''); ?>>Đang ẩn</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2"><i class="bi bi-funnel"></i> Lọc</button>
                    <a href="<?php echo e(route('admin.review.index')); ?>" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách đánh giá -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 15%">Sản phẩm</th>
                            <th style="width: 15%">Khách hàng</th>
                            <th style="width: 10%">Đánh giá</th>
                            <th style="width: 25%">Nội dung</th>
                            <th style="width: 10%">Trạng thái</th>
                            <th style="width: 20%" class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($item->id); ?></td>
                                <td>
                                    <?php if($item->product): ?>
                                        <a href="<?php echo e(route('site.product.detail', $item->product->slug)); ?>" target="_blank" class="text-decoration-none fw-bold">
                                            <?php echo e($item->product->name); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo e($item->author_name); ?></div>
                                    <div class="small text-muted"><?php echo e($item->user ? $item->user->email : 'Khách vãng lai'); ?></div>
                                    <?php if($item->order_id): ?>
                                        <div class="small text-success"><i class="bi bi-bag-check"></i> Đơn: #<?php echo e($item->order_id); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-warning">
                                        <?php echo $item->starLabel(); ?>

                                    </div>
                                    <span class="badge bg-secondary"><?php echo e($item->rating); ?> / 5</span>
                                </td>
                                <td>
                                    <div class="text-wrap" style="max-width: 300px;">
                                        <?php echo e($item->content); ?>

                                    </div>
                                    <?php if($item->admin_reply): ?>
                                        <div class="mt-2 p-2 bg-light rounded border-start border-primary border-3">
                                            <small class="fw-bold text-primary">Phản hồi của shop:</small>
                                            <p class="mb-0 small text-secondary italic"><?php echo e($item->admin_reply); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($item->status == 1): ?>
                                        <span class="badge bg-success"><i class="bi bi-eye"></i> Hiển thị</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="bi bi-eye-slash"></i> Đang ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <!-- Nút Trả lời -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#replyModal-<?php echo e($item->id); ?>" title="Phản hồi">
                                            <i class="bi bi-reply"></i> Phản hồi
                                        </button>

                                        <!-- Form Toggle Status (Ẩn/Hiện) -->
                                        <form action="<?php echo e(route('admin.review.toggleStatus', $item->id)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php if($item->status == 1): ?>
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Ẩn đánh giá">
                                                    <i class="bi bi-eye-slash"></i> Ẩn
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Hiển thị đánh giá">
                                                    <i class="bi bi-eye"></i> Hiện
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                        <!-- Form Xóa vĩnh viễn (Không có nút chỉnh sửa) -->
                                        <form action="<?php echo e(route('admin.review.destroy', $item->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn đánh giá này?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa vĩnh viễn">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Modal trả lời -->
                                    <div class="modal fade text-start" id="replyModal-<?php echo e($item->id); ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="<?php echo e(route('admin.review.reply', $item->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Phản hồi đánh giá #<?php echo e($item->id); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Sản phẩm:</label>
                                                            <div><?php echo e($item->product ? $item->product->name : 'N/A'); ?></div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Đánh giá của khách:</label>
                                                            <div class="text-warning mb-1"><?php echo $item->starLabel(); ?></div>
                                                            <div class="p-2 bg-light rounded italic">"<?php echo e($item->content); ?>"</div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Nội dung phản hồi:</label>
                                                            <textarea name="admin_reply" class="form-control" rows="4" required placeholder="Nhập nội dung phản hồi khách hàng (tối thiểu 3 ký tự)..."><?php echo e($item->admin_reply); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Gửi phản hồi</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-chat-left-dots fs-3 d-block mb-2"></i>
                                    Không tìm thấy đánh giá nào phù hợp.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Phân trang -->
    <div class="mt-3 d-flex justify-content-center">
        <?php echo e($reviews->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/review/index.blade.php ENDPATH**/ ?>