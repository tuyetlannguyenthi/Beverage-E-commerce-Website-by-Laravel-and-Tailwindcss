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
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                    </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="price_buy" class="form-label">Giá nhập</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('price_buy') is-invalid @enderror" 
                                           id="price_buy" name="price_buy" value="{{ old('price_buy') }}" 
                                           min="0" step="1000">
                                    <span class="input-group-text">₫</span>
                                </div>
                                @error('price_buy')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="price_sale" class="form-label">Giá bán <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('price_sale') is-invalid @enderror" 
                                           id="price_sale" name="price_sale" value="{{ old('price_sale') }}" 
                                           min="0" step="1000" required>
                                    <span class="input-group-text">₫</span>
                                </div>
                                @error('price_sale')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                    </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="qty" class="form-label">Số lượng</label>
                                <input type="number" class="form-control @error('qty') is-invalid @enderror" 
                                       id="qty" name="qty" value="{{ old('qty', 0) }}" min="0">
                                @error('qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Trạng thái</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status">
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Ẩn</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                    </div>
                </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Mô tả ngắn</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Mô tả ngắn gọn về sản phẩm...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                    </div>

                        <!-- Content -->
                        <div class="mb-4">
                            <label for="content" class="form-label">Nội dung</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="6" 
                                      placeholder="Mô tả chi tiết về sản phẩm...">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column - Images & Options -->
                    <div class="col-lg-4">
                        <!-- Thumbnail Upload -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bi bi-image me-2"></i>
                                    Hình ảnh chính
                                </h6>
                            </div>
                            <div class="card-body text-center">
                                <div class="thumbnail-preview mb-3" id="thumbnailPreview">
                                    <div class="bg-light border-2 border-dashed rounded d-flex align-items-center justify-content-center" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <div class="text-center">
                                            <i class="bi bi-cloud-upload display-4 text-muted"></i>
                                            <p class="text-muted mb-0">Chọn hình ảnh</p>
                                        </div>
                                    </div>
                                </div>
                                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                       id="thumbnail" name="thumbnail" accept="image/*">
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Kích thước khuyến nghị: 800x800px</small>
                            </div>
                    </div>

                        <!-- Additional Images -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bi bi-images me-2"></i>
                                    Hình ảnh bổ sung
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="additional-images-preview mb-3" id="additionalImagesPreview">
                                    <div class="text-center text-muted">
                                        <i class="bi bi-images"></i>
                                        <p class="mb-0">Chưa có hình ảnh</p>
                                    </div>
                                </div>
                                <input type="file" class="form-control" id="additional_images" 
                                       name="additional_images[]" accept="image/*" multiple>
                                <small class="form-text text-muted">Có thể chọn nhiều hình ảnh</small>
                            </div>
                    </div>

                        
                    </div>
                    </div>

                <!-- Form Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-2"></i>Làm mới
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-2"></i>Lưu sản phẩm
                            </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from name
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    
    nameInput.addEventListener('input', function() {
        if (!slugInput.value) {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
            slugInput.value = slug;
        }
    });

    // Initialize CKEditor
    if (window.CKEDITOR) {
        const uploadUrl = '{{ route('admin.upload.ckeditor') }}?&_token={{ csrf_token() }}';
        
        // CKEditor cho mô tả ngắn (description)
        CKEDITOR.replace('description', {
            height: 150,
            filebrowserUploadUrl: uploadUrl,
            filebrowserUploadMethod: 'form',
            toolbar: [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'insert', items: ['Image'] },
                { name: 'tools', items: ['Maximize'] }
            ],
            removeButtons: 'Save,NewPage,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,About,ShowBlocks,Language,Flash,Smiley,PageBreak,Iframe,Styles,Format,Font,FontSize,TextColor,BGColor,JustifyLeft,JustifyCenter,JustifyRight,JustifyBlock,BidiLtr,BidiRtl,CreateDiv,Blockquote,Table,HorizontalRule,SpecialChar,RemoveFormat,Source'
        });
        
        // CKEditor cho nội dung chi tiết (content)
        CKEDITOR.replace('content', {
            height: 260,
            filebrowserUploadUrl: uploadUrl,
            filebrowserUploadMethod: 'form',
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'SpellChecker', 'Scayt'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks', '-', 'About'] }
            ]
        });
    }

    // Thumbnail preview
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnailPreview');
    
    thumbnailInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                thumbnailPreview.innerHTML = `
                    <img src="${e.target.result}" alt="Thumbnail Preview" 
                         class="img-fluid rounded" style="max-width: 200px; max-height: 200px;">
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    // Additional images preview
    const additionalImagesInput = document.getElementById('additional_images');
    const additionalImagesPreview = document.getElementById('additionalImagesPreview');
    
    additionalImagesInput.addEventListener('change', function() {
        const files = Array.from(this.files);
        if (files.length > 0) {
            let previewHTML = '<div class="row g-2">';
            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgElement = document.querySelector(`#img-${index}`);
                    if (imgElement) {
                        imgElement.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
                
                previewHTML += `
                    <div class="col-6">
                        <div class="position-relative">
                            <img id="img-${index}" src="" alt="Preview ${index + 1}" 
                                 class="img-thumbnail" style="width: 100%; height: 100px; object-fit: cover;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                    onclick="removeImage(${index})" style="margin: 2px;">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            previewHTML += '</div>';
            additionalImagesPreview.innerHTML = previewHTML;
        } else {
            additionalImagesPreview.innerHTML = `
                <div class="text-center text-muted">
                    <i class="bi bi-images"></i>
                    <p class="mb-0">Chưa có hình ảnh</p>
                </div>
            `;
        }
    });

    // Form validation
    const form = document.getElementById('productForm');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const priceSale = document.getElementById('price_sale').value;
        
        if (!name) {
            e.preventDefault();
            alert('Vui lòng nhập tên sản phẩm');
            document.getElementById('name').focus();
            return;
        }
        
        if (!priceSale || priceSale <= 0) {
            e.preventDefault();
            alert('Vui lòng nhập giá bán hợp lệ');
            document.getElementById('price_sale').focus();
            return;
        }
    });
});

function removeImage(index) {
    const input = document.getElementById('additional_images');
    const dt = new DataTransfer();
    const { files } = input;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }
    
    input.files = dt.files;
    
    // Trigger change event to update preview
    const event = new Event('change');
    input.dispatchEvent(event);
}
</script>
@endpush
