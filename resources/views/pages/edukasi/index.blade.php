@extends('layouts.app')

@section('title', 'Pusat Edukasi Warga - SAKPINTU')

@section('content')
@php
    $searchIndex = collect($modules)->map(fn (array $m) => [
        'slug' => $m['slug'],
        'category' => $m['category'],
        'category_label' => $m['category_label'],
        'title' => $m['title'],
        'summary' => $m['summary'],
        'read_time' => $m['read_time'],
        'checklist' => array_values($m['checklist'] ?? []),
        'steps' => array_values($m['steps'] ?? []),
        'security_tips' => array_values($m['security_tips'] ?? []),
        'governance_note' => $m['governance_note'] ?? '',
        'url' => route('edukasi.show', ['slug' => $m['slug']]),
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
        defaultScenario: @js($simulators[0]['id'] ?? 'dompet-hilang'),
        lpRoutes: {
            diagnose: @js(route('diagnose')),
            dompet: @js(route('dompet.ajaib')),
            inspector: @js(route('inspector')),
            maps: @js(route('maps')),
            radar: @js(route('radar'))
        }
    })"
>
    {{-- A. Hero Editorial + Live Architectural Stage & Floating Handbook --}}
    <section aria-labelledby="edu-hero-title" class="edu-hero">
        {{-- Subtle 48px Architectural Hairline Grid --}}
        <div class="arch-canvas-grid" aria-hidden="true"></div>

        <div class="mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="edu-grid">
                {{-- LEFT COLUMN: Content & Hierarchy --}}
                <div>
                    <span class="hero-eyebrow">PUSAT EDUKASI WARGA</span>

                    <h1 id="edu-hero-title" class="hero-heading">
                        Warga cerdas, urusan publik
                        <span class="hero-highlight">lebih mudah</span>
                    </h1>

                    <p class="hero-subtitle">
                        Pahami prosedurnya, kenali hak Anda, dan persiapkan semuanya sebelum berangkat ke loket.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a
                            href="#katalog-edukasi"
                            data-ai-guide="edu-cta-learn"
                            class="edu-hero-btn-primary w-full sm:w-auto"
                        >
                            <span>Mulai belajar</span>
                            <i data-lucide="arrow-right" class="btn-arrow h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a
                            href="#civic-quest"
                            data-ai-guide="edu-cta-simulator"
                            class="edu-hero-btn-secondary w-full sm:w-auto"
                        >
                            <i data-lucide="play" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                            <span>Coba simulasi</span>
                        </a>
                    </div>

                    {{-- Bottom 3 Feature Points Row --}}
                    <div class="trust-row">
                        <div class="trust-item">
                            <span class="trust-icon-box" aria-hidden="true">
                                <i data-lucide="graduation-cap" class="h-[18px] w-[18px]" stroke-width="1.9"></i>
                            </span>
                            <span class="trust-label">Modul lengkap<br>&amp; terstruktur</span>
                        </div>

                        <div class="trust-item">
                            <span class="trust-icon-box" aria-hidden="true">
                                <i data-lucide="route" class="h-[18px] w-[18px]" stroke-width="1.9"></i>
                            </span>
                            <span class="trust-label">Simulasi kasus<br>nyata</span>
                        </div>

                        <div class="trust-item">
                            <span class="trust-icon-box" aria-hidden="true">
                                <i data-lucide="shield-check" class="h-[18px] w-[18px]" stroke-width="1.9"></i>
                            </span>
                            <span class="trust-label">Materi resmi<br>&amp; terverifikasi</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Floating Book Stage & Live Line Animations --}}
                @include('pages.edukasi.partials.hero-visual')
            </div>
        </div>
    </section>

    {{-- B & D. Section 2: Katalog Materi Edukasi (Paginated 3-Card Grid + Slide-Over Drawer) --}}
    <section id="katalog-edukasi" aria-labelledby="heading-katalog" class="catalog-section">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            {{-- 1. Header Row --}}
            <div class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <span class="catalog-eyebrow">KATALOG MATERI EDUKASI</span>
                    <h2 id="heading-katalog" class="catalog-heading">
                        Cari topik atau layanan yang ingin dipahami
                    </h2>
                </div>

                {{-- Subtle Metadata Inline --}}
                <div class="tabular-nums flex flex-wrap items-center gap-x-5 gap-y-2 text-[0.8125rem] text-[#4F5659]">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="clock" class="h-4 w-4 text-[#6E767A]" stroke-width="1.8" aria-hidden="true"></i>
                        <span>Terakhir diperbarui: <strong class="font-medium text-[#17191A]">16 Des 2026</strong></span>
                    </span>
                    <span class="hidden text-[#D5D4CE] sm:inline" aria-hidden="true">|</span>
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="layers" class="h-4 w-4 text-[#00703C]" stroke-width="1.8" aria-hidden="true"></i>
                        <span><strong class="font-semibold text-[#17191A]">{{ count($modules) }}</strong> modul edukasi</span>
                    </span>
                </div>
            </div>

            {{-- 2. Search & Category Filter Panel --}}
            <div class="filter-panel mb-10 space-y-4 rounded-[20px] border border-[#E2E1DC] bg-[#F2F1EC] p-5 md:p-6">
                {{-- Row 1: Search Input + 4 Quick-Search Chips --}}
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                    <div class="relative flex h-[48px] flex-1 items-center rounded-xl border border-[#E2E1DC] bg-white px-4 transition-colors focus-within:border-[#00703C]">
                        <label for="edu-search-input" class="sr-only">Cari topik atau layanan publik</label>
                        <i data-lucide="search" class="mr-3 h-[18px] w-[18px] shrink-0 text-[#6E767A]" stroke-width="1.85" aria-hidden="true"></i>
                        <input
                            id="edu-search-input"
                            data-ai-guide="edu-search-input"
                            type="text"
                            x-model="rawQuery"
                            @input="handleSearchInput()"
                            @keydown.escape="clearSearch()"
                            placeholder="Ketik kata kunci: KTP hilang, buat SIM, biaya paspor, SKCK, OSS..."
                            class="h-full w-full bg-transparent text-[0.9375rem] text-[#17191A] placeholder-[#6E767A] focus:outline-none"
                        >
                        <button
                            type="button"
                            x-show="rawQuery.trim().length > 0"
                            x-cloak
                            @click="clearSearch()"
                            aria-label="Hapus pencarian"
                            class="ml-2 rounded-lg p-1.5 text-[#6E767A] transition-colors hover:bg-[#F2F1EC] hover:text-[#17191A]"
                        >
                            <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- 4 Quick-Search Chips --}}
                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        @foreach (['KTP hilang', 'buat SIM', 'biaya paspor', 'lapor pungli'] as $quickTerm)
                            <button
                                type="button"
                                @click="applyQuickQuery('{{ $quickTerm }}')"
                                class="rounded-xl border px-3.5 py-2 text-xs transition-colors"
                                :class="rawQuery.trim().toLowerCase() === '{{ strtolower($quickTerm) }}'
                                    ? 'border-[#00703C] bg-[#E6F4EC] font-semibold text-[#00703C]'
                                    : 'border-[#E2E1DC] bg-white font-medium text-[#17191A] hover:border-[#00703C] hover:text-[#00703C]'"
                            >
                                {{ $quickTerm }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Row 2: Category Filter Buttons + Tersimpan on Far Right --}}
                <div class="flex flex-col justify-between gap-2.5 pt-1 xl:flex-row xl:items-center">
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori edukasi">
                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                @click="setCategory('{{ $cat['id'] }}')"
                                :aria-pressed="activeCategory === '{{ $cat['id'] }}' ? 'true' : 'false'"
                                class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition-colors sm:text-[0.8125rem]"
                                :class="activeCategory === '{{ $cat['id'] }}'
                                    ? 'border-[#00703C] bg-[#00703C] text-white'
                                    : 'border-[#E2E1DC] bg-white text-[#4F5659] hover:border-[#00703C] hover:text-[#17191A]'"
                            >
                                {{ $cat['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="shrink-0">
                        <button
                            type="button"
                            @click="setCategory('tersimpan')"
                            :aria-pressed="activeCategory === 'tersimpan' ? 'true' : 'false'"
                            class="tabular-nums inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-semibold transition-colors sm:text-[0.8125rem]"
                            :class="activeCategory === 'tersimpan'
                                ? 'border-[#00703C] bg-[#00703C] text-white'
                                : 'border-[#E2E1DC] bg-white text-[#17191A] hover:border-[#00703C]'"
                        >
                            <i
                                data-lucide="bookmark"
                                class="h-3.5 w-3.5"
                                :class="activeCategory === 'tersimpan' ? 'fill-white text-white' : 'text-[#00703C]'"
                                aria-hidden="true"
                            ></i>
                            <span x-text="'Tersimpan (' + savedModules.length + ')'">Tersimpan (0)</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 3. 3-Card Horizontal Paginated Grid --}}
            <div x-show="visibleCount > 0" class="grid grid-cols-1 gap-7 md:grid-cols-3">
                @foreach ($modules as $mod)
                    <article
                        x-show="isModuleOnPage('{{ $mod['slug'] }}')"
                        @if ($loop->index >= 3) x-cloak @endif
                        @click="openDrawer('{{ $mod['slug'] }}')"
                        class="module-card group flex cursor-pointer flex-col justify-between"
                    >
                        <div>
                            {{-- Top Row: Bento Icon + Duration Pill --}}
                            <div class="mb-5 flex items-start justify-between gap-3">
                                <div class="flex h-[72px] items-center">
                                    <x-bento-icon :name="$mod['icon']" size="md" />
                                </div>

                                <span class="tabular-nums inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#F2F1EC] px-2.5 py-1 text-xs font-medium text-[#6E767A]">
                                    <i data-lucide="clock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    <span>{{ $mod['read_time'] }}</span>
                                </span>
                            </div>

                            {{-- Category Label --}}
                            <div class="mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-[#00703C]">
                                <span>{{ $mod['category_label'] }}</span>
                            </div>

                            {{-- Card Title --}}
                            <h3 class="mb-2.5 text-[1.125rem] font-semibold leading-[1.35] tracking-[-0.015em] text-[#17191A] group-hover:text-[#00703C]">
                                {{ $mod['title'] }}
                            </h3>

                            {{-- Concise Description --}}
                            <p class="text-sm leading-relaxed text-[#4F5659]">
                                {{ $mod['summary'] }}
                            </p>
                        </div>

                        {{-- Card Footer --}}
                        <div class="mt-6 flex items-center justify-between gap-3 border-t border-[#E2E1DC]/80 pt-5">
                            <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#00703C]">
                                <span>Pelajari</span>
                                <i data-lucide="arrow-right" class="pelajari-arrow h-4 w-4" aria-hidden="true"></i>
                            </span>

                            <button
                                type="button"
                                @click.stop="toggleSaved('{{ $mod['slug'] }}')"
                                :aria-pressed="savedModules.includes('{{ $mod['slug'] }}') ? 'true' : 'false'"
                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition-colors"
                                :class="savedModules.includes('{{ $mod['slug'] }}')
                                    ? 'bg-[#E6F4EC] text-[#00703C]'
                                    : 'text-[#6E767A] hover:bg-[#F2F1EC] hover:text-[#17191A]'"
                            >
                                <i
                                    data-lucide="bookmark"
                                    class="h-3.5 w-3.5"
                                    :class="savedModules.includes('{{ $mod['slug'] }}') ? 'fill-[#00703C] text-[#00703C]' : ''"
                                    stroke-width="1.9"
                                    aria-hidden="true"
                                ></i>
                                <span x-text="savedModules.includes('{{ $mod['slug'] }}') ? 'Tersimpan' : 'Simpan'">Simpan</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Empty State --}}
            <div
                x-show="visibleCount === 0"
                x-cloak
                role="status"
                class="rounded-[20px] border border-[#E2E1DC] bg-white px-6 py-14 text-center"
            >
                <div class="mx-auto mb-3.5 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#F2F1EC] text-[#4F5659]">
                    <i data-lucide="file-search" class="h-5 w-5" stroke-width="1.8" aria-hidden="true"></i>
                </div>
                <h3
                    class="mb-1.5 text-base font-semibold text-[#17191A]"
                    x-text="activeCategory === 'tersimpan' && !rawQuery.trim() ? 'Belum ada modul yang disimpan' : 'Belum ada modul yang cocok'"
                >
                    Belum ada modul yang cocok
                </h3>
                <p
                    class="mx-auto mb-5 max-w-md text-sm text-[#4F5659]"
                    x-text="activeCategory === 'tersimpan' && !rawQuery.trim() ? 'Klik tombol Simpan pada modul yang ingin Anda baca nanti. Daftar tersimpan disimpan lokal di browser Anda.' : 'Coba kata kunci lain seperti KTP, SIM, paspor, atau tampilkan seluruh modul edukasi.'"
                >
                    Coba kata kunci lain seperti KTP, SIM, paspor, atau tampilkan seluruh modul edukasi.
                </p>
                <button
                    type="button"
                    @click="resetFilters()"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#00703C] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#005A30]"
                >
                    <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Tampilkan Semua Modul</span>
                </button>
            </div>

            {{-- 4. Clean Pagination & View Controls --}}
            <div x-show="visibleCount > 0" class="mt-10 space-y-6">
                {{-- Center: Prev + Elongating Dots + Next --}}
                <div x-show="!showAll && totalPages > 1" class="flex items-center justify-center gap-4">
                    <button
                        type="button"
                        @click="changePage(currentPage - 1)"
                        :disabled="currentPage <= 1"
                        aria-label="Halaman sebelumnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E1DC] bg-white text-[#17191A] transition-colors hover:border-[#00703C] hover:text-[#00703C] disabled:pointer-events-none disabled:opacity-40"
                    >
                        <i data-lucide="chevron-left" class="h-5 w-5" stroke-width="1.9" aria-hidden="true"></i>
                    </button>

                    <div class="flex items-center gap-2" role="tablist" aria-label="Halaman katalog">
                        <template x-for="p in totalPages" :key="p">
                            <button
                                type="button"
                                @click="changePage(p)"
                                :aria-label="'Halaman ' + p"
                                :aria-selected="p === currentPage ? 'true' : 'false'"
                                class="page-dot"
                                :class="p === currentPage ? 'is-active' : ''"
                            ></button>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="changePage(currentPage + 1)"
                        :disabled="currentPage >= totalPages"
                        aria-label="Halaman berikutnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E1DC] bg-white text-[#17191A] transition-colors hover:border-[#00703C] hover:text-[#00703C] disabled:pointer-events-none disabled:opacity-40"
                    >
                        <i data-lucide="chevron-right" class="h-5 w-5" stroke-width="1.9" aria-hidden="true"></i>
                    </button>
                </div>

                {{-- Status & View Toggle Row --}}
                <div class="flex flex-col justify-between gap-3 border-t border-[#E2E1DC]/80 pt-4 text-sm sm:flex-row sm:items-center">
                    <p class="tabular-nums text-[#4F5659]" aria-live="polite">
                        Menampilkan <strong class="font-semibold text-[#17191A]" x-text="rangeLabel">1–3</strong> dari <span x-text="visibleCount">{{ count($modules) }}</span> modul
                    </p>

                    <button
                        type="button"
                        x-show="visibleCount > 3"
                        @click="toggleShowAll()"
                        class="inline-flex items-center gap-1.5 font-semibold text-[#00703C] transition-colors hover:text-[#005A30]"
                    >
                        <span x-text="showAll ? 'Ringkas jadi 3 per halaman' : 'Lihat semua ' + visibleCount + ' modul'">Lihat semua {{ count($modules) }} modul</span>
                        <i data-lucide="grid-2x2" class="h-4 w-4" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Slide-Over Reading Drawer --}}
    <div
        id="eduDrawerBackdrop"
        class="drawer-backdrop fixed inset-0 z-50 flex justify-end bg-[#142B24]/40 backdrop-blur-[2px]"
        :class="drawerModule ? 'is-open' : ''"
        :aria-hidden="drawerModule ? 'false' : 'true'"
        role="dialog"
        aria-modal="true"
        aria-labelledby="eduDrawerTitle"
        @click.self="closeDrawer()"
        @keydown.escape.window="if (drawerModule) closeDrawer()"
    >
        <div class="drawer-panel flex h-full w-full max-w-xl flex-col overflow-hidden border-l border-[#E2E1DC] bg-[#FAFAF7] shadow-2xl">
            {{-- Drawer Header --}}
            <div class="flex shrink-0 items-center justify-between gap-4 border-b border-[#E2E1DC] bg-white px-6 py-4">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="truncate text-xs font-semibold text-[#00703C]" x-text="drawerModule?.category_label || ''"></span>
                    <span class="text-[#D5D4CE]">·</span>
                    <span class="tabular-nums inline-flex items-center gap-1 text-xs font-medium text-[#6E767A]">
                        <i data-lucide="clock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span x-text="drawerModule?.read_time || ''"></span>
                    </span>
                </div>

                <button
                    type="button"
                    @click="closeDrawer()"
                    aria-label="Tutup panel baca"
                    class="rounded-lg p-2 text-[#4F5659] transition-colors hover:bg-[#F2F1EC] hover:text-[#17191A]"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Drawer Body --}}
            <div class="flex-1 space-y-6 overflow-y-auto px-6 py-7 sm:px-8" x-show="drawerModule">
                <div>
                    <h3 id="eduDrawerTitle" class="mb-2.5 text-xl font-semibold leading-snug tracking-[-0.02em] text-[#17191A] sm:text-[1.375rem]" x-text="drawerModule?.title || ''"></h3>
                    <p class="text-[0.9375rem] leading-relaxed text-[#4F5659]" x-text="drawerModule?.summary || ''"></p>
                </div>

                {{-- Poin Kunci & Persiapan Berkas --}}
                <div class="rounded-2xl border border-[#E2E1DC] bg-white p-5" x-show="(drawerModule?.checklist || []).length > 0">
                    <div class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#00703C]">
                        <i data-lucide="list-checks" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Poin Kunci &amp; Persiapan Berkas</span>
                    </div>
                    <ul class="space-y-2.5 text-sm leading-relaxed text-[#17191A]">
                        <template x-for="(pt, idx) in (drawerModule?.checklist || [])" :key="idx">
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span x-text="pt"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Catatan Biaya & Keamanan --}}
                <div class="rounded-2xl border border-[#C3EBDA] bg-[#E6F4EC]/70 p-5" x-show="(drawerModule?.security_tips || []).length > 0 || drawerModule?.governance_note">
                    <div class="mb-2 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#00703C]">
                        <i data-lucide="receipt" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Acuan Biaya &amp; Keamanan</span>
                    </div>
                    <p class="text-sm leading-relaxed text-[#17191A]" x-text="(drawerModule?.security_tips || [])[0] || drawerModule?.governance_note || ''"></p>
                </div>

                {{-- Langkah Praktis di Loket --}}
                <div class="rounded-2xl border border-[#E2E1DC] bg-white p-5" x-show="(drawerModule?.steps || []).length > 0">
                    <div class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#4F5659]">
                        <i data-lucide="route" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                        <span>Langkah Praktis di Loket</span>
                    </div>
                    <ol class="space-y-2.5 text-sm leading-relaxed text-[#17191A]">
                        <template x-for="(st, idx) in (drawerModule?.steps || [])" :key="idx">
                            <li class="flex items-start gap-3">
                                <span class="tabular-nums mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#F2F1EC] text-xs font-semibold text-[#17191A]" x-text="idx + 1"></span>
                                <span x-text="st"></span>
                            </li>
                        </template>
                    </ol>
                </div>
            </div>

            {{-- Drawer Footer --}}
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-t border-[#E2E1DC] bg-white px-6 py-4" x-show="drawerModule">
                <button
                    type="button"
                    @click="if (drawerModule) toggleSaved(drawerModule.slug)"
                    class="inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors"
                    :class="drawerModule && savedModules.includes(drawerModule.slug)
                        ? 'border-[#C3EBDA] bg-[#E6F4EC] text-[#00703C]'
                        : 'border-[#E2E1DC] bg-white text-[#17191A] hover:border-[#00703C]'"
                >
                    <i
                        data-lucide="bookmark"
                        class="h-4 w-4"
                        :class="drawerModule && savedModules.includes(drawerModule.slug) ? 'fill-[#00703C]' : ''"
                        aria-hidden="true"
                    ></i>
                    <span x-text="drawerModule && savedModules.includes(drawerModule.slug) ? 'Tersimpan' : 'Simpan Modul'">Simpan Modul</span>
                </button>

                <div class="flex items-center gap-2">
                    <a
                        :href="drawerModule?.url || '#'"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#E2E1DC] bg-white px-4 py-2.5 text-sm font-semibold text-[#17191A] transition-colors hover:border-[#00703C] hover:text-[#00703C]"
                    >
                        <span>Halaman Penuh</span>
                        <i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                    <button
                        type="button"
                        @click="closeDrawer()"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#00703C] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#005A30]"
                    >
                        <span>Selesai</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- C. Featured Learning Path --}}
    @include('pages.edukasi.partials.learning-path')

    {{-- E. Civic Quest Interactive Simulator --}}
    @include('pages.edukasi.partials.simulator')

    {{-- F. Readiness Checklist & Curated FAQ --}}
    @include('pages.edukasi.partials.checklist-faq')
</div>
@endsection
