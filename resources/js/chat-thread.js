function initializeChatThread() {
    const form = document.getElementById('message-form');
    if (!form) return;

    const thread = document.getElementById('chat-thread-scroll');
    const messages = document.getElementById('messages-container');
    const messageInput = document.getElementById('message-input');
    const fileInput = document.getElementById('file-input');
    const sendButton = form.querySelector('button[type="submit"]');
    const sendIcon = form.querySelector('[data-send-icon]');
    const spinner = form.querySelector('[data-send-spinner]');
    const sendLabel = form.querySelector('[data-send-label]');
    const sendStatus = document.getElementById('message-send-status');
    const sendError = document.getElementById('message-send-error');

    const messageIds = new Set(Array.from(messages.querySelectorAll('[data-message-id]'), item => item.dataset.messageId));
    const scrollToLatest = () => { thread.scrollTop = thread.scrollHeight; };
    let sending = false;
    let polling = false;
    scrollToLatest();

    function appendMessages(html) {
        const parsed = new DOMParser().parseFromString(html, 'text/html');
        const incoming = parsed.querySelectorAll('[data-message-id]');

        for (const message of incoming) {
            const id = message.dataset.messageId;
            if (messageIds.has(id)) continue;

            messages.querySelector('[data-empty-thread]')?.remove();
            const timestamp = Number(message.dataset.messageTime);
            const followingMessage = Number(messages.lastElementChild?.dataset.messageTime) > timestamp
                ? Array.from(messages.children).find(item => Number(item.dataset.messageTime) > timestamp)
                : null;
            messages.insertBefore(document.importNode(message, true), followingMessage ?? null);
            messageIds.add(id);
        }
    }

    function setSending(active) {
        sending = active;
        sendButton.disabled = active;
        messageInput.readOnly = active;
        fileInput.disabled = active;
        sendButton.setAttribute('aria-label', active ? 'Sending message' : 'Send message');
        sendIcon.classList.toggle('hidden', active);
        spinner.classList.toggle('hidden', !active);
        sendLabel.textContent = active ? 'Sending…' : 'Send';
        sendStatus.textContent = active ? 'Sending message…' : '';
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (sending) return;

        const formData = new FormData(form);
        const restoreFocus = document.activeElement === messageInput || document.activeElement === sendButton;
        sendError.hidden = true;
        sendError.textContent = '';
        setSending(true);

        let sent = false;
        let errorMessage = 'Could not send your message. Check your connection and try again.';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json().catch(() => null);
            if (!response.ok || !data?.success) {
                const validationError = Object.values(data?.errors ?? {}).flat()[0];
                const responseError = response.status < 500 ? data?.message ?? data?.error : null;
                errorMessage = validationError ?? responseError ?? 'Could not send your message. Please try again.';
                throw new Error(errorMessage);
            }

            sent = true;
            form.reset();
            if (data.html) appendMessages(data.html);
            scrollToLatest();
        } catch (error) {
            if (sent) {
                console.error('Could not render the sent message.', error);
            } else {
                sendError.textContent = errorMessage;
                sendError.hidden = false;
            }
        } finally {
            setSending(false);
            if (sent) sendStatus.textContent = 'Message sent.';
            if (restoreFocus && (document.activeElement === document.body || document.activeElement === messageInput || document.activeElement === sendButton)) {
                messageInput.focus({ preventScroll: true });
            }
        }
    });

    setInterval(async () => {
        if (polling || sending) return;
        polling = true;
        try {
            const response = await fetch(messages.dataset.threadUrl, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) return;
            const html = await response.text();
            const nearBottom = thread.scrollHeight - thread.scrollTop - thread.clientHeight < 48;
            appendMessages(html);
            if (nearBottom) scrollToLatest();
        } catch (error) {
            console.error('Could not refresh the conversation.', error);
        } finally {
            polling = false;
        }
    }, 3000);
}

document.addEventListener('DOMContentLoaded', initializeChatThread);