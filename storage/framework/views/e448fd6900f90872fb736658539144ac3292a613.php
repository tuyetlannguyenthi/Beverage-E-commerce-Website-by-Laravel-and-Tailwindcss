<?php $__env->startSection('title', 'Chỉnh sửa Sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh sửa Sản phẩm</h1>
            </div>
            <div class="col-auto">
                <a href="<?php echo e(route('admin.product.index')); ?>" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.product.update', ['product' => $product->id])); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="text" id="name" name="name" value="<?php echo e(old('name', $product->name)); ?>">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="slug">Slug <span class="text-danger">*</span></label>
                            <input class="form-control <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="text" id="slug" name="slug" value="<?php echo e(old('slug', $product->slug)); ?>">
                            <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Mô tả ngắn</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo e(old('description', $product->description)); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="content">Nội dung chi tiết <span class="text-danger">*</span></label>
                            <textarea class="form-control <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="content" name="content" rows="6"><?php echo e(old('content', $product->content)); ?></textarea>
                            <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="thumbnail">Hình ảnh chính</label>
                            <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                            <?php if($product->thumbnail): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" alt="Thumbnail" class="img-thumbnail" style="width: 160px; height: 160px; object-fit: cover;">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hình ảnh bổ sung</label>
                            <input class="form-control" type="file" id="additional_images" name="additional_images[]" multiple>
                            <?php if(isset($images) && $images->count()): ?>
                                <div class="row g-2 mt-2">
                                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-4 col-md-3">
                                        <div class="position-relative">
                                            <img src="<?php echo e(asset('images/product/' . $img->image)); ?>" class="img-thumbnail" style="width: 100%; height: 96px; object-fit: cover;">
                                            <button type="button" class="btn btn-sm btn-danger delete-additional-image position-absolute top-0 end-0 m-1" data-url="<?php echo e(route('admin.product.image.delete', ['imageId' => $img->id])); ?>" title="Xóa ảnh"><i class="bi bi-x"></i></button>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="category_id">Danh mục</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php echo e($product->category_id == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="brand_id">Thương hiệu</label>
                            <select class="form-select" id="brand_id" name="brand_id">
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->id); ?>" <?php echo e($product->brand_id == $brand->id ? 'selected' : ''); ?>><?php echo e($brand->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
    <label class="form-label" for="price_buy">
        Giá bán <span class="text-danger">*</span>
    </label>
    <input class="form-control money"
           type="text"
           id="price_buy"
           name="price_buy"
           value="<?php echo e(old('price_buy', number_format($product->price_buy, 0, ',', '.'))); ?>"
           required>
</div>

<div class="mb-3">
    <div class="form-check">
        <input class="form-check-input"
               type="checkbox"
               id="has_sale_price"
               name="has_sale_price"
               <?php echo e(old('has_sale_price', $product->price_sale) ? 'checked' : ''); ?>>
        <label class="form-check-label" for="has_sale_price">
            Có giá giảm
        </label>
    </div>
</div>

<div class="mb-3"
     id="price_sale_container"
     style="<?php echo e($product->price_sale ? '' : 'display: none;'); ?>">

    <label class="form-label" for="price_sale">
        Giá sale (giảm giá)
    </label>

    <input class="form-control money <?php $__errorArgs = ['price_sale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
           type="text"
           id="price_sale"
           name="price_sale"
           value="<?php echo e(old('price_sale', $product->price_sale ? number_format($product->price_sale,0,',','.') : '')); ?>">

    <?php $__errorArgs = ['price_sale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="invalid-feedback"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <div class="form-text">
        Để trống nếu không có giá giảm
    </div>
</div>
                        <div class="mb-3">
                            <label class="form-label" for="qty">Số lượng <span class="text-danger">*</span></label>
                            <input class="form-control <?php $__errorArgs = ['qty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="number" id="qty" name="qty" value="<?php echo e(old('qty', $product->qty)); ?>" min="0" required>
                            <?php $__errorArgs = ['qty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="status">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" <?php echo e($product->status == 1 ? 'selected' : ''); ?>>Hoạt động</option>
                                <option value="2" <?php echo e($product->status == 2 ? 'selected' : ''); ?>>Ẩn</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variant Management Section -->
        <input type="hidden" id="variants_json" name="variants_json">
        <div class="row g-4 mt-2">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h5 class="card-title mb-0 font-weight-bold text-primary">
                            <i class="bi bi-layers-fill me-2"></i>Phân loại sản phẩm (Variants)
                        </h5>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" onclick="openAddVariantModal()">
                            <i class="bi bi-plus-lg me-1"></i>Thêm phân loại
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" width="80">Ảnh</th>
                                        <th>Loại</th>
                                        <th>Dung tích</th>
                                        <th>Giá bán</th>
                                        <th>Giá sale</th>
                                        <th>Số lượng</th>
                                        <th class="text-end pe-4">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="variantsTable">
                                    <!-- Rendered by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-12">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <button class="btn btn-primary btn-lg rounded-pill px-5 shadow" type="submit">
                            <i class="bi bi-save2 me-2"></i>Lưu tất cả thay đổi
                        </button>
                        <a href="<?php echo e(route('admin.product.index')); ?>" class="btn btn-link text-secondary ms-2">Hủy bỏ</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Variant Modal -->
<div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="variantModalTitle">Thêm phân loại</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="current_variant_index" value="-1">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Loại <span class="text-danger">*</span></label>
                        <select class="form-select" id="var_type">
                            <option value="Lon">Lon</option>
                            <option value="Hộp chai">Hộp chai</option>
                            <option value="Hộp carton">Hộp carton</option>
                            <option value="Cốc">Cốc</option>
                            <option value="Chai nhựa">Chai nhựa</option>
                            <option value="Túi">Túi</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dung tích <span class="text-danger">*</span></label>
                        <select class="form-select" id="var_volume">
                            <option value="250ml">250ml</option>
                            <option value="330ml">330ml</option>
                            <option value="500ml">500ml</option>
                            <option value="1L">1L</option>
                            <option value="1.5L">1.5L</option>
                            <option value="2L">2L</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá bán</label>
                        <input type="number" class="form-control" id="var_price_buy" placeholder="Mặc định theo SP">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá sale</label>
                        <input type="number" class="form-control" id="var_price_sale" placeholder="Mặc định theo SP">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Số lượng trong kho</label>
                        <input type="number" class="form-control" id="var_qty" value="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Ảnh biến thể</label>
                        <input type="file" id="var_thumbnail_file" class="form-control" onchange="uploadVariantImage(this)">
                        <input type="hidden" id="var_thumbnail">
                        <div id="var_thumbnail_preview" class="mt-2 text-center" style="display:none;">
                            <img src="" class="img-thumbnail" style="width:80px;height:80px;object-fit:cover;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="saveVariant()">Xác nhận</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
// State Management
let variants = <?php echo json_encode($variants ?? [], 15, 512) ?>;
const variantModal = new bootstrap.Modal(document.getElementById('variantModal'));

document.addEventListener('DOMContentLoaded', function () {
    renderVariants();
    updateParentProductFields();
    
    // Form sync
    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('variants_json').value = JSON.stringify(variants);
    });

    // CKEditor
    if (window.CKEDITOR) {
        const uploadUrl = '<?php echo e(route('admin.upload.ckeditor')); ?>?&_token=<?php echo e(csrf_token()); ?>';
        CKEDITOR.replace('description', { height: 150, filebrowserUploadUrl: uploadUrl, filebrowserUploadMethod: 'form' });
        CKEDITOR.replace('content', { height: 260, filebrowserUploadUrl: uploadUrl, filebrowserUploadMethod: 'form' });
    }

    // Sale Price Toggle
    const hasSalePriceCheckbox = document.getElementById('has_sale_price');
    const priceSaleContainer = document.getElementById('price_sale_container');
    const priceSaleInput = document.getElementById('price_sale');

    function toggleSalePrice() {
        if (hasSalePriceCheckbox.checked) {
            priceSaleContainer.style.display = 'block';
            priceSaleInput.required = true;
        } else {
            priceSaleContainer.style.display = 'none';
            priceSaleInput.required = false;
            priceSaleInput.value = '';
        }
    }

    hasSalePriceCheckbox.addEventListener('change', toggleSalePrice);
    toggleSalePrice(); // Init

    // Additional Image Management
    const csrfToken = '<?php echo e(csrf_token()); ?>';
    document.querySelectorAll('.delete-additional-image').forEach(btn => {
        btn.addEventListener('click', async function() {
            if(!confirm('Xóa ảnh này khỏi hệ thống?')) return;
            const url = this.dataset.url;
            const tile = this.closest('.col-4, .col-md-3');
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ _method: 'DELETE' })
                });
                if(res.ok) tile.remove();
            } catch (e) { alert('Lỗi khi xóa ảnh'); }
        });
    });
});

