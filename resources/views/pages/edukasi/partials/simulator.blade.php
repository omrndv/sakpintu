{{-- Section 4: Civic Quest — Dark Forest Stage + Focused Simulation Theater Modal --}}
<section id="civic-quest" class="bg-[#FAFAF7]" aria-labelledby="cq-heading">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="civic-stage">
            <div class="relative z-10 grid grid-cols-1 items-stretch lg:grid-cols-12">
                {{-- LEFT (6 cols): Editorial Copy & Primary CTA --}}
                <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-6 lg:py-12 lg:pr-8 lg:pl-12">
                    <p class="mb-3.5 text-xs font-semibold uppercase tracking-[0.12em] text-[#8CD9BC]">
                        Civic Quest · Simulasi Keputusan
                    </p>

                    <h2 id="cq-heading" class="stage-heading mb-4">
                        Latih keputusan sebelum menghadapi loket nyata
                    </h2>

                    <p class="mb-7 max-w-[46ch] text-[0.96875rem] leading-relaxed text-[#CBE5DA]">
                        Latih keputusan dengan data sintetis tanpa unggah dokumen pribadi. Lihat langsung dampaknya pada waktu, biaya, dan keamanan berkas.
                    </p>

                    <div>
                        <button
                            type="button"
                            @click="cqOpenTheater(cqNextIncompleteScenario())"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2.5 rounded-[14px] bg-white px-6 text-[0.9375rem] font-semibold text-[#063228] shadow-sm transition-colors hover:bg-[#F3FBF7]"
                        >
                            <span>Mulai Simulasi</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" stroke-width="2" aria-hidden="true"></i>
                        </button>

                        <p class="tabular-nums mt-3.5 text-xs text-[#A3D2C0]">
                            3 skenario nyata · ~2 menit · 100% privat di browser
                        </p>
                    </div>
                </div>

                {{-- RIGHT (6 cols): Elevated White Scenario List Card --}}
                <div class="flex items-center p-6 sm:p-8 lg:col-span-6 lg:py-9 lg:pr-9 lg:pl-4">
                    <div class="nyaman-border w-full rounded-[20px] border border-[#E2E1DC]/60 bg-white p-2 shadow-[0_18px_40px_-18px_rgba(4,37,29,0.35)]">
                        {{-- Card Header --}}
                        <div class="flex items-center justify-between border-b border-[#ECEAE4] px-4 pt-3 pb-2.5">
                            <span class="text-xs font-semibold uppercase tracking-[0.06em] text-[#4F5659]">
                                Pilih Skenario Latihan
                            </span>
                            <span class="tabular-nums text-xs font-semibold text-[#00703C]" x-text="cqCompletedIds.length + '/3 tuntas'">
                                0/3 tuntas
                            </span>
                        </div>

                        {{-- 3 Interactive Scenario Rows --}}
                        <div class="divide-y divide-[#ECEAE4]">
                            <template x-for="(sc, idx) in cqScenarios" :key="sc.id">
                                <button
                                    type="button"
                                    @click="cqOpenTheater(idx)"
                                    class="scenario-row flex w-full items-center justify-between gap-3.5 px-4 py-3.5 text-left first:rounded-t-xl last:rounded-b-xl"
                                >
                                    <div class="flex min-w-0 items-start gap-3.5">
                                        <span
                                            class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                                            :class="cqCompletedIds.includes(sc.id) ? 'bg-[#E6F4EC] text-[#00703C]' : 'bg-[#F2F1EC] text-[#063228]'"
                                        >
                                            <span x-show="cqCompletedIds.includes(sc.id)" class="inline-flex">
                                                <i data-lucide="check" class="h-[18px] w-[18px]" stroke-width="2.25" aria-hidden="true"></i>
                                            </span>
                                            <span x-show="!cqCompletedIds.includes(sc.id) && sc.icon === 'wallet'" class="inline-flex">
                                                <i data-lucide="wallet" class="h-[18px] w-[18px]" stroke-width="1.75" aria-hidden="true"></i>
                                            </span>
                                            <span x-show="!cqCompletedIds.includes(sc.id) && sc.icon === 'shield-alert'" class="inline-flex">
                                                <i data-lucide="shield-alert" class="h-[18px] w-[18px]" stroke-width="1.75" aria-hidden="true"></i>
                                            </span>
                                            <span x-show="!cqCompletedIds.includes(sc.id) && sc.icon === 'scan-line'" class="inline-flex">
                                                <i data-lucide="scan-line" class="h-[18px] w-[18px]" stroke-width="1.75" aria-hidden="true"></i>
                                            </span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[0.90625rem] font-semibold leading-snug text-[#17191A]" x-text="sc.title"></p>
                                            <div class="mt-1 flex items-center gap-2">
                                                <span class="text-xs text-[#6E767A]" x-text="sc.subtitle"></span>
                                                <span x-show="cqCompletedIds.includes(sc.id)" class="text-xs font-semibold text-[#00703C]">· Tuntas</span>
                                            </div>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="row-arrow h-4 w-4 shrink-0 text-[#6E767A]" stroke-width="1.75" aria-hidden="true"></i>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LAYER 2: FOCUSED SIMULATION THEATER MODAL --}}
