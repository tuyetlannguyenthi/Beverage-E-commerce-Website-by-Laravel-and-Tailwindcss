<x-layout-site>
    <x-slot:title>Tư vấn AI - LanShop Assistant</x-slot>

    <div class="min-h-[calc(100vh-80px)] bg-gradient-to-br from-cyan-50 via-teal-50/30 to-white py-8">
        <div class="container mx-auto max-w-3xl px-4">
            <div class="overflow-hidden rounded-3xl border border-cyan-100/80 bg-white shadow-xl shadow-cyan-100/40">
                <div class="flex items-center justify-between bg-gradient-to-r from-cyan-500 via-teal-500 to-emerald-500 px-6 py-4 text-white">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/20 text-xl">💧</div>
                        <div>
                            <h1 class="text-lg font-bold">LanShop AI Assistant</h1>
                            <p class="text-xs text-white/85">Tư vấn sản phẩm · Chính sách · Tra cứu đơn hàng</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider">Online</span>
                </div>

                <div id="chat-box" class="flex h-[520px] flex-col gap-3 overflow-y-auto bg-gradient-to-b from-slate-50 to-cyan-50/20 p-5">
                    <div class="flex items-start gap-2 max-w-[85%]">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-teal-500 text-sm text-white">💧</div>
                        <div class="rounded-2xl rounded-tl-sm bg-white p-3 text-sm leading-relaxed text-slate-700 shadow-sm ring-1 ring-slate-100">
                            Chào bạn! Em có thể tư vấn <strong>giá theo dung tích</strong>, <strong>chính sách đổi trả/giao hàng</strong>, hoặc <strong>tra cứu đơn #mã</strong> (cần đăng nhập). Bạn cần hỗ trợ gì ạ?
                        </div>
                    </div>
                </div>

                <div id="typing-indicator" class="hidden border-t border-slate-100 bg-slate-50 px-6 py-2 text-xs text-slate-500">
                    AI đang gõ<span class="ml-1 inline-flex gap-0.5"><span class="animate-bounce">.</span><span class="animate-bounce" style="animation-delay:.1s">.</span><span class="animate-bounce" style="animation-delay:.2s">.</span></span>
                </div>

                <div class="border-t border-slate-100 bg-white p-4">
                    <div class="flex items-center gap-2">
                        <input type="text" id="chat-input" placeholder="VD: Sprite chai 500ml giá bao nhiêu?"
                            class="flex-1 rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-sm focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-100"
                            onkeypress="if(event.key==='Enter') sendMessage()">
                        <button type="button" onclick="sendMessage()" id="btn-send"
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 text-white shadow-md transition hover:from-cyan-600 hover:to-teal-600 disabled:opacity-50">
                            <svg class="ml-0.5 h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                        </button>
                    </div>
                    <p class="mt-2 text-center text-[10px] text-slate-400">Dữ liệu giá & tồn kho lấy realtime từ SQL · Chính sách từ RAG</p>
                </div>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script src="{{ asset('js/chatbot-widget.js') }}"></script>
        <script>
            function scrollToBottom() {
                const box = document.getElementById('chat-box');
                box.scrollTop = box.scrollHeight;
            }

            async function sendMessage() {
                const input = document.getElementById('chat-input');
                const btn = document.getElementById('btn-send');
                const box = document.getElementById('chat-box');
                const typing = document.getElementById('typing-indicator');
                const msg = input.value.trim();
                if (!msg) return;

                input.value = '';
                input.disabled = true;
                btn.disabled = true;
                box.insertAdjacentHTML('beforeend', LanShopChatbot.renderUserMessage(msg));
                scrollToBottom();
                typing.classList.remove('hidden');

                try {
                    const res = await fetch('{{ route("site.chat") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ message: msg, session_id: LanShopChatbot.getSessionId() }),
                    });
                    const data = await res.json();
                    typing.classList.add('hidden');

                    if (data.reply) {
                        box.insertAdjacentHTML('beforeend', LanShopChatbot.renderBotMessage(data.reply, data.products));
                    } else {
                        throw new Error(data.error || 'Error');
                    }
                } catch (e) {
                    typing.classList.add('hidden');
                    box.insertAdjacentHTML('beforeend', `<div class="rounded-xl bg-rose-50 p-3 text-sm text-rose-600 ring-1 ring-rose-100">Lỗi kết nối AI. Vui lòng thử lại.</div>`);
                }

                input.disabled = false;
                btn.disabled = false;
                input.focus();
                scrollToBottom();
            }
        </script>
    </x-slot:footer>
</x-layout-site>
