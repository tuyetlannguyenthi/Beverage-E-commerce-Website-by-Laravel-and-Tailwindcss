<?php $__env->startSection('title', 'Chỉnh sửa Người Dùng'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Chỉnh sửa Người Dùng</h1>
            <p class="page-subtitle">Cập nhật thông tin cho: <?php echo e($user->fullname); ?></p>
        </div>
        <a href="<?php echo e(route('admin.user.index')); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <form action="<?php echo e(route('admin.user.update', $user->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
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
                                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo e(old('fullname', $user->fullname)); ?>" required>
                                <?php $__errorArgs = ['fullname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo e(old('username', $user->username)); ?>" required>
                                <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" required>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label">Đổi mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Để trống nếu không muốn đổi">
                                <small class="text-muted">Tối thiểu 6 ký tự nếu nhập</small>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Địa chỉ</label>
                                <textarea class="form-control" id="address" name="address" rows="3"><?php echo e(old('address', $user->address)); ?></textarea>
                                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                <option value="customer" <?php echo e(old('roles', $user->roles) == 'customer' ? 'selected' : ''); ?>>Khách hàng</option>
                                <option value="admin" <?php echo e(old('roles', $user->roles) == 'admin' ? 'selected' : ''); ?>>Quản trị viên</option>
                            </select>
                            <?php $__errorArgs = ['roles'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="Male" <?php echo e(old('gender', $user->gender) == 'Male' ? 'selected' : ''); ?>>Nam</option>
                                <option value="Female" <?php echo e(old('gender', $user->gender) == 'Female' ? 'selected' : ''); ?>>Nữ</option>
                                <option value="Other" <?php echo e(old('gender', $user->gender) == 'Other' ? 'selected' : ''); ?>>Khác</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="membership_level" class="form-label">Hạng thành viên</label>
                            <select class="form-select" id="membership_level" name="membership_level">
                                <option value="bronze" <?php echo e(old('membership_level', $user->membership_level) == 'bronze' ? 'selected' : ''); ?>>Bronze (Đồng)</option>
                                <option value="silver" <?php echo e(old('membership_level', $user->membership_level) == 'silver' ? 'selected' : ''); ?>>Silver (Bạc)</option>
                                <option value="gold" <?php echo e(old('membership_level', $user->membership_level) == 'gold' ? 'selected' : ''); ?>>Gold (Vàng)</option>
                                <option value="platinum" <?php echo e(old('membership_level', $user->membership_level) == 'platinum' ? 'selected' : ''); ?>>Platinum (Bạch kim)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="1" <?php echo e(old('status', $user->status) == 1 ? 'selected' : ''); ?>>Hoạt động</option>
                                <option value="2" <?php echo e(old('status', $user->status) == 2 ? 'selected' : ''); ?>>Khóa</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Ảnh đại diện</label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <div class="mt-3 text-center" id="imagePreview">
                                <img src="<?php echo e(asset('images/user/' . ($user->thumbnail ?: 'default-user.png'))); ?>" 
                                     alt="Preview" class="img-thumbnail rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;"
                                     onerror="this.src='<?php echo e(asset('images/user/default-user.png')); ?>'">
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/backend/user/edit.blade.php ENDPATH**/ ?>