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
    class="no-print fixed right-3 bottom-[4.75rem] z-[9996] max-w-[calc(100vw-1.5rem)] lg:right-7 lg:bottom-7"
>
    <!-- 1. COMPACT FLOATING LAUNCHER + PROACTIVE TEASER (Desktop lg+ only — Mobile uses top-bar Saka AI trigger so zero content/buttons are ever blocked!) -->
    <div
        x-show="!panelOpen && !guidingActive"
        class="hidden flex-col items-end lg:flex"
    >
        <!-- Floating Speech-Bubble Teaser (Makes Saka feel alive & invites user interaction) -->
        <div
            x-show="teaserVisible && !teaserDismissed"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="saka-teaser-bob relative mb-3 mr-1"
        >
            <div class="flex max-w-[264px] items-start gap-2 rounded-2xl border-[1.5px] border-[#0B0C0C] bg-white py-2 pr-2 pl-3 text-[#0B0C0C] shadow-[3px_4px_0_#00703C,0_12px_26px_-10px_rgba(11,12,12,0.22)]">
                <button
                    type="button"
                    @click="openPanel()"
                    class="group flex min-w-0 flex-1 items-start gap-2 text-left"
                >
                    <span class="mt-1.5 relative flex h-2 w-2 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping motion-reduce:animate-none rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#00703C]"></span>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[0.73rem] font-semibold leading-snug text-[#17191A] transition-colors group-hover:text-[#005A30]" x-text="teaserPrompts[teaserIndex]"></span>
                        <span class="mt-0.5 inline-flex items-center gap-1 text-[0.65rem] font-bold text-[#00703C]">
                            Klik untuk tanya Saka
                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-0.5">→</span>
                        </span>
                    </span>
                </button>
                <button
                    type="button"
                    @click.stop="dismissTeaser()"
                    aria-label="Tutup sapaan Saka"
                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[#6E767A] transition-colors hover:bg-[#F2F1EC] hover:text-[#0B0C0C]"
                >
                    <i data-lucide="x" class="h-3 w-3"></i>
                </button>
            </div>
            <!-- Crisp Stroked Speech-Bubble Tail -->
            <span
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-[6px] right-8 h-3 w-3 rotate-45 border-r-[1.5px] border-b-[1.5px] border-[#0B0C0C] bg-white"
            ></span>
        </div>

        <!-- Levitating Pill Wrapper with Ground Shadow & Offset Stroke-Shadow Backplate -->
        <div class="saka-launcher-shell relative inline-flex flex-col items-center pb-2.5">
            <div class="saka-launcher-float relative inline-flex">
                <!-- Offset Stroke-Shadow Layer Behind Pill -->
                <span
                    aria-hidden="true"
                    class="saka-launcher-backplate pointer-events-none absolute inset-0 rounded-full border-[1.5px] border-[#0B0C0C] bg-[#00703C]"
                ></span>

                <!-- Interactive Foreground Pill -->
                <button
                    type="button"
                    @click="openPanel()"
                    aria-label="Buka Asisten AI Saka & Live Chat CS"
                    class="saka-launcher-pill group relative inline-flex max-w-full items-center gap-2.5 overflow-hidden rounded-full border-[1.5px] border-[#0B0C0C] bg-[#0B0C0C] py-2 pr-3.5 pl-2 text-white hover:bg-[#14171A]"
                >
                    <!-- Expressive 3D Saka Avatar (Antenna + Glancing/Blinking Eyes + Online Status) -->
                    <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-emerald-300/35 bg-[#00703C] p-1 shadow-[inset_0_1px_0_rgba(255,255,255,0.28)]">
                        <svg class="h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <path d="M18 3.2V6.4" stroke="#ECFDF5" stroke-width="2" stroke-linecap="round"/>
                            <circle class="saka-antenna-dot" cx="18" cy="2.6" r="2" fill="#6EE7B7"/>
                            <rect x="4" y="6.8" width="28" height="23.2" rx="10.5" fill="#10B981" stroke="rgba(255,255,255,0.9)" stroke-width="1.2"/>
                            <rect x="8.8" y="13" width="18.4" height="11.5" rx="5.5" fill="#0B1F17"/>
                            <circle class="saka-eye-live" cx="14.4" cy="17.6" r="1.75" fill="#6EE7B7"/>
                            <circle class="saka-eye-live" cx="21.6" cy="17.6" r="1.75" fill="#6EE7B7"/>
                            <path d="M15.2 21.4C16.3 22.5 19.7 22.5 20.8 21.4" stroke="#A7F3D0" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span class="absolute -right-0.5 -bottom-0.5 flex h-3 w-3 items-center justify-center">
                            <span class="absolute inline-flex h-full w-full animate-ping motion-reduce:animate-none rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full border-2 border-[#0B0C0C] bg-emerald-400"></span>
                        </span>
                    </span>

                    <div class="min-w-0 text-left leading-tight">
                        <span class="flex items-center gap-1.5 text-[0.8125rem] font-bold tracking-[-0.01em] text-white">
                            <span class="truncate">Saka AI &amp; CS</span>
                        </span>
                        <span class="mt-0.5 block text-[0.66rem] font-medium text-emerald-200/90">Suara, Chat &amp; Agen</span>
                    </div>

                    <!-- Lively Voice/Chat Badge -->
                    <span class="ml-0.5 flex h-7 shrink-0 items-center gap-1 rounded-full border border-white/15 bg-white/12 px-2 text-emerald-300 transition-colors duration-200 group-hover:border-emerald-400/40 group-hover:bg-[#00703C] group-hover:text-white">
                        <span class="flex h-3 items-center gap-[2px]" aria-hidden="true">
                            <span class="saka-wave-bar h-2 w-[2px] rounded-full bg-current" style="animation-delay: 0ms;"></span>
                            <span class="saka-wave-bar h-3 w-[2px] rounded-full bg-current" style="animation-delay: 180ms;"></span>
                            <span class="saka-wave-bar h-2 w-[2px] rounded-full bg-current" style="animation-delay: 360ms;"></span>
                        </span>
                        <i data-lucide="message-circle" class="h-3.5 w-3.5"></i>
                    </span>
                </button>
            </div>

            <!-- Breathing Ground Shadow Underneath (Makes the pill visibly float!) -->
            <span
                aria-hidden="true"
                class="saka-launcher-ground-shadow pointer-events-none absolute -bottom-0.5 left-1/2 h-2.5 w-[86%] -translate-x-1/2 rounded-full blur-[3px]"
            ></span>
        </div>
    </div>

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
        class="flex h-[520px] max-h-[76dvh] w-[min(370px,calc(100vw-1.5rem))] flex-col overflow-hidden rounded-3xl border-[1.5px] border-[#0B0C0C] bg-white shadow-[0_24px_56px_-14px_rgba(11,12,12,0.38)]"
    >
        <!-- HEADER (Adapts cleanly between Saka AI mode & Live CS mode) -->
        <div
            class="px-3.5 py-3 text-white transition-colors duration-200 sm:px-4"
            :class="mode === 'cs' ? 'bg-[#0B0C0C]' : 'bg-gradient-to-br from-[#005A30] via-[#00703C] to-[#047857]'"
        >
            <div data-sheet-handle class="mx-auto mb-2 h-1 w-9 cursor-grab rounded-full bg-white/30 lg:hidden"></div>

            <div class="flex items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-2.5">
                    <!-- Dynamic Avatar -->
                    <template x-if="mode === 'ai'">
                        <div
                            class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-white/35 bg-white/15 p-1 backdrop-blur-xs transition-transform"
                            :class="state === 'listening' ? 'scale-105 ring-2 ring-emerald-200/80' : (state === 'speaking' ? 'scale-[1.03] ring-2 ring-white/70' : '')"
                        >
                            <svg class="h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                <path d="M18 3.5V6.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="18" cy="3" r="1.8" :fill="state === 'listening' ? '#FDE047' : (state === 'thinking' ? '#93C5FD' : '#FFFFFF')"/>
                                <rect x="4" y="7" width="28" height="23" rx="10.5" fill="#10B981" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                                <rect x="8.5" y="13" width="19" height="11.5" rx="5.5" fill="#0B1F17"/>
                                <circle class="saka-eye" cx="14.2" cy="17.8" :r="state === 'listening' ? 2.1 : 1.7" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                                <circle class="saka-eye" cx="21.8" cy="17.8" :r="state === 'listening' ? 2.1 : 1.7" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                                <rect x-show="state === 'speaking'" class="saka-mouth-speaking" x="14.8" y="20.4" width="6.4" height="2.6" rx="1.3" fill="#34D399"/>
                                <path x-show="state !== 'speaking'" d="M15 21.4C16.3 22.5 19.7 22.5 21 21.4" stroke="#A7F3D0" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </template>
                    <template x-if="mode === 'cs'">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-[#00703C] text-white">
                            <i data-lucide="headphones" class="h-5 w-5"></i>
                        </span>
                    </template>

                    <div class="min-w-0">
                        <p class="truncate text-[0.875rem] font-extrabold tracking-[-0.01em] text-white" x-text="mode === 'cs' ? (csSession?.assigned_cs_name || 'Agen CS SAKPINTU') : 'Saka · Asisten AI SAKPINTU'"></p>
                        <p class="truncate text-[0.7rem] text-white/80" x-text="stateLabel()"></p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-1">
                    <button
                        x-show="mode === 'ai'"
                        type="button"
                        @click="toggleLiveVoice()"
                        :title="handsFree ? 'Matikan Mode Suara Live' : 'Aktifkan Mode Suara Live'"
                        :class="handsFree ? 'bg-red-500 text-white' : 'bg-white/15 text-white hover:bg-white/25'"
                        class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[0.7rem] font-bold transition-colors"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                        class="rounded-full bg-white/15 p-1.5 text-white hover:bg-white/25"
                    >
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    </button>
                    <button
                        type="button"
                        @click="closePanel()"
                        aria-label="Tutup asisten"
                        class="rounded-full bg-white/15 p-1.5 text-white hover:bg-white/25"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <!-- Live Audio Visualizer Bar (Shown when Voice is active in AI mode) -->
            <div
                x-show="mode === 'ai' && (handsFree || state === 'listening' || state === 'speaking')"
                x-cloak
                class="mt-2.5 flex items-center justify-between gap-2 rounded-xl border border-white/20 bg-black/20 px-3 py-1.5"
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
                    <span class="text-[0.68rem] font-semibold text-emerald-100" x-text="state === 'listening' ? 'Silakan bicara...' : (state === 'speaking' ? 'Saka berbicara' : 'Mode Suara Aktif')"></span>
                    <button
                        type="button"
                        @click="stopVoice()"
                        class="rounded-lg bg-white/20 px-2 py-0.5 text-[0.68rem] font-bold text-white hover:bg-white/30"
                    >
                        Diam
                    </button>
                </div>
            </div>

            <!-- Escalation / Live CS Status Bar -->
            <div class="mt-2.5 border-t border-white/15 pt-2.5">
                <template x-if="mode === 'ai'">
                    <button
                        type="button"
                        @click="escalateToCs()"
                        :disabled="csBusy"
                        class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-white/15 px-3 py-1.5 text-[0.74rem] font-bold text-white transition-colors hover:bg-white hover:text-[#005A30]"
                    >
                        <i data-lucide="headphones" class="h-3.5 w-3.5"></i>
                        <span>Alihkan ke Agen CS</span>
                    </button>
                </template>
                <template x-if="mode === 'cs'">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex min-w-0 flex-1 items-center gap-1.5 rounded-xl px-2.5 py-1.5 text-[0.7rem] font-semibold"
                            :class="csSession?.status === 'assigned_cs' ? 'bg-emerald-500/20 text-emerald-200' : 'bg-amber-400/20 text-amber-200'"
                        >
                            <span class="h-2 w-2 shrink-0 rounded-full" :class="csSession?.status === 'assigned_cs' ? 'bg-emerald-400 animate-pulse' : 'bg-amber-300 animate-pulse'"></span>
                            <span class="truncate" x-text="csSession?.status === 'assigned_cs' ? 'Terhubung dengan Agen CS · LIVE' : (csSession?.status === 'closed' ? 'Sesi CS ditutup' : 'Menunggu Agen CS masuk...')"></span>
                        </div>
                        <button
                            type="button"
                            @click="switchToAiMode()"
                            class="shrink-0 rounded-xl bg-white/15 px-2.5 py-1.5 text-[0.7rem] font-bold text-white hover:bg-white/25"
                        >
                            ← Saka AI
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- UNIFIED MESSAGES FEED (AI History stays visible above when escalated to CS!) -->
        <div x-ref="chatFeed" data-sheet-scroll class="flex-1 space-y-2.5 overflow-y-auto bg-[#F3F2F1] p-3">
            <!-- Saka AI Conversation History -->
            <template x-for="msg in aiMessages" :key="msg.id">
                <div>
                    <!-- User Bubble -->
                    <template x-if="msg.role === 'user'">
                        <div class="flex justify-end">
                            <div class="max-w-[84%] rounded-2xl rounded-br-sm bg-[#0B0C0C] px-3 py-2 text-[0.8rem] leading-relaxed text-white">
                                <p class="whitespace-pre-line break-words" x-text="msg.text"></p>
                                <p class="mt-1 text-right text-[0.6rem] text-white/60" x-text="msg.time"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Saka AI Bot Bubble -->
                    <template x-if="msg.role === 'bot'">
                        <div class="flex flex-col items-start gap-1.5">
                            <div class="max-w-[88%] rounded-2xl rounded-bl-sm border border-black/[0.08] bg-white px-3 py-2.5 text-[0.8rem] leading-relaxed text-[#0B0C0C] shadow-2xs">
                                <p class="mb-1 text-[0.64rem] font-bold tracking-[0.04em] text-[#005A30] uppercase">Saka · Asisten AI</p>
                                <div class="whitespace-pre-line break-words [&_strong]:font-bold [&_em]:italic" x-html="formatBody(msg.text)"></div>
                                <div class="mt-1.5 flex items-center justify-between gap-2 border-t border-black/[0.05] pt-1">
                                    <span class="text-[0.6rem] text-[#6F777B]" x-text="msg.time"></span>
                                    <button
                                        x-show="mode === 'ai' && msg.id !== 'saka-welcome' && !msg.unsatisfied"
                                        type="button"
                                        @click="markUnsatisfied(msg)"
                                        class="text-[0.65rem] font-semibold text-[#6B7280] underline decoration-dotted hover:text-red-700"
                                    >
                                        Kurang membantu?
                                    </button>
                                </div>
                            </div>

                            <!-- Automatic or Feedback-Triggered Escalation CTA -->
                            <div
                                x-show="mode === 'ai' && msg.suggestEscalation"
                                x-cloak
                                class="max-w-[88%] rounded-2xl border border-[#00703C]/25 bg-[#E6F4EC] px-3 py-2 text-[0.74rem] text-[#0B0C0C]"
                            >
                                <p class="font-semibold text-[#005A30]">Butuh bantuan langsung dari petugas?</p>
                                <button
                                    type="button"
                                    @click="escalateToCs()"
                                    :disabled="csBusy"
                                    class="mt-1.5 inline-flex items-center gap-1.5 rounded-xl bg-[#00703C] px-3 py-1.5 text-[0.72rem] font-bold text-white transition-colors hover:bg-[#005A30]"
                                >
                                    <i data-lucide="headphones" class="h-3.5 w-3.5"></i>
                                    Alihkan ke Agen CS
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
                class="rounded-2xl border border-[#1D70B8]/25 bg-[#E8F1FA] px-3 py-2 text-[0.76rem] font-medium text-[#003078]"
            >
                <span class="font-bold">Mendengarkan:</span> <span x-text="interimText"></span>
            </div>

            <!-- Handover Divider + Live CS Messages (Shown when escalated to CS!) -->
            <template x-if="mode === 'cs'">
                <div class="space-y-2.5 pt-1">
                    <div class="flex items-center gap-2 py-1">
                        <span class="h-px flex-1 bg-black/15"></span>
                        <span class="rounded-full bg-[#0B0C0C] px-2.5 py-0.5 text-[0.64rem] font-bold text-white">
                            Mode Live Chat Agen CS
                        </span>
                        <span class="h-px flex-1 bg-black/15"></span>
                    </div>

                    <template x-for="msg in csMessages" :key="'cs-' + msg.id">
                        <div>
                            <template x-if="msg.sender_type === 'system'">
                                <div class="mx-auto my-1 max-w-[94%] rounded-xl bg-white px-3 py-1.5 text-center text-[0.7rem] font-medium whitespace-pre-line text-[#505A5F] shadow-2xs" x-text="msg.body"></div>
                            </template>

                            <template x-if="msg.sender_type === 'user'">
                                <div class="flex justify-end">
                                    <div class="max-w-[84%] rounded-2xl rounded-br-sm bg-[#0B0C0C] px-3 py-2 text-[0.8rem] leading-relaxed text-white">
                                        <p class="whitespace-pre-line break-words" x-text="msg.body"></p>
                                        <p class="mt-1 text-right text-[0.6rem] text-white/60" x-text="msg.time"></p>
                                    </div>
                                </div>
                            </template>

                            <template x-if="msg.sender_type === 'cs'">
                                <div class="flex justify-start">
                                    <div class="max-w-[88%] rounded-2xl rounded-bl-sm border border-[#00703C]/25 bg-[#E6F4EC] px-3 py-2 text-[0.8rem] leading-relaxed text-[#0B0C0C]">
                                        <p class="mb-1 text-[0.64rem] font-bold tracking-[0.04em] text-[#005A30] uppercase" x-text="msg.sender_name || 'Agen CS SAKPINTU'"></p>
                                        <div class="whitespace-pre-line break-words [&_strong]:font-bold [&_em]:italic" x-html="formatBody(msg.body)"></div>
                                        <p class="mt-1 text-[0.6rem] text-[#505A5F]" x-text="msg.time"></p>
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
                class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-[0.72rem] font-medium text-amber-900"
                x-text="errorText"
            ></div>
        </div>

        <!-- Quick Prompts (Only in AI mode) -->
        <div x-show="mode === 'ai'" class="scrollbar-none flex items-center gap-1.5 overflow-x-auto border-t border-black/[0.06] bg-white px-3 py-2">
            <button type="button" @click="sendMessage('Pandu saya urus dompet hilang')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.68rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Dompet hilang</button>
            <button type="button" @click="sendMessage('Syarat dan tarif bikin SIM')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.68rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Syarat SIM</button>
            <button type="button" @click="sendMessage('Arahkan ke peta instansi terdekat')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.68rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Peta instansi</button>
            <button type="button" @click="sendMessage('Cara cek dan lapor pungli')" class="shrink-0 rounded-full border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.68rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Lapor pungli</button>
        </div>

        <!-- Unified Input Bar (Text + Saka Mic in AI mode; Text in CS mode) -->
        <form @submit.prevent="handleSubmit()" class="flex items-center gap-1.5 border-t border-black/[0.08] bg-white p-2.5">
            <button
                x-show="mode === 'ai'"
                type="button"
                @click="pushToTalk()"
                :title="state === 'listening' ? 'Sedang mendengarkan' : 'Tekan untuk bicara ke Saka'"
                aria-label="Tekan untuk bicara ke Saka"
                :class="state === 'listening' ? 'bg-red-600 text-white' : 'bg-[#E6F4EC] text-[#005A30] hover:bg-[#00703C] hover:text-white'"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                    <line x1="12" x2="12" y1="19" y2="22"/>
                </svg>
            </button>

            <input
                type="text"
                x-model="draft"
                :disabled="busy || csBusy || (mode === 'cs' && csSession?.status === 'closed')"
                :placeholder="mode === 'cs' ? 'Ketik pesan untuk Agen CS...' : 'Tanya Saka AI atau tekan mic...'"
                class="min-w-0 flex-1 appearance-none rounded-xl border border-black/12 bg-[#F3F2F1] px-3 py-2 text-[16px] text-[#0B0C0C] placeholder:text-[#6F777B] focus:border-[#00703C] focus:bg-white focus:outline-none sm:text-[0.82rem]"
            >

            <button
                type="submit"
                :disabled="busy || csBusy || !draft.trim() || (mode === 'cs' && csSession?.status === 'closed')"
                aria-label="Kirim pesan"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#00703C] text-white transition-colors hover:bg-[#005A30] disabled:opacity-40"
            >
                <i data-lucide="send" class="h-4 w-4"></i>
            </button>
        </form>
    </div>
</div>