function updateParentProductFields() {
    const priceBuyInput = document.getElementById('price_buy');
    const priceSaleInput = document.getElementById('price_sale');
    const qtyInput = document.getElementById('qty');
    const hasSaleCheckbox = document.getElementById('has_sale_price');

    if (variants.length > 0) {
        // Calculate
        const qtys = variants.map(v => parseInt(v.qty) || 0);
        const totalQty = qtys.reduce((a, b) => a + b, 0);

        const buyPrices = variants.map(v => parseFloat(v.price_buy)).filter(p => !isNaN(p) && p !== null);
        const minBuyPrice = buyPrices.length > 0 ? Math.min(...buyPrices) : 0;

        const salePrices = variants.map(v => parseFloat(v.price_sale)).filter(p => !isNaN(p) && p !== null && p > 0);
        const minSalePrice = salePrices.length > 0 ? Math.min(...salePrices) : null;

        // Set values
        qtyInput.value = totalQty;
        qtyInput.readOnly = true;

        priceBuyInput.value = minBuyPrice > 0 ? minBuyPrice.toLocaleString('vi-VN') + 'đ' : '';
        priceBuyInput.readOnly = true;

        if (minSalePrice !== null) {
            hasSaleCheckbox.checked = true;
            document.getElementById('price_sale_container').style.display = 'block';
            priceSaleInput.value = minSalePrice.toLocaleString('vi-VN') + 'đ';
        } else {
            hasSaleCheckbox.checked = false;
            document.getElementById('price_sale_container').style.display = 'none';
            priceSaleInput.value = '';
        }
        priceSaleInput.readOnly = true;
        hasSaleCheckbox.disabled = true; // Disable checkbox
    } else {
        // Enable
        qtyInput.readOnly = false;
        priceBuyInput.readOnly = false;
        priceSaleInput.readOnly = false;
        hasSaleCheckbox.disabled = false;
    }
}

