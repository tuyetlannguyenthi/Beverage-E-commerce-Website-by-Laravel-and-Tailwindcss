@extends('backend.layouts.app')

@section('title', 'Thùng rác Người Dùng')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title text-danger">Thùng rác Người Dùng</h1>
            <p class="page-subtitle">Danh sách người dùng đã bị xóa tạm thời</p>
        </div>
        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">Hình</th>
                            <th>Họ tên / Tài khoản</th>
                            <th>Email</th>
                            <th>Ngày xóa</th>
                            <th class="text-end pe-4" style="width: 200px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <img src="{{ asset('images/user/' . ($user->thumbnail ?: 'default-user.png')) }}" 
                                         class="rounded-circle grayscale opacity-75" style="width: 48px; height: 48px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $user->fullname }}</div>
                                    <div class="text-muted small">@ {{ $user->username }}</div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->deleted_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm bg-white rounded-pill overflow-hidden">
                                        <a href="{{ route('admin.user.restore', $user->id) }}" class="btn btn-sm btn-light border-0" title="Khôi phục">
                                            <i class="bi bi-arrow-counterclockwise text-success"></i>
                                        </a>
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn người dùng này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border-0" title="Xóa vĩnh viễn">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Thùng rác trống.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
