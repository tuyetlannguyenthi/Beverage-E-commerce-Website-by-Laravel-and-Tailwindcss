@extends('backend.layouts.app')

@section('title', 'Chi tiết Sản phẩm')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi tiết Sản phẩm</h1>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.product.edit', ['product' => $products->id]) }}" class="btn btn-warning">Chỉnh sửa</a>
                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Về danh sách</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2">Hình ảnh chính</h6>
                    @if($products->thumbnail)
                        <img src="{{ asset('images/product/' . $products->thumbnail) }}" class="img-fluid rounded shadow-sm" style="max-width: 280px;">
                    @else
                        <div class="text-muted">Chưa có hình ảnh</div>
                    @endif
                    <hr>
                    <h6 class="mb-2">Hình ảnh bổ sung</h6>
                    @php($extraImages = \App\Models\ProductImage::where('product_id', $products->id)->orderBy('sort_order')->get())
                    @if($extraImages->count())
                        <div class="row g-2">
                            @foreach($extraImages as $img)
                                <div class="col-4">
                                    <img src="{{ asset('images/product/' . $img->image) }}" class="img-thumbnail" style="width: 100%; height: 96px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-muted">Không có</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <table class="table">
                <tbody>
                            <tr><th style="width:220px">ID</th><td>{{ $products->id }}</td></tr>
                            <tr><th>Tên</th><td>{{ $products->name }}</td></tr>
                            <tr><th>Slug</th><td>{{ $products->slug }}</td></tr>
                            <tr><th>Danh mục</th><td>{{ optional($products->category)->name ?? '—' }}</td></tr>
                            <tr><th>Thương hiệu</th><td>{{ optional($products->brand)->name ?? '—' }}</td></tr>
                            <tr><th>Giá nhập</th><td>{{ number_format($products->price_buy, 0, ',', '.') }}₫</td></tr>
                            <tr><th>Giá bán</th><td>{{ number_format($products->price_sale, 0, ',', '.') }}₫</td></tr>
                            <tr><th>Số lượng</th><td>{{ $products->qty }}</td></tr>
                            <tr><th>Mô tả</th><td>{{ $products->description }}</td></tr>
                            <tr><th>Nội dung</th><td>{{ $products->content }}</td></tr>
                            <tr><th>Trạng thái</th><td>{{ $products->status == 1 ? 'Hoạt động' : 'Ẩn' }}</td></tr>
                </tbody>
            </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection