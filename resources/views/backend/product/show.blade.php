@extends('backend.layouts.app')

@section('title', 'Chi tiết: ' . $product->name)

@push('scripts')
{{-- DOMPurify (XSS sanitiser) loaded from CDN --}}
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sanitise every rich-text block before displaying it
    document.querySelectorAll('[data-rich-text]').forEach(function (el) {
        el.innerHTML = DOMPurify.sanitize(el.dataset.rawHtml || '');
        delete el.dataset.rawHtml;
    });
});
</script>
<style>
    /* ── Product Detail page extras ────────────────────────────── */
    .pd-hero-img {
        width: 100%;
        max-height: 340px;
        object-fit: contain;
        border-radius: 10px;
        background: #f1f5f9;
        padding: 12px;
        border: 1px solid #dee2e6;
    }
    .pd-thumb {
        width: 100%;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        cursor: pointer;
        transition: border-color .2s, transform .2s;
    }
    .pd-thumb:hover, .pd-thumb.active {
        border-color: #0d6efd;
        transform: scale(1.04);
    }
    .pd-placeholder {
        width: 100%;
        max-height: 340px;
        background: linear-gradient(135deg,#e9edf3 50%,#d1d9e0 100%);
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        font-size: 1.1rem;
        gap: 10px;
        min-height: 220px;
        border: 2px dashed #dee2e6;
    }
    .pd-info-table th {
        width: 200px;
        font-weight: 700;
        color: #374151;
        vertical-align: top;
        white-space: nowrap;
    }
    .pd-info-table td {
        word-break: break-word;
        max-width: 0; /* force word-wrap inside flex table */
    }
    .pd-price-badge {
        font-size: 1.15rem;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 8px;
        display: inline-block;
    }
    .pd-price-buy  { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
    .pd-price-sale { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .pd-price-warn { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .pd-rich-content {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px 20px;
        font-size: 0.97rem;
        line-height: 1.75;
        max-height: 320px;
        overflow-y: auto;
    }
    .pd-rich-content:empty::after {
        content: 'Không có nội dung';
        color: #9ca3af;
        font-style: italic;
    }
    .pd-section-title {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #6b7280;
        margin-bottom: 12px;
    }
    .pd-badge-status {
        font-size: 0.92rem;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
    }
    /* Long names don't overflow the header */
    .pd-product-name {
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
    }
    /* Variant table */
    .variant-table td, .variant-table th {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')

@php
    $priceBuy  = (float)($product->price_buy  ?? 0);
    $priceSale = (float)($product->price_sale ?? 0);
    $qty       = (int)($product->qty ?? 0);

    $priceWarn = ($priceSale > 0 && $priceSale < $priceBuy);
    $priceSaleEmpty = ($priceSale <= 0);

    // Determine effective status considering qty=0
    $statusCode    = (int)$product->status;
    // status: 1=Hiện, 2=Ẩn, 3=Hết hàng (or derived when qty=0)
    $outOfStock    = ($qty === 0);
@endphp

<div class="main-content">
    {{-- ── Page Header ─────────────────────────────────────── --}}
    <div class="page-header d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <div>
            <p class="pd-section-title mb-1"><i class="bi bi-box me-1"></i> Quản lý Sản phẩm</p>
            <h1 class="page-title pd-product-name" style="font-size:1.75rem">
                {{ $product->name }}
            </h1>
            <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">
                {{-- Status badge --}}
                @if ($statusCode === 1 && !$outOfStock)
                    <span class="badge bg-success pd-badge-status"><i class="bi bi-eye me-1"></i>Đang hiển thị</span>
                @elseif ($statusCode === 2)
                    <span class="badge bg-secondary pd-badge-status"><i class="bi bi-eye-slash me-1"></i>Đang ẩn</span>
                @elseif ($outOfStock)
                    <span class="badge bg-dark pd-badge-status"><i class="bi bi-archive me-1"></i>Hết hàng</span>
                @else
                    <span class="badge bg-secondary pd-badge-status">Không xác định</span>
                @endif

                {{-- Stock warning --}}
                @if ($outOfStock)
                    <span class="badge bg-warning text-dark pd-badge-status">
                        <i class="bi bi-exclamation-triangle me-1"></i> Tồn kho = 0 – Nên chuyển trạng thái sang "Hết hàng"
                    </span>
                @endif

                {{-- Price warning --}}
                @if ($priceWarn)
                    <span class="badge bg-danger pd-badge-status">
                        <i class="bi bi-exclamation-circle me-1"></i> Giá sale thấp hơn giá bán!
                    </span>
                @endif
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ url()->previous() }}" id="btn-back-list"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
            <a href="{{ route('admin.product.edit', $product->id) }}"
               id="btn-edit-product"
               class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.product.index') }}"
               id="btn-product-list"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-list-ul me-1"></i> Danh sách
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── LEFT COLUMN: Images ─────────────────────────── --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    {{-- Main image --}}
                    <p class="pd-section-title"><i class="bi bi-image me-1"></i> Hình ảnh chính</p>
                    @if ($product->thumbnail)
                        <img id="main-product-img"
                             src="{{ asset('images/product/' . $product->thumbnail) }}"
                             alt="{{ $product->name }}"
                             class="pd-hero-img mb-3"
                             onerror="this.src='https://placehold.co/400x340?text=No+Image'">
                    @else
                        <div class="pd-placeholder mb-3">
                            <i class="bi bi-image" style="font-size:2.5rem"></i>
                            <span>Chưa có hình ảnh</span>
                        </div>
                    @endif

                    {{-- Additional images --}}
                    @if ($product->images->count())
                        <p class="pd-section-title mt-3"><i class="bi bi-images me-1"></i> Ảnh bổ sung ({{ $product->images->count() }})</p>
                        <div class="row g-2">
                            @foreach ($product->images as $img)
                                <div class="col-4">
                                    <img src="{{ asset('images/product/' . $img->image) }}"
                                         alt="Ảnh phụ"
                                         class="pd-thumb"
                                         onclick="document.getElementById('main-product-img').src=this.src"
                                         onerror="this.src='https://placehold.co/120x120?text=N/A'">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mt-2"><i class="bi bi-info-circle me-1"></i>Không có ảnh bổ sung.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── RIGHT COLUMN: Info ───────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Core info card --}}
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-info-circle me-1"></i> Thông tin cơ bản</p>
                    <div class="table-responsive">
                        <table class="table pd-info-table mb-0">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td><code class="bg-light px-2 py-1 rounded">{{ $product->id }}</code></td>
                                </tr>
                                <tr>
                                    <th>Tên sản phẩm</th>
                                    <td class="fw-semibold" style="word-break:break-word">{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <th>Slug</th>
                                    <td>
                                        <span class="font-monospace text-muted small"
                                              style="word-break:break-all">{{ $product->slug }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Danh mục</th>
                                    <td>
                                        @if ($product->category)
                                            <span class="badge bg-primary-subtle text-primary">{{ $product->category->name }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Thương hiệu</th>
                                    <td>
                                        @if ($product->brand)
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $product->brand->name }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Giá bán</th>
                                    <td>
                                        <span class="pd-price-badge pd-price-buy">
                                            {{ number_format($priceBuy, 0, ',', '.') }}₫
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Giá sale</th>
                                    <td>
                                        @if ($priceSaleEmpty)
                                            <span class="text-muted fst-italic">Chưa thiết lập</span>
                                        @elseif ($priceWarn)
                                            <span class="pd-price-badge pd-price-warn">
                                                {{ number_format($priceSale, 0, ',', '.') }}₫
                                                <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                                            </span>
                                            <div class="small text-danger mt-1">
                                                ⚠️ Giá sale thấp hơn giá bán {{ number_format($priceBuy - $priceSale, 0, ',', '.') }}₫
                                            </div>
                                        @else
                                            <span class="pd-price-badge pd-price-sale">
                                                {{ number_format($priceSale, 0, ',', '.') }}₫
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Số lượng tồn kho</th>
                                    <td>
                                        @if ($outOfStock)
                                            <span class="badge bg-dark fs-6">0</span>
                                            <span class="text-warning small ms-2">
                                                <i class="bi bi-exclamation-triangle"></i> Hết hàng
                                            </span>
                                        @else
                                            <span class="fw-bold text-success fs-6">{{ number_format($qty) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Trạng thái</th>
                                    <td>
                                        @if ($statusCode === 1 && !$outOfStock)
                                            <span class="badge bg-success pd-badge-status">
                                                <i class="bi bi-eye me-1"></i> Hiện
                                            </span>
                                        @elseif ($statusCode === 2)
                                            <span class="badge bg-secondary pd-badge-status">
                                                <i class="bi bi-eye-slash me-1"></i> Ẩn
                                            </span>
                                        @elseif ($outOfStock)
                                            <span class="badge bg-dark pd-badge-status">
                                                <i class="bi bi-archive me-1"></i> Hết hàng
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Ngày tạo</th>
                                    <td class="text-muted small">
                                        {{ $product->created_at ? $product->created_at->format('d/m/Y H:i') : '—' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Cập nhật lần cuối</th>
                                    <td class="text-muted small">
                                        {{ $product->updated_at ? $product->updated_at->format('d/m/Y H:i') : '—' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Rich text: Description --}}
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-card-text me-1"></i> Mô tả ngắn</p>
                    @if (trim(strip_tags($product->description ?? '')))
                        {{-- data-raw-html is sanitised by DOMPurify in JS --}}
                        <div class="pd-rich-content"
                             data-rich-text
                             data-raw-html="{{ htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') }}">
                        </div>
                    @else
                        <p class="text-muted fst-italic small">Chưa có mô tả.</p>
                    @endif
                </div>
            </div>

            {{-- Rich text: Content --}}
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-file-richtext me-1"></i> Nội dung chi tiết</p>
                    @if (trim(strip_tags($product->content ?? '')))
                        <div class="pd-rich-content"
                             data-rich-text
                             data-raw-html="{{ htmlspecialchars($product->content, ENT_QUOTES, 'UTF-8') }}">
                        </div>
                    @else
                        <p class="text-muted fst-italic small">Chưa có nội dung.</p>
                    @endif
                </div>
            </div>

            {{-- Variants --}}
            @if ($product->allVariants->count())
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-collection me-1"></i> Danh sách biến thể ({{ $product->allVariants->count() }})</p>
                    <div class="table-responsive">
                        <table class="table table-sm variant-table mb-0">
                            <thead>
                                <tr>
                                    <th width="80">Ảnh</th>
                                    <th>Loại</th>
                                    <th>Thể tích</th>
                                    <th>Giá bán</th>
                                    <th>Giá sale</th>
                                    <th>SL</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($product->allVariants as $v)
                                @php
                                    $vBuy  = (float)($v->price_buy  ?? 0);
                                    $vSale = (float)($v->price_sale ?? 0);
                                    $vWarn = ($vSale > 0 && $vSale < $vBuy);
                                @endphp
                                <tr>
                                    <td>
                                        @if($v->thumbnail)
                                            <img src="{{ asset('images/product/' . $v->thumbnail) }}" alt="{{ $v->type }}" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 48px; height: 48px;">
                                                <i class="bi bi-image text-muted" style="font-size: 1.2rem;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $v->type ?? '—' }}</td>
                                    <td>{{ $v->volume ?? '—' }}</td>
                                    <td class="text-success fw-semibold">{{ number_format($vBuy, 0, ',', '.') }}₫</td>
                                    <td class="{{ $vWarn ? 'text-danger fw-semibold' : 'text-primary fw-semibold' }}">
                                        {{ number_format($vSale, 0, ',', '.') }}₫
                                        @if ($vWarn)<i class="bi bi-exclamation-triangle-fill text-danger" title="Giá sale < Giá bán"></i>@endif
                                    </td>
                                    <td>
                                        @if ((int)$v->qty === 0)
                                            <span class="badge bg-dark">0</span>
                                        @else
                                            {{ $v->qty }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($v->status == 1)
                                            <span class="badge bg-success">Hoạt động</span>
                                        @else
                                            <span class="badge bg-secondary">Ẩn</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>{{-- /col-lg-8 --}}
    </div>{{-- /row --}}
</div>{{-- /main-content --}}

@endsection