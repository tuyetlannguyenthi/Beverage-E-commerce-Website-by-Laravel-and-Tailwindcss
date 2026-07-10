@extends('backend.layouts.app')

@section('title', 'Thêm Sản Phẩm Mới')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thêm Sản Phẩm Mới</h1>
                <p class="page-subtitle">Tạo sản phẩm mới với đầy đủ thông tin</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <!-- Product Form -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-plus-circle me-2"></i>
                Thông tin sản phẩm
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                
                <div class="row">
                    <!-- Left Column - Basic Info -->
                    <div class="col-lg-8">
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                       id="slug" name="slug" value="{{ old('slug') }}">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Để trống để tự động tạo từ tên sản phẩm</small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Danh mục</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Chọn danh mục</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="brand_id" class="form-label">Thương hiệu</label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" 
                                        id="brand_id" name="brand_id">
                                    <option value="">Chọn thương hiệu</option>
                                    @foreach($brands ?? [] as $brand)
                                        <option value="{{ $brand->id }}" 
                                                {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="price_buy" class="form-label">Giá bán <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('price_buy') is-invalid @enderror" 
                                           id="price_buy" name="price_buy" value="{{ old('price_buy') }}" 
                                           min="1000" step="1000" required>
                                    <span class="input-group-text">₫</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="has_sale_price" name="has_sale_price" {{ old('has_sale_price') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="has_sale_price">Có giá giảm</label>
                                    </div>
                                </div>
                                <div id="price_sale_container" style="display: none;">
                                    <label for="price_sale" class="form-label">Giá sale (giảm giá)</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('price_sale') is-invalid @enderror" 
                                            id="price_sale" name="price_sale" value="{{ old('price_sale') }}" 
                                            min="0" step="1000">
                                        <span class="input-group-text">₫</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="qty" class="form-label">Số lượng</label>
                                <input type="number" class="form-control @error('qty') is-invalid @enderror" 
                                       id="qty" name="qty" value="{{ old('qty', 0) }}" min="0">
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Ẩn</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Mô tả ngắn</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label">Nội dung chi tiết</label>
                            <textarea class="form-control" id="content" name="content" rows="6">{{ old('content') }}</textarea>
                        </div>
                    </div>

                    <!-- Right Column - Images -->
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="mb-0">Hình ảnh chính</h6></div>
                            <div class="card-body text-center">
                                <div class="thumbnail-preview mb-3" id="thumbnailPreview">
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-cloud-upload display-4 text-muted"></i>
                                    </div>
                                </div>
                                <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h6 class="mb-0">Hình ảnh bổ sung</h6></div>
                            <div class="card-body">
                                <div class="additional-images-preview mb-3" id="additionalImagesPreview"></div>
                                <input type="file" class="form-control" id="additional_images" name="additional_images[]" accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Variants Section -->
                <input type="hidden" id="variants_json" name="variants_json">
                <div class="row g-4 mt-4 mb-4">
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
                                            <tr><td colspan="7" class="text-center py-4 text-muted">Chưa có phân loại nào</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 text-end">
                        <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 me-2">Làm mới</button>
                        <button type="submit" class="btn btn-success rounded-pill px-5 shadow">Lưu sản phẩm</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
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
                        <input type="number" class="form-control" id="var_price_buy" placeholder="Theo giá SP">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá sale</label>
                        <input type="number" class="form-control" id="var_price_sale" placeholder="Theo giá SP">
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
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
let variants = [];
const variantModal = new bootstrap.Modal(document.getElementById('variantModal'));

function removeVietnameseTones(str) {
    str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g,"a"); 
    str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g,"e"); 
    str = str.replace(/ì|í|ị|ỉ|ĩ/g,"i"); 
    str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g,"o"); 
    str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g,"u"); 
    str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g,"y"); 
    str = str.replace(/đ/g,"d");
    str = str.replace(/À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ/g, "A");
    str = str.replace(/È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ/g, "E");
    str = str.replace(/Ì|Í|Ị|Ỉ|Ĩ/g, "I");
    str = str.replace(/Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ/g, "O");
    str = str.replace(/Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ/g, "U");
    str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
    str = str.replace(/Đ/g, "D");
    str = str.replace(/\u0300|\u0301|\u0303|\u0309|\u0323/g, "");
    str = str.replace(/\u02C6|\u0306|\u031B/g, "");
    str = str.replace(/ + /g," ");
    str = str.trim();
    str = str.replace(/!|@|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\;|\'|\"|\&|\#|\[|\]|~|\$|_|`|-|{|}|\||\\/g," ");
    return str;
}

document.addEventListener('DOMContentLoaded', function() {
    renderVariants();
    updateParentProductFields();

    // Form sync
    document.getElementById('productForm').addEventListener('submit', () => {
        document.getElementById('variants_json').value = JSON.stringify(variants);
    });

    // CKEditor
    if (window.CKEDITOR) {
        const uploadUrl = '{{ route('admin.upload.ckeditor') }}?&_token={{ csrf_token() }}';
        CKEDITOR.replace('description', { height: 150, filebrowserUploadUrl: uploadUrl, filebrowserUploadMethod: 'form' });
        CKEDITOR.replace('content', { height: 260, filebrowserUploadUrl: uploadUrl, filebrowserUploadMethod: 'form' });
    }

    // Slug generation
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    nameInput.addEventListener('input', function() {
        let text = removeVietnameseTones(this.value);
        slugInput.value = text.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').trim();
    });

    // Sale Price Toggle
    const hasSalePriceCheckbox = document.getElementById('has_sale_price');
    const priceSaleContainer = document.getElementById('price_sale_container');
    hasSalePriceCheckbox.addEventListener('change', () => {
        priceSaleContainer.style.display = hasSalePriceCheckbox.checked ? 'block' : 'none';
    });

    // Preview main image
    document.getElementById('thumbnail').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('thumbnailPreview').innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">`;
            reader.readAsDataURL(file);
        }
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

        priceBuyInput.value = minBuyPrice > 0 ? minBuyPrice : '';
        priceBuyInput.readOnly = true;

        if (minSalePrice !== null) {
            hasSaleCheckbox.checked = true;
            document.getElementById('price_sale_container').style.display = 'block';
            priceSaleInput.value = minSalePrice;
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
        const res = await fetch('{{ route('admin.product.variant.upload-thumbnail') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
        container.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted small italic">Chưa có phân loại nào</td></tr>';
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
    else variants[index] = data;
    variantModal.hide();
    renderVariants();
    updateParentProductFields();
}

function removeVariant(index) {
    if (confirm('Xóa phân loại này?')) {
        variants.splice(index, 1);
        renderVariants();
        updateParentProductFields();
    }
}

function numberFormat(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}
</script>
@endpush
