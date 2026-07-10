<?php $__env->startSection('title', 'Chi tiết: ' . $product->name); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sanitise every rich-text block before displaying it
    document.querySelectorAll('[data-rich-text]').forEach(function (el) {
        el.innerHTML = DOMPurify.sanitize(el.dataset.rawHtml || '');
        delete el.dataset.rawHtml;
    });
});
</script>
<style>
    /* ── Product Detail page extras ────────────────────────────── */
    .pd-hero-img {
        width: 100%;
        max-height: 340px;
        object-fit: contain;
        border-radius: 10px;
        background: #f1f5f9;
        padding: 12px;
        border: 1px solid #dee2e6;
    }
    .pd-thumb {
        width: 100%;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        cursor: pointer;
        transition: border-color .2s, transform .2s;
    }
    .pd-thumb:hover, .pd-thumb.active {
        border-color: #0d6efd;
        transform: scale(1.04);
    }
    .pd-placeholder {
        width: 100%;
        max-height: 340px;
        background: linear-gradient(135deg,#e9edf3 50%,#d1d9e0 100%);
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        font-size: 1.1rem;
        gap: 10px;
        min-height: 220px;
        border: 2px dashed #dee2e6;
    }
    .pd-info-table th {
        width: 200px;
        font-weight: 700;
        color: #374151;
        vertical-align: top;
        white-space: nowrap;
    }
    .pd-info-table td {
        word-break: break-word;
        max-width: 0; /* force word-wrap inside flex table */
    }
    .pd-price-badge {
        font-size: 1.15rem;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 8px;
        display: inline-block;
    }
    .pd-price-buy  { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
    .pd-price-sale { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .pd-price-warn { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .pd-rich-content {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px 20px;
        font-size: 0.97rem;
        line-height: 1.75;
        max-height: 320px;
        overflow-y: auto;
    }
    .pd-rich-content:empty::after {
        content: 'Không có nội dung';
        color: #9ca3af;
        font-style: italic;
    }
    .pd-section-title {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #6b7280;
        margin-bottom: 12px;
    }
    .pd-badge-status {
        font-size: 0.92rem;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
    }
    /* Long names don't overflow the header */
    .pd-product-name {
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
    }
    /* Variant table */
    .variant-table td, .variant-table th {
        vertical-align: middle;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $priceBuy  = (float)($product->price_buy  ?? 0);
    $priceSale = (float)($product->price_sale ?? 0);
    $qty       = (int)($product->qty ?? 0);

    $priceWarn = ($priceSale > 0 && $priceSale < $priceBuy);
    $priceSaleEmpty = ($priceSale <= 0);

    // Determine effective status considering qty=0
    $statusCode    = (int)$product->status;
    // status: 1=Hiện, 2=Ẩn, 3=Hết hàng (or derived when qty=0)
    $outOfStock    = ($qty === 0);
?>

<div class="main-content">
    
    <div class="page-header d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <div>
            <p class="pd-section-title mb-1"><i class="bi bi-box me-1"></i> Quản lý Sản phẩm</p>
            <h1 class="page-title pd-product-name" style="font-size:1.75rem">
                <?php echo e($product->name); ?>

            </h1>
            <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">
                
                <?php if($statusCode === 1 && !$outOfStock): ?>
                    <span class="badge bg-success pd-badge-status"><i class="bi bi-eye me-1"></i>Đang hiển thị</span>
                <?php elseif($statusCode === 2): ?>
                    <span class="badge bg-secondary pd-badge-status"><i class="bi bi-eye-slash me-1"></i>Đang ẩn</span>
                <?php elseif($outOfStock): ?>
                    <span class="badge bg-dark pd-badge-status"><i class="bi bi-archive me-1"></i>Hết hàng</span>
                <?php else: ?>
                    <span class="badge bg-secondary pd-badge-status">Không xác định</span>
                <?php endif; ?>

                
                <?php if($outOfStock): ?>
                    <span class="badge bg-warning text-dark pd-badge-status">
                        <i class="bi bi-exclamation-triangle me-1"></i> Tồn kho = 0 – Nên chuyển trạng thái sang "Hết hàng"
                    </span>
                <?php endif; ?>

                
                <?php if($priceWarn): ?>
                    <span class="badge bg-danger pd-badge-status">
                        <i class="bi bi-exclamation-circle me-1"></i> Giá sale thấp hơn giá bán!
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(url()->previous()); ?>" id="btn-back-list"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
            <a href="<?php echo e(route('admin.product.edit', $product->id)); ?>"
               id="btn-edit-product"
               class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Chỉnh sửa
            </a>
            <a href="<?php echo e(route('admin.product.index')); ?>"
               id="btn-product-list"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-list-ul me-1"></i> Danh sách
            </a>
        </div>
    </div>

    <div class="row g-4">

        
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    
                    <p class="pd-section-title"><i class="bi bi-image me-1"></i> Hình ảnh chính</p>
                    <?php if($product->thumbnail): ?>
                        <img id="main-product-img"
                             src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>"
                             alt="<?php echo e($product->name); ?>"
                             class="pd-hero-img mb-3"
                             onerror="this.src='https://placehold.co/400x340?text=No+Image'">
                    <?php else: ?>
                        <div class="pd-placeholder mb-3">
                            <i class="bi bi-image" style="font-size:2.5rem"></i>
                            <span>Chưa có hình ảnh</span>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($product->images->count()): ?>
                        <p class="pd-section-title mt-3"><i class="bi bi-images me-1"></i> Ảnh bổ sung (<?php echo e($product->images->count()); ?>)</p>
                        <div class="row g-2">
                            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-4">
                                    <img src="<?php echo e(asset('images/product/' . $img->image)); ?>"
                                         alt="Ảnh phụ"
                                         class="pd-thumb"
                                         onclick="document.getElementById('main-product-img').src=this.src"
                                         onerror="this.src='https://placehold.co/120x120?text=N/A'">
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mt-2"><i class="bi bi-info-circle me-1"></i>Không có ảnh bổ sung.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-8">

            
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-info-circle me-1"></i> Thông tin cơ bản</p>
                    <div class="table-responsive">
                        <table class="table pd-info-table mb-0">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td><code class="bg-light px-2 py-1 rounded"><?php echo e($product->id); ?></code></td>
                                </tr>
                                <tr>
                                    <th>Tên sản phẩm</th>
                                    <td class="fw-semibold" style="word-break:break-word"><?php echo e($product->name); ?></td>
                                </tr>
                                <tr>
                                    <th>Slug</th>
                                    <td>
                                        <span class="font-monospace text-muted small"
                                              style="word-break:break-all"><?php echo e($product->slug); ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Danh mục</th>
                                    <td>
                                        <?php if($product->category): ?>
                                            <span class="badge bg-primary-subtle text-primary"><?php echo e($product->category->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Thương hiệu</th>
                                    <td>
                                        <?php if($product->brand): ?>
                                            <span class="badge bg-secondary-subtle text-secondary"><?php echo e($product->brand->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Giá bán</th>
                                    <td>
                                        <span class="pd-price-badge pd-price-buy">
                                            <?php echo e(number_format($priceBuy, 0, ',', '.')); ?>₫
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Giá sale</th>
                                    <td>
                                        <?php if($priceSaleEmpty): ?>
                                            <span class="text-muted fst-italic">Chưa thiết lập</span>
                                        <?php elseif($priceWarn): ?>
                                            <span class="pd-price-badge pd-price-warn">
                                                <?php echo e(number_format($priceSale, 0, ',', '.')); ?>₫
                                                <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                                            </span>
                                            <div class="small text-danger mt-1">
                                                ⚠️ Giá sale thấp hơn giá bán <?php echo e(number_format($priceBuy - $priceSale, 0, ',', '.')); ?>₫
                                            </div>
                                        <?php else: ?>
                                            <span class="pd-price-badge pd-price-sale">
                                                <?php echo e(number_format($priceSale, 0, ',', '.')); ?>₫
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Số lượng tồn kho</th>
                                    <td>
                                        <?php if($outOfStock): ?>
                                            <span class="badge bg-dark fs-6">0</span>
                                            <span class="text-warning small ms-2">
                                                <i class="bi bi-exclamation-triangle"></i> Hết hàng
                                            </span>
                                        <?php else: ?>
                                            <span class="fw-bold text-success fs-6"><?php echo e(number_format($qty)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Trạng thái</th>
                                    <td>
                                        <?php if($statusCode === 1 && !$outOfStock): ?>
                                            <span class="badge bg-success pd-badge-status">
                                                <i class="bi bi-eye me-1"></i> Hiện
                                            </span>
                                        <?php elseif($statusCode === 2): ?>
                                            <span class="badge bg-secondary pd-badge-status">
                                                <i class="bi bi-eye-slash me-1"></i> Ẩn
                                            </span>
                                        <?php elseif($outOfStock): ?>
                                            <span class="badge bg-dark pd-badge-status">
                                                <i class="bi bi-archive me-1"></i> Hết hàng
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Ngày tạo</th>
                                    <td class="text-muted small">
                                        <?php echo e($product->created_at ? $product->created_at->format('d/m/Y H:i') : '—'); ?>

                                    </td>
                                </tr>
                                <tr>
                                    <th>Cập nhật lần cuối</th>
                                    <td class="text-muted small">
                                        <?php echo e($product->updated_at ? $product->updated_at->format('d/m/Y H:i') : '—'); ?>

                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-card-text me-1"></i> Mô tả ngắn</p>
                    <?php if(trim(strip_tags($product->description ?? ''))): ?>
                        
                        <div class="pd-rich-content"
                             data-rich-text
                             data-raw-html="<?php echo e(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>">
                        </div>
                    <?php else: ?>
                        <p class="text-muted fst-italic small">Chưa có mô tả.</p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-file-richtext me-1"></i> Nội dung chi tiết</p>
                    <?php if(trim(strip_tags($product->content ?? ''))): ?>
                        <div class="pd-rich-content"
                             data-rich-text
                             data-raw-html="<?php echo e(htmlspecialchars($product->content, ENT_QUOTES, 'UTF-8')); ?>">
                        </div>
                    <?php else: ?>
                        <p class="text-muted fst-italic small">Chưa có nội dung.</p>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($product->variants->count()): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-collection me-1"></i> Danh sách biến thể (<?php echo e($product->variants->count()); ?>)</p>
                    <div class="table-responsive">
                        <table class="table table-sm variant-table mb-0">
                            <thead>
                                <tr>
                                    <th>Loại</th>
                                    <th>Thể tích</th>
                                    <th>Giá bán</th>
                                    <th>Giá sale</th>
                                    <th>SL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $vBuy  = (float)($v->price_buy  ?? 0);
                                    $vSale = (float)($v->price_sale ?? 0);
                                    $vWarn = ($vSale > 0 && $vSale < $vBuy);
                                ?>
                                <tr>
                                    <td><?php echo e($v->type ?? '—'); ?></td>
                                    <td><?php echo e($v->volume ?? '—'); ?></td>
                                    <td class="text-success fw-semibold"><?php echo e(number_format($vBuy, 0, ',', '.')); ?>₫</td>
                                    <td class="<?php echo e($vWarn ? 'text-danger fw-semibold' : 'text-primary fw-semibold'); ?>">
                                        <?php echo e(number_format($vSale, 0, ',', '.')); ?>₫
                                        <?php if($vWarn): ?><i class="bi bi-exclamation-triangle-fill text-danger" title="Giá sale < Giá bán"></i><?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if((int)$v->qty === 0): ?>
                                            <span class="badge bg-dark">0</span>
                                        <?php else: ?>
                                            <?php echo e($v->qty); ?>

                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/product/show.blade.php ENDPATH**/ ?>