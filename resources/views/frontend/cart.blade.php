<x-layout-site>
    @php
        $subtotal = array_sum(array_map(function($item) { return $item['price'] * $item['qty']; }, $cart ?? []));
        $shipping = 50000;
        $total = $subtotal + ($subtotal > 0 ? $shipping : 0);
    @endphp

    <section class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-10">
        <div class="container mx-auto max-w-6xl px-4">
            <div class="flex items-center gap-4 mb-8">
                <div class="flex-1">
                    <h1 class="text-4xl font-extrabold text-slate-900">Giỏ hàng của bạn</h1>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Items -->
                <div class="lg:col-span-2 space-y-4">
                    @if(is_array($cart) && count($cart) > 0)
                        <div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-sm p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" id="selectAll" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                        <span class="text-sm font-medium text-slate-700">Chọn tất cả</span>
                                    </label>
                                    <span class="text-sm text-slate-500" id="selectedCount">0 sản phẩm được chọn</span>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" id="deleteSelected" class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                        <i class="fa-solid fa-trash mr-2"></i>Xóa đã chọn
                                    </button>
                                    <form action="{{ route('site.cart.clear') }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa tất cả sản phẩm?')">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">
                                            <i class="fa-solid fa-trash-can mr-2"></i>Xóa tất cả
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form id="cartForm" action="{{ route('site.updatecart') }}" method="POST" class="space-y-4">
                        @csrf
                        @forelse($cart as $key => $item)
                            <div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                                <div class="p-6">
                                    <!-- Header with checkbox and delete button -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" name="selected_items[]" value="{{ $key }}" class="item-checkbox w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                            <span class="text-sm text-slate-500">#{{ $loop->iteration }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if(!empty($item['slug']))
                                                <a href="{{ route('site.product.detail', ['slug' => $item['slug']]) }}" class="text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded p-2 transition-colors" title="Sửa sản phẩm">
                                                    <i class="fa-solid fa-edit"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-400 rounded p-2 cursor-not-allowed" title="Không thể sửa sản phẩm này">
                                                    <i class="fa-solid fa-edit"></i>
                                                </span>
                                            @endif
                                            <a href="{{ route('site.delcart', ['id' => $key]) }}" class="text-red-600 hover:text-red-700 hover:bg-red-50 rounded p-2 transition-colors" title="Xóa sản phẩm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="flex gap-6">
                                        <!-- Image -->
                                        <div class="shrink-0">
                                            <div class="w-24 h-24 rounded-xl overflow-hidden bg-gradient-to-br from-amber-50 to-amber-100 ring-1 ring-gray-100 grid place-items-center">
                                                <img src="{{ asset('images/product/' . $item['thumbnail']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain" />
                                            </div>
                                        </div>

                                        <!-- Details -->
                                        <div class="flex-1 min-w-0">
                                            <div class="mb-3">
                                                <h3 class="font-semibold text-slate-900 text-lg md:text-xl leading-tight mb-2">{{ $item['name'] }}</h3>
                                                @if(!empty($item['variant']))
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-slate-800 text-xs ring-1 ring-slate-200 font-semibold">
                                                        <i class="fa-solid fa-flask mr-1"></i>Dung tích: {{ $item['variant'] }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-sm text-slate-600 font-medium">Số lượng:</span>
                                                    <button type="button" class="qty-btn inline-flex items-center justify-center h-8 w-8 rounded border border-gray-300 text-slate-700 hover:bg-gray-50 transition-colors" data-target="qty-{{ md5($key) }}" data-delta="-1">−</button>
                                                    <input id="qty-{{ md5($key) }}" type="number" name="qty[{{ $key }}]" value="{{ $item['qty'] }}" min="1" class="w-12 text-center border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                                                    <button type="button" class="qty-btn inline-flex items-center justify-center h-8 w-8 rounded border border-gray-300 text-slate-700 hover:bg-gray-50 transition-colors" data-target="qty-{{ md5($key) }}" data-delta="1">+</button>
                                                </div>

                                                <div class="text-right">
                                                    <p class="text-2xl font-bold text-slate-900">{{ number_format($item['price'] * $item['qty']) }} đ</p>
                                                    <p class="text-sm text-slate-500">{{ number_format($item['price']) }} đ / sản phẩm</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-10 text-center">
                                <div class="text-slate-400 mb-4">
                                    <i class="fa-solid fa-shopping-cart text-6xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-600 mb-2">Giỏ hàng trống</h3>
                                <p class="text-slate-500 mb-6">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                                <a href="/" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fa-solid fa-shopping-bag"></i>
                                    Tiếp tục mua sắm
                                </a>
                            </div>
                        @endforelse
                    </form>
                </div>

                <!-- Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-lg sticky top-8 overflow-hidden">
                        <div class="px-6 py-4 bg-black text-white">
                            <h2 class="font-semibold text-lg flex items-center gap-2"><i class="fa-solid fa-bag-shopping"></i> Tóm tắt đơn hàng</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="space-y-3">
                                <div class="flex justify-between text-slate-600">
                                    <span>Tạm tính</span>
                                    <span id="subtotal">{{ number_format($subtotal) }} đ</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Phí vận chuyển</span>
                                    <span id="shipping">{{ $subtotal > 0 ? number_format($shipping).' đ' : '0 đ' }}</span>
                                </div>
                                <div class="border-t pt-3 flex justify-between text-xl font-bold text-slate-900">
                                    <span>Tổng cộng</span>
                                    <span id="total">{{ number_format($total) }} đ</span>
                                </div>
                            </div>
                            <div class="space-y-3 pt-2">
                                <a href="{{ route('site.checkout.cart') }}" class="block w-full text-center rounded-xl bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700 text-white font-semibold py-3 transition-all">
                                    <i class="fa-solid fa-credit-card mr-2"></i>Thanh toán ngay
                                </a>
                                <button form="cartForm" class="w-full rounded-xl bg-transparent ring-1 ring-gray-300 text-slate-800 py-3 hover:bg-gray-50 transition-all">
                                    <i class="fa-solid fa-rotate mr-2"></i>Cập nhật giỏ hàng
                                </button>
                            </div>
                            <div class="bg-slate-50 rounded-lg p-5 mt-4">
                                <h4 class="font-bold text-slate-900 text-base mb-2 flex items-center gap-2">
                                    <i class="fa-solid fa-truck text-blue-600"></i>Thông tin giao hàng
                                </h4>
                                <ul class="text-sm text-slate-600 space-y-1">
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-green-500 text-xs"></i>
                                        Miễn phí giao hàng cho đơn từ 2.000.000đ
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-clock text-blue-500 text-xs"></i>
                                        Giao hàng trong 2-3 ngày làm việc
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-arrow-rotate-left text-purple-500 text-xs"></i>
                                        Hỗ trợ đổi trả trong 30 ngày
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const shippingFee = {{ $shipping }};

        // Quantity buttons
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-target');
                const delta = parseInt(btn.getAttribute('data-delta'));
                const input = document.getElementById(targetId);
                if (!input) return;

                let qty = Math.max(1, parseInt(input.value || '1') + delta);
                input.value = qty;

                // Update product total
                const productDiv = input.closest('.bg-white');
                const unitPrice = parseInt(productDiv.querySelector('p.text-sm').textContent.replace(/\D/g,''));
                productDiv.querySelector('p.text-2xl').textContent = (unitPrice * qty).toLocaleString('vi-VN') + ' đ';

                // Update subtotal and total
                let subtotal = 0;
                document.querySelectorAll('#cartForm .bg-white').forEach(div => {
                    const q = parseInt(div.querySelector('input[type=number]').value);
                    const p = parseInt(div.querySelector('p.text-sm').textContent.replace(/\D/g,''));
                    subtotal += q * p;
                });
                document.getElementById('subtotal').textContent = subtotal.toLocaleString('vi-VN') + ' đ';
                document.getElementById('shipping').textContent = subtotal>0 ? shippingFee.toLocaleString('vi-VN')+' đ' : '0 đ';
                document.getElementById('total').textContent = (subtotal + (subtotal>0?shippingFee:0)).toLocaleString('vi-VN') + ' đ';
            });
        });

        // ... giữ nguyên các phần JS khác (select all, delete, clear, SweetAlert) ...
    </script>
</x-layout-site>
