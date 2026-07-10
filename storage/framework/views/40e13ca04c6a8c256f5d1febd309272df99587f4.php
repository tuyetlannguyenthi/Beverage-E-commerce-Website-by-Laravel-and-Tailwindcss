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
        // Build items from single product or session cart
        $items = [];
        if (isset($product)) {
            $unitPrice = ($product->price_sale ?? 0) > 0 ? $product->price_sale : ($product->price_buy ?? 0);
            $items[] = [
                'name' => $product->name,
                'price' => $unitPrice,
                'qty' => $quantity ?? 1,
                'thumbnail' => $product->thumbnail ?? null,
                'variant' => null,
            ];
        } else {
            $items = $cart ?? [];
        }

        $subtotal = $subtotal ?? 0;
        $shipping = $shipping ?? 0;
        $total = $total ?? ($subtotal + $shipping);
        $u = $userData ?? session('user_site');
        $voucher = $voucherInfo ?? null;
    ?>

    <section class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-10">
        <div class="container mx-auto max-w-6xl px-4">
            <!-- Header -->
            <div class="mb-8">
                <a href="<?php echo e(route('site.cart')); ?>" class="inline-flex items-center text-slate-600 hover:text-slate-900 mb-3">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Quay lại giỏ hàng
                </a>
                <h1 class="text-3xl font-bold text-slate-900">Thanh toán</h1>
                <p class="text-slate-600 mt-1">Hoàn tất đơn hàng của bạn</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Left: Delivery info + payment method -->
                <div class="space-y-6">
                    <div class="shadow-lg border-0 bg-white/80 backdrop-blur-sm rounded-2xl">
                        <div class="px-6 py-4 border-b">
                            <h2 class="flex items-center font-semibold text-slate-900">
                                <i class="fa-solid fa-truck text-blue-600 mr-2"></i>
                                Thông tin giao hàng
                            </h2>
                        </div>
                        <div class="p-6">
                            <form id="checkoutForm" action="<?php echo e(route('site.checkout')); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="delivery_name" class="text-slate-700 text-sm font-medium">Họ tên *</label>
                                        <input id="delivery_name" name="delivery_name" required placeholder="Nhập họ tên" 
                                               value="<?php echo e($u->fullname ?? ''); ?>"
                                               class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                    </div>
                                    <div>
                                        <label for="delivery_phone" class="text-slate-700 text-sm font-medium">Điện thoại *</label>
                                        <input id="delivery_phone" name="delivery_phone" required placeholder="Nhập số điện thoại" 
                                               value="<?php echo e($u->phone ?? ''); ?>"
                                               class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                    </div>
                                </div>
                                <div>
                                    <label for="delivery_email" class="text-slate-700 text-sm font-medium">Email</label>
                                    <input id="delivery_email" type="email" name="delivery_email" placeholder="Nhập email" 
                                           value="<?php echo e($u->email ?? ''); ?>"
                                           class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                </div>
                                <div>
                                    <label for="delivery_address" class="text-slate-700 text-sm font-medium">Địa chỉ *</label>
                                    <input id="delivery_address" name="delivery_address" required placeholder="Nhập địa chỉ giao hàng" 
                                           value="<?php echo e($u->address ?? ''); ?>"
                                           class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                </div>

                                <h4 class="text-sm font-semibold mt-2">Ghi chú về sản phẩm</h4>
                                <div class="text-sm text-slate-700">
                                    <?php if(isset($product)): ?>
                                        <div class="mb-1"><?php echo e($product->name); ?>: <?php echo e($quantity); ?></div>
                                    <?php else: ?>
                                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="mb-1">
                                                <?php echo e($it['name']); ?><?php if(!empty($it['variant'])): ?> (<?php echo e($it['variant']); ?>) <?php endif; ?>: <?php echo e($it['qty']); ?>

                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>

                                <h4 class="text-sm font-semibold">Phương thức thanh toán</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50">
                                        <input type="radio" name="payment_method" value="cod" checked />
                                        <span>Thanh toán khi giao hàng</span>
                                    </label>
                                    
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                                        <input type="radio" name="payment_method" value="bank_transfer" />
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                                                <i class="fa-solid fa-building-columns text-slate-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <span class="font-semibold text-slate-900">Chuyển khoản ngân hàng</span>
                                                <p class="text-[10px] text-slate-500">Chuyển trực tiếp tới STK của chúng tôi</p>
                                            </div>
                                        </div>
                                    </label>

                                    <div id="bank_details" class="hidden p-4 rounded-xl bg-slate-50 border border-blue-100 space-y-2 text-sm animate-fade-in">
                                        <p class="font-bold text-slate-800"><i class="fa-solid fa-info-circle mr-2"></i>Thông tin chuyển khoản:</p>
                                        <div class="grid grid-cols-2 gap-2 text-slate-600">
                                            <span>Ngân hàng:</span> <span class="font-semibold text-slate-900">Vietcombank</span>
                                            <span>Số tài khoản:</span> <span class="font-semibold text-slate-900">1234567890</span>
                                            <span>Chủ tài khoản:</span> <span class="font-semibold text-slate-900">NGUYEN THI TUYET LAN</span>
                                            <span>Nội dung:</span> <span class="font-semibold text-blue-600">LANSHOP <?php echo e(time()); ?></span>
                                        </div>
                                        <p class="text-[10px] text-slate-400 mt-2 italic">* Đơn hàng sẽ được xử lý sau khi nhận được chuyển khoản.</p>
                                    </div>

                                    <label class="vnpay-option flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-all duration-200 hover:border-blue-300 hover:shadow-md">
                                        <input type="radio" name="payment_method" value="vnpay" class="text-blue-600" />
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center shadow-sm">
                                                <i class="fa-solid fa-credit-card text-white text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <span class="text-blue-600 font-semibold">Thanh toán VNPay</span>
                                                <p class="text-xs text-slate-500 mt-1">Hỗ trợ thẻ ATM, QR Code, Visa...</p>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                                        <input type="radio" name="payment_method" value="momo" />
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 bg-[#ae2070] rounded-lg flex items-center justify-center shadow-sm">
                                                <img src="https://developers.momo.vn/v3/vi/assets/images/logo-custom-c9aa1f5890ad6ca66bc6286b0ffc922a.png" class="w-5 h-5 object-contain" />
                                            </div>
                                            <div class="flex-1">
                                                <span class="text-[#ae2070] font-semibold">Ví MoMo</span>
                                                <p class="text-xs text-slate-500 mt-1">Thanh toán nhanh qua ứng dụng MoMo</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <div class="pt-2 text-right">
                                    <button type="submit" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg shadow">XÁC NHẬN</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Order summary -->
                <div>
                    <div class="shadow-lg border-0 bg-white/80 backdrop-blur-sm rounded-2xl sticky top-8 overflow-hidden">
                        <div class="px-6 py-4 border-b">
                            <h2 class="flex items-center font-semibold text-slate-900">
                                <i class="fa-solid fa-location-dot text-blue-600 mr-2"></i>
                                Thông tin đơn hàng
                            </h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4 text-slate-800">
                                <h3 class="font-semibold text-slate-900 mb-3">Mã giảm giá & ví voucher</h3>

                                <?php if($voucher): ?>
                                    <div class="rounded-xl bg-white p-4 border border-green-200 mb-3">
                                        <p class="text-sm text-green-700 font-semibold">Đã áp dụng: <span class="text-blue-700"><?php echo e($voucher->code); ?></span></p>
                                        <p class="text-sm text-slate-600"><?php echo e($voucher->description); ?></p>
                                        <?php if($voucher->type === 'free_shipping'): ?>
                                            <p class="text-sm text-slate-600 mt-1">Bạn sẽ được miễn phí vận chuyển.</p>
                                        <?php endif; ?>
                                        <?php if($voucher->type === 'gift' && $voucher->giftProduct): ?>
                                            <p class="text-sm text-slate-600 mt-1">Quà tặng: <?php echo e($voucher->giftProduct->name); ?></p>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('site.voucher.remove')); ?>" method="POST" class="mt-3">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="code" value="<?php echo e($voucher->code); ?>" />
                                            <button type="submit" class="text-sm text-red-600 hover:underline">Bỏ áp dụng mã này</button>
                                        </form>
                                    </div>
                                <?php endif; ?>

                                <form action="<?php echo e(route('site.voucher.apply')); ?>" method="POST" class="space-y-3">
                                    <?php echo csrf_field(); ?>
                                    <div>
                                        <label for="voucher_code" class="text-sm font-medium text-slate-700">Nhập mã voucher</label>
                                        <div class="mt-2 flex gap-2">
                                            <input id="voucher_code" name="code" placeholder="VD: NUOCKHANG2026" value=""
                                                   class="w-full rounded-lg border border-slate-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-500" />
                                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-white">Áp dụng</button>
                                        </div>
                                        <p id="voucher-hint" class="mt-2 text-sm text-slate-500">Voucher sẽ tự kiểm tra điều kiện: đơn tối thiểu, hạn dùng, danh mục, VIP, khách mới/khách cũ.</p>
                                    </div>
                                </form>

                                <?php if(isset($walletVouchers) && $walletVouchers->count() > 0): ?>
                                    <div class="mt-4 rounded-xl bg-white p-4 border border-slate-200">
                                        <h4 class="font-semibold text-slate-900 mb-3">Ví Voucher của bạn</h4>
                                        <div class="space-y-3">
                                            <?php $__currentLoopData = $walletVouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php $v = $entry->voucher; ?>
                                                <div class="rounded-xl border border-slate-200 p-3">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <div>
                                                            <p class="font-semibold"><?php echo e($v->code); ?></p>
                                                            <p class="text-slate-600 text-sm"><?php echo e($v->description ?? 'Voucher có điều kiện'); ?></p>
                                                        </div>
                                                        <form action="<?php echo e(route('site.voucher.apply')); ?>" method="POST">
                                                            <?php echo csrf_field(); ?>
                                                            <input type="hidden" name="code" value="<?php echo e($v->code); ?>" />
                                                            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-white text-sm">Áp dụng</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="space-y-4">
                                <?php if(isset($product)): ?>
                                    <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-white ring-1 ring-slate-200">
                                            <?php if(!empty($product->thumbnail)): ?>
                                                <img src="<?php echo e(asset('images/product/' . $product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover" />
                                            <?php else: ?>
                                                <img src="<?php echo e(asset('images/product/20240127053617.png')); ?>" alt="product" class="w-full h-full object-cover" />
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-slate-900 text-sm leading-tight"><?php echo e($product->name); ?></h4>
                                            <p class="text-slate-600 text-sm">Số lượng × <?php echo e($quantity); ?></p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-slate-900"><?php echo e(number_format(($product->price_sale > 0 ? $product->price_sale : $product->price_buy) * $quantity)); ?> đ</p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                                            <div class="w-16 h-16 rounded-lg overflow-hidden bg-white ring-1 ring-slate-200">
                                                <?php if(!empty($it['thumbnail'])): ?>
                                                    <img src="<?php echo e(asset('images/product/' . $it['thumbnail'])); ?>" alt="<?php echo e($it['name']); ?>" class="w-full h-full object-cover" />
                                                <?php else: ?>
                                                    <img src="<?php echo e(asset('images/product/20240127053617.png')); ?>" alt="product" class="w-full h-full object-cover" />
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-medium text-slate-900 text-sm leading-tight"><?php echo e($it['name']); ?></h4>
                                                <p class="text-slate-600 text-sm"><?php if(!empty($it['variant'])): ?> <?php echo e($it['variant']); ?> × <?php echo e($it['qty']); ?> <?php else: ?> Số lượng × <?php echo e($it['qty']); ?> <?php endif; ?></p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold text-slate-900"><?php echo e(number_format(($it['price'] ?? 0) * ($it['qty'] ?? 1))); ?> đ</p>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>

                            <hr class="my-2" />

                            <div class="space-y-2">
                                <div class="flex justify-between text-slate-600">
                                    <span>Tạm tính:</span>
                                    <span><?php echo e(number_format($subtotal)); ?> đ</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Phí vận chuyển:</span>
                                    <span><?php echo e(number_format($shipping)); ?> đ</span>
                                </div>
                                <?php if($voucher): ?>
                                    <?php
                                        $computed = $voucher->computeDiscount($subtotal, $shipping);
                                    ?>
                                    <?php if($computed['discount_amount'] > 0): ?>
                                        <div class="flex justify-between text-teal-700">
                                            <span>Giảm giá voucher:</span>
                                            <span>-<?php echo e(number_format($computed['discount_amount'])); ?> đ</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($computed['shipping_discount'] > 0): ?>
                                        <div class="flex justify-between text-teal-700">
                                            <span>Giảm phí vận chuyển:</span>
                                            <span>-<?php echo e(number_format($computed['shipping_discount'])); ?> đ</span>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <div class="border-t pt-3 flex justify-between text-lg font-bold text-slate-900">
                                    <span>Tổng cộng:</span>
                                    <span class="text-blue-600"><?php echo e(number_format($total)); ?> đ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Custom radio button styles */
        input[type="radio"]:checked + div .radio-checked\:block {
            display: block !important;
        }
        
        input[type="radio"]:checked + div {
            border-color: #2563eb;
        }
        
        /* VNPay specific styles */
        .vnpay-option:has(input[type="radio"]:checked) {
            border-color: #2563eb;
            background-color: #f0f9ff;
        }
    </style>

    <script>
        // Toggle bank details display
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const bankDetails = document.getElementById('bank_details');
                if (bankDetails) {
                    if (this.value === 'bank_transfer') {
                        bankDetails.classList.remove('hidden');
                    } else {
                        bankDetails.classList.add('hidden');
                    }
                }
            });
        });

        // Form submission with SweetAlert
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            if (paymentMethod === 'vnpay') {
                handleVNPayPayment();
            } else if (paymentMethod === 'momo') {
                handleMomoPayment();
            } else {
                // COD or Bank Transfer
                handleStandardPayment();
            }
        });

        // Handle Standard Payment (COD / Bank Transfer)
        function handleStandardPayment() {
            Swal.fire({
                title: 'Đang xử lý đơn hàng...',
                text: 'Vui lòng chờ trong giây lát',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => { Swal.showLoading(); }
            });
            document.getElementById('checkoutForm').submit();
        }

        // Placeholder for Momo
        function handleMomoPayment() {
            Swal.fire({
                icon: 'info',
                title: 'Thanh toán Momo',
                text: 'Hệ thống đang kết nối với ví Momo. Vui lòng thử lại sau hoặc chọn phương thức khác.',
                confirmButtonText: 'Đóng'
            });
        }

        // Handle VNPay payment
        async function handleVNPayPayment() {
            // Get form data
            const form = document.getElementById('checkoutForm');
            const formData = new FormData(form);

            // Save delivery info to session first
            const prefillRes = await fetch('<?php echo e(route('site.vnpay.prefill')); ?>', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: formData
            });

            if (!prefillRes.ok) {
                const resData = await prefillRes.json();
                Swal.fire({
                    icon: 'error',
                    title: 'Thông tin không hợp lệ!',
                    text: resData.error || 'Vui lòng kiểm tra lại thông tin giao hàng.',
                    confirmButtonText: 'Đóng'
                });
                return;
            }
            
            // Get cart items for order info - handle safely
            const cartItems = <?php echo json_encode($cart ?? [], 15, 512) ?>;
            const product = <?php echo json_encode($product ?? null, 15, 512) ?>;
            const quantity = <?php echo e($quantity ?? 1); ?>;
            
            let orderInfo = '';
            if (product && product.name) {
                orderInfo = `${product.name}: ${quantity}`;
            } else if (Array.isArray(cartItems) && cartItems.length > 0) {
                cartItems.forEach(item => {
                    if (item && item.name && item.qty) {
                        orderInfo += `${item.name}: ${item.qty}, `;
                    }
                });
                orderInfo = orderInfo.slice(0, -2);
            } else {
                orderInfo = 'Đơn hàng từ website';
            }
            
            const email = formData.get('delivery_email') || '<?php echo e($u->email ?? ""); ?>';
            const txnRef = 'ORDER_' + Date.now();
            
            Swal.fire({
                title: 'Đang tạo thanh toán VNPay...',
                text: 'Vui lòng chờ trong giây lát',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => { Swal.showLoading(); }
            });

            fetch('<?php echo e(route('site.vnpay.create')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    amount: <?php echo e($total); ?>,
                    txnRef: txnRef,
                    orderInfo: orderInfo,
                    email: email,
                    cartId: '<?php echo e(session("cart_id") ?? "temp"); ?>'
                })
            })
            .then(response => response.json())
            .then(paymentUrl => {
                window.location.href = paymentUrl;
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi thanh toán!',
                    text: 'Không thể kết nối với VNPay. Vui lòng thử lại.',
                    confirmButtonText: 'Thử lại',
                    confirmButtonColor: '#dc2626'
                });
            });
        }



        // Show success message if redirected from successful checkout
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thanh toán thành công!',
                text: '<?php echo e(session("success")); ?>',
                confirmButtonText: 'Xem đơn hàng',
                confirmButtonColor: '#10b981',
                showCancelButton: true,
                cancelButtonText: 'Tiếp tục mua sắm',
                cancelButtonColor: '#6b7280'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to current order detail page (already on it)
                    // Just close the alert and stay on the page
                } else {
                    // Continue shopping - redirect to home
                    window.location.href = '<?php echo e(route("site.home")); ?>';
                }
            });
        <?php endif; ?>

        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra!',
                text: '<?php echo e(session("error")); ?>',
                confirmButtonText: 'Thử lại',
                confirmButtonColor: '#dc2626'
            });
        <?php endif; ?>

        // Real-time voucher validation
        let voucherCheckTimeout;
        const voucherInput = document.getElementById('voucher_code');
        const voucherHint = document.getElementById('voucher-hint');

        if (voucherInput) {
            voucherInput.addEventListener('input', function() {
                clearTimeout(voucherCheckTimeout);
                const code = this.value.trim();

                if (code.length < 3) {
                    voucherHint.textContent = 'Voucher sẽ tự kiểm tra điều kiện: đơn tối thiểu, hạn dùng, danh mục, VIP, khách mới/khách cũ.';
                    voucherHint.className = 'mt-2 text-sm text-slate-500';
                    return;
                }

                voucherCheckTimeout = setTimeout(() => {
                    checkVoucherRealtime(code);
                }, 500);
            });
        }

        async function checkVoucherRealtime(code) {
            try {
                voucherHint.textContent = 'Đang kiểm tra voucher...';
                voucherHint.className = 'mt-2 text-sm text-blue-600';

                const response = await fetch('<?php echo e(route("site.voucher.check")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ code: code })
                });

                const data = await response.json();

                if (data.success) {
                    voucherHint.innerHTML = `
                        <span class="text-green-600 font-medium">✓ Voucher hợp lệ!</span><br>
                        <span class="text-sm">
                            ${data.voucher.free_shipping ? 'Miễn phí vận chuyển' :
                              `Giảm ${data.voucher.type === 'percent' ? data.voucher.value + '%' : number_format(data.voucher.discount) + 'đ'}`}
                        </span>
                    `;
                    voucherHint.className = 'mt-2 text-sm';

                    // Auto-apply the voucher after successful check
                    setTimeout(() => {
                        applyVoucherRealtime(code);
                    }, 1000);
                } else {
                    voucherHint.innerHTML = `<span class="text-red-600">✗ ${data.message}</span>`;
                    voucherHint.className = 'mt-2 text-sm';
                }
            } catch (error) {
                console.error('Voucher check error:', error);
                voucherHint.innerHTML = '<span class="text-red-600">✗ Lỗi kiểm tra voucher</span>';
                voucherHint.className = 'mt-2 text-sm';
            }
        }

        async function applyVoucherRealtime(code) {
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
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Áp dụng voucher thành công!',
                        text: 'Đơn hàng của bạn đã được giảm giá.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Reload page to update totals
                        window.location.reload();
                    });
                } else {
                    voucherHint.innerHTML = `<span class="text-red-600">✗ ${data.message}</span>`;
                }
            } catch (error) {
                console.error('Voucher apply error:', error);
                voucherHint.innerHTML = '<span class="text-red-600">✗ Lỗi áp dụng voucher</span>';
            }
        }

        // Format number helper for JavaScript
        function number_format(number) {
            return new Intl.NumberFormat('vi-VN').format(number);
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/checkout.blade.php ENDPATH**/ ?>