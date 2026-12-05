@extends($isWargaShell ? 'layouts.warga' : 'layouts.app')

@section('title', 'Dompet Ajaib 3D — Penuhkan Lagi Dompetmu | SAKPINTU')

@section('content')
    @vite(['resources/js/dompet-ajaib.js'])

    <section
        x-data="dompetAjaibApp({
            defaultCity: @js($defaultCity),
            initialPlan: @js($initialPlan),
            planUrl: @js(route('dompet.ajaib.plan')),
        })"
        class="min-h-[calc(100dvh-4.5rem)] bg-white py-3.5 sm:py-5 lg:pb-16"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <!-- TOP BAR: Title, City Selector & 2D/3D Toggle -->
            <div class="flex flex-col gap-2.5 border-b border-black/[0.08] pb-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-[1.45rem] leading-[1.15] font-bold tracking-[-0.025em] text-[#0B0C0C] sm:text-[1.85rem]">
                        Penuhkan lagi dompetmu.
                    </h1>
                </div>

                <!-- Controls: City + 2D Simple Mode Switch -->
                <div class="flex flex-wrap items-center gap-2">
                    <select
                        x-model="city"
                        @change="onCityChange()"
                        data-ai-guide="dompet-city-select"
                        aria-label="Pilih kota"
                        class="rounded-xl border border-black/15 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#0B0C0C] focus:border-[#0B0C0C] focus:outline-none"
                    >
                        @foreach ($cities as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        @click="toggleSimpleMode()"
                        data-ai-guide="dompet-mode-toggle"
                        :class="simpleMode2D ? 'bg-[#00703C] text-white border-[#00703C]' : 'bg-[#F3F2F1] text-[#0B0C0C] border-black/10 hover:bg-[#E6F4EC]'"
                        class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-[0.78rem] font-semibold transition-colors"
                    >
                        <i :data-lucide="simpleMode2D ? 'eye' : 'layers'" class="h-3.5 w-3.5"></i>
                        <span x-text="simpleMode2D ? 'Mode 2D Ringan (Aktif)' : 'Mode 3D Sinematik'"></span>
                    </button>
                </div>
            </div>

            <!-- MINI-WALLET PROGRESS HUD (Always visible across stages) -->
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] px-4 py-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[0.72rem] font-bold tracking-[0.04em] text-[#505A5F] uppercase">Isi Dompet:</span>
                    <template x-for="c in cardCatalog" :key="c.key">
                        <span
                            :data-mini-slot="c.key"
                            class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[0.72rem] font-bold transition-all"
                            :class="
                                !selectedCards.includes(c.key) || recoveredCards.includes(c.key)
                                    ? 'border-[#00703C]/30 bg-[#E6F4EC] text-[#005A30]'
                                    : 'border-dashed border-[#D4351C]/50 bg-white text-[#D4351C]'
                            "
                        >
                            <span x-text="!selectedCards.includes(c.key) || recoveredCards.includes(c.key) ? '✓' : '○'"></span>
                            <span x-text="c.label"></span>
                        </span>
                    </template>
                </div>

                <!-- Stage Stepper Pills -->
                <div class="flex items-center gap-1 text-[0.7rem] font-bold">
                    <button type="button" @click="backToWallet()" class="rounded-lg px-2.5 py-1 transition-colors" :class="stage === 'wallet' ? 'bg-[#00703C] text-white' : 'text-[#505A5F] hover:bg-white'">1. Dompet</button>
                    <span class="text-[#6F777B]">→</span>
                    <button type="button" @click="enterMapStage(false)" :disabled="selectedCards.length === 0" class="rounded-lg px-2.5 py-1 transition-colors disabled:opacity-40" :class="stage === 'map' ? 'bg-[#00703C] text-white' : 'text-[#505A5F] hover:bg-white'">2. Peta 3D</button>
                    <span class="text-[#6F777B]">→</span>
                    <button type="button" @click="enterOneThumbMode()" :disabled="selectedCards.length === 0" class="rounded-lg px-2.5 py-1 transition-colors disabled:opacity-40" :class="stage === 'one_thumb' ? 'bg-[#00703C] text-white' : 'text-[#505A5F] hover:bg-white'">3. Satu Jempol</button>
                </div>
            </div>

            <!-- Flying Card Toast -->
            <div
                x-show="flyingCardNotice"
                x-cloak
                x-transition.opacity.duration.200ms
                class="mt-3 flex items-center gap-2 rounded-xl border border-[#00703C]/30 bg-[#E6F4EC] px-4 py-2.5 text-[0.82rem] font-bold text-[#005A30]"
            >
                <i data-lucide="circle-check" class="h-4 w-4 shrink-0"></i>
                <span x-text="flyingCardNotice"></span>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 1: DOMPET AJAIB 3D (Three.js + GSAP) & GARIS KETERGANTUNGAN       -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'wallet'" class="mt-4 grid grid-cols-1 gap-4 sm:mt-5 sm:gap-5 lg:grid-cols-12">
                <!-- Left: 3D Wallet Canvas (or 2D Tactile Cards in Simple Mode) -->
                <div class="lg:col-span-7">
                    <div data-ai-guide="dompet-card-stage" class="overflow-hidden rounded-3xl border border-black/[0.09] bg-white shadow-xs">
                        <!-- 3D Three.js Stage -->
                        <div x-show="!simpleMode2D" class="relative h-[310px] w-full bg-white sm:h-[360px]">
                            <div x-ref="walletCanvas" class="h-full w-full"></div>
                            <div class="pointer-events-none absolute top-3 left-3 rounded-full border border-black/10 bg-white/90 px-3 py-1 text-[0.7rem] font-semibold text-[#505A5F] backdrop-blur-xs">
                                Ketuk kartu di dompet 3D yang hilang / rusak
                            </div>
                        </div>

                        <!-- 2D Simple Mode Stage (Accessible for Elderly & Low-End Phones) -->
                        <div x-show="simpleMode2D" x-cloak class="bg-[#F3F2F1] p-3.5 sm:p-5">
                            <p class="text-[0.8rem] font-bold text-[#0B0C0C]">Mode Sederhana 2D — Ketuk kartu yang hilang atau rusak:</p>
                            <div class="mt-2.5 grid grid-cols-2 gap-2.5 sm:mt-3 sm:gap-3">
                                <template x-for="c in cardCatalog" :key="c.key">
                                    <button
                                        type="button"
                                        @click="toggleCard(c.key)"
                                        class="flex flex-col items-start justify-between rounded-2xl border-2 p-3 text-left transition-all sm:p-4"
                                        :class="selectedCards.includes(c.key)
                                            ? 'border-[#D4351C] bg-white shadow-sm -translate-y-0.5'
                                            : 'border-black/10 bg-white/75 opacity-80 hover:opacity-100'"
                                    >
                                        <span class="rounded-md px-2 py-0.5 text-[0.66rem] font-bold text-white" :style="`background:${c.color}`" x-text="c.label"></span>
                                        <p class="mt-2 text-[0.78rem] font-bold text-[#0B0C0C] sm:mt-3 sm:text-[0.82rem]" x-text="selectedCards.includes(c.key) ? 'Hilang / Perlu Diurus' : 'Masih Aman di Dompet'"></p>
                                        <p class="mt-0.5 text-[0.68rem] text-[#505A5F] sm:text-[0.7rem]" x-text="c.desc"></p>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Quick Touch Card Chips (Always visible for 3D Canvas; hidden in 2D simple mode so cards never duplicate on mobile) -->
                        <div x-show="!simpleMode2D" class="border-t border-black/[0.06] bg-[#F3F2F1] p-3.5">
                            <p class="mb-2 text-[0.7rem] font-bold tracking-[0.04em] text-[#505A5F] uppercase">Pilih Kartu yang Hilang:</p>
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                <template x-for="c in cardCatalog" :key="c.key">
                                    <button
                                        type="button"
                                        @click="toggleCard(c.key)"
                                        class="flex items-center justify-between rounded-xl border px-3 py-2 text-[0.78rem] font-bold transition-all"
                                        :class="selectedCards.includes(c.key)
                                            ? 'border-[#0B0C0C] bg-[#0B0C0C] text-white'
                                            : 'border-black/12 bg-white text-[#0B0C0C] hover:bg-[#E6F4EC]'"
                                    >
                                        <span x-text="c.label"></span>
                                        <span class="text-[0.68rem]" x-text="selectedCards.includes(c.key) ? 'Hilang' : 'Ada'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Glowing Dependency Chain & Launch CTA -->
                <div class="flex flex-col justify-start gap-3 pb-4 lg:col-span-5 lg:pb-16">
                    <div class="rounded-3xl border border-black/[0.09] bg-white p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[0.95rem] font-bold text-[#0B0C0C]">Urutan Ketergantungan</h2>
                            <span class="font-mono-num rounded-full bg-[#E6F4EC] px-2.5 py-0.5 text-[0.72rem] font-bold text-[#005A30]" x-text="`${plan.steps?.length || 0} Tahap`"></span>
                        </div>
                        <p class="mt-0.5 text-[0.74rem] text-[#505A5F]">
                            Urutan dokumen wajib selesai dulu agar tidak ditolak loket berikutnya.
                        </p>

                        <!-- Empty State -->
                        <div x-show="!plan.steps || plan.steps.length === 0" x-cloak class="mt-4 rounded-2xl border border-dashed border-black/15 bg-[#F3F2F1] p-4 text-center">
                            <p class="text-[0.86rem] font-bold text-[#0B0C0C]">Dompet Anda penuh!</p>
                            <p class="mt-1 text-[0.76rem] text-[#505A5F]">Ketuk minimal 1 kartu yang hilang/rusak untuk menyusun rute otomatis.</p>
                        </div>

                        <!-- Glowing Dependency Timeline -->
                        <div x-show="plan.steps && plan.steps.length > 0" class="relative mt-2.5 space-y-1.5">
                            <template x-for="(step, idx) in plan.steps" :key="step.id">
                                <div class="relative flex items-start gap-2.5">
                                    <!-- Glowing vertical connector -->
                                    <span
                                        x-show="idx < plan.steps.length - 1"
                                        class="absolute top-6.5 left-[12px] h-[calc(100%-6px)] w-[2px] rounded-full bg-gradient-to-b from-[#00703C] to-[#1D70B8]"
                                    ></span>

                                    <span
                                        class="font-mono-num relative z-10 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[0.72rem] font-bold text-white shadow-xs"
                                        :class="step.is_prerequisite ? 'bg-[#1D70B8]' : 'bg-[#00703C]'"
                                        x-text="step.order"
                                    ></span>

                                    <div class="min-w-0 flex-1 rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-3 py-1.5">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                            <p class="text-[0.8rem] font-bold leading-snug text-[#0B0C0C]" x-text="step.title"></p>
                                            <span class="font-mono-num shrink-0 text-[0.68rem] font-bold text-[#005A30]" x-text="step.fee"></span>
                                        </div>
                                        <p class="mt-0.5 text-[0.68rem] leading-snug text-[#505A5F]" x-text="`${step.office.name} • ${step.eta_start}–${step.eta_end} WIB`"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Summary Totals -->
                        <div x-show="plan.steps && plan.steps.length > 0" class="mt-3 grid grid-cols-2 gap-2 border-t border-black/[0.06] pt-2.5">
                            <div class="rounded-xl bg-[#F3F2F1] px-3 py-1.5">
                                <p class="text-[0.64rem] font-semibold text-[#505A5F] uppercase">Total Tarif Resmi</p>
                                <p class="font-mono-num text-[0.9rem] font-bold text-[#0B0C0C]" x-text="formatRupiah(plan.total_fee)"></p>
                            </div>
                            <div class="rounded-xl bg-[#F3F2F1] px-3 py-1.5">
                                <p class="text-[0.64rem] font-semibold text-[#505A5F] uppercase">Estimasi Selesai</p>
                                <p class="font-mono-num text-[0.9rem] font-bold text-[#005A30]" x-text="plan.total_days > 1 ? `${plan.total_days} Hari Kerja` : '1 Hari Beres'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Launch Buttons -->
                    <div class="space-y-2 lg:pr-36 xl:pr-0">
                        <button
                            type="button"
                            @click="enterMapStage(true)"
                            data-ai-guide="dompet-launch-map"
                            :disabled="!plan.steps || plan.steps.length === 0"
                            class="btn-gov w-full py-3 text-[0.88rem] disabled:opacity-40"
                        >
                            <i data-lucide="play" class="h-4 w-4 shrink-0"></i>
                            <span>Putar Masa Depan &amp; Peta 3D</span>
                        </button>
                        <button
                            type="button"
                            @click="enterOneThumbMode()"
                            :disabled="!plan.steps || plan.steps.length === 0"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-black/15 bg-white py-2 text-[0.8rem] font-bold text-[#0B0C0C] transition-colors hover:bg-[#F3F2F1] disabled:opacity-40"
                        >
                            Langsung ke Mode Satu Jempol
                            <i data-lucide="arrow-right" class="h-4 w-4 shrink-0"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 2: PETA KOTA 3D (MapLibre + OpenFreeMap + Slider Waktu + Fly)    -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'map'" x-cloak class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <!-- Left: 3D MapLibre Canvas + Putar Masa Depan Overlay + Slider Waktu -->
                <div class="lg:col-span-8">
                    <div class="relative overflow-hidden rounded-3xl border border-black/[0.1] bg-[#F3F2F1] shadow-xs">
                        <!-- MapLibre 3D Container -->
                        <div x-show="!simpleMode2D" class="relative h-[430px] w-full sm:h-[500px]">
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
                                class="absolute inset-x-3 bottom-3 z-20 rounded-2xl border border-black/12 bg-white/95 p-3.5 shadow-xl backdrop-blur-md sm:inset-x-4 sm:bottom-4"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="inline-block rounded-md bg-[#00703C] px-2 py-0.5 text-[0.65rem] font-bold text-white" x-text="futureCaption?.badge"></span>
                                        <p class="mt-1 text-[0.9rem] font-bold text-[#0B0C0C]" x-text="futureCaption?.title"></p>
                                        <p class="text-[0.76rem] text-[#505A5F]" x-text="futureCaption?.body"></p>
                                    </div>
                                    <button
                                        type="button"
                                        x-show="isPlayingFuture"
                                        @click="stopPutarMasaDepan()"
                                        class="shrink-0 rounded-lg border border-black/15 bg-white px-2.5 py-1 text-[0.72rem] font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]"
                                    >
                                        Lewati
                                    </button>
                                </div>
                                <div x-show="futureCaption?.warning" class="mt-2 flex items-start gap-1.5 rounded-xl bg-amber-50 px-2.5 py-1.5 text-[0.72rem] font-medium text-amber-950 border border-amber-200">
                                    <i data-lucide="alert-triangle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-700"></i>
                                    <span x-text="futureCaption?.warning"></span>
                                </div>
                                <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]">
                                    <div class="h-full rounded-full bg-[#00703C] transition-all duration-700" :style="`width:${futureCaption?.progress || 0}%`"></div>
                                </div>
                            </div>
                        </div>

                        <!-- 2D Fallback List View (Simple Mode) -->
                        <div x-show="simpleMode2D" x-cloak class="p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[0.88rem] font-bold text-[#0B0C0C]">Peta Sederhana 2D — Alur Misi (<span x-text="city"></span>)</p>
                                <button type="button" @click="startPutarMasaDepan2D()" class="rounded-lg bg-[#00703C] px-3 py-1.5 text-[0.74rem] font-bold text-white">Putar Pratinjau</button>
                            </div>
                            <div x-show="futureCaption" class="mt-3 rounded-2xl border border-[#00703C]/30 bg-white p-3.5">
                                <span class="rounded bg-[#00703C] px-2 py-0.5 text-[0.65rem] font-bold text-white" x-text="futureCaption?.badge"></span>
                                <p class="mt-1 text-[0.88rem] font-bold text-[#0B0C0C]" x-text="futureCaption?.title"></p>
                                <p class="text-[0.76rem] text-[#505A5F]" x-text="futureCaption?.warning || futureCaption?.body"></p>
                            </div>
                        </div>

                        <!-- SLIDER WAKTU BAR (07:00 – 17:00 WIB) -->
                        <div class="border-t border-black/[0.08] bg-white px-4 py-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="clock" class="h-4 w-4 text-[#00703C]"></i>
                                    <span class="text-[0.78rem] font-bold text-[#0B0C0C]">
                                        Slider Waktu: <span class="font-mono-num text-[#00703C]" x-text="`${String(currentHour).padStart(2, '0')}:00 WIB`"></span>
                                    </span>
                                    <span class="hidden text-[0.72rem] text-[#505A5F] sm:inline" x-text="`— ${skyMoodLabel()}`"></span>
                                </div>
                                <button
                                    type="button"
                                    @click="startPutarMasaDepan()"
                                    class="inline-flex items-center gap-1 rounded-lg border border-black/12 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-bold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]"
                                >
                                    <i data-lucide="play" class="h-3 w-3"></i>
                                    Putar Ulang 20 Detik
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
                                class="mt-2 h-2 w-full cursor-pointer accent-[#00703C]"
                            >
                            <div class="mt-1 flex justify-between font-mono-num text-[0.64rem] text-[#6F777B]">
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
                <div class="flex flex-col justify-between gap-4 lg:col-span-4">
                    <div class="rounded-3xl border border-black/[0.09] bg-white p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[0.95rem] font-bold text-[#0B0C0C]">Misi Berantai</h2>
                            <span
                                class="rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold"
                                :class="plan.total_days > 1 ? 'bg-amber-100 text-amber-900' : 'bg-[#E6F4EC] text-[#005A30]'"
                                x-text="plan.total_days > 1 ? `Dibagi ${plan.total_days} Hari` : 'Keburu 1 Hari'"
                            ></span>
                        </div>

                        <div class="mt-3 space-y-2.5 max-h-[380px] overflow-y-auto pr-1">
                            <template x-for="(step, idx) in plan.steps" :key="step.id">
                                <button
                                    type="button"
                                    @click="activeStepIndex = idx; if (!simpleMode2D) map3d?.flyToOffice(step.office, 15.6)"
                                    class="w-full rounded-2xl border p-3 text-left transition-all"
                                    :class="isStepDone(step.id)
                                        ? 'border-[#00703C]/30 bg-[#E6F4EC]/70'
                                        : idx === activeStepIndex
                                            ? 'border-[#0B0C0C] bg-white shadow-xs'
                                            : 'border-black/[0.08] bg-[#F3F2F1] opacity-80 hover:opacity-100'"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[0.72rem] font-bold" :class="isStepDone(step.id) ? 'text-[#005A30]' : 'text-[#0B0C0C]'">
                                            <span x-text="isStepDone(step.id) ? 'Selesai · ' : (idx > activeStepIndex ? 'Terkunci · ' : '')"></span><span x-text="`Tahap ${step.order} · Hari ${step.day}`"></span>
                                        </span>
                                        <span class="font-mono-num text-[0.68rem] font-semibold text-[#505A5F]" x-text="`${step.eta_start}–${step.eta_end}`"></span>
                                    </div>
                                    <p class="mt-1 text-[0.84rem] font-bold text-[#0B0C0C]" x-text="step.title"></p>
                                    <p class="truncate text-[0.72rem] text-[#505A5F]" x-text="step.office.name"></p>
                                    <p class="mt-1.5 rounded-lg bg-amber-50 px-2 py-1 text-[0.68rem] font-medium text-amber-950" x-text="`Catatan: ${step.radar_warning}`"></p>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <button type="button" @click="enterOneThumbMode()" class="btn-gov w-full py-3.5 text-[0.92rem]">
                            Mulai Jalan · Mode Satu Jempol
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                        <button type="button" @click="backToWallet()" class="w-full rounded-xl border border-black/12 bg-white py-2.5 text-[0.8rem] font-semibold text-[#505A5F] hover:text-[#0B0C0C]">
                            ← Kembali Ubah Kartu di Dompet
                        </button>
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 3: MODE SATU JEMPOL (Sudah / Ditolak → Replan Hidup / Bantu Saya)-->
            <!-- ===================================================================== -->
            <div x-show="stage === 'one_thumb'" x-cloak class="mt-5 mx-auto max-w-2xl space-y-4">
                <!-- Replan Hidup Banner -->
                <div
                    x-show="replanNotice"
                    x-cloak
                    class="flex items-start gap-2.5 rounded-2xl border border-[#1D70B8]/35 bg-[#E8F1FA] p-4 text-[0.82rem] font-semibold text-[#003078]"
                >
                    <i data-lucide="route" class="mt-0.5 h-5 w-5 shrink-0 text-[#1D70B8]"></i>
                    <div>
                        <p class="font-bold">Replan Hidup Otomatis!</p>
                        <p class="mt-0.5 font-medium" x-text="replanNotice"></p>
                    </div>
                </div>

                <template x-if="activeStep()">
                    <div class="overflow-hidden rounded-3xl border-2 border-[#0B0C0C] bg-white shadow-sm">
                        <!-- Step Header -->
                        <div class="bg-[#0B0C0C] px-5 py-4 text-white">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-[#00703C] px-2.5 py-0.5 text-[0.7rem] font-bold text-white" x-text="`LANGKAH ${activeStep().order} DARI ${plan.steps.length}`"></span>
                                <span class="font-mono-num text-[0.75rem] font-semibold text-white/80" x-text="`Hari ${activeStep().day} · ${activeStep().eta_start}–${activeStep().eta_end} WIB`"></span>
                            </div>
                            <h2 class="mt-2 text-[1.35rem] leading-tight font-bold" x-text="activeStep().title"></h2>
                            <p class="mt-1 text-[0.84rem] text-white/80" x-text="activeStep().office.name"></p>
                        </div>

                        <!-- Step Body -->
                        <div class="p-5 space-y-4">
                            <!-- Key Info Row -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-[#E6F4EC] p-3.5">
                                    <p class="text-[0.68rem] font-bold text-[#005A30] uppercase">Tarif Resmi Negara</p>
                                    <p class="font-mono-num mt-1 text-[1rem] font-extrabold text-[#005A30]" x-text="activeStep().fee"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F3F2F1] p-3.5">
                                    <p class="text-[0.68rem] font-bold text-[#505A5F] uppercase">Skor Bersih Pungli</p>
                                    <p class="font-mono-num mt-1 text-[1rem] font-extrabold text-[#0B0C0C]" x-text="`${activeStep().office.clean_rate}% (${activeStep().office.radar_label})`"></p>
                                </div>
                            </div>

                            <!-- Checklist Yang Wajib Dibawa -->
                            <div>
                                <p class="text-[0.74rem] font-bold tracking-[0.04em] text-[#505A5F] uppercase">Bawa ke Loket Ini:</p>
                                <ul class="mt-2 space-y-1.5">
                                    <template x-for="(req, i) in activeStep().requirements" :key="i">
                                        <li class="flex items-start gap-2 text-[0.86rem] font-medium text-[#0B0C0C]">
                                            <span class="mt-0.5 flex h-4.5 w-4.5 shrink-0 items-center justify-center rounded-full bg-[#E6F4EC] text-[0.65rem] font-bold text-[#005A30]">✓</span>
                                            <span x-text="req"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Radar Gagal Datang -->
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-[0.78rem] font-medium text-amber-950">
                                <strong>Radar Gagal Datang:</strong> <span x-text="activeStep().radar_warning"></span>
                            </div>

                            <!-- ONE-THUMB GIANT 3 ACTION BUTTONS -->
                            <div class="space-y-2.5 pt-2">
                                <button
                                    type="button"
                                    @click="markActiveStepDone()"
                                    class="btn-gov w-full py-4 text-[1.02rem]"
                                >
                                    <i data-lucide="circle-check" class="h-5 w-5"></i>
                                    Sudah Beres · Masukkan Kartu ke Dompet
                                </button>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <button
                                        type="button"
                                        @click="triggerStepRejected()"
                                        class="flex items-center justify-center gap-1.5 rounded-xl border-2 border-[#D4351C] bg-white py-3.5 text-[0.9rem] font-bold text-[#D4351C] transition-colors hover:bg-red-50"
                                    >
                                        <i data-lucide="alert-triangle" class="h-4.5 w-4.5"></i>
                                        Ditolak / Tutup
                                    </button>
                                    <button
                                        type="button"
                                        @click="helpModalOpen = true"
                                        class="flex items-center justify-center gap-1.5 rounded-xl border-2 border-[#0B0C0C] bg-[#F3F2F1] py-3.5 text-[0.9rem] font-bold text-[#0B0C0C] transition-colors hover:bg-[#E8F1FA] hover:text-[#1D70B8]"
                                    >
                                        <i data-lucide="shield-check" class="h-4.5 w-4.5"></i>
                                        Bantu Saya
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="flex justify-center">
                    <button type="button" @click="enterMapStage(false)" class="text-[0.8rem] font-semibold text-[#1D70B8] underline underline-offset-4">
                        ← Lihat Peta 3D &amp; Daftar Semua Tahap
                    </button>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 4: DOMPET PENUH KEMBALI 🎉                                       -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'complete'" x-cloak class="mt-8 mx-auto max-w-xl rounded-3xl border-2 border-[#00703C] bg-white p-6 text-center shadow-sm sm:p-8">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#E6F4EC] text-[#00703C]">
                    <i data-lucide="shield-check" class="h-8 w-8"></i>
                </span>
                <h2 class="mt-4 text-[1.6rem] font-extrabold tracking-[-0.02em] text-[#0B0C0C]">
                    Dompet Anda Penuh Kembali!
                </h2>
                <p class="mt-2 text-[0.9rem] text-[#505A5F]">
                    Seluruh kartu yang hilang telah kembali ke dompet Anda dengan tarif resmi negara dan bebas pungli.
                </p>

                <div class="mt-5 flex flex-wrap justify-center gap-2">
                    <template x-for="c in cardCatalog" :key="c.key">
                        <span class="inline-flex items-center gap-1.5 rounded-xl border border-[#00703C]/30 bg-[#E6F4EC] px-3 py-1.5 text-[0.8rem] font-bold text-[#005A30]">
                            ✓ <span x-text="c.label"></span>
                        </span>
                    </template>
                </div>

                <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                    <button type="button" @click="resetAll()" class="btn-gov px-6 py-3 text-[0.88rem]">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        Simulasi Ulang Dompet Ajaib
                    </button>
                    <a href="{{ route('portal.warga') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-black/15 bg-white px-5 py-3 text-[0.88rem] font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]">
                        Ke Dashboard Warga
                    </a>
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
            class="fixed inset-0 z-[70] flex items-end justify-center bg-black/55 p-4 backdrop-blur-xs sm:items-center"
        >
            <div
                @click.outside="helpModalOpen = false"
                x-sheet-dismiss="helpModalOpen = false"
                data-sheet-scroll
                class="max-h-[90dvh] w-full max-w-lg overscroll-contain overflow-y-auto rounded-3xl border-2 border-[#0B0C0C] bg-white p-5 shadow-2xl sm:p-6"
            >
                <div data-sheet-handle class="mx-auto mb-3 h-1.5 w-10 cursor-grab rounded-full bg-black/15 sm:hidden"></div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="rounded-md bg-[#E6F4EC] px-2 py-0.5 text-[0.68rem] font-bold text-[#005A30] uppercase">Perisai Loket Anti-Pungli</span>
                        <h3 class="mt-1 text-[1.15rem] font-bold text-[#0B0C0C]" x-text="activeStep()?.title"></h3>
                    </div>
                    <button type="button" @click="helpModalOpen = false" aria-label="Tutup" class="rounded-full bg-[#F3F2F1] p-1.5 text-[#0B0C0C] hover:bg-black/10">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="mt-4 rounded-2xl bg-[#0B0C0C] p-4 text-white">
                    <p class="text-[0.68rem] font-bold tracking-[0.06em] text-white/70 uppercase">Tunjukkan Tarif Resmi Ini ke Petugas</p>
                    <p class="font-mono-num mt-1 text-[1.4rem] font-extrabold text-[#FFDD00]" x-text="activeStep()?.fee"></p>
                    <p class="mt-1 text-[0.76rem] text-white/85" x-text="activeStep()?.legal_basis"></p>
                </div>

                <div class="mt-3.5 rounded-2xl border border-black/10 bg-[#F3F2F1] p-4">
                    <p class="text-[0.7rem] font-bold tracking-[0.04em] text-[#505A5F] uppercase">Skrip Kalimat Sopan &amp; Tegas:</p>
                    <p class="mt-1 text-[0.88rem] font-semibold leading-relaxed text-[#0B0C0C]" x-text="`“${activeStep()?.anti_pungli_script || ''}”`"></p>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <a
                        :href="activeStep()?.studio_url || '{{ route('studio') }}'"
                        class="flex items-center justify-center gap-1.5 rounded-xl border border-black/15 bg-white py-2.5 text-[0.8rem] font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]"
                    >
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                        Cetak Surat / Cek Berkas
                    </a>
                    <button
                        type="button"
                        @click="helpModalOpen = false; $dispatch('open-sakpintu-chat')"
                        class="btn-gov py-2.5 text-[0.8rem]"
                    >
                        <i data-lucide="headphones" class="h-4 w-4"></i>
                        Hubungi Live Chat CS
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection
