@extends('backend.layouts.app')

@section('title', 'Chi Tiết Chủ Đề')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi Tiết Chủ Đề</h1>
                <p class="page-subtitle">Xem thông tin chi tiết của chủ đề: {{ $topics->name }}</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.topic.edit', $topics->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.topic.delete', $topics->id) }}" 
                   class="btn btn-outline-danger"
                   onclick="return confirm('Xóa chủ đề này?')">
                    <i class="bi bi-trash me-2"></i>Thùng rác
                </a>
                <a href="{{ route('admin.topic.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Thông tin chi tiết</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th width="200" class="bg-light">ID</th>
                            <td>{{ $topics->id }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tên Chủ Đề</th>
                            <td class="fw-bold">{{ $topics->name }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Slug</th>
                            <td>{{ $topics->slug }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Thứ tự</th>
                            <td>{{ $topics->sort_order }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Mô tả</th>
                            <td>{{ $topics->description }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Trạng thái</th>
                            <td>
                                @if($topics->status == 1)
                                    <span class="badge bg-success">Hoạt động</span>
                                @else
                                    <span class="badge bg-danger">Ẩn</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ngày tạo</th>
                            <td>{{ $topics->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Lần cuối cập nhật</th>
                            <td>{{ $topics->updated_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
