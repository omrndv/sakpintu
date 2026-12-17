{{-- Section 3: Jalur Belajar Utama (Context-Aware Roadmap + 5-Step Interactive Rail) --}}
<section id="jalur-belajar" aria-labelledby="jalur-heading">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        {{-- 1. SECTION HEADER --}}
        <div class="mb-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-[60ch]">
                <p class="mb-3 text-[0.75rem] font-semibold uppercase tracking-[0.08em] text-[#00703C]">
                    JALUR BELAJAR UTAMA
                </p>
                <h2 id="jalur-heading" class="section-heading mb-3.5">
                    Persiapan sebelum ke loket dalam 5 tahap
                </h2>
                <p class="text-[0.96875rem] leading-relaxed text-[#4F5659]">
                    Pilih kasus Anda, lalu klik tahap untuk melihat langkah praktisnya.
                </p>
            </div>

            <div class="hidden shrink-0 items-center gap-2 pb-1 text-xs font-medium text-[#6E767A] lg:inline-flex">
                <i data-lucide="keyboard" class="h-4 w-4 text-[#6E767A]" stroke-width="1.75" aria-hidden="true"></i>
                <span>Gunakan tombol ← → atau klik tahap</span>
            </div>
        </div>

        {{-- 2. CONTEXT-AWARE SCENARIO SWITCHER --}}
        <div class="mb-10">
            <div
                role="tablist"
                aria-label="Pilih skenario layanan"
                class="scenario-bar grid grid-cols-2 gap-1.5 md:grid-cols-4"
            >
                <template x-for="(sc, idx) in lpScenarios" :key="sc.id">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="idx === activeLpScenarioIdx ? 'true' : 'false'"
                        @click="lpSelectScenario(idx)"
                        class="scenario-tab inline-flex items-center justify-center gap-2 px-3.5 py-2.5 text-sm"
                        :class="idx === activeLpScenarioIdx ? 'is-active' : ''"
                    >
                        <span
                            class="inline-flex h-4 w-4 shrink-0 items-center justify-center"
                            :class="idx === activeLpScenarioIdx ? 'text-[#00703C]' : 'text-[#6E767A]'"
                            aria-hidden="true"
                        >
                            <span x-show="sc.icon === 'compass'" class="inline-flex"><i data-lucide="compass" class="h-4 w-4" stroke-width="1.75"></i></span>
                            <span x-show="sc.icon === 'wallet'" class="inline-flex"><i data-lucide="wallet" class="h-4 w-4" stroke-width="1.75"></i></span>
                            <span x-show="sc.icon === 'car'" class="inline-flex"><i data-lucide="car" class="h-4 w-4" stroke-width="1.75"></i></span>
                            <span x-show="sc.icon === 'book-open'" class="inline-flex"><i data-lucide="book-open" class="h-4 w-4" stroke-width="1.75"></i></span>
                        </span>
                        <span class="truncate" x-text="sc.label"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- 3. INTERACTIVE 5-STEP HORIZONTAL CONNECTED RAIL --}}
        <div class="mb-8">
            <div class="mb-4 flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.06em] text-[#6E767A]">
                    Anda sedang di tahap mana?
                </p>
                <p class="text-xs text-[#6E767A] lg:hidden">
                    Geser atau ketuk tahap
                </p>
            </div>

            <div class="no-scrollbar relative -mx-2 overflow-x-auto px-2 pb-2">
                <div class="relative min-w-[640px] md:min-w-0">
                    {{-- Continuous 2px Connecting Track behind the 5 Step Badges --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute top-[19px] right-[10%] left-[10%] z-0 h-[2px] bg-[#E2E1DC]"
                    >
                        <div
                            class="rail-track-fill h-full bg-[#00703C]"
                            :style="'width: ' + lpTrackPercent + '%'"
                            style="width: 0%;"
                        ></div>
                    </div>

                    {{-- 5 Step Nodes --}}
                    <div class="relative z-10 grid grid-cols-5 gap-3 md:gap-4">
                        <template x-for="(step, idx) in currentLpScenario.steps" :key="idx">
                            <button
                                type="button"
                                @click="lpSelectStep(idx)"
                                :aria-current="idx === activeLpStepIdx ? 'step' : 'false'"
                                class="step-node-btn group flex flex-col items-center rounded-xl px-1.5 py-1 text-center focus:outline-none"
                            >
                                <span
                                    class="step-badge tabular-nums mb-3 inline-flex h-10 w-10 items-center justify-center rounded-full border-[1.5px] text-[13px] font-semibold"
                                    :class="idx === activeLpStepIdx
                                        ? 'border-[#00703C] bg-[#00703C] text-white ring-4 ring-[#E6F4EC]'
                                        : (idx < activeLpStepIdx
                                            ? 'border-[#00703C]/40 bg-[#E6F4EC] text-[#00703C]'
                                            : 'border-[#E2E1DC] bg-white text-[#6E767A]')"
                                    x-text="String(idx + 1).padStart(2, '0')"
                                ></span>
                                <span
                                    class="max-w-[14ch] text-[13.5px] leading-snug"
                                    :class="idx === activeLpStepIdx
                                        ? 'font-semibold text-[#17191A]'
                                        : 'font-medium text-[#4F5659] group-hover:text-[#17191A]'"
                                    x-text="step.shortTitle"
                                ></span>
                                <span
                                    class="mt-1.5 h-4 text-[11px] font-semibold text-[#00703C] transition-opacity"
                                    :class="idx === activeLpStepIdx ? 'opacity-100' : 'opacity-0'"
                                >
                                    Sedang dilihat
                                </span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. SPACIOUS FOCUSED DETAIL CARD --}}
        <article aria-live="polite" class="detail-card">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- LEFT COLUMN (7 COLS): ACTION & GUIDANCE --}}
                <div class="flex flex-col lg:col-span-7">
                    {{-- Meta Line --}}
                    <div class="mb-3 flex flex-wrap items-center gap-2 text-xs">
                        <span
                            class="tabular-nums font-semibold tracking-[0.06em] text-[#00703C]"
                            x-text="'TAHAP ' + String(activeLpStepIdx + 1).padStart(2, '0') + ' DARI 05'"
                        >
                            TAHAP 01 DARI 05
                        </span>
                        <span aria-hidden="true" class="text-[#C8C6BF]">•</span>
                        <span class="font-medium text-[#6E767A]" x-text="currentLpScenario.label">Alur Umum</span>
                    </div>

                    {{-- Step Title --}}
                    <h3 class="detail-heading mb-3.5" x-text="currentLpStep.title">
                        {{ $learningPath[0]['title'] ?? 'Kenali kebutuhan layanan Anda sejak awal' }}
                    </h3>

                    {{-- Clear 2-sentence explanation --}}
                    <p class="mb-6 text-[0.96875rem] leading-[1.65] text-[#4F5659]" x-text="currentLpStep.desc">
                        {{ $learningPath[0]['summary'] ?? '' }}
                    </p>

                    {{-- Scannable Reading Bullets --}}
                    <div class="mb-7">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.06em] text-[#6E767A]">
                            Yang perlu dilakukan:
                        </p>
                        <ul class="space-y-2.5">
                            <template x-for="(item, bIdx) in currentLpStep.actions" :key="bIdx">
                                <li class="flex items-start gap-3 text-[0.9375rem] leading-relaxed text-[#17191A]">
                                    <i data-lucide="check-circle-2" class="mt-0.5 h-[18px] w-[18px] shrink-0 text-[#00703C]" stroke-width="1.75" aria-hidden="true"></i>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Action Footer Row --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E2E1DC] pt-5">
                        <a
                            :href="lpRouteUrl(currentLpStep.routeKey)"
                            class="lp-btn-cta inline-flex items-center justify-center gap-2 px-5 text-sm"
                        >
                            <span x-text="currentLpStep.ctaLabel">Mulai Diagnosa</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" stroke-width="1.75" aria-hidden="true"></i>
                        </a>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="lpStepPrev()"
                                :disabled="activeLpStepIdx === 0"
                                class="btn-step-nav inline-flex items-center gap-1.5 px-3.5 text-sm"
                            >
                                <i data-lucide="arrow-left" class="h-4 w-4" stroke-width="1.75" aria-hidden="true"></i>
                                <span>Sebelumnya</span>
                            </button>
                            <button
                                type="button"
                                @click="lpStepNext()"
                                :disabled="activeLpStepIdx >= currentLpScenario.steps.length - 1"
                                class="btn-step-nav inline-flex items-center gap-1.5 px-3.5 text-sm"
                            >
                                <span>Tahap berikutnya</span>
                                <i data-lucide="arrow-right" class="h-4 w-4" stroke-width="1.75" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN (5 COLS): PRACTICAL FIELD CONTEXT CARD --}}
                <aside class="context-box rounded-2xl border border-[#E2E1DC] bg-[#FAFAF7] p-6 lg:col-span-5">
                    <p class="mb-4 text-[0.72rem] font-semibold uppercase tracking-[0.07em] text-[#6E767A]">
                        INFO PRAKTIS DI LAPANGAN
                    </p>

                    {{-- Key-Value Row 1: Tujuan / Instansi --}}
                    <div class="flex items-start gap-3 border-t border-[#E2E1DC] py-3.5">
                        <i data-lucide="building-2" class="mt-0.5 h-[18px] w-[18px] shrink-0 text-[#4F5659]" stroke-width="1.75" aria-hidden="true"></i>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-[#6E767A]">Tujuan / Instansi</p>
                            <p class="mt-0.5 text-sm font-semibold leading-snug text-[#17191A]" x-text="currentLpStep.agency"></p>
                        </div>
                    </div>

                    {{-- Key-Value Row 2: Acuan Biaya Resmi --}}
                    <div class="mb-4 flex items-start gap-3 border-t border-[#E2E1DC] py-3.5">
                        <i
                            data-lucide="banknote"
                            class="mt-0.5 h-[18px] w-[18px] shrink-0"
                            :class="currentLpStep.tariffFree ? 'text-[#00703C]' : 'text-[#4F5659]'"
                            stroke-width="1.75"
                            aria-hidden="true"
                        ></i>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-[#6E767A]">Acuan Biaya Resmi</p>
                            <p
                                class="tabular-nums mt-0.5 text-sm font-semibold leading-snug"
                                :class="currentLpStep.tariffFree ? 'text-[#00703C]' : 'text-[#17191A]'"
                                x-text="currentLpStep.tariff"
                            ></p>
                        </div>
                    </div>

                    {{-- Gold Callout: Jebakan Umum (Anti Bolak-Balik) --}}
                    <div class="rounded-xl border border-[#EAD7B0] bg-[#FBF3E1] p-4">
                        <div class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-[#B38129]">
                            <i data-lucide="alert-triangle" class="h-4 w-4 shrink-0" stroke-width="1.75" aria-hidden="true"></i>
                            <span>Jebakan Umum (Anti Bolak-Balik)</span>
                        </div>
                        <p class="text-[0.84375rem] leading-relaxed text-[#142B24]" x-text="currentLpStep.trap"></p>
                    </div>
                </aside>
            </div>
        </article>
    </div>
</section>
