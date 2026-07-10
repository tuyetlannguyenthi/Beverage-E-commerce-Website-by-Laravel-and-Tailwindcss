@extends('backend.layouts.app')

@section('title', 'Quản lý Banner')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Banner</h1>
                <p class="page-subtitle">Quản lý banner hiển thị trên website</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.banner.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Banner
                </a>
                <a href="{{ route('admin.banner.trash') }}" class="btn btn-danger">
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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-image me-2"></i>Danh sách Banner
                <span class="badge bg-primary ms-2">{{ $banners->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th width="120">Hình ảnh</th>
                            <th>Tên Banner</th>
                            <th>Liên kết</th>
                            <th width="120">Vị trí</th>
                            <th width="120">Trạng thái</th>
                            <th width="200">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                        <tr>
                            <td class="cell-strong">{{ $banner->id }}</td>
                            <td>
                                @if($banner->image)
                                    <img src="{{ asset('images/banner/' . $banner->image) }}"
                                         alt="{{ $banner->name }}"
                                         class="img-thumbnail"
                                         style="width:100px;height:60px;object-fit:cover;"
                                         onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                         style="width:100px;height:60px;">
                                        <i class="bi bi-image text-muted fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $banner->name }}</td>
                            <td>
                                @if($banner->link)
                                    <a href="{{ $banner->link }}" target="_blank" class="text-primary small">
                                        {{ Str::limit($banner->link, 40) }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $banner->position }}</span></td>
                            <td>
                                @if($banner->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.banner.show', $banner->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.banner.edit', $banner->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.banner.status', $banner->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.banner.delete', $banner->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa banner \"{{ $banner->name }}\"?')"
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
                                    <i class="bi bi-image display-4"></i>
                                    <h5 class="mt-3">Không có banner nào</h5>
                                    <a href="{{ route('admin.banner.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm banner
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($banners->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Hiển thị {{ $banners->firstItem() }} đến {{ $banners->lastItem() }}
                    trong tổng số {{ $banners->total() }} kết quả
                </div>
                {{ $banners->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
