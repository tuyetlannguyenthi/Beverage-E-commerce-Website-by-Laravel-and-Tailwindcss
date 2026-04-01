@extends('backend.layouts.app')

@section('title', 'Quản lý Thương Hiệu')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Thương Hiệu</h1>
                <p class="page-subtitle">Quản lý tất cả thương hiệu sản phẩm trong hệ thống</p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Thương Hiệu
                </button>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <form method="GET" action="{{ route('admin.brand.index') }}">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="search" class="form-label">Tìm kiếm</label>
            <input type="text" name="search" class="form-control" id="search" placeholder="Tên thương hiệu..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <label for="statusFilter" class="form-label">Trạng thái</label>
            <select class="form-select" name="status" id="statusFilter">
                <option value="">Tất cả</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Ẩn</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-2"></i>Tìm kiếm
            </button>
        </div>
    </div>
</form>
  <!-- Brands Grid -->
    <div class="row" id="brandsContainer">
        @forelse($brands ?? [] as $brand)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card brand-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="brand-logo mb-3">
                            @if($brand->logo)
                                <img src="{{ asset('images/brands/' . $brand->logo) }}" 
                                     alt="{{ $brand->name }}" 
                                     class="img-fluid rounded" 
                                     style="max-width: 120px; max-height: 80px; object-fit: contain;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 120px; height: 80px;">
                                    <i class="bi bi-award text-muted fs-1"></i>
                                </div>
                            @endif
                        </div>
                        
                        <h5 class="card-title fw-bold mb-2">{{ $brand->name }}</h5>
                        
                        @if($brand->description)
                            <p class="card-text text-muted">{{ Str::limit($brand->description, 100) }}</p>
                        @endif
                    </div>
                    
                    <div class="brand-stats row text-center mb-3">
                        <div class="col-4">
                            <div class="stat-number fw-bold text-primary">{{ $brand->products_count ?? 0 }}</div>
                            <div class="stat-label small text-muted">Sản phẩm</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number fw-bold text-success">0</div>
                            <div class="stat-label small text-muted">Đã bán</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number fw-bold text-info">{{ $brand->views_count ?? 0 }}</div>
                            <div class="stat-label small text-muted">Lượt xem</div>
                        </div>
                    </div>
                    
                    <div class="brand-meta">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-{{ $brand->status == 1 ? 'success' : 'danger' }}">
                                <i class="bi bi-{{ $brand->status == 1 ? 'check-circle' : 'x-circle' }} me-1"></i>
                                {{ $brand->status == 1 ? 'Hoạt động' : 'Ẩn' }}
                            </span>
                            <small class="text-muted">ID: {{ $brand->id }}</small>
                        </div>
                        
                        {{-- Website removed as requested --}}

                        @if($brand->slug)
                            <div class="mb-2">
                                <small class="text-muted">Slug: {{ $brand->slug }}</small>
                            </div>
                            @endif

                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                Tạo: {{ $brand->created_at ? $brand->created_at->format('d/m/Y') : '—' }}
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-primary btn-sm flex-fill" href="{{ route('admin.brand.edit', ['brand' => $brand->id]) }}">
                            <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                        </a>
                        <a class="btn btn-outline-info btn-sm" href="{{ route('admin.brand.show', ['brand' => $brand->id]) }}">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a class="btn btn-outline-danger btn-sm" href="{{ route('admin.brand.delete', ['brand' => $brand->id]) }}" onclick="return confirm('Xóa thương hiệu \"{{ $brand->name }}\"?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-award display-4"></i>
                        <h5 class="mt-3">Không có thương hiệu nào</h5>
                        <p>Hãy thêm thương hiệu đầu tiên để bắt đầu</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                            <i class="bi bi-plus-lg me-2"></i>Thêm thương hiệu
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
        </div>

    <!-- Pagination -->
    @if(isset($brands) && $brands->hasPages())
    <div class="d-flex justify-content-center mt-4">
            {{ $brands->links() }}
        </div>
    @endif
</div>

