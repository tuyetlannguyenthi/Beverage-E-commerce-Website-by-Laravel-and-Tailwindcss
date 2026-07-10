<x-layout-site>
    <x-slot:title>Hướng dẫn Mua hàng - Beverage Shop</x-slot:title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .policy-header {
            background: linear-gradient(135deg, #ea580c 0%, #9a3412 100%);
        }
        .step-number {
            text-shadow: 2px 2px 0 rgba(234, 88, 12, 0.2);
        }
    </style>

    <!-- Hero Section -->
    <div class="policy-header text-white py-20 px-6 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute -top-[30%] -left-[10%] w-[50%] h-[80%] rounded-full bg-orange-300/20 blur-[120px]"></div>
            <div class="absolute -bottom-[20%] -right-[10%] w-[45%] h-[70%] rounded-full bg-amber-900/30 blur-[100px]"></div>
        </div>
        <div class="max-w-6xl mx-auto relative z-10 text-center md:text-left">
            <span class="text-xs uppercase tracking-[0.3em] text-orange-200 font-bold mb-3 block">Mua sắm tiện lợi</span>
            <h1 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">HƯỚNG DẪN MUA HÀNG</h1>
            <p class="text-base md:text-lg text-orange-100 max-w-2xl leading-relaxed">Mua sắm tại Beverage Shop cực kỳ đơn giản và nhanh chóng. Chỉ với vài thao tác cơ bản, những sản phẩm đồ uống yêu thích sẽ được giao tận tay bạn.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-16">
        <!-- 6 Steps Section -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <span class="text-sm font-bold text-orange-600 uppercase tracking-widest bg-orange-50 px-4 py-1.5 rounded-full inline-block mb-3 border border-orange-100">Step-by-step Guide</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight uppercase">6 Bước Đặt Hàng Dễ Dàng</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        1
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass text-orange-500"></i> Tìm Kiếm Sản phẩm
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Sử dụng thanh tìm kiếm toàn diện hoặc duyệt qua các danh mục để tìm nước uống bạn cần. Sắp xếp theo giá, dung tích hoặc thương hiệu.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Sử dụng bộ lọc nâng cao để tìm chính xác sản phẩm bạn cần nhanh nhất.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        2
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-file-lines text-orange-500"></i> Xem Chi tiết & Đánh giá
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Nhấp vào sản phẩm để xem thông tin dinh dưỡng, quy cách đóng gói, đánh giá thực tế từ khách hàng đã mua.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Đọc kỹ thông tin "Phí cọc vỏ bình" đối với các loại nước bình 19L-20L.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        3
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-cart-plus text-orange-500"></i> Thêm Vào Giỏ hàng
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Chọn số lượng mong muốn và nhấp "Thêm vào Giỏ". Bạn có thể tiếp tục mua sắm hoặc chuyển đến thanh toán ngay.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Hệ thống sẽ tự động lưu lại giỏ hàng của bạn trong vòng 30 ngày.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        4
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-orange-500"></i> Thông tin Nhận hàng
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Kiểm tra lại giỏ hàng, điền đầy đủ và chính xác thông tin cá nhân cùng địa chỉ giao hàng chi tiết.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Nhập chính xác số điện thoại để nhân viên giao nước liên lạc dễ dàng.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        5
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-credit-card text-orange-500"></i> Chọn Hình thức Thanh toán
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Lựa chọn hình thức thanh toán phù hợp: Tiền mặt khi nhận hàng, Thẻ tín dụng, hoặc Ví điện tử, Chuyển khoản.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Đừng quên áp dụng Mã Giảm Giá hoặc Voucher trước khi thanh toán.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group mt-8">
                    <div class="absolute -top-8 left-8 w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl font-black shadow-lg shadow-orange-500/30 group-hover:-translate-y-2 transition-transform">
                        6
                    </div>
                    <div class="mt-8">
                        <h3 class="text-lg font-black text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-truck-fast text-orange-500"></i> Xác nhận & Giao hàng
                        </h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">Kiểm tra lại toàn bộ thông tin và nhấp "Đặt hàng". Hệ thống sẽ gửi email xác nhận và trạng thái đơn hàng tới bạn.</p>
                        <div class="bg-orange-50/50 p-3.5 rounded-xl border border-orange-100">
                            <p class="text-xs text-orange-800 font-medium"><i class="fa-solid fa-lightbulb text-orange-500 mr-1.5"></i> <strong>Mẹo:</strong> Theo dõi tiến trình đơn hàng trực tiếp qua đường dẫn trong Email.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Guide Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <div class="lg:col-span-2 space-y-8">
                <!-- Phương thức thanh toán -->
                <section id="payment" class="bg-white rounded-3xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-8">
                        <div class="bg-emerald-50 text-emerald-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-regular fa-credit-card text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Phương thức Thanh toán</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Payment methods</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border border-slate-200 rounded-2xl p-5 hover:border-emerald-500 hover:shadow-md transition-all cursor-pointer group">
                            <h3 class="font-black text-slate-800 text-sm mb-3 group-hover:text-emerald-600 transition-colors"><i class="fa-solid fa-money-bill-wave text-emerald-500 mr-1.5"></i> Tiền mặt (COD)</h3>
                            <ul class="text-[11px] md:text-xs text-slate-500 space-y-2 leading-relaxed">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> Trả tiền trực tiếp khi nhận hàng</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> Phù hợp với mọi khách hàng</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> An toàn, tiện lợi</li>
                            </ul>
                        </div>

                        <div class="border border-slate-200 rounded-2xl p-5 hover:border-blue-500 hover:shadow-md transition-all cursor-pointer group">
                            <h3 class="font-black text-slate-800 text-sm mb-3 group-hover:text-blue-600 transition-colors"><i class="fa-solid fa-building-columns text-blue-500 mr-1.5"></i> Chuyển khoản</h3>
                            <ul class="text-[11px] md:text-xs text-slate-500 space-y-2 leading-relaxed">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-blue-500"></i> Hỗ trợ quét mã QR NAPAS 247</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-blue-500"></i> Không mất phí giao dịch</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-blue-500"></i> Xác nhận đơn hàng tự động</li>
                            </ul>
                        </div>

                        <div class="border border-slate-200 rounded-2xl p-5 hover:border-indigo-500 hover:shadow-md transition-all cursor-pointer group">
                            <h3 class="font-black text-slate-800 text-sm mb-3 group-hover:text-indigo-600 transition-colors"><i class="fa-brands fa-cc-visa text-indigo-500 mr-1.5"></i> Thẻ Tín dụng / Ghi nợ</h3>
                            <ul class="text-[11px] md:text-xs text-slate-500 space-y-2 leading-relaxed">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-500"></i> Hỗ trợ Visa, MasterCard, JCB</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-500"></i> Thanh toán tức thời</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-500"></i> Bảo mật chuẩn PCI DSS</li>
                            </ul>
                        </div>

                        <div class="border border-slate-200 rounded-2xl p-5 hover:border-pink-500 hover:shadow-md transition-all cursor-pointer group">
                            <h3 class="font-black text-slate-800 text-sm mb-3 group-hover:text-pink-600 transition-colors"><i class="fa-solid fa-wallet text-pink-500 mr-1.5"></i> Ví Điện tử</h3>
                            <ul class="text-[11px] md:text-xs text-slate-500 space-y-2 leading-relaxed">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-pink-500"></i> MoMo, ZaloPay, VNPay</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-pink-500"></i> Thanh toán 1 chạm nhanh chóng</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-pink-500"></i> Nhận Cashback theo CTKM</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Phương thức vận chuyển -->
                <section id="shipping" class="bg-white rounded-3xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-8">
                        <div class="bg-blue-50 text-blue-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-truck-fast text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Phương thức Vận chuyển</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Shipping & Delivery</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row gap-4 p-5 bg-slate-50 rounded-2xl border border-slate-200">
                            <div class="flex-shrink-0 w-12 h-12 bg-white shadow-sm rounded-xl flex items-center justify-center text-2xl text-blue-600">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <div class="flex-grow">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-black text-slate-800 text-sm">Giao Hàng Tiêu Chuẩn (Standard)</h3>
                                    <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2.5 py-1 rounded-md">3-5 Ngày</span>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed mb-2">Giao hàng trên toàn quốc. Thích hợp cho đơn hàng lẻ, không yêu cầu gấp.</p>
                                <div class="text-[11px] font-semibold text-slate-700 bg-white px-3 py-1.5 rounded border border-slate-100 inline-block">Phí: 15,000đ <span class="text-emerald-600 ml-2">(Miễn phí đơn từ 100K)</span></div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 p-5 bg-emerald-50 rounded-2xl border border-emerald-200">
                            <div class="flex-shrink-0 w-12 h-12 bg-white shadow-sm rounded-xl flex items-center justify-center text-2xl text-emerald-600">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div class="flex-grow">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-black text-slate-800 text-sm">Giao Hàng Nhanh (Express)</h3>
                                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md">1-2 Ngày</span>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed mb-2">Áp dụng nội thành TP.HCM và Hà Nội. Giao ngay trong hôm sau.</p>
                                <div class="text-[11px] font-semibold text-slate-700 bg-white px-3 py-1.5 rounded border border-emerald-100 inline-block">Phí: 25,000đ <span class="text-emerald-600 ml-2">(Miễn phí đơn từ 200K)</span></div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 p-5 bg-orange-50 rounded-2xl border border-orange-200">
                            <div class="flex-shrink-0 w-12 h-12 bg-white shadow-sm rounded-xl flex items-center justify-center text-2xl text-orange-600">
                                <i class="fa-solid fa-motorcycle"></i>
                            </div>
                            <div class="flex-grow">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-black text-slate-800 text-sm">Hỏa Tốc Tức Thì (Same Day)</h3>
                                    <span class="text-xs font-bold bg-orange-100 text-orange-700 px-2.5 py-1 rounded-md">2-4 Giờ</span>
                                </div>
                                <p class="text-xs text-slate-500 leading-relaxed mb-2">Chỉ áp dụng với các quận nội thành trung tâm. Bắt buộc đặt hàng trước 11:00 AM.</p>
                                <div class="text-[11px] font-semibold text-slate-700 bg-white px-3 py-1.5 rounded border border-orange-100 inline-block">Phí: 50,000đ <span class="text-red-500 ml-2">(Không áp dụng Freeship)</span></div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Mã khuyến mãi & Voucher -->
                <section id="voucher" class="bg-white rounded-3xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-8">
                        <div class="bg-pink-50 text-pink-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-gift text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Voucher & Khuyến Mãi</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Coupons and deals</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-pink-50/50 p-6 rounded-2xl border border-pink-100">
                            <h3 class="font-black text-pink-900 text-sm mb-3">Làm sao để nhận Mã giảm giá?</h3>
                            <ul class="text-xs text-pink-800 space-y-2.5 leading-relaxed">
                                <li><i class="fa-regular fa-envelope mr-1.5"></i> Đăng ký Email Newsletter</li>
                                <li><i class="fa-solid fa-champagne-glasses mr-1.5"></i> Theo dõi sự kiện Lễ, Tết siêu Sale</li>
                                <li><i class="fa-solid fa-crown mr-1.5"></i> Thăng hạng thành viên VIP</li>
                                <li><i class="fa-brands fa-facebook mr-1.5"></i> Tham gia Minigame trên Fanpage</li>
                            </ul>
                        </div>

                        <div class="bg-purple-50/50 p-6 rounded-2xl border border-purple-100">
                            <h3 class="font-black text-purple-900 text-sm mb-3">Cách áp dụng tại Checkout</h3>
                            <ol class="text-xs text-purple-800 space-y-2.5 leading-relaxed list-decimal list-inside font-medium">
                                <li>Tại trang Thanh toán (Checkout)</li>
                                <li>Tìm ô nhập "Mã khuyến mãi" (Coupon)</li>
                                <li>Gõ chính xác mã bạn có</li>
                                <li>Nhấp "Áp Dụng" (Apply)</li>
                                <li>Tổng tiền sẽ tự động giảm trừ ngay lập tức</li>
                            </ol>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Sidebar: FAQ & Tips -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Tips -->
                <div class="bg-white rounded-3xl shadow-sm p-6 border border-slate-100 sticky top-24">
                    <h3 class="font-black text-slate-900 text-base mb-6 border-b border-slate-100 pb-4 uppercase tracking-tight">
                        <i class="fa-solid fa-lightbulb text-amber-500 mr-2"></i> Mẹo Hay Mua Sắm
                    </h3>
                    
                    <ul class="space-y-4 text-xs font-medium text-slate-600">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-boxes-stacked text-[10px]"></i></div>
                            <span class="leading-relaxed">Sản phẩm dạng thùng luôn có <strong class="text-orange-600">mức giá sỉ tốt hơn</strong> so với mua lẻ từng lon/chai.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-calendar-days text-[10px]"></i></div>
                            <span class="leading-relaxed">Đặt hàng vào <strong class="text-blue-600">Thứ 2 & Thứ 3</strong> hàng tuần để nhận được nhiều slot giao hàng nhất.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-recycle text-[10px]"></i></div>
                            <span class="leading-relaxed">Bảo quản kỹ vỏ bình lớn 19L-20L để được <strong class="text-emerald-600">hoàn trả 100%</strong> phí cọc 50K.</span>
                        </li>
                    </ul>

                    <div class="mt-8">
                        <h3 class="font-black text-slate-900 text-base mb-6 border-b border-slate-100 pb-4 uppercase tracking-tight">
                            <i class="fa-solid fa-circle-question text-indigo-500 mr-2"></i> Hỏi Đáp (FAQ)
                        </h3>
                        <div class="space-y-4 text-xs" x-data="{ active: null }">
                            <div class="border border-slate-100 rounded-xl overflow-hidden">
                                <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-3 font-bold text-slate-800 hover:bg-slate-50">
                                    <span>Hủy đơn hàng được không?</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="active === 1 ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="active === 1" class="p-3 bg-slate-50 text-slate-500 border-t border-slate-100">
                                    Hoàn toàn được nếu đơn hàng chưa trong trạng thái Vận chuyển. Hãy liên hệ bộ phận CSKH ngay lập tức.
                                </div>
                            </div>

                            <div class="border border-slate-100 rounded-xl overflow-hidden">
                                <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-3 font-bold text-slate-800 hover:bg-slate-50">
                                    <span>Bắt buộc tạo tài khoản?</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="active === 2 ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="active === 2" class="p-3 bg-slate-50 text-slate-500 border-t border-slate-100">
                                    Không, bạn hoàn toàn có thể mua hàng dưới dạng khách vãng lai (Guest Checkout).
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl p-5 text-white text-center shadow-md">
                        <h4 class="font-black text-sm mb-1">Cần hỗ trợ trực tiếp?</h4>
                        <p class="text-[11px] text-white/80 mb-3">Đội ngũ luôn sẵn sàng hỗ trợ 24/7</p>
                        <a href="tel:18001111" class="inline-block bg-white text-orange-600 font-bold px-4 py-2 rounded-lg text-xs hover:bg-orange-50 transition-colors">
                            <i class="fa-solid fa-phone-volume mr-1"></i> Gọi ngay 1800 1111
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call To Action -->
        <div class="bg-gradient-to-r from-orange-600 to-amber-600 rounded-[2rem] p-10 text-white text-center shadow-xl relative overflow-hidden">
            <h2 class="text-3xl font-black mb-4 uppercase tracking-tight">Sẵn Sàng Trải Nghiệm Mua Sắm?</h2>
            <p class="mb-8 text-orange-100 max-w-2xl mx-auto text-sm leading-relaxed">Khám phá hàng ngàn sản phẩm đồ uống đa dạng với chất lượng đỉnh cao và mức giá sỉ ưu đãi nhất ngay hôm nay.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('site.shop') }}" class="bg-white text-orange-600 hover:bg-orange-50 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-basket-shopping"></i> Tới Trang Cửa Hàng
                </a>
                <a href="{{ route('site.contact') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-headset"></i> Liên Hệ Nhận Tư Vấn
                </a>
            </div>
        </div>
    </div>
</x-layout-site>
