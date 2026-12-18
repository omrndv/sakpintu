@extends('layouts.warga')

@section('title', $module['title'] . ' - Pusat Edukasi SAKPINTU')

@section('content')
    @vite(['resources/js/edukasi.js'])
    @php
        $requirementsList = $module['requirements'] ?? $module['checklist'] ?? [];

        $serviceSlugMap = [
            'administrasi-kependudukan' => 'ktp-hilang',
            'layanan-kepolisian' => 'skck-baru',
            'dokumen-kendaraan-samsat' => 'stnk-hilang',
            'layanan-keimigrasian-paspor' => 'paspor-baru',
            'perizinan-usaha-nib-umkm' => 'nib-umkm',
            'panduan-dompet-hilang' => 'surat-kehilangan-polisi',
        ];
        $preFillServiceSlug = $serviceSlugMap[$module['slug']] ?? null;
        $mapQueryMap = [
            'administrasi-kependudukan' => ['q' => 'buat KTP', 'service' => 'ktp'],
            'layanan-kepolisian' => ['q' => 'ingin buat sim', 'service' => 'sim'],
            'dokumen-kendaraan-samsat' => ['q' => 'Samsat STNK'],
            'layanan-keimigrasian-paspor' => ['q' => 'bikin paspor', 'service' => 'paspor'],
            'perizinan-usaha-nib-umkm' => ['q' => 'nib umkm', 'service' => 'nib'],
        ];
        $wargaMapUrl = route('portal.warga.maps', $mapQueryMap[$module['slug']] ?? []);
        $wargaModImg = $module['image'] ?? 'images/sakpintu/hero-edukasi.webp';
        $wargaIsContain = ($module['image_fit'] ?? 'cover') === 'contain';
        $laporUrl = route('portal.warga.create', $preFillServiceSlug ? ['service' => $preFillServiceSlug] : []);

        $feeText = $module['official_fee'] ?? match ($module['slug']) {
            'administrasi-kependudukan', 'panduan-dompet-hilang', 'anti-pungli-dan-hak-warga', 'perizinan-usaha-nib-umkm' => 'Rp 0 (Gratis)',
            default => 'Sesuai PNBP Resmi',
        };

        $legalText = match ($module['slug']) {
            'administrasi-kependudukan' => 'UU 24/2013 & Perpres 96/2018',
            'layanan-kepolisian' => 'PP No. 76 Tahun 2020',
            'dokumen-kendaraan-samsat' => 'PP No. 76 Tahun 2020',
            'layanan-keimigrasian-paspor' => 'PP No. 28 Tahun 2019',
            'perizinan-usaha-nib-umkm' => 'PP No. 5 Tahun 2021 (OSS)',
            default => $module['sources'][1]['title'] ?? $module['sources'][0]['title'] ?? 'Regulasi Layanan Resmi',
        };

        $extraFactLabel = match ($module['category']) {
            'kependudukan-keluarga' => 'Pengantar RT/RW',
            'anti-pungli-privasi' => 'Perlindungan Pelapor',
            default => 'Kanal Resmi',
        };
        $extraFactValue = match ($module['category']) {
            'kependudukan-keluarga' => 'Tidak Wajib (Perpres 96/2018)',
            'anti-pungli-privasi' => 'Identitas Disamarkan Otomatis',
            default => 'Loket Resmi / MPP / Online',
        };

        $highlightStep = function (string $step): string {
            $escaped = e($step);
            $patterns = [
                '/(Perpres No\. 96 Tahun 2018|UU No\. 24 Tahun 2013|PP No\. 76 Tahun 2020|PP No\. 28 Tahun 2019|STPLK polisi|STPLK Kepolisian|tanpa pengantar RT\/RW|tanpa pengantar berjenjang|Mal Pelayanan Publik \(MPP\)|Identitas Kependudukan Digital \(IKD\)|M-Paspor|OSS RBA|Rp 0|Gratis|maks\. 1×24 jam|loket resmi)/iu',
            ];

            return preg_replace($patterns, '<strong class="font-semibold text-[#111827]">$1</strong>', $escaped) ?? $escaped;
        };
    @endphp

    <div class="mx-auto w-full max-w-[1280px] space-y-5 px-4 pt-6 pb-24 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[0.82rem] text-[#6B7280]">
            <a href="{{ route('portal.warga.edukasi') }}" class="inline-flex items-center gap-1.5 font-semibold text-[#0B5338] hover:underline">
                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                Kembali ke Pusat Edukasi
            </a>
            <span class="text-black/20">|</span>
            <span class="truncate font-semibold text-[#111827]">{{ $module['title'] }}</span>
        </nav>

        <!-- 2-Column Editorial Layout: 65% Article Left + 35% Fakta Cepat Right -->
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Left Column (8 cols): Main Article -->
            <article class="overflow-hidden rounded-2xl border border-black/8 bg-white shadow-[0_1px_2px_rgba(0,0,0,0.03)] lg:col-span-8">
                <div class="relative aspect-[16/8] w-full overflow-hidden border-b border-black/[0.06] sm:aspect-[16/7] {{ $wargaIsContain ? 'bg-gradient-to-br from-[#ECF6F0] via-[#F6FBF8] to-[#E3F0E8] p-5' : 'bg-[#F2F1EC]' }}">
                    <img
                        src="{{ asset($wargaModImg) }}"
                        alt="{{ $module['title'] }}"
                        class="h-full w-full {{ $wargaIsContain ? 'object-contain drop-shadow-[0_12px_20px_rgba(7,61,48,0.16)]' : 'object-cover' }}"
                    >
                </div>
                <div class="p-5 sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-lg border border-[#007E44]/15 bg-[#EDF7F2] px-2.5 py-1 text-[0.72rem] font-bold text-[#0B5338]">
                        {{ $module['category_label'] }}
                    </span>
                    @if (! empty($module['read_time']))
                        <span class="inline-flex items-center gap-1 rounded-lg bg-[#F3F4F6] px-2.5 py-1 text-[0.72rem] font-semibold text-[#4B5563]">
                            <i data-lucide="clock" class="h-3 w-3"></i>
                            {{ $module['read_time'] }} baca
                        </span>
                    @endif
                </div>

                <h1 class="mt-3 text-[1.45rem] leading-tight font-bold tracking-[-0.02em] text-[#111827] sm:text-[1.75rem]">
                    {{ $module['title'] }}
                </h1>
                <p class="mt-2.5 text-[0.92rem] leading-relaxed text-[#4B5563]">
                    {{ $module['summary'] }}
                </p>

                @if (! empty($requirementsList))
                    <div class="mt-6 rounded-xl border border-black/8 bg-[#FAFBFA] p-4 sm:p-5">
                        <h2 class="text-[0.92rem] font-bold text-[#111827]">Berkas &amp; Syarat Wajib</h2>
                        <ul class="mt-3 space-y-2 text-[0.84rem] text-[#374151]">
                            @foreach ($requirementsList as $req)
                                <li class="flex items-start gap-2.5">
                                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#0B5338]"></i>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($module['steps']))
                    <div class="mt-6">
                        <h2 class="text-[0.92rem] font-bold text-[#111827]">Alur Pengurusan Resmi</h2>
                        <ol class="mt-3 space-y-3">
                            @foreach ($module['steps'] as $idx => $step)
                                <li class="flex items-start gap-3 text-[0.86rem] leading-relaxed text-[#374151]">
                                    <span class="btn-gov mt-0.5 !h-6 !w-6 shrink-0 !rounded-full !p-0 text-[0.72rem] font-bold">
                                        {{ $idx + 1 }}
                                    </span>
                                    <span class="pt-0.5">{!! $highlightStep($step) !!}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap items-center gap-2.5 border-t border-black/8 pt-5">
                    <a href="{{ $wargaMapUrl }}" class="btn-gov px-4 py-2.5 text-[0.82rem] font-bold">
                        <i data-lucide="map-pin" class="h-4 w-4"></i>
                        <span>Lihat Instansi di Peta</span>
                    </a>
                    <a href="{{ $laporUrl }}" class="inline-flex items-center gap-1.5 rounded-[0.625rem] border border-rose-200 bg-rose-50/70 px-4 py-2.5 text-[0.82rem] font-semibold text-rose-700 transition-colors hover:bg-rose-100">
                        <i data-lucide="shield-alert" class="h-4 w-4"></i>
                        <span>Laporkan Pungli</span>
                    </a>
                    <a href="{{ route('portal.warga.inspector') }}" class="inline-flex items-center gap-1.5 rounded-[0.625rem] border border-[#007E44]/20 bg-gradient-to-b from-[#F2FBF6] to-[#E2F5EB] px-4 py-2.5 text-[0.82rem] font-semibold text-[#006636] transition-all hover:from-[#E5F7ED] hover:to-[#D0EEDF]">
                        <i data-lucide="scan-eye" class="h-4 w-4"></i>
                        <span>Cek Berkas</span>
                    </a>
                </div>
                </div>
            </article>

            <!-- Right Column (4 cols): Sticky Fakta Cepat Card -->
            <aside class="space-y-4 lg:sticky lg:top-20 lg:col-span-4">
                <div class="rounded-2xl border border-black/8 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] sm:p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-black/6 pb-3.5">
                        <div class="flex items-center gap-2">
                            <span class="btn-gov !h-8 !w-8 shrink-0 !rounded-xl !p-0">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                            </span>
                            <h2 class="text-[0.95rem] font-bold text-[#111827]">Fakta Cepat</h2>
                        </div>
                        <span class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.68rem] font-bold text-[#0B5338]">Terverifikasi</span>
                    </div>

                    <dl class="mt-4 space-y-3.5 text-[0.82rem]">
                        <div class="rounded-xl border border-[#007E44]/15 bg-[#F3FAF6] p-3.5">
                            <dt class="text-[0.7rem] font-bold tracking-wider text-[#6B7280] uppercase">Tarif Resmi</dt>
                            <dd class="font-mono-num mt-0.5 text-[1.05rem] font-bold text-[#0B5338]">{{ $feeText }}</dd>
                        </div>

                        <div class="rounded-xl border border-black/6 bg-[#FAFBFA] p-3.5">
                            <dt class="text-[0.7rem] font-bold tracking-wider text-[#6B7280] uppercase">Dasar Hukum</dt>
                            <dd class="mt-0.5 font-semibold text-[#111827]">{{ $legalText }}</dd>
                        </div>

                        <div class="rounded-xl border border-black/6 bg-[#FAFBFA] p-3.5">
                            <dt class="text-[0.7rem] font-bold tracking-wider text-[#6B7280] uppercase">{{ $extraFactLabel }}</dt>
                            <dd class="mt-0.5 font-semibold text-[#111827]">{{ $extraFactValue }}</dd>
                        </div>
                    </dl>

                    @if (! empty($module['security_tips']))
                        <div class="mt-4 rounded-xl border border-amber-200/70 bg-amber-50/70 p-3.5 text-[0.78rem] leading-relaxed text-amber-950">
                            <p class="font-bold text-amber-900">Catatan Anti-Pungli</p>
                            <p class="mt-1">{{ $module['security_tips'][0] }}</p>
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        <!-- Related Modules -->
        @if (! empty($relatedModules))
            <div class="pt-2">
                <h2 class="text-[0.95rem] font-bold text-[#111827]">Panduan Terkait</h2>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach ($relatedModules as $rel)
                        <a href="{{ route('portal.warga.edukasi.show', $rel['slug']) }}" class="group rounded-2xl border border-black/8 bg-white p-4 transition-all hover:border-[#0B5338]/35 hover:shadow-sm">
                            <span class="text-[0.68rem] font-bold text-[#0B5338]">{{ $rel['category_label'] }}</span>
                            <p class="mt-1 text-[0.86rem] font-bold text-[#111827] group-hover:text-[#0B5338]">{{ $rel['title'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
