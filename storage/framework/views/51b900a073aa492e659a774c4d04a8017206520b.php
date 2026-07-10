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

            <form class="flex flex-col space-y-3">
                <input type="email" placeholder="Nhập email của bạn"
                    class="px-4 py-2 rounded bg-gray-800 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-400" />

                <button type="submit"
                    class="bg-gradient-to-r from-green-400 to-cyan-400 text-black font-semibold py-2 rounded hover:opacity-90 transition">
                    Đăng ký ngay
                </button>
            </form>

        </div>

    </div>

    </div>

    <!-- Chatbot Widget -->
    <div id="chatbot-widget" class="fixed bottom-6 right-6 z-[999] font-sans">
        <!-- Chat Button -->
        <button id="chatbot-btn"
            class="w-14 h-14 bg-gradient-to-r from-green-400 to-cyan-500 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-cyan-500/50 hover:scale-110 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </button>

        <!-- Chat Window -->
        <div id="chatbot-window"
            class="hidden absolute bottom-20 right-0 w-80 md:w-96 bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 flex-col opacity-0 transform translate-y-4 transition-all duration-300">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-400 to-cyan-500 p-4 flex justify-between items-center text-white">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-xl">💧</div>
                    <div>
                        <h3 class="font-bold text-sm">Hydra-Expert</h3>
                        <p class="text-[10px] text-white/80">Trợ lý sức khỏe đồ uống</p>
                    </div>
                </div>
                <button id="chatbot-close" class="text-white hover:text-gray-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Messages Area -->
            <div id="chatbot-messages" class="h-80 overflow-y-auto p-4 space-y-4 bg-gray-50 flex flex-col">
                <!-- Bot message -->
                <div class="flex items-start space-x-2 max-w-[85%]">
                    <div
                        class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center text-sm shadow-sm flex-shrink-0">
                        💧</div>
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-700">
                        Chào bạn! Mình là Hydra-Expert. Mùa này trời dễ oi bức, bạn đang cần bù nước hay tìm thức uống
                        thư giãn nào? Hãy chia sẻ tình trạng của bạn nhé!
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-3 border-t border-gray-100 bg-white">
                <form id="chatbot-form" class="flex items-center space-x-2">
                    <input type="text" id="chatbot-input" placeholder="Bạn cảm thấy thế nào..." autocomplete="off"
                        class="flex-1 bg-gray-50 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-cyan-400 text-gray-800" />
                    <button type="submit"
                        class="w-10 h-10 rounded-full bg-cyan-500 text-white flex items-center justify-center hover:bg-cyan-600 transition flex-shrink-0 disabled:opacity-50"
                        id="chatbot-send">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('chatbot-btn');
            const win = document.getElementById('chatbot-window');
            const closeBtn = document.getElementById('chatbot-close');
            const form = document.getElementById('chatbot-form');
            const input = document.getElementById('chatbot-input');
            const messages = document.getElementById('chatbot-messages');
            const submitBtn = document.getElementById('chatbot-send');

            // Toggle window
            function toggleChat() {
                if (win.classList.contains('hidden')) {
                    win.classList.remove('hidden');
                    setTimeout(() => {
                        win.classList.remove('opacity-0', 'translate-y-4');
                        win.classList.add('opacity-100', 'translate-y-0');
                        input.focus();
                    }, 10);
                } else {
                    win.classList.remove('opacity-100', 'translate-y-0');
                    win.classList.add('opacity-0', 'translate-y-4');
                    setTimeout(() => {
                        win.classList.add('hidden');
                    }, 300);
                }
            }

            btn.addEventListener('click', toggleChat);
            closeBtn.addEventListener('click', toggleChat);

            // Parse Markdown basic (bold, list)
            function parseMarkdown(text) {
                let parsed = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                parsed = parsed.replace(/\*(.*?)\*/g, '<em>$1</em>');
                parsed = parsed.replace(/^- (.*)$/gm, '<li class="ml-4 list-disc">$1</li>');
                parsed = parsed.replace(/(<li.*<\/li>)/s, '<ul class="my-2">$1</ul>');
                parsed = parsed.replace(/\n/g, '<br>');
                return parsed;
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const msg = input.value.trim();
                if (!msg) return;

                // Add User Message
                const userHtml = `
            <div class="flex items-start justify-end space-x-2 max-w-[85%] self-end">
                <div class="bg-gradient-to-r from-green-400 to-cyan-500 p-3 rounded-2xl rounded-tr-none shadow-sm text-sm text-white">
                    ${msg}
                </div>
            </div>
        `;
                messages.insertAdjacentHTML('beforeend', userHtml);
                input.value = '';
                messages.scrollTop = messages.scrollHeight;

                // Loading state
                submitBtn.disabled = true;
                const typingHtml = `
            <div id="typing-indicator" class="flex items-start space-x-2 max-w-[85%]">
                <div class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center text-sm shadow-sm flex-shrink-0">💧</div>
                <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm flex space-x-1 items-center">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        `;
                messages.insertAdjacentHTML('beforeend', typingHtml);
                messages.scrollTop = messages.scrollHeight;

                // Get CSRF Token
                const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

                // API Call
                fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: msg })
                })
                    .then(response => response.json())
                    .then(data => {
                        const indicator = document.getElementById('typing-indicator');
                        if (indicator) indicator.remove();
                        submitBtn.disabled = false;

                        if (data.reply) {
                            const formattedHtml = parseMarkdown(data.reply);
                            const botHtml = `
                    <div class="flex items-start space-x-2 max-w-[85%]">
                        <div class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center text-sm shadow-sm flex-shrink-0">💧</div>
                        <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-700 leading-relaxed">
                            ${formattedHtml}
                        </div>
                    </div>
                `;
                            messages.insertAdjacentHTML('beforeend', botHtml);
                        } else {
                            throw new Error("Invalid response");
                        }
                        messages.scrollTop = messages.scrollHeight;
                    })
                    .catch(error => {
                        const indicator = document.getElementById('typing-indicator');
                        if (indicator) indicator.remove();
                        submitBtn.disabled = false;

                        const errorHtml = `
                <div class="flex items-start space-x-2 max-w-[85%]">
                    <div class="bg-red-50 p-3 rounded-2xl rounded-tl-none border border-red-100 text-sm text-red-600">
                        Xin lỗi, hiện tại mình đang bận pha chế. Bạn đợi xíu và thử lại nhé!
                    </div>
                </div>
            `;
                        messages.insertAdjacentHTML('beforeend', errorHtml);
                        messages.scrollTop = messages.scrollHeight;
                    });
            });
        });
    </script>

</footer><?php /**PATH D:\Ổ Đĩa D\NguyenThiTuyetLan\nguyenthituyetlan_CDTT\resources\views/frontend/footer.blade.php ENDPATH**/ ?>