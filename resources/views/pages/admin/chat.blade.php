@extends('layouts.admin')

@section('title', 'Live Chat CS - SAKPINTU')

@section('content')
    <section
        x-data="adminLiveChat({
            sessionsUrl: '{{ route('admin.chat.sessions') }}',
            chatBaseUrl: '{{ url('/admin/api/chat/sessions') }}',
            csrf: '{{ csrf_token() }}',
            laporUrl: '{{ route('portal.warga.create') }}',
        })"
        class="grid min-h-0 flex-1 grid-cols-1 gap-3 lg:gap-4 lg:grid-cols-12"
    >
        <!-- Left Column (4 cols): Queue List with Status Filter Tabs -->
        <div
            :class="mobileChatOpen ? 'hidden lg:flex' : 'flex'"
            class="min-h-0 flex-col overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs lg:col-span-4"
        >
            <div class="border-b border-black/[0.06] px-4 py-3.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-[0.95rem] font-extrabold text-[#111827]">Antrean Live Chat</h2>
                    <span class="shrink-0 rounded-full bg-[#EDF7F2] px-2 py-0.5 text-[0.66rem] font-bold text-[#0F4C3A]">Auto-sync</span>
                </div>
                <p class="mt-0.5 text-[0.7rem] text-[#6B7280]">Menampilkan pesan terakhir dari warga</p>

                <!-- Queue Filter Tabs: Menunggu · Aktif · Selesai (44px touch target on mobile) -->
                <div class="mt-3 grid grid-cols-3 gap-1 rounded-xl bg-[#F4F5F7] p-1">
                    <button
                        type="button"
                        @click="queueFilter = 'waiting'"
                        :class="queueFilter === 'waiting' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-medium hover:text-[#111827]'"
                        class="min-h-[44px] whitespace-nowrap rounded-lg px-1.5 py-2 text-[0.74rem] transition-all sm:px-2 lg:min-h-[36px] lg:py-1.5"
                    >
                        Menunggu (<span x-text="countByFilter('waiting')"></span>)
                    </button>
                    <button
                        type="button"
                        @click="queueFilter = 'active'"
                        :class="queueFilter === 'active' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-medium hover:text-[#111827]'"
                        class="min-h-[44px] whitespace-nowrap rounded-lg px-1.5 py-2 text-[0.74rem] transition-all sm:px-2 lg:min-h-[36px] lg:py-1.5"
                    >
                        Aktif (<span x-text="countByFilter('active')"></span>)
                    </button>
                    <button
                        type="button"
                        @click="queueFilter = 'closed'"
                        :class="queueFilter === 'closed' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-medium hover:text-[#111827]'"
                        class="min-h-[44px] whitespace-nowrap rounded-lg px-1.5 py-2 text-[0.74rem] transition-all sm:px-2 lg:min-h-[36px] lg:py-1.5"
                    >
                        Selesai (<span x-text="countByFilter('closed')"></span>)
                    </button>
                </div>
            </div>

            <ul class="flex-1 divide-y divide-black/[0.06] overflow-y-auto">
                <template x-for="s in filteredSessions()" :key="s.id">
                    <li
                        @click="selectSession(s.id)"
                        class="cursor-pointer border-l-2 p-3.5 transition-colors hover:bg-[#F6F7F5]"
                        :class="activeSessionId === s.id ? 'border-l-[#0F4C3A] bg-[#EDF7F2]/55' : 'border-l-transparent'"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <p class="truncate text-[0.84rem] font-bold text-[#111827]" x-text="s.visitor_name"></p>
                            <span
                                class="shrink-0 rounded-full px-2 py-0.5 text-[0.64rem] font-bold"
                                :class="s.status === 'waiting_cs' ? 'bg-red-100 text-red-800' : (s.status === 'assigned_cs' ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#6B7280]')"
                                x-text="s.status_label"
                            ></span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-[0.75rem] leading-snug text-[#4B5563]" x-text="s.last_message || 'Belum ada pesan warga'"></p>
                        <p class="mt-1 text-[0.64rem] font-medium text-[#94A3B8]" x-text="s.last_time"></p>
                    </li>
                </template>
                <li x-show="filteredSessions().length === 0" class="p-8 text-center text-[0.8rem] text-[#6B7280]">
                    Tidak ada sesi di kategori ini.
                </li>
            </ul>
        </div>

        <!-- Right Column (8 cols): Clean White-Header Chat Room -->
        <div
            :class="mobileChatOpen ? 'flex' : 'hidden lg:flex'"
            class="min-h-0 flex-col overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs lg:col-span-8"
        >
            <template x-if="!activeSession">
                <div class="flex flex-1 flex-col items-center justify-center p-8 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0F4C3A]">
                        <i data-lucide="headphones" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-[0.95rem] font-bold text-[#111827]">Pilih Percakapan di Antrean</p>
                    <p class="mt-1 max-w-sm text-[0.8rem] text-[#6B7280]">Klik sesi <strong>Menunggu Agen CS</strong> untuk mengambil alih chat dari Saka AI.</p>
                </div>
            </template>

            <template x-if="activeSession">
                <div class="flex min-h-0 h-full flex-col">
                    <!-- Clean White Header with Green Active Dot + Clear "Akhiri Sesi" Confirmation -->
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-white px-3 py-2.5 sm:px-5 sm:py-3">
                        <div class="flex min-w-0 flex-1 items-center gap-2">
                            <button
                                type="button"
                                @click="mobileChatOpen = false; closeConfirmOpen = false"
                                aria-label="Kembali ke antrean chat"
                                class="inline-flex min-h-[44px] shrink-0 items-center gap-1 rounded-xl border border-black/10 bg-[#FAFAF7] px-3 py-2 text-[0.78rem] font-bold text-[#0F4C3A] active:scale-95 lg:hidden"
                            >
                                <span>&larr; Antrean</span>
                            </button>
                            <span class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EDF7F2] text-[0.8rem] font-bold text-[#0F4C3A] sm:flex" x-text="(activeSession.visitor_name || 'W').slice(0, 1).toUpperCase()"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[0.88rem] font-bold text-[#111827] sm:text-[0.9rem]" x-text="activeSession.visitor_name"></p>
                                <p class="flex items-center gap-1.5 truncate text-[0.72rem] text-[#6B7280]">
                                    <span
                                        class="h-2 w-2 shrink-0 rounded-full"
                                        :class="activeSession.status === 'assigned_cs' ? 'bg-[#10B981]' : (activeSession.status === 'waiting_cs' ? 'bg-amber-500' : 'bg-[#9CA3AF]')"
                                    ></span>
                                    <span class="truncate" x-text="activeSession.status === 'assigned_cs' ? 'Aktif · ' + (activeSession.assigned_cs_name || 'CS') : activeSession.status_label"></span>
                                </p>
                            </div>
                        </div>

                        <div class="relative flex shrink-0 items-center gap-1.5 sm:gap-2" @click.outside="closeConfirmOpen = false">
                            <button
                                x-show="activeSession.status === 'waiting_cs' || activeSession.status === 'bot'"
                                type="button"
                                @click="claimActive()"
                                class="btn-gov min-h-[44px] whitespace-nowrap px-3.5 py-2 text-[0.76rem] font-semibold lg:min-h-[38px]"
                            >
                                Ambil Alih
                            </button>
                            <button
                                x-show="activeSession.status !== 'closed'"
                                type="button"
                                @click="closeConfirmOpen = !closeConfirmOpen"
                                class="min-h-[44px] whitespace-nowrap rounded-xl border border-red-200 bg-white px-3 py-2 text-[0.76rem] font-semibold text-red-700 transition-colors hover:bg-red-50 lg:min-h-[38px]"
                            >
                                Akhiri Sesi
                            </button>

                            <!-- Confirmation Popover before Closing Session -->
                            <div
                                x-show="closeConfirmOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                role="dialog"
                                aria-label="Konfirmasi akhiri sesi chat"
                                class="absolute top-full right-0 z-40 mt-2 w-64 rounded-2xl border border-red-200 bg-white p-3.5 shadow-[0_18px_38px_-12px_rgba(180,35,24,0.22)]"
                            >
                                <p class="text-[0.8rem] font-extrabold text-[#111827]">Akhiri sesi live chat?</p>
                                <p class="mt-1 text-[0.72rem] leading-relaxed text-[#6B7280]">
                                    Percakapan dengan <strong class="text-[#111827]" x-text="activeSession.visitor_name"></strong> akan ditandai selesai.
                                </p>
                                <div class="mt-3 flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        @click="closeConfirmOpen = false"
                                        class="min-h-[40px] rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] px-3 py-1.5 text-[0.74rem] font-bold text-[#374151] hover:bg-[#F3F4F6]"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        @click="closeConfirmOpen = false; closeActive()"
                                        class="min-h-[40px] rounded-xl bg-[#D4351C] px-3.5 py-1.5 text-[0.74rem] font-bold text-white hover:bg-red-700"
                                    >
                                        Ya, Akhiri
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message Feed: Citizen Left (White), Saka AI Left (Soft Sage), CS Right (Deep Green #0F4C3A), CS POV System Pill -->
                    <div x-ref="adminFeed" class="flex-1 space-y-3 overflow-y-auto bg-[#F6F7F5] p-3.5 sm:p-5">
                        <template x-for="m in activeMessages" :key="m.id">
                            <div>
                                <!-- System Notification (CS POV) -->
                                <template x-if="m.sender_type === 'system'">
                                    <div class="flex justify-center py-1">
                                        <span
                                            class="inline-flex max-w-[92%] items-center justify-center gap-1.5 rounded-xl border border-black/[0.08] bg-white px-3 py-1 text-center text-[0.7rem] font-medium text-[#59635E] shadow-2xs sm:rounded-full"
                                            x-text="formatSystemBody(m)"
                                        ></span>
                                    </div>
                                </template>

                                <!-- Citizen Bubble (Left, White + Thin Border) -->
                                <template x-if="m.sender_type === 'user'">
                                    <div class="flex justify-start">
                                        <div class="max-w-[85%] rounded-2xl rounded-bl-sm border border-black/[0.08] bg-white px-3.5 py-2.5 text-[0.82rem] text-[#111827] shadow-2xs sm:max-w-[75%] lg:max-w-[70%]">
                                            <p class="mb-0.5 text-[0.65rem] font-bold tracking-wide text-[#6B7280] uppercase" x-text="m.sender_name"></p>
                                            <p class="leading-relaxed whitespace-pre-line" x-text="m.body"></p>
                                            <p class="mt-1 text-[0.62rem] text-[#94A3B8]" x-text="m.time"></p>
                                        </div>
                                    </div>
                                </template>

                                <!-- Saka AI Bubble (Left, Distinct Soft Sage + Bot Icon) -->
                                <template x-if="m.sender_type === 'bot'">
                                    <div class="flex justify-start">
                                        <div class="max-w-[85%] rounded-2xl rounded-bl-sm border border-[#007E44]/20 bg-[#EDF7F2] px-3.5 py-2.5 text-[0.82rem] text-[#0F4C3A] sm:max-w-[75%] lg:max-w-[70%]">
                                            <p class="mb-1 flex items-center gap-1.5 text-[0.65rem] font-bold tracking-wide text-[#006636] uppercase">
                                                <i data-lucide="bot" class="h-3.5 w-3.5"></i>
                                                <span x-text="m.sender_name || 'Saka AI'"></span>
                                            </p>
                                            <p class="leading-relaxed whitespace-pre-line text-[#161B18]" x-text="m.body"></p>
                                            <p class="mt-1 text-[0.62rem] text-[#59635E]" x-text="m.time"></p>
                                        </div>
                                    </div>
                                </template>

                                <!-- CS Reply Bubble (Right, Deep Green #0F4C3A) -->
                                <template x-if="m.sender_type === 'cs'">
                                    <div class="flex justify-end">
                                        <div class="max-w-[85%] rounded-2xl rounded-br-sm bg-[#0F4C3A] px-3.5 py-2.5 text-[0.82rem] text-white shadow-xs sm:max-w-[75%] lg:max-w-[70%]">
                                            <p class="mb-0.5 text-[0.65rem] font-bold tracking-wide text-[#D9F99D] uppercase" x-text="m.sender_name"></p>
                                            <p class="leading-relaxed whitespace-pre-line" x-text="m.body"></p>
                                            <p class="mt-1 text-right text-[0.62rem] text-white/70" x-text="m.time"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Quick Replies Bar + Reply Input -->
                    <div class="shrink-0 border-t border-black/[0.06] bg-white px-3 pt-2 pb-2.5 sm:pt-2.5 sm:pb-3">
                        <div x-show="activeSession.status !== 'closed'" class="scrollbar-none mb-2 flex flex-nowrap items-center gap-1.5 overflow-x-auto pb-0.5 sm:flex-wrap sm:overflow-visible">
                            <span class="mr-0.5 shrink-0 text-[0.7rem] font-bold tracking-wider text-[#9CA3AF] uppercase">Cepat:</span>
                            <button
                                type="button"
                                @click="applyQuickReply('Sesuai UU No. 24 Tahun 2013, penerbitan e-KTP dan KK resmi gratis Rp 0. Jangan bayar pungutan di luar loket resmi.')"
                                class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border border-[#007E44]/20 bg-[#EDF7F2] px-3 py-1.5 text-[0.74rem] font-semibold text-[#0F4C3A] transition-colors hover:bg-[#D9ECE3] lg:min-h-[34px] lg:py-1"
                            >
                                Info e-KTP Gratis (Rp 0)
                            </button>
                            <button
                                type="button"
                                @click="applyQuickReply('Silakan buat tiket laporan resmi di menu Buat Laporan (/portal-warga/lapor) agar langsung diteruskan ke Propam / Inspektorat.')"
                                class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border border-[#007E44]/20 bg-[#EDF7F2] px-3 py-1.5 text-[0.74rem] font-semibold text-[#0F4C3A] transition-colors hover:bg-[#D9ECE3] lg:min-h-[34px] lg:py-1"
                            >
                                Kirim Tautan Form Laporan
                            </button>
                            <button
                                type="button"
                                @click="applyQuickReply('Baik Kak, mohon sebutkan nama instansi/loket serta perkiraan waktu kejadian agar saya bantu siapkan laporan resminya.')"
                                class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border border-black/10 bg-[#FAFAF7] px-3 py-1.5 text-[0.74rem] font-semibold text-[#374151] transition-colors hover:bg-[#E5E7EB] lg:min-h-[34px] lg:py-1"
                            >
                                Bantu Buat Tiket
                            </button>
                        </div>

                        <form @submit.prevent="sendReply()" class="flex items-center gap-2">
                            <input
                                type="text"
                                x-ref="replyInput"
                                x-model="replyDraft"
                                :disabled="activeSession.status === 'closed'"
                                :placeholder="activeSession.status === 'closed' ? 'Sesi chat ini sudah diakhiri.' : 'Ketik balasan CS ke warga...'"
                                class="w-full rounded-xl border border-black/15 bg-[#F6F7F5] px-3.5 py-2.5 text-[16px] focus:border-[#0F4C3A] focus:bg-white focus:outline-none disabled:opacity-60 sm:text-[0.85rem]"
                            >
                            <button
                                type="submit"
                                :disabled="!replyDraft.trim() || activeSession.status === 'closed'"
                                class="btn-gov min-h-[44px] shrink-0 px-4 py-2.5 text-[0.82rem] disabled:opacity-40 sm:px-5"
                            >
                                Kirim
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminLiveChat', (cfg) => ({
            sessions: [],
            queueFilter: 'waiting',
            activeSessionId: null,
            activeSession: null,
            activeMessages: [],
            replyDraft: '',
            mobileChatOpen: false,
            closeConfirmOpen: false,
            pollTimer: null,

            init() {
                this.fetchSessions(true);
                this.pollTimer = setInterval(() => {
                    this.fetchSessions(false);
                    if (this.activeSessionId) {
                        this.fetchMessages(this.activeSessionId);
                    }
                }, 2500);
            },

            countByFilter(filter) {
                if (filter === 'waiting') return this.sessions.filter(s => s.status === 'waiting_cs' || s.status === 'bot').length;
                if (filter === 'active') return this.sessions.filter(s => s.status === 'assigned_cs').length;
                return this.sessions.filter(s => s.status === 'closed').length;
            },

            filteredSessions() {
                return this.sessions.filter(s => {
                    if (this.queueFilter === 'waiting') return s.status === 'waiting_cs' || s.status === 'bot';
                    if (this.queueFilter === 'active') return s.status === 'assigned_cs';
                    return s.status === 'closed';
                });
            },

            formatSystemBody(m) {
                const body = m.body || '';
                const suffix = m.time ? ' · ' + m.time : '';
                if (body.includes('telah bergabung')) {
                    return 'Anda mengambil alih percakapan dari Saka AI' + suffix;
                }
                if (body.includes('telah selesai') || body.includes('memulai chat baru')) {
                    return 'Sesi live chat telah Anda akhiri' + suffix;
                }
                return body + suffix;
            },

            applyQuickReply(text) {
                this.replyDraft = text;
                this.$nextTick(() => this.$refs.replyInput?.focus());
            },

            async fetchSessions(initial = false) {
                try {
                    const res = await fetch(cfg.sessionsUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    this.sessions = data.sessions || [];
                    if (initial && this.sessions.length > 0) {
                        if (this.countByFilter('waiting') === 0 && this.countByFilter('active') > 0) {
                            this.queueFilter = 'active';
                        } else if (this.countByFilter('waiting') === 0 && this.countByFilter('active') === 0) {
                            this.queueFilter = 'closed';
                        }
                        const firstMatch = this.filteredSessions()[0] || this.sessions[0];
                        if (firstMatch && window.innerWidth >= 1024) {
                            this.selectSession(firstMatch.id, false);
                        }
                    }
                } catch {}
            },

            async selectSession(id, openMobile = true) {
                this.activeSessionId = id;
                if (openMobile) this.mobileChatOpen = true;
                await this.fetchMessages(id);
                this.$nextTick(() => this.scrollBottom());
            },

            async fetchMessages(id) {
                try {
                    const res = await fetch(`${cfg.chatBaseUrl}/${id}`, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    const prevLen = this.activeMessages.length;
                    this.activeSession = data.session;
                    this.activeMessages = data.messages || [];
                    if (this.activeMessages.length !== prevLen) {
                        this.$nextTick(() => this.scrollBottom());
                    }
                } catch {}
            },

            async claimActive() {
                if (!this.activeSessionId) return;
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/claim`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.queueFilter = 'active';
                this.fetchSessions(false);
                this.$nextTick(() => this.scrollBottom());
            },

            async sendReply() {
                const body = this.replyDraft.trim();
                if (!body || !this.activeSessionId) return;
                this.replyDraft = '';
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/reply`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({ body }),
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.fetchSessions(false);
                this.$nextTick(() => this.scrollBottom());
            },

            async closeActive() {
                if (!this.activeSessionId) return;
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/close`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.fetchSessions(false);
            },

            scrollBottom() {
                const el = this.$refs.adminFeed;
                if (el) el.scrollTop = el.scrollHeight;
            },
        }));
    });
</script>
@endpush
