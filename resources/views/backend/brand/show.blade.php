@extends('backend.layouts.app')

@section('title', 'Chi Tiết Thương Hiệu')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi Tiết Thương Hiệu</h1>
                <p class="page-subtitle">Xem thông tin chi tiết: {{ $brand->name }}</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.brand.edit', $brand->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.brand.delete', $brand->id) }}" 
                   class="btn btn-outline-danger"
                   onclick="return confirm('Xóa thương hiệu này?')">
                    <i class="bi bi-trash me-2"></i>Thùng rác
                </a>
                <a href="{{ route('admin.brand.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header text-center py-4 bg-light">
                    @if($brand->image)
                        <img src="{{ asset('images/brand/' . $brand->image) }}" 
                             alt="{{ $brand->name }}"
                             class="img-fluid rounded shadow-sm" style="max-height: 150px;">
                    @else
                        <div class="bg-white rounded shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif
                    <h4 class="mt-3 fw-bold mb-0">{{ $brand->name }}</h4>
                    <p class="text-muted small mb-0">{{ $brand->slug }}</p>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">ID</span>
                            <span class="fw-bold">{{ $brand->id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Trạng thái</span>
                            @if($brand->status == 1)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-danger">Ẩn</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 border-0">
                            <span class="text-muted">Thứ tự</span>
                            <span class="fw-bold">{{ $brand->sort_order }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4 h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Mô tả & Thông tin hệ thống</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase fw-bold mb-2 d-block">Mô tả thương hiệu</label>
                        <div class="p-3 bg-light rounded min-vh-25">{{ $brand->description ?: 'Không có mô tả cho thương hiệu này.' }}</div>
                    </div>
                    
                    <div class="row mt-auto">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <small class="text-muted d-block mb-1">Ngày tạo</small>
                                <div class="fw-medium">{{ $brand->created_at->format('d/m/Y H:i:s') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <small class="text-muted d-block mb-1">Lần cuối cập nhật</small>
                                <div class="fw-medium">{{ $brand->updated_at->format('d/m/Y H:i:s') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
