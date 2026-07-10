@extends('backend.layouts.app')

@section('title', 'Chi Tiết Menu')

@section('content')
<div class="main-content container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('admin.menu.index') }}" class="text-decoration-none">Menu</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Chi tiết</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="bi bi-menu-button-wide text-primary me-2"></i>Chi Tiết Menu</h1>
            <p class="text-muted mb-0">Xem thông tin cấu hình và phân cấp của menu: <strong class="text-dark">{{ $menu->name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn btn-warning text-white shadow-sm">
                <i class="bi bi-pencil me-2"></i>Chỉnh sửa
            </a>
            <a href="{{ route('admin.menu.delete', $menu->id) }}" 
               class="btn btn-outline-danger shadow-sm"
               onclick="return confirm('Xóa menu này?')">
                <i class="bi bi-trash me-2"></i>Thùng rác
            </a>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold text-primary"><i class="bi bi-info-circle me-2"></i>Thông tin cơ bản</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light bg-opacity-50">
                                <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tên Menu</small>
                                <span class="fs-5 fw-bold text-dark">{{ $menu->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light bg-opacity-50">
                                <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Vị trí hiển thị</small>
                                <span class="fs-5 fw-semibold text-dark">
                                    @if($menu->position == 'mainmenu')
                                        <i class="bi bi-layout-sidebar-inset text-primary me-1"></i> Main Menu
                                    @elseif($menu->position == 'footermenu')
                                        <i class="bi bi-layout-sidebar-reverse text-info me-1"></i> Footer Menu
                                    @else
                                        <i class="bi bi-grid-fill text-secondary me-1"></i> {{ $menu->position }}
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 border rounded bg-light bg-opacity-50">
                                <small class="text-muted d-block text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Đường dẫn liên kết (Link)</small>
                                <div class="d-flex align-items-center justify-content-between">
                                    <code class="fs-6 text-danger">{{ $menu->link }}</code>
                                    <button class="btn btn-sm btn-light border" onclick="navigator.clipboard.writeText('{{ $menu->link }}'); alert('Đã sao chép liên kết!')">
                                        <i class="bi bi-clipboard me-1"></i> Sao chép
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold text-primary"><i class="bi bi-gear-fill me-2"></i>Cấu hình & Phân cấp</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <tbody>
                                <tr>
                                    <td width="35%" class="text-muted border-0">ID Hệ thống</td>
                                    <td class="border-0"><span class="badge bg-secondary px-2.5 py-1.5 fs-7">#{{ $menu->id }}</span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Phân loại Menu (Type)</td>
                                    <td>
                                        @if($menu->type == 'custom')
                                            <span class="badge bg-warning text-dark"><i class="bi bi-link-45deg"></i> Custom Link</span>
                                        @elseif($menu->type == 'category')
                                            <span class="badge bg-info"><i class="bi bi-tags"></i> Danh mục sản phẩm</span>
                                        @elseif($menu->type == 'brand')
                                            <span class="badge bg-primary"><i class="bi bi-award"></i> Thương hiệu</span>
                                        @elseif($menu->type == 'topic')
                                            <span class="badge bg-success"><i class="bi bi-journal-text"></i> Chủ đề bài viết</span>
                                        @elseif($menu->type == 'page')
                                            <span class="badge bg-dark"><i class="bi bi-file-earmark-text"></i> Trang đơn</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $menu->type }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">ID của bảng liên quan (Table ID)</td>
                                    <td><code>{{ $menu->table_id ?? 'N/A' }}</code></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Phần tử cha (Parent)</td>
                                    <td>
                                        @if($menu->parent_id == 0)
                                            <span class="text-success fw-semibold"><i class="bi bi-diagram-3-fill"></i> Menu cấp gốc (Root)</span>
                                        @else
                                            <span class="text-muted"><i class="bi bi-arrow-right-short"></i> Cấp con của Menu ID: #{{ $menu->parent_id }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Thứ tự sắp xếp (Sort Order)</td>
                                    <td><span class="fw-bold">{{ $menu->sort_order }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold text-primary"><i class="bi bi-shield-check me-2"></i>Trạng thái hiển thị</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        @if($menu->status == 1)
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-3 mb-2" style="width: 60px; height: 60px;">
                                <i class="bi bi-check-circle-fill fs-2"></i>
                            </div>
                            <h4 class="text-success fw-bold">Hoạt động</h4>
                            <p class="text-muted small mb-0">Menu đang được hiển thị công khai ngoài website.</p>
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle p-3 mb-2" style="width: 60px; height: 60px;">
                                <i class="bi bi-x-circle-fill fs-2"></i>
                            </div>
                            <h4 class="text-danger fw-bold">Đang ẩn</h4>
                            <p class="text-muted small mb-0">Menu tạm thời ẩn khỏi giao diện khách hàng.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold text-primary"><i class="bi bi-clock-history me-2"></i>Nhật ký hệ thống</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3 align-items-start">
                        <div class="me-3">
                            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-circle">
                                <i class="bi bi-plus-circle fs-5"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Ngày tạo</small>
                            <span class="fw-semibold text-dark">{{ $menu->created_at ? $menu->created_at->format('d/m/Y H:i:s') : 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <span class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-circle">
                                <i class="bi bi-pencil-square fs-5"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Lần cuối cập nhật</small>
                            <span class="fw-semibold text-dark">{{ $menu->updated_at ? $menu->updated_at->format('d/m/Y H:i:s') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
