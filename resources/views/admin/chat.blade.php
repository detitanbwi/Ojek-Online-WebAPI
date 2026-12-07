<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-3">
                <h2 class="font-extrabold text-xl bg-gradient-to-r from-indigo-500 to-emerald-500 dark:from-indigo-400 dark:to-emerald-400 bg-clip-text text-transparent tracking-tight">
                    {{ __('Live Chat Driver') }}
                </h2>
                <span id="sse-status-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Connecting...
                </span>
            </div>
        </div>
    </x-slot>

    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/60 dark:border-slate-800 overflow-hidden shadow-sm flex flex-col lg:flex-row" style="height: calc(100vh - 140px); min-height: 520px;">
        <!-- Left Sidebar: Driver List -->
        <div class="w-full lg:w-80 xl:w-96 border-b lg:border-b-0 lg:border-r border-slate-200/60 dark:border-slate-800 flex flex-col shrink-0 h-64 lg:h-full">
            <div class="p-4 border-b border-slate-200/60 dark:border-slate-800">
                <div class="relative">
                    <input
                        id="driver-search"
                        type="text"
                        placeholder="Cari nama atau nomor driver..."
                        class="w-full pl-9 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/70 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
            </div>

            <div id="driver-list" class="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/70">
                <!-- Populated by JS -->
            </div>
        </div>

        <!-- Right Panel: Active Chat Window -->
        <div class="flex-1 flex flex-col min-w-0 h-full bg-slate-50/50 dark:bg-slate-950/40">
            <!-- Chat Header -->
            <div id="chat-header" class="px-6 py-4 bg-white dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="chat-driver-avatar" class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 font-extrabold flex items-center justify-center text-sm shrink-0">
                        ?
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 id="chat-driver-name" class="font-bold text-slate-800 dark:text-slate-100 truncate">Pilih Driver</h3>
                            <span id="chat-driver-status" class="hidden text-[10px] font-bold px-2 py-0.5 rounded-full"></span>
                        </div>
                        <p id="chat-driver-meta" class="text-xs text-slate-500 dark:text-slate-400 truncate">Pilih driver dari daftar di sebelah kiri untuk memulai chat.</p>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-3">
                <div id="chat-empty-state" class="h-full flex flex-col items-center justify-center text-center text-slate-400 dark:text-slate-500">
                    <svg class="w-12 h-12 mb-3 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                    <p class="text-sm font-semibold">Belum ada percakapan dipilih</p>
                </div>
            </div>

            <!-- Input Area -->
            <form id="chat-form" class="p-4 bg-white dark:bg-slate-900 border-t border-slate-200/60 dark:border-slate-800 flex items-center gap-3 shrink-0">
                <input
                    id="chat-input"
                    type="text"
                    autocomplete="off"
                    placeholder="Ketik pesan untuk driver..."
                    disabled
                    class="flex-1 px-4 py-3 text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-50"
                >
                <button
                    id="chat-send-btn"
                    type="submit"
                    disabled
                    class="px-5 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-bold shadow-lg shadow-indigo-600/20 transition flex items-center gap-2"
                >
                    <span>Kirim</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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

            const driverAvatarEl = document.getElementById('chat-driver-avatar');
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
                    sseBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800';
                    sseBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Live';
                } else {
                    sseBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800';
                    sseBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Reconnecting...';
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
                    driverListEl.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">Tidak ada driver ditemukan.</div>';
                    return;
                }

                driverListEl.innerHTML = filtered.map(d => {
                    const isSelected = d.id === selectedDriverId;
                    const initials = (d.name || 'D').substring(0, 1).toUpperCase();
                    const onlineDot = d.status_online ? 'bg-emerald-500' : 'bg-slate-400';
                    const preview = d.last_message
                        ? (d.last_sender_type === 'admin' ? 'Anda: ' : '') + d.last_message
                        : 'Belum ada pesan';
                    const unreadBadge = d.unread_count > 0
                        ? `<span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-rose-500 text-white shrink-0">${d.unread_count}</span>`
                        : '';

                    return `
                        <button type="button" data-driver-id="${d.id}"
                            class="driver-item w-full text-left px-4 py-3.5 flex items-center gap-3 transition ${isSelected ? 'bg-indigo-50 dark:bg-indigo-950/40 border-l-4 border-indigo-600' : 'hover:bg-slate-50 dark:hover:bg-slate-800/40'}">
                            <div class="relative shrink-0">
                                <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold flex items-center justify-center text-sm">
                                    ${escapeHtml(initials)}
                                </div>
                                <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full ${onlineDot} ring-2 ring-white dark:ring-slate-900"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-slate-800 dark:text-slate-100 truncate">${escapeHtml(d.name)}</span>
                                    <span class="text-[10px] text-slate-400 shrink-0">${formatTime(d.last_message_at)}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 mt-0.5">
                                    <span class="text-xs text-slate-500 dark:text-slate-400 truncate">${escapeHtml(preview)}</span>
                                    ${unreadBadge}
                                </div>
                            </div>
                        </button>
                    `;
                }).join('');

                driverListEl.querySelectorAll('.driver-item').forEach(btn => {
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
                wrapper.className = `flex ${isAdmin ? 'justify-end' : 'justify-start'}`;

                const bubbleClass = isAdmin
                    ? 'bg-indigo-600 text-white rounded-2xl rounded-br-sm shadow-sm'
                    : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200/70 dark:border-slate-700 rounded-2xl rounded-bl-sm shadow-sm';

                const timeClass = isAdmin ? 'text-indigo-200' : 'text-slate-400';

                wrapper.innerHTML = `
                    <div class="max-w-[75%] px-4 py-2.5 ${bubbleClass}">
                        <p class="text-sm whitespace-pre-wrap break-words">${escapeHtml(msg.message)}</p>
                        <div class="text-[10px] mt-1 text-right ${timeClass}">${formatTime(msg.created_at)}</div>
                    </div>
                `;

                chatMessagesEl.appendChild(wrapper);
                chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
            }

            async function selectDriver(driverId) {
                selectedDriverId = driverId;
                renderedMessageIds.clear();
                chatMessagesEl.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">Memuat percakapan...</div>';
                chatInput.disabled = false;
                chatSendBtn.disabled = false;

                // Clear unread locally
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
                    driverAvatarEl.textContent = (drv.name || 'D').substring(0, 1).toUpperCase();
                    driverNameEl.textContent = drv.name;
                    driverMetaEl.textContent = `${drv.phone || '-'} • ${(drv.vehicle_type || 'motor').toUpperCase()}`;
                    driverStatusEl.classList.remove('hidden');
                    if (drv.status_online) {
                        driverStatusEl.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300';
                        driverStatusEl.textContent = 'ONLINE';
                    } else {
                        driverStatusEl.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-400';
                        driverStatusEl.textContent = 'OFFLINE';
                    }

                    chatMessagesEl.innerHTML = '';
                    if (data.messages.length === 0) {
                        chatMessagesEl.innerHTML = '<div id="chat-empty-state" class="h-full flex items-center justify-center text-xs text-slate-400">Belum ada pesan. Mulai percakapan dengan driver ini!</div>';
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
