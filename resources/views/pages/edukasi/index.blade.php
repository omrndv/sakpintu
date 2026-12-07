@extends('layouts.app')

@section('title', 'Pusat Edukasi Warga — SAKPINTU')

@section('content')
@php
    $searchIndex = collect($modules)->map(fn (array $m) => [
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
    class="edu-page bg-[#FAFAF7]"
    x-data="sakpintuEducation({
        initialQuery: @js($initialQuery),
        initialCategory: @js($initialCategory),
        modules: @js($searchIndex),
        totalChecklist: {{ count($checklist) }},
        defaultFaq: @js($faqs[0]['id'] ?? null),
        defaultScenario: @js($simulators[0]['id'] ?? 'dompet-hilang')
    })"
>
    {{-- A. Hero Editorial + Animated Vector Visual --}}
    <section aria-labelledby="heading-edu-hero" class="border-b border-[#17191A]/[0.08] bg-[#FAFAF7] pt-14 pb-16 sm:pt-20 sm:pb-24 lg:pt-24 lg:pb-28">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                {{-- Editorial Copy (52% -> 6/12 on lg, first on mobile) --}}
                <div class="lg:col-span-6">
                    <p class="edu-hero-stagger edu-stagger-1 text-[0.8125rem] font-medium text-[#005A30]">
                        PUSAT EDUKASI WARGA
                    </p>
                    <h1 id="heading-edu-hero" class="edu-hero-stagger edu-stagger-2 mt-4 text-[2.25rem] font-semibold leading-[1.08] tracking-[-0.03em] text-[#17191A] sm:text-[3rem] lg:text-[3.375rem]">
                        Warga cerdas, urusan publik <span class="edu-underline-accent">lebih mudah</span>
                    </h1>
                    <p class="edu-hero-stagger edu-stagger-3 mt-6 max-w-xl text-[1.0625rem] leading-[1.65] text-[#4F5659]">
                        Pahami prosedurnya, kenali hak Anda, dan persiapkan semuanya sebelum berangkat ke loket.
                    </p>

                    <div class="edu-hero-stagger edu-stagger-4 mt-8 flex flex-wrap items-center gap-3.5">
                        <a
                            href="#katalog-edukasi"
                            data-ai-guide="edu-cta-learn"
                            class="btn-gov min-h-[48px] w-full px-6 py-3 text-[0.9375rem] sm:w-auto"
                        >
                            <span>Mulai belajar</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a
                            href="#civic-quest"
                            data-ai-guide="edu-cta-simulator"
                            class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-6 py-3 text-[0.9375rem] font-medium text-[#17191A] transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/50 hover:text-[#005A30] sm:w-auto"
                        >
                            <i data-lucide="play" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                            <span>Coba simulasi</span>
                        </a>
                    </div>

                    <div class="edu-hero-stagger edu-stagger-4 mt-8 flex flex-wrap items-center gap-x-6 gap-y-2.5 border-t border-[#17191A]/[0.08] pt-6 text-[0.8125rem] text-[#4F5659]">
                        <span class="inline-flex items-center gap-2">
                            <i data-lucide="shield-check" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                            Akses belajar tanpa login
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <i data-lucide="file-check" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                            {{ count($modules) }} modul terstruktur
                        </span>
                        <span class="inline-flex items-center gap-2" x-show="studiedModules.length > 0" x-cloak>
                            <i data-lucide="circle-check" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                            <span x-text="studiedModules.length + ' modul dipelajari'"></span>
                        </span>
                    </div>
                </div>

                {{-- Original Animated Civic Vector Visual (48% -> 6/12 on lg) --}}
                <div class="lg:col-span-6">
                    @include('pages.edukasi.partials.hero-visual')
                </div>
            </div>
        </div>
    </section>

    {{-- B & D. Search, Category Filter & 13-Module Education Catalog --}}
    <section id="katalog-edukasi" aria-labelledby="heading-katalog" class="py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">Katalog materi warga</p>
                    <h2 id="heading-katalog" class="mt-2 text-[1.75rem] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.125rem]">
                        Cari topik atau layanan yang ingin dipahami
                    </h2>
                </div>
                <p class="text-[0.8125rem] text-[#4F5659]" aria-live="polite">
                    Menampilkan <span class="font-mono-num font-semibold text-[#17191A]" x-text="visibleCount">{{ count($modules) }}</span> dari {{ count($modules) }} modul edukasi
                </p>
            </div>

            {{-- Real Search Bar --}}
            <div class="mt-8 rounded-2xl border border-[#17191A]/[0.08] bg-[#F2F1EC] p-5 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <label for="edu-search-input" class="sr-only">Cari materi edukasi layanan publik</label>
                        <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#6F777B]" aria-hidden="true"></i>
                        <input
                            id="edu-search-input"
                            data-ai-guide="edu-search-input"
                            type="search"
                            x-model="rawQuery"
                            @input="handleSearchInput()"
                            @keydown.escape="clearSearch()"
                            placeholder="Ketik kata kunci: KTP hilang, buat SIM, biaya paspor, dompet hilang, lapor pungli..."
                            class="min-h-[46px] w-full rounded-xl border border-[#D8DDE0] bg-white py-2.5 pr-10 pl-10 text-sm text-[#0B0C0C] placeholder:text-[#6F777B] focus:border-[#00703C]"
                        >
                        <button
                            type="button"
                            x-show="rawQuery.trim().length > 0"
                            x-cloak
                            @click="clearSearch()"
                            aria-label="Hapus kata pencarian"
                            class="absolute top-1/2 right-2.5 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C]"
                        >
                            <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- Quick Everyday Query Chips --}}
                    <div class="flex flex-wrap items-center gap-1.5 sm:shrink-0">
                        @foreach (['KTP hilang', 'buat SIM', 'biaya paspor', 'lapor pungli'] as $quickTerm)
                            <button
                                type="button"
                                @click="applyQuickQuery('{{ $quickTerm }}')"
                                class="min-h-[38px] rounded-lg border border-[#D8DDE0] bg-white px-2.5 py-1.5 text-xs font-semibold text-[#505A5F] transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]"
                            >
                                {{ $quickTerm }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Category Filter Pills (Clean wrap, zero horizontal page overflow) --}}
                <div class="mt-3 flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori edukasi">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="setCategory('{{ $cat['id'] }}')"
                            :aria-pressed="activeCategory === '{{ $cat['id'] }}' ? 'true' : 'false'"
                            class="min-h-[40px] rounded-full border px-3.5 py-1.5 text-xs font-bold transition-colors"
                            :class="activeCategory === '{{ $cat['id'] }}'
                                ? 'border-[#00703C] bg-[#00703C] text-white'
                                : 'border-[#D8DDE0] bg-white text-[#505A5F] hover:border-[#00703C]/50 hover:text-[#0B0C0C]'"
                        >
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Module Cards Grid (SSR rendered for no-JS readability, filtered smoothly with Alpine) --}}
            <div class="edu-catalog-grid mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                @foreach ($modules as $mod)
                    <article
                        x-show="isModuleVisible('{{ $mod['slug'] }}')"
                        x-transition.opacity.duration.160ms
                        class="edu-card card-spring group flex flex-col justify-between rounded-2xl border border-[#17191A]/[0.08] bg-white p-6"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <x-bento-icon :name="$mod['icon']" size="md" />
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <span class="rounded-md bg-[#F2F1EC] px-2.5 py-0.5 text-[0.75rem] font-medium text-[#4F5659]">
                                        {{ $mod['read_time'] }}
                                    </span>
                                    <span
                                        x-show="studiedModules.includes('{{ $mod['slug'] }}')"
                                        x-cloak
                                        class="rounded-md bg-[#EAF4EE] px-2.5 py-0.5 text-[0.75rem] font-medium text-[#005A30]"
                                    >
                                        Sudah dipelajari
                                    </span>
                                </div>
                            </div>

                            <p class="mt-5 text-[0.75rem] font-medium text-[#005A30]">
                                {{ $mod['category_label'] }}
                            </p>
                            <h3 class="mt-1.5 text-[1.0625rem] font-semibold leading-snug text-[#17191A] group-hover:text-[#00703C]">
                                <a href="{{ route('edukasi.show', ['slug' => $mod['slug']]) }}" class="focus:outline-none">
                                    {{ $mod['title'] }}
                                </a>
                            </h3>
                            <p class="mt-2.5 text-[0.875rem] leading-relaxed text-[#4F5659]">
                                {{ $mod['summary'] }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-[#17191A]/[0.08] pt-4">
                            <a
                                href="{{ route('edukasi.show', ['slug' => $mod['slug']]) }}"
                                class="inline-flex min-h-[40px] items-center gap-1.5 text-sm font-bold text-[#00703C] transition-colors hover:text-[#005A30]"
                            >
                                <span>Pelajari</span>
                                <i data-lucide="arrow-right" class="edu-card-arrow h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true"></i>
                            </a>
                            <button
                                type="button"
                                @click="toggleStudied('{{ $mod['slug'] }}')"
                                :aria-pressed="studiedModules.includes('{{ $mod['slug'] }}') ? 'true' : 'false'"
                                class="inline-flex min-h-[36px] items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold transition-colors"
                                :class="studiedModules.includes('{{ $mod['slug'] }}')
                                    ? 'bg-[#E6F4EC] text-[#005A30]'
                                    : 'text-[#6F777B] hover:bg-[#F3F2F1] hover:text-[#0B0C0C]'"
                            >
                                <i data-lucide="check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span x-text="studiedModules.includes('{{ $mod['slug'] }}') ? 'Selesai' : 'Tandai'">Tandai</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Empty Search State --}}
            <div
                x-show="visibleCount === 0"
                x-cloak
                role="status"
                class="mt-6 rounded-2xl border border-[#D8DDE0] bg-[#F3F2F1] p-8 text-center"
            >
                <p class="text-base font-extrabold text-[#0B0C0C]">Belum ditemukan modul yang cocok</p>
                <p class="mt-1.5 text-sm text-[#505A5F]">
                    Coba kata kunci lebih umum seperti "KTP", "SIM", "paspor", "pungli", atau atur ulang filter kategori.
                </p>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2.5">
                    <button type="button" @click="resetFilters()" class="btn-gov min-h-[44px] px-4 py-2 text-xs">
                        Tampilkan Semua Modul
                    </button>
                    <a href="{{ route('diagnose') }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-[#D8DDE0] bg-white px-4 py-2 text-xs font-bold text-[#0B0C0C] hover:bg-black/5">
                        Coba Cari di Diagnosa Kasus
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- C. Featured Learning Path --}}
    @include('pages.edukasi.partials.learning-path')

    {{-- E. Civic Quest Interactive Simulator --}}
    @include('pages.edukasi.partials.simulator')

    {{-- F. Readiness Checklist & Curated FAQ --}}
    @include('pages.edukasi.partials.checklist-faq')
</div>
@endsection
