@extends('backend.layouts.app')

@section('title', 'Quản lý Chủ Đề')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Chủ Đề</h1>
                <p class="page-subtitle">Quản lý chủ đề bài viết</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.topic.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Chủ Đề
                </a>
                <a href="{{ route('admin.topic.trash') }}" class="btn btn-danger">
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
            <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Danh sách chủ đề
                <span class="badge bg-primary ms-2">{{ $topics->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Tên Chủ Đề</th>
                            <th>Slug</th>
                            <th width="120">Trạng thái</th>
                            <th width="200">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topics as $topic)
                        <tr>
                            <td class="cell-strong">{{ $topic->id }}</td>
                            <td class="fw-bold">{{ $topic->name }}</td>
                            <td><small class="text-muted">{{ $topic->slug }}</small></td>
                            <td>
                                @if($topic->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.topic.show', $topic->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.topic.edit', $topic->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.topic.status', $topic->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.topic.delete', $topic->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa chủ đề \"{{ $topic->name }}\"?')"
                                       title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-journal-text display-4"></i>
                                    <h5 class="mt-3">Không có chủ đề nào</h5>
                                    <a href="{{ route('admin.topic.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm chủ đề
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($topics->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $topics->firstItem() }} đến {{ $topics->lastItem() }} / {{ $topics->total() }}</div>
                {{ $topics->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
