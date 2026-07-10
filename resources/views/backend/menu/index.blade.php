@extends('backend.layouts.app')

@section('title', 'Quản lý Menu')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Menu</h1>
                <p class="page-subtitle">Quản lý menu điều hướng website</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.menu.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Menu
                </a>
                <a href="{{ route('admin.menu.trash') }}" class="btn btn-danger">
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

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Danh sách Menu
                <span class="badge bg-primary ms-2">{{ $menus->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Tên Menu</th>
                            <th>Liên kết</th>
                            <th width="120">Vị trí</th>
                            <th width="100">Loại</th>
                            <th width="120">Trạng thái</th>
                            <th width="200">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                        <tr>
                            <td class="cell-strong">{{ $menu->id }}</td>
                            <td class="fw-bold">{{ $menu->name }}</td>
                            <td><small class="text-muted">{{ $menu->link }}</small></td>
                            <td><span class="badge bg-secondary">{{ $menu->position }}</span></td>
                            <td><small>{{ $menu->type }}</small></td>
                            <td>
                                @if($menu->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hiển thị</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.menu.show', $menu->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.menu.status', $menu->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.menu.delete', $menu->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa menu \"{{ $menu->name }}\"?')"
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
                                    <i class="bi bi-list-ul display-4"></i>
                                    <h5 class="mt-3">Không có menu nào</h5>
                                    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm menu
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($menus->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $menus->firstItem() }} đến {{ $menus->lastItem() }} / {{ $menus->total() }}</div>
                {{ $menus->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
