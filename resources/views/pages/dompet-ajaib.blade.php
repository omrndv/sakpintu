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
        class="min-h-[calc(100dvh-4.5rem)] bg-[#FAFAF7] py-10 sm:py-12 lg:py-14 pb-20 lg:pb-24"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">

            <!-- TOP BAR: Editorial Title, City Selector & 2D/3D Toggle -->
            <div class="flex flex-col gap-5 border-b border-[#17191A]/[0.08] pb-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">Dompet Ajaib 3D</p>
                    <h1 class="mt-1.5 text-[1.75rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                        Penuhkan lagi dompetmu
                    </h1>
                    <p class="mt-2 max-w-2xl text-[0.9375rem] text-[#4F5659]">
                        Pilih kartu yang hilang atau rusak untuk menyusun urutan syarat, tarif resmi, dan rute loket secara otomatis.
                    </p>
                </div>

                <!-- Controls: City + 2D Simple Mode Switch -->
                <div class="flex flex-wrap items-center gap-3">
                    <div x-data="{ cityOpen: false }" @keydown.escape.window="cityOpen = false" class="relative">
                        <button
                            type="button"
                            @click="cityOpen = !cityOpen"
                            :aria-expanded="cityOpen.toString()"
                            aria-haspopup="listbox"
                            data-ai-guide="dompet-city-select"
                            aria-label="Pilih kota"
                            class="inline-flex min-h-[42px] items-center justify-between gap-3 rounded-lg border border-[#17191A]/15 bg-white px-3.5 py-2 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 focus:border-[#00703C] focus:outline-none"
                        >
                            <span x-text="city"></span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#6E767A] transition-transform duration-150" :class="cityOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="cityOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            @click.outside="cityOpen = false"
                            role="listbox"
                            class="absolute left-0 z-30 mt-2 w-44 overflow-hidden rounded-xl border border-[#17191A]/12 bg-white p-1.5 shadow-lg lg:right-0 lg:left-auto"
                        >
                            @foreach ($cities as $c)
                                <button
                                    type="button"
                                    role="option"
                                    @click="city = @js($c); cityOpen = false; onCityChange()"
                                    :aria-selected="(city === @js($c)).toString()"
                                    :class="city === @js($c) ? 'bg-[#EAF4EE] text-[#005A30] font-medium' : 'text-[#17191A] hover:bg-[#F2F1EC]'"
                                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-[0.875rem] transition-colors"
                                >
                                    <span>{{ $c }}</span>
                                    <i x-show="city === @js($c)" data-lucide="check" class="h-3.5 w-3.5 text-[#00703C]"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="toggleSimpleMode()"
                        data-ai-guide="dompet-mode-toggle"
                        :class="simpleMode2D ? 'bg-[#00703C] text-white border-[#00703C]' : 'bg-white text-[#17191A] border-[#17191A]/15 hover:bg-[#F2F1EC]'"
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-lg border px-4 py-2 text-[0.875rem] font-medium transition-colors"
                    >
                        <i :data-lucide="simpleMode2D ? 'eye' : 'layers'" class="h-4 w-4"></i>
                        <span x-text="simpleMode2D ? 'Mode 2D Ringan (Aktif)' : 'Mode 3D Sinematik'"></span>
                    </button>
                </div>
            </div>

            <!-- MINI-WALLET PROGRESS HUD & STAGE STEPPER -->
            <div class="mt-6 flex flex-col justify-between gap-4 rounded-2xl border border-[#17191A]/[0.08] bg-white px-5 py-4 lg:flex-row lg:items-center lg:px-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-[0.8125rem] font-medium text-[#6E767A]">Isi dompet:</span>
                    <template x-for="c in cardCatalog" :key="c.key">
                        <span
                            :data-mini-slot="c.key"
                            class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-[0.75rem] font-medium transition-colors"
                            :class="
                                !selectedCards.includes(c.key) || recoveredCards.includes(c.key)
                                    ? 'border-[#00703C]/25 bg-[#EAF4EE] text-[#005A30]'
                                    : 'border-dashed border-[#C81E1E]/40 bg-[#FEF2F2]/60 text-[#9B1C1C]'
                            "
                        >
                            <span x-text="!selectedCards.includes(c.key) || recoveredCards.includes(c.key) ? '✓' : '○'"></span>
                            <span x-text="c.label"></span>
                        </span>
                    </template>
                </div>

                <!-- Stage Stepper -->
                <div class="flex flex-wrap items-center gap-1.5 rounded-xl bg-[#F2F1EC] p-1 text-[0.8125rem] font-medium">
                    <button type="button" @click="backToWallet()" class="min-h-[36px] rounded-lg px-3.5 py-1.5 transition-colors" :class="stage === 'wallet' ? 'bg-[#00703C] text-white' : 'text-[#4F5659] hover:text-[#17191A]'">1. Dompet</button>
                    <button type="button" @click="enterMapStage(false)" :disabled="selectedCards.length === 0" class="min-h-[36px] rounded-lg px-3.5 py-1.5 transition-colors disabled:opacity-40" :class="stage === 'map' ? 'bg-[#00703C] text-white' : 'text-[#4F5659] hover:text-[#17191A]'">2. Peta 3D</button>
                    <button type="button" @click="enterOneThumbMode()" :disabled="selectedCards.length === 0" class="min-h-[36px] rounded-lg px-3.5 py-1.5 transition-colors disabled:opacity-40" :class="stage === 'one_thumb' ? 'bg-[#00703C] text-white' : 'text-[#4F5659] hover:text-[#17191A]'">3. Satu Jempol</button>
                </div>
            </div>

            <!-- Flying Card Toast -->
            <div
                x-show="flyingCardNotice"
                x-cloak
                x-transition.opacity.duration.200ms
                class="mt-4 flex items-center gap-2.5 rounded-xl border border-[#00703C]/25 bg-[#EAF4EE] px-4 py-3 text-[0.875rem] font-medium text-[#005A30]"
            >
                <i data-lucide="circle-check" class="h-4 w-4 shrink-0"></i>
                <span x-text="flyingCardNotice"></span>
            </div>

            <!-- ===================================================================== -->
            <!-- FASE 1: DOMPET AJAIB 3D (Three.js + GSAP) & GARIS KETERGANTUNGAN       -->
            <!-- ===================================================================== -->
            <div x-show="stage === 'wallet'" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                <!-- Left: 3D Wallet Canvas (or 2D Tactile Cards in Simple Mode) -->
                <div class="lg:col-span-7">
                    <div data-ai-guide="dompet-card-stage" class="overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white shadow-[0_8px_24px_-12px_rgba(23,25,26,0.06)]">
                        <!-- 3D Three.js Stage -->
                        <div x-show="!simpleMode2D" class="relative h-[340px] w-full bg-white sm:h-[420px]">
                            <div x-ref="walletCanvas" class="h-full w-full"></div>
                            <div class="pointer-events-none absolute bottom-4 left-4 rounded-lg border border-[#17191A]/10 bg-white/95 px-3 py-1.5 text-[0.75rem] font-medium text-[#4F5659] backdrop-blur-xs">
                                Ketuk kartu di dompet 3D yang hilang atau rusak
                            </div>
                        </div>

                        <!-- 2D Simple Mode Stage (Accessible for Elderly & Low-End Phones) -->
                        <div x-show="simpleMode2D" x-cloak class="bg-[#FAFAF7] p-6 sm:p-8">
                            <p class="text-[0.9375rem] font-medium text-[#17191A]">Mode sederhana 2D — ketuk kartu yang hilang atau rusak</p>
                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <template x-for="c in cardCatalog" :key="c.key">
                                    <button
                                        type="button"
                                        @click="toggleCard(c.key)"
                                        class="flex flex-col items-start justify-between rounded-xl border p-5 text-left transition-colors"
                                        :class="selectedCards.includes(c.key)
                                            ? 'border-[#C81E1E] bg-white shadow-xs'
                                            : 'border-[#17191A]/10 bg-white/70 hover:bg-white'"
                                    >
                                        <span class="rounded-md px-2.5 py-0.5 text-[0.75rem] font-medium text-white" :style="`background:${c.color}`" x-text="c.label"></span>
                                        <p class="mt-4 text-[0.9375rem] font-semibold text-[#17191A]" x-text="selectedCards.includes(c.key) ? 'Hilang / Perlu Diurus' : 'Masih Aman di Dompet'"></p>
                                        <p class="mt-1 text-[0.8125rem] text-[#4F5659]" x-text="c.desc"></p>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Quick Touch Card Chips (Visible in 3D mode) -->
                        <div x-show="!simpleMode2D" class="border-t border-[#17191A]/[0.08] bg-[#F2F1EC]/70 p-5 sm:p-6">
                            <p class="mb-3 text-[0.8125rem] font-medium text-[#4F5659]">Pilih kartu yang hilang</p>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <template x-for="c in cardCatalog" :key="c.key">
                                    <button
                                        type="button"
                                        @click="toggleCard(c.key)"
                                        class="flex min-h-[44px] items-center justify-between rounded-xl border px-3.5 py-2.5 text-[0.8125rem] font-medium transition-colors"
                                        :class="selectedCards.includes(c.key)
                                            ? 'border-[#17191A] bg-[#17191A] text-white'
                                            : 'border-[#17191A]/12 bg-white text-[#17191A] hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/50'"
                                    >
                                        <span x-text="c.label"></span>
                                        <span class="text-[0.75rem]" :class="selectedCards.includes(c.key) ? 'text-white/75' : 'text-[#6E767A]'" x-text="selectedCards.includes(c.key) ? 'Hilang' : 'Ada'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Dependency Chain & Launch CTA -->
                <div class="flex flex-col justify-start gap-5 lg:col-span-5">
                    <div class="rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-[1.0625rem] font-semibold text-[#17191A]">Urutan ketergantungan</h2>
                            <span class="font-mono-num rounded-md bg-[#EAF4EE] px-2.5 py-1 text-[0.75rem] font-medium text-[#005A30]" x-text="`${plan.steps?.length || 0} tahap`"></span>
                        </div>
                        <p class="mt-1.5 text-[0.8125rem] leading-relaxed text-[#4F5659]">
                            Urutan dokumen wajib selesai lebih dulu agar tidak ditolak di loket berikutnya.
                        </p>

                        <!-- Empty State -->
                        <div x-show="!plan.steps || plan.steps.length === 0" x-cloak class="mt-6 rounded-xl border border-dashed border-[#17191A]/15 bg-[#FAFAF7] p-6 text-center">
                            <p class="text-[0.9375rem] font-medium text-[#17191A]">Dompet Anda penuh</p>
                            <p class="mt-1 text-[0.8125rem] text-[#4F5659]">Ketuk minimal 1 kartu yang hilang atau rusak untuk menyusun rute otomatis.</p>
                        </div>

                        <!-- Clean Dependency Timeline (Uniform 2-Row Card Layout — Zero Uneven Fee Wrapping) -->
                        <div x-show="plan.steps && plan.steps.length > 0" class="relative mt-6 space-y-3">
                            <template x-for="(step, idx) in plan.steps" :key="step.id">
                                <div class="relative flex items-start gap-3.5">
                                    <!-- Hairline vertical connector -->
                                    <span
                                        x-show="idx < plan.steps.length - 1"
                                        class="absolute top-7 left-[13px] h-[calc(100%-8px)] w-px bg-[#17191A]/15"
                                    ></span>

                                    <span
                                        class="font-mono-num relative z-10 mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[0.75rem] font-medium text-white"
                                        :class="step.is_prerequisite ? 'bg-[#17191A]' : 'bg-[#00703C]'"
                                        x-text="step.order"
                                    ></span>

                                    <div class="min-w-0 flex-1 rounded-xl border border-[#17191A]/[0.07] bg-[#FAFAF7] px-4 py-3">
                                        <p class="text-[0.875rem] font-medium leading-snug text-[#17191A]" x-text="step.title"></p>
                                        <p class="mt-1 text-[0.75rem] leading-snug text-[#6E767A]" x-text="`${step.office.name} · ${step.eta_start}–${step.eta_end} WIB`"></p>
                                        <p class="font-mono-num mt-1.5 text-[0.75rem] font-medium text-[#005A30]" x-text="step.fee"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Summary Totals -->
                        <div x-show="plan.steps && plan.steps.length > 0" class="mt-6 grid grid-cols-2 gap-3 border-t border-[#17191A]/[0.08] pt-5">
                            <div class="rounded-xl bg-[#F2F1EC] px-4 py-3">
                                <p class="text-[0.75rem] text-[#6E767A]">Total tarif resmi</p>
                                <p class="font-mono-num mt-1 text-[1.0625rem] font-medium text-[#17191A]" x-text="formatRupiah(plan.total_fee)"></p>
                            </div>
                            <div class="rounded-xl bg-[#F2F1EC] px-4 py-3">
                                <p class="text-[0.75rem] text-[#6E767A]">Estimasi selesai</p>
                                <p class="font-mono-num mt-1 text-[1.0625rem] font-medium text-[#005A30]" x-text="plan.total_days > 1 ? `${plan.total_days} hari kerja` : '1 hari selesai'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Launch Buttons -->
                    <div class="space-y-3">
                        <button
                            type="button"
                            @click="enterMapStage(true)"
                            data-ai-guide="dompet-launch-map"
                            :disabled="!plan.steps || plan.steps.length === 0"
                            class="btn-gov min-h-[48px] w-full px-5 py-3 text-[0.9375rem] disabled:opacity-40"
                        >
                            <i data-lucide="play" class="h-4 w-4 shrink-0"></i>
                            <span>Putar Masa Depan &amp; Peta 3D</span>
                        </button>
                        <button
                            type="button"
                            @click="enterOneThumbMode()"
                            :disabled="!plan.steps || plan.steps.length === 0"
                            class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-5 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC] disabled:opacity-40"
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
                                <p class="text-[0.9375rem] font-semibold text-[#17191A]">Peta sederhana 2D — alur misi (<span x-text="city"></span>)</p>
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
                                    <span class="hidden text-[0.8125rem] text-[#6E767A] sm:inline" x-text="`— ${skyMoodLabel()}`"></span>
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
                        <span class="rounded-md bg-[#EAF4EE] px-2.5 py-0.5 text-[0.75rem] font-medium text-[#005A30]">Perisai loket anti-pungli</span>
                        <h3 class="mt-2 text-[1.1875rem] font-semibold text-[#17191A]" x-text="activeStep()?.title"></h3>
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
