<x-layout-site>
    @php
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
        $subtotal = 0;
        foreach ($items as $it) {
            $price = is_array($it) ? ($it['price'] ?? 0) : 0;
            $qty   = is_array($it) ? ($it['qty'] ?? 1)   : 1;
            $subtotal += $price * $qty;
        }
        $shipping = $subtotal > 0 ? 30000 : 0;
        $total = $subtotal + $shipping;
        // Fallback user from session if controller didn't pass $userData
        $u = $userData ?? session('user_site');
    @endphp

    <section class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-10">
        <div class="container mx-auto max-w-6xl px-4">
            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('site.cart') }}" class="inline-flex items-center text-slate-600 hover:text-slate-900 mb-3">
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
                            <form action="{{ route('site.checkout') }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="delivery_name" class="text-slate-700 text-sm font-medium">Họ tên *</label>
                                        <input id="delivery_name" name="delivery_name" required placeholder="Nhập họ tên" 
                                               value="{{ $u->fullname ?? '' }}"
                                               class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                    </div>
                                    <div>
                                        <label for="delivery_phone" class="text-slate-700 text-sm font-medium">Điện thoại *</label>
                                        <input id="delivery_phone" name="delivery_phone" required placeholder="Nhập số điện thoại" 
                                               value="{{ $u->phone ?? '' }}"
                                               class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                    </div>
                                </div>
                                <div>
                                    <label for="delivery_email" class="text-slate-700 text-sm font-medium">Email</label>
                                    <input id="delivery_email" type="email" name="delivery_email" placeholder="Nhập email" 
                                           value="{{ $u->email ?? '' }}"
                                           class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                </div>
                                <div>
                                    <label for="delivery_address" class="text-slate-700 text-sm font-medium">Địa chỉ *</label>
                                    <input id="delivery_address" name="delivery_address" required placeholder="Nhập địa chỉ giao hàng" 
                                           value="{{ $u->address ?? '' }}"
                                           class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                                </div>

                                <h4 class="text-sm font-semibold mt-2">Ghi chú về sản phẩm</h4>
                                <div class="text-sm text-slate-700">
                                    @if(isset($product))
                                        <div class="mb-1">{{ $product->name }}: {{ $quantity }}</div>
                                    @else
                                        @foreach($cart as $it)
                                            <div class="mb-1">
                                                {{ $it['name'] }}@if(!empty($it['variant'])) ({{ $it['variant'] }}) @endif: {{ $it['qty'] }}
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <h4 class="text-sm font-semibold">Phương thức thanh toán</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50">
                                        <input type="radio" name="payment_method" value="cod" checked />
                                        <span>Thanh toán khi giao hàng</span>
                                    </label>
                                    
                                    <label class="vnpay-option flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-all duration-200 hover:border-blue-300 hover:shadow-md">
                                        <input type="radio" name="payment_method" value="vnpay" class="text-blue-600" />
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center shadow-sm">
                                                <i class="fa-solid fa-credit-card text-white text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <span class="text-blue-600 font-semibold">Thanh toán VNPay</span>
                                                <p class="text-xs text-slate-500 mt-1">Thanh toán an toàn qua cổng VNPay</p>
                                            </div>
                                            <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                                <div class="w-3 h-3 rounded-full bg-blue-600 hidden radio-checked:block"></div>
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
                            <div class="space-y-4">
                                @if(isset($product))
                                    <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-white ring-1 ring-slate-200">
                                            @if(!empty($product->thumbnail))
                                                <img src="{{ asset('images/product/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                                            @else
                                                <img src="{{ asset('images/product/20240127053617.png') }}" alt="product" class="w-full h-full object-cover" />
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-slate-900 text-sm leading-tight">{{ $product->name }}</h4>
                                            <p class="text-slate-600 text-sm">Số lượng × {{ $quantity }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-slate-900">{{ number_format(($product->price_sale > 0 ? $product->price_sale : $product->price_buy) * $quantity) }} đ</p>
                                        </div>
                                    </div>
                                @else
                                    @foreach($cart as $it)
                                        <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                                            <div class="w-16 h-16 rounded-lg overflow-hidden bg-white ring-1 ring-slate-200">
                                                @if(!empty($it['thumbnail']))
                                                    <img src="{{ asset('images/product/' . $it['thumbnail']) }}" alt="{{ $it['name'] }}" class="w-full h-full object-cover" />
                                                @else
                                                    <img src="{{ asset('images/product/20240127053617.png') }}" alt="product" class="w-full h-full object-cover" />
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-medium text-slate-900 text-sm leading-tight">{{ $it['name'] }}</h4>
                                                <p class="text-slate-600 text-sm">@if(!empty($it['variant'])) {{ $it['variant'] }} × {{ $it['qty'] }} @else Số lượng × {{ $it['qty'] }} @endif</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold text-slate-900">{{ number_format(($it['price'] ?? 0) * ($it['qty'] ?? 1)) }} đ</p>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <hr class="my-2" />

                            <div class="space-y-2">
                                <div class="flex justify-between text-slate-600">
                                    <span>Tạm tính:</span>
                                    <span>{{ number_format($subtotal) }} đ</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Phí vận chuyển:</span>
                                    <span>{{ number_format($shipping) }} đ</span>
                                </div>
                                <div class="border-t pt-3 flex justify-between text-lg font-bold text-slate-900">
                                    <span>Tổng cộng:</span>
                                    <span class="text-blue-600">{{ number_format($total) }} đ</span>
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
        // Form submission with SweetAlert
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            if (paymentMethod === 'vnpay') {
                // Handle VNPay payment
                handleVNPayPayment();
            } else {
                // Handle COD payment
                handleCODPayment();
            }
        });

        // Handle VNPay payment
        async function handleVNPayPayment() {
            // Get form data
            const form = document.querySelector('form');
            const formData = new FormData(form);

            // Save delivery info to session first
            await fetch('{{ route('site.vnpay.prefill') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });
            
            // Get cart items for order info - handle safely
            const cartItems = @json($cart ?? []);
            const product = @json($product ?? null);
            const quantity = {{ $quantity ?? 1 }};
            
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
            
            const email = formData.get('delivery_email') || '{{ $u->email ?? "" }}';
            const txnRef = 'ORDER_' + Date.now();
            
            Swal.fire({
                title: 'Đang tạo thanh toán VNPay...',
                text: 'Vui lòng chờ trong giây lát',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => { Swal.showLoading(); }
            });

            fetch('http://localhost:3000/api/create-qr', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    amount: {{ $total }},
                    txnRef: txnRef,
                    orderInfo: orderInfo,
                    email: email,
                    cartId: '{{ session("cart_id") ?? "temp" }}',
                    returnUrl: '{{ route('site.vnpay.return') }}'
                })
            })
            .then(response => response.text())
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

        // Handle COD payment
        function handleCODPayment() {
            // Show loading
            Swal.fire({
                title: 'Đang xử lý đơn hàng...',
                text: 'Vui lòng chờ trong giây lát',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Submit form
            document.querySelector('form').submit();
        }

        // Show success message if redirected from successful checkout
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Thanh toán thành công!',
                text: '{{ session("success") }}',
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
                    window.location.href = '{{ route("site.home") }}';
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra!',
                text: '{{ session("error") }}',
                confirmButtonText: 'Thử lại',
                confirmButtonColor: '#dc2626'
            });
        @endif
    </script>
</x-layout-site>