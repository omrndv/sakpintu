{{-- SECTION 11: THE OPEN DOOR - Signature Architectural Closing CTA --}}
<section data-reveal class="bg-white pt-4 pb-24 sm:pb-32 lg:pb-36">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="civic-door-cta civic-kawung-dark relative overflow-hidden rounded-3xl border border-[#073D30]/20 bg-gradient-to-br from-[#063228] via-[#073D30] to-[#0B5A45] p-10 text-center text-white shadow-[0_28px_60px_-22px_rgba(7,61,48,0.45)] sm:p-14 md:text-left lg:p-16">
            {{-- Subtle Warm Golden Sunbeam & Emerald Aura --}}
            <div class="pointer-events-none absolute -top-24 -right-20 h-80 w-80 rounded-full bg-[#35B88A]/18 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-[#D6A44A]/14 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col items-center justify-between gap-10 md:items-start lg:flex-row lg:items-center">
                {{-- Architectural Signature Open Door / Civic Gateway Emblem --}}
                <div class="flex flex-col items-center gap-6 md:flex-row md:items-center">
                    <div class="flex h-28 w-24 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-[#04251D]/55 p-3 shadow-inner" aria-hidden="true">
                        <svg viewBox="0 0 88 104" class="h-full w-full">
                            {{-- Threshold golden light spill --}}
                            <ellipse cx="44" cy="94" rx="34" ry="6" fill="#D6A44A" fill-opacity="0.35"/>
                            {{-- Arch Gateway Frame --}}
                            <path d="M12 92 V36 A32 32 0 0 1 76 36 V92 H64 V38 A20 20 0 0 0 24 38 V92 Z" fill="#FAF9F5"/>
                            {{-- Warm sunlit interior --}}
                            <path d="M24 92 V38 A20 20 0 0 1 64 38 V92 Z" fill="#FBF3E1"/>
                            {{-- Interactive Opening Door Leaf --}}
                            <g class="civic-door-panel">
                                <path d="M25 90 V38 A19 19 0 0 1 45 20 L48 22 V88 Z" fill="#087F5B" stroke="#073D30" stroke-width="1.5"/>
                                <circle cx="42" cy="58" r="2.6" fill="#D6A44A"/>
                            </g>
                            {{-- Gold brass crest line --}}
                            <path d="M24 38 A20 20 0 0 1 64 38" fill="none" stroke="#D6A44A" stroke-width="2.5"/>
                        </svg>
                    </div>

                    <div class="max-w-xl">
                        <div class="mb-3 flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 text-[0.8125rem] font-semibold text-[#C3EBDA] md:justify-start">
                            <span class="inline-flex items-center gap-1.5"><i data-lucide="check" class="h-4 w-4 text-[#D6A44A]"></i> 100% gratis</span>
                            <span class="inline-flex items-center gap-1.5"><i data-lucide="check" class="h-4 w-4 text-[#D6A44A]"></i> Privasi lokal</span>
                            <span class="inline-flex items-center gap-1.5"><i data-lucide="check" class="h-4 w-4 text-[#D6A44A]"></i> Ramah semua usia</span>
                        </div>
                        <h2 class="text-[1.75rem] leading-[1.12] font-extrabold tracking-[-0.026em] text-white sm:text-[2.25rem]">
                            Satu pintu, langkah lebih pasti.
                        </h2>
                        <p class="mt-2.5 text-[0.96rem] leading-relaxed text-[#E5F5ED]/90">
                            Mulai persiapan berkas Anda sekarang - ketahui syarat, tarif resmi negara, dan loket terbersih sebelum berangkat.
                        </p>
                    </div>
                </div>

                {{-- Practical Next Actions --}}
                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                    <a
                        href="{{ route('diagnose') }}"
                        class="inline-flex min-h-[50px] shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-white px-6 py-3 text-[0.9375rem] font-bold text-[#073D30] shadow-md transition-all hover:-translate-y-0.5 hover:bg-[#E5F5ED]"
                    >
                        Mulai Cek Syarat
                        <i data-lucide="arrow-right" class="h-4 w-4 shrink-0"></i>
                    </a>
                    <a
                        href="{{ route('dompet.ajaib') }}"
                        class="inline-flex min-h-[50px] shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-[0.9375rem] font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/20"
                    >
                        Dompet Ajaib 3D
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
