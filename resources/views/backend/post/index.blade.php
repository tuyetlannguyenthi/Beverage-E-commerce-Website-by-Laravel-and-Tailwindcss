@extends('backend.layouts.app')

@section('title', 'Quản lý Bài Viết')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Quản lý Bài Viết</h1>
                <p class="page-subtitle">Quản lý tất cả bài viết trên website</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.post.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Thêm Bài Viết
                </a>
                <a href="{{ route('admin.post.trash') }}" class="btn btn-danger">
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
            <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Danh sách bài viết
                <span class="badge bg-primary ms-2">{{ $posts->total() }}</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th width="100">Hình</th>
                            <th>Tiêu Đề</th>
                            <th width="150">Chủ Đề</th>
                            <th width="120">Trạng thái</th>
                            <th width="200">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td class="cell-strong">{{ $post->id }}</td>
                            <td>
                                @if($post->thumbnail)
                                    <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                                         alt="{{ $post->title }}"
                                         class="img-thumbnail"
                                         style="width:72px;height:56px;object-fit:cover;"
                                         onerror="this.onerror=null;this.parentNode.innerHTML='<div class=\'bg-light d-flex align-items-center justify-content-center rounded\' style=\'width:72px;height:56px;\'><i class=\'bi bi-image text-muted\' style=\'font-size:1.5rem;\'></i></div>'">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                         style="width:72px;height:56px;">
                                        <i class="bi bi-image text-muted fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $post->title }}</div>
                                @if($post->slug)
                                    <small class="text-muted">{{ Str::limit($post->slug, 40) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($post->topic)
                                    <span class="badge bg-info">{{ $post->topic->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($post->status == 1)
                                    <span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hiển thị</span>
                                @else
                                    <span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.post.show', $post->id) }}"
                                       class="btn btn-outline-info btn-icon" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.post.edit', $post->id) }}"
                                       class="btn btn-outline-warning btn-icon" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.post.status', $post->id) }}"
                                       class="btn btn-outline-secondary btn-icon" title="Đổi trạng thái">
                                        <i class="bi bi-toggle-on"></i>
                                    </a>
                                    <a href="{{ route('admin.post.delete', $post->id) }}"
                                       class="btn btn-outline-danger btn-icon"
                                       onclick="return confirm('Xóa bài viết này?')"
                                       title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-file-earmark-text display-4"></i>
                                    <h5 class="mt-3">Không có bài viết nào</h5>
                                    <a href="{{ route('admin.post.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-lg me-2"></i>Thêm bài viết
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($posts->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $posts->firstItem() }} đến {{ $posts->lastItem() }} / {{ $posts->total() }}</div>
                {{ $posts->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
