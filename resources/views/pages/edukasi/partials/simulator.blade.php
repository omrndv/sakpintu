{{-- Civic Quest: Interactive Scenario Simulator (Synthetic Data Only) --}}
<section id="civic-quest" aria-labelledby="heading-civic-quest" class="edu-reveal py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-bold tracking-[0.08em] text-[#005A30] uppercase">Civic Quest - Simulasi Interaktif</p>
                <h2 id="heading-civic-quest" class="mt-2 text-2xl font-extrabold tracking-[-0.02em] text-[#0B0C0C] sm:text-3xl">
                    Latih keputusan sebelum menghadapi loket nyata
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#505A5F] sm:text-base">
                    Seluruh skenario menggunakan data sintetis tanpa mengunggah dokumen atau mengisi identitas pribadi. Setiap pilihan disertai alasan edukatif agar Anda memahami hak dan langkah teraman.
                </p>
            </div>
            <button
                type="button"
                @click="resetSimulator()"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 self-start rounded-xl border border-[#D8DDE0] bg-white px-4 py-2 text-xs font-bold text-[#0B0C0C] transition-colors hover:bg-[#F3F2F1] md:self-auto"
            >
                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                <span>Ulangi Simulasi</span>
            </button>
        </div>

        {{-- Scenario Selector Tabs --}}
        <div class="mt-6 flex flex-wrap gap-2" role="tablist" aria-label="Pilih skenario simulasi">
            @foreach ($simulators as $idx => $sim)
                <button
                    type="button"
                    role="tab"
                    id="sim-tab-{{ $sim['id'] }}"
                    aria-controls="sim-panel-{{ $sim['id'] }}"
                    :aria-selected="activeScenario === '{{ $sim['id'] }}' ? 'true' : 'false'"
                    @click="selectScenario('{{ $sim['id'] }}')"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border px-4 py-2 text-left text-xs font-bold transition-colors sm:text-sm"
                    :class="activeScenario === '{{ $sim['id'] }}'
                        ? 'border-[#00703C] bg-[#00703C] text-white'
                        : 'border-[#D8DDE0] bg-white text-[#0B0C0C] hover:border-[#00703C]/50 hover:bg-[#E6F4EC]/50'"
                >
                    <span>{{ $idx + 1 }}. {{ $sim['title'] }}</span>
                    <span
                        x-show="completedScenarios.includes('{{ $sim['id'] }}')"
                        x-cloak
                        class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold"
                        :class="activeScenario === '{{ $sim['id'] }}' ? 'bg-white/20 text-white' : 'bg-[#E6F4EC] text-[#005A30]'"
                    >
                        Selesai
                    </span>
                </button>
            @endforeach
        </div>

        {{-- Active Scenario Stage --}}
        @foreach ($simulators as $sim)
            <div
                id="sim-panel-{{ $sim['id'] }}"
                role="tabpanel"
                aria-labelledby="sim-tab-{{ $sim['id'] }}"
                x-show="activeScenario === '{{ $sim['id'] }}'"
                @if ($loop->index > 0) x-cloak @endif
                class="mt-5 rounded-2xl border border-[#D8DDE0] bg-white p-5 sm:p-7"
            >
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-black/[0.06] pb-4">
                    <div class="max-w-3xl">
                        <p class="text-xs font-bold tracking-[0.04em] text-[#005A30] uppercase">{{ $sim['badge'] }}</p>
                        <h3 class="mt-1 text-lg font-extrabold text-[#0B0C0C] sm:text-xl">{{ $sim['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#505A5F] sm:text-base">{{ $sim['context'] }}</p>
                    </div>
                    <div class="rounded-xl bg-[#F3F2F1] px-3.5 py-2 text-xs font-bold text-[#0B0C0C]">
                        Langkah
                        <span class="font-mono text-[#00703C]" x-text="Math.min(scenarioStep('{{ $sim['id'] }}') + 1, {{ count($sim['steps']) }})">1</span>
                        dari {{ count($sim['steps']) }}
                    </div>
                </div>

                {{-- Step Progress Bar --}}
                <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]" aria-hidden="true">
                    <div
                        class="edu-progress-fill h-full rounded-full bg-[#00703C]"
                        :style="'width: ' + scenarioPercent('{{ $sim['id'] }}', {{ count($sim['steps']) }}) + '%'"
                        style="width: 50%;"
                    ></div>
                </div>

                {{-- Steps --}}
                @foreach ($sim['steps'] as $sIdx => $step)
                    <div
                        x-show="scenarioStep('{{ $sim['id'] }}') === {{ $sIdx }}"
                        @if ($sIdx > 0) x-cloak @endif
                        class="mt-6 space-y-4"
                    >
                        <p class="text-sm font-bold text-[#0B0C0C] sm:text-base">{{ $step['prompt'] }}</p>

                        <div class="space-y-2.5">
                            @foreach ($step['options'] as $opt)
                                @php
                                    $qualityLabel = match ($opt['quality']) {
                                        'recommended' => 'Langkah Disarankan',
                                        'caution' => 'Perlu Pertimbangan',
                                        default => 'Sebaiknya Dihindari',
                                    };
                                @endphp
                                <button
                                    type="button"
                                    @click="chooseOption('{{ $sim['id'] }}', {{ $sIdx }}, '{{ $opt['id'] }}', '{{ $opt['quality'] }}', @js($opt['feedback']), '{{ $qualityLabel }}', {{ count($sim['steps']) }})"
                                    class="flex min-h-[48px] w-full items-start gap-3 rounded-xl border p-4 text-left text-sm transition-colors"
                                    :class="selectedOption('{{ $sim['id'] }}', {{ $sIdx }}) === '{{ $opt['id'] }}'
                                        ? ('{{ $opt['quality'] }}' === 'recommended'
                                            ? 'border-[#00703C] bg-[#E6F4EC] text-[#0B0C0C]'
                                            : 'border-[#B45309] bg-[#FEF3C7]/60 text-[#0B0C0C]')
                                        : 'border-[#D8DDE0] bg-white text-[#0B0C0C] hover:border-[#00703C]/50 hover:bg-[#F8FAF9]'"
                                >
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-black/15 bg-white text-xs font-extrabold uppercase text-[#0B0C0C]">
                                        {{ $opt['id'] }}
                                    </span>
                                    <span class="leading-relaxed font-medium">{{ $opt['label'] }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Educational Feedback Panel --}}
                        <div
                            x-show="currentFeedback('{{ $sim['id'] }}', {{ $sIdx }})"
                            x-cloak
                            aria-live="polite"
                            class="rounded-xl border p-4 text-sm leading-relaxed"
                            :class="currentFeedback('{{ $sim['id'] }}', {{ $sIdx }})?.quality === 'recommended'
                                ? 'border-[#00703C]/30 bg-[#E6F4EC] text-[#0B0C0C]'
                                : 'border-[#B45309]/35 bg-[#FEF3C7]/70 text-[#0B0C0C]'"
                        >
                            <div class="flex items-center gap-2 font-bold">
                                <i data-lucide="info" class="h-4 w-4 shrink-0 text-[#005A30]" aria-hidden="true"></i>
                                <span x-text="currentFeedback('{{ $sim['id'] }}', {{ $sIdx }})?.badge"></span>
                            </div>
                            <p class="mt-1.5 text-[#0B0C0C]/90" x-text="currentFeedback('{{ $sim['id'] }}', {{ $sIdx }})?.text"></p>

                            <div class="mt-4 flex flex-wrap items-center gap-2.5">
                                @if ($sIdx + 1 < count($sim['steps']))
                                    <button
                                        type="button"
                                        @click="nextScenarioStep('{{ $sim['id'] }}', {{ $sIdx + 1 }})"
                                        class="btn-gov min-h-[44px] px-4 py-2 text-xs sm:text-sm"
                                    >
                                        <span>Lanjut ke Langkah {{ $sIdx + 2 }}</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        @click="finishScenario('{{ $sim['id'] }}', {{ count($sim['steps']) }})"
                                        class="btn-gov min-h-[44px] px-4 py-2 text-xs sm:text-sm"
                                    >
                                        <span>Lihat Ringkasan &amp; Tindakan Berikutnya</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Completion Summary & Real Next Action --}}
                <div
                    x-show="scenarioStep('{{ $sim['id'] }}') >= {{ count($sim['steps']) }}"
                    x-cloak
                    aria-live="polite"
                    class="mt-6 rounded-2xl border border-[#00703C]/30 bg-[#E6F4EC]/70 p-5"
                >
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#00703C] text-white">
                            <i data-lucide="circle-check" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h4 class="text-base font-extrabold text-[#0B0C0C]">Simulasi Selesai Dipelajari</h4>
                            <p class="mt-1 text-sm leading-relaxed text-[#505A5F]">
                                Anda telah menyelesaikan latihan skenario ini. Progres tersimpan secara lokal di browser Anda (tanpa data identitas). Lanjutkan ke fitur SAKPINTU terkait untuk praktik nyata:
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2.5">
                        <a href="{{ route($sim['next_route']) }}" class="btn-gov min-h-[44px] px-4 py-2.5 text-xs sm:text-sm">
                            <span>{{ $sim['next_label'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route($sim['secondary_route'], $sim['secondary_params']) }}" class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#0B0C0C]/15 bg-white px-4 py-2.5 text-xs font-bold text-[#0B0C0C] transition-colors hover:bg-[#F3F2F1] sm:text-sm">
                            <span>{{ $sim['secondary_label'] }}</span>
                        </a>
                        <button
                            type="button"
                            @click="resetSingleScenario('{{ $sim['id'] }}')"
                            class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl px-3 py-2 text-xs font-bold text-[#505A5F] hover:text-[#0B0C0C]"
                        >
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            <span>Coba Lagi</span>
                        </button>
                    </div>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-[#6F777B]">
                    {{ $sim['regional_note'] }}
                </p>
            </div>
        @endforeach
    </div>
</section>
