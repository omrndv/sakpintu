{{-- SECTION 01: AIRY LIGHT HERO WITH HAND-HELD APP MOCKUP --}}
@php
    $heroQuickChips = [
        ['label' => 'KTP Hilang', 'q' => 'KTP hilang'],
        ['label' => 'Perpanjang SIM', 'q' => 'Perpanjang SIM C'],
        ['label' => 'Paspor Baru', 'q' => 'Buat Paspor baru'],
        ['label' => 'NIB UMKM', 'q' => 'Daftar NIB UMKM gratis'],
    ];
@endphp

<section class="relative overflow-hidden bg-gradient-to-br from-[#FAF9F5] via-[#F7FAF8] to-[#E6F4ED] pt-24 pb-12 text-[#142B24] sm:pt-24 sm:pb-14 lg:flex lg:min-h-screen lg:items-center lg:py-0">
    {{-- Subtle Ambient Glow & Concentric Rings (Behind Right Mockup) --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 -right-24 h-[34rem] w-[34rem] rounded-full bg-[#087F5B]/[0.06] blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/4 h-[26rem] w-[26rem] rounded-full bg-[#D6A44A]/[0.08] blur-3xl"></div>

        {{-- Subtle concentric rings behind the hand mockup on desktop --}}
        <div class="hidden lg:block">
            <div class="absolute top-1/2 right-[12%] h-[34rem] w-[34rem] -translate-y-1/2 rounded-full border border-[#087F5B]/[0.06]"></div>
            <div class="absolute top-1/2 right-[17%] h-[25rem] w-[25rem] -translate-y-1/2 rounded-full border border-[#087F5B]/[0.08]"></div>
            <div class="absolute top-1/2 right-[22%] h-[16rem] w-[16rem] -translate-y-1/2 rounded-full border border-[#087F5B]/[0.10]"></div>
        </div>
    </div>

    <div class="relative mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-8">
            {{-- Left Column: Headline, Hand-Drawn Accents & Search --}}
            <div class="lg:col-span-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-[#142B24]/10 bg-white/80 px-3.5 py-1.5 text-[0.78rem] font-semibold tracking-[0.03em] text-[#073D30] shadow-2xs backdrop-blur-sm">
                    <span class="inline-flex h-2.5 w-3.5 shrink-0 flex-col overflow-hidden rounded-[2px] border border-[#142B24]/15" aria-hidden="true">
                        <span class="h-1/2 w-full bg-[#CE1126]"></span>
                        <span class="h-1/2 w-full bg-white"></span>
                    </span>
                    <span>Satu Pintu Layanan Publik Indonesia</span>
                </p>

                <div class="relative mt-4 max-w-lg">
                    {{-- Playful Hand-Drawn Burst Accent (Emerald) --}}
                    <svg
                        class="pointer-events-none absolute -top-5 right-4 hidden h-11 w-14 text-[#087F5B] sm:block lg:right-6"
                        viewBox="0 0 72 52"
                        fill="none"
                        aria-hidden="true"
                    >
                        <path d="M12 22C10 14 7 9 3 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M25 18C26 11 28 6 31 3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M35 28C43 21 51 22 52 29C53 34 45 37 42 32C40 28 48 21 60 24C65 25 68 29 69 34" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>

                    <h1 class="font-sans text-[2.5rem] leading-[1.08] font-bold tracking-[-0.03em] text-[#142B24] sm:text-[3.35rem] lg:text-[3.75rem]">
                        Urus Layanan Publik,
                        <span class="block">Lebih Mudah,</span>
                        <span class="relative inline-block">
                            Lebih Pasti!
                            {{-- Hand-Drawn Brush Underline (Gold/Amber) --}}
                            <svg
                                class="pointer-events-none absolute -bottom-2 left-0 w-full text-[#D6A44A]"
                                viewBox="0 0 280 16"
                                fill="none"
                                preserveAspectRatio="none"
                                aria-hidden="true"
                            >
                                <path d="M3 10.5C68 4.2 185 3.1 277 8.5" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                <path d="M16 13.5C92 8.8 196 8.2 262 11.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.75"/>
                            </svg>
                        </span>
                    </h1>
                </div>

                <p class="mt-7 max-w-lg text-[1.03125rem] leading-[1.7] font-normal text-[#4C635B]">
                    Ketahui urutan syarat antar-instansi, tarif resmi negara, indeks bebas pungli per loket, dan cek foto berkas langsung di perangkat Anda.
                </p>

                {{-- Compact Search Bar --}}
                <form action="{{ route('diagnose') }}" method="GET" class="mt-8 max-w-lg">
                    <label for="hero-service-search" class="sr-only">Cari urusan layanan publik</label>
                    <div class="flex flex-col gap-2 rounded-2xl border border-[#142B24]/12 bg-white p-1.5 shadow-lg shadow-[#142B24]/[0.06] transition-all focus-within:border-[#087F5B]/45 focus-within:ring-2 focus-within:ring-[#087F5B]/20 sm:flex-row sm:items-center">
                        <div class="flex flex-1 items-center gap-3 px-3.5" data-ai-guide="home-search-input">
                            <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#5E756D]"></i>
                            <input
                                id="hero-service-search"
                                type="text"
                                name="q"
                                required
                                placeholder="Cari layanan: KTP hilang, SIM, paspor..."
                                class="min-h-[44px] w-full appearance-none border-0 bg-transparent py-2 text-[0.9375rem] text-[#142B24] placeholder:text-[#5E756D] focus:outline-none focus:ring-0"
                            >
                        </div>
                        <button
                            type="submit"
                            data-ai-guide="home-search-submit"
                            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl bg-[#142B24] px-5 py-2.5 text-[0.875rem] font-semibold text-white transition-colors hover:bg-[#073D30]"
                        >
                            <span>Cek Syarat</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </form>

                {{-- Subtle Popular Links --}}
                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-[0.825rem] text-[#5E756D]">
                    <span>Populer:</span>
                    @foreach ($heroQuickChips as $chip)
                        <a
                            href="{{ route('diagnose', ['q' => $chip['q']]) }}"
                            class="font-semibold text-[#073D30] underline decoration-[#087F5B]/30 underline-offset-4 transition-colors hover:text-[#087F5B] hover:decoration-[#087F5B]"
                        >
                            {{ $chip['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Right Column: Hand Holding Smartphone Illustration --}}
            <div class="relative flex items-end justify-center lg:col-span-6 lg:justify-end">
                <div class="relative w-full max-w-[440px] sm:max-w-[500px] lg:-mb-12 lg:max-w-[560px]">
                    <img
                        src="{{ asset('images/sakpintu/hero-hand-phone.png') }}"
                        alt="Ilustrasi tangan memegang ponsel menampilkan aplikasi SAKPINTU untuk cek syarat dan peta radar layanan publik"
                        class="h-auto w-full select-none object-contain mix-blend-multiply brightness-[1.02] contrast-[1.03]"
                    >
                </div>
            </div>
        </div>
    </div>
</section>
