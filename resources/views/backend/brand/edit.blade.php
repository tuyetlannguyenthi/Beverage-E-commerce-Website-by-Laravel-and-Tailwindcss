@extends('backend.layouts.app')

@section('title', 'Chỉnh Sửa Thương Hiệu')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh Sửa Thương Hiệu</h1>
                <p class="page-subtitle">Cập nhật thông tin thương hiệu: {{ $brand->name }}</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.brand.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <!-- Brand Form -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-pencil me-2"></i>
                Thông tin thương hiệu
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data" id="brandForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required value="{{ old('name', $brand->name) }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" {{ old('status', $brand->status) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                                <option value="0" {{ old('status', $brand->status) === 0 ? 'selected' : '' }}>Khóa</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Mô tả thương hiệu">{{ old('description', $brand->description) }}</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="slug" class="form-label">Đường dẫn (Slug)</label>
                            <input type="text" class="form-control" id="slug" name="slug" placeholder="hand-made-drink" value="{{ old('slug', $brand->slug) }}">
                            <small class="form-text text-muted">Tự động tạo từ tên nếu để trống. Cẩn thận khi thay đổi vì có thể ảnh hưởng SEO.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Thứ tự</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" min="0" placeholder="Để trống để tự động" value="{{ old('sort_order', $brand->sort_order) }}">
                            <small class="form-text text-muted">Số nhỏ hơn sẽ hiển thị trước.</small>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="logo" class="form-label">Hình ảnh (Logo)</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <small class="form-text text-muted">Logo/banner thương hiệu</small>
                    <div class="logo-preview mt-3 text-center" id="logoPreview" style="{{ $brand->image ? '' : 'display: none;' }}">
                        @if($brand->image)
                            <img src="{{ asset('images/brand/' . $brand->image) }}" alt="Logo Preview" class="img-thumbnail" style="max-width: 200px;">
                        @else
                            <img src="" alt="Logo Preview" class="img-thumbnail" style="max-width: 200px;">
                        @endif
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
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        const logoInput = document.getElementById('logo');
        const logoPreview = document.getElementById('logoPreview');
        const logoPreviewImg = logoPreview.querySelector('img');

        // Hàm xóa dấu tiếng Việt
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
            str = str.replace(/Ỳ|Ý|Ỵ|Ỷ|Ỹ/g, "Y");
            str = str.replace(/Đ/g, "D");
            // Some system encode vietnamese combining accent as individual utf-8 characters
            str = str.replace(/\u0300|\u0301|\u0303|\u0309|\u0323/g, ""); // ̀ ́ ̃ ̉ ̣
            str = str.replace(/\u02C6|\u0306|\u031B/g, ""); // ˆ ̆ ̛  Â, Ê, Ă, Ơ, Ư
            // Remove extra spaces
            str = str.replace(/ + /g," ");
            str = str.trim();
            // Remove punctuations
            str = str.replace(/!|@|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\;|\'|\"|\&|\#|\[|\]|~|\$|_|`|-|{|}|\||\\/g," ");
            return str;
        }

        // Auto generate slug
        nameInput.addEventListener('input', function() {
            if (slugInput.value.trim() === '' || slugInput.dataset.autoGenerate === 'true') {
                slugInput.dataset.autoGenerate = 'true';
                let slug = removeVietnameseTones(this.value);
                slug = slug.toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\w\-]+/g, '')
                    .replace(/\-\-+/g, '-')
                    .replace(/^-+/, '')
                    .replace(/-+$/, '');
                slugInput.value = slug;
            }
        });

        slugInput.addEventListener('input', function() {
            this.dataset.autoGenerate = 'false';
        });

        // Image preview
        logoInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreviewImg.src = e.target.result;
                    logoPreview.style.display = 'block';
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                if(!logoPreviewImg.src.includes('images/brand')) {
                   logoPreview.style.display = 'none';
                }
            }
        });
    });
</script>
@endpush
