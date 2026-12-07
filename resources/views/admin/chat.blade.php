<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h2 class="font-extrabold text-xl bg-gradient-to-r from-indigo-500 to-pink-500 dark:from-indigo-400 dark:to-pink-400 bg-clip-text text-transparent tracking-tight">
                {{ __('Live Chat Driver') }}
            </h2>
            <span id="sse-status-badge" class="wj-sse-badge wj-sse-connecting">
                <span class="wj-sse-dot"></span>
                <span id="sse-status-text">Connecting...</span>
            </span>
        </div>
    </x-slot>

    <style>
        .wj-chat-shell {
            display: grid;
            grid-template-columns: 330px minmax(0, 1fr);
            height: calc(100vh - 136px);
            min-height: 500px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
        }
        .dark .wj-chat-shell {
            background: #0f172a;
            border-color: #1e293b;
            box-shadow: 0 4px 24px -2px rgba(0, 0, 0, 0.35);
        }
        @media (max-width: 960px) {
            .wj-chat-shell {
                grid-template-columns: 1fr;
                grid-template-rows: 230px minmax(0, 1fr);
                height: calc(100vh - 120px);
            }
        }

        /* Status badge in header */
        .wj-sse-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
        }
        .wj-sse-live {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.28);
        }
        .dark .wj-sse-live {
            background: rgba(16, 185, 129, 0.16);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .wj-sse-connecting {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.28);
        }
        .dark .wj-sse-connecting {
            background: rgba(245, 158, 11, 0.16);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.3);
        }
        .wj-sse-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: currentColor;
        }

        /* Left Sidebar */
        .wj-chat-sidebar {
            display: flex;
            flex-direction: column;
            min-height: 0;
            border-right: 1px solid rgba(226, 232, 240, 0.8);
            background: #ffffff;
        }
        .dark .wj-chat-sidebar {
            border-right-color: #1e293b;
            background: #0f172a;
        }
        @media (max-width: 960px) {
            .wj-chat-sidebar {
                border-right: none;
                border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            }
            .dark .wj-chat-sidebar {
                border-bottom-color: #1e293b;
            }
        }

        .wj-search-wrap {
            padding: 16px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.7);
            flex-shrink: 0;
        }
        .dark .wj-search-wrap {
            border-bottom-color: #1e293b;
        }
        .wj-search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            height: 42px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .wj-search-box:focus-within {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        .dark .wj-search-box {
            background: rgba(30, 41, 59, 0.7);
            border-color: #334155;
        }
        .wj-search-input {
            flex: 1;
            min-width: 0;
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            font-size: 13.5px;
            color: #1e293b;
            outline: none !important;
            box-shadow: none !important;
        }
        .dark .wj-search-input {
            color: #f1f5f9;
        }
        .wj-search-input::placeholder {
            color: #94a3b8;
        }

        .wj-driver-list {
            flex: 1 1 0%;
            min-height: 0;
            overflow-y: auto;
        }
        .wj-driver-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            text-align: left;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(241, 245, 249, 0.9);
            border-left: 3px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s;
        }
        .dark .wj-driver-item {
            border-bottom-color: rgba(30, 41, 59, 0.7);
        }
        .wj-driver-item:hover {
            background: #f8fafc;
        }
        .dark .wj-driver-item:hover {
            background: rgba(30, 41, 59, 0.45);
        }
        .wj-driver-item.is-active {
            background: rgba(79, 70, 229, 0.07);
            border-left-color: #4f46e5;
        }
        .dark .wj-driver-item.is-active {
            background: rgba(79, 70, 229, 0.18);
            border-left-color: #6366f1;
        }

        /* Avatar + online dot */
        .wj-avatar-wrap {
            position: relative;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
        }
        .wj-avatar {
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4338ca;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dark .wj-avatar {
            background: linear-gradient(135deg, #312e81, #1e1b4b);
            color: #c7d2fe;
        }
        .wj-online-dot {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 12px;
            height: 12px;
            border-radius: 9999px;
            border: 2px solid #ffffff;
        }
        .dark .wj-online-dot {
            border-color: #0f172a;
        }
        .wj-dot-online {
            background: #10b981;
        }
        .wj-dot-offline {
            background: #94a3b8;
        }

        .wj-unread-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 9999px;
            background: #f43f5e;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* Right Conversation Panel */
        .wj-chat-panel {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
            height: 100%;
            background: #f8fafc;
        }
        .dark .wj-chat-panel {
            background: #020617;
        }

        .wj-chat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            background: #ffffff;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            flex-shrink: 0;
        }
        .dark .wj-chat-header {
            background: #0f172a;
            border-bottom-color: #1e293b;
        }

        .wj-status-chip {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.03em;
        }
        .wj-chip-online {
            background: rgba(16, 185, 129, 0.14);
            color: #059669;
        }
        .dark .wj-chip-online {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }
        .wj-chip-offline {
            background: #e2e8f0;
            color: #475569;
        }
        .dark .wj-chip-offline {
            background: #1e293b;
            color: #94a3b8;
        }

        /* Scrollable Messages */
        .wj-messages-area {
            flex: 1 1 0%;
            min-height: 0;
            overflow-y: auto;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .wj-empty-state {
            margin: auto;
            text-align: center;
            color: #94a3b8;
            padding: 24px;
        }
        .wj-msg-row {
            display: flex;
            width: 100%;
        }
        .wj-msg-row.is-admin {
            justify-content: flex-end;
        }
        .wj-msg-row.is-driver {
            justify-content: flex-start;
        }
        .wj-msg-bubble {
            max-width: 72%;
            padding: 10px 15px;
            border-radius: 16px;
            font-size: 13.5px;
            line-height: 1.45;
            word-break: break-word;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }
        .wj-msg-row.is-admin .wj-msg-bubble {
            background: #4f46e5;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }
        .wj-msg-row.is-driver .wj-msg-bubble {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 4px;
        }
        .dark .wj-msg-row.is-driver .wj-msg-bubble {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }
        .wj-msg-time {
            font-size: 10px;
            margin-top: 4px;
            text-align: right;
            opacity: 0.75;
        }

        /* Bottom Input Form */
        .wj-chat-form {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: #ffffff;
            border-top: 1px solid rgba(226, 232, 240, 0.8);
            flex-shrink: 0;
        }
        .dark .wj-chat-form {
            background: #0f172a;
            border-top-color: #1e293b;
        }
        .wj-chat-input {
            flex: 1;
            min-width: 0;
            height: 44px;
            padding: 0 16px !important;
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            color: #0f172a;
            font-size: 13.5px;
            outline: none !important;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .wj-chat-input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
        }
        .dark .wj-chat-input {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9;
        }
        .wj-chat-input:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .wj-send-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            padding: 0 20px;
            border-radius: 14px;
            border: none;
            background: #4f46e5;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: background-color 0.15s, opacity 0.15s;
        }
        .wj-send-btn:hover:not(:disabled) {
            background: #4338ca;
        }
        .wj-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

    <div class="wj-chat-shell">
        <!-- Left Sidebar: Driver List -->
        <div class="wj-chat-sidebar">
            <div class="wj-search-wrap">
                <div class="wj-search-box">
                    <svg style="width: 16px; height: 16px; flex-shrink: 0;" class="text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        id="driver-search"
                        type="text"
                        placeholder="Cari nama atau nomor driver..."
                        class="wj-search-input"
                    >
                </div>
            </div>

            <div id="driver-list" class="wj-driver-list">
                <!-- Populated by JS -->
            </div>
        </div>

        <!-- Right Panel: Active Chat Window -->
        <div class="wj-chat-panel">
            <!-- Chat Header -->
            <div id="chat-header" class="wj-chat-header">
                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <div class="wj-avatar-wrap">
                        <div id="chat-driver-avatar" class="wj-avatar">?</div>
                        <span id="chat-driver-dot" class="wj-online-dot wj-dot-offline hidden"></span>
                    </div>
                    <div style="min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <h3 id="chat-driver-name" class="font-bold text-slate-800 dark:text-slate-100 truncate" style="font-size: 15px;">Pilih Driver</h3>
                            <span id="chat-driver-status" class="hidden wj-status-chip"></span>
                        </div>
                        <p id="chat-driver-meta" class="text-xs text-slate-500 dark:text-slate-400 truncate" style="margin-top: 2px;">Pilih driver dari daftar di sebelah kiri untuk memulai chat.</p>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="chat-messages" class="wj-messages-area">
                <div id="chat-empty-state" class="wj-empty-state">
                    <svg style="width: 44px; height: 44px; margin: 0 auto 10px; opacity: 0.45;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                    <p style="font-size: 13px; font-weight: 600;">Belum ada percakapan dipilih</p>
                </div>
            </div>

            <!-- Input Area -->
            <form id="chat-form" class="wj-chat-form">
                <input
                    id="chat-input"
                    type="text"
                    autocomplete="off"
                    placeholder="Ketik pesan untuk driver..."
                    disabled
                    class="wj-chat-input"
                >
                <button
                    id="chat-send-btn"
                    type="submit"
                    disabled
                    class="wj-send-btn"
                >
                    <span>Kirim</span>
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const initialDrivers = @json($drivers);
            let drivers = Array.isArray(initialDrivers) ? initialDrivers : [];
            let selectedDriverId = @json($selectedDriverId);
            let lastGlobalMessageId = drivers.reduce((max, d) => Math.max(max, d.last_message_id || 0), 0);
            let renderedMessageIds = new Set();
            let eventSource = null;
            let searchQuery = '';

            const driverListEl = document.getElementById('driver-list');
            const searchInput = document.getElementById('driver-search');
            const chatMessagesEl = document.getElementById('chat-messages');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatSendBtn = document.getElementById('chat-send-btn');
            const sseBadge = document.getElementById('sse-status-badge');
            const sseText = document.getElementById('sse-status-text');

            const driverAvatarEl = document.getElementById('chat-driver-avatar');
            const driverDotEl = document.getElementById('chat-driver-dot');
            const driverNameEl = document.getElementById('chat-driver-name');
            const driverStatusEl = document.getElementById('chat-driver-status');
            const driverMetaEl = document.getElementById('chat-driver-meta');

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function formatTime(iso) {
                if (!iso) return '';
                const d = new Date(iso);
                if (isNaN(d.getTime())) return '';
                return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            }

            function setSseStatus(state) {
                if (state === 'connected') {
                    sseBadge.className = 'wj-sse-badge wj-sse-live';
                    sseText.textContent = 'Live';
                } else {
                    sseBadge.className = 'wj-sse-badge wj-sse-connecting';
                    sseText.textContent = 'Reconnecting...';
                }
            }

            function renderDrivers() {
                const q = searchQuery.trim().toLowerCase();
                const filtered = drivers.filter(d => {
                    if (!q) return true;
                    return (d.name || '').toLowerCase().includes(q) ||
                           (d.phone || '').toLowerCase().includes(q) ||
                           (d.vehicle_type || '').toLowerCase().includes(q);
                });

                if (filtered.length === 0) {
                    driverListEl.innerHTML = '<div style="padding: 28px 16px; text-align: center; font-size: 12.5px; color: #94a3b8;">Tidak ada driver ditemukan.</div>';
                    return;
                }

                driverListEl.innerHTML = filtered.map(d => {
                    const isSelected = d.id === selectedDriverId;
                    const initials = (d.name || 'D').trim().substring(0, 1).toUpperCase();
                    const dotClass = d.status_online ? 'wj-dot-online' : 'wj-dot-offline';
                    const preview = d.last_message
                        ? (d.last_sender_type === 'admin' ? 'Anda: ' : '') + d.last_message
                        : 'Belum ada pesan';
                    const unreadBadge = d.unread_count > 0
                        ? `<span class="wj-unread-pill">${d.unread_count > 99 ? '99+' : d.unread_count}</span>`
                        : '';

                    return `
                        <button type="button" data-driver-id="${d.id}" class="wj-driver-item ${isSelected ? 'is-active' : ''}">
                            <div class="wj-avatar-wrap">
                                <div class="wj-avatar">${escapeHtml(initials)}</div>
                                <span class="wj-online-dot ${dotClass}"></span>
                            </div>
                            <div style="min-width: 0; flex: 1;">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                    <span class="font-bold text-sm text-slate-800 dark:text-slate-100 truncate">${escapeHtml(d.name)}</span>
                                    <span style="font-size: 10.5px; color: #94a3b8; flex-shrink: 0;">${formatTime(d.last_message_at)}</span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 3px;">
                                    <span class="text-xs text-slate-500 dark:text-slate-400 truncate">${escapeHtml(preview)}</span>
                                    ${unreadBadge}
                                </div>
                            </div>
                        </button>
                    `;
                }).join('');

                driverListEl.querySelectorAll('.wj-driver-item').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = parseInt(btn.getAttribute('data-driver-id'), 10);
                        selectDriver(id);
                    });
                });
            }

            function appendMessageBubble(msg) {
                if (renderedMessageIds.has(msg.id)) return;
                renderedMessageIds.add(msg.id);

                const emptyState = document.getElementById('chat-empty-state');
                if (emptyState) emptyState.remove();

                const isAdmin = msg.sender_type === 'admin';
                const wrapper = document.createElement('div');
                wrapper.className = `wj-msg-row ${isAdmin ? 'is-admin' : 'is-driver'}`;

                wrapper.innerHTML = `
                    <div class="wj-msg-bubble">
                        <div style="white-space: pre-wrap;">${escapeHtml(msg.message)}</div>
                        <div class="wj-msg-time">${formatTime(msg.created_at)}</div>
                    </div>
                `;

                chatMessagesEl.appendChild(wrapper);
                chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
            }

            async function selectDriver(driverId) {
                selectedDriverId = driverId;
                renderedMessageIds.clear();
                chatMessagesEl.innerHTML = '<div class="wj-empty-state"><p style="font-size: 12.5px;">Memuat percakapan...</p></div>';
                chatInput.disabled = false;
                chatSendBtn.disabled = false;

                const dObj = drivers.find(d => d.id === driverId);
                if (dObj) dObj.unread_count = 0;
                renderDrivers();

                try {
                    const res = await fetch(`/admin/chat/${driverId}/messages`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (!data.success) return;

                    const drv = data.driver;
                    driverAvatarEl.textContent = (drv.name || 'D').trim().substring(0, 1).toUpperCase();
                    driverNameEl.textContent = drv.name;
                    driverMetaEl.textContent = `${drv.phone || '-'} • ${(drv.vehicle_type || 'motor').toUpperCase()}`;

                    driverDotEl.classList.remove('hidden', 'wj-dot-online', 'wj-dot-offline');
                    driverDotEl.classList.add(drv.status_online ? 'wj-dot-online' : 'wj-dot-offline');

                    driverStatusEl.classList.remove('hidden');
                    if (drv.status_online) {
                        driverStatusEl.className = 'wj-status-chip wj-chip-online';
                        driverStatusEl.textContent = 'ONLINE';
                    } else {
                        driverStatusEl.className = 'wj-status-chip wj-chip-offline';
                        driverStatusEl.textContent = 'OFFLINE';
                    }

                    chatMessagesEl.innerHTML = '';
                    if (data.messages.length === 0) {
                        chatMessagesEl.innerHTML = `
                            <div id="chat-empty-state" class="wj-empty-state">
                                <svg style="width: 42px; height: 42px; margin: 0 auto 10px; opacity: 0.45;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                                <p style="font-size: 13px; font-weight: 600;">Belum ada pesan</p>
                                <p style="font-size: 12px; margin-top: 3px;">Ketik pesan di bawah untuk memulai percakapan dengan ${escapeHtml(drv.name)}.</p>
                            </div>
                        `;
                    } else {
                        data.messages.forEach(m => {
                            lastGlobalMessageId = Math.max(lastGlobalMessageId, m.id);
                            appendMessageBubble(m);
                        });
                    }
                    chatInput.focus();
                } catch (err) {
                    console.error('Failed to load messages:', err);
                }
            }

            async function sendMessage(e) {
                e.preventDefault();
                if (!selectedDriverId) return;
                const text = chatInput.value.trim();
                if (!text) return;

                chatInput.value = '';
                chatSendBtn.disabled = true;

                try {
                    const res = await fetch(`/admin/chat/${selectedDriverId}/send`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        },
                        body: JSON.stringify({ message: text }),
                    });
                    const data = await res.json();
                    if (data.success && data.message) {
                        lastGlobalMessageId = Math.max(lastGlobalMessageId, data.message.id);
                        appendMessageBubble(data.message);
                        updateDriverPreview(data.message, false);
                    }
                } catch (err) {
                    console.error('Failed to send message:', err);
                } finally {
                    chatSendBtn.disabled = false;
                    chatInput.focus();
                }
            }

            function updateDriverPreview(msg, incrementUnread) {
                const idx = drivers.findIndex(d => d.id === msg.driver_id);
                if (idx === -1) return;
                const drv = drivers[idx];
                drv.last_message = msg.message;
                drv.last_sender_type = msg.sender_type;
                drv.last_message_id = msg.id;
                drv.last_message_at = msg.created_at;
                if (incrementUnread) {
                    drv.unread_count = (drv.unread_count || 0) + 1;
                }
                drivers.splice(idx, 1);
                drivers.unshift(drv);
                renderDrivers();
            }

            function connectSse() {
                if (eventSource) {
                    eventSource.close();
                }
                const url = `/admin/chat/stream?after_id=${lastGlobalMessageId}`;
                eventSource = new EventSource(url);

                eventSource.onopen = () => setSseStatus('connected');

                eventSource.addEventListener('message', (event) => {
                    try {
                        const msg = JSON.parse(event.data);
                        lastGlobalMessageId = Math.max(lastGlobalMessageId, msg.id);

                        if (msg.driver_id === selectedDriverId) {
                            appendMessageBubble(msg);
                            updateDriverPreview(msg, false);
                            if (msg.sender_type === 'driver') {
                                fetch(`/admin/chat/${selectedDriverId}/read`, {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json' },
                                });
                            }
                        } else {
                            updateDriverPreview(msg, msg.sender_type === 'driver');
                        }
                    } catch (e) {
                        console.error('SSE parse error:', e);
                    }
                });

                eventSource.addEventListener('reconnect', (event) => {
                    try {
                        const data = JSON.parse(event.data);
                        if (data.last_id) lastGlobalMessageId = Math.max(lastGlobalMessageId, data.last_id);
                    } catch (e) {}
                    eventSource.close();
                    connectSse();
                });

                eventSource.onerror = () => {
                    setSseStatus('reconnecting');
                    eventSource.close();
                    setTimeout(connectSse, 2000);
                };
            }

            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value;
                renderDrivers();
            });

            chatForm.addEventListener('submit', sendMessage);

            renderDrivers();
            if (selectedDriverId) {
                selectDriver(selectedDriverId);
            }
            connectSse();
        })();
    </script>
</x-app-layout>
