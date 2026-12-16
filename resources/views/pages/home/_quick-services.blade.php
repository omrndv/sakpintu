{{-- SECTION 03: COMPACT HAIRLINE SERVICE INDEX - "Apa yang ingin Anda urus hari ini?" --}}
<section
    data-reveal
    x-data="{ activeCategory: 'Semua' }"
    class="border-b border-[#142B24]/[0.08] bg-white py-20 sm:py-24 lg:py-28"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <p class="text-[0.8125rem] font-medium tracking-[0.06em] text-[#087F5B]">Direktori Layanan Resmi</p>
                <h2 class="mt-2.5 font-sans text-[2rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#142B24] sm:text-[2.5rem]">
                    Apa yang ingin Anda urus hari ini?
                </h2>
            </div>

            <a
                href="{{ route('diagnose') }}"
                class="inline-flex shrink-0 items-center gap-1.5 text-[0.875rem] font-semibold text-[#073D30] underline decoration-[#073D30]/30 underline-offset-4 transition-colors hover:text-[#087F5B]"
            >
                <span>Buka semua {{ $services->count() }} panduan</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        {{-- Single-Row Left-Aligned Category Tabs --}}
        <div class="mt-8 flex flex-wrap items-center gap-6 border-b border-[#142B24]/10 pb-3 text-[0.875rem]">
            <button
                type="button"
                @click="activeCategory = 'Semua'"
                class="rounded-t-md pb-2 font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#087F5B]/40"
                :class="activeCategory === 'Semua'
                    ? 'border-b-2 border-[#087F5B] text-[#073D30]'
                    : 'text-[#5E756D] hover:text-[#142B24]'"
            >
                Semua ({{ $services->count() }})
            </button>
            @foreach ($categories as $cat)
                <button
                    type="button"
                    @click="activeCategory = '{{ $cat }}'"
                    class="rounded-t-md pb-2 font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#087F5B]/40"
                    :class="activeCategory === '{{ $cat }}'
                        ? 'border-b-2 border-[#087F5B] text-[#073D30]'
                        : 'text-[#5E756D] hover:text-[#142B24]'"
                >
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Clean 2-Column Hairline Index (Fixed Min-Height to Prevent Layout Jump Across Tabs) --}}
        <div class="mt-2 grid content-start grid-cols-1 gap-x-12 md:min-h-[340px] md:grid-cols-2">
            @foreach ($services as $idx => $svc)
                @php
                    $isFree = (int) $svc->official_fee === 0;
                @endphp
                <a
                    href="{{ route('diagnose', ['layanan' => $svc->slug]) }}"
                    x-show="(activeCategory === 'Semua' && {{ $idx }} < 8) || activeCategory === '{{ $svc->category }}'"
                    class="group flex items-center justify-between gap-4 border-b border-[#142B24]/10 py-4.5 transition-colors hover:border-[#087F5B]/45"
                >
                    <div class="min-w-0">
                        <h3 class="truncate text-[1rem] font-semibold text-[#142B24] transition-colors group-hover:text-[#087F5B]">
                            {{ $svc->short_name ?: $svc->name }}
                        </h3>
                        <p class="mt-0.5 truncate text-[0.8rem] text-[#5E756D]">
                            {{ $svc->agency }} · {{ $svc->sla_estimate }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <span class="font-mono-num text-[0.875rem] font-semibold {{ $isFree ? 'text-[#087F5B]' : 'text-[#8A5A10]' }}">
                            {{ $isFree ? 'Rp 0' : $svc->formatted_fee }}
                        </span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#5E756D]/50 transition-transform group-hover:translate-x-0.5 group-hover:text-[#087F5B]"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
