<?php $__env->startSection('title', 'Quản lý Tồn kho'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản lý Tồn kho</h1>
            <p class="text-muted mb-0">Theo dõi và điều chỉnh lượng hàng tồn trong kho.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.inventory.history')); ?>" class="btn btn-outline-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-clock-history me-2"></i>Lịch sử biến động
            </a>
            <a href="<?php echo e(route('admin.inventory.create')); ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>Nhập kho / Điều chỉnh
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 py-2 rounded-4 bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">Tổng sản phẩm</div>
                            <div class="h5 mb-0 font-weight-bold"><?php echo e($products->total()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box-seam fs-2 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 py-2 rounded-4 bg-gradient-warning text-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">Sắp hết hàng</div>
                            <div class="h5 mb-0 font-weight-bold"><?php echo e(\App\Models\Product::where('qty', '<', 10)->count()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fs-2 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body py-3">
            <form action="<?php echo e(route('admin.inventory.index')); ?>" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="query" class="form-control border-start-0 rounded-end-pill py-2" 
                               placeholder="Tìm tên sản phẩm..." value="<?php echo e(request('query')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="low_stock" id="lowStockSwitch" <?php echo e(request('low_stock') ? 'checked' : ''); ?> onchange="this.form.submit()">
                        <label class="form-check-label font-weight-bold" for="lowStockSwitch">Cảnh báo hết hàng</label>
                    </div>
                </div>
                <div class="col-md-2 ms-auto">
                    <button type="submit" class="btn btn-dark w-100 rounded-pill">Lọc kết quả</button>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo e(route('admin.inventory.index')); ?>" class="btn btn-light w-100 rounded-pill" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-bottom">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-bold">Sản phẩm</th>
                        <th class="py-3 text-muted fw-bold">Phân loại / Thương hiệu</th>
                        <th class="py-3 text-muted fw-bold">Biến thể</th>
                        <th class="py-3 text-muted fw-bold text-center">Số lượng</th>
                        <th class="py-3 text-muted fw-bold text-center">Trạng thái</th>
                        <th class="py-3 text-muted fw-bold text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="transition-all hover:bg-light/50">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-3 bg-light overflow-hidden me-3 shadow-sm border" style="width: 50px; height: 50px;">
                                    <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" 
                                         alt="<?php echo e($product->name); ?>" class="w-100 h-100 object-fit-contain">
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-gray-900"><?php echo e($product->name); ?></h6>
                                    <small class="text-muted">SKU: #<?php echo e($product->id); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-soft-primary text-primary px-3 rounded-pill mb-1 d-block w-fit-content">
                                <?php echo e($product->category->name ?? 'N/A'); ?>

                            </span>
                            <small class="text-muted"><?php echo e($product->brand->name ?? 'N/A'); ?></small>
                        </td>
                        <td>
                            <?php if($product->variants_count > 0): ?>
                                <div class="avatar-group d-flex">
                                    <?php $__currentLoopData = $product->variants->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="avatar avatar-xs rounded-circle bg-white border d-flex align-items-center justify-center text-[10px] font-bold" 
                                             style="width: 24px; height: 24px; margin-left: -8px;"
                                             title="<?php echo e($variant->display_name); ?>: <?php echo e($variant->qty); ?>">
                                            <?php echo e(mb_substr($variant->type, 0, 1)); ?>

                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($product->variants_count > 3): ?>
                                        <div class="avatar avatar-xs rounded-circle bg-light border d-flex align-items-center justify-center text-[10px]" 
                                             style="width: 24px; height: 24px; margin-left: -8px;">
                                            +<?php echo e($product->variants_count - 3); ?>

                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small italic">Không có biến thể</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center">
                                <div class="d-flex align-items-center mb-1">
                                    <div class="h6 mb-0 font-weight-bold <?php echo e($product->qty < 10 ? 'text-danger' : 'text-dark'); ?> me-2" id="qty-<?php echo e($product->id); ?>">
                                        <?php echo e(number_format($product->qty)); ?>

                                    </div>
                                    <button class="btn btn-sm btn-link p-0 text-primary opacity-50 quick-edit-btn" 
                                            data-id="<?php echo e($product->id); ?>" 
                                            data-name="<?php echo e($product->name); ?>" 
                                            data-qty="<?php echo e($product->qty); ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </div>
                                <div class="progress w-75" style="height: 4px;">
                                    <div class="progress-bar <?php echo e($product->qty < 10 ? 'bg-danger' : ($product->qty < 30 ? 'bg-warning' : 'bg-success')); ?>" 
                                         role="progressbar" 
                                         style="width: <?php echo e(min(($product->qty / 100) * 100, 100)); ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php if($product->qty <= 0): ?>
                                <span class="badge rounded-pill bg-danger border border-danger bg-opacity-10 text-danger px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i>Hết hàng
                                </span>
                            <?php elseif($product->qty < 10): ?>
                                <span class="badge rounded-pill bg-warning border border-warning bg-opacity-10 text-warning px-3 py-2">
                                    <i class="bi bi-exclamation-circle me-1"></i>Sắp hết
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-success border border-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>Ổn định
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm rounded-pill">
                                <a href="<?php echo e(route('admin.inventory.create', ['product_id' => $product->id])); ?>" 
                                   class="btn btn-white btn-sm px-3" title="Thêm kho">
                                    <i class="bi bi-plus-square text-primary"></i>
                                </a>
                                <a href="<?php echo e(route('admin.product.edit', $product->id)); ?>" 
                                   class="btn btn-white btn-sm px-3 border-start" title="Sửa sản phẩm">
                                    <i class="bi bi-pencil text-muted"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/box-delivery.svg" alt="Empty" style="width: 150px;" class="mb-3 opacity-50">
                            <h6 class="text-muted">Không tìm thấy sản phẩm nào</h6>
                            <a href="<?php echo e(route('admin.inventory.index')); ?>" class="btn btn-link">Quay lại danh sách</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted small mb-0">Hiển thị <?php echo e($products->firstItem()); ?>–<?php echo e($products->lastItem()); ?> trong tổng số <?php echo e($products->total()); ?> sản phẩm</p>
                <?php echo e($products->links()); ?>

            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary { background: linear-gradient(45deg, #4e73df 0%, #224abe 100%); }
    .bg-gradient-warning { background: linear-gradient(45deg, #f6c23e 0%, #dda20a 100%); }
    .bg-soft-primary { background-color: rgba(78, 115, 223, 0.1); }
    .btn-white { background: #fff; border: 1px solid #e3e6f0; }
    .btn-white:hover { background: #f8f9fc; }
    .w-fit-content { width: fit-content; }
    .transition-all { transition: all 0.2s ease-in-out; }
    .avatar-group .avatar { transition: transform 0.2s; }
    .avatar-group .avatar:hover { transform: translateY(-3px); z-index: 10; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Quick Edit Modal -->
<div class="modal fade" id="quickEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-dark text-white rounded-top-4 py-3">
                <h6 class="modal-title font-weight-bold">Cập nhật nhanh</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="quickEditForm">
                    <input type="hidden" id="quick-product-id">
                    <div class="mb-3">
                        <label class="form-label small text-muted text-uppercase fw-bold">Sản phẩm</label>
                        <div id="quick-product-name" class="fw-bold text-dark small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Số lượng tồn kho</label>
                        <input type="number" id="quick-product-qty" class="form-control form-control-lg rounded-3 text-center font-weight-bold shadow-sm">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 shadow font-weight-bold">
                        Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('quickEditModal');
    if (!modalElement) return;
    const modal = new bootstrap.Modal(modalElement);
    const form = document.getElementById('quickEditForm');
    
    document.querySelectorAll('.quick-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('quick-product-id').value = this.dataset.id;
            document.getElementById('quick-product-name').textContent = this.dataset.name;
            document.getElementById('quick-product-qty').value = this.dataset.qty;
            modal.show();
        });
    });

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('quick-product-id').value;
        const qty = document.getElementById('quick-product-qty').value;
        const submitBtn = this.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Lưu...';

        try {
            const response = await fetch('<?php echo e(route("admin.inventory.quickUpdate")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ product_id: id, qty: qty })
            });

            const data = await response.json();
            if (data.success) {
                // Update UI in table
                const qtyDisplay = document.getElementById(`qty-${id}`);
                qtyDisplay.textContent = new Intl.NumberFormat().format(data.new_qty);
                qtyDisplay.classList.toggle('text-danger', data.new_qty < 10);
                qtyDisplay.classList.toggle('text-gray-900', data.new_qty >= 10);
                
                // Update button data
                const btn = document.querySelector(`.quick-edit-btn[data-id="${id}"]`);
                btn.dataset.qty = data.new_qty;

                modal.hide();
                alert('Cập nhật tồn kho thành công!');
            } else {
                alert(data.message || 'Có lỗi xảy ra');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Lỗi kết nối máy chủ');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Lưu thay đổi';
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/inventory/index.blade.php ENDPATH**/ ?>