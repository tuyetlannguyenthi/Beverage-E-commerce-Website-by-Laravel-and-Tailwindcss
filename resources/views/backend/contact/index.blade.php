@extends('backend.layouts.app')

@section('title', 'Quản lý Liên Hệ')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Liên Hệ</h1>
                <p class="page-subtitle">Xem và quản lý các liên hệ từ khách hàng</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.contact.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Liên Hệ
                </a>
                <a href="{{ route('admin.contact.trash') }}" class="btn btn-danger">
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
            <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Danh sách liên hệ
                <span class="badge bg-primary ms-2">{{ $contacts->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th width="120">Điện thoại</th>
                            <th>Tiêu đề</th>
                            <th width="160">Ngày gửi</th>
                            <th width="120">Trạng thái</th>
                            <th width="160">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contacts as $contact)
                        <tr>
                            <td class="cell-strong">{{ $contact->id }}</td>
                            <td class="fw-bold">{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ Str::limit($contact->title, 50) }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $contact->created_at ? $contact->created_at->format('d/m/Y H:i') : '—' }}
                                </small>
                            </td>
                            <td>
                                @if($contact->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Đã xem</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-circle-fill me-1"></i>Chưa xem</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.contact.show', $contact->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.contact.edit', $contact->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.contact.status', $contact->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.contact.delete', $contact->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa liên hệ này?')"
                                       title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-envelope display-4"></i>
                                    <h5 class="mt-3">Không có liên hệ nào</h5>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($contacts->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $contacts->firstItem() }} đến {{ $contacts->lastItem() }} / {{ $contacts->total() }}</div>
                {{ $contacts->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
