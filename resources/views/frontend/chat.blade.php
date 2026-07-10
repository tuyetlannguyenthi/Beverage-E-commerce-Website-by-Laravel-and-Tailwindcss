<x-layout-site>
    <x-slot:title>Tư Vấn Cửa Hàng - AI Chatbot</x-slot>

    <!-- Main Container Layout hệt như form chat full screen -->
    <div class="bg-gray-100 min-h-[calc(100vh-80px)] py-6 relative flex justify-center">
        <!-- Wrapper chính form chat -->
        <div class="w-full max-w-4xl bg-white shadow-lg rounded-lg flex flex-col h-[600px] border border-gray-200 overflow-hidden relative">
            
            <!-- Header Chat -->
            <div class="bg-[#ee4d2d] h-[60px] flex items-center px-4 shrink-0 shadow relative z-10">
                <!-- Avatar cửa hàng -->
                <div class="w-[40px] h-[40px] bg-white rounded-full flex items-center justify-center font-bold text-[#ee4d2d] text-lg mr-3 shadow-inner">
                    L
                </div>
                <div>
                    <h2 class="text-white font-semibold text-[16px] tracking-wide relative">
                        LanSHOP Assistant
                        <span class="inline-block w-2 h-2 rounded-full bg-green-400 absolute ml-2 mt-1.5"></span>
                    </h2>
                    <p class="text-xs text-white/80">Chuyên gia tư vấn Đồ Uống</p>
                </div>
            </div>

            <!-- Khung Chat -->
            <div id="chat-box" class="flex-1 p-5 overflow-y-auto bg-[#fdfdfd] space-y-4">
                
                <!-- Tin nhắn mẫu từ Bot -->
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-[#ee4d2d] text-white flex justify-center items-center font-bold text-sm mr-3 shrink-0">L</div>
                    <div class="bg-gray-100 max-w-[75%] rounded-2xl rounded-tl-sm px-4 py-2.5 text-[14px] text-gray-800 shadow-sm">
                        Chào bạn! Mình là trợ lý ảo của LanSHOP. Bạn cần tìm loại đồ uống gì để giải khát hôm nay ạ? Mình có thể gợi ý theo hương vị hoặc dung tích nhé!
                    </div>
                </div>

            </div>

            <!-- Vùng Input Chat -->
            <div class="bg-white border-t p-3 shrink-0 flex items-center">
                <input type="text" id="chat-input" placeholder="Nhập tin nhắn tư vấn..." 
                    class="flex-1 bg-gray-100 border-none rounded-full h-[40px] px-4 text-[14px] focus:ring-1 focus:ring-[#ee4d2d] outline-none mr-3"
                    onkeypress="handleEnter(event)">
                
                <button onclick="sendMessage()" class="w-[40px] h-[40px] rounded-full bg-[#ee4d2d] hover:bg-[#f05d40] flex items-center justify-center transition-colors text-white shadow-md focus:outline-none shrink-0" id="btn-send">
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>

            <!-- Nút loading ẩn -->
            <div id="typing-indicator" class="hidden absolute bottom-[70px] left-14 bg-gray-100 text-gray-500 rounded-2xl rounded-tl-sm px-4 py-2 text-[12px] flex items-center shadow-sm">
                Bot đang gõ
                <span class="ml-2 flex space-x-1">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce delay-75"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce delay-150"></span>
                </span>
            </div>
            
        </div>
    </div>

    <!-- Script xử lý Chat -->
    <x-slot:footer>
        <script>
            // Hàm cuộn xuống cuối khung chat
            function scrollToBottom() {
                const chatBox = document.getElementById('chat-box');
                chatBox.scrollTop = chatBox.scrollHeight;
            }

            function handleEnter(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            }

            async function sendMessage() {
                const input = document.getElementById('chat-input');
                const message = input.value.trim();
                const btnSend = document.getElementById('btn-send');
                const chatBox = document.getElementById('chat-box');
                const typingIndicator = document.getElementById('typing-indicator');

                if (!message) return;

                // Khóa input
                input.value = '';
                input.disabled = true;
                btnSend.disabled = true;

                // Render User bubble
                const userHtml = `
                    <div class="flex items-end justify-end">
                        <div class="bg-[#ee4d2d] max-w-[75%] rounded-2xl rounded-tr-sm px-4 py-2.5 text-[14px] text-white shadow-sm mr-3">
                            ${message}
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex justify-center items-center font-bold text-sm shrink-0">U</div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', userHtml);
                scrollToBottom();

                // Hiển thị typing...
                typingIndicator.classList.remove('hidden');

                try {
                    const response = await fetch('{{ route("site.chat") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: message })
                    });
                    
                    const data = await response.json();
                    
                    let replyText = 'Xin lỗi, tôi chưa thể trả lời lúc này.';
                    if (response.ok && data.reply) {
                        replyText = data.reply;
                        // Format the markdown a bit (basic bold)
                        replyText = replyText.replace(/\*\*(.*?)\*\*/g, '<b>$1</b>');
                        replyText = replyText.replace(/\n/g, '<br>');
                    } else if (data.error) {
                        replyText = '<span class="text-red-500">' + data.error + '</span>';
                    }

                    typingIndicator.classList.add('hidden');

                    const botHtml = `
                        <div class="flex items-start">
                            <div class="w-8 h-8 rounded-full bg-[#ee4d2d] text-white flex justify-center items-center font-bold text-sm mr-3 shrink-0">L</div>
                            <div class="bg-gray-100 max-w-[75%] rounded-2xl rounded-tl-sm px-4 py-2.5 text-[14px] text-gray-800 shadow-sm leading-relaxed">
                                ${replyText}
                            </div>
                        </div>
                    `;
                    chatBox.insertAdjacentHTML('beforeend', botHtml);
                    
                } catch (error) {
                    typingIndicator.classList.add('hidden');
                    const errHtml = `
                        <div class="flex items-start">
                            <div class="w-8 h-8 rounded-full bg-[#ee4d2d] text-white flex justify-center items-center font-bold text-sm mr-3 shrink-0">L</div>
                            <div class="bg-gray-100 max-w-[75%] rounded-2xl rounded-tl-sm px-4 py-2.5 text-[14px] text-red-500 shadow-sm">
                                Lỗi kết nối mạng, vui lòng thử lại.
                            </div>
                        </div>
                    `;
                    chatBox.insertAdjacentHTML('beforeend', errHtml);
                }

                // Mở lại input
                input.disabled = false;
                btnSend.disabled = false;
                input.focus();
                scrollToBottom();
            }
        </script>
    </x-slot:footer>
</x-layout-site>
