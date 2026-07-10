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
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.category.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Danh Mục
                </a>
                <a href="{{ route('admin.category.trash') }}" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Thùng Rác
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.category.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="query" class="form-control border-start-0" 
                                placeholder="Tìm tên danh mục..." value="{{ request('query') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="parent_id" class="form-select">
                        <option value="">-- Tất cả cấp độ --</option>
                        <option value="0" {{ request('parent_id') === '0' ? 'selected' : '' }}>Danh mục gốc</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ request('parent_id') == $parent->id ? 'selected' : '' }}>
                                Thuộc: {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter me-1"></i>Lọc
                    </button>
                    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-tags me-2"></i>Danh sách danh mục
                <span class="badge bg-primary ms-2">{{ $categories->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th width="100">Hình ảnh</th>
                            <th>Tên Danh Mục</th>
                            <th>Slug</th>
                            <th width="100">Sản phẩm</th>
                            <th width="120">Trạng thái</th>
                            <th width="200">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories ?? [] as $category)
                        <tr>
                            <td class="cell-strong">{{ $category->id }}</td>
                            <td>
                                @if($category->image && $category->image !== 'default.png')
                                    <img src="{{ asset('images/category/' . $category->image) }}"
                                         alt="{{ $category->name }}"
                                         class="img-thumbnail"
                                         style="width:64px;height:64px;object-fit:cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                         style="width:64px;height:64px;">
                                        <i class="bi bi-collection text-muted fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $category->name }}</div>
                                @if($category->parent_id)
                                    <small class="text-muted">Danh mục con</small>
                                @else
                                    <small class="text-success">Danh mục gốc</small>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $category->slug }}</small></td>
                            <td>
                                <span class="badge bg-primary">{{ $category->products_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($category->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.category.show', $category->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.category.edit', $category->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.category.status', $category->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.category.delete', $category->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa danh mục \"{{ $category->name }}\"?')"
                                       title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-collection display-4"></i>
                                    <h5 class="mt-3">Không có danh mục nào</h5>
                                    <a href="{{ route('admin.category.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm danh mục
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Hiển thị {{ $categories->firstItem() }} đến {{ $categories->lastItem() }}
                    trong tổng số {{ $categories->total() }} kết quả
                </div>
                {{ $categories->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