<div
    id="cqTheaterBackdrop"
    class="theater-backdrop fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-3 sm:p-6"
    :class="cqActiveScenarioIdx !== null ? 'is-open' : ''"
    :aria-hidden="cqActiveScenarioIdx === null ? 'true' : 'false'"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cqTheaterTitle"
    @click.self="cqCloseTheater()"
>
    <div
        class="theater-dialog flex max-h-[92vh] w-full max-w-[780px] flex-col overflow-hidden border border-[#E2E1DC]"
        x-show="cqActiveScenarioIdx !== null"
        x-cloak
    >
        {{-- TOP BAR --}}
        <div class="shrink-0 border-b border-[#E2E1DC] bg-white px-5 py-4 sm:px-7">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p
                        class="tabular-nums text-xs font-semibold uppercase tracking-[0.08em] text-[#00703C]"
                        x-text="cqIsDebrief ? 'Ringkasan Kesiapan' : 'Keputusan ' + (cqStepIdx + 1) + ' dari ' + (cqCurrentScenario?.steps.length || 3)"
                    >
                        Keputusan 1 dari 3
                    </p>
                    <h3 id="cqTheaterTitle" class="mt-0.5 truncate text-base font-semibold tracking-[-0.02em] text-[#17191A] sm:text-lg" x-text="cqCurrentScenario?.title || ''"></h3>
                </div>
                <button
                    type="button"
                    @click="cqCloseTheater()"
                    aria-label="Tutup simulasi"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E2E1DC] text-[#4F5659] transition-colors hover:bg-[#F2F1EC] hover:text-[#17191A]"
                >
                    <i data-lucide="x" class="h-4 w-4" stroke-width="2" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Thin 3-Segment Progress Bar --}}
            <div class="mt-3.5 grid grid-cols-3 gap-2" aria-hidden="true">
                <template x-for="(_, i) in (cqCurrentScenario?.steps || [])" :key="i">
                    <div
                        class="h-1.5 rounded-full transition-colors duration-300"
                        :class="(cqIsDebrief || i < cqStepIdx || (i === cqStepIdx && cqSelectedOptionIdx !== null))
                            ? 'bg-[#00703C]'
                            : ((!cqIsDebrief && i === cqStepIdx && cqSelectedOptionIdx === null) ? 'bg-[#00703C]/35' : 'bg-[#E2E1DC]')"
                    ></div>
                </template>
            </div>
        </div>

        {{-- LIVE CONSEQUENCE TELEMETRY STRIP --}}
        <div class="shrink-0 border-b border-[#E2E1DC] bg-[#F2F1EC] px-5 py-3 sm:px-7">
            <div class="grid grid-cols-3 gap-3 sm:gap-6">
                <div class="min-w-0">
                    <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#6E767A]">
                        <i data-lucide="clock" class="h-3.5 w-3.5 shrink-0" stroke-width="1.75" aria-hidden="true"></i>
                        <span class="truncate">Estimasi Waktu</span>
                    </p>
                    <p
                        class="tabular-nums mt-0.5 truncate text-xs font-semibold transition-colors sm:text-sm"
                        :class="cqTelemetry.extraDays === 0 ? 'text-[#00703C]' : (cqTelemetry.extraDays === 1 ? 'text-[#B4690E]' : 'text-[#C81E1E]')"
                        x-text="cqTelemetry.extraDays === 0 ? 'Efisien (1 hari)' : '+' + cqTelemetry.extraDays + ' hari bolak-balik'"
                    ></p>
                </div>
                <div class="min-w-0">
                    <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#6E767A]">
                        <i data-lucide="banknote" class="h-3.5 w-3.5 shrink-0" stroke-width="1.75" aria-hidden="true"></i>
                        <span class="truncate">Biaya Keluar</span>
                    </p>
                    <p
                        class="tabular-nums mt-0.5 truncate text-xs font-semibold transition-colors sm:text-sm"
                        :class="cqTelemetry.extraCost === 0 ? 'text-[#00703C]' : 'text-[#C81E1E]'"
                        x-text="cqTelemetry.extraCost === 0 ? 'Rp 0 (Resmi)' : '+Rp ' + cqTelemetry.extraCost.toLocaleString('id-ID') + ' pungli'"
                    ></p>
                </div>
                <div class="min-w-0">
                    <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#6E767A]">
                        <i data-lucide="shield-check" class="h-3.5 w-3.5 shrink-0" stroke-width="1.75" aria-hidden="true"></i>
                        <span class="truncate">Keamanan Data</span>
                    </p>
                    <p
                        class="tabular-nums mt-0.5 truncate text-xs font-semibold transition-colors sm:text-sm"
                        :class="cqTelemetry.hasRisk ? 'text-[#C81E1E]' : 'text-[#00703C]'"
                        x-text="cqTelemetry.hasRisk ? 'Beresiko' : 'Aman'"
                    ></p>
                </div>
            </div>
        </div>

        {{-- SCROLLABLE MAIN SCENE / DEBRIEF BODY --}}
        <div id="cqTheaterBody" class="flex-1 overflow-y-auto px-5 py-6 sm:px-8 sm:py-8">
            {{-- STEP VIEW --}}
            <template x-if="!cqIsDebrief && cqCurrentStep">
                <div class="reveal-anim mx-auto max-w-[660px]">
                    <div class="mb-3.5 inline-flex items-center gap-2 text-xs font-medium text-[#4F5659]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#00703C]" stroke-width="1.75" aria-hidden="true"></i>
                        <span class="tabular-nums" x-text="cqCurrentStep.location"></span>
                    </div>

                    <p class="mb-5 text-[1.0625rem] font-medium leading-[1.6] text-[#17191A]" x-text="cqCurrentStep.narrative"></p>

                    {{-- Quote Block --}}
                    <template x-if="cqCurrentStep.quote">
                        <blockquote
                            class="my-5 rounded-xl border border-[#E2E1DC] border-l-[3px] bg-white p-4 sm:p-5"
                            :class="cqCurrentStep.quote.tone === 'warn' ? 'border-l-[#B38129]' : 'border-l-[#00703C]'"
                        >
                            <p class="mb-1.5 text-xs font-semibold uppercase tracking-[0.06em] text-[#6E767A]" x-text="cqCurrentStep.quote.speaker"></p>
                            <p class="text-[0.96875rem] italic leading-relaxed text-[#17191A]" x-text="cqCurrentStep.quote.text"></p>
                        </blockquote>
                    </template>

                    {{-- Synthetic Visuals for Document Quality Scenario --}}
                    <template x-if="cqCurrentStep.visualType === 'glare'">
                        <div class="relative my-5 flex flex-col items-center justify-center overflow-hidden rounded-2xl border border-[#26302D] bg-[#141A18] p-5 sm:p-6">
                            <div class="relative flex aspect-[1.586/1] w-full max-w-[320px] flex-col justify-between overflow-hidden rounded-xl bg-gradient-to-br from-[#DDF0FA] via-[#CBE8F7] to-[#B5DCF0] p-3.5 text-[#102A3C] shadow-lg">
                                <div class="border-b border-[#102A3C]/15 pb-1 text-center">
                                    <p class="text-[8px] font-bold uppercase tracking-[0.08em]">PROVINSI CONTOH · KOTA SINTETIS</p>
                                    <p class="text-[7px] font-semibold uppercase text-[#1D4E6E]">KARTU TANDA PENDUDUK (SINTETIS)</p>
                                </div>
                                <div class="my-auto flex items-center justify-between gap-2 py-1">
                                    <div class="min-w-0 flex-1 space-y-0.5">
                                        <p class="tabular-nums text-[10px] font-bold">NIK : 337401-XXXX-0001</p>
                                        <p class="truncate text-[8px]">Nama : BUDI SANTOSO</p>
                                        <p class="text-[8px]">TTL : SEMARANG, 17-08-1995</p>
                                        <p class="text-[8px]">Alamat : JL. CONTOH NO. 01</p>
                                    </div>
                                    <div class="flex h-16 w-12 shrink-0 flex-col items-center justify-end overflow-hidden rounded border border-white/60 bg-[#1D70B8]/85">
                                        <div class="mb-0.5 h-5 w-5 rounded-full bg-[#F5D0B5]"></div>
                                        <div class="h-6 w-9 rounded-t-full bg-[#173247]"></div>
                                    </div>
                                </div>
                                <div class="flex justify-between border-t border-[#102A3C]/10 pt-1 text-[7px] text-[#3C5C72]">
                                    <span>DATA SINTETIS</span><span>SAKPINTU</span>
                                </div>
                                <div aria-hidden="true" class="ktp-glare pointer-events-none absolute inset-0"></div>
                            </div>
                            <p class="mt-3 flex items-center gap-1.5 text-[11px] font-medium text-[#FDECEC]">
                                <i data-lucide="alert-circle" class="h-3.5 w-3.5 text-[#F87171]" stroke-width="2" aria-hidden="true"></i>
                                <span>Pantulan cahaya flash menutupi bagian angka NIK</span>
                            </p>
                        </div>
                    </template>

                    <template x-if="cqCurrentStep.visualType === 'cropped'">
                        <div class="relative my-5 flex flex-col items-center justify-center overflow-hidden rounded-2xl border border-[#26302D] bg-[#141A18] p-5 sm:p-6">
                            <div class="relative flex aspect-[1.586/1] w-full max-w-[320px] items-center justify-center overflow-hidden rounded-xl border border-dashed border-white/30 bg-[#1C2421]">
                                <div class="flex h-full w-full flex-col justify-between rounded-xl bg-gradient-to-br from-[#DDF0FA] via-[#CBE8F7] to-[#B5DCF0] p-3.5 text-[#102A3C] shadow-lg" style="transform: rotate(-8deg) scale(1.16) translate(22px, 8px);">
                                    <div class="border-b border-[#102A3C]/15 pb-1 text-center">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.08em]">PROVINSI CONTOH · KOTA SINTETIS</p>
                                    </div>
                                    <div class="my-auto flex items-center justify-between gap-2 py-1">
                                        <div class="min-w-0 flex-1 space-y-0.5">
                                            <p class="tabular-nums text-[10px] font-bold">NIK : 337401-XXXX-0001</p>
                                            <p class="truncate text-[8px]">Nama : BUDI SANTOSO</p>
                                            <p class="text-[8px]">Alamat : JL. CONTOH NO. 01</p>
                                        </div>
                                        <div class="h-16 w-12 shrink-0 rounded border border-white/60 bg-[#1D70B8]/85"></div>
                                    </div>
                                    <div class="text-[7px] text-[#3C5C72]">DATA SINTETIS</div>
                                </div>
                            </div>
                            <p class="mt-3 flex items-center gap-1.5 text-[11px] font-medium text-[#FEF4E2]">
                                <i data-lucide="crop" class="h-3.5 w-3.5 text-[#FBBF24]" stroke-width="2" aria-hidden="true"></i>
                                <span>Posisi kartu miring &amp; sudut kanan terpotong bingkai</span>
                            </p>
                        </div>
                    </template>

                    <template x-if="cqCurrentStep.visualType === 'oversized'">
                        <div class="my-5 flex flex-col justify-between gap-4 rounded-2xl border border-[#E2E1DC] bg-white p-4 sm:flex-row sm:items-center sm:p-5">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FDECEC] text-[#C81E1E]">
                                    <i data-lucide="file-warning" class="h-5 w-5" stroke-width="1.75" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-[#17191A]">ktp_sintetis_asli.jpg</p>
                                    <p class="mt-0.5 text-xs text-[#6E767A]">Resolusi tajam · 4 sudut utuh · bebas silau</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 sm:text-right">
                                <div>
                                    <p class="tabular-nums text-sm font-semibold text-[#C81E1E]">4,8 MB</p>
                                    <p class="tabular-nums text-[11px] text-[#6E767A]">Batas portal: maks 500 KB</p>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- 3 Decision Options --}}
                    <div class="mt-5 space-y-3">
                        <template x-for="(opt, idx) in cqCurrentStep.options" :key="opt.key">
                            <div>
                                <button
                                    type="button"
                                    @click="cqChooseOption(idx)"
                                    :disabled="cqSelectedOptionIdx !== null"
                                    class="option-btn flex w-full items-start gap-3.5 p-4 text-left"
                                    :class="[
                                        (cqSelectedOptionIdx !== null && cqSelectedOptionIdx !== idx) ? 'is-dimmed' : '',
                                        (cqSelectedOptionIdx === idx && opt.verdict === 'optimal') ? '!border-[#00703C] !bg-[#F3FBF7]' : '',
                                        (cqSelectedOptionIdx === idx && opt.verdict === 'warn') ? '!border-[#B4690E] !bg-[#FEF4E2]/40' : '',
                                        (cqSelectedOptionIdx === idx && opt.verdict === 'danger') ? '!border-[#C81E1E] !bg-[#FDECEC]/40' : ''
                                    ]"
                                >
                                    <span
                                        class="tabular-nums mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-semibold"
                                        :class="cqSelectedOptionIdx === idx ? 'bg-[#063228] text-white' : 'bg-[#F2F1EC] text-[#4F5659]'"
                                        x-text="opt.key"
                                    ></span>
                                    <span class="text-[0.9375rem] font-medium leading-relaxed text-[#17191A]" x-text="opt.label"></span>
                                </button>

                                {{-- Educational Feedback Reveal --}}
                                <template x-if="cqSelectedOptionIdx === idx">
                                    <div
                                        class="reveal-anim mt-3 rounded-[14px] border p-4 sm:p-5"
                                        :class="opt.verdict === 'optimal'
                                            ? 'border-[#00703C]/25 bg-[#E6F4EC] text-[#073D30]'
                                            : (opt.verdict === 'warn' ? 'border-[#B4690E]/30 bg-[#FEF4E2] text-[#17191A]' : 'border-[#C81E1E]/30 bg-[#FDECEC] text-[#17191A]')"
                                    >
                                        <div class="flex items-start gap-3">
                                            <span x-show="opt.verdict === 'optimal'" class="mt-0.5 inline-flex shrink-0 text-[#00703C]">
                                                <i data-lucide="check-circle-2" class="h-5 w-5" stroke-width="2" aria-hidden="true"></i>
                                            </span>
                                            <span x-show="opt.verdict === 'warn'" class="mt-0.5 inline-flex shrink-0 text-[#B4690E]">
                                                <i data-lucide="alert-triangle" class="h-5 w-5" stroke-width="2" aria-hidden="true"></i>
                                            </span>
                                            <span x-show="opt.verdict === 'danger'" class="mt-0.5 inline-flex shrink-0 text-[#C81E1E]">
                                                <i data-lucide="shield-alert" class="h-5 w-5" stroke-width="2" aria-hidden="true"></i>
                                            </span>
                                            <div class="space-y-2.5 text-sm leading-relaxed">
                                                <p
                                                    class="font-semibold"
                                                    x-text="opt.verdict === 'optimal' ? 'Langkah Tepat & Aman' : (opt.verdict === 'warn' ? 'Kurang Efisien · Risiko Bolak-Balik' : 'Berisiko Tinggi · Hindari Langkah Ini')"
                                                ></p>
                                                <p><strong class="font-semibold">Dampak di lapangan:</strong> <span x-text="opt.impact"></span></p>
                                                <p class="border-t border-black/10 pt-2 text-[0.84375rem]">
                                                    <strong class="font-semibold">Dasar &amp; Hak Warga:</strong> <span x-text="opt.rule"></span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Next Button --}}
                    <div class="reveal-anim mt-6 flex justify-end" x-show="cqSelectedOptionIdx !== null">
                        <button
                            type="button"
                            @click="cqProceedNext()"
                            class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-[14px] bg-[#00703C] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#005A30]"
                        >
                            <span x-text="cqStepIdx < (cqCurrentScenario?.steps.length - 1) ? 'Lanjut ke Keputusan Berikutnya' : 'Lihat Ringkasan Kesiapan'"></span>
                            <i data-lucide="arrow-right" class="h-4 w-4" stroke-width="2" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </template>

            {{-- DEBRIEF VIEW --}}
            <template x-if="cqIsDebrief && cqCurrentScenario">
                <div class="reveal-anim mx-auto max-w-[660px] space-y-6">
                    <div class="rounded-2xl border border-[#E2E1DC] bg-white p-5 sm:p-6">
                        <p class="mb-1.5 text-xs font-semibold uppercase tracking-[0.08em] text-[#00703C]">
                            Simulasi Selesai · <span class="tabular-nums" x-text="cqOptimalCount + ' dari 3'"></span> keputusan optimal
                        </p>
                        <h4
                            class="text-xl font-semibold tracking-[-0.02em] text-[#17191A]"
                            x-text="cqOptimalCount === 3 ? 'Kesiapan Anda sangat baik untuk menghadapi loket nyata' : 'Anda sudah mengenali risiko dan jalur paling aman'"
                        ></h4>
                        <p class="mt-2 text-sm leading-relaxed text-[#4F5659]">
                            Hasil akhir latihan: waktu
                            <strong class="tabular-nums font-semibold text-[#17191A]" x-text="cqTelemetry.extraDays === 0 ? 'efisien (1 hari)' : '+' + cqTelemetry.extraDays + ' hari bolak-balik'"></strong>,
                            biaya tambahan
                            <strong class="tabular-nums font-semibold text-[#17191A]" x-text="'Rp ' + cqTelemetry.extraCost.toLocaleString('id-ID')"></strong>,
                            dan keamanan data
                            <strong class="font-semibold text-[#17191A]" x-text="cqTelemetry.hasRisk ? 'sempat beresiko' : 'tetap aman'"></strong>.
                        </p>
                    </div>

                    <div>
                        <h5 class="mb-3 text-xs font-semibold uppercase tracking-[0.08em] text-[#6E767A]">
                            Rangkuman Langkah Aman
                        </h5>
                        <ul class="space-y-2.5">
                            <template x-for="(item, tIdx) in cqCurrentScenario.debrief.takeaways" :key="tIdx">
                                <li class="flex items-start gap-3 text-sm leading-relaxed text-[#17191A]">
                                    <i data-lucide="check-circle-2" class="mt-1 h-4 w-4 shrink-0 text-[#00703C]" stroke-width="2" aria-hidden="true"></i>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-[#E2E1DC] bg-[#F2F1EC] p-5">
                        <div class="mb-2.5 flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold uppercase tracking-[0.06em] text-[#17191A]" x-text="cqCurrentScenario.debrief.scriptTitle"></span>
                            <button
                                type="button"
                                @click="cqCopyDebriefScript()"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#E2E1DC] bg-white px-3 py-1.5 text-xs font-semibold text-[#00703C] transition-colors hover:border-[#00703C]"
                            >
                                <span x-show="cqCopiedScript" class="inline-flex">
                                    <i data-lucide="check" class="h-3.5 w-3.5" stroke-width="2" aria-hidden="true"></i>
                                </span>
                                <span x-show="!cqCopiedScript" class="inline-flex">
                                    <i data-lucide="copy" class="h-3.5 w-3.5" stroke-width="2" aria-hidden="true"></i>
                                </span>
                                <span x-text="cqCopiedScript ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>
                        <p class="whitespace-pre-line text-sm leading-relaxed text-[#17191A]" x-text="cqCurrentScenario.debrief.scriptText"></p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <button
                                type="button"
                                @click="cqOpenTheater(cqActiveScenarioIdx)"
                                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-[#E2E1DC] bg-white px-4 text-sm font-medium text-[#17191A] transition-colors hover:bg-[#F2F1EC]"
                            >
                                <i data-lucide="rotate-ccw" class="h-4 w-4 text-[#4F5659]" stroke-width="1.75" aria-hidden="true"></i>
                                <span>Ulangi Skenario</span>
                            </button>
                            <button
                                type="button"
                                @click="cqCloseTheater()"
                                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 text-sm font-medium text-[#4F5659] transition-colors hover:text-[#17191A]"
                            >
                                <span>Kembali ke Edukasi</span>
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="cqOpenTheater((cqActiveScenarioIdx + 1) % cqScenarios.length)"
                            class="inline-flex min-h-[46px] items-center gap-2 rounded-[14px] bg-[#00703C] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#005A30]"
                        >
                            <span>Coba Skenario Berikutnya</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" stroke-width="2" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- SUBTLE KEYBOARD HINT FOOTER --}}
        <div class="hidden shrink-0 items-center justify-between border-t border-[#ECEAE4] bg-white px-7 py-2.5 text-[11px] text-[#6E767A] sm:flex">
            <span>Pintasan: tekan <strong class="font-semibold text-[#4F5659]">1 / 2 / 3</strong> untuk memilih, <strong class="font-semibold text-[#4F5659]">Enter</strong> untuk lanjut, <strong class="font-semibold text-[#4F5659]">Esc</strong> untuk keluar.</span>
            <span>Data sintetis · 100% lokal di browser</span>
        </div>
    </div>
</div>
