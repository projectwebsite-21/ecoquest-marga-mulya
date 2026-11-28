document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const box = document.getElementById('chatbot-box');
    const closeBtn = document.getElementById('chatbot-close');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const submitBtn = document.getElementById('chatbot-submit');
    const messages = document.getElementById('chatbot-messages');

    if (!toggleBtn || !box) return;

    const scrollToBottom = () => {
        if (messages) messages.scrollTop = messages.scrollHeight;
    };

    const toggleBox = () => {
        box.classList.toggle('hidden');
        if (!box.classList.contains('hidden')) {
            scrollToBottom();
            if (window.innerWidth >= 768) input?.focus();
        }
    };

    toggleBtn.addEventListener('click', toggleBox);
    closeBtn?.addEventListener('click', toggleBox);

    const appendMsg = (text, isUser = false, links = []) => {
        const wrap = document.createElement('div');
        wrap.className = isUser ? 'flex justify-end' : 'flex justify-start';
        const bubble = document.createElement('div');
        bubble.className = isUser
            ? 'bg-emerald-600 text-white px-3.5 py-2 rounded-2xl rounded-br-sm text-sm max-w-[85%] break-words'
            : 'bg-white border border-slate-200 text-slate-700 px-3.5 py-2.5 rounded-2xl rounded-bl-sm text-sm max-w-[90%] shadow-sm break-words';

        const safe = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
        bubble.innerHTML = safe;

        if (links.length > 0) {
            const linkWrap = document.createElement('div');
            linkWrap.className = 'mt-2 flex flex-wrap gap-1.5';
            links.forEach(l => {
                const a = document.createElement('a');
                a.href = l.url;
                a.textContent = l.label + ' →';
                a.className = 'inline-block text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-md hover:bg-emerald-100 font-medium';
                linkWrap.appendChild(a);
            });
            bubble.appendChild(linkWrap);
        }

        wrap.appendChild(bubble);
        messages.appendChild(wrap);
        scrollToBottom();
        return wrap;
    };

    const sendQuestion = async (q) => {
        const cleanQ = q.trim();
        if (!cleanQ) return;
        appendMsg(cleanQ, true);
        input.value = '';
        input.dispatchEvent(new Event('input', { bubbles: true }));

        if (submitBtn) submitBtn.disabled = true;
        const typingEl = document.createElement('div');
        typingEl.className = 'flex justify-start';
        typingEl.innerHTML = '<div class="bg-white border border-slate-200 px-3.5 py-3 rounded-2xl rounded-bl-sm w-56 shadow-sm space-y-2"><div class="skeleton-shimmer skeleton-line w-3/4"></div><div class="skeleton-shimmer skeleton-line w-full"></div><div class="skeleton-shimmer skeleton-line w-1/2"></div></div>';
        messages.appendChild(typingEl);
        scrollToBottom();

        try {
            const res = await fetch('/api/chatbot', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ question: cleanQ, lang: localStorage.getItem('eq_lang') === 'en' ? 'en' : 'id' })
            });
            const data = await res.json();
            typingEl.remove();
            appendMsg(data.answer || 'Maaf, informasi belum ditemukan.', false, data.links || []);
        } catch {
            typingEl.remove();
            appendMsg('Maaf, TIMO sedang sibuk. Silakan coba beberapa saat lagi.', false);
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    };

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        sendQuestion(input.value);
    });

    document.querySelectorAll('[data-quick-ask]').forEach(btn => {
        btn.addEventListener('click', () => sendQuestion(btn.dataset.quickAsk));
    });
});