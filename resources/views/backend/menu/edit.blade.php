@extends('backend.layouts.app')

@section('title', 'Cập nhật Menu')

@section('content')
<div class="main-content">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Cập nhật Menu</h1>
                <p class="page-subtitle">Chỉnh sửa thông tin chi tiết của mục menu</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Tên menu</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label fw-bold">Liên kết</label>
                            <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $menu->link) }}" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="type" class="form-label fw-bold">Loại</label>
                                <input type="text" id="type" class="form-control bg-light" value="{{ $menu->type }}" readonly>
                                <input type="hidden" name="type" value="{{ $menu->type }}">
                            </div>
                            <div class="col-md-6">
                                <label for="table_id" class="form-label fw-bold">Table ID</label>
                                <input type="text" id="table_id" class="form-control bg-light" value="{{ $menu->table_id ?? 'N/A' }}" readonly>
                                <input type="hidden" name="table_id" value="{{ $menu->table_id }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 border-start">
                        <div class="mb-3">
                            <label for="position" class="form-label fw-bold">Vị trí</label>
                            <select name="position" id="position" class="form-select">
                                <option value="mainmenu" {{ $menu->position == 'mainmenu' ? 'selected' : '' }}>Main Menu</option>
                                <option value="footermenu" {{ $menu->position == 'footermenu' ? 'selected' : '' }}>Footer Menu</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="parent_id" class="form-label fw-bold">Cấp cha</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="0">Cấp cha</option>
                                @foreach($menus as $m)
                                    @if($m->id != $menu->id)
                                        <option value="{{ $m->id }}" {{ $menu->parent_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="sort_order" class="form-label fw-bold">Sắp xếp</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $menu->sort_order) }}">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Trạng thái</label>
                            <select name="status" id="status" class="form-select">
                                <option value="1" {{ $menu->status == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="2" {{ $menu->status == 2 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-2"></i>Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
