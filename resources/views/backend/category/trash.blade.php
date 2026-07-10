@extends('backend.layouts.app')

@section('title', 'Thùng Rác Danh Mục')

@section('content')
    <div class="main-content">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-title">Thùng Rác Danh Mục</h1>
                    <p class="page-subtitle">Danh sách các danh mục đã xóa tạm thời</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-trash me-2"></i>Danh sách đã xóa</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th style="width: 100px;">Hình</th>
                                <th>Tên Danh Mục</th>
                                <th>Slug</th>
                                <th class="text-center" style="width: 150px;">Chức năng</th>
                                <th class="text-center" style="width: 80px;">ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td class="text-center">
                                        <div class="form-check d-inline-block">
                                            <input type="checkbox" class="form-check-input">
                                        </div>
                                    </td>
                                    <td>
                                        @if($category->image && $category->image !== 'default.png')
                                            <img src="{{ asset('images/category/' . $category->image) }}"
                                                alt="{{ $category->name }}" class="img-thumbnail"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('images/category/default.png') }}" class="img-thumbnail"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $category->name }}</td>
                                    <td><code class="text-muted">{{ $category->slug }}</code></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.category.restore', $category->id) }}"
                                                class="btn btn-sm btn-outline-success" title="Khôi phục">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </a>

                                            <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn? Hành động này không thể hoàn tác!')"
                                                style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Xóa vĩnh viễn">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="text-center text-muted small">{{ $category->id }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Thùng rác trống.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($categories->hasPages())
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-center">
                        {{ $categories->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Đồng bộ các hiệu ứng hover và màu sắc nhẹ nhàng */
        .table> :not(caption)>*>* {
            padding: 1rem 0.75rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #334155;
        }

        .page-subtitle {
            color: #64748b;
            margin-bottom: 0;
        }
    </style>
@endpush