<?php $__env->startSection('title', 'Chi tiết: ' . $product->name); ?>

<?php $__env->startPush('scripts'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/product-rich-content.css')); ?>">

<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-rich-text]').forEach(function (el) {
        el.innerHTML = DOMPurify.sanitize(el.dataset.rawHtml || '', {
            ADD_TAGS: ['figure', 'figcaption'],
            ADD_ATTR: ['target', 'rel', 'style', 'class', 'width', 'height', 'align']
        });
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
        max-height: none;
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
    $qty        = (int)($product->qty ?? 0);
    $statusCode = (int)$product->status;
    $outOfStock = ($qty === 0);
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
                                    <th>Tổng tồn kho</th>
                                    <td>
                                        <?php if($outOfStock): ?>
                                            <span class="badge bg-dark fs-6">0</span>
                                            <span class="text-warning small ms-2"><i class="bi bi-exclamation-triangle"></i> Hết hàng</span>
                                        <?php else: ?>
                                            <span class="fw-bold text-success fs-6"><?php echo e(number_format($qty)); ?></span>
                                            <span class="text-muted small ms-2">(tổng từ biến thể)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Số biến thể</th>
                                    <td>
                                        <?php if($product->allVariants->count()): ?>
                                            <span class="badge bg-info-subtle text-info"><?php echo e($product->allVariants->count()); ?> biến thể</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning">Chưa có biến thể — cần thêm giá/tồn kho</span>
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

            
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-file-richtext me-2 text-primary"></i>Mô tả sản phẩm</h6>
                </div>
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-card-text me-1"></i> Mô tả tóm tắt</p>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-rich-content','data' => ['html' => $product->description,'variant' => 'admin','emptyText' => 'Chưa có mô tả tóm tắt.','class' => 'mb-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-rich-content'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['html' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->description),'variant' => 'admin','empty-text' => 'Chưa có mô tả tóm tắt.','class' => 'mb-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                    <p class="pd-section-title"><i class="bi bi-journal-richtext me-1"></i> Mô tả chi tiết</p>
                    <?php $parsedContent = $product->parsed_content; ?>
                    <?php if(!empty($parsedContent)): ?>
                        <div class="accordion mb-0" id="productDetailAccordion">
                            <?php $isFirst = true; ?>
                            <?php $__currentLoopData = $parsedContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading_<?php echo e($key); ?>">
                                        <button class="accordion-button <?php echo e($isFirst ? '' : 'collapsed'); ?> fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_<?php echo e($key); ?>" aria-expanded="<?php echo e($isFirst ? 'true' : 'false'); ?>" aria-controls="collapse_<?php echo e($key); ?>">
                                            <span class="me-2"><?php echo e($section['icon']); ?></span>
                                            <?php echo e($section['title']); ?>

                                        </button>
                                    </h2>
                                    <div id="collapse_<?php echo e($key); ?>" class="accordion-collapse collapse <?php echo e($isFirst ? 'show' : ''); ?>" aria-labelledby="heading_<?php echo e($key); ?>" data-bs-parent="#productDetailAccordion">
                                        <div class="accordion-body">
                                            <div class="product-rich-content product-rich-content--admin" style="white-space: pre-wrap;"><?php echo e($section['body']); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <?php $isFirst = false; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-rich-content','data' => ['html' => $product->content,'variant' => 'admin','emptyText' => 'Chưa có mô tả chi tiết.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('product-rich-content'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['html' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->content),'variant' => 'admin','empty-text' => 'Chưa có mô tả chi tiết.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>


            
            <?php if($product->allVariants->count()): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-tags me-1"></i> Giá & tồn kho theo biến thể</p>
                    <?php $range = $product->price_range; ?>
                    <div class="alert alert-light border mb-3 py-2 small">
                        <strong>Khoảng giá:</strong>
                        <?php echo e(number_format($range['min_actual'], 0, ',', '.')); ?>₫
                        <?php if($range['min_actual'] !== $range['max_actual']): ?>
                            – <?php echo e(number_format($range['max_actual'], 0, ',', '.')); ?>₫
                        <?php endif; ?>
                        · <strong>Tổng tồn:</strong> <?php echo e(number_format($qty)); ?> sp
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm variant-table mb-0">
                            <thead>
                                <tr>
                                    <th width="80">Ảnh</th>
                                    <th>Loại</th>
                                    <th>Thể tích</th>
                                    <th>Giá nhập</th>
                                    <th>Giá bán</th>
                                    <th>Giá sale</th>
                                    <th>SL</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $product->allVariants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $vBuy  = (float)($v->price_buy  ?? 0);
                                    $vSale = (float)($v->price_sale ?? 0);
                                    $vWarn = ($vSale > 0 && $vSale >= $vBuy);
                                ?>
                                <tr>
                                    <td>
                                        <?php if($v->thumbnail): ?>
                                            <img src="<?php echo e(asset('images/product/' . $v->thumbnail)); ?>" alt="<?php echo e($v->type); ?>" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 48px; height: 48px;">
                                                <i class="bi bi-image text-muted" style="font-size: 1.2rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($v->type ?? '—'); ?></td>
                                    <td><?php echo e($v->volume ?? '—'); ?></td>
                                    <td class="text-muted fw-semibold"><?php echo e(number_format($v->price_cost ?? 0, 0, ',', '.')); ?>₫</td>
                                    <td class="text-success fw-semibold"><?php echo e(number_format($vBuy, 0, ',', '.')); ?>₫</td>
                                    <td class="<?php echo e($vWarn ? 'text-danger fw-semibold' : 'text-primary fw-semibold'); ?>">
                                        <?php if($vSale > 0): ?>
                                            <?php echo e(number_format($vSale, 0, ',', '.')); ?>₫
                                            <?php if($vWarn): ?><i class="bi bi-exclamation-triangle-fill text-danger ms-1" title="Giá sale phải nhỏ hơn giá bán"></i><?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if((int)$v->qty === 0): ?>
                                            <span class="badge bg-dark">0</span>
                                        <?php else: ?>
                                            <?php echo e($v->qty); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($v->status == 1): ?>
                                            <span class="badge bg-success">Hoạt động</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Ẩn</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="card mb-4">
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-2"><i class="bi bi-layers display-6 d-block mb-2"></i>Chưa có biến thể nào</p>
                    <a href="<?php echo e(route('admin.product.edit', $product->id)); ?>" class="btn btn-primary btn-sm">Thêm biến thể & giá</a>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/product/show.blade.php ENDPATH**/ ?>