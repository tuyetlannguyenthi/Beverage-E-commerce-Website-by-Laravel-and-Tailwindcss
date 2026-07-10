@extends('backend.layouts.app')

@section('title', 'Chỉnh Sửa Liên Hệ')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Chỉnh Sửa Liên Hệ</h1>
                <p class="page-subtitle">Cập nhật thông tin liên hệ từ khách hàng</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.contact.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.contact.update', $contact->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Thông tin liên hệ</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $contact->name) }}" required>
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $contact->email) }}" required>
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $contact->phone) }}" required>
                                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $contact->title) }}" required>
                                @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="6" required>{{ old('content', $contact->content) }}</textarea>
                            @error('content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Cài đặt</h6>
                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" {{ old('status', $contact->status) == 1 ? 'selected' : '' }}>Đã xem</option>
                                <option value="2" {{ old('status', $contact->status) == 2 ? 'selected' : '' }}>Chưa xem</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save me-2"></i>Cập nhật liên hệ
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                    <div class="card-body bg-light">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-info-circle text-primary fs-4 me-2"></i>
                            <h6 class="mb-0 fw-bold">Thông tin hệ thống</h6>
                        </div>
                        <ul class="list-unstyled mb-0 small">
                            <li class="mb-2 d-flex justify-content-between">
                                <span class="text-muted">Ngày tạo:</span>
                                <span class="fw-medium">{{ $contact->created_at->format('d/m/Y H:i') }}</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Lần cuối cập nhật:</span>
                                <span class="fw-medium">{{ $contact->updated_at->format('d/m/Y H:i') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
