@extends('backend.layouts.app')

@section('title', 'Thùng rác Sản phẩm')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Thùng rác Sản phẩm</h1>
            <p class="page-subtitle">Danh sách sản phẩm đã xóa mềm</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.product.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Về danh sách
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-trash me-2"></i>Danh sách trong thùng rác</h6>
            @if(isset($products) && $products->total())
                <span class="badge bg-secondary">{{ $products->total() }}</span>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">#</th>
                            <th width="110">Hình</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Thương hiệu</th>
                            <th width="180" class="text-center">Chức năng</th>
                            <th width="80" class="text-center">ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input">
                            </td>
                            <td>
                                @php $thumb = $product->thumbnail ? asset('images/product/' . $product->thumbnail) : asset('images/product/20240127053617.png'); @endphp
                                <img src="{{ $thumb }}" alt="{{ $product->name }}" class="img-thumbnail" style="width: 88px; height: 88px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small class="text-muted">Slug: {{ $product->slug }}</small>
                            </td>
                            <td>{{ optional($product->category)->name ?? '-' }}</td>
                            <td>{{ optional($product->brand)->name ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.product.restore', ['product' => $product->id]) }}" class="btn btn-sm btn-outline-primary" title="Khôi phục">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                                <form action="{{ route('admin.product.destroy', ['product' => $product->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa vĩnh viễn">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">{{ $product->id }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                Không có sản phẩm nào trong thùng rác
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(isset($products) && $products->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">Hiển thị {{ $products->firstItem() }}–{{ $products->lastItem() }} / {{ $products->total() }}</div>
                <div>{{ $products->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
