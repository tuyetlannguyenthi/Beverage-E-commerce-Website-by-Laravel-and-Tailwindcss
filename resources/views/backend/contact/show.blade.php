@extends('backend.layouts.app')

@section('title', 'Chi Tiết Liên Hệ')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chi Tiết Liên Hệ</h1>
                <p class="page-subtitle">Xem thông tin chi tiết của liên hệ #{{ $contacts->id }}</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.contact.edit', $contacts->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.contact.delete', $contacts->id) }}" 
                   class="btn btn-outline-danger"
                   onclick="return confirm('Xóa liên hệ này?')">
                    <i class="bi bi-trash me-2"></i>Thùng rác
                </a>
                <a href="{{ route('admin.contact.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Nội dung liên hệ</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Tiêu đề</label>
                        <h4 class="fw-bold">{{ $contacts->title }}</h4>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold mb-2 d-block">Nội dung tin nhắn</label>
                        <div class="p-3 bg-light rounded" style="white-space: pre-wrap; line-height: 1.6;">{{ $contacts->content }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Thông tin người gửi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center">
                        <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <span class="fs-5">{{ strtoupper(substr($contacts->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">{{ $contacts->name }}</div>
                            <small class="text-muted">ID người dùng: {{ $contacts->user_id }}</small>
                        </div>
                    </div>
                    
                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item px-0 py-3 d-flex align-items-center">
                            <i class="bi bi-envelope text-primary fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <a href="mailto:{{ $contacts->email }}" class="text-decoration-none fw-medium">{{ $contacts->email }}</a>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3 d-flex align-items-center">
                            <i class="bi bi-telephone text-success fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Điện thoại</small>
                                <a href="tel:{{ $contacts->phone }}" class="text-decoration-none fw-medium">{{ $contacts->phone }}</a>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3 d-flex align-items-center">
                            <i class="bi bi-calendar3 text-info fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Ngày gửi</small>
                                <span class="fw-medium">{{ $contacts->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3 d-flex align-items-center">
                            <i class="bi bi-check2-circle text-warning fs-5 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Trạng thái</small>
                                @if($contacts->status == 1)
                                    <span class="badge bg-success">Đã xem</span>
                                @else
                                    <span class="badge bg-warning text-dark">Chưa xem</span>
                                @endif
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card bg-light border-0">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3">Thông tin phản hồi</h6>
                    <p class="small text-muted mb-0">ID Phản hồi: {{ $contacts->reply_id ?: 'Chưa có phản hồi' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
