@php
    $isMapsPage = request()->routeIs('maps', 'portal.warga.maps') || request()->is('peta*');
@endphp

<!-- Unified Bottom-Right Widget: Saka (Asisten AI & Suara) + Live Chat Agen CS -->
<div
    x-data="sakaLiveAssistant({
        chatUrl: '{{ route('saka.chat') }}',
        ttsUrl: '{{ route('saka.tts') }}',
        csInitUrl: '{{ route('chat.init') }}',
        csPollUrl: '{{ route('chat.poll') }}',
        csSendUrl: '{{ route('chat.send') }}',
        csRequestAgentUrl: '{{ route('chat.request_agent') }}',
        csResetUrl: '{{ route('chat.reset') }}',
        csrfToken: '{{ csrf_token() }}',
        currentUserId: '{{ auth()->id() ?? 'guest' }}',
    })"
    @open-sakpintu-chat.window="openPanel()"
    @open-saka-assistant.window="openPanel('ai')"
    @toggle-saka-voice.window="toggleLiveVoice()"
    :class="panelOpen ? 'z-[9996]' : 'z-40'"
    class="no-print fixed right-4 bottom-[4.75rem] max-w-[95vw] sm:right-6 lg:right-6 lg:bottom-6"
>
    @unless ($isMapsPage)
        <!-- 1. CLEAN SINGLE FLOATING LAUNCHER (Compact 48px FAB on Mobile to avoid overlap, Full Pill on sm+) -->
        <div
            x-show="!panelOpen && !guidingActive"
            class="flex items-center justify-end"
        >
            <button
                type="button"
                @click="openPanel()"
                aria-label="Tanya Saka AI & Live Chat CS"
                title="Tanya Saka AI & Live Chat CS"
                class="group inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#0B5338] text-white shadow-lg shadow-[#0B5338]/25 ring-2 ring-white/90 transition-all duration-200 hover:bg-[#083F2A] hover:shadow-xl active:scale-[0.98] sm:h-auto sm:w-auto sm:gap-2.5 sm:px-4 sm:py-2.5 sm:ring-0"
            >
                <!-- Left: Bright Green Saka Robot Avatar + Online Indicator Dot -->
                <span class="relative flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#10B981] p-1 shadow-xs">
                    <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                        <path d="M18 3.5V7" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
                        <circle cx="18" cy="2.8" r="2" fill="#D1FAE5"/>
                        <rect x="4" y="7.5" width="28" height="22" rx="10" fill="#10B981" stroke="#FFFFFF" stroke-width="1.6"/>
                        <rect x="9" y="13.5" width="18" height="10.5" rx="5" fill="#064E3B"/>
                        <circle cx="14.5" cy="18.2" r="1.8" fill="#6EE7B7"/>
                        <circle cx="21.5" cy="18.2" r="1.8" fill="#6EE7B7"/>
                    </svg>
                    <span class="absolute -right-0.5 -bottom-0.5 h-2.5 w-2.5 rounded-full border-2 border-[#0B5338] bg-[#34D399]"></span>
                </span>

                <!-- Center: Crisp Single-Line Label (sm+ only so mobile CTA/metrics stay unobstructed) -->
                <span class="hidden whitespace-nowrap text-[0.8125rem] font-semibold tracking-[-0.01em] text-white sm:inline sm:text-sm">
                    Tanya Saka AI
                </span>

                <!-- Right: Thin Translucent White Soundwave Icon (sm+ only) -->
                <svg class="hidden h-4 w-4 shrink-0 text-white/75 transition-colors group-hover:text-white sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 10v3"/>
                    <path d="M6 6v11"/>
                    <path d="M10 3v18"/>
                    <path d="M14 8v7"/>
                    <path d="M18 5v13"/>
                    <path d="M22 10v3"/>
                </svg>
            </button>
        </div>
    @endunless

    <!-- 2. FLOATING MINI VOICE PILL (Active while Spotlight Guide is running) -->
    <div
        x-show="guidingActive && !panelOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="flex items-center gap-2 rounded-full border border-black/15 bg-white/95 py-1.5 pr-2 pl-1.5 shadow-[0_16px_36px_-10px_rgba(11,12,12,0.3)] backdrop-blur-md"
    >
        <button
            type="button"
            @click="openPanel('ai')"
            aria-label="Perluas panel Saka"
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#00703C] p-1"
        >
            <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                <rect x="4" y="6" width="28" height="24" rx="11" fill="#10B981" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                <rect x="9" y="12.5" width="18" height="11.5" rx="5.5" fill="#0B1F17"/>
                <circle class="saka-eye" cx="14.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <circle class="saka-eye" cx="21.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <rect x="15" y="20.6" width="6" height="2" rx="1" fill="#34D399" :class="state === 'speaking' ? 'saka-mouth-speaking' : ''"/>
            </svg>
        </button>

        <div class="max-w-[130px] min-w-0 leading-tight sm:max-w-[180px]">
            <p class="truncate text-[0.7rem] font-extrabold text-[#005A30]" x-text="'Saka · ' + stateLabel()"></p>
            <p class="truncate text-[0.68rem] text-[#505A5F]" x-text="activeStep?.title || subtitle"></p>
        </div>

        <button
            type="button"
            @click="pushToTalk()"
            :aria-label="state === 'listening' ? 'Berhenti mendengarkan' : 'Bicara ke Saka'"
            :class="state === 'listening' ? 'bg-red-600 text-white' : 'bg-[#00703C] text-white hover:bg-[#005A30]'"
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full transition-colors"
        >
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                <line x1="12" x2="12" y1="19" y2="22"/>
            </svg>
        </button>

        <button
            type="button"
            @click="clearGuide(true)"
            aria-label="Tutup panduan"
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F3F2F1] text-[#505A5F] hover:bg-black/10 hover:text-[#111827]"
        >
            <i data-lucide="x" class="h-3.5 w-3.5"></i>
        </button>
    </div>

    <!-- 3. UNIFIED ASSISTANT & LIVE CS WINDOW -->
    <div
        x-show="panelOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-sheet-dismiss="closePanel()"
        class="flex h-[580px] max-h-[85dvh] w-[460px] max-w-[95vw] flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xl sm:w-[480px]"
    >
        <!-- 1. HEADER UTAMA (Hijau Emerald Tua #0B5338) -->
        <div
            class="shrink-0 px-4 py-3.5 text-white transition-colors duration-200"
            :class="mode === 'cs' ? 'bg-[#0F172A]' : 'bg-[#0B5338]'"
        >
            <div data-sheet-handle class="mx-auto mb-2 h-1 w-9 cursor-grab rounded-full bg-white/30 lg:hidden"></div>

            <div class="flex items-center justify-between gap-2 sm:gap-3">
                <!-- Sisi Kiri: Avatar Bulat + Judul Truncate Aman + Subjudul -->
                <div class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3">
                    <template x-if="mode === 'ai'">
                        <div
                            class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/25 bg-emerald-500/20 p-1 shadow-xs transition-transform sm:h-11 sm:w-11 sm:p-1.5"
                            :class="state === 'listening' ? 'scale-105 ring-2 ring-emerald-200/80' : (state === 'speaking' ? 'scale-[1.03] ring-2 ring-white/70' : '')"
                        >
                            <svg class="h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                <path d="M18 3.5V6.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                                <circle cx="18" cy="2.8" r="1.9" :fill="state === 'listening' ? '#FDE047' : (state === 'thinking' ? '#93C5FD' : '#D1FAE5')"/>
                                <rect x="4" y="7.2" width="28" height="22.5" rx="10" fill="#10B981" stroke="#FFFFFF" stroke-width="1.5"/>
                                <rect x="8.8" y="13.2" width="18.4" height="11" rx="5.2" fill="#064E3B"/>
                                <circle class="saka-eye" cx="14.3" cy="18" :r="state === 'listening' ? 2.1 : 1.75" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                                <circle class="saka-eye" cx="21.7" cy="18" :r="state === 'listening' ? 2.1 : 1.75" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                                <rect x-show="state === 'speaking'" class="saka-mouth-speaking" x="14.8" y="20.4" width="6.4" height="2.4" rx="1.2" fill="#34D399"/>
                            </svg>
                            <!-- Online Active Dot -->
                            <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full bg-[#22C55E] ring-2 ring-[#0B5338] sm:h-3 sm:w-3"></span>
                        </div>
                    </template>
                    <template x-if="mode === 'cs'">
                        <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/25 bg-emerald-500/20 text-white sm:h-11 sm:w-11">
                            <i data-lucide="headphones" class="h-4 w-4 sm:h-5 sm:w-5"></i>
                            <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full bg-[#22C55E] ring-2 ring-[#0F172A] sm:h-3 sm:w-3"></span>
                        </span>
                    </template>

                    <div class="min-w-0 flex-1 pr-1 leading-tight">
                        <p
                            class="truncate text-[14px] leading-tight font-bold text-white sm:text-[15px]"
                            x-text="mode === 'cs' ? (csSession?.assigned_cs_name || 'Agen CS SAKPINTU') : 'Saka · Asisten AI SAKPINTU'"
                        ></p>
                        <p
                            class="mt-0.5 truncate text-[11px] text-emerald-100/85 sm:text-xs"
                            x-text="mode === 'ai' && state === 'idle' ? 'Asisten AI & Suara Aktif' : stateLabel()"
                        ></p>
                    </div>
                </div>

                <!-- Sisi Kanan: Pill Suara + Bulat Reset + Bulat Tutup (X) -->
                <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                    <button
                        x-show="mode === 'ai'"
                        type="button"
                        @click="toggleLiveVoice()"
                        :title="handsFree ? 'Matikan Mode Suara Live' : 'Aktifkan Mode Suara Live'"
                        :class="handsFree ? 'border-red-300 bg-red-500 text-white' : 'border-white/30 bg-white/5 text-white hover:bg-white/15'"
                        class="flex items-center gap-1.5 rounded-full border px-2.5 py-1.5 text-[11px] font-medium transition-colors sm:px-3 sm:text-xs"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" x2="12" y1="19" y2="22"/>
                        </svg>
                        <span x-text="handsFree ? 'Stop' : 'Suara'"></span>
                    </button>
                    <button
                        type="button"
                        @click="resetConversation()"
                        :disabled="busy || csBusy"
                        title="Mulai percakapan baru"
                        aria-label="Mulai percakapan baru"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/30 bg-white/5 text-white transition-colors hover:bg-white/15 disabled:opacity-50"
                    >
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    </button>
                    <button
                        type="button"
                        @click="closePanel()"
                        aria-label="Tutup asisten"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/30 bg-white/5 text-white transition-colors hover:bg-white/15"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <!-- Live Audio Visualizer Bar (Shown when Voice is active in AI mode) -->
            <div
                x-show="mode === 'ai' && (handsFree || state === 'listening' || state === 'speaking')"
                x-cloak
                class="mt-3 flex items-center justify-between gap-2 rounded-xl border border-white/20 bg-black/20 px-3 py-1.5"
            >
                <div class="flex h-5 items-center gap-1" aria-hidden="true">
                    <template x-for="(lv, bIdx) in bars" :key="bIdx">
                        <span
                            class="w-1 rounded-full bg-emerald-200 transition-transform duration-75"
                            :style="`height: 18px; transform: scaleY(${state === 'listening' ? lv : (state === 'speaking' ? (0.35 + ((bIdx % 3) * 0.22)) : 0.18)});`"
                        ></span>
                    </template>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-semibold text-emerald-100" x-text="state === 'listening' ? 'Silakan bicara...' : (state === 'speaking' ? 'Saka berbicara' : 'Mode Suara Aktif')"></span>
                    <button
                        type="button"
                        @click="stopVoice()"
                        class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-bold text-white hover:bg-white/30"
                    >
                        Diam
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. BAR BANTUAN LANGSUNG / HANDOFF CS (Hijau Mint Lembut #E8F5EF) -->
        <div class="shrink-0 border-b border-emerald-200/80 bg-[#E8F5EF] px-4 py-2.5">
            <template x-if="mode === 'ai'">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <i data-lucide="headphones" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                        <span class="truncate text-sm font-medium text-slate-800">Butuh bantuan langsung?</span>
                    </div>
                    <button
                        type="button"
                        @click="escalateToCs()"
                        :disabled="csBusy"
                        class="flex shrink-0 items-center gap-1.5 rounded-full border border-[#0B5338] bg-white/60 px-3.5 py-1 text-xs font-semibold text-[#0B5338] transition hover:bg-[#0B5338] hover:text-white disabled:opacity-50"
                    >
                        <i data-lucide="headphones" class="h-3.5 w-3.5"></i>
                        <span>Alihkan ke Agen CS</span>
                    </button>
                </div>
            </template>

            <template x-if="mode === 'cs'">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex min-w-0 flex-1 items-center gap-2 text-xs font-semibold text-[#0B5338]">
                        <span class="h-2 w-2 shrink-0 rounded-full" :class="csSession?.status === 'assigned_cs' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500 animate-pulse'"></span>
                        <span class="truncate" x-text="csSession?.status === 'assigned_cs' ? 'Terhubung dengan Agen CS · LIVE' : (csSession?.status === 'closed' ? 'Sesi CS ditutup' : 'Menunggu Agen CS masuk...')"></span>
                    </div>
                    <button
                        type="button"
                        @click="switchToAiMode()"
                        class="shrink-0 rounded-full border border-[#0B5338] bg-white px-3 py-1 text-xs font-semibold text-[#0B5338] transition-colors hover:bg-[#0B5338] hover:text-white"
                    >
                        ← Saka AI
                    </button>
                </div>
            </template>
        </div>

        <!-- 3. AREA PERCAKAPAN & BUBBLE CHAT (#F7F9F8) -->
        <div x-ref="chatFeed" data-sheet-scroll class="flex-1 space-y-3 overflow-y-auto bg-[#F7F9F8] p-4">
            <!-- Saka AI Conversation History -->
            <template x-for="msg in aiMessages" :key="msg.id">
                <div>
                    <!-- Bubble Pesan Pengguna (User) -->
                    <template x-if="msg.role === 'user'">
                        <div class="flex justify-end">
                            <div class="max-w-[85%] rounded-2xl rounded-br-sm bg-[#0B5338] px-4 py-3 text-[15px] leading-relaxed text-white shadow-xs">
                                <p class="whitespace-pre-line break-words" x-text="msg.text"></p>
                                <p class="mt-1.5 text-right text-xs text-emerald-100/75" x-text="msg.time"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Bubble Pesan Asisten (Saka AI) -->
                    <template x-if="msg.role === 'bot'">
                        <div class="flex flex-col items-start gap-2">
                            <div class="max-w-[85%] rounded-2xl rounded-bl-sm border border-slate-200/75 bg-white p-4 shadow-sm">
                                <!-- Baris Label Atas: Mini Robot + SAKA · ASISTEN AI -->
                                <div class="flex items-center gap-1.5">
                                    <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#10B981] p-[2px]">
                                        <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                            <rect x="4" y="7" width="28" height="22" rx="9" fill="#10B981" stroke="#FFFFFF" stroke-width="2.2"/>
                                            <rect x="9.5" y="13.5" width="17" height="9.5" rx="4.5" fill="#064E3B"/>
                                            <circle cx="14.8" cy="18.2" r="1.9" fill="#6EE7B7"/>
                                            <circle cx="21.2" cy="18.2" r="1.9" fill="#6EE7B7"/>
                                        </svg>
                                    </span>
                                    <p class="text-xs font-bold tracking-wide text-[#0B5338] uppercase">SAKA · ASISTEN AI</p>
                                </div>

                                <!-- Isi Teks Pesan (Nyaman Dibaca Semua Usia) -->
                                <div
                                    class="mt-2 whitespace-pre-line break-words text-[15px] leading-[1.6] text-slate-800 [&_strong]:font-bold [&_em]:italic"
                                    x-html="formatBody(msg.text)"
                                ></div>

                                <!-- Stempel Waktu + Feedback -->
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <button
                                        x-show="mode === 'ai' && msg.id !== 'saka-welcome' && !msg.unsatisfied"
                                        type="button"
                                        @click="markUnsatisfied(msg)"
                                        class="text-xs font-medium text-slate-400 underline decoration-dotted hover:text-red-600"
                                    >
                                        Kurang membantu?
                                    </button>
                                    <span class="ml-auto text-right text-xs text-slate-400" x-text="msg.time"></span>
                                </div>
                            </div>

                            <!-- Automatic or Feedback-Triggered Escalation CTA -->
                            <div
                                x-show="mode === 'ai' && msg.suggestEscalation"
                                x-cloak
                                class="max-w-[88%] rounded-2xl border border-[#0B5338]/20 bg-[#E8F5EF] px-4 py-3 text-sm text-slate-800"
                            >
                                <p class="font-semibold text-[#0B5338]">Butuh bantuan langsung dari petugas?</p>
                                <button
                                    type="button"
                                    @click="escalateToCs()"
                                    :disabled="csBusy"
                                    class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#0B5338] px-3.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-[#083F2A]"
                                >
                                    <i data-lucide="headphones" class="h-3.5 w-3.5"></i>
                                    <span>Alihkan ke Agen CS</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Live Interim Speech Caption -->
            <div
                x-show="interimText"
                x-cloak
                class="rounded-2xl border border-[#0B5338]/20 bg-[#E8F5EF] px-4 py-2.5 text-sm font-medium text-[#0B5338]"
            >
                <span class="font-bold">Mendengarkan:</span> <span x-text="interimText"></span>
            </div>

            <!-- Handover Divider + Live CS Messages (Shown when escalated to CS!) -->
            <template x-if="mode === 'cs'">
                <div class="space-y-3 pt-1">
                    <div class="flex items-center gap-2 py-1">
                        <span class="h-px flex-1 bg-slate-200"></span>
                        <span class="rounded-full bg-[#0F172A] px-3 py-0.5 text-xs font-semibold text-white">
                            Mode Live Chat Agen CS
                        </span>
                        <span class="h-px flex-1 bg-slate-200"></span>
                    </div>

                    <template x-for="msg in csMessages" :key="'cs-' + msg.id">
                        <div>
                            <template x-if="msg.sender_type === 'system'">
                                <div class="mx-auto my-1 max-w-[94%] rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-center text-xs font-medium whitespace-pre-line text-slate-600 shadow-2xs" x-text="msg.body"></div>
                            </template>

                            <template x-if="msg.sender_type === 'user'">
                                <div class="flex justify-end">
                                    <div class="max-w-[85%] rounded-2xl rounded-br-sm bg-[#0B5338] px-4 py-3 text-[15px] leading-relaxed text-white shadow-xs">
                                        <p class="whitespace-pre-line break-words" x-text="msg.body"></p>
                                        <p class="mt-1.5 text-right text-xs text-emerald-100/75" x-text="msg.time"></p>
                                    </div>
                                </div>
                            </template>

                            <template x-if="msg.sender_type === 'cs'">
                                <div class="flex justify-start">
                                    <div class="max-w-[88%] rounded-2xl rounded-bl-sm border border-emerald-200 bg-[#E8F5EF] p-4 text-[15px] leading-relaxed text-slate-800 shadow-xs">
                                        <p class="mb-1 text-xs font-bold tracking-wide text-[#0B5338] uppercase" x-text="msg.sender_name || 'Agen CS SAKPINTU'"></p>
                                        <div class="whitespace-pre-line break-words [&_strong]:font-bold [&_em]:italic" x-html="formatBody(msg.body)"></div>
                                        <p class="mt-2 text-right text-xs text-slate-500" x-text="msg.time"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Error Notice -->
            <div
                x-show="errorText"
                x-cloak
                class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs font-medium text-amber-900"
                x-text="errorText"
            ></div>
        </div>

        <!-- 4. BARIS TOMBOL PINTASAN CEPAT (1 Baris Horizontal Sejajar) -->
        <div x-show="mode === 'ai'" class="shrink-0 border-t border-slate-100 bg-white px-3 pt-2.5 pb-1.5">
            <div class="no-scrollbar flex items-center gap-1.5 overflow-x-auto">
                <button
                    type="button"
                    @click="sendMessage('Pandu saya urus dompet hilang')"
                    class="flex shrink-0 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-[11.5px] font-medium text-slate-700 shadow-2xs transition-colors hover:border-[#0B5338] hover:bg-[#E8F5EF]/50 hover:text-[#0B5338]"
                >
                    <i data-lucide="search" class="h-3.5 w-3.5 shrink-0 text-[#0B5338]"></i>
                    <span class="whitespace-nowrap">Dompet hilang</span>
                </button>
                <button
                    type="button"
                    @click="sendMessage('Syarat dan tarif bikin SIM')"
                    class="flex shrink-0 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-[11.5px] font-medium text-slate-700 shadow-2xs transition-colors hover:border-[#0B5338] hover:bg-[#E8F5EF]/50 hover:text-[#0B5338]"
                >
                    <i data-lucide="file-text" class="h-3.5 w-3.5 shrink-0 text-[#0B5338]"></i>
                    <span class="whitespace-nowrap">Syarat SIM</span>
                </button>
                <button
                    type="button"
                    @click="sendMessage('Arahkan ke peta instansi terdekat')"
                    class="flex shrink-0 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-[11.5px] font-medium text-slate-700 shadow-2xs transition-colors hover:border-[#0B5338] hover:bg-[#E8F5EF]/50 hover:text-[#0B5338]"
                >
                    <i data-lucide="map-pin" class="h-3.5 w-3.5 shrink-0 text-red-500"></i>
                    <span class="whitespace-nowrap">Peta instansi</span>
                </button>
                <button
                    type="button"
                    @click="sendMessage('Cara cek dan lapor pungli')"
                    class="flex shrink-0 items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-[11.5px] font-medium text-slate-700 shadow-2xs transition-colors hover:border-[#0B5338] hover:bg-[#E8F5EF]/50 hover:text-[#0B5338]"
                >
                    <i data-lucide="alert-triangle" class="h-3.5 w-3.5 shrink-0 text-amber-500"></i>
                    <span class="whitespace-nowrap">Lapor pungli</span>
                </button>
            </div>
        </div>

        <!-- 5. INPUT BAR BAWAH -->
        <form @submit.prevent="handleSubmit()" class="flex shrink-0 items-center gap-2.5 bg-white px-3 pt-1.5 pb-3">
            <!-- Kiri: Tombol Mikrofon Bulat Hijau Mint -->
            <button
                x-show="mode === 'ai'"
                type="button"
                @click="pushToTalk()"
                :title="state === 'listening' ? 'Sedang mendengarkan' : 'Tekan untuk bicara ke Saka'"
                aria-label="Tekan untuk bicara ke Saka"
                :class="state === 'listening' ? 'bg-red-600 text-white' : 'bg-[#E8F5EF] text-[#0B5338] hover:bg-[#D1E7DD]'"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full transition-colors"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                    <line x1="12" x2="12" y1="19" y2="22"/>
                </svg>
            </button>

            <!-- Tengah: Kolom Input Kapsul -->
            <input
                type="text"
                x-model="draft"
                :disabled="busy || csBusy || (mode === 'cs' && csSession?.status === 'closed')"
                :placeholder="mode === 'cs' ? 'Ketik pesan untuk Agen CS...' : 'Tanya Saka AI atau tekan mic...'"
                class="min-w-0 flex-1 appearance-none rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 transition-colors focus:border-[#0B5338] focus:outline-none"
            >

            <!-- Kanan: Tombol Kirim Bulat Solid Hijau Emerald Tua -->
            <button
                type="submit"
                :disabled="busy || csBusy || !draft.trim() || (mode === 'cs' && csSession?.status === 'closed')"
                aria-label="Kirim pesan"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-white opacity-100 shadow-xs transition-colors hover:bg-[#083F2A] disabled:cursor-not-allowed"
            >
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m22 2-7 20-4-9-9-4Z"/>
                    <path d="M22 2 11 13"/>
                </svg>
            </button>
        </form>
    </div>
</div>
