/**
 * BookStore - Chatbot AI (Gemini API)
 * Giao tiếp với server → Gemini API → hiển thị response
 */
(function() {
    const toggle = document.getElementById('chatbot-toggle');
    const window_ = document.getElementById('chatbot-window');
    const close = document.getElementById('chatbot-close');
    const input = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');
    const messages = document.getElementById('chatbot-messages');

    if (!toggle) return;

    // Toggle chatbot window
    toggle.addEventListener('click', () => {
        window_.classList.toggle('active');
        if (window_.classList.contains('active')) {
            input.focus();
            toggle.innerHTML = '<i class="fas fa-times"></i>';
        } else {
            toggle.innerHTML = '<i class="fas fa-comments"></i>';
        }
    });

    close.addEventListener('click', () => {
        window_.classList.remove('active');
        toggle.innerHTML = '<i class="fas fa-comments"></i>';
    });

    // Send message
    let isSending = false;
    function sendMessage() {
        const text = input.value.trim();
        if (!text || isSending) return;
        isSending = true;

        // Add user bubble
        addBubble(text, 'user');
        input.value = '';

        // Show typing indicator
        const typing = addTyping();

        // Send to server (server calls Gemini API)
        const formData = new FormData();
        formData.append('message', text);

        fetch(BASE_URL + 'index.php?controller=chatbot&action=ask', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            typing.remove();
            if (data.message) {
                addBubbleHTML(formatBotText(data.message), 'bot');
            }
            if (data.books && data.books.length > 0) {
                data.books.forEach(book => addBookCard(book));
            }
            if (data.suggestions && data.suggestions.length > 0) {
                addFollowUp(data.suggestions);
            }
            if (!data.message && (!data.books || data.books.length === 0)) {
                addBubble('Xin lỗi, tôi chưa hiểu câu hỏi này. Bạn thử hỏi lại nhé! 📚', 'bot');
            }
            scrollToBottom();
            isSending = false;
        })
        .catch(() => {
            typing.remove();
            addBubble('Hệ thống đang bận, vui lòng thử lại sau! 🙏', 'bot');
            scrollToBottom();
            isSending = false;
        });
    }

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    // Quick action buttons (event delegation)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.chat-quick-btn');
        if (btn) {
            const msg = btn.getAttribute('data-msg');
            if (msg) {
                input.value = msg;
                sendMessage();
            }
        }
    });

    // Follow-up suggestion handler (delegated)
    messages.addEventListener('click', (e) => {
        const btn = e.target.closest('.chat-followup-btn');
        if (btn) {
            const msg = btn.getAttribute('data-msg');
            if (msg) {
                input.value = msg;
                sendMessage();
            }
        }
    });

    function addFollowUp(suggestions) {
        if (!suggestions || suggestions.length === 0) return;
        const div = document.createElement('div');
        div.className = 'chat-followup-group';
        div.innerHTML = suggestions.map(s =>
            `<button class="chat-followup-btn" data-msg="${s}">${s}</button>`
        ).join('');
        messages.appendChild(div);
        scrollToBottom();
    }

    function addBubble(text, type) {
        const div = document.createElement('div');
        div.className = `chat-bubble ${type}`;
        div.textContent = text;
        messages.appendChild(div);
        scrollToBottom();
        return div;
    }

    function addBubbleHTML(html, type) {
        const div = document.createElement('div');
        div.className = `chat-bubble ${type}`;
        div.innerHTML = html;
        messages.appendChild(div);
        scrollToBottom();
        return div;
    }

    function formatBotText(text) {
        // Convert **bold** → <strong>
        text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        // Convert \n → <br>
        text = text.replace(/\n/g, '<br>');
        return text;
    }

    function addTyping() {
        const div = document.createElement('div');
        div.className = 'chat-bubble bot';
        div.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
        messages.appendChild(div);
        scrollToBottom();
        return div;
    }

    function formatPrice(price) {
        return Number(price).toLocaleString('vi-VN') + 'đ';
    }

    function addBookCard(book) {
        const card = document.createElement('div');
        card.className = 'chat-book-card';
        const imgSrc = book.image ? BASE_URL + 'public/uploads/' + book.image : BASE_URL + 'public/images/no-image.svg';
        card.innerHTML = `
            <img src="${imgSrc}" alt="${book.title}" onerror="this.onerror=null;this.src='${BASE_URL}public/images/no-image.svg'">
            <div class="info">
                <h5>${book.title}</h5>
                <div style="font-size:.75rem;color:#6B5344;margin-bottom:2px;">${book.author}</div>
                <div class="price">${formatPrice(book.price)}</div>
            </div>
        `;
        card.addEventListener('click', () => {
            window.location.href = BASE_URL + 'index.php?controller=book&action=detail&id=' + book.id;
        });
        messages.appendChild(card);
    }

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }
})();