<!-- Add Brand Modal -->
<div class="modal fade" id="addBrandModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Thêm Thương Hiệu Mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addBrandForm" action="{{ route('admin.brand.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="description" name="description" rows="3" 
                                  placeholder="Mô tả về thương hiệu..."></textarea>
                    </div>
                    
                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       placeholder="thuong-hieu">
                                <small class="form-text text-muted">Để trống để tự động tạo từ tên</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo thương hiệu</label>
                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                        <small class="form-text text-muted">Kích thước khuyến nghị: 300x200px</small>
                    </div>
                    
                    <div class="logo-preview text-center" id="logoPreview" style="display: none;">
                        <img src="" alt="Logo Preview" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-2"></i>Thêm thương hiệu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Brand Modal -->
<div class="modal fade" id="editBrandModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>
                    Chỉnh Sửa Thương Hiệu
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editBrandForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="edit_name" class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="edit_status" name="status">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="edit_slug" name="slug">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_logo" class="form-label">Logo thương hiệu</label>
                        <input type="file" class="form-control" id="edit_logo" name="logo" accept="image/*">
                        <small class="form-text text-muted">Để trống nếu không muốn thay đổi</small>
                    </div>
                    
                    <div class="current-logo mb-3" id="currentLogo">
                        <label class="form-label">Logo hiện tại</label>
                        <div class="text-center">
                            <img src="" alt="Current Logo" class="img-thumbnail" style="max-width: 150px;">
                        </div>
                    </div>
                    
                    <div class="logo-preview text-center" id="editLogoPreview" style="display: none;">
                        <label class="form-label">Logo mới</label>
                        <div class="text-center">
                            <img src="" alt="New Logo Preview" class="img-thumbnail" style="max-width: 150px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa thương hiệu "<strong id="brandName"></strong>"?</p>
                <p class="text-danger mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Hành động này không thể hoàn tác!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteBrandForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </form>
            </div>
        </div>
        </div>
    </div>
@endsection

@push('scripts')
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
                .trim('-');
            slugInput.value = slug;
        }
    });

    // Logo preview for add form
    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');
    
    logoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                logoPreview.querySelector('img').src = e.target.result;
                logoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    // Logo preview for edit form
    const editLogoInput = document.getElementById('edit_logo');
    const editLogoPreview = document.getElementById('editLogoPreview');
    
    editLogoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                editLogoPreview.querySelector('img').src = e.target.result;
                editLogoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    const addForm = document.getElementById('addBrandForm');
    addForm.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        if (!name) {
            e.preventDefault();
            alert('Vui lòng nhập tên thương hiệu');
            document.getElementById('name').focus();
        }
    });
});

// Filter brands function
function filterBrands() {
    const search = document.getElementById('search').value;
    const status = document.getElementById('statusFilter').value;
    
    // Implement filtering logic here
    console.log('Filtering:', { search, status });
    
    // You can make an AJAX call to filter brands
    // For now, just show a message
    if (search || status) {
        alert('Tính năng lọc đang được phát triển');
    }
}

// Edit brand function
function editBrand(id) {
    // Fetch brand data and populate form
    fetch(`/admin/brands/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_description').value = data.description || '';
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_slug').value = data.slug || '';
            
            // Show current logo
            if (data.logo) {
                document.getElementById('currentLogo').querySelector('img').src = `/images/brands/${data.logo}`;
                document.getElementById('currentLogo').style.display = 'block';
            } else {
                document.getElementById('currentLogo').style.display = 'none';
            }
            
            document.getElementById('editBrandForm').action = `/admin/brands/${id}`;
            
            const editModal = new bootstrap.Modal(document.getElementById('editBrandModal'));
            editModal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi tải thông tin thương hiệu');
        });
}

// Delete brand function
function deleteBrand(id, name) {
    document.getElementById('brandName').textContent = name;
    document.getElementById('deleteBrandForm').action = `/admin/brands/${id}`;
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteBrandModal'));
    deleteModal.show();
}

// View brand function
function viewBrand(id) {
    window.location.href = `/admin/brands/${id}`;
}
</script>

<style>
.brand-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.brand-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.stat-number {
    font-size: 1.5rem;
}

.brand-logo img {
    transition: transform 0.3s ease;
}

.brand-card:hover .brand-logo img {
    transform: scale(1.05);
}

.brand-meta {
    border-top: 1px solid #dee2e6;
    padding-top: 1rem;
    margin-top: 1rem;
}

.logo-preview img {
    transition: all 0.3s ease;
}

.logo-preview img:hover {
    transform: scale(1.1);
}
</style>
@endpush
