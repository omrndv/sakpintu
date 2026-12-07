{{-- Featured Learning Path: Persiapan sebelum ke loket --}}
<section id="jalur-belajar" aria-labelledby="heading-jalur-belajar" class="edu-reveal border-y border-black/[0.07] bg-[#F3F2F1] py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-bold tracking-[0.08em] text-[#005A30] uppercase">Jalur Belajar Utama</p>
                <h2 id="heading-jalur-belajar" class="mt-2 text-2xl font-extrabold tracking-[-0.02em] text-[#0B0C0C] sm:text-3xl">
                    Persiapan sebelum ke loket dalam 5 tahap
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#505A5F] sm:text-base">
                    Panduan umum agar urusan layanan publik berjalan terarah. Urutan aktual dapat berbeda tergantung jenis layanan dan kebijakan daerah setempat.
                </p>
            </div>
            <div class="shrink-0 rounded-xl border border-black/10 bg-white px-4 py-2.5 text-xs font-semibold text-[#0B0C0C]">
                Progres kesiapan Anda:
                <span class="ml-1 font-mono font-extrabold text-[#00703C]" x-text="checklistProgress + '%'">0%</span>
            </div>
        </div>

        {{-- Dynamic Progress Connector Track --}}
        <div class="mt-6 h-2 w-full overflow-hidden rounded-full bg-black/[0.08]" aria-hidden="true">
            <div
                class="edu-progress-fill h-full rounded-full bg-[#00703C]"
                :style="'width: ' + Math.max(12, checklistProgress) + '%'"
                style="width: 12%;"
            ></div>
        </div>

        <ol class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($learningPath as $index => $item)
                <li class="edu-card flex flex-col justify-between rounded-2xl border border-[#D8DDE0] bg-white p-5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-xs font-extrabold transition-colors"
                                :class="isPathStepDone({{ $index }}) ? 'bg-[#00703C] text-white' : 'bg-[#E6F4EC] text-[#005A30]'"
                            >
                                {{ $item['step'] }}
                            </span>
                            <span
                                x-show="isPathStepDone({{ $index }})"
                                x-cloak
                                class="text-[11px] font-bold text-[#005A30]"
                            >
                                Siap
                            </span>
                        </div>
                        <h3 class="mt-3.5 text-base font-bold leading-snug text-[#0B0C0C]">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#505A5F]">{{ $item['summary'] }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-black/[0.06]">
                        <a
                            href="{{ route($item['route'], $item['route_params']) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#00703C] transition-colors hover:text-[#005A30]"
                        >
                            <span>{{ $item['action_label'] }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        </a>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
