<!-- SAKPINTU Global Live Voice AI Co-Pilot "Saka" & Agentic Guided Navigation -->
<div
    x-data="sakaLiveAssistant({
        chatUrl: '{{ route('saka.chat') }}',
        ttsUrl: '{{ route('saka.tts') }}',
        csrfToken: '{{ csrf_token() }}',
    })"
    @open-saka-assistant.window="openPanel()"
    @toggle-saka-voice.window="toggleLiveVoice()"
    class="no-print fixed z-[9996] transition-all duration-300"
    :class="dodgeLeft
        ? 'right-3 bottom-20 lg:right-5 lg:bottom-5'
        : 'left-3 bottom-20 lg:left-5 lg:bottom-5'"
>
    <!-- 1. DOCKED FLOATING LAUNCHER (Desktop when closed & not guiding) -->
    <button
        x-show="!panelOpen && !guidingActive"
        type="button"
        @click="openPanel()"
        aria-label="Buka Saka Live Voice Co-Pilot"
        class="group hidden items-center gap-2.5 rounded-full border border-white/80 bg-white/95 py-1.5 pr-4 pl-1.5 text-[#0B0C0C] shadow-[0_14px_34px_-10px_rgba(0,90,48,0.34)] backdrop-blur-md transition-all duration-200 hover:-translate-y-0.5 hover:border-[#00703C]/40 lg:inline-flex"
    >
        <!-- Saka 3D Liquid Glass Character Avatar (Idle/Active) -->
        <span class="bento-squircle bento-tone-emerald relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full p-1">
            <svg class="h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="saka_dock_body" x1="5" y1="4" x2="31" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="55%" stop-color="#00703C"/>
                        <stop offset="100%" stop-color="#064E3B"/>
                    </linearGradient>
                    <radialGradient id="saka_dock_spec" cx="30%" cy="22%" r="65%">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.85)"/>
                        <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
                    </radialGradient>
                </defs>
                <rect x="4" y="6" width="28" height="24" rx="11" fill="url(#saka_dock_body)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                <rect x="4" y="6" width="28" height="24" rx="11" fill="url(#saka_dock_spec)"/>
                <rect x="9" y="12.5" width="18" height="11.5" rx="5.5" fill="#0B1F17"/>
                <circle class="saka-eye" cx="14.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <circle class="saka-eye" cx="21.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <path d="M15.2 21.2C16.2 22.3 19.8 22.3 20.8 21.2" stroke="#A7F3D0" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </span>

        <div class="text-left leading-tight">
            <span class="block text-[0.78rem] font-extrabold tracking-[-0.01em] text-[#0B0C0C]">Ngobrol Live</span>
            <span class="block text-[0.66rem] font-semibold text-[#005A30]">Saka · Pemandu AI</span>
        </div>

        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#00703C] text-white transition-transform group-hover:scale-105">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                <line x1="12" x2="12" y1="19" y2="22"/>
            </svg>
        </span>
    </button>

    <!-- 2. FLOATING MINI VOICE PILL (Auto-shrinks here while Spotlight Guide is active so target stays unobstructed!) -->
    <div
        x-show="guidingActive && !panelOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="flex items-center gap-2 rounded-full border border-white/85 bg-white/96 py-1.5 pr-2 pl-1.5 shadow-[0_16px_36px_-10px_rgba(11,12,12,0.3)] backdrop-blur-md"
    >
        <button
            type="button"
            @click="openPanel()"
            aria-label="Perluas panel Saka"
            class="bento-squircle bento-tone-emerald flex h-9 w-9 shrink-0 items-center justify-center rounded-full p-1"
        >
            <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                <rect x="4" y="6" width="28" height="24" rx="11" fill="#00703C" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                <rect x="9" y="12.5" width="18" height="11.5" rx="5.5" fill="#0B1F17"/>
                <circle class="saka-eye" cx="14.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <circle class="saka-eye" cx="21.5" cy="17.5" r="1.7" fill="#6EE7B7"/>
                <rect x="15" y="20.6" width="6" height="2" rx="1" fill="#34D399" :class="state === 'speaking' ? 'saka-mouth-speaking' : ''"/>
            </svg>
        </button>

        <div class="max-w-[145px] min-w-0 leading-tight sm:max-w-[190px]">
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

    <!-- 3. FULL INTERACTIVE SAKA VOICE & AGENTIC CO-PILOT PANEL -->
    <div
        x-show="panelOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-sheet-dismiss="panelOpen = false"
        class="flex w-[min(360px,calc(100vw-24px))] max-h-[76dvh] flex-col overflow-hidden rounded-3xl border border-black/12 bg-white/98 shadow-[0_24px_56px_-14px_rgba(11,12,12,0.34)] backdrop-blur-lg"
    >
        <!-- Character Stage Header -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#005A30] via-[#00703C] to-[#047857] px-4 pt-3.5 pb-4 text-white">
            <div data-sheet-handle class="mx-auto mb-2 h-1 w-9 cursor-grab rounded-full bg-white/30 lg:hidden"></div>

            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- 3D Interactive Animated Saka Character Avatar -->
                    <div
                        class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/40 bg-white/15 p-1.5 shadow-inner backdrop-blur-xs transition-transform duration-300"
                        :class="state === 'listening' ? 'scale-105 ring-2 ring-emerald-200/80' : (state === 'speaking' ? 'scale-[1.03] ring-2 ring-white/70' : '')"
                    >
                        <svg class="h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="saka_head_grad" x1="4" y1="4" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#A7F3D0"/>
                                    <stop offset="50%" stop-color="#34D399"/>
                                    <stop offset="100%" stop-color="#059669"/>
                                </linearGradient>
                                <radialGradient id="saka_head_spec" cx="28%" cy="20%" r="65%">
                                    <stop offset="0%" stop-color="rgba(255,255,255,0.88)"/>
                                    <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
                                </radialGradient>
                            </defs>
                            <!-- Antenna / halo cue -->
                            <path d="M18 3.5V6.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="18" cy="3" r="1.8" :fill="state === 'listening' ? '#FDE047' : (state === 'thinking' ? '#93C5FD' : '#FFFFFF')"/>
                            <!-- Liquid Glass Head -->
                            <rect x="4" y="7" width="28" height="23" rx="10.5" fill="url(#saka_head_grad)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                            <rect x="4" y="7" width="28" height="23" rx="10.5" fill="url(#saka_head_spec)"/>
                            <!-- Face Visor -->
                            <rect x="8.5" y="13" width="19" height="11.5" rx="5.5" fill="#0B1F17"/>
                            <!-- Animated Eyes -->
                            <circle class="saka-eye" cx="14.2" cy="17.8" :r="state === 'listening' ? 2.1 : 1.7" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                            <circle class="saka-eye" cx="21.8" cy="17.8" :r="state === 'listening' ? 2.1 : 1.7" :fill="state === 'thinking' ? '#93C5FD' : '#6EE7B7'"/>
                            <!-- Dynamic Mouth per State -->
                            <template x-if="state === 'speaking'">
                                <rect class="saka-mouth-speaking" x="14.8" y="20.4" width="6.4" height="2.6" rx="1.3" fill="#34D399"/>
                            </template>
                            <template x-if="state !== 'speaking'">
                                <path d="M15 21.4C16.3 22.5 19.7 22.5 21 21.4" stroke="#A7F3D0" stroke-width="1.5" stroke-linecap="round"/>
                            </template>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-[0.95rem] font-extrabold tracking-[-0.01em] text-white">Saka · Pemandu Suara</p>
                        <p class="text-[0.72rem] font-medium text-white/85" x-text="stateLabel()"></p>
                    </div>
                </div>

                <div class="flex items-center gap-1">
                    <button
                        x-show="guidingActive"
                        x-cloak
                        type="button"
                        @click="clearGuide(true)"
                        title="Hapus sorotan layar"
                        class="rounded-lg bg-white/15 px-2 py-1 text-[0.68rem] font-bold text-white hover:bg-white/25"
                    >
                        Reset
                    </button>
                    <button
                        type="button"
                        @click="closePanel()"
                        aria-label="Tutup panel Saka"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/25"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <!-- Live 7-Bar Audio Visualizer & Hands-Free Toggle -->
            <div class="mt-3.5 flex items-center justify-between gap-3 rounded-2xl border border-white/20 bg-black/20 px-3 py-2 backdrop-blur-xs">
                <div class="flex h-7 items-center gap-1" aria-hidden="true">
                    <template x-for="(lv, bIdx) in bars" :key="bIdx">
                        <span
                            class="w-1 rounded-full bg-emerald-200 transition-transform duration-75"
                            :style="`height: 22px; transform: scaleY(${state === 'listening' ? lv : (state === 'speaking' ? (0.35 + ((bIdx % 3) * 0.22)) : 0.18)});`"
                        ></span>
                    </template>
                </div>

                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="toggleLiveVoice()"
                        :class="handsFree ? 'bg-red-500 text-white' : 'bg-white text-[#005A30] hover:bg-emerald-50'"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-[0.74rem] font-bold shadow-xs transition-colors"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" x2="12" y1="19" y2="22"/>
                        </svg>
                        <span x-text="handsFree ? 'Stop Live' : 'Mode Live'"></span>
                    </button>

                    <button
                        x-show="state === 'speaking'"
                        x-cloak
                        type="button"
                        @click="stopVoice()"
                        class="rounded-xl bg-white/15 px-2.5 py-1.5 text-[0.72rem] font-bold text-white hover:bg-white/25"
                    >
                        Diam
                    </button>
                </div>
            </div>
        </div>

        <!-- Live Subtitle / Conversation Transcript -->
        <div data-sheet-scroll class="flex-1 space-y-2.5 overflow-y-auto bg-[#F8FAFC] p-3.5">
            <!-- Current Live Subtitle Bubble -->
            <div class="rounded-2xl border border-[#00703C]/15 bg-white p-3 shadow-2xs">
                <p class="text-[0.66rem] font-bold tracking-[0.04em] text-[#005A30] uppercase">Saka Berkata</p>
                <p class="mt-1 text-[0.8rem] leading-relaxed text-[#111827]" x-text="subtitle"></p>
            </div>

            <!-- Live Interim Speech Caption -->
            <div
                x-show="interimText"
                x-cloak
                class="rounded-2xl border border-[#1D70B8]/25 bg-[#E8F1FA] px-3 py-2 text-[0.78rem] font-medium text-[#003078]"
            >
                <span class="font-bold">Anda:</span> <span x-text="interimText"></span>
            </div>

            <!-- Error Notice -->
            <div
                x-show="errorText"
                x-cloak
                class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-[0.74rem] font-medium text-amber-900"
                x-text="errorText"
            ></div>

            <!-- Quick 1-Tap Agentic Commands -->
            <div class="space-y-1.5 pt-1">
                <p class="text-[0.66rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Coba Minta Saka Memandu:</p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="sendMessage('Pandu saya urus dompet hilang')" class="rounded-full border border-black/10 bg-white px-2.5 py-1 text-[0.7rem] font-semibold text-[#111827] hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Pandu dompet hilang</button>
                    <button type="button" @click="sendMessage('Arahkan ke peta instansi terdekat')" class="rounded-full border border-black/10 bg-white px-2.5 py-1 text-[0.7rem] font-semibold text-[#111827] hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Cari lokasi peta</button>
                    <button type="button" @click="sendMessage('Bantu cek dan kompres foto berkas')" class="rounded-full border border-black/10 bg-white px-2.5 py-1 text-[0.7rem] font-semibold text-[#111827] hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Cek foto berkas</button>
                    <button type="button" @click="sendMessage('Cara cek dan lapor pungli')" class="rounded-full border border-black/10 bg-white px-2.5 py-1 text-[0.7rem] font-semibold text-[#111827] hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Cek &amp; lapor pungli</button>
                </div>
            </div>
        </div>

        <!-- Text Fallback + Push-to-Talk Input Bar -->
        <form @submit.prevent="sendMessage()" class="flex items-center gap-1.5 border-t border-black/[0.08] bg-white p-2.5">
            <button
                type="button"
                @click="pushToTalk()"
                :title="state === 'listening' ? 'Sedang mendengarkan' : 'Tekan untuk bicara'"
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
                :disabled="busy"
                placeholder="Tanya atau suruh Saka..."
                class="min-w-0 flex-1 appearance-none rounded-xl border border-black/12 bg-[#F3F2F1] px-3 py-2 text-[16px] text-[#0B0C0C] placeholder:text-[#6F777B] focus:border-[#00703C] focus:bg-white focus:outline-none sm:text-[0.82rem]"
            >
            <button
                type="submit"
                :disabled="busy || !draft.trim()"
                aria-label="Kirim ke Saka"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#00703C] text-white transition-colors hover:bg-[#005A30] disabled:opacity-40"
            >
                <i data-lucide="send" class="h-4 w-4"></i>
            </button>
        </form>
    </div>
</div>
