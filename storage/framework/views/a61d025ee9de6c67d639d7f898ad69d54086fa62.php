<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h1 class="text-2xl font-bold text-gray-700 mb-4 text-center">Đăng Ký</h1>
            <form action="<?php echo e(route('site.doregister')); ?>" method="post">
                <?php echo csrf_field(); ?> 
                
                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-600 mb-1">
                        Tên đăng nhập
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Nhập tên đăng nhập"
                        required
                    />
                </div>

                <!-- Email Field -->
                <div class="mt-4">
                    <label for="email" class="block text-sm font-medium text-gray-600 mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Nhập email"
                        required
                    />
                </div>

                <!-- Password Field -->
                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-600 mb-1">
                        Mật khẩu
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Nhập mật khẩu"
                        required
                    />
                </div>

                <!-- Confirm Password Field -->
                <div class="mt-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-600 mb-1">
                        Xác nhận mật khẩu
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                        placeholder="Xác nhận mật khẩu"
                        required
                    />
                </div>

                <!-- Error Message -->
                <?php if($errors->any()): ?>
                    <div class="mt-4">
                        <ul class="text-sm text-red-600">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 mt-4"
                >
                    Đăng Ký
                </button>
            </form>

            <!-- Login Link -->
            <p class="mt-4 text-center text-sm text-gray-600">
                Bạn đã có tài khoản? 
                <a href="<?php echo e(route('site.login')); ?>" class="text-blue-500 hover:underline">Đăng nhập</a>
            </p>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?> <?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/register.blade.php ENDPATH**/ ?>