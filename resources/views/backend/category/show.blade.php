@extends('backend.layouts.app')

@section('title', 'Chi tiết Danh Mục')

@section('content')
<div class="main-content category-detail">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi tiết Danh Mục</h1>
                <p class="page-subtitle">Thông tin danh mục và sản phẩm liên quan</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.category.edit', ['category' => $categories->id]) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Thông tin</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Tên danh mục:</strong>
                        <div>{{ $categories->name }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Slug:</strong>
                        <div>{{ $categories->slug }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Trạng thái:</strong>
                        <div>{!! $categories->status == 1 ? '<span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>' : '<span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>' !!}</div>
                    </div>
                    @if($categories->image)
                        <div class="mb-3">
                            <strong>Hình ảnh:</strong>
                            <div class="mt-2">
                                <img src="{{ asset('images/category/'.$categories->image) }}" alt="Image" class="img-fluid rounded" style="max-width: 280px;">
                            </div>
                        </div>
                    @endif
                    @if($categories->description)
                        <div class="mb-0">
                            <strong>Mô tả:</strong>
                            <div class="mt-1 text-muted">{{ $categories->description }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Sản phẩm trong danh mục</h6>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.product.index', ['category' => $categories->id]) }}">
                        Xem tất cả
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="120">Hình</th>
                                    <th>Tên</th>
                                    <th>Giá</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($categories->products ?? collect())->take(10) as $product)
                                <tr>
                                    <td>
                                        @if($product->thumbnail)
                                            <img src="{{ asset('images/product/'.$product->thumbnail) }}" alt="{{ $product->name }}" class="img-thumbnail product-thumb">
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td class="price-strong">{{ number_format($product->price_sale ?: $product->price_buy) }}₫</td>
                                    <td>
                                        {!! $product->status == 1 ? '<span class="status-text status-active"><i class="bi bi-circle-fill me-1"></i>Hoạt động</span>' : '<span class="status-text status-inactive"><i class="bi bi-circle-fill me-1"></i>Ẩn</span>' !!}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Chưa có sản phẩm</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
 
