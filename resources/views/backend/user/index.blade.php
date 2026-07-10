@extends('backend.layouts.app')

@section('title', 'Quản lý Người Dùng')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Quản lý Người Dùng</h1>
            <p class="page-subtitle">Danh sách thành viên và quản trị viên</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-2"></i>Thêm người dùng
            </a>
            <a href="{{ route('admin.user.trash') }}" class="btn btn-outline-danger">
                <i class="bi bi-trash3 me-2"></i>Thùng rác
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 rounded-lg" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Search and Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.user.index') }}" method="GET" class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm tên, email, SĐT..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tất cả vai trò --</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Khách hàng</option>
                    </select>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button type="submit" class="btn btn-primary w-100">Lọc dữ liệu</button>
                </div>
                @if(request()->anyFilled(['search', 'role']))
                    <div class="col-md-3 col-lg-2">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary w-100">Xóa lọc</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">Hình</th>
                            <th>Họ tên / Tài khoản</th>
                            <th>Liên hệ</th>
                            <th>Vai trò</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-end pe-4" style="width: 200px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <img src="{{ asset('images/user/' . ($user->thumbnail ?: 'default-user.png')) }}" 
                                         class="rounded-circle shadow-sm" style="width: 48px; height: 48px; object-fit: cover;"
                                         onerror="this.src='{{ asset('images/user/default-user.png') }}'">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $user->fullname }}</div>
                                    <div class="text-muted small">@ {{ $user->username }}</div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
                                    <div class="small"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</div>
                                </td>
                                <td>
                                    @if($user->roles == 'admin')
                                        <span class="badge bg-danger px-3">Quản trị viên</span>
                                    @else
                                        <span class="badge bg-info px-3">Khách hàng</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.user.status', $user->id) }}" class="btn btn-sm btn-{{ $user->status == 1 ? 'outline-success' : 'outline-danger' }} rounded-pill px-3">
                                        @if($user->status == 1)
                                            <i class="bi bi-check2-circle me-1"></i>Hoạt động
                                        @else
                                            <i class="bi bi-x-circle me-1"></i>Đã khóa
                                        @endif
                                    </a>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white">
                                        <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-sm btn-light border-0" title="Chi tiết">
                                            <i class="bi bi-eye text-primary"></i>
                                        </a>
                                        <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-light border-0" title="Chỉnh sửa">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </a>
                                        <a href="{{ route('admin.user.delete', $user->id) }}" class="btn btn-sm btn-light border-0" title="Xóa">
                                            <i class="bi bi-trash text-danger"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                                    Chưa có người dùng nào được tạo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
