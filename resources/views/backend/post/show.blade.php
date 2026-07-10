@extends('backend.layouts.app')

@section('title', 'Chi Tiết Bài Viết')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi Tiết Bài Viết</h1>
                <p class="page-subtitle">Xem chi tiết bài viết: {{ $posts->title }}</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.post.edit', $posts->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.post.delete', $posts->id) }}" 
                   class="btn btn-outline-danger"
                   onclick="return confirm('Xóa bài viết này?')">
                    <i class="bi bi-trash me-2"></i>Thùng rác
                </a>
                <a href="{{ route('admin.post.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Nội dung bài viết</h5>
                    <span class="badge bg-info">{{ $posts->type }}</span>
                </div>
                <div class="card-body">
                    <h3 class="fw-bold mb-3">{{ $posts->title }}</h3>
                    <div class="mb-4">
                        @if($posts->thumbnail)
                            <img src="{{ asset('images/post/' . $posts->thumbnail) }}" 
                                 alt="{{ $posts->title }}"
                                 class="img-fluid rounded shadow-sm mb-3" style="max-height: 400px; width: 100%; object-fit: cover;">
                        @endif
                    </div>
                    <div class="post-content p-3 border rounded bg-light" style="min-height: 200px;">
                        {!! $posts->content !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Thông tin bổ sung</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span class="text-muted">Chủ đề</span>
                            <span class="fw-bold text-primary">{{ $posts->topic->name ?? 'Không có' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span class="text-muted">Trạng thái</span>
                            @if($posts->status == 1)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-danger">Ẩn</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span class="text-muted">Ngày tạo</span>
                            <span>{{ $posts->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span class="text-muted">Người tạo</span>
                            <span>ID: {{ $posts->created_by }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-quote me-2"></i>Mô tả ngắn</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0 text-muted italic">{{ $posts->description ?: 'Không có mô tả ngắn' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
