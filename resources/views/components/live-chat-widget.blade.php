<!-- Floating Citizen Live Chat Widget (AI Assistant -> Human CS Handover ala Shopee via AJAX Polling) -->
<div
    x-data="citizenLiveChat({
        initUrl: '{{ route('chat.init') }}',
        pollUrl: '{{ route('chat.poll') }}',
        sendUrl: '{{ route('chat.send') }}',
        requestAgentUrl: '{{ route('chat.request_agent') }}',
        resetUrl: '{{ route('chat.reset') }}',
        csrf: '{{ csrf_token() }}',
    })"
    @open-sakpintu-chat.window="openChat()"
    class="no-print fixed right-4 bottom-20 z-[55] md:right-6 md:bottom-5"
>
    <!-- Desktop-only Floating Launcher Button (On mobile, triggered cleanly from Top Bar so zero content/buttons are ever blocked!) -->
    <button
        x-show="!open"
        type="button"
        @click="openChat()"
        class="group hidden items-center gap-2.5 rounded-full border-2 border-[#0B0C0C] bg-[#0B0C0C] px-4 py-2.5 text-white shadow-[0_14px_32px_-8px_rgba(11,12,12,0.45)] transition-transform hover:scale-[1.03] active:scale-[0.98] md:inline-flex"
    >
        <span class="relative flex h-6 w-6 items-center justify-center rounded-full bg-[#00703C] text-white">
            <i data-lucide="message-circle" class="h-3.5 w-3.5"></i>
            <span class="absolute -top-0.5 -right-0.5 h-2 w-2 rounded-full bg-[#FFDD00] ring-2 ring-[#0B0C0C]"></span>
        </span>
        <span class="text-[0.8125rem] font-bold tracking-[-0.01em]">Tanya CS / AI</span>
    </button>

    <!-- Chat Window -->
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        class="flex h-[510px] max-h-[75dvh] w-[calc(100vw-2rem)] max-w-[23.5rem] flex-col overflow-hidden rounded-3xl border-[1.5px] border-[#0B0C0C] bg-white shadow-2xl"
    >
        <!-- Chat Header -->
        <div class="bg-[#0B0C0C] px-4 py-3.5 text-white">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full" :class="session?.status === 'assigned_cs' ? 'bg-[#00703C] text-white' : 'bg-[#1D70B8] text-white'">
                        <i :data-lucide="session?.status === 'assigned_cs' ? 'headphones' : 'bot'" class="h-4.5 w-4.5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[0.875rem] font-bold" x-text="session?.status === 'assigned_cs' ? (session.assigned_cs_name || 'Agen CS SAKPINTU') : 'Bantuan SAKPINTU'"></p>
                        <div class="flex items-center gap-1.5 text-[0.7rem] text-white/75">
                            <span class="h-1.5 w-1.5 rounded-full" :class="session?.status === 'waiting_cs' ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400'"></span>
                            <span x-text="session?.status_label || 'Asisten AI'"></span>
                        </div>
                    </div>
                </div>
                <button
                    type="button"
                    @click="closeChat()"
                    aria-label="Tutup chat"
                    class="rounded-full bg-white/10 p-1.5 text-white hover:bg-white/20"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Shopee-Style "Chat dengan Agen (CS)" Escalation Bar -->
            <div class="mt-2.5 flex items-center justify-between gap-2 border-t border-white/10 pt-2.5">
                <template x-if="!session || session.status === 'bot'">
                    <button
                        type="button"
                        @click="requestAgent()"
                        :disabled="busy"
                        class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#00703C] px-3 py-1.5 text-[0.75rem] font-bold text-white transition-colors hover:bg-[#005A30]"
                    >
                        <i data-lucide="headphones" class="h-3.5 w-3.5"></i>
                        Chat dengan Agen (CS Manusia)
                    </button>
                </template>
                <template x-if="session && session.status === 'waiting_cs'">
                    <div class="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-400/20 px-3 py-1.5 text-[0.72rem] font-semibold text-amber-200">
                        <span class="h-2 w-2 animate-ping rounded-full bg-amber-300"></span>
                        Menunggu Agen CS masuk ke percakapan...
                    </div>
                </template>
                <template x-if="session && session.status === 'assigned_cs'">
                    <div class="flex w-full items-center justify-between rounded-xl bg-emerald-500/20 px-3 py-1.5 text-[0.72rem] font-semibold text-emerald-200">
                        <span>Terhubung langsung dengan CS</span>
                        <span class="font-mono-num text-[0.65rem] text-emerald-300">LIVE</span>
                    </div>
                </template>
                <template x-if="session && session.status === 'closed'">
                    <button
                        type="button"
                        @click="resetChat()"
                        class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-white/15 px-3 py-1.5 text-[0.75rem] font-semibold text-white hover:bg-white/25"
                    >
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                        Mulai Percakapan Baru
                    </button>
                </template>
            </div>
        </div>

        <!-- Messages List -->
        <div x-ref="chatFeed" class="flex-1 space-y-3 overflow-y-auto bg-[#F3F2F1] p-3.5">
            <template x-for="msg in messages" :key="msg.id">
                <div>
                    <!-- System Notice -->
                    <template x-if="msg.sender_type === 'system'">
                        <div class="mx-auto my-1 max-w-[92%] rounded-xl bg-white px-3 py-1.5 text-center text-[0.7rem] font-medium text-[#505A5F] shadow-2xs" x-text="msg.body"></div>
                    </template>

                    <!-- User Bubble -->
                    <template x-if="msg.sender_type === 'user'">
                        <div class="flex justify-end">
                            <div class="max-w-[82%] rounded-2xl rounded-br-sm bg-[#0B0C0C] px-3.5 py-2.5 text-[0.8rem] leading-relaxed text-white">
                                <p class="whitespace-pre-line" x-text="msg.body"></p>
                                <p class="mt-1 text-right text-[0.62rem] text-white/60" x-text="msg.time"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Bot or CS Bubble -->
                    <template x-if="msg.sender_type === 'bot' || msg.sender_type === 'cs'">
                        <div class="flex justify-start">
                            <div
                                class="max-w-[85%] rounded-2xl rounded-bl-sm border px-3.5 py-2.5 text-[0.8rem] leading-relaxed text-[#0B0C0C]"
                                :class="msg.sender_type === 'cs' ? 'border-[#00703C]/25 bg-[#E6F4EC]' : 'border-black/[0.08] bg-white'"
                            >
                                <p class="mb-1 text-[0.65rem] font-bold uppercase tracking-[0.04em]" :class="msg.sender_type === 'cs' ? 'text-[#005A30]' : 'text-[#1D70B8]'" x-text="msg.sender_name"></p>
                                <p class="whitespace-pre-line" x-text="msg.body"></p>
                                <p class="mt-1 text-[0.62rem] text-[#6F777B]" x-text="msg.time"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- Quick Prompts (Only in AI mode) -->
        <div x-show="!session || session.status === 'bot'" class="flex items-center gap-1.5 overflow-x-auto border-t border-black/[0.06] bg-white px-3 py-2">
            <button type="button" @click="sendQuick('Syarat dan tarif bikin SIM')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.7rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Syarat SIM</button>
            <button type="button" @click="sendQuick('Tarif resmi KTP hilang')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.7rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Tarif KTP</button>
            <button type="button" @click="sendQuick('Cara lapor pungli')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.7rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Cara Lapor</button>
            <button type="button" @click="sendQuick('Arti warna peta radar pungli')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.7rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Warna Peta</button>
        </div>

        <!-- Input Bar -->
        <form @submit.prevent="send()" class="flex items-center gap-2 border-t border-black/[0.08] bg-white p-2.5">
            <input
                type="text"
                x-model="draft"
                :disabled="busy || session?.status === 'closed'"
                placeholder="Ketik pesan Anda..."
                class="w-full rounded-xl border border-black/12 bg-[#F3F2F1] px-3 py-2 text-[0.825rem] text-[#0B0C0C] placeholder:text-[#6F777B] focus:border-[#0B0C0C] focus:bg-white focus:outline-none"
            >
            <button
                type="submit"
                :disabled="busy || !draft.trim() || session?.status === 'closed'"
                aria-label="Kirim pesan"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#00703C] text-white transition-colors hover:bg-[#005A30] disabled:opacity-40"
            >
                <i data-lucide="send" class="h-4 w-4"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('citizenLiveChat', (cfg) => ({
            open: false,
            busy: false,
            draft: '',
            token: localStorage.getItem('sakpintu_chat_token') || '',
            session: null,
            messages: [],
            pollTimer: null,

            async openChat() {
                this.open = true;
                await this.initSession();
                this.startPolling();
                this.$nextTick(() => {
                    window.refreshLucideIcons?.();
                    this.scrollBottom();
                });
            },

            closeChat() {
                this.open = false;
                this.stopPolling();
            },

            startPolling() {
                this.stopPolling();
                this.pollTimer = setInterval(() => this.poll(), 2500);
            },

            stopPolling() {
                if (this.pollTimer) {
                    clearInterval(this.pollTimer);
                    this.pollTimer = null;
                }
            },

            applyPayload(data) {
                if (!data?.session) return;
                const prevLen = this.messages.length;
                this.session = data.session;
                this.token = data.session.token;
                localStorage.setItem('sakpintu_chat_token', this.token);
                this.messages = data.messages || [];
                if (this.messages.length !== prevLen) {
                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        this.scrollBottom();
                    });
                }
            },

            async initSession() {
                try {
                    const res = await fetch(cfg.initUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ token: this.token }),
                    });
                    const data = await res.json();
                    this.applyPayload(data);
                } catch {}
            },

            async poll() {
                if (!this.open || !this.token) return;
                try {
                    const res = await fetch(`${cfg.pollUrl}?token=${encodeURIComponent(this.token)}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    this.applyPayload(data);
                } catch {}
            },

            sendQuick(text) {
                this.draft = text;
                this.send();
            },

            async send() {
                const body = this.draft.trim();
                if (!body || this.busy) return;
                this.busy = true;
                this.draft = '';
                try {
                    const res = await fetch(cfg.sendUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ body, token: this.token }),
                    });
                    const data = await res.json();
                    this.applyPayload(data);
                } finally {
                    this.busy = false;
                }
            },

            async requestAgent() {
                if (this.busy) return;
                this.busy = true;
                try {
                    const res = await fetch(cfg.requestAgentUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ token: this.token }),
                    });
                    const data = await res.json();
                    this.applyPayload(data);
                    this.$nextTick(() => window.refreshLucideIcons?.());
                } finally {
                    this.busy = false;
                }
            },

            async resetChat() {
                this.busy = true;
                try {
                    const res = await fetch(cfg.resetUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ token: this.token }),
                    });
                    const data = await res.json();
                    this.applyPayload(data);
                    this.$nextTick(() => window.refreshLucideIcons?.());
                } finally {
                    this.busy = false;
                }
            },

            scrollBottom() {
                const el = this.$refs.chatFeed;
                if (el) el.scrollTop = el.scrollHeight;
            },
        }));
    });
</script>
