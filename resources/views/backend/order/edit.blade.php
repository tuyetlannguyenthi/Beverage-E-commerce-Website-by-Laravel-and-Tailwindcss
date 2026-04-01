@extends('backend.layouts.app')

@section('title', 'Cập nhật Đơn Hàng')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Cập nhật trạng thái</h1>
                <p class="page-subtitle">Xác nhận / Đang giao / Đã giao</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.order.update', $orders->id ?? request()->route('order')) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Khách hàng</label>
                        <input type="text" class="form-control" name="name" value="{{ $orders->name ?? '' }}">


                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" value="{{ $orders->email ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select" name="status">
                            <option value="1" {{ ($orders->status ?? 1) == 1 ? 'selected' : '' }}>Đang xác nhận</option>
                            <option value="2" {{ ($orders->status ?? 1) == 2 ? 'selected' : '' }}>Đang giao</option>
                            <option value="3" {{ ($orders->status ?? 1) == 3 ? 'selected' : '' }}>Giao thành công</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('admin.order.index') }}" class="btn btn-outline-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


