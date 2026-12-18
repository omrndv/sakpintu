@props([
    'compact' => false,
])

<!-- Editorial Green Gradient Footer (Consistent Across All Pages) -->
<footer class="no-print relative overflow-hidden bg-gradient-to-br from-[#0B5338] via-[#006B3B] to-[#005A30] text-white {{ $compact ? 'pb-24 md:pb-12' : 'pb-28 md:pb-14' }}">
    {{-- Subtle Nusantara Archipelago Silhouette Watermark --}}
    <img
        src="{{ asset('images/sakpintu/nusantara-map.png') }}"
        alt=""
        aria-hidden="true"
        width="1024"
        height="410"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute inset-x-0 top-1/2 mx-auto w-[94%] max-w-5xl -translate-y-1/2 opacity-[0.12] mix-blend-soft-light select-none"
    >

    <div class="relative z-10 mx-auto max-w-7xl px-6 pb-12 sm:px-10 lg:px-12 {{ $compact ? 'pt-10 md:pt-12' : 'pt-16 md:pt-20' }}">
        @unless ($compact)
            <!-- Integrated Closing CTA -->
            <div class="flex flex-col items-start justify-between gap-8 border-b border-white/15 pb-12 lg:flex-row lg:items-end lg:pb-14">
                <div class="max-w-xl">
                    <p class="text-[0.8125rem] font-medium text-[#B7E4C7]">Sebelum berangkat ke loket</p>
                    <h2 class="mt-2.5 text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em] text-white sm:text-[2.125rem]">
                        Pastikan berkas lengkap dan tarif sesuai aturan
                    </h2>
                    <p class="mt-2.5 text-[0.9375rem] leading-relaxed text-white/80">
                        Gratis tanpa login. Semua pengecekan diproses langsung di perangkat Anda.
                    </p>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                    <a href="{{ route('diagnose') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[0.625rem] bg-white px-6 py-3 text-[0.9375rem] font-semibold text-[#005A30] shadow-sm transition-colors hover:bg-[#FAFAF7]">
                        Cek Syarat Sekarang
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('maps') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[0.625rem] border border-white/25 bg-white/10 px-5 py-3 text-[0.9375rem] font-medium text-white backdrop-blur-xs transition-colors hover:bg-white/15">
                        Lihat Peta Loket
                    </a>
                </div>
            </div>
        @endunless

        <!-- Clean Navigation Links -->
        <div class="{{ $compact ? 'mt-0' : 'mt-12' }} grid grid-cols-1 gap-10 md:grid-cols-12 lg:gap-14">
            <div class="space-y-4 md:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img
                        src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                        alt="Logo SAKPINTU"
                        width="28"
                        height="28"
                        loading="lazy"
                        decoding="async"
                        class="h-7 w-7 shrink-0 rounded-md bg-white p-0.5 object-contain"
                    >
                    <span class="text-[1rem] font-semibold tracking-[0.02em] text-white">SAKPINTU</span>
                </a>
                <p class="max-w-xs text-[0.875rem] leading-relaxed text-white/75">
                    Satu pintu kesiapan layanan publik Indonesia.
                </p>
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" aria-label="SP4N-LAPOR" title="SP4N-LAPOR!" class="inline-flex h-9 items-center justify-center rounded-lg bg-white/95 px-2.5 shadow-2xs transition-colors hover:bg-white">
                        <img src="{{ asset('images/institutions/span-lapor.png') }}" alt="Logo SP4N-LAPOR!" width="72" height="20" loading="lazy" decoding="async" class="h-5 w-auto object-contain">
                    </a>
                    <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" aria-label="Ombudsman RI" title="Ombudsman RI" class="inline-flex h-9 items-center justify-center rounded-lg bg-white/95 px-2.5 shadow-2xs transition-colors hover:bg-white">
                        <img src="{{ asset('images/institutions/ombudsman.svg') }}" alt="Logo Ombudsman RI" width="72" height="20" loading="lazy" decoding="async" class="h-5 w-auto object-contain">
                    </a>
                    <a href="{{ route('portal.warga') }}" aria-label="Portal Laporan SAKPINTU" title="Portal Warga" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-white/95 px-2.5 text-[0.75rem] font-semibold text-[#17191A] shadow-2xs transition-colors hover:bg-white">
                        <img src="{{ asset('images/sakpintu/logo-sakpintu.png') }}" alt="Logo SAKPINTU" width="18" height="18" loading="lazy" decoding="async" class="h-4.5 w-4.5 object-contain">
                        <span>Portal</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-4 md:col-span-8">
                <div>
                    <p class="text-[0.8125rem] font-semibold text-white">Layanan</p>
                    <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                        <li><a href="{{ route('diagnose') }}" class="transition-colors hover:text-white">Cek Syarat</a></li>
                        <li><a href="{{ route('dompet.ajaib') }}" class="transition-colors hover:text-white">Simulasi Alur</a></li>
                        <li><a href="{{ route('maps') }}" class="transition-colors hover:text-white">Peta Loket</a></li>
                        <li><a href="{{ route('inspector') }}" class="transition-colors hover:text-white">Cek Foto Berkas</a></li>
                        <li><a href="{{ route('studio') }}" class="transition-colors hover:text-white">Buat Surat A4</a></li>
                        <li><a href="{{ route('edukasi.index') }}" class="transition-colors hover:text-white">Pusat Edukasi</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[0.8125rem] font-semibold text-white">Portal</p>
                    <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                        <li><a href="{{ route('portal.warga') }}" class="transition-colors hover:text-white">Portal Warga</a></li>
                        <li><a href="{{ route('admin.portal') }}" class="transition-colors hover:text-white">Portal Admin &amp; CS</a></li>
                        <li><a href="{{ route('login') }}" class="transition-colors hover:text-white">Masuk Akun</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[0.8125rem] font-semibold text-white">Pengawasan</p>
                    <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                        <li><a href="{{ route('radar') }}" class="transition-colors hover:text-white">Radar Pungli</a></li>
                        <li><a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">SP4N-LAPOR</a></li>
                        <li><a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">Ombudsman RI</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[0.8125rem] font-semibold text-white">Template surat</p>
                    <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                        <li><a href="{{ route('studio', ['template' => 'kehilangan']) }}" class="transition-colors hover:text-white">Surat Kehilangan</a></li>
                        <li><a href="{{ route('studio', ['template' => 'kuasa']) }}" class="transition-colors hover:text-white">Surat Kuasa</a></li>
                        <li><a href="{{ route('studio', ['template' => 'domisili']) }}" class="transition-colors hover:text-white">Surat Domisili</a></li>
                        <li><a href="{{ route('studio', ['template' => 'perubahan']) }}" class="transition-colors hover:text-white">Perubahan Data</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-3 border-t border-white/15 pt-7 text-[0.8125rem] text-white/70 md:flex-row md:items-center">
            <span>&copy; {{ date('Y') }} SAKPINTU</span>
            <span>Rujukan UU &amp; PP resmi</span>
        </div>
    </div>
</footer>
