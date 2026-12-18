@extends($isWargaShell ? 'layouts.warga' : 'layouts.app')

@section('title', 'Dompet Ajaib 3D - Penuhkan Lagi Dompetmu | SAKPINTU')

@section('content')
    @vite(['resources/js/dompet-ajaib.js'])

    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }
            #checklist-print-sheet,
            #checklist-print-sheet * {
                visibility: visible !important;
            }
            #checklist-print-sheet {
                position: fixed !important;
                inset: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                max-height: none !important;
                overflow: visible !important;
                border: none !important;
                box-shadow: none !important;
                padding: 20px !important;
                background: #ffffff !important;
            }
            #checklist-print-sheet .no-print {
                display: none !important;
            }
        }
    </style>

    <section
        x-data="dompetAjaibApp({
            defaultCity: @js($defaultCity),
            initialPlan: @js($initialPlan),
            planUrl: @js(route('dompet.ajaib.plan')),
        })"
        class="no-print-wrap overflow-x-clip bg-gradient-to-br from-[#F7FAF8] via-[#FBFBF8] to-[#F3F9F5] pt-5 pb-28 sm:pt-8 sm:pb-14 lg:min-h-[calc(100dvh-4.5rem)] lg:pt-10 lg:pb-16"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-8 lg:px-12">

            <!-- TOP BAR: Editorial Title, City Selector & 2D/3D Toggle -->
            <div class="flex flex-col gap-4 pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="min-w-0">
                    <h1 class="text-[1.65rem] leading-[1.12] font-bold tracking-[-0.025em] text-[#064E3B] sm:text-[2.15rem]">
                        Penuhkan lagi dompetmu
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-[0.875rem] text-[#4F5659] sm:text-[0.9375rem]">
                        Pilih kartu yang hilang atau rusak untuk menyusun urutan syarat, tarif resmi, dan rute loket secara otomatis.
                    </p>
                </div>

                <!-- Controls: Segmented 3D/2D Mode Switcher + City -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <div
                        data-ai-guide="dompet-mode-toggle"
                        role="group"
                        aria-label="Pilih mode tampilan dompet"
                        class="inline-flex items-center rounded-xl border border-[#12171A]/10 bg-[#EFF3F1] p-1"
                    >
                        <button
                            type="button"
                            @click="if (simpleMode2D) toggleSimpleMode()"
                            :aria-pressed="(!simpleMode2D).toString()"
                            :class="!simpleMode2D ? 'bg-white text-[#12171A] shadow-xs font-semibold' : 'text-[#59635E] hover:text-[#12171A] font-medium'"
                            class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[0.78rem] transition-all sm:px-3 sm:text-[0.8125rem]"
                        >
                            <span x-show="!simpleMode2D" class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                            <span>Mode 3D Interaktif</span>
                        </button>
                        <button
                            type="button"
                            @click="if (!simpleMode2D) toggleSimpleMode()"
                            :aria-pressed="simpleMode2D.toString()"
                            :class="simpleMode2D ? 'bg-white text-[#12171A] shadow-xs font-semibold' : 'text-[#59635E] hover:text-[#12171A] font-medium'"
                            class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[0.78rem] transition-all sm:px-3 sm:text-[0.8125rem]"
                        >
                            <span x-show="simpleMode2D" class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                            <span>Mode 2D Ringan</span>
                        </button>
                    </div>

                    <div x-data="{ cityOpen: false }" @keydown.escape.window="cityOpen = false" class="relative">
                        <button
                            type="button"
                            @click="cityOpen = !cityOpen"
                            :aria-expanded="cityOpen.toString()"
                            aria-haspopup="listbox"
                            data-ai-guide="dompet-city-select"
                            aria-label="Pilih kota"
                            class="inline-flex min-h-[42px] items-center justify-between gap-2.5 rounded-xl border border-[#12171A]/12 bg-white px-3.5 py-2 text-[0.875rem] font-medium text-[#12171A] shadow-2xs transition-colors hover:border-[#12171A]/25 focus:border-[#0A6C3B] focus:outline-none"
                        >
                            <span class="inline-flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-4 w-4 text-[#0A6C3B]"></i>
                                <span x-text="city"></span>
                            </span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#6E767A] transition-transform duration-150" :class="cityOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="cityOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            @click.outside="cityOpen = false"
                            role="listbox"
                            class="absolute left-0 z-30 mt-2 w-44 overflow-hidden rounded-xl border border-[#12171A]/12 bg-white p-1.5 shadow-lg lg:right-0 lg:left-auto"
                        >
                            @foreach ($cities as $c)
                                <button
                                    type="button"
                                    role="option"
                                    @click="city = @js($c); cityOpen = false; onCityChange()"
                                    :aria-selected="(city === @js($c)).toString()"
                                    :class="city === @js($c) ? 'bg-[#EAF4EE] text-[#0A6C3B] font-medium' : 'text-[#12171A] hover:bg-[#F2F1EC]'"
                                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[0.875rem] transition-colors"
                                >
                                    <span>{{ $c }}</span>
                                    <i x-show="city === @js($c)" data-lucide="check" class="h-3.5 w-3.5 text-[#0A6C3B]"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- HORIZONTAL CONTROL BAR: Isi Dompet + Pilih Semua Hilang -->
            <div class="flex flex-col gap-3 rounded-2xl border border-[#12171A]/[0.07] bg-white px-4 py-3 shadow-[0_6px_20px_-14px_rgba(15,23,42,0.12)] sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <!-- Left: Isi dompet 4 interactive pill toggles (2-col grid on mobile, inline flex on sm+) -->
                <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                    <span class="whitespace-nowrap text-[0.8125rem] font-medium text-[#4F5659]">Isi dompet:</span>
                    <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                        <template x-for="c in cardCatalog" :key="c.key">
                            <button
                                type="button"
                                :data-mini-slot="c.key"
                                @click="toggleCard(c.key)"
                                class="inline-flex min-h-[32px] items-center justify-center gap-1 whitespace-nowrap rounded-full border px-2.5 py-1 text-[0.75rem] font-semibold transition-all sm:justify-start sm:px-3"
                                :class="
                                    isCardMissing(c.key)
                                        ? 'border-[#FECACA] bg-[#FEF2F2] text-[#DC2626] hover:bg-[#FEE2E2]'
                                        : 'border-[#A7F3D0] bg-[#ECFDF5] text-[#059669] hover:bg-[#D1FAE5]'
                                "
                            >
                                <span x-text="`${c.label} • ${isCardMissing(c.key) ? 'Hilang' : 'Ada'}`"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Right: 1 Quick Action Button -->
                <div class="flex shrink-0 items-center">
                    <button
                        type="button"
                        @click="applyScenario('all')"
                        :class="isScenarioActive('all') ? 'border-[#064E3B] bg-[#064E3B] text-white' : 'border-[#12171A]/12 bg-white text-[#12171A] hover:border-[#10B981]/40 hover:bg-[#F4FBF7]'"
                        class="inline-flex min-h-[34px] w-full items-center justify-center whitespace-nowrap rounded-xl border px-3.5 py-1 text-[0.75rem] font-semibold transition-colors sm:min-h-[32px] sm:w-auto"
                    >
                        Pilih Semua Hilang
                    </button>
                </div>
            </div>

            <!-- Flying Card Toast -->
            <div
                x-show="flyingCardNotice"
                x-cloak
                x-transition.opacity.duration.200ms
                class="mt-4 flex items-center gap-2.5 rounded-xl border border-[#0A6C3B]/25 bg-[#EAF4EE] px-4 py-3 text-[0.875rem] font-medium text-[#0A6C3B]"
            >
                <i data-lucide="circle-check" class="h-4 w-4 shrink-0"></i>
                <span x-text="flyingCardNotice"></span>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 1: DOMPET AJAIB 3D & URUTAN URUS DOKUMEN (2 EQUAL-HEIGHT COLS)   -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'wallet'" class="mt-5 grid grid-cols-1 gap-5 lg:mt-6 lg:grid-cols-12 lg:items-stretch lg:gap-6">
                <!-- Left Panel: Clean 2D Document Cards / 3D Wallet Stage -->
                <div class="flex lg:col-span-6">
                    <div data-ai-guide="dompet-card-stage" class="relative flex w-full flex-col overflow-hidden rounded-[24px] border border-[#12171A]/[0.07] bg-white p-2.5 shadow-[0_12px_32px_-16px_rgba(16,185,129,0.18)] sm:p-3.5">
                        <!-- Adaptive Stage Canvas (Soft Mint in 2D, Warm Studio in 3D) -->
                        <div
                            class="relative flex flex-1 flex-col overflow-hidden rounded-[18px] transition-colors duration-300"
                            :class="simpleMode2D ? 'bg-gradient-to-br from-[#E6F7EE] via-[#F0FBF5] to-[#DCF3E7]' : 'bg-gradient-to-b from-[#E6DDD0] to-[#D7CCB9] h-[340px] sm:h-auto sm:min-h-[460px]'"
                        >
                            <!-- 3D Mode Top-Left Status Badge -->
                            <div x-show="!simpleMode2D" class="pointer-events-none absolute top-4 left-4 z-10 sm:top-5 sm:left-5">
                                <span
                                    class="inline-flex items-center rounded-full border px-3 py-1 text-[0.75rem] font-semibold shadow-xs backdrop-blur-xs"
                                    :class="missingCardCount() > 0 ? 'border-[#FECACA] bg-white/95 text-[#DC2626]' : 'border-[#A7F3D0] bg-white/95 text-[#059669]'"
                                    x-text="missingCardCount() > 0 ? `${missingCardCount()} Dokumen Hilang` : 'Semua Dokumen Ada'"
                                ></span>
                            </div>

                            <!-- 3D Three.js Canvas -->
                            <div x-show="!simpleMode2D" class="relative h-[340px] w-full sm:h-full sm:min-h-[460px]">
                                <div x-ref="walletCanvas" class="h-[340px] w-full sm:h-full sm:min-h-[460px]"></div>

                                <!-- Floating Interactive Card Status Badges -->
                                <template x-for="c in cardCatalog" :key="c.key">
                                    <button
                                        type="button"
                                        x-show="cardPositions[c.key]?.visible"
                                        @click="toggleCard(c.key)"
                                        :style="`left:${cardPositions[c.key]?.x || 0}px; top:${cardPositions[c.key]?.y || 0}px;`"
                                        class="absolute z-10 -translate-x-1/2 -translate-y-1/2 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-[0.6875rem] font-semibold shadow-xs backdrop-blur-xs transition-transform hover:scale-105"
                                        :class="isCardMissing(c.key)
                                            ? 'border-[#FECACA] bg-white/95 text-[#DC2626]'
                                            : 'border-[#A7F3D0] bg-white/95 text-[#059669]'"
                                        x-text="isCardMissing(c.key) ? 'Hilang' : 'Ada'"
                                    ></button>
                                </template>

                                <!-- Bottom-Right Rotate 360° Button (3D Mode Only) -->
                                <div class="absolute right-3.5 bottom-3.5 z-10 sm:right-4 sm:bottom-4">
                                    <button
                                        type="button"
                                        @click="rotateWallet360()"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#12171A]/12 bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#12171A] shadow-sm backdrop-blur-xs transition-all hover:border-[#059669]/40 hover:text-[#059669] active:scale-95"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8" />
                                            <path d="M21 3v5h-5" />
                                        </svg>
                                        <span>Putar 360°</span>
                                    </button>
                                </div>
                            </div>

                            <!-- 2D Clean Interactive Visual Cards Stage -->
                            <div x-show="simpleMode2D" x-cloak class="flex flex-1 flex-col justify-between p-3.5 sm:p-5">
                                <div>
                                    <!-- Top Inline Header -->
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[0.72rem] font-semibold shadow-2xs sm:px-3 sm:py-1 sm:text-[0.75rem]"
                                            :class="missingCardCount() > 0 ? 'border-[#FECACA] bg-[#FEF2F2] text-[#DC2626]' : 'border-[#A7F3D0] bg-[#ECFDF5] text-[#059669]'"
                                            x-text="missingCardCount() > 0 ? `${missingCardCount()} Dokumen Hilang` : 'Semua Dokumen Ada'"
                                        ></span>
                                        <p class="text-[0.78rem] font-medium text-[#374151] sm:text-[0.8125rem]">
                                            Mode sederhana 2D - ketuk kartu yang hilang atau rusak
                                        </p>
                                    </div>

                                    <!-- 2x2 Visual Document Cards Grid -->
                                    <div class="mt-3.5 grid grid-cols-2 gap-2.5 sm:mt-4 sm:gap-3.5">
                                        <template x-for="c in cardCatalog" :key="c.key">
                                            <button
                                                type="button"
                                                @click="toggleCard(c.key)"
                                                class="group relative flex flex-col justify-between rounded-2xl border bg-white p-2.5 text-left transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.98] sm:p-3.5"
                                                :class="isCardMissing(c.key)
                                                    ? 'border-[#34D399] ring-2 ring-[#10B981]/20 shadow-[0_10px_24px_-10px_rgba(16,185,129,0.38)]'
                                                    : 'border-white/90 shadow-[0_4px_14px_-6px_rgba(15,23,42,0.08)] hover:border-[#34D399]/60'"
                                            >
                                                <!-- Realistic Indonesian Document Card Vector Illustration -->
                                                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl border border-black/[0.06] bg-white">
                                                    <!-- KTP-el Vector Card -->
                                                    <template x-if="c.key === 'ktp'">
                                                        <svg viewBox="0 0 240 150" class="h-full w-full" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <defs>
                                                                <linearGradient id="ktpBg" x1="0%" y1="0%" x2="100%" y2="100%">
                                                                    <stop offset="0%" stop-color="#E1F4FE"/>
                                                                    <stop offset="50%" stop-color="#BDE4FA"/>
                                                                    <stop offset="100%" stop-color="#92D1F6"/>
                                                                </linearGradient>
                                                            </defs>
                                                            <rect width="240" height="150" fill="url(#ktpBg)"/>
                                                            <!-- Subtle Guilloche Arcs -->
                                                            <circle cx="120" cy="145" r="76" fill="none" stroke="#FFFFFF" stroke-width="1" opacity="0.35"/>
                                                            <circle cx="120" cy="145" r="56" fill="none" stroke="#FFFFFF" stroke-width="1" opacity="0.3"/>
                                                            <circle cx="196" cy="126" r="46" fill="#FFFFFF" opacity="0.22"/>
                                                            <!-- Official Header Typography -->
                                                            <text x="120" y="17" text-anchor="middle" fill="#0B3D6B" font-size="7.5" font-weight="800" font-family="system-ui, sans-serif" letter-spacing="0.4">REPUBLIK INDONESIA</text>
                                                            <text x="120" y="26" text-anchor="middle" fill="#0F4C81" font-size="6.2" font-weight="700" font-family="system-ui, sans-serif" letter-spacing="0.3">KARTU TANDA PENDUDUK</text>
                                                            <!-- Gold Emblem & Chip -->
                                                            <circle cx="24" cy="20" r="8" fill="#EAB308" opacity="0.9"/>
                                                            <circle cx="24" cy="20" r="4.5" fill="#FEF08A"/>
                                                            <rect x="16" y="42" width="24" height="18" rx="3.5" fill="#F4C95D" stroke="#CA8A04" stroke-width="0.9"/>
                                                            <line x1="16" y1="51" x2="40" y2="51" stroke="#CA8A04" stroke-width="0.8"/>
                                                            <line x1="28" y1="42" x2="28" y2="60" stroke="#CA8A04" stroke-width="0.8"/>
                                                            <!-- NIK & Identity Field Rows -->
                                                            <text x="48" y="48" fill="#0F2942" font-size="6" font-weight="700" font-family="monospace">NIK : 3374 0821 0495 0002</text>
                                                            <rect x="48" y="54" width="84" height="4.5" rx="2" fill="#0F2942" opacity="0.58"/>
                                                            <rect x="16" y="70" width="28" height="3.5" rx="1.5" fill="#0F2942" opacity="0.35"/>
                                                            <rect x="50" y="70" width="92" height="4" rx="2" fill="#0F2942" opacity="0.48"/>
                                                            <rect x="16" y="81" width="24" height="3.5" rx="1.5" fill="#0F2942" opacity="0.35"/>
                                                            <rect x="50" y="81" width="76" height="4" rx="2" fill="#0F2942" opacity="0.42"/>
                                                            <rect x="16" y="92" width="30" height="3.5" rx="1.5" fill="#0F2942" opacity="0.35"/>
                                                            <rect x="50" y="92" width="102" height="4" rx="2" fill="#0F2942" opacity="0.38"/>
                                                            <rect x="16" y="103" width="22" height="3.5" rx="1.5" fill="#0F2942" opacity="0.3"/>
                                                            <rect x="50" y="103" width="68" height="4" rx="2" fill="#0F2942" opacity="0.34"/>
                                                            <rect x="16" y="116" width="54" height="3.5" rx="1.5" fill="#0F2942" opacity="0.28"/>
                                                            <!-- Portrait Box -->
                                                            <rect x="172" y="38" width="52" height="66" rx="5" fill="#DBEAFE" stroke="#60A5FA" stroke-width="1.2"/>
                                                            <circle cx="198" cy="61" r="11.5" fill="#475569"/>
                                                            <path d="M180 102 C183 84, 213 84, 216 102 Z" fill="#334155"/>
                                                            <!-- Signature -->
                                                            <path d="M178 122 Q188 113 196 121 T216 119" fill="none" stroke="#0F2942" stroke-width="1.5" stroke-linecap="round" opacity="0.65"/>
                                                        </svg>
                                                    </template>

                                                    <!-- SIM C Vector Card -->
                                                    <template x-if="c.key === 'sim'">
                                                        <svg viewBox="0 0 240 150" class="h-full w-full" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <rect width="240" height="150" fill="#F8FAFC"/>
                                                            <!-- Crimson Header Band -->
                                                            <rect width="240" height="32" fill="#DC2626"/>
                                                            <rect y="32" width="240" height="2" fill="#991B1B" opacity="0.35"/>
                                                            <text x="120" y="14" text-anchor="middle" fill="#FFFFFF" font-size="7.5" font-weight="800" font-family="system-ui, sans-serif" letter-spacing="0.5">REPUBLIK INDONESIA</text>
                                                            <text x="120" y="25" text-anchor="middle" fill="#FEE2E2" font-size="6.4" font-weight="700" font-family="system-ui, sans-serif" letter-spacing="0.4">SURAT IZIN MENGEMUDI</text>
                                                            <!-- Badge C -->
                                                            <rect x="196" y="40" width="28" height="24" rx="6" fill="#0F172A"/>
                                                            <text x="210" y="57" text-anchor="middle" fill="#FFFFFF" font-size="14" font-weight="800" font-family="system-ui, sans-serif">C</text>
                                                            <!-- Portrait Box -->
                                                            <rect x="16" y="42" width="52" height="66" rx="5" fill="#E2E8F0" stroke="#CBD5E1" stroke-width="1.2"/>
                                                            <circle cx="42" cy="65" r="11" fill="#475569"/>
                                                            <path d="M24 105 C27 87, 57 87, 60 105 Z" fill="#1E293B"/>
                                                            <!-- Official Circular Watermark -->
                                                            <circle cx="192" cy="108" r="24" fill="none" stroke="#94A3B8" stroke-width="1" stroke-dasharray="2 2" opacity="0.45"/>
                                                            <circle cx="192" cy="108" r="17" fill="none" stroke="#94A3B8" stroke-width="0.8" opacity="0.35"/>
                                                            <!-- Detail Rows -->
                                                            <rect x="78" y="44" width="96" height="6.5" rx="3" fill="#0F172A" opacity="0.78"/>
                                                            <rect x="78" y="57" width="84" height="4.5" rx="2" fill="#475569" opacity="0.48"/>
                                                            <rect x="78" y="69" width="106" height="4.5" rx="2" fill="#475569" opacity="0.4"/>
                                                            <rect x="78" y="81" width="90" height="4.5" rx="2" fill="#475569" opacity="0.36"/>
                                                            <rect x="78" y="93" width="66" height="4.5" rx="2" fill="#475569" opacity="0.32"/>
                                                            <rect x="16" y="122" width="118" height="5.5" rx="2.5" fill="#94A3B8" opacity="0.42"/>
                                                            <path d="M168 128 Q182 118 194 126 T216 123" fill="none" stroke="#334155" stroke-width="1.4" stroke-linecap="round" opacity="0.55"/>
                                                        </svg>
                                                    </template>

                                                    <!-- STNK Vector Card -->
                                                    <template x-if="c.key === 'stnk'">
                                                        <svg viewBox="0 0 240 150" class="h-full w-full" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <defs>
                                                                <linearGradient id="stnkBg" x1="0%" y1="0%" x2="100%" y2="100%">
                                                                    <stop offset="0%" stop-color="#FBFBEA"/>
                                                                    <stop offset="55%" stop-color="#F2F0D8"/>
                                                                    <stop offset="100%" stop-color="#E4E9D4"/>
                                                                </linearGradient>
                                                            </defs>
                                                            <rect width="240" height="150" fill="url(#stnkBg)"/>
                                                            <rect x="9" y="9" width="222" height="132" rx="7" fill="none" stroke="#B7A96D" stroke-width="1.1" stroke-dasharray="3 2"/>
                                                            <circle cx="120" cy="82" r="34" fill="#CA8A04" opacity="0.1"/>
                                                            <!-- Emblem + Header -->
                                                            <circle cx="28" cy="26" r="7.5" fill="#CA8A04" opacity="0.8"/>
                                                            <circle cx="28" cy="26" r="4" fill="#FEF9C3"/>
                                                            <text x="128" y="24" text-anchor="middle" fill="#4A3F16" font-size="6.4" font-weight="800" font-family="system-ui, sans-serif" letter-spacing="0.25">SURAT TANDA NOMOR KENDARAAN</text>
                                                            <text x="128" y="34" text-anchor="middle" fill="#6E5F24" font-size="5.6" font-weight="700" font-family="system-ui, sans-serif">KEPOLISIAN NEGARA REPUBLIK INDONESIA</text>
                                                            <line x1="20" y1="42" x2="220" y2="42" stroke="#C5B378" stroke-width="0.9"/>
                                                            <!-- Structured Data Columns -->
                                                            <rect x="20" y="51" width="84" height="4.5" rx="2" fill="#4A3F16" opacity="0.52"/>
                                                            <rect x="20" y="63" width="72" height="4" rx="2" fill="#5C4B1C" opacity="0.38"/>
                                                            <rect x="20" y="74" width="88" height="4" rx="2" fill="#5C4B1C" opacity="0.35"/>
                                                            <rect x="20" y="85" width="66" height="4" rx="2" fill="#5C4B1C" opacity="0.32"/>
                                                            <rect x="20" y="96" width="80" height="4" rx="2" fill="#5C4B1C" opacity="0.28"/>
                                                            <rect x="130" y="51" width="84" height="4.5" rx="2" fill="#4A3F16" opacity="0.52"/>
                                                            <rect x="130" y="63" width="68" height="4" rx="2" fill="#5C4B1C" opacity="0.38"/>
                                                            <rect x="130" y="74" width="78" height="4" rx="2" fill="#5C4B1C" opacity="0.35"/>
                                                            <!-- Barcode / Validation Stamp Box -->
                                                            <rect x="130" y="96" width="84" height="28" rx="4" fill="#FFFFFF" opacity="0.82" stroke="#C5B378" stroke-width="1"/>
                                                            <rect x="138" y="103" width="38" height="4" rx="1.5" fill="#4A3F16" opacity="0.5"/>
                                                            <rect x="138" y="111" width="64" height="5" rx="1.5" fill="#6E5F24" opacity="0.3"/>
                                                            <rect x="20" y="114" width="62" height="10" rx="3" fill="#4A3F16" opacity="0.14"/>
                                                        </svg>
                                                    </template>

                                                    <!-- ATM / JKN Vector Card -->
                                                    <template x-if="c.key === 'atm'">
                                                        <svg viewBox="0 0 240 150" class="h-full w-full" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <defs>
                                                                <linearGradient id="atmBg" x1="0%" y1="0%" x2="100%" y2="100%">
                                                                    <stop offset="0%" stop-color="#10B981"/>
                                                                    <stop offset="52%" stop-color="#0D9488"/>
                                                                    <stop offset="100%" stop-color="#1D4ED8"/>
                                                                </linearGradient>
                                                            </defs>
                                                            <rect width="240" height="150" fill="url(#atmBg)"/>
                                                            <!-- White Top Strip -->
                                                            <rect width="240" height="32" fill="#FFFFFF" opacity="0.96"/>
                                                            <circle cx="24" cy="16" r="8" fill="#10B981"/>
                                                            <path d="M21 16h6M24 13v6" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/>
                                                            <text x="38" y="15" fill="#065F46" font-size="7.2" font-weight="800" font-family="system-ui, sans-serif">Kartu Indonesia Sehat</text>
                                                            <text x="38" y="24" fill="#0F766E" font-size="5.4" font-weight="600" font-family="system-ui, sans-serif">JKN-KIS &amp; Layanan Perbankan</text>
                                                            <!-- Subtle Archipelago Silhouette & Glow -->
                                                            <circle cx="196" cy="112" r="52" fill="#6EE7B7" opacity="0.16"/>
                                                            <path d="M46 92 Q64 76 84 88 T128 84 T172 90 T212 82 L212 104 Q170 112 128 104 T46 106 Z" fill="#FFFFFF" opacity="0.14"/>
                                                            <!-- EMV Gold Chip -->
                                                            <rect x="20" y="48" width="30" height="22" rx="4.5" fill="#FCD34D" stroke="#D97706" stroke-width="1"/>
                                                            <line x1="20" y1="59" x2="50" y2="59" stroke="#D97706" stroke-width="0.9"/>
                                                            <line x1="35" y1="48" x2="35" y2="70" stroke="#D97706" stroke-width="0.9"/>
                                                            <!-- Card Number Bars -->
                                                            <rect x="20" y="92" width="36" height="5.5" rx="2.75" fill="#ECFDF5" opacity="0.88"/>
                                                            <rect x="64" y="92" width="36" height="5.5" rx="2.75" fill="#ECFDF5" opacity="0.88"/>
                                                            <rect x="108" y="92" width="36" height="5.5" rx="2.75" fill="#ECFDF5" opacity="0.88"/>
                                                            <rect x="152" y="92" width="36" height="5.5" rx="2.75" fill="#ECFDF5" opacity="0.88"/>
                                                            <rect x="20" y="114" width="96" height="4.5" rx="2" fill="#D1FAE5" opacity="0.72"/>
                                                            <rect x="184" y="112" width="34" height="10" rx="5" fill="#FFFFFF" opacity="0.22"/>
                                                        </svg>
                                                    </template>
                                                </div>

                                                <!-- Card Meta + Hilang/Ada Pill (No text truncation) -->
                                                <div class="mt-2.5 flex flex-col gap-1">
                                                    <div class="flex items-center justify-between gap-1.5">
                                                        <p class="truncate text-[0.875rem] font-bold text-[#12171A] sm:text-[0.95rem]" x-text="c.label"></p>
                                                        <span
                                                            class="shrink-0 rounded-full px-2 py-0.5 text-[0.65rem] font-bold sm:px-2.5 sm:text-[0.7rem]"
                                                            :class="isCardMissing(c.key)
                                                                ? 'bg-[#FEE2E2] text-[#DC2626]'
                                                                : 'bg-[#D1FAE5] text-[#059669]'"
                                                            x-text="isCardMissing(c.key) ? 'Hilang' : 'Ada'"
                                                        ></span>
                                                    </div>
                                                    <p class="text-[0.6875rem] leading-[1.35] text-[#59635E] sm:text-[0.75rem]" x-text="c.desc"></p>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Bottom-Right Rotate 360° Button (In-flow in 2D mode so it NEVER overlaps Card 4 on mobile!) -->
                                <div class="mt-3.5 flex justify-end">
                                    <button
                                        type="button"
                                        @click="toggleSimpleMode(); setTimeout(() => rotateWallet360(), 280);"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#12171A]/10 bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#12171A] shadow-sm transition-all hover:border-[#10B981]/50 hover:text-[#059669] active:scale-95"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8" />
                                            <path d="M21 3v5h-5" />
                                        </svg>
                                        <span>Putar 360°</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Urutan Urus Dokumen -->
                <div class="flex lg:col-span-6">
                    <div class="flex w-full flex-col justify-between rounded-[24px] border border-[#12171A]/[0.07] bg-white p-5 shadow-[0_12px_32px_-16px_rgba(15,23,42,0.08)] sm:p-6">
                        <div>
                            <!-- Header -->
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-[1.1875rem] font-bold tracking-[-0.015em] text-[#12171A]">Urutan Urus Dokumen</h2>
                                <span
                                    class="font-mono-num rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-2.5 py-0.5 text-[0.75rem] font-semibold text-[#047857]"
                                    x-text="`${plan.steps?.length || 0} Tahap`"
                                ></span>
                            </div>
                            <p class="mt-1.5 text-[0.8125rem] leading-relaxed text-[#4F5659]">
                                Ikuti urutan ini agar tidak ditolak di loket.
                            </p>

                            <!-- Empty State -->
                            <div x-show="!plan.steps || plan.steps.length === 0" x-cloak class="mt-6 rounded-2xl border border-dashed border-[#12171A]/15 bg-[#F8FAF9] p-6 text-center">
                                <p class="text-[0.9375rem] font-semibold text-[#12171A]">Dompet Anda penuh</p>
                                <p class="mt-1 text-[0.8125rem] text-[#4F5659]">Ketuk minimal 1 kartu yang hilang atau rusak untuk menyusun rute otomatis.</p>
                            </div>

                            <!-- Vertical Emerald Timeline -->
                            <div x-show="plan.steps && plan.steps.length > 0" class="relative mt-5 space-y-4">
                                <template x-for="(step, idx) in plan.steps" :key="step.id">
                                    <div class="relative flex items-start gap-3.5">
                                        <!-- Solid emerald vertical connector -->
                                        <span
                                            x-show="idx < plan.steps.length - 1"
                                            class="absolute top-7 left-[13px] h-[calc(100%-4px)] w-[2px] rounded-full bg-[#6EE7B7]/85"
                                        ></span>

                                        <span
                                            class="font-mono-num relative z-10 mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#10B981] to-[#059669] text-[0.75rem] font-bold text-white shadow-[0_3px_10px_-2px_rgba(16,185,129,0.45)]"
                                            x-text="step.order"
                                        ></span>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-[0.9375rem] font-semibold leading-snug text-[#12171A]" x-text="step.title"></p>
                                            <p class="mt-0.5 text-[0.8125rem] leading-snug text-[#4F5659]">
                                                <span x-text="shortOfficeName(step.office.name)"></span>
                                                <span class="mx-1 text-[#9CA3AF]">•</span>
                                                <span class="font-mono-num" x-text="`${step.eta_start}-${step.eta_end} WIB`"></span>
                                                <span class="mx-1 text-[#9CA3AF]">•</span>
                                                <span class="font-semibold text-[#12171A]" x-text="shortFeeLabel(step)"></span>
                                            </p>
                                            <div x-show="stepDependencyHint(step)" class="mt-1.5">
                                                <span
                                                    class="inline-flex items-center rounded-lg border border-[#A7F3D0]/85 bg-[#ECFDF5] px-2.5 py-0.5 text-[0.74rem] font-medium text-[#047857]"
                                                    x-text="stepDependencyHint(step)"
                                                ></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3 border-t border-[#12171A]/[0.07] pt-5">
                            <!-- Summary Totals (2 Side-by-Side Boxes with Subtle Icons) -->
                            <div x-show="plan.steps && plan.steps.length > 0" class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl border border-[#12171A]/[0.07] bg-[#F8FAF9] px-3.5 py-3 sm:px-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-[0.75rem] font-medium text-[#59635E]">Total Tarif Resmi</p>
                                        <svg class="h-4 w-4 shrink-0 text-[#6E767A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M12 16v-4"/>
                                            <path d="M12 8h.01"/>
                                        </svg>
                                    </div>
                                    <p class="font-mono-num mt-1 text-[1.125rem] font-bold text-[#12171A] sm:text-[1.25rem]" x-text="formatRupiah(plan.total_fee)"></p>
                                </div>
                                <div class="rounded-2xl border border-[#12171A]/[0.07] bg-[#F8FAF9] px-3.5 py-3 sm:px-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-[0.75rem] font-medium text-[#59635E]">Estimasi Selesai</p>
                                        <svg class="h-4 w-4 shrink-0 text-[#10B981]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                    </div>
                                    <p class="font-mono-num mt-1 text-[1.125rem] font-bold text-[#12171A] sm:text-[1.25rem]" x-text="plan.total_days > 1 ? `${plan.total_days} Hari Kerja` : '1 Hari Beres'"></p>
                                </div>
                            </div>

                            <!-- 2 Side-by-Side Action Buttons -->
                            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                <button
                                    type="button"
                                    @click="enterMapStage(true)"
                                    data-ai-guide="dompet-launch-map"
                                    :disabled="!plan.steps || plan.steps.length === 0"
                                    class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10B981] to-[#059669] px-4 py-2.5 text-[0.875rem] font-semibold text-white shadow-[0_10px_22px_-8px_rgba(16,185,129,0.55)] transition-all hover:from-[#059669] hover:to-[#047857] active:scale-[0.99] disabled:opacity-40"
                                >
                                    <i data-lucide="play" class="h-4 w-4 shrink-0 fill-current"></i>
                                    <span>Mulai Simulasi Rute 3D</span>
                                </button>
                                <button
                                    type="button"
                                    @click="openChecklistModal()"
                                    :disabled="!plan.steps || plan.steps.length === 0"
                                    class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border border-[#12171A]/12 bg-white px-4 py-2.5 text-[0.8125rem] font-semibold text-[#12171A] shadow-2xs transition-all hover:border-[#10B981]/45 hover:bg-[#F4FBF7] active:scale-[0.99] disabled:opacity-40"
                                >
                                    <svg class="h-4 w-4 shrink-0 text-[#10B981]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                    </svg>
                                    <span>Cetak / Kirim Checklist WA</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 2: PETA KOTA 3D (MapLibre + OpenFreeMap + Slider Waktu + Fly)    -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'map'" x-cloak class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                <!-- Left: 3D MapLibre Canvas + Putar Masa Depan Overlay + Slider Waktu -->
                <div class="lg:col-span-8">
                    <div class="relative overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white shadow-[0_8px_24px_-12px_rgba(23,25,26,0.06)]">
                        <!-- MapLibre 3D Container -->
                        <div x-show="!simpleMode2D" class="relative h-[440px] w-full sm:h-[520px]">
                            <div x-ref="map3dCanvas" class="h-full w-full"></div>

                            <!-- Subtle Time-of-Day Sky Mood Tint -->
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-b transition-all duration-500"
                                :class="skyMoodClass()"
                            ></div>

                            <!-- Putar Masa Depan Live Caption Overlay -->
                            <div
                                x-show="futureCaption"
                                x-cloak
                                class="absolute inset-x-4 bottom-4 z-20 rounded-xl border border-[#17191A]/10 bg-white/95 p-4 shadow-lg backdrop-blur-md sm:inset-x-5 sm:bottom-5"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="inline-block rounded-md bg-[#00703C] px-2.5 py-0.5 text-[0.75rem] font-medium text-white" x-text="futureCaption?.badge"></span>
                                        <p class="mt-1.5 text-[0.9375rem] font-semibold text-[#17191A]" x-text="futureCaption?.title"></p>
                                        <p class="mt-0.5 text-[0.8125rem] text-[#4F5659]" x-text="futureCaption?.body"></p>
                                    </div>
                                    <button
                                        type="button"
                                        x-show="isPlayingFuture"
                                        @click="stopPutarMasaDepan()"
                                        class="shrink-0 rounded-lg border border-[#17191A]/15 bg-white px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] hover:bg-[#F2F1EC]"
                                    >
                                        Lewati
                                    </button>
                                </div>
                                <div x-show="futureCaption?.warning" class="mt-3 flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[0.75rem] text-amber-950">
                                    <i data-lucide="alert-triangle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-700"></i>
                                    <span x-text="futureCaption?.warning"></span>
                                </div>
                                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-[#F2F1EC]">
                                    <div class="h-full rounded-full bg-[#00703C] transition-all duration-700" :style="`width:${futureCaption?.progress || 0}%`"></div>
                                </div>
                            </div>
                        </div>

                        <!-- 2D Fallback List View (Simple Mode) -->
                        <div x-show="simpleMode2D" x-cloak class="p-6">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[0.9375rem] font-semibold text-[#17191A]">Peta sederhana 2D - alur misi (<span x-text="city"></span>)</p>
                                <button type="button" @click="startPutarMasaDepan2D()" class="btn-gov px-3.5 py-2 text-[0.8125rem]">Putar Pratinjau</button>
                            </div>
                            <div x-show="futureCaption" class="mt-4 rounded-xl border border-[#00703C]/25 bg-[#FAFAF7] p-4">
                                <span class="rounded-md bg-[#00703C] px-2 py-0.5 text-[0.75rem] font-medium text-white" x-text="futureCaption?.badge"></span>
                                <p class="mt-1.5 text-[0.9375rem] font-semibold text-[#17191A]" x-text="futureCaption?.title"></p>
                                <p class="mt-0.5 text-[0.8125rem] text-[#4F5659]" x-text="futureCaption?.warning || futureCaption?.body"></p>
                            </div>
                        </div>

                        <!-- SLIDER WAKTU BAR (07:00 – 17:00 WIB) -->
                        <div class="border-t border-[#17191A]/[0.08] bg-white px-5 py-4 sm:px-6">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="clock" class="h-4 w-4 text-[#00703C]"></i>
                                    <span class="text-[0.875rem] font-medium text-[#17191A]">
                                        Slider waktu: <span class="font-mono-num text-[#005A30]" x-text="`${String(currentHour).padStart(2, '0')}:00 WIB`"></span>
                                    </span>
                                    <span class="hidden text-[0.8125rem] text-[#6E767A] sm:inline" x-text="`- ${skyMoodLabel()}`"></span>
                                </div>
                                <button
                                    type="button"
                                    @click="startPutarMasaDepan()"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#17191A]/12 bg-[#FAFAF7] px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE] hover:text-[#005A30]"
                                >
                                    <i data-lucide="play" class="h-3.5 w-3.5"></i>
                                    Putar ulang 20 detik
                                </button>
                            </div>
                            <input
                                type="range"
                                min="7"
                                max="17"
                                step="1"
                                x-model.number="currentHour"
                                @input="onHourChange()"
                                aria-label="Geser jam keberangkatan"
                                class="mt-3 h-2 w-full cursor-pointer accent-[#00703C]"
                            >
                            <div class="mt-1.5 flex justify-between font-mono-num text-[0.75rem] text-[#6E767A]">
                                <span>07:00</span>
                                <span>10:00</span>
                                <span>12:00 (Istirahat)</span>
                                <span>15:00</span>
                                <span>17:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Misi Berantai + Radar Gagal Datang + Launch One-Thumb -->
                <div class="flex flex-col justify-between gap-5 lg:col-span-4">
                    <div class="rounded-2xl border border-[#17191A]/[0.08] bg-white p-6">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[1.0625rem] font-semibold text-[#17191A]">Misi berantai</h2>
                            <span
                                class="rounded-md px-2.5 py-1 text-[0.75rem] font-medium"
                                :class="plan.total_days > 1 ? 'bg-amber-100 text-amber-900' : 'bg-[#EAF4EE] text-[#005A30]'"
                                x-text="plan.total_days > 1 ? `Dibagi ${plan.total_days} hari` : 'Selesai 1 hari'"
                            ></span>
                        </div>

                        <div class="mt-4 max-h-[440px] space-y-3 overflow-y-auto pr-1">
                            <template x-for="(step, idx) in plan.steps" :key="step.id">
                                <button
                                    type="button"
                                    @click="activeStepIndex = idx; if (!simpleMode2D) map3d?.flyToOffice(step.office, 15.6)"
                                    class="w-full rounded-xl border p-4 text-left transition-colors"
                                    :class="isStepDone(step.id)
                                        ? 'border-[#00703C]/30 bg-[#EAF4EE]/60'
                                        : idx === activeStepIndex
                                            ? 'border-[#17191A] bg-white shadow-xs'
                                            : 'border-[#17191A]/[0.08] bg-[#FAFAF7] hover:bg-white'"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[0.75rem] font-medium" :class="isStepDone(step.id) ? 'text-[#005A30]' : 'text-[#4F5659]'">
                                            <span x-text="isStepDone(step.id) ? 'Selesai · ' : (idx > activeStepIndex ? 'Terkunci · ' : '')"></span><span x-text="`Tahap ${step.order} · Hari ${step.day}`"></span>
                                        </span>
                                        <span class="font-mono-num text-[0.75rem] text-[#6E767A]" x-text="`${step.eta_start}–${step.eta_end}`"></span>
                                    </div>
                                    <p class="mt-1.5 text-[0.875rem] font-semibold text-[#17191A]" x-text="step.title"></p>
                                    <p class="mt-0.5 truncate text-[0.75rem] text-[#4F5659]" x-text="step.office.name"></p>
                                    <p class="mt-2.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-[0.75rem] text-amber-950" x-text="`Catatan: ${step.radar_warning}`"></p>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button type="button" @click="enterOneThumbMode()" class="btn-gov min-h-[48px] w-full px-5 py-3 text-[0.9375rem]">
                            Mulai Jalan · Mode Satu Jempol
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                        <button type="button" @click="backToWallet()" class="min-h-[42px] w-full rounded-lg border border-[#17191A]/15 bg-white px-4 py-2.5 text-[0.875rem] font-medium text-[#4F5659] transition-colors hover:border-[#17191A]/30 hover:text-[#17191A]">
                            ← Kembali ubah kartu di dompet
                        </button>
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 3: MODE SATU JEMPOL (Sudah / Ditolak → Replan Hidup / Bantu Saya)-->
            <!-- ===================================================================== -->
            <div x-show="stage === 'one_thumb'" x-cloak class="mx-auto mt-8 max-w-2xl space-y-5">
                <!-- Replan Hidup Banner -->
                <div
                    x-show="replanNotice"
                    x-cloak
                    class="flex items-start gap-3 rounded-xl border border-[#1D70B8]/25 bg-[#E8F1FA] p-4 text-[0.875rem] text-[#003078]"
                >
                    <i data-lucide="route" class="mt-0.5 h-5 w-5 shrink-0 text-[#1D70B8]"></i>
                    <div>
                        <p class="font-semibold">Replan hidup otomatis</p>
                        <p class="mt-0.5" x-text="replanNotice"></p>
                    </div>
                </div>

                <template x-if="activeStep()">
                    <div class="overflow-hidden rounded-2xl border border-[#17191A]/12 bg-white shadow-[0_12px_32px_-16px_rgba(23,25,26,0.08)]">
                        <!-- Step Header -->
                        <div class="bg-[#17191A] px-6 py-6 text-white sm:px-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-md bg-[#00703C] px-2.5 py-1 text-[0.75rem] font-medium text-white" x-text="`Langkah ${activeStep().order} dari ${plan.steps.length}`"></span>
                                <span class="font-mono-num text-[0.8125rem] text-white/75" x-text="`Hari ${activeStep().day} · ${activeStep().eta_start}–${activeStep().eta_end} WIB`"></span>
                            </div>
                            <h2 class="mt-3 text-[1.5rem] leading-tight font-semibold" x-text="activeStep().title"></h2>
                            <p class="mt-1.5 text-[0.9375rem] text-white/75" x-text="activeStep().office.name"></p>
                        </div>

                        <!-- Step Body -->
                        <div class="space-y-6 p-6 sm:p-8">
                            <!-- Key Info Row -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="rounded-xl bg-[#EAF4EE] p-4">
                                    <p class="text-[0.75rem] font-medium text-[#005A30]">Tarif resmi negara</p>
                                    <p class="font-mono-num mt-1.5 text-[1.125rem] font-semibold text-[#005A30]" x-text="activeStep().fee"></p>
                                </div>
                                <div class="rounded-xl bg-[#F2F1EC] p-4">
                                    <p class="text-[0.75rem] font-medium text-[#4F5659]">Skor bersih pungli</p>
                                    <p class="font-mono-num mt-1.5 text-[1.125rem] font-semibold text-[#17191A]" x-text="`${activeStep().office.clean_rate}% (${activeStep().office.radar_label})`"></p>
                                </div>
                            </div>

                            <!-- Checklist Yang Wajib Dibawa -->
                            <div>
                                <p class="text-[0.8125rem] font-medium text-[#4F5659]">Bawa ke loket ini</p>
                                <ul class="mt-3 space-y-2.5">
                                    <template x-for="(req, i) in activeStep().requirements" :key="i">
                                        <li class="flex items-start gap-3 text-[0.9375rem] text-[#17191A]">
                                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EAF4EE] text-[0.6875rem] font-semibold text-[#005A30]">✓</span>
                                            <span x-text="req"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Radar Gagal Datang -->
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[0.8125rem] leading-relaxed text-amber-950">
                                <strong class="font-semibold">Radar Gagal Datang:</strong> <span x-text="activeStep().radar_warning"></span>
                            </div>

                            <!-- ONE-THUMB ACTION BUTTONS -->
                            <div class="space-y-3 pt-2">
                                <button
                                    type="button"
                                    @click="markActiveStepDone()"
                                    class="btn-gov min-h-[52px] w-full px-6 py-3.5 text-[1rem]"
                                >
                                    <i data-lucide="circle-check" class="h-5 w-5"></i>
                                    Sudah Beres · Masukkan Kartu ke Dompet
                                </button>

                                <div class="grid grid-cols-2 gap-3">
                                    <button
                                        type="button"
                                        @click="triggerStepRejected()"
                                        class="flex min-h-[48px] items-center justify-center gap-2 rounded-lg border border-[#C81E1E]/40 bg-white py-3 text-[0.9375rem] font-medium text-[#C81E1E] transition-colors hover:bg-red-50"
                                    >
                                        <i data-lucide="alert-triangle" class="h-4 w-4"></i>
                                        Ditolak / Tutup
                                    </button>
                                    <button
                                        type="button"
                                        @click="helpModalOpen = true"
                                        class="flex min-h-[48px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-[#FAFAF7] py-3 text-[0.9375rem] font-medium text-[#17191A] transition-colors hover:bg-[#F2F1EC]"
                                    >
                                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                                        Bantu Saya
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="flex justify-center pt-2">
                    <button type="button" @click="enterMapStage(false)" class="text-[0.875rem] font-medium text-[#4F5659] underline underline-offset-4 transition-colors hover:text-[#00703C]">
                        ← Lihat Peta 3D &amp; daftar semua tahap
                    </button>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 4: DOMPET PENUH KEMBALI                                          -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'complete'" x-cloak class="mx-auto mt-10 max-w-xl rounded-2xl border border-[#00703C]/25 bg-white p-8 text-center shadow-xs sm:p-10">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EAF4EE] text-[#00703C]">
                    <i data-lucide="shield-check" class="h-7 w-7"></i>
                </span>
                <h2 class="mt-5 text-[1.625rem] font-semibold tracking-[-0.02em] text-[#17191A]">
                    Dompet Anda penuh kembali
                </h2>
                <p class="mt-2.5 text-[0.9375rem] leading-relaxed text-[#4F5659]">
                    Seluruh kartu yang hilang telah kembali ke dompet Anda dengan tarif resmi negara dan bebas pungli.
                </p>

                <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                    <template x-for="c in cardCatalog" :key="c.key">
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#00703C]/25 bg-[#EAF4EE] px-3 py-1.5 text-[0.8125rem] font-medium text-[#005A30]">
                            ✓ <span x-text="c.label"></span>
                        </span>
                    </template>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    <button type="button" @click="resetAll()" class="btn-gov min-h-[46px] px-6 py-3 text-[0.9375rem]">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        Simulasi Ulang Dompet Ajaib
                    </button>
                    <a href="{{ route('portal.warga') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-5 py-3 text-[0.9375rem] font-medium text-[#17191A] transition-colors hover:bg-[#F2F1EC]">
                        Ke Dashboard Warga
                    </a>
                </div>
            </div>

        </div>

        <!-- CHECKLIST SAKU LAYANAN MODAL (Print PDF / Kirim WA) -->
        <div
            x-show="checklistModalOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="checklistModalOpen = false"
            @keydown.escape.window="checklistModalOpen = false"
            class="fixed inset-0 z-[70] flex items-end justify-center bg-black/50 p-4 backdrop-blur-xs sm:items-center"
        >
            <div
                id="checklist-print-sheet"
                @click.outside="checklistModalOpen = false"
                class="max-h-[90dvh] w-full max-w-lg overflow-y-auto rounded-2xl border border-[#12171A]/15 bg-white p-6 shadow-2xl sm:p-7"
            >
                <div class="flex items-start justify-between gap-3 border-b border-[#12171A]/10 pb-4">
                    <div>
                        <span class="rounded-md bg-[#EAF4EE] px-2.5 py-0.5 text-[0.75rem] font-medium text-[#0A6C3B]">SAKPINTU • Checklist Saku</span>
                        <h3 class="mt-2 text-[1.1875rem] font-semibold text-[#12171A]">Checklist Saku Layanan</h3>
                        <p class="mt-1 text-[0.8125rem] text-[#4F5659]">
                            Kota Layanan: <strong class="text-[#12171A]" x-text="city"></strong>
                            <span class="mx-1.5">•</span>
                            Dokumen: <strong class="text-[#12171A]" x-text="missingCardLabels().join(', ') || '-'"></strong>
                        </p>
                    </div>
                    <button type="button" @click="checklistModalOpen = false" aria-label="Tutup" class="no-print rounded-lg bg-[#F2F1EC] p-2 text-[#12171A] hover:bg-black/10">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="mt-4 space-y-2.5">
                    <p class="text-[0.75rem] font-semibold uppercase tracking-wide text-[#6E767A]">Urutan Urus Dokumen</p>
                    <template x-for="step in (plan.steps || [])" :key="step.id">
                        <div class="rounded-xl border border-[#12171A]/10 bg-[#FBFBF8] p-3.5">
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono-num mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0A6C3B] text-[0.6875rem] font-semibold text-white" x-text="step.order"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[0.875rem] font-semibold text-[#12171A]" x-text="step.title"></p>
                                    <p class="mt-0.5 text-[0.75rem] text-[#4F5659]" x-text="`${step.office.name} • ${step.eta_start}–${step.eta_end} WIB • ${step.fee}`"></p>
                                    <p x-show="stepDependencyHint(step)" class="mt-1 text-[0.75rem] font-medium text-[#0A6C3B]" x-text="stepDependencyHint(step)"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Ringkasan Total Tarif & Estimasi -->
                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#12171A]/10 pt-4">
                    <div class="rounded-xl border border-[#12171A]/10 bg-[#FBFBF8] px-3.5 py-2.5">
                        <p class="text-[0.75rem] text-[#6E767A]">Total Tarif Resmi</p>
                        <p class="font-mono-num mt-0.5 text-[1rem] font-bold text-[#12171A]" x-text="formatRupiah(plan.total_fee)"></p>
                    </div>
                    <div class="rounded-xl border border-[#12171A]/10 bg-[#FBFBF8] px-3.5 py-2.5">
                        <p class="text-[0.75rem] text-[#6E767A]">Estimasi Waktu Selesai</p>
                        <p class="font-mono-num mt-0.5 text-[1rem] font-bold text-[#12171A]" x-text="(plan.total_days || 1) > 1 ? `${plan.total_days} Hari Kerja` : '1 Hari Beres'"></p>
                    </div>
                </div>

                <div class="no-print mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a
                        :href="whatsappShareUrl()"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-[#0A6C3B] px-4 py-2.5 text-[0.875rem] font-semibold text-white hover:bg-[#085830]"
                    >
                        <i data-lucide="send" class="h-4 w-4"></i>
                        Kirim ke WhatsApp
                    </a>
                    <button
                        type="button"
                        @click="printChecklist()"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-[#12171A]/15 bg-white px-4 py-2.5 text-[0.875rem] font-medium text-[#12171A] hover:bg-[#F2F1EC]"
                    >
                        <i data-lucide="printer" class="h-4 w-4"></i>
                        Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- BANTU SAYA MODAL (Mode Loket: Kartu Tarif Resmi + Skrip Sopan Anti-Pungli + Live Chat CS) -->
        <div
            x-show="helpModalOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="helpModalOpen = false"
            @wheel.self.prevent="helpModalOpen = false"
            @touchmove.self.prevent="helpModalOpen = false"
            @keydown.escape.window="helpModalOpen = false"
            class="fixed inset-0 z-[70] flex items-end justify-center bg-black/50 p-4 backdrop-blur-xs sm:items-center"
        >
            <div
                @click.outside="helpModalOpen = false"
                x-sheet-dismiss="helpModalOpen = false"
                data-sheet-scroll
                class="max-h-[90dvh] w-full max-w-lg overscroll-contain overflow-y-auto rounded-2xl border border-[#17191A]/15 bg-white p-6 shadow-2xl sm:p-7"
            >
                <div data-sheet-handle class="mx-auto mb-3 h-1.5 w-10 cursor-grab rounded-full bg-black/15 sm:hidden"></div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-[1.1875rem] font-semibold text-[#17191A]" x-text="activeStep()?.title"></h3>
                    </div>
                    <button type="button" @click="helpModalOpen = false" aria-label="Tutup" class="rounded-lg bg-[#F2F1EC] p-2 text-[#17191A] transition-colors hover:bg-black/10">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="mt-5 rounded-xl bg-[#17191A] p-5 text-white">
                    <p class="text-[0.75rem] text-white/70">Tunjukkan tarif resmi ini ke petugas</p>
                    <p class="font-mono-num mt-1.5 text-[1.5rem] font-semibold text-[#FFDD00]" x-text="activeStep()?.fee"></p>
                    <p class="mt-1.5 text-[0.8125rem] text-white/80" x-text="activeStep()?.legal_basis"></p>
                </div>

                <div class="mt-4 rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-4">
                    <p class="text-[0.75rem] font-medium text-[#4F5659]">Skrip kalimat sopan dan tegas</p>
                    <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-[#17191A]" x-text="`“${activeStep()?.anti_pungli_script || ''}”`"></p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a
                        :href="activeStep()?.studio_url || '{{ route('studio') }}'"
                        class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-4 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:bg-[#F2F1EC]"
                    >
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                        Cetak Surat / Cek Berkas
                    </a>
                    <button
                        type="button"
                        @click="helpModalOpen = false; $dispatch('open-sakpintu-chat')"
                        class="btn-gov min-h-[44px] px-4 py-2.5 text-[0.875rem]"
                    >
                        <i data-lucide="headphones" class="h-4 w-4"></i>
                        Hubungi Live Chat CS
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection
