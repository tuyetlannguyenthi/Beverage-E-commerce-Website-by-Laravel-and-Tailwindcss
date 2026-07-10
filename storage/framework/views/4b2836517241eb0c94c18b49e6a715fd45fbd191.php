<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $cart = $cart ?? [];
        $subtotal = 0;
        $shipping = 50000;
        $freeShippingThreshold = 500000;
        $total = 0;
    ?>

     <?php $__env->slot('header', null, []); ?> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <?php $__env->endSlot(); ?>

    <section class="min-h-screen bg-slate-50 py-12">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="mb-10">
                <h1 class="text-3xl font-bold text-slate-900">Giỏ hàng của bạn</h1>
                <p class="text-slate-500 mt-2">Quản lý các sản phẩm bạn đã chọn</p>
            </div>

            <div class="grid lg:grid-cols-12 gap-8">
                <!-- Cart Items Section -->
                <div class="lg:col-span-8 space-y-6">
                    <?php if(count($cart) > 0): ?>
                        <!-- Selection Header -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex items-center justify-between sticky top-4 z-10">
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <div class="relative flex items-center">
                                        <input type="checkbox" id="selectAll" class="peer w-5 h-5 appearance-none rounded border-2 border-slate-300 checked:bg-blue-600 checked:border-blue-600 transition-all cursor-pointer">
                                        <i class="fa-solid fa-check absolute text-white text-xs left-1/2 -translate-x-1/2 opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700 group-hover:text-blue-600 transition-colors">Chọn tất cả</span>
                                </label>
                                <div class="h-4 w-px bg-slate-200"></div>
                                <span class="text-sm text-slate-500" id="selectedCountDisplay">0 sản phẩm được chọn</span>
                            </div>
                            
                            <button type="button" id="deleteSelected" class="hidden text-sm font-medium text-red-600 hover:text-red-700 items-center gap-2 transition-colors">
                                <i class="fa-solid fa-trash-can"></i> Xóa đã chọn
                            </button>
                        </div>

                        <!-- Product List Form -->
                        <form id="cartForm" action="<?php echo e(route('site.cart.checkout_pre')); ?>" method="POST" class="space-y-4">
                            <?php echo csrf_field(); ?>
                            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all group product-item" data-key="<?php echo e($key); ?>">
                                    <div class="flex gap-6">
                                        <!-- Selection Checkbox -->
                                        <div class="flex items-center">
                                            <div class="relative flex items-center">
                                                <input type="checkbox" name="selected_items[]" value="<?php echo e($key); ?>" class="item-checkbox peer w-5 h-5 appearance-none rounded border-2 border-slate-300 checked:bg-blue-600 checked:border-blue-600 transition-all cursor-pointer">
                                                <i class="fa-solid fa-check absolute text-white text-xs left-1/2 -translate-x-1/2 opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
                                            </div>
                                        </div>

                                        <!-- Product Image -->
                                        <div class="w-24 h-24 rounded-xl overflow-hidden bg-slate-50 border border-slate-100 shrink-0">
                                            <img src="<?php echo e(asset('images/product/' . $item['thumbnail'])); ?>" alt="<?php echo e($item['name']); ?>" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" />
                                        </div>

                                        <!-- Product Info -->
                                        <div class="flex-1 flex flex-col justify-between">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h3 class="font-bold text-slate-900 hover:text-blue-600 transition-colors">
                                                        <a href="<?php echo e(route('site.product.detail', $item['slug'])); ?>"><?php echo e($item['name']); ?></a>
                                                    </h3>
                                                    <?php if(!empty($item['variant'])): ?>
                                                        <p class="text-sm text-slate-500 mt-1">Dung tích: <span class="font-medium"><?php echo e($item['variant']); ?></span></p>
                                                    <?php endif; ?>
                                                </div>
                                                <a href="<?php echo e(route('site.delcart', $key)); ?>" class="text-slate-400 hover:text-red-500 transition-colors p-1" onclick="return confirm('Xóa sản phẩm này?')">
                                                    <i class="fa-solid fa-xmark text-lg"></i>
                                                </a>
                                            </div>

                                            <div class="flex justify-between items-end mt-4">
                                                <div class="flex items-center bg-white rounded-lg border border-slate-200 overflow-hidden">
                                                    <button type="button" class="qty-btn w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-all border-r border-slate-200" data-delta="-1">
                                                        <i class="fa-solid fa-minus text-xs"></i>
                                                    </button>
                                                    <input type="number" name="qty[<?php echo e($key); ?>]" value="<?php echo e($item['qty']); ?>" min="1" class="w-12 text-center border-none focus:ring-0 font-bold text-slate-900 qty-input h-10" readonly>
                                                    <button type="button" class="qty-btn w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-all border-l border-slate-200" data-delta="1">
                                                        <i class="fa-solid fa-plus text-xs"></i>
                                                    </button>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-xs text-slate-400 mb-1">Đơn giá: <?php echo e(number_format($item['price'])); ?>đ</p>
                                                    <p class="text-lg font-bold text-blue-600 item-total" data-unit-price="<?php echo e($item['price']); ?>">
                                                        <?php echo e(number_format($item['price'] * $item['qty'])); ?>đ
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </form>
                    <?php else: ?>
                        <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-slate-100">
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                                <i class="fa-solid fa-cart-shopping text-4xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Giỏ hàng của bạn đang trống</h3>
                            <p class="text-slate-500 mb-8">Hãy khám phá các sản phẩm tuyệt vời của chúng tôi và thêm chúng vào giỏ hàng ngay!</p>
                            <a href="<?php echo e(route('site.product.index')); ?>" class="inline-flex items-center gap-2 px-8 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                                <i class="fa-solid fa-arrow-left"></i> Tiếp tục mua sắm
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Order Summary Section -->
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden sticky top-4">
                        <div class="p-8">
                            <h2 class="text-xl font-bold text-slate-900 mb-6">Tóm tắt đơn hàng</h2>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between text-slate-600">
                                    <span>Tạm tính (<span id="selectedCountSummary">0</span> sản phẩm)</span>
                                    <span class="font-semibold text-slate-900" id="subtotalDisplay">0đ</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Phí vận chuyển</span>
                                    <div class="text-right">
                                        <span class="font-semibold text-slate-900" id="shippingDisplay">0đ</span>
                                        <p class="text-[10px] text-blue-500 font-medium mt-0.5" id="shippingNotice">Miễn phí từ <?php echo e(number_format($freeShippingThreshold)); ?>đ</p>
                                    </div>
                                </div>
                                <div class="flex justify-between text-slate-600" id="discountRow" style="display: none;">
                                    <span>Giảm giá</span>
                                    <span class="font-semibold text-red-500" id="discountDisplay">-0đ</span>
                                </div>
                                
                                <div class="pt-6 mt-6 border-t border-slate-100">
                                    <div class="flex justify-between items-end">
                                        <div>
                                            <p class="text-sm font-medium text-slate-500">Tổng cộng</p>
                                            <p class="text-xs text-slate-400 mt-1">(Đã bao gồm VAT nếu có)</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-3xl font-black text-blue-600 block" id="totalDisplay">0đ</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 space-y-3">
                                <button type="submit" form="cartForm" id="checkoutBtn" disabled class="w-full py-4 bg-slate-900 text-white rounded-2xl font-bold text-lg hover:bg-slate-800 transition-all disabled:bg-slate-200 disabled:cursor-not-allowed shadow-xl shadow-slate-200">
                                    Thanh toán ngay
                                </button>
                                <p class="text-center text-xs text-slate-400">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> Thanh toán an toàn & bảo mật
                                </p>
                            </div>
                        </div>
                        
                        <!-- Voucher Input -->
                        <div class="bg-slate-50 p-6 border-t border-slate-100">
                            <label class="block text-sm font-bold text-slate-700 mb-3">Mã giảm giá / Voucher</label>
                            <div class="flex gap-2">
                                <input type="text" id="voucher_code" placeholder="Nhập mã..." class="flex-1 px-4 py-2 rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                <button type="button" onclick="applyVoucherRealtime(document.getElementById('voucher_code').value)" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl text-sm hover:bg-slate-100 transition-colors">Áp dụng</button>
                            </div>
                            <p id="voucher-hint" class="mt-2 text-[10px] text-slate-400">Voucher sẽ tự kiểm tra điều kiện áp dụng.</p>

                            <?php if(isset($suggestedVouchers) && $suggestedVouchers->count() > 0): ?>
                                <div class="mt-6">
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Voucher phù hợp với bạn</p>
                                    <div class="space-y-3">
                                        <?php $__currentLoopData = $suggestedVouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="bg-white border border-blue-100 rounded-xl p-3 flex items-center justify-between group hover:border-blue-300 transition-all cursor-pointer" onclick="document.getElementById('voucher_code').value='<?php echo e($voucher->code); ?>'; applyVoucherRealtime('<?php echo e($voucher->code); ?>')">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600">
                                                        <i class="fa-solid fa-ticket"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-900"><?php echo e($voucher->code); ?></p>
                                                        <p class="text-[10px] text-slate-500"><?php echo e($voucher->description); ?></p>
                                                    </div>
                                                </div>
                                                <button type="button" class="text-xs font-bold text-blue-600 group-hover:underline">Dùng ngay</button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const itemCheckboxes = document.querySelectorAll('.item-checkbox');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const subtotalDisplay = document.getElementById('subtotalDisplay');
            const shippingDisplay = document.getElementById('shippingDisplay');
            const totalDisplay = document.getElementById('totalDisplay');
            const selectedCountDisplay = document.getElementById('selectedCountDisplay');
            const selectedCountSummary = document.getElementById('selectedCountSummary');
            const deleteSelectedBtn = document.getElementById('deleteSelected');
            
            const shippingFee = <?php echo e($shipping); ?>;
            const freeShippingThreshold = <?php echo e($freeShippingThreshold); ?>;

            function updateSummary() {
                let subtotal = 0;
                let selectedCount = 0;

                itemCheckboxes.forEach(cb => {
                    if (cb.checked) {
                        const productItem = cb.closest('.product-item');
                        const qtyInput = productItem.querySelector('.qty-input');
                        const unitPrice = parseInt(productItem.querySelector('.item-total').dataset.unitPrice);
                        const qty = parseInt(qtyInput.value);
                        
                        subtotal += unitPrice * qty;
                        selectedCount++;
                    }
                });

                // Calculate shipping
                let shipping = (subtotal > 0 && subtotal < freeShippingThreshold) ? shippingFee : 0;
                let total = subtotal + shipping;

                // Update UI
                subtotalDisplay.textContent = subtotal.toLocaleString('vi-VN') + 'đ';
                shippingDisplay.textContent = shipping === 0 ? (subtotal >= freeShippingThreshold ? 'Miễn phí' : '0đ') : shipping.toLocaleString('vi-VN') + 'đ';
                shippingDisplay.className = shipping === 0 && subtotal >= freeShippingThreshold ? 'font-bold text-green-500' : 'font-semibold text-slate-900';
                totalDisplay.textContent = total.toLocaleString('vi-VN') + 'đ';
                
                selectedCountDisplay.textContent = `${selectedCount} sản phẩm được chọn`;
                selectedCountSummary.textContent = selectedCount;

                // Update Button State
                checkoutBtn.disabled = selectedCount === 0;
                
                // Show/Hide Delete Selected
                if (deleteSelectedBtn) {
                    deleteSelectedBtn.classList.toggle('hidden', selectedCount === 0);
                    deleteSelectedBtn.classList.toggle('flex', selectedCount > 0);
                }

                // Update Select All checkbox
                if (selectAll) {
                    selectAll.checked = selectedCount === itemCheckboxes.length && itemCheckboxes.length > 0;
                }
            }

            // Events
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    itemCheckboxes.forEach(cb => cb.checked = this.checked);
                    updateSummary();
                });
            }

            itemCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateSummary);
            });

            // Quantity Buttons
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productItem = this.closest('.product-item');
                    const qtyInput = productItem.querySelector('.qty-input');
                    const delta = parseInt(this.dataset.delta);
                    let newQty = parseInt(qtyInput.value) + delta;
                    
                    if (newQty >= 1) {
                        qtyInput.value = newQty;
                        
                        // Update item total display
                        const unitPrice = parseInt(productItem.querySelector('.item-total').dataset.unitPrice);
                        productItem.querySelector('.item-total').textContent = (unitPrice * newQty).toLocaleString('vi-VN') + 'đ';
                        
                        updateSummary();
                    }
                });
            });

            // Delete Selected
            if (deleteSelectedBtn) {
                deleteSelectedBtn.addEventListener('click', function() {
                    const selected = Array.from(itemCheckboxes).filter(cb => cb.checked).map(cb => cb.value);
                    if (selected.length === 0) return;

                    Swal.fire({
                        title: 'Xác nhận xóa?',
                        text: `Bạn muốn xóa ${selected.length} sản phẩm đã chọn khỏi giỏ hàng?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Xóa ngay',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = "<?php echo e(route('site.cart.delete-multiple')); ?>";
                            
                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = "<?php echo e(csrf_token()); ?>";
                            form.appendChild(csrf);

                            selected.forEach(id => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'selected_items[]';
                                input.value = id;
                                form.appendChild(input);
                            });

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            }

            // Voucher Functions
            window.applyVoucherRealtime = async function(code) {
                if (!code) {
                    Swal.fire('Lỗi', 'Vui lòng nhập mã voucher', 'error');
                    return;
                }
                
                try {
                    const response = await fetch('<?php echo e(route("site.voucher.apply")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({ code: code })
                    });

                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Lỗi', data.message, 'error');
                    }
                } catch (error) {
                    console.error('Voucher apply error:', error);
                    Swal.fire('Lỗi', 'Không thể áp dụng voucher', 'error');
                }
            };

            // Initial call
            updateSummary();
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/cart.blade.php ENDPATH**/ ?>