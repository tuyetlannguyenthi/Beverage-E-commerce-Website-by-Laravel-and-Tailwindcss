<x-layout-site>
    <x-slot:title>Chính sách Bảo mật - Beverage Shop</x-slot:title>
    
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
            background: linear-gradient(135deg, #0f172a 0%, #047857 100%);
        }
    </style>

    <!-- Hero Section -->
    <div class="policy-header text-white py-20 px-6 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute -top-[30%] -left-[10%] w-[50%] h-[80%] rounded-full bg-emerald-900/20 blur-[120px]"></div>
            <div class="absolute -bottom-[20%] -right-[10%] w-[45%] h-[70%] rounded-full bg-slate-900/30 blur-[100px]"></div>
        </div>
        <div class="max-w-6xl mx-auto relative z-10 text-center md:text-left">
            <span class="text-xs uppercase tracking-[0.3em] text-emerald-300 font-bold mb-3 block">An toàn & Tin cậy</span>
            <h1 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">CHÍNH SÁCH BẢO MẬT</h1>
            <p class="text-base md:text-lg text-slate-300 max-w-2xl leading-relaxed">Bảo vệ thông tin cá nhân của bạn là ưu tiên hàng đầu của chúng tôi. Chúng tôi cam kết tuân thủ các tiêu chuẩn bảo mật quốc tế cao nhất.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-16">
        <!-- Trust Badges -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-emerald-600 transition-all hover:shadow-md">
                <div class="w-16 h-16 mx-auto mb-4 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base mb-2">SSL 256-bit Encryption</h3>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Tất cả giao dịch được mã hóa an toàn</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-blue-600 transition-all hover:shadow-md">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base mb-2">PCI DSS Compliant</h3>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Tuân thủ tiêu chuẩn thanh toán</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center border-t-4 border-indigo-600 transition-all hover:shadow-md">
                <div class="w-16 h-16 mx-auto mb-4 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-user-lock"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base mb-2">GDPR Compliant</h3>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Bảo vệ dữ liệu cá nhân toàn cầu</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            <!-- Details Sections -->
            <div class="lg:col-span-2 space-y-8">
                <!-- 1. Thông tin chúng tôi thu thập -->
                <section id="section-1" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-emerald-50 text-emerald-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-list-check text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">1. Thông tin Chúng tôi Thu thập</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Data we collect</p>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm md:text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-emerald-500 rounded"></span> Thông tin Cá nhân
                            </h3>
                            <ul class="text-xs md:text-sm text-slate-500 space-y-2 leading-relaxed pl-3.5">
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Tên, email, số điện thoại liên lạc</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Địa chỉ giao hàng và địa chỉ xuất hóa đơn</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Ngày sinh (tùy chọn phục vụ sinh nhật)</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Lịch sử mua hàng và preferences sở thích nước uống</li>
                            </ul>
                        </div>

                        <div class="pt-6 border-t border-slate-100">
                            <h3 class="font-bold text-slate-800 text-sm md:text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-emerald-500 rounded"></span> Thông tin Thanh toán
                            </h3>
                            <ul class="text-xs md:text-sm text-slate-500 space-y-2 leading-relaxed pl-3.5">
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Số thẻ tín dụng/ghi nợ (được token hóa và mã hóa)</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Thông tin ví điện tử liên kết</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-shield-virus text-amber-500"></i> <strong>Chúng tôi KHÔNG lưu trữ số PIN hoặc mã bảo mật CVV/CVC</strong></li>
                            </ul>
                        </div>

                        <div class="pt-6 border-t border-slate-100">
                            <h3 class="font-bold text-slate-800 text-sm md:text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-emerald-500 rounded"></span> Thông tin Tự động
                            </h3>
                            <ul class="text-xs md:text-sm text-slate-500 space-y-2 leading-relaxed pl-3.5">
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Loại trình duyệt, phiên bản và hệ điều hành sử dụng</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Địa chỉ IP và cấu hình cookies hệ thống</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Kích thước màn hình và vị trí tương đối địa lý</li>
                                <li class="flex items-center gap-2"><i class="fa-regular fa-circle-dot text-emerald-500 text-xs"></i> Thông tin hành vi từ Google Analytics (đã được ẩn danh hóa)</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- 2. Cách chúng tôi sử dụng thông tin -->
                <section id="section-2" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-blue-50 text-blue-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-arrows-to-eye text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">2. Cách Chúng tôi Sử dụng Thông tin</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">How we use data</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-emerald-50/50 p-6 rounded-2xl border border-emerald-100">
                            <h3 class="font-bold text-emerald-900 text-sm mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> Chúng tôi sử dụng để:
                            </h3>
                            <ul class="text-xs md:text-sm text-emerald-800 space-y-2 leading-relaxed">
                                <li>• Xử lý và hoàn tất đơn hàng, thanh toán</li>
                                <li>• Gửi xác nhận và cập nhật hành trình giao nước</li>
                                <li>• Gửi ưu đãi đặc quyền (nếu được sự đồng ý)</li>
                                <li>• Tối ưu trải nghiệm sử dụng trên website</li>
                                <li>• Hệ thống phòng ngừa gian lận & bảo mật tài khoản</li>
                                <li>• Đáp ứng các nghĩa vụ pháp lý hiện hành</li>
                            </ul>
                        </div>

                        <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100">
                            <h3 class="font-bold text-red-900 text-sm mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-circle-xmark text-red-600"></i> Chúng tôi cam kết KHÔNG:
                            </h3>
                            <ul class="text-xs md:text-sm text-red-800 space-y-2 leading-relaxed">
                                <li>• Bán hay chuyển giao dữ liệu cho bên thứ ba</li>
                                <li>• Chia sẻ thông tin không phục vụ vận hành</li>
                                <li>• Gửi email rác (spam) không rõ nguồn gốc</li>
                                <li>• Theo dõi hành vi riêng tư ngoài phạm vi web</li>
                                <li>• Thu thập thông tin vượt mức cần thiết</li>
                                <li>• Lưu trữ mật khẩu dạng thô (Plain Text)</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- 3. Bảo vệ dữ liệu -->
                <section id="section-3" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-purple-50 text-purple-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-key text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">3. Cách Chúng tôi Bảo vệ Dữ liệu</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Security measures</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Mã hóa SSL/TLS</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Mọi thông tin truyền tải qua HTTPS đều sử dụng mã hóa SSL 256-bit chuẩn ngân hàng.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-fingerprint"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Bcrypt Hashing</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Mật khẩu được băm (hashing) bằng thuật toán Bcrypt kèm salt ngẫu nhiên vô cùng bảo mật.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-border-top-left"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Tường lửa (Firewall & IDS)</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Hệ thống máy chủ được bảo vệ bởi tường lửa đa tầng và hệ thống phát hiện xâm nhập chủ động.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Kiểm soát Quyền hạn</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Chỉ nhân viên được phân quyền chuyên biệt mới có quyền truy xuất dữ liệu khách hàng.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-database"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Sao lưu Tự động</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Dữ liệu được sao lưu định kỳ hàng ngày, đảm bảo an toàn tuyệt đối trước mọi sự cố.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 p-4 hover:bg-slate-50 rounded-xl transition-all">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-magnifying-glass-shield"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm mb-1">Kiểm tra An ninh định kỳ</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">Đội ngũ kỹ thuật thực hiện kiểm thử xâm nhập (Penetration Test) thường niên.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. Cookies & Tracking -->
                <section id="section-4" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-amber-50 text-amber-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-cookie-bite text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">4. Cookies & Công nghệ Theo dõi</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Cookies policy</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-amber-50/50 border-l-4 border-amber-500 p-4 rounded-xl text-xs md:text-sm text-slate-700 leading-relaxed">
                            <strong>Cookies là gì?</strong> Là những file nhỏ được lưu trên thiết bị của bạn nhằm tối ưu hóa hiển thị, lưu giỏ hàng và duy trì đăng nhập ổn định.
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800 text-sm md:text-base mb-3">Các phân loại Cookies đang áp dụng:</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="p-4 border border-slate-100 rounded-xl hover:shadow-sm">
                                    <h4 class="font-bold text-slate-800 text-xs mb-1">🍪 Essential Cookies (Thiết yếu)</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">Duy trì phiên đăng nhập và các thao tác giỏ hàng của bạn.</p>
                                </div>
                                <div class="p-4 border border-slate-100 rounded-xl hover:shadow-sm">
                                    <h4 class="font-bold text-slate-800 text-xs mb-1">📈 Performance Cookies (Hiệu năng)</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">Giúp thống kê lượng truy cập ẩn danh để cải tiến tốc độ web.</p>
                                </div>
                                <div class="p-4 border border-slate-100 rounded-xl hover:shadow-sm">
                                    <h4 class="font-bold text-slate-800 text-xs mb-1">⚙️ Functional Cookies (Tính năng)</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">Ghi nhớ tùy chọn cá nhân hóa như bộ lọc tìm kiếm và ngôn ngữ.</p>
                                </div>
                                <div class="p-4 border border-slate-100 rounded-xl hover:shadow-sm">
                                    <h4 class="font-bold text-slate-800 text-xs mb-1">📣 Marketing Cookies (Tiếp thị)</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">Cung cấp các đề xuất quảng cáo phù hợp với thị hiếu mua sắm.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-blue-50/50 p-4 rounded-xl text-xs md:text-sm text-slate-600 leading-relaxed">
                            💡 Bạn hoàn toàn có thể vô hiệu hóa hoặc xóa bỏ Cookies thông qua phần cấu hình bảo mật trên Trình duyệt bất cứ lúc nào. Lưu ý rằng việc này có thể làm giảm trải nghiệm mua hàng tự động.
                        </div>
                    </div>
                </section>

                <!-- 5. Quyền của bạn -->
                <section id="section-5" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-indigo-50 text-indigo-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-scale-balanced text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">5. Quyền Của Bạn (GDPR & Luật Việt Nam)</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Your privacy rights</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">🔍 Quyền Tiếp Cận</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Yêu cầu nhận bản sao toàn bộ dữ liệu cá nhân chúng tôi đang lưu giữ.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">✏️ Quyền Hiệu Chỉnh</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Yêu cầu đính chính bất kỳ thông tin cá nhân sai lệch hoặc thiếu sót.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">🗑️ Quyền Xóa Bỏ</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Yêu cầu xóa sạch thông tin tài khoản và dữ liệu khỏi hệ thống của chúng tôi.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">📤 Quyền Di Chuyển</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Xuất dữ liệu cá nhân ra định dạng phổ biến như JSON/CSV để sử dụng.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">📵 Quyền Từ Chối</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Ngừng đồng ý nhận các tin nhắn, cuộc gọi và email quảng bá.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <h4 class="font-bold text-slate-800 text-sm mb-1">⚖️ Quyền Hạn Chế</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Yêu cầu tạm ngưng xử lý thông tin cá nhân trong khi giải quyết tranh chấp.</p>
                        </div>
                    </div>

                    <div class="mt-6 bg-emerald-50/50 border-l-4 border-emerald-500 p-4 rounded-xl text-xs md:text-sm text-slate-700 leading-relaxed">
                        📩 Để thực thi bất kỳ quyền nào ở trên, vui lòng liên hệ đến bộ phận quản lý quyền riêng tư qua email: <a href="mailto:privacy@beverage.vn" class="font-bold text-emerald-700 hover:underline">privacy@beverage.vn</a>. Yêu cầu của bạn sẽ được xác thực và xử lý miễn phí trong vòng tối đa 30 ngày làm việc.
                    </div>
                </section>

                <!-- 6. Cơ chế Khiếu nại -->
                <section id="section-6" class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100 scroll-mt-24">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="bg-red-50 text-red-600 rounded-xl p-3.5 shadow-sm">
                            <i class="fa-solid fa-headset text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight">6. Cơ chế Khiếu nại & Liên Hệ</h2>
                            <p class="text-xs text-slate-400 mt-0.5 font-bold uppercase tracking-wider">Contact & support</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed">Mọi phản ánh, tố cáo hay thắc mắc liên quan tới quy trình xử lý thông tin cá nhân trên nền tảng, quý khách vui lòng liên hệ trực tiếp:</p>
                        
                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 space-y-3">
                            <p class="font-bold text-slate-800 text-sm">👤 Viên Chủ trì Bảo mật Dữ liệu (DPO)</p>
                            <p class="text-xs md:text-sm text-slate-500 flex items-center gap-2"><i class="fa-solid fa-envelope text-slate-400"></i> Email: <a href="mailto:privacy@beverage.vn" class="text-emerald-600 hover:underline">privacy@beverage.vn</a></p>
                            <p class="text-xs md:text-sm text-slate-500 flex items-center gap-2"><i class="fa-solid fa-phone text-slate-400"></i> Hotline khẩn cấp: <span class="font-bold">1800 2222</span></p>
                        </div>

                        <p class="text-xs md:text-sm text-slate-400 italic">Quý khách cũng có quyền gửi đơn kiến nghị lên các cơ quan chức năng có thẩm quyền về an ninh mạng nếu phát hiện hành vi xâm phạm an toàn thông tin cá nhân từ Beverage Shop.</p>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Navigation Menu -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100 sticky top-24 space-y-6">
                    <h3 class="font-bold text-slate-800 text-base border-b pb-4"><i class="fa-solid fa-list-ol mr-1.5 text-emerald-600"></i> Mục Lục</h3>
                    
                    <nav class="space-y-2 text-xs md:text-sm font-semibold">
                        <a href="#section-1" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            1. Thông tin Thu thập
                        </a>
                        <a href="#section-2" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            2. Cách Sử dụng thông tin
                        </a>
                        <a href="#section-3" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            3. Biện pháp Bảo vệ dữ liệu
                        </a>
                        <a href="#section-4" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            4. Cookies & Theo dõi
                        </a>
                        <a href="#section-5" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            5. Quyền của Bạn
                        </a>
                        <a href="#section-6" class="block px-3 py-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 rounded-xl transition-all">
                            6. Cơ chế Khiếu nại
                        </a>
                    </nav>

                    <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                        <p class="text-xs text-emerald-900 mb-2 font-bold flex items-center gap-1.5"><i class="fa-solid fa-calendar-check"></i> Cập nhật mới nhất</p>
                        <p class="text-[11px] text-emerald-800 leading-relaxed">Chính sách được hiệu đính lần cuối vào <strong>Tháng 6 năm 2026</strong>. Các sửa đổi tiếp theo sẽ được cập nhật trực tiếp tại đây.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-site>
