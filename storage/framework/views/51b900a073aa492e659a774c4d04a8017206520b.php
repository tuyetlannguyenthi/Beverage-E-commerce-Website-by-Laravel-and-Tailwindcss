<footer class="bg-gray-900 text-gray-300 pt-12">

    <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 px-6 pb-10">

        <!-- Logo + giới thiệu -->
        <div class="pe-4 lg:pe-8">
            <a href="/" class="inline-block mb-4">
                <h2 class="text-3xl font-black text-white tracking-widest uppercase mb-1">
                    LAN<span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-cyan-400">SHOP</span>
                </h2>
                <div class="w-12 h-1 bg-gradient-to-r from-green-400 to-cyan-400 rounded-full"></div>
            </a>

            <p class="text-sm text-gray-400 leading-relaxed mt-4">
                Nước ép tươi, nước có ga và nước khoáng – giải khát nhanh, tốt cho sức khỏe mỗi ngày.
            </p>
        </div>

        <!-- Menu -->
        <div>
            <h3 class="text-white font-semibold mb-4">Danh mục</h3>
            <ul class="space-y-2">
                <li><a href="/" class="hover:text-white">Trang chủ</a></li>
                <li><a href="/san-pham" class="hover:text-white">Sản phẩm</a></li>
                <li><a href="/khuyen-mai" class="hover:text-white">Khuyến mãi</a></li>
                <li><a href="/lien-he" class="hover:text-white">Liên hệ</a></li>
            </ul>
        </div>

        <!-- Liên hệ -->
        <div>
            <h3 class="text-white font-semibold mb-4">Liên hệ</h3>
            <p>📍 TP.HCM</p>
            <p>📞 0909 999 999</p>
            <p>✉ lanSHOP@gmail.com</p>
        </div>

        <!-- Form đăng ký -->
        <div>
            <h3 class="text-white font-semibold mb-4">Nhận ưu đãi</h3>

            <p class="text-sm text-gray-400 mb-4">
                Đăng ký để nhận mã giảm giá & tin khuyến mãi mới nhất.
            </p>

            <form id="subscribe-form" class="flex flex-col space-y-3">
                <?php echo csrf_field(); ?>
                <input type="email" id="subscriber-email" name="email" placeholder="Nhập email của bạn" required
                    class="px-4 py-2 rounded bg-gray-800 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-400" />

                <button type="submit" id="subscribe-btn"
                    class="bg-gradient-to-r from-green-400 to-cyan-400 text-black font-semibold py-2 rounded hover:opacity-90 transition">
                    Đăng ký ngay
                </button>
                <div id="subscribe-message" class="text-xs p-2 rounded hidden"></div>
            </form>

        </div>

    </div>

    </div>

    <!-- LanShop AI Chatbot Widget - Enhanced Professional Version -->
    <div id="chatbot-widget" class="fixed bottom-6 right-6 z-[999] font-sans">
        <!-- Floating Action Button -->
        <button id="chatbot-btn" type="button" aria-label="Mở chat tư vấn AI"
            class="group relative flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 via-teal-500 to-emerald-500 text-white shadow-2xl shadow-cyan-300/50 transition-all duration-300 hover:scale-110 hover:shadow-xl hover:shadow-cyan-400/60 hover:rotate-6">
            <!-- Online Pulse Indicator -->
            <span class="absolute -top-1 -right-1 flex h-5 w-5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                <span class="relative inline-flex h-5 w-5 rounded-full bg-emerald-400 ring-2 ring-white shadow-lg"></span>
            </span>
            <!-- Icon -->
            <svg class="h-8 w-8 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <!-- Tooltip -->
            <span class="absolute bottom-full right-0 mb-2 hidden group-hover:block whitespace-nowrap rounded-lg bg-slate-900 px-3 py-1.5 text-xs text-white shadow-xl">
                💬 Chat với AI tư vấn
            </span>
        </button>

        <!-- Chat Window -->
        <div id="chatbot-window"
            class="absolute bottom-20 right-0 hidden w-[360px] flex-col overflow-hidden rounded-3xl border border-cyan-100/80 bg-white opacity-0 shadow-2xl shadow-cyan-200/40 transition-all duration-300 translate-y-4 sm:w-[400px] backdrop-blur-xl">
            
            <!-- Header with Gradient -->
            <div class="relative overflow-hidden bg-gradient-to-br from-cyan-500 via-teal-500 to-emerald-500 px-5 py-4 text-white">
                <!-- Decorative Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 h-32 w-32 rounded-full bg-white -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 h-24 w-24 rounded-full bg-white translate-y-1/2 -translate-x-1/2"></div>
                </div>
                
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <!-- AI Avatar with Animation -->
                        <div class="relative flex h-11 w-11 items-center justify-center rounded-full bg-white/25 text-xl backdrop-blur-sm ring-2 ring-white/30 shadow-lg">
                            <span class="animate-pulse">💧</span>
                            <span class="absolute -bottom-0.5 -right-0.5 flex h-3.5 w-3.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                                <span class="relative inline-flex h-3.5 w-3.5 rounded-full bg-emerald-400 ring-1 ring-white"></span>
                            </span>
                        </div>
                        
                        <div>
                            <h3 class="text-base font-black tracking-tight">LanShop AI Assistant</h3>
                            <div class="flex items-center gap-2 text-[11px] text-white/90">
                                <span class="flex items-center gap-1">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                                    <span class="font-semibold">Trực tuyến 24/7</span>
                                </span>
                                <span class="opacity-75">·</span>
                                <span class="opacity-90">RAG + SQL</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Close Button -->
                    <button id="chatbot-close" type="button" 
                        class="rounded-xl p-1.5 transition hover:bg-white/20 hover:rotate-90 duration-300" 
                        aria-label="Đóng chat">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Messages Container with Enhanced Design -->
            <div id="chatbot-messages" 
                class="flex h-[400px] flex-col space-y-3.5 overflow-y-auto bg-gradient-to-b from-slate-50 via-cyan-50/30 to-teal-50/20 p-4 scroll-smooth"
                style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
                
                <!-- Welcome Message with Calorie Info -->
                <div class="flex items-start gap-2.5 max-w-[95%]">
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-teal-500 text-base text-white shadow-md">💧</div>
                    <div class="rounded-2xl rounded-tl-sm bg-white p-3.5 text-sm leading-relaxed text-slate-700 shadow-md ring-1 ring-slate-100">
                        <p class="mb-2">Chào bạn! Em là <strong class="text-cyan-600">LanShop AI Assistant</strong> 💧</p>
                        <p class="mb-3">Em có thể tư vấn về:</p>
                        <ul class="space-y-1.5 text-xs">
                            <li class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-cyan-100 text-cyan-600">💰</span>
                                <span><strong>Giá & dung tích</strong> sản phẩm</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">🥗</span>
                                <span><strong>Lọc theo calo</strong> cho người giảm cân</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-amber-100 text-amber-600">📦</span>
                                <span><strong>Chính sách</strong> đổi trả & vận chuyển</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-purple-100 text-purple-600">🔍</span>
                                <span><strong>Tra cứu đơn</strong> (#mã đơn hàng)</span>
                            </li>
                        </ul>
                        <div class="mt-3 rounded-lg bg-gradient-to-r from-emerald-50 to-teal-50 p-2 border border-emerald-100">
                            <p class="text-xs font-semibold text-emerald-700 mb-1">💡 Phân loại calo dinh dưỡng:</p>
                            <div class="space-y-0.5 text-[10px] text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span><strong>&lt; 50 kcal</strong> → Giảm cân cấp tốc</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block h-2 w-2 rounded-full bg-amber-500"></span>
                                    <span><strong>50-150 kcal</strong> → Giảm cân an toàn</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block h-2 w-2 rounded-full bg-rose-500"></span>
                                    <span><strong>&gt; 150 kcal</strong> → Năng lượng cao</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Area with Enhanced Styling -->
            <div class="border-t border-slate-200 bg-white/95 backdrop-blur-sm p-4">
                <!-- Quick Action Chips -->
                <div class="mb-2.5 flex flex-wrap gap-1.5">
                    <button type="button" onclick="document.getElementById('chatbot-input').value='Cho tôi xem sản phẩm dưới 50 calo'; document.getElementById('chatbot-form').dispatchEvent(new Event('submit'));" 
                        class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-semibold text-emerald-700 transition hover:bg-emerald-200">
                        🟢 &lt; 50 calo
                    </button>
                    <button type="button" onclick="document.getElementById('chatbot-input').value='Tìm nước uống giảm cân dưới 150 calo'; document.getElementById('chatbot-form').dispatchEvent(new Event('submit'));" 
                        class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-semibold text-amber-700 transition hover:bg-amber-200">
                        🟡 &lt; 150 calo
                    </button>
                    <button type="button" onclick="document.getElementById('chatbot-input').value='Chính sách đổi trả như thế nào?'; document.getElementById('chatbot-form').dispatchEvent(new Event('submit'));" 
                        class="rounded-full bg-purple-100 px-2.5 py-1 text-[10px] font-semibold text-purple-700 transition hover:bg-purple-200">
                        📦 Chính sách
                    </button>
                </div>
                
                <!-- Input Form -->
                <form id="chatbot-form" class="flex items-center gap-2">
                    <input type="text" id="chatbot-input" 
                        placeholder="Hỏi về giá, calo, chính sách..." 
                        autocomplete="off"
                        class="flex-1 rounded-full border-2 border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-cyan-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-cyan-100 transition-all" />
                    
                    <button type="submit" id="chatbot-send"
                        class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 text-white shadow-lg shadow-cyan-300/40 transition-all hover:from-cyan-600 hover:to-teal-600 hover:shadow-xl hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
                        <svg class="ml-0.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                        </svg>
                    </button>
                </form>
                
                <!-- Powered By -->
                <div class="mt-2 text-center text-[10px] text-slate-400">
                    Powered by <strong class="text-cyan-600">Gemini AI</strong> · RAG Architecture
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Scrollbar Styles -->
    <style>
        #chatbot-messages::-webkit-scrollbar {
            width: 6px;
        }
        #chatbot-messages::-webkit-scrollbar-track {
            background: transparent;
        }
        #chatbot-messages::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        #chatbot-messages::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .chat-msg-bot, .chat-msg-user {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script src="<?php echo e(asset('js/chatbot-widget.js')); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.LanShopChatbot) {
                LanShopChatbot.init({
                    apiUrl: '<?php echo e(route('site.chat')); ?>',
                    csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                });
            }

            // Newsletter AJAX Submission
            const subscribeForm = document.getElementById('subscribe-form');
            const subscribeEmail = document.getElementById('subscriber-email');
            const subscribeMessage = document.getElementById('subscribe-message');
            const subscribeBtn = document.getElementById('subscribe-btn');

            if (subscribeForm) {
                subscribeForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    subscribeBtn.disabled = true;
                    subscribeBtn.innerText = 'Đang xử lý...';

                    subscribeMessage.classList.add('hidden');
                    subscribeMessage.className = 'text-xs p-2 rounded mt-2';

                    fetch('<?php echo e(route("site.subscribe")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            email: subscribeEmail.value
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        subscribeMessage.innerText = data.message;
                        subscribeMessage.classList.remove('hidden');

                        if (data.success) {
                            subscribeMessage.classList.add('bg-green-900', 'text-green-200');
                            subscribeEmail.value = '';
                        } else {
                            subscribeMessage.classList.add('bg-red-900', 'text-red-200');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        subscribeMessage.innerText = 'Có lỗi hệ thống xảy ra. Vui lòng thử lại sau.';
                        subscribeMessage.classList.remove('hidden');
                        subscribeMessage.classList.add('bg-red-900', 'text-red-200');
                    })
                    .finally(() => {
                        subscribeBtn.disabled = false;
                        subscribeBtn.innerText = 'Đăng ký ngay';
                    });
                });
            }
        });
    </script>

</footer><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/footer.blade.php ENDPATH**/ ?>