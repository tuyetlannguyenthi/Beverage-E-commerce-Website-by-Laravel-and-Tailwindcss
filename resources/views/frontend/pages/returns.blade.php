<x-layout-site>
    <x-slot:title>Chính sách Đổi trả - Beverage Shop</x-slot:title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .policy-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0d9488 100%);
        }
    </style>

    <!-- Hero Section -->
    <div class="policy-header text-white py-20 px-6 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute -top-[30%] -left-[10%] w-[50%] h-[80%] rounded-full bg-blue-900/20 blur-[120px]"></div>
            <div class="absolute -bottom-[20%] -right-[10%] w-[45%] h-[70%] rounded-full bg-teal-900/10 blur-[100px]">
            </div>
        </div>
        <div class="max-w-6xl mx-auto relative z-10 text-center md:text-left">
            <span class="text-xs uppercase tracking-[0.3em] text-teal-300 font-bold mb-3 block">Hỗ trợ khách hàng</span>
            <h1 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">CHÍNH SÁCH ĐỔI TRẢ & HOÀN TIỀN</h1>
            <p class="text-base md:text-lg text-slate-200 max-w-2xl leading-relaxed">Chúng tôi cam kết 100% hài lòng
                khách hàng. Đặt cọc, đổi trả vỏ bình hoặc hoàn tiền được xử lý nhanh chóng, minh bạch.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-16">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <div
                class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-blue-600 transition-all hover:shadow-md">
                <div class="text-4xl font-extrabold text-blue-600 mb-2">30 Ngày</div>
                <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Đổi trả miễn phí</p>
            </div>
            <div
                class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-teal-600 transition-all hover:shadow-md">
                <div class="text-4xl font-extrabold text-teal-600 mb-2">100%</div>
                <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Hoàn tiền đầy đủ</p>
            </div>
            <div
                class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-purple-600 transition-all hover:shadow-md">
                <div class="text-4xl font-extrabold text-purple-600 mb-2">24 Giờ</div>
                <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Xử lý nhanh chóng</p>
            </div>
            <div
                class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-orange-600 transition-all hover:shadow-md">
                <div class="text-4xl font-extrabold text-orange-600 mb-2">0đ</div>
                <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Cọc vỏ bình hoàn trả</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <!-- Conditions Section -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Điều kiện Đổi trả -->
                <section class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-blue-50 text-blue-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-clipboard-check text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Điều kiện
                                Đổi trả</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Product
                                eligibility criteria</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <span
                                    class="flex items-center justify-center h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 font-bold text-sm">1</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Thời gian đổi trả</h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Bạn có <strong>30
                                        ngày</strong> kể từ ngày nhận hàng để yêu cầu đổi trả hoặc hoàn tiền, với điều
                                    kiện sản phẩm chưa được mở nắp hoặc sử dụng.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <span
                                    class="flex items-center justify-center h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 font-bold text-sm">2</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Tình trạng sản phẩm</h3>
                                <ul class="text-xs md:text-sm text-slate-500 space-y-2 leading-relaxed">
                                    <li class="flex items-center gap-2"><i
                                            class="fa-regular fa-circle-check text-emerald-500"></i> Sản phẩm nguyên
                                        vẹn, còn nguyên tem nhãn mác</li>
                                    <li class="flex items-center gap-2"><i
                                            class="fa-regular fa-circle-check text-emerald-500"></i> Không móp méo, nứt
                                        vỡ bao bì hoặc rò rỉ nước</li>
                                    <li class="flex items-center gap-2"><i
                                            class="fa-regular fa-circle-check text-emerald-500"></i> Phải đi kèm đầy đủ
                                        hóa đơn mua hàng gốc từ hệ thống</li>
                                </ul>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <span
                                    class="flex items-center justify-center h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 font-bold text-sm">3</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Chính sách đặt cọc và
                                    hoàn trả vỏ bình 20L</h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Đối với nước khoáng đóng
                                    bình lớn 19L-20L (Vĩnh Hảo, Lavie, Bidrico...), quý khách đặt cọc vỏ bình
                                    50,000đ/vỏ. Khi không còn nhu cầu sử dụng, quý khách có thể gửi trả vỏ bình tại các
                                    đại lý liên kết để nhận lại 100% tiền cọc vỏ bình.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Quy trình Đổi trả -->
                <section class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-purple-50 text-purple-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-arrows-spin text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Quy trình
                                Đổi trả</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Step-by-step
                                return process</p>
                        </div>
                    </div>

                    <div class="relative pl-6 border-l-2 border-slate-100 ml-4 space-y-8">
                        <!-- Step 1 -->
                        <div class="relative">
                            <div
                                class="absolute -left-10 mt-1 h-8 w-8 rounded-full bg-slate-950 text-white flex items-center justify-center text-xs font-black">
                                1</div>
                            <div class="flex-grow">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Bước 1: Đăng ký yêu cầu
                                </h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Gửi email đến <span
                                        class="font-semibold text-blue-600">support@beverage.vn</span> kèm mã đơn hàng
                                    và lý do đổi trả (chụp ảnh sản phẩm bị lỗi móp, hỏng nếu có).</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative">
                            <div
                                class="absolute -left-10 mt-1 h-8 w-8 rounded-full bg-slate-950 text-white flex items-center justify-center text-xs font-black">
                                2</div>
                            <div class="flex-grow">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Bước 2: Xác nhận từ hệ
                                    thống</h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Bộ phận CSKH kiểm tra và
                                    cấp mã RMA xác nhận đồng ý đổi trả trong vòng 24 giờ.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative">
                            <div
                                class="absolute -left-10 mt-1 h-8 w-8 rounded-full bg-slate-950 text-white flex items-center justify-center text-xs font-black">
                                3</div>
                            <div class="flex-grow">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Bước 3: Thu hồi sản phẩm
                                </h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Đại lý gần nhất sẽ cho nhân
                                    viên qua thu lại sản phẩm (và trả lại tiền đặt cọc vỏ bình nếu quý khách trả vỏ).
                                </p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="relative">
                            <div
                                class="absolute -left-10 mt-1 h-8 w-8 rounded-full bg-slate-950 text-white flex items-center justify-center text-xs font-black">
                                4</div>
                            <div class="flex-grow">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base mb-1">Bước 4: Hoàn tiền hoặc
                                    đổi sản phẩm mới</h3>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Hệ thống gửi sản phẩm thay
                                    thế mới hoặc tiến hành hoàn tiền qua tài khoản ngân hàng của quý khách trong vòng
                                    3-5 ngày làm việc.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Special Cases -->
                <section class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-orange-50 text-orange-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-circle-exclamation text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">Các
                                trường hợp đặc biệt</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Special
                                exceptions and edge cases</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-amber-50/50 border-l-4 border-amber-500 p-4 rounded-xl">
                            <h3 class="font-bold text-amber-900 text-sm mb-1">⚠️ Hàng hư hỏng do vận chuyển</h3>
                            <p class="text-xs text-amber-800 leading-relaxed">Hãy từ chối nhận hàng và chụp ảnh gửi ngay
                                cho chúng tôi qua Hotline 1800 1111 để được đổi thùng nước mới tức thì.</p>
                        </div>

                        <div class="bg-red-50/50 border-l-4 border-red-500 p-4 rounded-xl">
                            <h3 class="font-bold text-red-900 text-sm mb-1">❌ Sản phẩm mở nắp / Sử dụng dở dang</h3>
                            <p class="text-xs text-red-800 leading-relaxed">Chúng tôi không áp dụng chính sách đổi trả
                                hoàn tiền cho các loại chai/lon nước giải khát đã bị bóc nhãn, khui nắp trừ phi phát
                                hiện có dị vật bên trong từ khâu sản xuất.</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Contact -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100 space-y-4 sticky top-24">
                    <h3 class="font-bold text-slate-800 text-base mb-4"><i
                            class="fa-solid fa-headset mr-1.5 text-blue-600"></i> Hỗ trợ 24/7</h3>

                    <a href="mailto:support@beverage.vn"
                        class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition-all border border-transparent hover:border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800 uppercase tracking-wider">Hỗ trợ Email</p>
                            <p class="text-[11px] text-slate-400 font-medium">support@beverage.vn</p>
                        </div>
                    </a>

                    <a href="tel:18001111"
                        class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition-all border border-transparent hover:border-slate-100">
                        <div
                            class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tổng đài miễn phí</p>
                            <p class="text-[11px] text-slate-400 font-medium">1800 1111</p>
                        </div>
                    </a>

                    <a href="{{ route('site.contact') }}"
                        class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition-all border border-transparent hover:border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800 uppercase tracking-wider">Chat trực tiếp</p>
                            <p class="text-[11px] text-slate-400 font-medium">Liên hệ hỗ trợ ngay</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <section id="faq" class="bg-white rounded-2xl shadow-sm p-8 mb-16 border border-slate-100" x-data="{ open: 0 }">
            <h2 class="text-xl md:text-2xl font-black text-slate-900 mb-8 uppercase tracking-tight">❓ Câu hỏi thường gặp
                (FAQ)</h2>

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="border border-slate-100 rounded-xl overflow-hidden">
                    <button @click="open = open === 1 ? 0 : 1"
                        class="w-full flex items-center justify-between p-4 hover:bg-slate-50 transition-colors font-bold text-xs md:text-sm text-slate-700 text-left">
                        <span>Tiền cọc vỏ bình 19L-20L được hoàn trả như thế nào?</span>
                        <i class="fa-solid fa-chevron-down text-slate-400 transition-transform"
                            :class="{'rotate-180': open === 1}"></i>
                    </button>
                    <div x-show="open === 1"
                        class="bg-slate-50 px-4 py-4 border-t border-slate-100 text-xs md:text-sm text-slate-500 leading-relaxed">
                        Khi mua nước bình lớn lần đầu, quý khách cọc 50,000đ/vỏ. Khi ngưng sử dụng và mang trả lại vỏ
                        bình còn nguyên vẹn tại đại lý đã giao hàng, quý khách sẽ nhận lại đúng 50,000đ tiền cọc vỏ đó
                        mà không bị trừ bất kỳ chi phí nào.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="border border-slate-100 rounded-xl overflow-hidden">
                    <button @click="open = open === 2 ? 0 : 2"
                        class="w-full flex items-center justify-between p-4 hover:bg-slate-50 transition-colors font-bold text-xs md:text-sm text-slate-700 text-left">
                        <span>Thời gian nhận tiền hoàn khoản là bao lâu?</span>
                        <i class="fa-solid fa-chevron-down text-slate-400 transition-transform"
                            :class="{'rotate-180': open === 2}"></i>
                    </button>
                    <div x-show="open === 2"
                        class="bg-slate-50 px-4 py-4 border-t border-slate-100 text-xs md:text-sm text-slate-500 leading-relaxed">
                        Tiền hoàn khoản sẽ được hệ thống chuyển khoản lại tài khoản của quý khách trong vòng 3 đến 5
                        ngày làm việc sau khi đại lý hoàn tất việc thu hồi sản phẩm về kho.
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <div
            class="bg-gradient-to-r from-blue-900 to-teal-800 rounded-3xl p-10 text-white text-center shadow-xl relative overflow-hidden">
            <h2 class="text-2xl font-black mb-4 uppercase tracking-tight">Cần hỗ trợ đổi trả ngay?</h2>
            <p class="mb-8 text-slate-200 max-w-2xl mx-auto text-sm leading-relaxed">Đội ngũ CSKH và các đại lý khu vực
                của chúng tôi luôn sẵn sàng hỗ trợ thu hồi vỏ bình, đổi trả hàng hóa 24/7. Hãy liên hệ với chúng tôi qua
                các kênh trực tuyến.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="mailto:support@beverage.vn"
                    class="bg-white text-slate-950 hover:bg-slate-100 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all shadow-md">
                    📧 Gửi email yêu cầu
                </a>
                <a href="{{ route('site.contact') }}"
                    class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider transition-all">
                    💬 Chat hỗ trợ trực tiếp
                </a>
            </div>
        </div>
    </div>
</x-layout-site>