@extends('backend.layouts.app')

@section('title', 'Chỉnh sửa Người Dùng')

@section('content')
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Chỉnh sửa Người Dùng</h1>
            <p class="page-subtitle">Cập nhật thông tin cho: {{ $user->fullname }}</p>
        </div>
        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-badge me-2"></i>Thông tin tài khoản</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullname" class="form-label">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="fullname" name="fullname" value="{{ old('fullname', $user->fullname) }}" required>
                                @error('fullname') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                                @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label">Đổi mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Để trống nếu không muốn đổi">
                                <small class="text-muted">Tối thiểu 6 ký tự nếu nhập</small>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Địa chỉ</label>
                                <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $user->address) }}</textarea>
                                @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-gear me-2"></i>Cấu hình & Ảnh</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="roles" class="form-label">Vai trò <span class="text-danger">*</span></label>
                            <select class="form-select" id="roles" name="roles" required>
                                <option value="customer" {{ old('roles', $user->roles) == 'customer' ? 'selected' : '' }}>Khách hàng</option>
                                <option value="admin" {{ old('roles', $user->roles) == 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                            </select>
                            @error('roles') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Nam</option>
                                <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Nữ</option>
                                <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="membership_level" class="form-label">Hạng thành viên</label>
                            <select class="form-select" id="membership_level" name="membership_level">
                                <option value="bronze" {{ old('membership_level', $user->membership_level) == 'bronze' ? 'selected' : '' }}>Bronze (Đồng)</option>
                                <option value="silver" {{ old('membership_level', $user->membership_level) == 'silver' ? 'selected' : '' }}>Silver (Bạc)</option>
                                <option value="gold" {{ old('membership_level', $user->membership_level) == 'gold' ? 'selected' : '' }}>Gold (Vàng)</option>
                                <option value="platinum" {{ old('membership_level', $user->membership_level) == 'platinum' ? 'selected' : '' }}>Platinum (Bạch kim)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Hoạt động</option>
                                <option value="2" {{ old('status', $user->status) == 2 ? 'selected' : '' }}>Khóa</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Ảnh đại diện</label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <div class="mt-3 text-center" id="imagePreview">
                                <img src="{{ asset('images/user/' . ($user->thumbnail ?: 'default-user.png')) }}" 
                                     alt="Preview" class="img-thumbnail rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;"
                                     onerror="this.src='{{ asset('images/user/default-user.png') }}'">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 py-3 shadow-sm mt-3 fw-bold">
                            <i class="bi bi-save2 me-2"></i>Cập nhật người dùng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('thumbnail').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        const preview = document.getElementById('imagePreview');
        reader.onload = e => {
            preview.querySelector('img').src = e.target.result;
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
@endpush
