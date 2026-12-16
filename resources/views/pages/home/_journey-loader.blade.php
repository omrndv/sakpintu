{{-- Signature Loading Experience - The Civic Journey (Tied to Real Readiness Signals) --}}
<div
    x-data="civicJourneyLoader()"
    x-show="visible"
    x-cloak
    role="status"
    aria-live="polite"
    :class="visible ? '' : 'is-hidden'"
    class="civic-loader-overlay no-print px-6"
>
    <div class="w-full max-w-xl rounded-3xl border border-[#073D30]/12 bg-white/95 p-6 shadow-[0_32px_70px_-24px_rgba(7,61,48,0.24)] backdrop-blur-md sm:p-8">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img
                    src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                    alt="SAKPINTU"
                    class="h-8 w-8 object-contain"
                >
                <div>
                    <p class="text-[0.8125rem] font-bold tracking-[0.04em] text-[#073D30] uppercase">SAKPINTU</p>
                    <p class="text-[0.75rem] text-[#5E756D]">The Living Civic City</p>
                </div>
            </div>
            <button
                type="button"
                @click="dismiss()"
                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border border-[#142B24]/15 bg-[#FAF9F5] px-3 py-1.5 text-[0.8125rem] font-semibold text-[#142B24] transition-colors hover:border-[#087F5B] hover:text-[#073D30]"
            >
                Lewati
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </button>
        </div>

        {{-- Architectural 3-Checkpoint Pathway with Stylized Walking Citizen --}}
        <div class="relative mt-6 overflow-hidden rounded-2xl border border-[#073D30]/10 bg-gradient-to-b from-[#F3FBF7] to-[#FAF9F5] px-4 pt-7 pb-5">
            <svg viewBox="0 0 520 128" class="h-28 w-full sm:h-32" aria-hidden="true">
                {{-- Soft horizon & park hills --}}
                <path d="M0 106 Q 130 92, 260 102 T 520 98 L 520 128 L 0 128 Z" fill="#E5F5ED"/>
                {{-- Road base --}}
                <rect x="20" y="96" width="480" height="14" rx="7" fill="#3B4844"/>
                <line x1="34" y1="103" x2="486" y2="103" stroke="#FAF9F5" stroke-width="2" class="civic-road-dash"/>

                {{-- SAKPINTU Gateway Arch (Left Arrival) --}}
                <g transform="translate(24, 38)">
                    <path d="M0 58 V18 A18 18 0 0 1 36 18 V58 H27 V20 A9 9 0 0 0 9 20 V58 Z" fill="#073D30"/>
                    <path d="M9 58 V20 A9 9 0 0 1 27 20 V58 Z" fill="#FBF3E1"/>
                    <path d="M10 56 V22 L22 25 V54 Z" fill="#087F5B"/>
                    <circle cx="19" cy="40" r="1.8" fill="#D6A44A"/>
                </g>

                {{-- Checkpoint 1: Polsek / Syarat --}}
                <g transform="translate(132, 42)" :opacity="stage >= 1 ? 1 : 0.45">
                    <rect x="0" y="18" width="58" height="36" rx="4" fill="#FAF9F5" stroke="#073D30" stroke-width="1.5"/>
                    <polygon points="-4,18 29,2 62,18" fill="#264B6E"/>
                    <rect x="22" y="34" width="14" height="20" rx="2" fill="#073D30"/>
                    <rect x="8" y="25" width="9" height="10" rx="1.5" fill="#FBF3E1"/>
                    <rect x="41" y="25" width="9" height="10" rx="1.5" fill="#FBF3E1"/>
                    <circle cx="29" cy="-4" r="7" :fill="stage >= 2 ? '#087F5B' : '#D6A44A'"/>
                </g>

                {{-- Checkpoint 2: Dukcapil / Tarif Resmi --}}
                <g transform="translate(274, 32)" :opacity="stage >= 2 ? 1 : 0.45">
                    <rect x="0" y="14" width="66" height="50" rx="4" fill="#FAF9F5" stroke="#073D30" stroke-width="1.5"/>
                    <rect x="42" y="4" width="24" height="60" rx="3" fill="#35B88A" fill-opacity="0.35" stroke="#087F5B" stroke-width="1.5"/>
                    <rect x="8" y="24" width="8" height="12" rx="1.5" fill="#FBF3E1"/>
                    <rect x="22" y="24" width="8" height="12" rx="1.5" fill="#FBF3E1"/>
                    <rect x="8" y="42" width="22" height="22" rx="2" fill="#073D30"/>
                    <circle cx="33" cy="-4" r="7" :fill="stage >= 3 ? '#087F5B' : (stage === 2 ? '#D6A44A' : '#CBD5E1')"/>
                </g>

                {{-- Checkpoint 3: MPP / Kota Layanan --}}
                <g transform="translate(416, 26)" :opacity="stage >= 3 ? 1 : 0.45">
                    <rect x="0" y="24" width="76" height="46" rx="5" fill="#FAF9F5" stroke="#073D30" stroke-width="1.5"/>
                    <path d="M18 24 A20 18 0 0 1 58 24 Z" fill="#087F5B"/>
                    <line x1="38" y1="6" x2="38" y2="-3" stroke="#D6A44A" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="26" y="42" width="24" height="28" rx="3" fill="#E5F5ED" stroke="#087F5B" stroke-width="1.5"/>
                    <circle cx="38" cy="-8" r="7" :fill="stage >= 3 ? '#087F5B' : '#CBD5E1'"/>
                </g>
            </svg>

            {{-- Articulated Stylized Walking Citizen Moving Along Road --}}
            <div
                class="civic-loader-citizen pointer-events-none absolute bottom-5 left-0"
                :class="stage < 3 ? 'is-walking' : ''"
                :style="`left: ${citizenTranslateX()};`"
                aria-hidden="true"
            >
                <svg viewBox="0 0 36 48" class="h-11 w-9 drop-shadow-sm">
                    <ellipse cx="18" cy="45" rx="9" ry="2.5" fill="rgba(7,61,48,0.22)"/>
                    <rect x="13" y="30" width="4" height="13" rx="2" fill="#142B24"/>
                    <rect x="19" y="30" width="4" height="13" rx="2" fill="#142B24"/>
                    <rect x="11" y="15" width="14" height="17" rx="5" fill="#087F5B"/>
                    <circle cx="18" cy="9" r="5.5" fill="#D9A07A"/>
                    <path d="M12.5 8 A5.5 5 0 0 1 23.5 8 Z" fill="#142B24"/>
                    {{-- Carried Golden Document Folder --}}
                    <rect x="23" y="19" width="8" height="10" rx="1.5" fill="#D6A44A" stroke="#073D30" stroke-width="1"/>
                </svg>
            </div>
        </div>

        {{-- Real Readiness Stage Indicators (No Fake Percentages) --}}
        <div class="mt-5 grid grid-cols-3 gap-2.5">
            <template x-for="cp in checkpoints" :key="cp.id">
                <div
                    class="rounded-xl border px-3 py-2.5 transition-colors"
                    :class="stage >= cp.id ? 'border-[#087F5B]/30 bg-[#E5F5ED]/60' : 'border-[#142B24]/10 bg-[#FAF9F5]'"
                >
                    <div class="flex items-center gap-1.5">
                        <span
                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[0.6875rem] font-bold"
                            :class="stage > cp.id ? 'bg-[#087F5B] text-white' : (stage === cp.id ? 'bg-[#D6A44A] text-[#142B24]' : 'bg-[#E8E5DA] text-[#5E756D]')"
                            x-text="stage > cp.id ? '✓' : cp.id"
                        ></span>
                        <span class="truncate text-[0.75rem] font-bold text-[#142B24]" x-text="cp.name"></span>
                    </div>
                    <p class="mt-1 truncate text-[0.7rem] text-[#5E756D]" x-text="cp.sub"></p>
                </div>
            </template>
        </div>

        <p class="mt-4 text-center text-[0.8125rem] font-medium text-[#3B524A]" x-text="statusText"></p>
    </div>
</div>
