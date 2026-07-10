@extends('backend.layouts.app')

@section('title', 'Chi tiết: ' . $product->name)

@push('scripts')
<link rel="stylesheet" href="{{ asset('css/product-rich-content.css') }}">
{{-- DOMPurify (XSS sanitiser) loaded from CDN --}}
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-rich-text]').forEach(function (el) {
        el.innerHTML = DOMPurify.sanitize(el.dataset.rawHtml || '', {
            ADD_TAGS: ['figure', 'figcaption'],
            ADD_ATTR: ['target', 'rel', 'style', 'class', 'width', 'height', 'align']
        });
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
        max-height: none;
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
    $qty        = (int)($product->qty ?? 0);
    $statusCode = (int)$product->status;
    $outOfStock = ($qty === 0);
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
                                    <th>Tổng tồn kho</th>
                                    <td>
                                        @if ($outOfStock)
                                            <span class="badge bg-dark fs-6">0</span>
                                            <span class="text-warning small ms-2"><i class="bi bi-exclamation-triangle"></i> Hết hàng</span>
                                        @else
                                            <span class="fw-bold text-success fs-6">{{ number_format($qty) }}</span>
                                            <span class="text-muted small ms-2">(tổng từ biến thể)</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Số biến thể</th>
                                    <td>
                                        @if ($product->allVariants->count())
                                            <span class="badge bg-info-subtle text-info">{{ $product->allVariants->count() }} biến thể</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning">Chưa có biến thể — cần thêm giá/tồn kho</span>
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

            {{-- Mô tả sản phẩm --}}
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-file-richtext me-2 text-primary"></i>Mô tả sản phẩm</h6>
                </div>
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-card-text me-1"></i> Mô tả tóm tắt</p>
                    <x-product-rich-content
                        :html="$product->description"
                        variant="admin"
                        empty-text="Chưa có mô tả tóm tắt."
                        class="mb-4"
                    />

                    <p class="pd-section-title"><i class="bi bi-journal-richtext me-1"></i> Mô tả chi tiết</p>
                    @php $parsedContent = $product->parsed_content; @endphp
                    @if (!empty($parsedContent))
                        <div class="accordion mb-0" id="productDetailAccordion">
                            @php $isFirst = true; @endphp
                            @foreach($parsedContent as $key => $section)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading_{{ $key }}">
                                        <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $key }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}" aria-controls="collapse_{{ $key }}">
                                            <span class="me-2">{{ $section['icon'] }}</span>
                                            {{ $section['title'] }}
                                        </button>
                                    </h2>
                                    <div id="collapse_{{ $key }}" class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}" aria-labelledby="heading_{{ $key }}" data-bs-parent="#productDetailAccordion">
                                        <div class="accordion-body">
                                            <div class="product-rich-content product-rich-content--admin" style="white-space: pre-wrap;">{{ $section['body'] }}</div>
                                        </div>
                                    </div>
                                </div>
                                @php $isFirst = false; @endphp
                            @endforeach
                        </div>
                    @else
                        <x-product-rich-content
                            :html="$product->content"
                            variant="admin"
                            empty-text="Chưa có mô tả chi tiết."
                        />
                    @endif
                </div>
            </div>


            {{-- Variants (nguồn giá duy nhất) --}}
            @if ($product->allVariants->count())
            <div class="card mb-4">
                <div class="card-body">
                    <p class="pd-section-title"><i class="bi bi-tags me-1"></i> Giá & tồn kho theo biến thể</p>
                    @php $range = $product->price_range; @endphp
                    <div class="alert alert-light border mb-3 py-2 small">
                        <strong>Khoảng giá:</strong>
                        {{ number_format($range['min_actual'], 0, ',', '.') }}₫
                        @if($range['min_actual'] !== $range['max_actual'])
                            – {{ number_format($range['max_actual'], 0, ',', '.') }}₫
                        @endif
                        · <strong>Tổng tồn:</strong> {{ number_format($qty) }} sp
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm variant-table mb-0">
                            <thead>
                                <tr>
                                    <th width="80">Ảnh</th>
                                    <th>Loại</th>
                                    <th>Thể tích</th>
                                    <th>Giá nhập</th>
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
                                    $vWarn = ($vSale > 0 && $vSale >= $vBuy);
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
                                    <td class="text-muted fw-semibold">{{ number_format($v->price_cost ?? 0, 0, ',', '.') }}₫</td>
                                    <td class="text-success fw-semibold">{{ number_format($vBuy, 0, ',', '.') }}₫</td>
                                    <td class="{{ $vWarn ? 'text-danger fw-semibold' : 'text-primary fw-semibold' }}">
                                        @if($vSale > 0)
                                            {{ number_format($vSale, 0, ',', '.') }}₫
                                            @if ($vWarn)<i class="bi bi-exclamation-triangle-fill text-danger ms-1" title="Giá sale phải nhỏ hơn giá bán"></i>@endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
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
            @else
            <div class="card mb-4">
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-2"><i class="bi bi-layers display-6 d-block mb-2"></i>Chưa có biến thể nào</p>
                    <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-primary btn-sm">Thêm biến thể & giá</a>
                </div>
            </div>
            @endif

        </div>{{-- /col-lg-8 --}}
    </div>{{-- /row --}}
</div>{{-- /main-content --}}

@endsection