async function uploadVariantImage(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const formData = new FormData();
    formData.append('thumbnail', file);
    
    const previewContainer = document.getElementById('var_thumbnail_preview');
    const previewImg = previewContainer.querySelector('img');
    
    // Show uploading placeholder
    previewContainer.style.display = 'block';
    previewImg.src = 'https://placehold.co/80x80?text=Uploading...';
    
    try {
        const res = await fetch('<?php echo e(route('admin.product.variant.upload-thumbnail')); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('var_thumbnail').value = data.filename;
            previewImg.src = data.url;
        } else {
            alert(data.message || 'Lỗi khi upload ảnh');
            previewContainer.style.display = 'none';
        }
    } catch (e) {
        alert('Lỗi kết nối khi upload ảnh');
        previewContainer.style.display = 'none';
    }
}

function renderVariants() {
    const container = document.getElementById('variantsTable');
    container.innerHTML = '';
    
    if (variants.length === 0) {
        container.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted italic">Chưa có phân loại nào</td></tr>';
        return;
    }

    variants.forEach((v, index) => {
        const imgHtml = v.thumbnail 
            ? `<img src="/images/product/${v.thumbnail}" class="img-thumbnail" style="width:40px;height:40px;object-fit:cover;">`
            : `<div class="bg-light d-flex align-items-center justify-content-center rounded" style="width:40px;height:40px;"><i class="bi bi-image text-muted"></i></div>`;
        container.insertAdjacentHTML('beforeend', `
            <tr>
                <td class="ps-4">${imgHtml}</td>
                <td><span class="badge bg-soft-primary text-primary border border-primary px-3">${v.type}</span></td>
                <td><span class="fw-bold">${v.volume}</span></td>
                <td>${v.price_buy ? numberFormat(v.price_buy) + '₫' : '<span class="text-muted small">Mặc định</span>'}</td>
                <td>${v.price_sale ? numberFormat(v.price_sale) + '₫' : '<span class="text-muted small">Mặc định</span>'}</td>
                <td><span class="badge bg-light text-dark border px-3">${v.qty}</span></td>
                <td class="text-end pe-4">
                    <button type="button" class="btn btn-sm btn-outline-info rounded-circle me-1" onclick="editVariant(${index})"><i class="bi bi-pencil-square"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-circle" onclick="removeVariant(${index})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `);
    });
}

