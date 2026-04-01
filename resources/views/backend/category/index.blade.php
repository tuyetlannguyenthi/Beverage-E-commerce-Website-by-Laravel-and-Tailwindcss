@extends('backend.layouts.app')

@section('title', 'Quản lý Danh Mục')

@section('content')
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Danh Mục</h1>
                <p class="page-subtitle">Quản lý tất cả danh mục sản phẩm trong hệ thống</p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Danh Mục
                </button>
                </div>
            </div>
        </div>

    <!-- Categories Grid -->
    <div class="row" id="categoriesContainer">
        @forelse($categories ?? [] as $category)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card category-card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="category-icon">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-collection text-primary fs-2"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); editCategory({{ $category->id }});">
                                        <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.category.show', ['category' => $category->id]) }}">
                                        <i class="bi bi-eye me-2"></i>Xem chi tiết
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}')">
                                        <i class="bi bi-trash me-2"></i>Xóa
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold mb-2">
                        <a href="{{ route('admin.product.index', ['category' => $category->id]) }}" class="text-decoration-none text-dark">
                            {{ $category->name }}
                        </a>
                    </h5>
                    
                    

                    <div class="category-stats d-flex justify-content-between align-items-center mb-3">
                        <div class="stat-item text-center">
                            <div class="stat-number fw-bold text-primary">{{ $category->products_count ?? 0 }}</div>
                            <div class="stat-label small text-muted">Sản phẩm</div>
                        </div>
                        <div class="stat-item text-center">
                            <div class="stat-number fw-bold text-success">{{ $category->subcategories_count ?? 0 }}</div>
                            <div class="stat-label small text-muted">Danh mục con</div>
                        </div>
                        <div class="stat-item text-center">
                            <div class="stat-number fw-bold text-info">{{ $category->views_count ?? 0 }}</div>
                            <div class="stat-label small text-muted">Lượt xem</div>
                        </div>
                    </div>
                    
                    <div class="category-meta">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-{{ $category->status == 1 ? 'success' : 'danger' }}">
                                <i class="bi bi-{{ $category->status == 1 ? 'check-circle' : 'x-circle' }} me-1"></i>
                                {{ $category->status == 1 ? 'Hoạt động' : 'Ẩn' }}
                            </span>
                            <small class="text-muted">ID: {{ $category->id }}</small>
                        </div>
                        @if($category->slug)
                            <div class="mt-2">
                                <small class="text-muted">Slug: {{ $category->slug }}</small>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="editCategory({{ $category->id }})">
                            <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-inbox display-4"></i>
                        <h5 class="mt-3">Không có danh mục nào</h5>
                        <p>Hãy thêm danh mục đầu tiên để bắt đầu</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="bi bi-plus-lg me-2"></i>Thêm danh mục
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
        </div>

    <!-- Pagination -->
    @if(isset($categories) && $categories->hasPages())
    <div class="d-flex justify-content-center mt-4">
            {{ $categories->links() }}
        </div>
    @endif
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Thêm Danh Mục Mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCategoryForm" action="{{ route('admin.category.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="1">Hoạt động</option>
                                    <option value="2">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="parent_id" class="form-label">Danh mục cha</label>
                                <select class="form-select" id="parent_id" name="parent_id">
                                    <option value="">Không có</option>
                                    @foreach($categories ?? [] as $cat)
                                        @if(!$cat->parent_id)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               placeholder="danh-muc">
                        <small class="form-text text-muted">Để trống để tự động tạo từ tên</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-2"></i>Thêm danh mục
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>
                    Chỉnh Sửa Danh Mục
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="edit_name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="edit_status" name="status">
                                    <option value="1">Hoạt động</option>
                                    <option value="2">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="edit_parent_id" class="form-label">Danh mục cha</label>
                                <select class="form-select" id="edit_parent_id" name="parent_id">
                                    <option value="">Không có</option>
                                    @foreach($categories ?? [] as $cat)
                                        @if(!$cat->parent_id)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="edit_slug" name="slug">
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
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa danh mục "<strong id="categoryName"></strong>"?</p>
                <p class="text-danger mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Hành động này không thể hoàn tác!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteCategoryForm" method="GET" style="display: inline;">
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

    // Form submission
    const addForm = document.getElementById('addCategoryForm');
    addForm.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        if (!name) {
            e.preventDefault();
            alert('Vui lòng nhập tên danh mục');
            document.getElementById('name').focus();
        }
    });
});

// Edit category function
function editCategory(id) {
    // Fetch category data (AJAX header) and populate form
    fetch(`/admin/category/${id}/edit`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(async (response) => {
        if (!response.ok) {
            const text = await response.text();
            throw new Error(`HTTP ${response.status} - ${text.substring(0, 120)}...`);
        }
        return response.json();
    })
    .then((data) => {
        if (!data || typeof data !== 'object') {
            throw new Error('Phản hồi không hợp lệ');
        }
        document.getElementById('edit_name').value = data.name ?? '';
        // description removed in DB/UI
        document.getElementById('edit_status').value = data.status ?? 1;
        const parentEl = document.getElementById('edit_parent_id');
        if (parentEl) parentEl.value = data.parent_id ?? '';
        const iconEl = document.getElementById('edit_icon');
        if (iconEl) iconEl.value = data.icon ?? '';
        document.getElementById('edit_slug').value = data.slug ?? '';

        document.getElementById('editCategoryForm').action = `/admin/category/${id}/update`;

        const editModal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
        editModal.show();
    })
    .catch((error) => {
        console.error('Edit category failed:', error);
        alert('Không tải được thông tin danh mục. Vui lòng thử lại.');
    });
}

// Delete category function
function deleteCategory(id, name) {
    document.getElementById('categoryName').textContent = name;
    document.getElementById('deleteCategoryForm').action = `/admin/category/${id}/delete`;
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'));
    deleteModal.show();
}

// View category function
function viewCategory(id) {
    window.location.href = `/admin/category/${id}`;
}
</script>

<style>
.category-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.stat-item {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
}

.category-icon {
    min-width: 60px;
}

.category-meta {
    border-top: 1px solid #dee2e6;
    padding-top: 1rem;
    margin-top: 1rem;
}

.hover-bg-light:hover {
    background-color: rgba(0,0,0,0.05) !important;
}
</style>
@endpush
