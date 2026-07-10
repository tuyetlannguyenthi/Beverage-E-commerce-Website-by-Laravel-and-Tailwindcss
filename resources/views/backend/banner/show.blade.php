@extends('backend.layouts.app')

@section('title', 'Chi tiết Banner')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title text-2xl font-bold text-gray-800">Chi tiết Banner #{{ $banners->id }}</h1>
            <p class="page-subtitle text-gray-600 mt-1">Thông tin chi tiết về banner: {{ $banners->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.banner.edit', $banners->id) }}" class="btn btn-warning px-4 py-2 rounded-lg shadow-sm">
                <i class="bi bi-pencil me-2"></i>Chỉnh sửa
            </a>
            <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-lg">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-xl mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-image me-2"></i>Hình ảnh Banner</h5>
                </div>
                <div class="card-body text-center p-4">
                    <img src="{{ asset('images/banner/' . $banners->image) }}" 
                         alt="{{ $banners->name }}" 
                         class="img-fluid rounded shadow-sm" 
                         style="max-height: 500px; width: 100%; object-fit: contain;">
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-xl">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-info-circle me-2"></i>Thông tin chi tiết</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light ps-4" style="width: 200px;">Tên Banner</th>
                                <td class="ps-4 fw-bold">{{ $banners->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4">Vị trí</th>
                                <td class="ps-4"><span class="badge bg-info text-white px-3">{{ $banners->position }}</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4">Mô tả</th>
                                <td class="ps-4">{{ $banners->description }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4">Thứ tự sắp xếp</th>
                                <td class="ps-4">{{ $banners->sort_order }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light ps-4">Trạng thái</th>
                                <td class="ps-4">
                                    @if($banners->status == 1)
                                        <span class="badge bg-success">Hiển thị</span>
                                    @else
                                        <span class="badge bg-danger">Ẩn</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-xl">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-clock-history me-2"></i>Nhật ký hệ thống</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block">ID Hệ thống</label>
                        <span class="fw-bold">#{{ $banners->id }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Ngày tạo</label>
                        <span>{{ $banners->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Người tạo (ID)</label>
                        <span>{{ $banners->created_by }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Cập nhật cuối</label>
                        <span>{{ $banners->updated_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small d-block">Người cập nhật (ID)</label>
                        <span>{{ $banners->updated_by ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
