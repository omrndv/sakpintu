{{-- SECTION 02: LIVING EDITORIAL TRANSIT TIMELINE (Centered Vertical Track + Balanced Detail Panel) --}}
<section
    data-reveal
    x-data="livingCivicHero({ diagnoseBase: '{{ route('diagnose') }}' })"
    class="border-b border-[#142B24]/[0.08] bg-[#FAF9F5] py-20 sm:py-28 lg:py-32"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        {{-- Top Editorial Header + Live Summary --}}
        <div class="flex flex-col justify-between gap-8 border-b border-[#142B24]/12 pb-8 lg:flex-row lg:items-end">
            <div class="max-w-xl">
                <p class="text-[0.8125rem] font-medium tracking-[0.06em] text-[#087F5B]">Simulasi Rute Instansi</p>
                <h2 class="mt-2.5 font-sans text-[2rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#142B24] sm:text-[2.65rem]">
                    Satu alur jelas, tanpa bolak-balik antar loket.
                </h2>
            </div>

            <div class="flex flex-wrap items-end gap-8">
                <div>
                    <p class="text-[0.75rem] font-medium text-[#5E756D]">
                        <span class="font-mono-num font-bold text-[#087F5B]" x-text="`${computedSteps().length} tahap berurutan`"></span> · Total Tarif Resmi
                    </p>
                    <p class="font-mono-num mt-1 text-[1.75rem] font-bold tracking-tight text-[#073D30]" x-text="totalOfficialFee()"></p>
                </div>
                <a
                    :href="diagnoseUrl()"
                    class="inline-flex min-h-[46px] items-center gap-2 rounded-xl bg-[#073D30] px-5 py-2.5 text-[0.875rem] font-semibold text-white transition-colors hover:bg-[#087F5B]"
                >
                    <span>Buka Lembar Siap Loket</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>

        {{-- Clean Two-Part Toolbar: Document Toggles Left, Preset Tabs Right --}}
        <div class="flex flex-col justify-between gap-5 border-b border-[#142B24]/10 py-5 lg:flex-row lg:items-center">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Pilih kombinasi dokumen">
                <span class="mr-1 text-[0.8125rem] font-medium text-[#5E756D]">Dokumen:</span>
                <template x-for="doc in Object.values(docCatalog)" :key="doc.key">
                    <button
                        type="button"
                        @click="toggleDoc(doc.key)"
                        :aria-pressed="selectedDocs.includes(doc.key).toString()"
                        class="inline-flex min-h-[34px] items-center gap-1.5 rounded-full px-3.5 py-1 text-[0.8125rem] font-medium transition-colors"
                        :class="selectedDocs.includes(doc.key)
                            ? 'bg-[#073D30] text-white'
                            : 'bg-[#142B24]/[0.05] text-[#3B524A] hover:bg-[#142B24]/10'"
                    >
                        <span x-text="selectedDocs.includes(doc.key) ? '✓' : '+'" class="text-[0.75rem]"></span>
                        <span x-text="doc.label"></span>
                    </button>
                </template>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-[0.84rem]">
                <template x-for="preset in Object.values(presets)" :key="preset.key">
                    <button
                        type="button"
                        @click="applyPreset(preset.key)"
                        class="pb-1 font-semibold transition-colors"
                        :class="activeJourneyKey === preset.key
                            ? 'border-b-2 border-[#087F5B] text-[#073D30]'
                            : 'text-[#5E756D] hover:text-[#142B24]'"
                        x-text="preset.label"
                    ></button>
                </template>
            </div>
        </div>

        {{-- Living Connected Transit Timeline + Balanced Detail Surface --}}
        <div class="mt-10 grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">
            {{-- Left: Connected Animated Nodes (px-3 = 12px + half of w-10 (20px) = 32px exact center) --}}
            <div class="lg:col-span-7">
                <div class="mb-3 flex items-center justify-between px-3">
                    <span class="text-[0.75rem] font-semibold tracking-[0.06em] text-[#5E756D] uppercase">Urutan Kunjungan</span>
                    <button
                        type="button"
                        @click="toggleAutoCycle()"
                        class="inline-flex items-center gap-1.5 text-[0.75rem] font-semibold text-[#4C635B] transition-colors hover:text-[#073D30]"
                    >
                        <span class="h-1.5 w-1.5 rounded-full" :class="autoCycle && !comfortMode ? 'bg-[#087F5B] animate-pulse' : 'bg-[#5E756D]/40'"></span>
                        <span x-text="autoCycle && !comfortMode ? 'Alur hidup (klik untuk jeda)' : 'Alur dijeda (klik untuk putar)'"></span>
                    </button>
                </div>

                <div class="relative">
                    {{-- Vertical Flowing Transit Track: Dead-center at 32px (px-3 [12px] + w-10/2 [20px]) --}}
                    <div class="pointer-events-none absolute top-8 bottom-8 left-[31px] w-[2px] overflow-hidden" aria-hidden="true">
                        <svg class="h-full w-full" preserveAspectRatio="none">
                            <line x1="1" y1="0" x2="1" y2="100%" stroke="#087F5B" stroke-opacity="0.32" stroke-width="2" class="civic-road-dash" />
                        </svg>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(step, idx) in computedSteps()" :key="step.key">
                            <button
                                type="button"
                                @click="selectStep(idx)"
                                class="group relative flex w-full items-center justify-between gap-6 rounded-2xl px-3 py-4 text-left transition-all duration-300"
                                :class="activeStepIdx === idx
                                    ? 'bg-white shadow-[0_16px_38px_-20px_rgba(7,61,48,0.2)]'
                                    : 'hover:bg-white/60'"
                            >
                                <div class="flex min-w-0 items-center gap-4">
                                    {{-- Living Transit Node (40x40 centered on 32px track) --}}
                                    <div class="relative flex h-10 w-10 shrink-0 items-center justify-center">
                                        <span
                                            x-show="activeStepIdx === idx && !comfortMode"
                                            class="absolute inset-0 rounded-full bg-[#087F5B]/25 animate-ping"
                                            aria-hidden="true"
                                        ></span>
                                        <span
                                            class="font-mono-num relative flex h-9 w-9 items-center justify-center rounded-full text-[0.8125rem] font-bold transition-all duration-300"
                                            :class="activeStepIdx === idx
                                                ? 'bg-[#073D30] text-white scale-105 shadow-sm'
                                                : 'border border-[#142B24]/15 bg-[#FAF9F5] text-[#5E756D] group-hover:border-[#087F5B] group-hover:text-[#073D30]'"
                                            x-text="String(step.stepNo).padStart(2, '0')"
                                        ></span>
                                    </div>

                                    <div class="min-w-0">
                                        <p
                                            class="text-[1.0625rem] font-semibold tracking-tight transition-colors"
                                            :class="activeStepIdx === idx ? 'text-[#073D30]' : 'text-[#142B24] group-hover:text-[#087F5B]'"
                                            x-text="step.label"
                                        ></p>
                                        <p class="mt-0.5 text-[0.84rem] text-[#5E756D]">
                                            <span x-text="step.office"></span> · <span x-text="step.sla"></span>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-3 pr-2">
                                    <span
                                        class="font-mono-num text-[0.875rem] font-semibold"
                                        :class="step.fee === 0 ? 'text-[#087F5B]' : 'text-[#8A5A10]'"
                                        x-text="step.feeLabel"
                                    ></span>
                                    <i
                                        data-lucide="arrow-right"
                                        class="h-4 w-4 transition-all duration-300"
                                        :class="activeStepIdx === idx ? 'translate-x-1 text-[#087F5B]' : 'text-[#5E756D]/40 group-hover:text-[#142B24]'"
                                    ></i>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Right: Balanced Editorial Detail Surface --}}
            <div class="lg:col-span-5">
                <template x-if="activeStep()">
                    <div class="relative overflow-hidden rounded-2xl bg-white p-7 shadow-[0_18px_44px_-24px_rgba(7,61,48,0.14)] sm:p-9">
                        <span
                            class="font-mono-num pointer-events-none absolute top-4 right-6 text-[3.5rem] leading-none font-bold text-[#142B24]/[0.05] select-none"
                            x-text="String(activeStep().stepNo).padStart(2, '0')"
                            aria-hidden="true"
                        ></span>

                        <p class="font-mono-num text-[0.8rem] font-semibold text-[#087F5B]" x-text="activeStep().legal"></p>
                        <h3 class="mt-2 text-[1.4rem] font-semibold tracking-tight text-[#142B24]" x-text="activeStep().label"></h3>
                        <p class="mt-3 text-[0.95rem] leading-[1.75] text-[#3B524A]" x-text="activeStep().tip"></p>

                        <div class="mt-6 space-y-2 border-t border-[#142B24]/10 pt-5">
                            <p class="text-[0.75rem] font-semibold tracking-[0.06em] text-[#5E756D] uppercase">Syarat yang dibawa</p>
                            <template x-for="req in activeStep().reqs" :key="req">
                                <p class="text-[0.875rem] text-[#142B24]" x-text="'· ' + req"></p>
                            </template>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-[#142B24]/10 pt-5 text-[0.8125rem]">
                            <span class="text-[#5E756D]">Indeks kebersihan loket</span>
                            <span class="font-mono-num font-bold text-[#073D30]" x-text="`${activeStep().cleanRate}% Aman`"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>
