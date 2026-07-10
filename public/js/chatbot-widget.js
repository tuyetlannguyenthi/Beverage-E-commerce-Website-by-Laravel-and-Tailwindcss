/**
 * LanShop AI Chatbot Widget
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'lanshop_chat_session';

    function getSessionId() {
        let id = localStorage.getItem(STORAGE_KEY);
        if (!id) {
            id = 'sess_' + Date.now() + '_' + Math.random().toString(36).slice(2, 9);
            localStorage.setItem(STORAGE_KEY, id);
        }
        return id;
    }

    function parseMarkdown(text) {
        if (!text) return '';
        let html = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        html = html.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" class="text-cyan-600 font-semibold underline hover:text-teal-700" target="_blank" rel="noopener">$1</a>');
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
        html = html.replace(/^- (.*)$/gm, '<li class="ml-4 list-disc">$1</li>');
        html = html.replace(/(<li[\s\S]*?<\/li>)+/g, (m) => `<ul class="my-1 space-y-0.5">${m}</ul>`);
        html = html.replace(/\n/g, '<br>');
        return html;
    }

    function renderProductCards(products) {
        if (!products || !products.length) return '';
        return products.map(p => {
            // Calorie badge color based on nutrition classification
            let calorieBadge = '';
            if (p.calories !== null && p.calories !== undefined) {
                let calorieColor, calorieLabel;
                if (p.calories < 50) {
                    calorieColor = 'bg-emerald-500';
                    calorieLabel = '🟢 ' + p.calories + ' kcal';
                } else if (p.calories <= 150) {
                    calorieColor = 'bg-amber-500';
                    calorieLabel = '🟡 ' + p.calories + ' kcal';
                } else {
                    calorieColor = 'bg-rose-500';
                    calorieLabel = '🔴 ' + p.calories + ' kcal';
                }
                calorieBadge = `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full ${calorieColor} text-white text-[9px] font-bold">${calorieLabel}</span>`;
            }
            
            return `
            <a href="${p.url}" target="_blank" rel="noopener"
               class="mt-2 flex items-center gap-2 rounded-xl border border-cyan-100 bg-gradient-to-r from-cyan-50/80 to-teal-50/50 p-2 transition hover:border-teal-300 hover:shadow-sm hover:scale-[1.02]">
                <img src="${p.thumbnail}" alt="${p.name}" class="h-12 w-12 rounded-lg object-contain bg-white p-0.5 shadow-sm">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-slate-800">${p.name}</p>
                    <p class="text-xs font-black text-teal-600">${p.price}</p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        ${calorieBadge}
                        <span class="text-[10px] ${p.in_stock ? 'text-emerald-600' : 'text-rose-500'} font-semibold">${p.in_stock ? '✓ Còn hàng' : '✗ Tạm hết'}</span>
                    </div>
                </div>
            </a>
        `}).join('');
    }

    function renderBotMessage(text, products) {
        return `
            <div class="flex items-start space-x-2 max-w-[92%] chat-msg-bot">
                <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-teal-500 text-sm text-white shadow-sm">💧</div>
                <div class="min-w-0 flex-1">
                    <div class="rounded-2xl rounded-tl-sm bg-white p-3 text-sm leading-relaxed text-slate-700 shadow-sm ring-1 ring-slate-100">
                        ${parseMarkdown(text)}
                    </div>
                    ${renderProductCards(products)}
                </div>
            </div>`;
    }

    function renderUserMessage(text) {
        return `
            <div class="flex items-start justify-end space-x-2 max-w-[85%] self-end chat-msg-user">
                <div class="rounded-2xl rounded-tr-sm bg-gradient-to-r from-cyan-500 to-teal-500 p-3 text-sm text-white shadow-md">
                    ${text.replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                </div>
            </div>`;
    }

    function showTyping(messages) {
        const el = document.createElement('div');
        el.id = 'typing-indicator';
        el.className = 'flex items-start space-x-2 max-w-[85%]';
        el.innerHTML = `
            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-cyan-100 text-sm">💧</div>
            <div class="flex items-center space-x-1 rounded-2xl rounded-tl-sm bg-white px-4 py-3 shadow-sm ring-1 ring-slate-100">
                <span class="text-xs text-slate-400 mr-1">AI đang gõ</span>
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-cyan-400"></div>
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-teal-400" style="animation-delay:.15s"></div>
                <div class="h-1.5 w-1.5 animate-bounce rounded-full bg-emerald-400" style="animation-delay:.3s"></div>
            </div>`;
        messages.appendChild(el);
        messages.scrollTop = messages.scrollHeight;
    }

    function hideTyping() {
        document.getElementById('typing-indicator')?.remove();
    }

    window.LanShopChatbot = {
        init(options) {
            const cfg = Object.assign({
                btnId: 'chatbot-btn',
                winId: 'chatbot-window',
                closeId: 'chatbot-close',
                formId: 'chatbot-form',
                inputId: 'chatbot-input',
                messagesId: 'chatbot-messages',
                sendId: 'chatbot-send',
                apiUrl: '/chat',
                csrfToken: '',
            }, options || {});

            const btn = document.getElementById(cfg.btnId);
            const win = document.getElementById(cfg.winId);
            const closeBtn = document.getElementById(cfg.closeId);
            const form = document.getElementById(cfg.formId);
            const input = document.getElementById(cfg.inputId);
            const messages = document.getElementById(cfg.messagesId);
            const submitBtn = document.getElementById(cfg.sendId);

            if (!btn || !win || !form || !input || !messages) return;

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
                    setTimeout(() => win.classList.add('hidden'), 300);
                }
            }

            btn.addEventListener('click', toggleChat);
            closeBtn?.addEventListener('click', toggleChat);

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const msg = input.value.trim();
                if (!msg) return;

                messages.insertAdjacentHTML('beforeend', renderUserMessage(msg));
                input.value = '';
                messages.scrollTop = messages.scrollHeight;

                submitBtn && (submitBtn.disabled = true);
                showTyping(messages);

                try {
                    const res = await fetch(cfg.apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': cfg.csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ message: msg, session_id: getSessionId() }),
                    });
                    const data = await res.json();
                    hideTyping();
                    submitBtn && (submitBtn.disabled = false);

                    if (data.reply) {
                        messages.insertAdjacentHTML('beforeend', renderBotMessage(data.reply, data.products));
                    } else {
                        throw new Error(data.error || 'Invalid response');
                    }
                } catch (err) {
                    hideTyping();
                    submitBtn && (submitBtn.disabled = false);
                    messages.insertAdjacentHTML('beforeend', `
                        <div class="rounded-2xl border border-rose-100 bg-rose-50 p-3 text-sm text-rose-600">
                            Xin lỗi, AI đang bận. Bạn thử lại sau vài giây nhé!
                        </div>`);
                }
                messages.scrollTop = messages.scrollHeight;
            });
        },
        parseMarkdown,
        renderBotMessage,
        renderUserMessage,
        getSessionId,
    };
})();
