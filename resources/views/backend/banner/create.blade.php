@extends('backend.layouts.app')

@section('title', 'Thêm Banner Mới')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thêm Banner Mới</h1>
                <p class="page-subtitle">Tạo banner mới để hiển thị trên website</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Thông tin Banner</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên Banner <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="{{ old('name') }}" required>
                            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="link" class="form-label">Liên kết</label>
                            <input type="text" class="form-control" id="link" name="link"
                                   value="{{ old('link') }}" placeholder="https://...">
                            @error('link')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Hình ảnh <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="image" name="image"
                                   accept="image/*" required>
                            <small class="text-muted">JPG, PNG, WebP (Max: 2MB). Kích thước tối ưu: 1920x600px</small>
                            @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            <div class="mt-3 text-center" id="imagePreview" style="display:none;">
                                <img src="" alt="Preview" class="img-thumbnail" style="max-width:100%;max-height:300px;object-fit:contain;">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Cài đặt Banner</h6>
                                <div class="mb-3">
                                    <label for="position" class="form-label">Vị trí <span class="text-danger">*</span></label>
                                    <select class="form-select" id="position" name="position" required>
                                        <option value="home-main" {{ old('position') == 'home-main' ? 'selected' : '' }}>Trang chủ - Chính</option>
                                        <option value="home-sub" {{ old('position') == 'home-sub' ? 'selected' : '' }}>Trang chủ - Phụ</option>
                                        <option value="category" {{ old('position') == 'category' ? 'selected' : '' }}>Danh mục</option>
                                        <option value="product" {{ old('position') == 'product' ? 'selected' : '' }}>Sản phẩm</option>
                                        @foreach($positions ?? [] as $pos)
                                            <option value="{{ $pos }}" {{ old('position') == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                                        @endforeach
                                    </select>
                                    @error('position')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Thứ tự</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order"
                                           value="{{ old('sort_order', 0) }}" min="0">
                                    <small class="text-muted">Số nhỏ hơn hiển thị trước.</small>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Trạng thái</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="1" selected>Hoạt động</option>
                                        <option value="2">Ẩn</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end border-top pt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>Lưu Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('image').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        const preview = document.getElementById('imagePreview');
        reader.onload = e => {
            preview.querySelector('img').src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
@endpush