function openAddVariantModal() {
    document.getElementById('variantModalTitle').innerText = 'Thêm phân loại mới';
    document.getElementById('current_variant_index').value = '-1';
    document.getElementById('var_type').value = 'Lon';
    document.getElementById('var_volume').value = '330ml';
    document.getElementById('var_price_buy').value = '';
    document.getElementById('var_price_sale').value = '';
    document.getElementById('var_qty').value = '0';
    document.getElementById('var_thumbnail_file').value = '';
    document.getElementById('var_thumbnail').value = '';
    document.getElementById('var_thumbnail_preview').style.display = 'none';
    variantModal.show();
}

function editVariant(index) {
    const v = variants[index];
    document.getElementById('variantModalTitle').innerText = 'Chỉnh sửa phân loại';
    document.getElementById('current_variant_index').value = index;
    document.getElementById('var_type').value = v.type;
    document.getElementById('var_volume').value = v.volume;
    document.getElementById('var_price_buy').value = v.price_buy || '';
    document.getElementById('var_price_sale').value = v.price_sale || '';
    document.getElementById('var_qty').value = v.qty || 0;
    
    document.getElementById('var_thumbnail_file').value = '';
    document.getElementById('var_thumbnail').value = v.thumbnail || '';
    const previewContainer = document.getElementById('var_thumbnail_preview');
    if (v.thumbnail) {
        previewContainer.querySelector('img').src = '/images/product/' + v.thumbnail;
        previewContainer.style.display = 'block';
    } else {
        previewContainer.style.display = 'none';
    }
    
    variantModal.show();
}

function saveVariant() {
    const index = parseInt(document.getElementById('current_variant_index').value);
    const data = {
        type: document.getElementById('var_type').value,
        volume: document.getElementById('var_volume').value,
        price_buy: document.getElementById('var_price_buy').value ? parseFloat(document.getElementById('var_price_buy').value) : null,
        price_sale: document.getElementById('var_price_sale').value ? parseFloat(document.getElementById('var_price_sale').value) : null,
        qty: parseInt(document.getElementById('var_qty').value) || 0,
        thumbnail: document.getElementById('var_thumbnail').value || null,
        status: 1
    };

    if (index === -1) variants.push(data);
    else {
        if (variants[index].id) data.id = variants[index].id;
        variants[index] = data;
    }
    
    variantModal.hide();
    renderVariants();
    updateParentProductFields();
}

function removeVariant(index) {
    if (confirm('Bỏ phân loại này?')) {
        variants.splice(index, 1);
        renderVariants();
        updateParentProductFields();
    }
}

// Format numbers
function numberFormat(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}
</script>
<script>
document.querySelectorAll('.money').forEach(function(input) {

    input.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');

        if (value === '') {
            this.value = '';
            return;
        }

        this.value = Number(value).toLocaleString('vi-VN') + 'đ';
    });

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/product/edit.blade.php ENDPATH**/ ?>