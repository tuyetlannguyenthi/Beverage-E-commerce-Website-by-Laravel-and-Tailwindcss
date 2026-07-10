@extends('backend.layouts.app')

@section('title', 'Chỉnh Sửa Banner')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh Sửa Banner</h1>
                <p class="page-subtitle">Cập nhật thông tin banner: {{ $banner->name }}</p>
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
            <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Thông tin Banner</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên Banner <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="{{ old('name', $banner->name) }}" required>
                            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $banner->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Để trống nếu không muốn thay đổi hình.</small>
                            @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                            <div class="mt-3 text-center" id="imagePreview"
                                 style="{{ $banner->image ? '' : 'display:none;' }}">
                                @if($banner->image)
                                    <img src="{{ asset('images/banner/' . $banner->image) }}"
                                         alt="{{ $banner->name }}"
                                         id="previewImg"
                                         class="img-thumbnail"
                                         style="max-width:100%;max-height:300px;object-fit:contain;">
                                @else
                                    <img src="" alt="Preview" id="previewImg" class="img-thumbnail"
                                         style="max-width:100%;max-height:300px;object-fit:contain;">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Cài đặt Banner</h6>
                                <div class="mb-3">
                                    <label for="position" class="form-label">Vị trí <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="position" name="position"
                                           value="{{ old('position', $banner->position) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Thứ tự</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order"
                                           value="{{ old('sort_order', $banner->sort_order) }}" min="0">
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Trạng thái</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="1" {{ old('status', $banner->status) == 1 ? 'selected' : '' }}>Hoạt động</option>
                                        <option value="2" {{ old('status', $banner->status) == 2 ? 'selected' : '' }}>Ẩn</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end border-top pt-3">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-2"></i>Cập nhật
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
            document.getElementById('previewImg').src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
@endpush
