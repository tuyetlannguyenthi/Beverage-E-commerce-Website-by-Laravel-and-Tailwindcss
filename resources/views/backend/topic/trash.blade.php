@extends('backend.layouts.app')

@section('title', 'Thùng Rác Chủ Đề')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Thùng Rác Chủ Đề</h1>
                <p class="page-subtitle">Danh sách các chủ đề đã xóa tạm thời</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.topic.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 rounded-lg">
            <i class="bi bi-check2-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-trash me-2"></i>Chủ đề đã xóa</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Tên Chủ Đề</th>
                            <th>Slug</th>
                            <th width="200" class="text-center">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topics as $topic)
                        <tr>
                            <td class="cell-strong">{{ $topic->id }}</td>
                            <td class="fw-bold text-muted">{{ $topic->name }}</td>
                            <td><small class="text-muted">{{ $topic->slug }}</small></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.topic.restore', $topic->id) }}"
                                       class="btn btn-outline-success btn-icon" title="Khôi phục">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                    <form action="{{ route('admin.topic.destroy', $topic->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-icon" 
                                                onclick="return confirm('Xóa vĩnh viễn chủ đề này? Hành động này không thể hoàn tác.')"
                                                title="Xóa vĩnh viễn">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-trash display-4"></i>
                                    <h5 class="mt-3">Thùng rác trống</h5>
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
            {{ $topics->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
