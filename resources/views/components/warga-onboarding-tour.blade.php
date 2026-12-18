@php
    $tourUserId = auth()->check() ? (string) auth()->id() : 'guest';
    $tourJustAuth = session()->has('auth_success');
    $tourIsOverview = request()->routeIs('portal.warga');
@endphp

<div
    x-data="wargaOnboardingTour({
        userId: @js($tourUserId),
        justAuthenticated: @js($tourJustAuth),
        isOverviewPage: @js($tourIsOverview),
    })"
    x-show="isOpen"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-label="Panduan interaktif Portal Warga SAKPINTU"
    class="no-print fixed inset-0 z-[90]"
>
    {{-- Full Blurred Backdrop (Welcome Step) --}}
    <div
        x-show="!spot.visible"
        x-transition.opacity.duration.200ms
        @click="closeTour(true)"
        class="fixed inset-0 bg-[#0B1F17]/55 backdrop-blur-[5px]"
    ></div>

    {{-- 4-Panel Blurred Backdrop Around Spotlight Cutout --}}
    <template x-if="spot.visible">
        <div>
            <div
                @click="closeTour(true)"
                class="fixed inset-x-0 top-0 bg-[#0B1F17]/52 backdrop-blur-[4px] transition-all duration-300"
                :style="`height: ${spot.top}px;`"
            ></div>
            <div
                @click="closeTour(true)"
                class="fixed inset-x-0 bottom-0 bg-[#0B1F17]/52 backdrop-blur-[4px] transition-all duration-300"
                :style="`top: ${spot.top + spot.height}px;`"
            ></div>
            <div
                @click="closeTour(true)"
                class="fixed left-0 bg-[#0B1F17]/52 backdrop-blur-[4px] transition-all duration-300"
                :style="`top: ${spot.top}px; width: ${spot.left}px; height: ${spot.height}px;`"
            ></div>
            <div
                @click="closeTour(true)"
                class="fixed right-0 bg-[#0B1F17]/52 backdrop-blur-[4px] transition-all duration-300"
                :style="`top: ${spot.top}px; left: ${spot.left + spot.width}px; height: ${spot.height}px;`"
            ></div>

            {{-- Glowing Emerald Spotlight Focus Frame --}}
            <div
                x-ref="spotRing"
                class="pointer-events-none fixed rounded-2xl border-2 border-[#34D399] shadow-[0_0_0_5px_rgba(16,185,129,0.22),0_12px_32px_rgba(0,0,0,0.25)]"
                :style="`top: ${spot.top}px; left: ${spot.left}px; width: ${spot.width}px; height: ${spot.height}px;`"
            ></div>
        </div>
    </template>

    {{-- Card Wrapper: Flex-Centered when Welcome Step (Zero Transform Conflict!), Exact Fixed Coords when Spotlight Active --}}
    <div
        :class="spot.visible ? 'pointer-events-none fixed inset-0 z-[95]' : 'fixed inset-0 z-[95] flex items-center justify-center p-4'"
    >
        <div
            x-ref="tourCard"
            :class="spot.visible ? 'pointer-events-auto fixed' : 'relative w-full max-w-[390px]'"
            :style="spot.visible ? cardStyle : ''"
            class="rounded-3xl border border-[#DCE7E1] bg-white p-5 shadow-[0_24px_54px_-12px_rgba(7,35,24,0.42)]"
            style="font-size: 16px;"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F5EF] px-2.5 py-1 text-[11px] font-bold text-[#006636]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#00703C]"></span>
                        <span x-text="currentStep.badge"></span>
                    </span>
                    <span class="text-[11px] font-semibold text-[#6B7280]" x-text="stepCounterLabel"></span>
                </div>
                <button
                    type="button"
                    @click="closeTour(true)"
                    aria-label="Lewati panduan"
                    class="rounded-lg px-2 py-1 text-[12px] font-semibold text-[#6B7280] transition-colors hover:bg-[#F3F4F6] hover:text-[#111827]"
                >
                    Lewati
                </button>
            </div>

            <h3 class="mt-3 text-[17px] leading-snug font-bold tracking-tight text-[#111827]" x-text="currentStep.title"></h3>
            <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#4B5563]" x-text="currentStep.desc"></p>

            <div x-show="currentStep.tip" class="mt-3 rounded-xl border border-[#00703C]/12 bg-[#F4FAF6] px-3 py-2 text-[12px] leading-snug font-medium text-[#0B5338]">
                <span x-text="currentStep.tip"></span>
            </div>

            {{-- Progress Dots + Navigation Controls --}}
            <div class="mt-4 flex items-center justify-between gap-3 border-t border-black/[0.06] pt-3.5">
                <div class="flex items-center gap-1.5">
                    <template x-for="(s, idx) in activeSteps" :key="s.id">
                        <span
                            :class="stepIndex === idx ? 'w-5 bg-[#006636]' : (idx < stepIndex ? 'w-1.5 bg-[#86EFAC]' : 'w-1.5 bg-[#D1D5DB]')"
                            class="h-1.5 rounded-full transition-all duration-200"
                        ></span>
                    </template>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        x-show="stepIndex > 0"
                        @click="prevStep()"
                        class="rounded-xl border border-black/10 bg-white px-3 py-2 text-[12.5px] font-semibold text-[#374151] transition-colors hover:bg-[#F3F4F6]"
                    >
                        Kembali
                    </button>
                    <button
                        type="button"
                        @click="nextStep()"
                        class="btn-gov !rounded-xl px-4 py-2 text-[12.5px] font-semibold"
                    >
                        <span x-text="currentStep.cta"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
