@extends('layouts.warga')

@section('title', 'Pusat Edukasi Warga - SAKPINTU')

@section('content')
    @vite(['resources/js/edukasi.js'])
    @php
        $modulesCollection = collect($modules);
        $featuredModule = $modulesCollection->firstWhere('slug', 'anti-pungli-dan-hak-warga') ?? $modulesCollection->first();
        $gridModules = $modulesCollection->reject(fn (array $m) => $featuredModule && $m['slug'] === $featuredModule['slug'])->values();

        $categoryStyles = [
            'anti-pungli-privasi' => [
                'badge' => 'border-amber-200/80 bg-amber-50 text-amber-800',
                'iconBox' => 'border-amber-200/70 bg-amber-50 text-amber-700',
            ],
            'kependudukan-keluarga' => [
                'badge' => 'border-[#007E44]/20 bg-[#EDF7F2] text-[#0B5338]',
                'iconBox' => 'border-[#007E44]/15 bg-[#EDF7F2] text-[#0B5338]',
            ],
            'kepolisian-kendaraan' => [
                'badge' => 'border-sky-200/80 bg-sky-50 text-sky-800',
                'iconBox' => 'border-sky-200/70 bg-sky-50 text-sky-700',
            ],
            'imigrasi-usaha' => [
                'badge' => 'border-indigo-200/80 bg-indigo-50 text-indigo-800',
                'iconBox' => 'border-indigo-200/70 bg-indigo-50 text-indigo-700',
            ],
            'alat-bantuan' => [
                'badge' => 'border-teal-200/80 bg-teal-50 text-teal-800',
                'iconBox' => 'border-teal-200/70 bg-teal-50 text-teal-700',
            ],
        ];

        $resolveIcon = fn (?string $icon) => match ($icon) {
            'dashboard' => 'layout-dashboard',
            default => $icon ?: 'book-open',
        };

        $searchIndex = $modulesCollection->map(fn (array $m) => [
            'slug' => $m['slug'],
            'category' => $m['category'],
            'haystack' => mb_strtolower(implode(' ', [
                $m['title'],
                $m['summary'],
                $m['category_label'],
                implode(' ', $m['keywords'] ?? []),
            ])),
        ])->values()->all();
    @endphp

    <div
        class="mx-auto w-full max-w-[1280px] space-y-5 px-4 py-6 sm:px-6 lg:px-8"
        x-data="{
            query: @js($initialQuery),
            activeCategory: @js($initialCategory),
            modules: @js($searchIndex),
            matches(slug, category) {
                if (this.activeCategory !== 'semua' && category !== this.activeCategory) return false;
                const q = this.query.trim().toLowerCase();
                if (!q) return true;
                const item = this.modules.find(m => m.slug === slug);
                return item ? item.haystack.includes(q) : true;
            },
            visibleCount() {
                return this.modules.filter(m => this.matches(m.slug, m.category)).length;
            }
        }"
    >
        <!-- Header -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[1.45rem] font-bold tracking-[-0.02em] text-[#111827] sm:text-[1.65rem]">Pusat Edukasi Warga</h1>
                <p class="mt-1 text-[0.86rem] text-[#6B7280]">Pelajari syarat resmi, tarif negara Rp 0 / PNBP, dan cara menghadapi pungli di loket.</p>
            </div>
            <div class="text-[0.8rem] font-semibold text-[#6B7280]">
                Menampilkan <span class="font-bold text-[#0B5338]" x-text="visibleCount()"></span> modul panduan
            </div>
        </div>

        <!-- Search & Category Filter -->
        <div class="rounded-2xl border border-black/8 bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#9CA3AF]"></i>
                <input
                    type="search"
                    x-model="query"
                    placeholder="Cari panduan layanan (misal: e-KTP, SIM, SKCK, Paspor, BPJS, Pungli)..."
                    class="h-11 w-full rounded-xl border border-black/12 bg-[#FAFBFA] pr-4 pl-10 text-[0.875rem] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0B5338] focus:bg-white focus:outline-none"
                >
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <button
                        type="button"
                        @click="activeCategory = '{{ $cat['id'] }}'"
                        :class="activeCategory === '{{ $cat['id'] }}'
                            ? 'btn-gov border-transparent'
                            : 'bg-white text-[#374151] border-black/10 hover:bg-[#F3F4F6]'"
                        class="rounded-xl border px-3 py-1.5 text-[0.78rem] font-semibold transition-all"
                    >
                        {{ $cat['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Featured Module (Prevents 13th-card orphan row & highlights flagship citizen protection guide) -->
        @if ($featuredModule)
            @php
                $featStyle = $categoryStyles[$featuredModule['category']] ?? $categoryStyles['alat-bantuan'];
                $featIcon = $resolveIcon($featuredModule['icon'] ?? null);
            @endphp
            <a
                href="{{ route('portal.warga.edukasi.show', $featuredModule['slug']) }}"
                x-show="matches('{{ $featuredModule['slug'] }}', '{{ $featuredModule['category'] }}')"
                class="group flex flex-col justify-between gap-4 rounded-2xl border border-[#007E44]/20 bg-gradient-to-r from-[#F3FAF6] via-white to-white p-5 shadow-[0_1px_3px_rgba(0,102,54,0.06)] transition-all hover:border-[#007E44]/40 hover:shadow-md md:flex-row md:items-center md:p-6"
            >
                <div class="flex min-w-0 items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $featStyle['iconBox'] }}">
                        <i data-lucide="{{ $featIcon }}" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg border px-2.5 py-0.5 text-[0.7rem] font-bold {{ $featStyle['badge'] }}">
                                {{ $featuredModule['category_label'] }}
                            </span>
                            <span class="rounded-full bg-[#0F4C3A] px-2.5 py-0.5 text-[0.68rem] font-bold tracking-wide text-[#D9F99D]">
                                Panduan Utama
                            </span>
                            @if (! empty($featuredModule['read_time']))
                                <span class="inline-flex items-center gap-1 text-[0.72rem] font-medium text-[#6B7280]">
                                    <i data-lucide="clock" class="h-3 w-3"></i>
                                    {{ $featuredModule['read_time'] }} baca
                                </span>
                            @endif
                        </div>
                        <h2 class="mt-2 text-[1.1rem] leading-snug font-bold text-[#111827] group-hover:text-[#0B5338]">
                            {{ $featuredModule['title'] }}
                        </h2>
                        <p class="mt-1 max-w-3xl text-[0.83rem] leading-relaxed text-[#4B5563]">
                            {{ $featuredModule['summary'] }}
                        </p>
                    </div>
                </div>

                <span class="btn-gov shrink-0 px-4 py-2.5 text-[0.8rem] font-semibold">
                    <span>Baca Panduan</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5"></i>
                </span>
            </a>
        @endif

        <!-- Symmetric 4x3 Module Grid (12 cards) -->
        <div class="grid grid-cols-1 gap-4 pb-24 md:grid-cols-2 lg:grid-cols-3 lg:pb-0">
            @foreach ($gridModules as $mod)
                @php
                    $style = $categoryStyles[$mod['category']] ?? $categoryStyles['alat-bantuan'];
                    $icon = $resolveIcon($mod['icon'] ?? null);
                    $modImg = $mod['image'] ?? 'images/sakpintu/hero-edukasi.webp';
                    $isContain = ($mod['image_fit'] ?? 'cover') === 'contain';
                @endphp
                <a
                    href="{{ route('portal.warga.edukasi.show', $mod['slug']) }}"
                    x-show="matches('{{ $mod['slug'] }}', '{{ $mod['category'] }}')"
                    class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-black/8 bg-white transition-all hover:border-[#0B5338]/35 hover:shadow-md"
                >
                    <div>
                        <div class="relative aspect-[16/9] w-full overflow-hidden border-b border-black/[0.06] {{ $isContain ? 'bg-gradient-to-br from-[#ECF6F0] via-[#F6FBF8] to-[#E3F0E8] p-4' : 'bg-[#F2F1EC]' }}">
                            <img
                                src="{{ asset($modImg) }}"
                                alt="{{ $mod['title'] }}"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full transition-transform duration-500 ease-out group-hover:scale-[1.04] {{ $isContain ? 'object-contain drop-shadow-[0_10px_16px_rgba(7,61,48,0.14)]' : 'object-cover' }}"
                            >
                            <span class="absolute bottom-2.5 left-2.5 rounded-full border px-2.5 py-0.5 text-[0.68rem] font-bold shadow-xs backdrop-blur-xs {{ $style['badge'] }}">
                                {{ $mod['category_label'] }}
                            </span>
                            @if (! empty($mod['read_time']))
                                <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1 rounded-full bg-white/92 px-2 py-0.5 text-[0.68rem] font-semibold text-[#374151] shadow-xs backdrop-blur-xs">
                                    <i data-lucide="clock" class="h-3 w-3 text-[#0B5338]"></i>
                                    {{ $mod['read_time'] }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 sm:p-5">
                            <h2 class="text-[0.95rem] leading-snug font-bold text-[#111827] group-hover:text-[#0B5338] sm:text-[0.98rem]">
                                {{ $mod['title'] }}
                            </h2>
                            <p class="mt-1.5 line-clamp-2 text-[0.8rem] leading-relaxed text-[#6B7280]">
                                {{ $mod['summary'] }}
                            </p>
                        </div>
                    </div>

                    <div class="mx-4 mb-4 flex items-center justify-between border-t border-black/6 pt-3 text-[0.76rem] font-semibold text-[#0B5338] sm:mx-5">
                        <span>Baca Panduan</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5"></i>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Empty State -->
        <div
            x-show="visibleCount() === 0"
            x-cloak
            class="rounded-2xl border border-dashed border-black/15 bg-white px-6 py-12 text-center"
        >
            <p class="text-[0.95rem] font-bold text-[#111827]">Modul tidak ditemukan</p>
            <p class="mt-1 text-[0.82rem] text-[#6B7280]">Coba kata kunci lain atau reset filter kategori.</p>
            <button
                type="button"
                @click="query = ''; activeCategory = 'semua';"
                class="btn-gov mt-4 px-4 py-2 text-[0.8rem] font-bold"
            >
                Reset Filter
            </button>
        </div>
    </div>
@endsection
