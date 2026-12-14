<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Assistant</title>
    <link rel="stylesheet" href="{{ asset('css/ai-assistant.css') }}">
</head>
<body class="ai-page-body">

<div class="ai-page">
    <div class="ai-assistant-header">
        <div class="ai-assistant-header-info">
            <div class="ai-assistant-avatar">🤖</div>
            <div>
                <strong>AI Assistant</strong>
                <small><span class="ai-assistant-status-dot"></span> How can I help you today?</small>
            </div>
        </div>
        <button type="button" class="ai-assistant-newchat" id="aiNewChat">+ New Chat</button>
    </div>

    <div class="ai-assistant-messages" id="aiMessages">
        <div class="ai-assistant-welcome" id="aiWelcome">
            <h4>👋 Welcome!</h4>
            <p>Ask me anything about products, orders, or how to shop.</p>
            <div class="ai-assistant-suggestions">
                <button type="button" class="ai-suggestion">Help me find a product.</button>
                <button type="button" class="ai-suggestion">Explain how to place an order.</button>
                <button type="button" class="ai-suggestion">Tell me about available products.</button>
                <button type="button" class="ai-suggestion">Ask me anything.</button>
            </div>
        </div>
    </div>

    <div class="ai-assistant-input-wrap">
        <textarea id="aiInput" class="ai-assistant-input" rows="1"
                  placeholder="Type your message…" maxlength="2000"></textarea>
        <button type="button" class="ai-assistant-send" id="aiSend" aria-label="Send">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"/>
                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
        </button>
    </div>
</div>

<script>
(function () {
    "use strict";

    const isAuthenticated = @json(auth()->check());
    const loginUrl = @json(route('login'));
    const askUrl = @json(route('groq.ask'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Prevent guests from using the AI assistant
    if (!isAuthenticated) {
        window.top.location.href = loginUrl;
        return;
    }

    const messages = document.getElementById('aiMessages');
    const welcome  = document.getElementById('aiWelcome');
    const input    = document.getElementById('aiInput');
    const sendBtn  = document.getElementById('aiSend');
    const newChat  = document.getElementById('aiNewChat');

    let isLoading = false;

    function scrollBottom() { messages.scrollTop = messages.scrollHeight; }
    function hideWelcome() { if (welcome) welcome.style.display = 'none'; }

    function addMessage(role, text) {
        hideWelcome();
        const el = document.createElement('div');
        el.className = 'ai-message ' + (role === 'user' ? 'ai-message-user' : 'ai-message-bot');
        el.textContent = text;
        messages.appendChild(el);
        scrollBottom();
        return el;
    }

    function addTyping() {
        hideWelcome();
        const el = document.createElement('div');
        el.className = 'ai-message ai-message-bot ai-typing';
        el.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(el);
        scrollBottom();
        return el;
    }

    function setLoading(s) {
        isLoading = s;
        sendBtn.disabled = s;
        input.disabled = s;
    }

    function send() {
        if (isLoading) return;

        const q = input.value.trim();
        if (!q) return;

        addMessage('user', q);
        input.value = '';
        input.style.height = 'auto';

        const typing = addTyping();
        setLoading(true);

        fetch(askUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ question: q })
        })
        .then(async function (res) {
            const data = await res.json().catch(() => ({}));

            if (res.status === 401 || res.redirected) {
                window.top.location.href = loginUrl;
                throw new Error('Authentication required');
            }

            return { ok: res.ok, status: res.status, data };
        })
        .then(function (r) {
            typing.remove();

            if (r.ok && r.data.success) {
                addMessage('bot', r.data.answer || '…');
            } else {
                addMessage('bot', r.data.message || 'AI is currently unavailable. Please try again.');
            }
        })
        .catch(function (error) {
            typing.remove();

            if (error.message !== 'Authentication required') {
                addMessage('bot', 'Connection failed. Please try again.');
            }
        })
        .finally(function () {
            setLoading(false);
            input.focus();
        });
    }

    sendBtn.addEventListener('click', send);

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            send();
        }
    });

    input.addEventListener('input', function () {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
    });

    document.querySelectorAll('.ai-suggestion').forEach(function (b) {
        b.addEventListener('click', function () {
            input.value = b.textContent.trim();
            send();
        });
    });

    newChat.addEventListener('click', function () {
        if (isLoading) return;

        messages.querySelectorAll('.ai-message').forEach(function (m) {
            m.remove();
        });

        if (welcome) welcome.style.display = '';
        input.value = '';
        input.focus();
    });

})();
</script>

</body>
</html>