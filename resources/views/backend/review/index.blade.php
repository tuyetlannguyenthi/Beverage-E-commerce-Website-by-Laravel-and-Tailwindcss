@extends('backend.layouts.app')

@section('title', 'Quản Lý Đánh Giá')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Quản Lý Đánh Giá</h1>
            <p class="page-subtitle">Kiểm duyệt, ẩn/hiển thị và phản hồi các đánh giá từ khách hàng.</p>
        </div>
    </div>

    <!-- Alert thông báo -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Bộ lọc & Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.review.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tìm kiếm</label>
                    <input type="text" name="search" class="form-control" placeholder="Nội dung, người viết..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sản phẩm</label>
                    <select name="product_id" class="form-select">
                        <option value="">-- Tất cả sản phẩm --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Số sao</label>
                    <select name="rating" class="form-select">
                        <option value="">-- Tất cả --</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} sao</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hiển thị</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Đang ẩn</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2"><i class="bi bi-funnel"></i> Lọc</button>
                    <a href="{{ route('admin.review.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách đánh giá -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 15%">Sản phẩm</th>
                            <th style="width: 15%">Khách hàng</th>
                            <th style="width: 10%">Đánh giá</th>
                            <th style="width: 25%">Nội dung</th>
                            <th style="width: 10%">Trạng thái</th>
                            <th style="width: 20%" class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if($item->product)
                                        <a href="{{ route('site.product.detail', $item->product->slug) }}" target="_blank" class="text-decoration-none fw-bold">
                                            {{ $item->product->name }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $item->author_name }}</div>
                                    <div class="small text-muted">{{ $item->user ? $item->user->email : 'Khách vãng lai' }}</div>
                                    @if($item->order_id)
                                        <div class="small text-success"><i class="bi bi-bag-check"></i> Đơn: #{{ $item->order_id }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-warning">
                                        {!! $item->starLabel() !!}
                                    </div>
                                    <span class="badge bg-secondary">{{ $item->rating }} / 5</span>
                                </td>
                                <td>
                                    <div class="text-wrap" style="max-width: 300px;">
                                        {{ $item->content }}
                                    </div>
                                    @if($item->admin_reply)
                                        <div class="mt-2 p-2 bg-light rounded border-start border-primary border-3">
                                            <small class="fw-bold text-primary">Phản hồi của shop:</small>
                                            <p class="mb-0 small text-secondary italic">{{ $item->admin_reply }}</p>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 1)
                                        <span class="badge bg-success"><i class="bi bi-eye"></i> Hiển thị</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-eye-slash"></i> Đang ẩn</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <!-- Nút Trả lời -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#replyModal-{{ $item->id }}" title="Phản hồi">
                                            <i class="bi bi-reply"></i> Phản hồi
                                        </button>

                                        <!-- Form Toggle Status (Ẩn/Hiện) -->
                                        <form action="{{ route('admin.review.toggleStatus', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @if($item->status == 1)
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Ẩn đánh giá">
                                                    <i class="bi bi-eye-slash"></i> Ẩn
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Hiển thị đánh giá">
                                                    <i class="bi bi-eye"></i> Hiện
                                                </button>
                                            @endif
                                        </form>

                                        <!-- Form Xóa vĩnh viễn (Không có nút chỉnh sửa) -->
                                        <form action="{{ route('admin.review.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn đánh giá này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa vĩnh viễn">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Modal trả lời -->
                                    <div class="modal fade text-start" id="replyModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.review.reply', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Phản hồi đánh giá #{{ $item->id }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Sản phẩm:</label>
                                                            <div>{{ $item->product ? $item->product->name : 'N/A' }}</div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Đánh giá của khách:</label>
                                                            <div class="text-warning mb-1">{!! $item->starLabel() !!}</div>
                                                            <div class="p-2 bg-light rounded italic">"{{ $item->content }}"</div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Nội dung phản hồi:</label>
                                                            <textarea name="admin_reply" class="form-control" rows="4" required placeholder="Nhập nội dung phản hồi khách hàng (tối thiểu 3 ký tự)...">{{ $item->admin_reply }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Gửi phản hồi</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-chat-left-dots fs-3 d-block mb-2"></i>
                                    Không tìm thấy đánh giá nào phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Phân trang -->
    <div class="mt-3 d-flex justify-content-center">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
