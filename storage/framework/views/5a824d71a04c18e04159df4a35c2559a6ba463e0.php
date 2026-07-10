<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="container mx-auto max-w-3xl px-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h1 class="text-2xl font-bold text-gray-900">Hồ sơ cá nhân</h1>
                    <p class="text-gray-600 text-sm">Xem và cập nhật thông tin tài khoản của bạn</p>
                </div>

                <?php if(session('success')): ?>
                    <div class="m-6 p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="m-6 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
                        <ul class="list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($e); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('site.profile.update')); ?>" class="p-6 space-y-5" id="profileForm">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Tên đăng nhập</label>
                            <input name="username" value="<?php echo e(old('username', $user->username)); ?>" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Họ tên</label>
                            <input name="fullname" value="<?php echo e(old('fullname', $user->fullname)); ?>" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Điện thoại</label>
                            <input name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-700 mb-1">Địa chỉ</label>
                            <input name="address" value="<?php echo e(old('address', $user->address)); ?>" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h2 class="text-sm font-semibold text-gray-900 mb-2">Đổi mật khẩu (tuỳ chọn)</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="password" name="password" placeholder="Mật khẩu mới" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                            <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" class="w-full border rounded-lg px-3 py-2 focus:ring-black focus:border-black" disabled />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" id="editBtn" class="px-4 py-2 rounded-lg border text-gray-800 hover:bg-gray-50">Chỉnh sửa</button>
                        <button type="submit" id="saveBtn" class="px-4 py-2 rounded-lg bg-black text-white hover:bg-gray-800 hidden">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const form = document.getElementById('profileForm');
        editBtn.addEventListener('click', () => {
            form.querySelectorAll('input').forEach(i => {
                if (i.name !== '_token') i.disabled = false;
            });
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/profile.blade.php ENDPATH**/ ?>