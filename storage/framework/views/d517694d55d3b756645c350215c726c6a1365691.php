<?php if (isset($component)) { $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d = $component; } ?>
<?php $component = App\View\Components\LayoutSite::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layout-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\LayoutSite::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-blue-100 relative overflow-hidden py-10">
        <!-- Blue decorative elements -->
        <div class="absolute top-20 left-10 w-32 h-32 bg-blue-300/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-40 h-40 bg-indigo-300/30 rounded-full blur-3xl"></div>

        <div class="container mx-auto max-w-6xl px-4 relative z-10">
            <!-- Breadcrumbs / Back button -->
            <div class="mb-6">
                <a href="<?php echo e(route('site.orders.show', $order->id)); ?>" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-700 transition-colors duration-200 font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Quay lại chi tiết đơn hàng
                </a>
            </div>

            <!-- Page Header -->
            <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl p-6 mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Chỉnh sửa đơn hàng #<?php echo e($order->id); ?></h1>
                        <?php if($isVnpay): ?>
                            <p class="text-sm text-amber-600 mt-0.5 font-medium">⚠️ Đơn hàng VNPay — Chỉ được cập nhật thông tin giao hàng. Không thể thay đổi sản phẩm.</p>
                        <?php else: ?>
                            <p class="text-sm text-slate-500 mt-0.5">Vui lòng cập nhật thông tin giao hàng hoặc số lượng sản phẩm của bạn.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main Workspace -->
            <form id="edit-order-form" onsubmit="submitForm(event)" class="grid lg:grid-cols-3 gap-6">
                <?php echo csrf_field(); ?>
                <!-- Left side: Form Info and Product List -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Delivery Information -->
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Thông tin người nhận
                            </h2>
                        </div>
                        <div class="p-6 grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Họ tên người nhận <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="<?php echo e(old('name', $order->name)); ?>" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại <span class="text-red-500">*</span></label>
                                <input type="text" id="phone" name="phone" value="<?php echo e(old('phone', $order->phone)); ?>" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                            </div>
                            <div class="md:col-span-2">
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="<?php echo e(old('email', $order->email)); ?>" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ giao hàng <span class="text-red-500">*</span></label>
                                <input type="text" id="address" name="address" value="<?php echo e(old('address', $order->address)); ?>" required
                                       class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                            </div>
                            <div class="md:col-span-2">
                                <label for="note" class="block text-sm font-medium text-slate-700 mb-1">Ghi chú (nếu có)</label>
                                <textarea id="note" name="note" rows="3"
                                          class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150"><?php echo e(old('note', $order->note)); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <?php if($isVnpay): ?>
                    
                    <div class="backdrop-blur-md bg-white/95 border border-amber-200/50 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-amber-100/50 bg-amber-50/30">
                            <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Sản phẩm trong đơn hàng <span class="text-xs font-normal text-amber-600 ml-2">(Khóa — đơn VNPay không được sửa sản phẩm)</span>
                            </h2>
                        </div>
                        <div class="p-6">
                            <div id="items-container" class="space-y-4">
                                
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                Sản phẩm trong đơn hàng
                            </h2>
                        </div>
                        <div class="p-6">
                            <div id="items-container" class="space-y-4">
                                
                            </div>
                        </div>
                    </div>

                    
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Thêm sản phẩm mới vào đơn hàng
                            </h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </span>
                                <input type="text" id="search-input" placeholder="Tìm kiếm nước giải khát theo tên..." oninput="handleSearch(this.value)"
                                       class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
                            </div>
                            <div id="search-results" class="hidden border border-slate-200 rounded-lg max-h-60 overflow-y-auto bg-white divide-y divide-slate-100 shadow-lg">
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Right side: Financial Summary & Actions -->
                <div class="space-y-6">
                    <div class="backdrop-blur-md bg-white/95 border border-blue-200/30 shadow-xl rounded-2xl overflow-hidden sticky top-6">
                        <div class="px-6 py-4 border-b border-blue-100/50 bg-blue-50/30">
                            <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Chi phí thanh toán
                            </h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-600">Tạm tính:</span>
                                <span id="summary-subtotal" class="font-semibold text-slate-900">0 đ</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-600">Phí vận chuyển:</span>
                                <span id="summary-shipping" class="font-semibold text-slate-900">30,000 đ</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-600">Hình thức:</span>
                                <span class="font-semibold text-slate-900"><?php echo e($order->payment === 'vnpay' ? 'VNPay' : 'COD (Tiền mặt)'); ?></span>
                            </div>
                            <div class="border-t border-slate-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-base font-bold text-slate-900">Tổng cộng:</span>
                                    <span id="summary-total" class="text-xl font-bold text-blue-600">0 đ</span>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="pt-4 space-y-3">
                                <button type="submit" id="btn-submit"
                                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition duration-150 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Cập nhật đơn hàng
                                </button>
                                <a href="<?php echo e(route('site.orders.show', $order->id)); ?>"
                                   class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-4 rounded-xl transition duration-150">
                                    Hủy bỏ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // State management
        let items = <?php echo json_encode($existingItems, 15, 512) ?>;
        let deletedItems = [];
        let newItems = [];
        const shippingFee = 30000;
        const isVnpay = <?php echo e($isVnpay ? 'true' : 'false'); ?>;

        // Render initially
        document.addEventListener('DOMContentLoaded', () => {
            renderItems();
        });

        // Search timeout
        let searchTimeout;

        function handleSearch(query) {
            clearTimeout(searchTimeout);
            const resultsBox = document.getElementById('search-results');
            if (query.trim() === '') {
                resultsBox.innerHTML = '';
                resultsBox.classList.add('hidden');
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch(`/orders/search-products?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        resultsBox.innerHTML = '';
                        if (data.length === 0) {
                            resultsBox.innerHTML = '<div class="p-4 text-slate-500 text-center">Không tìm thấy sản phẩm phù hợp.</div>';
                            resultsBox.classList.remove('hidden');
                            return;
                        }

                        data.forEach(product => {
                            const div = document.createElement('div');
                            div.className = 'p-4 hover:bg-slate-50 transition duration-150 flex items-center justify-between flex-wrap md:flex-nowrap gap-4';
                            
                            // Variants select box
                            let variantsHtml = '';
                            if (product.variants && product.variants.length > 0) {
                                variantsHtml = `<select class="variant-select border border-slate-300 rounded px-2 py-1 text-sm bg-white outline-none focus:border-blue-500" onchange="updateProductPriceDisplay(this, ${JSON.stringify(product.variants).replace(/"/g, '&quot;')})">`;
                                product.variants.forEach(v => {
                                    variantsHtml += `<option value="${v.name}" data-price="${v.price}" data-stock="${v.stock}">${v.name} (Tồn: ${v.stock})</option>`;
                                });
                                variantsHtml += `</select>`;
                            }

                            const defaultPrice = product.variants && product.variants.length > 0 ? product.variants[0].price : product.price;
                            const defaultStock = product.variants && product.variants.length > 0 ? product.variants[0].stock : product.stock;

                            div.innerHTML = `
                                <div class="flex items-center gap-3">
                                    <img src="/images/product/${product.thumbnail}" class="w-12 h-12 object-contain border border-slate-200 rounded" />
                                    <div>
                                        <div class="font-semibold text-slate-800">${product.name}</div>
                                        <div class="text-sm text-slate-500">
                                            Giá: <span class="product-price font-bold text-blue-600">${formatNumber(defaultPrice)} đ</span>
                                            ${variantsHtml === '' ? ` | Tồn kho: <span class="product-stock font-semibold">${defaultStock}</span>` : ''}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 ml-auto md:ml-0">
                                    ${variantsHtml}
                                    <div class="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-white">
                                        <button type="button" class="px-2 py-1 hover:bg-slate-100 font-bold border-r border-slate-200" onclick="adjustInputQty(this, -1)">-</button>
                                        <input type="number" class="qty-input w-12 text-center outline-none bg-transparent" value="1" min="1">
                                        <button type="button" class="px-2 py-1 hover:bg-slate-100 font-bold border-l border-slate-200" onclick="adjustInputQty(this, 1)">+</button>
                                    </div>
                                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                                            onclick="addProductToOrder(${product.id}, '${product.name}', '${product.thumbnail}', ${defaultPrice}, ${defaultStock}, this)">
                                        Thêm
                                    </button>
                                </div>
                            `;
                            resultsBox.appendChild(div);
                        });
                        resultsBox.classList.remove('hidden');
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Lỗi', 'Không thể kết nối đến server.', 'error');
                    });
            }, 300);
        }

        function updateProductPriceDisplay(selectElement, variants) {
            const selectedOpt = selectElement.options[selectElement.selectedIndex];
            const price = parseFloat(selectedOpt.getAttribute('data-price'));
            const container = selectElement.closest('div');
            
            const priceSpan = container.querySelector('.product-price');
            if (priceSpan) {
                priceSpan.textContent = formatNumber(price) + ' đ';
            }
            
            const addBtn = container.querySelector('button[onclick^="addProductToOrder"]');
            if (addBtn) {
                // Find parameters and update them
                const onclickAttr = addBtn.getAttribute('onclick');
                const match = onclickAttr.match(/addProductToOrder\((\d+),\s*'([^']*)',\s*'([^']*)',\s*[^,]*,\s*[^,]*,\s*this\)/);
                if (match) {
                    const productId = match[1];
                    const name = match[2];
                    const thumbnail = match[3];
                    const stock = selectedOpt.getAttribute('data-stock');
                    addBtn.setAttribute('onclick', `addProductToOrder(${productId}, '${name}', '${thumbnail}', ${price}, ${stock}, this)`);
                }
            }
        }

        function adjustInputQty(button, amount) {
            const input = button.closest('div').querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            val += amount;
            input.value = Math.max(1, val);
        }

        // Add product to state list
        function addProductToOrder(productId, name, thumbnail, price, stock, button) {
            const container = button.closest('div');
            const qtyInput = container.querySelector('.qty-input');
            const qty = parseInt(qtyInput.value) || 1;
            
            const selectElement = container.querySelector('.variant-select');
            const variant = selectElement ? selectElement.value : null;

            // Check if product with same id & variant already exists in list
            let exists = false;
            
            // Check in existing details
            items.forEach(item => {
                if (item.product_id === productId && item.variant === variant) {
                    item.qty += qty;
                    exists = true;
                }
            });

            // Check in new items
            if (!exists) {
                newItems.forEach(item => {
                    if (item.product_id === productId && item.variant === variant) {
                        item.qty += qty;
                        exists = true;
                    }
                });
            }

            // Add new item
            if (!exists) {
                newItems.push({
                    product_id: productId,
                    name: name,
                    variant: variant,
                    price: price,
                    qty: qty,
                    thumbnail: thumbnail,
                    stock: stock
                });
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Đã thêm sản phẩm vào đơn hàng`,
                showConfirmButton: false,
                timer: 1500
            });

            // Clear search
            document.getElementById('search-input').value = '';
            document.getElementById('search-results').classList.add('hidden');
            
            renderItems();
        }

        // Render current state of order products
        function renderItems() {
            const container = document.getElementById('items-container');
            container.innerHTML = '';

            let subtotal = 0;

            const allItems = [
                ...items.map(i => ({ ...i, type: 'existing' })),
                ...newItems.map(i => ({ ...i, type: 'new' }))
            ];

            if (allItems.length === 0) {
                container.innerHTML = '<div class="text-center py-8 text-slate-500">Đơn hàng không có sản phẩm nào. Vui lòng thêm sản phẩm mới ở bên dưới.</div>';
                updateFinancials(0);
                return;
            }

            allItems.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;

                const key = item.type === 'existing' ? `existing-${item.detail_id}` : `new-${index}`;

                const div = document.createElement('div');
                div.className = 'flex items-center justify-between flex-wrap sm:flex-nowrap gap-4 p-4 bg-slate-50/80 rounded-xl border border-slate-200/50 hover:bg-slate-50 transition duration-150';

                // VNPay: read-only (no qty buttons, no delete)
                const qtyControls = isVnpay
                    ? `<span class="font-semibold text-slate-800 px-3">x${item.qty}</span>`
                    : `<div class="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-white shadow-sm">
                           <button type="button" class="px-3 py-1.5 hover:bg-slate-100 font-bold border-r border-slate-200 transition" onclick="adjustQty('${key}', -1)">-</button>
                           <input type="number" class="w-12 text-center outline-none bg-transparent font-medium" value="${item.qty}" min="1" onchange="updateQty('${key}', this.value)">
                           <button type="button" class="px-3 py-1.5 hover:bg-slate-100 font-bold border-l border-slate-200 transition" onclick="adjustQty('${key}', 1)">+</button>
                       </div>`;

                const deleteBtn = isVnpay
                    ? ''
                    : `<button type="button" class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition" onclick="removeItem('${key}')" title="Xóa">
                           <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                           </svg>
                       </button>`;

                div.innerHTML = `
                    <div class="flex items-center gap-3">
                        <img src="/images/product/${item.thumbnail}" class="w-14 h-14 object-contain border border-slate-200 rounded-lg bg-white" />
                        <div>
                            <div class="font-semibold text-slate-800">${item.name}</div>
                            ${item.variant ? `<div class="text-sm text-slate-600">Dung tích: ${item.variant}</div>` : ''}
                            <div class="text-sm text-slate-500">
                                Đơn giá: <span class="font-semibold">${formatNumber(item.price)} đ</span> 
                                ${!isVnpay ? `| Tồn kho: <span class="font-medium text-slate-600">${item.stock}</span>` : ''}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 ml-auto sm:ml-0">
                        ${qtyControls}
                        <div class="text-right min-w-[100px]">
                            <div class="font-bold text-slate-800">${formatNumber(itemTotal)} đ</div>
                        </div>
                        ${deleteBtn}
                    </div>
                `;
                container.appendChild(div);
            });

            updateFinancials(subtotal);
        }

        function adjustQty(key, amount) {
            const [type, idStr] = key.split('-');
            if (type === 'existing') {
                const id = parseInt(idStr);
                const item = items.find(i => i.detail_id === id);
                if (item) {
                    item.qty = Math.max(1, item.qty + amount);
                }
            } else {
                const idx = parseInt(idStr);
                const item = newItems[idx];
                if (item) {
                    item.qty = Math.max(1, item.qty + amount);
                }
            }
            renderItems();
        }

        function updateQty(key, value) {
            let qty = parseInt(value) || 1;
            qty = Math.max(1, qty);

            const [type, idStr] = key.split('-');
            if (type === 'existing') {
                const id = parseInt(idStr);
                const item = items.find(i => i.detail_id === id);
                if (item) {
                    item.qty = qty;
                }
            } else {
                const idx = parseInt(idStr);
                const item = newItems[idx];
                if (item) {
                    item.qty = qty;
                }
            }
            renderItems();
        }

        function removeItem(key) {
            const [type, idStr] = key.split('-');
            if (type === 'existing') {
                const id = parseInt(idStr);
                const idx = items.findIndex(i => i.detail_id === id);
                if (idx !== -1) {
                    deletedItems.push(id);
                    items.splice(idx, 1);
                }
            } else {
                const idx = parseInt(idStr);
                newItems.splice(idx, 1);
            }
            renderItems();
        }

        function updateFinancials(subtotal) {
            const subtotalText = formatNumber(subtotal) + ' đ';
            const totalText = formatNumber(subtotal + shippingFee) + ' đ';

            document.getElementById('summary-subtotal').textContent = subtotalText;
            document.getElementById('summary-total').textContent = totalText;
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('vi-VN').format(num);
        }

        // Handle Submit form via AJAX
        function submitForm(event) {
            event.preventDefault();

            // Validation: at least one item must remain/be added
            if (items.length === 0 && newItems.length === 0) {
                Swal.fire('Lỗi', 'Đơn hàng của bạn phải có ít nhất một sản phẩm.', 'error');
                return;
            }

            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const address = document.getElementById('address').value;
            const note = document.getElementById('note').value;

            const payload = {
                _token: '<?php echo e(csrf_token()); ?>',
                name: name,
                phone: phone,
                email: email,
                address: address,
                note: note,
                // VNPay: gửi mảng rỗng — Service sẽ chặn nếu có thay đổi sản phẩm
                items: isVnpay ? [] : items.map(i => ({ detail_id: i.detail_id, qty: i.qty })),
                deleted_items: isVnpay ? [] : deletedItems,
                new_items: isVnpay ? [] : newItems.map(i => ({ product_id: i.product_id, qty: i.qty, variant: i.variant }))
            };

            const submitBtn = document.getElementById('btn-submit');
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Đang cập nhật...
            `;

            fetch('<?php echo e(route("site.orders.update", $order->id)); ?>', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json().then(data => ({ status: res.status, body: data })))
            .then(({ status, body }) => {
                if (status === 200 && body.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: body.message,
                        confirmButtonText: 'Đồng ý',
                        confirmButtonColor: '#3b82f6'
                    }).then(() => {
                        window.location.href = body.redirect_url;
                    });
                } else {
                    Swal.fire('Lỗi cập nhật', body.message || 'Có lỗi xảy ra khi cập nhật đơn hàng.', 'error');
                    resetSubmitButton();
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Lỗi kết nối', 'Không thể kết nối đến server. Vui lòng thử lại.', 'error');
                resetSubmitButton();
            });
        }

        function resetSubmitButton() {
            const submitBtn = document.getElementById('btn-submit');
            submitBtn.disabled = false;
            submitBtn.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Cập nhật đơn hàng
            `;
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d)): ?>
<?php $component = $__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d; ?>
<?php unset($__componentOriginalc853451bc3baeebe8b7c45da4c4702940793519d); ?>
<?php endif; ?>
<?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/orders/edit.blade.php ENDPATH**/ ?>