@extends('layouts.app')

@section('title', $module['title'] . ' - Pusat Edukasi SAKPINTU')

@section('content')
@vite(['resources/js/edukasi.js'])
<div
    class="edu-page edu-detail bg-[#FAFAF7] pt-8 sm:pt-12 {{ empty($relatedModules) ? 'pb-16 sm:pb-24' : '' }}"
    x-data="sakpintuEducationDetail({ slug: @js($module['slug']) })"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        {{-- Breadcrumb & Back to Catalog --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E2E1DC] pb-4 text-xs font-medium text-[#4F5659]">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="transition-colors hover:text-[#17191A]">Beranda</a></li>
                <li aria-hidden="true" class="text-[#9CA3AF]">/</li>
                <li><a href="{{ route('edukasi.index') }}" class="transition-colors hover:text-[#17191A]">Pusat Edukasi</a></li>
                <li aria-hidden="true" class="text-[#9CA3AF]">/</li>
                <li class="font-semibold text-[#17191A]" aria-current="page">{{ $module['category_label'] }}</li>
            </ol>
            <a href="{{ route('edukasi.index') }}#katalog-edukasi" class="inline-flex items-center gap-1.5 font-semibold text-[#00703C] transition-colors hover:text-[#005A30]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </nav>

        {{-- Editorial Split Header Block (Copy + Visual Illustration Card) --}}
        @php
            $detailImg = $module['image'] ?? 'images/sakpintu/hero-edukasi.webp';
            $detailIsContain = ($module['image_fit'] ?? 'cover') === 'contain';
        @endphp
        <header class="mt-6 grid grid-cols-1 items-center gap-6 sm:mt-10 lg:grid-cols-12 lg:gap-10">
            <div class="order-2 lg:order-1 lg:col-span-7">
                <div class="flex flex-wrap items-center gap-3">
                    <x-bento-icon :name="$module['icon']" size="md" />
                    <div>
                        <p class="text-[0.8125rem] font-semibold text-[#00703C]">{{ $module['category_label'] }}</p>
                        <p class="tabular-nums mt-0.5 flex items-center gap-1.5 text-xs text-[#6E767A]">
                            <i data-lucide="clock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            <span>Estimasi baca {{ $module['read_time'] }} · Akses publik tanpa login</span>
                        </p>
                    </div>
                </div>

                <h1 class="mt-4 text-[1.65rem] font-semibold leading-[1.15] tracking-[-0.025em] text-[#17191A] sm:mt-5 sm:text-[2.375rem]">
                    {{ $module['title'] }}
                </h1>
                <p class="mt-3 text-[0.96rem] leading-[1.65] text-[#4F5659] sm:mt-4 sm:text-[1.0625rem]">
                    {{ $module['summary'] }}
                </p>

                {{-- Primary Actions + Save / Studied Controls --}}
                <div class="mt-6 flex flex-wrap items-center gap-2.5 sm:mt-7">
                @foreach ($module['actions'] as $action)
                    @if (! empty($action['action']) && $action['action'] === 'open-chat')
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E1DC] bg-white font-semibold text-[#17191A] hover:border-[#00703C] hover:text-[#00703C]' }} min-h-[46px] px-4 py-2.5 text-sm transition-colors"
                        >
                            <span>{{ $action['label'] }}</span>
                            <i data-lucide="message-circle" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    @elseif (! empty($action['action']) && $action['action'] === 'open-saka')
                        <button
                            type="button"
                            @click="$dispatch('open-saka-assistant')"
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E1DC] bg-white font-semibold text-[#17191A] hover:border-[#00703C] hover:text-[#00703C]' }} min-h-[46px] px-4 py-2.5 text-sm transition-colors"
                        >
                            <span>{{ $action['label'] }}</span>
                            <i data-lucide="play" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    @else
                        @php
                            $href = route($action['route'], $action['params'] ?? []);
                            if (! empty($action['fragment'])) {
                                $href .= '#' . $action['fragment'];
                            }
                        @endphp
                        <a
                            href="{{ $href }}"
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E1DC] bg-white font-semibold text-[#17191A] hover:border-[#00703C] hover:bg-[#F3FBF7] hover:text-[#00703C]' }} min-h-[46px] px-4 py-2.5 text-sm transition-colors"
                        >
                            <span>{{ $action['label'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    @endif
                @endforeach

                <button
                    type="button"
                    @click="toggleSaved()"
                    :aria-pressed="isSaved ? 'true' : 'false'"
                    class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors"
                    :class="isSaved
                        ? 'border-[#C3EBDA] bg-[#E6F4EC] text-[#00703C]'
                        : 'border-[#E2E1DC] bg-white text-[#4F5659] hover:border-[#00703C] hover:text-[#17191A]'"
                >
                    <i data-lucide="bookmark" class="h-4 w-4" :class="isSaved ? 'fill-[#00703C]' : ''" aria-hidden="true"></i>
                    <span x-text="isSaved ? 'Tersimpan' : 'Simpan'">Simpan</span>
                </button>

                <button
                    type="button"
                    @click="toggleStudied()"
                    :aria-pressed="isStudied ? 'true' : 'false'"
                    class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors"
                    :class="isStudied
                        ? 'border-[#00703C] bg-[#00703C] text-white'
                        : 'border-[#E2E1DC] bg-[#F2F1EC] text-[#17191A] hover:border-[#00703C]/50'"
                >
                    <i data-lucide="check-circle-2" class="h-4 w-4" aria-hidden="true"></i>
                    <span x-text="isStudied ? 'Sudah Dipelajari' : 'Tandai Selesai'">Tandai Selesai</span>
                </button>
                </div>
            </div>

            {{-- Visual Illustration Stage (Top on Mobile, Right Column on Desktop) --}}
            <div class="order-1 lg:order-2 lg:col-span-5">
                <div class="group relative aspect-[16/10] w-full overflow-hidden rounded-2xl border border-[#E2E1DC] shadow-[0_14px_34px_-14px_rgba(7,61,48,0.16)] sm:aspect-[4/3] {{ $detailIsContain ? 'bg-gradient-to-br from-[#ECF6F0] via-[#F7FBF9] to-[#E2EFE8] p-5' : 'bg-[#F2F1EC]' }}">
                    <img
                        src="{{ asset($detailImg) }}"
                        alt="{{ $module['title'] }}"
                        fetchpriority="high"
                        class="h-full w-full transition-transform duration-500 ease-out group-hover:scale-[1.03] {{ $detailIsContain ? 'object-contain drop-shadow-[0_16px_24px_rgba(7,61,48,0.18)]' : 'object-cover' }}"
                    >
                </div>
            </div>
        </header>

        {{-- Mobile Quick Table of Contents (Collapsible, right above content) --}}
        <div class="mt-8 lg:hidden">
            <div class="overflow-hidden rounded-2xl border border-[#E2E1DC] bg-white">
                <button
                    type="button"
                    @click="tocOpenMobile = !tocOpenMobile"
                    :aria-expanded="tocOpenMobile ? 'true' : 'false'"
                    class="flex min-h-[50px] w-full items-center justify-between gap-3 px-5 py-3.5 text-left text-sm font-semibold text-[#17191A]"
                >
                    <span class="inline-flex items-center gap-2">
                        <i data-lucide="list-checks" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                        <span>Daftar Isi Modul (6 bagian)</span>
                    </span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-[#6E767A] transition-transform duration-200" :class="tocOpenMobile ? 'rotate-180 text-[#00703C]' : ''" aria-hidden="true"></i>
                </button>
                <nav x-show="tocOpenMobile" x-cloak aria-label="Daftar isi modul mobile" class="border-t border-[#E2E1DC] bg-[#FAFAF7] px-5 py-3">
                    <ul class="space-y-1 text-sm font-medium text-[#4F5659]">
                        <li><a href="#kapan-diperlukan" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">1. Kapan diperlukan</a></li>
                        <li><a href="#langkah-praktis" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">2. Langkah praktis ke loket</a></li>
                        <li><a href="#checklist-berkas" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">3. Checklist persiapan berkas</a></li>
                        <li><a href="#kesalahan-umum" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">4. Kesalahan yang sering terjadi</a></li>
                        <li><a href="#tips-keamanan" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">5. Keamanan, privasi &amp; hak warga</a></li>
                        <li><a href="#sumber-resmi" @click="tocOpenMobile = false" class="block py-1.5 hover:text-[#00703C]">6. Sumber rujukan &amp; verifikasi</a></li>
                    </ul>
                </nav>
            </div>
        </div>

        {{-- Two-column Editorial Layout: Reading Content (8 cols) + Sticky TOC (4 cols) --}}
        <div class="mt-8 grid grid-cols-1 gap-10 lg:mt-12 lg:grid-cols-12 lg:gap-12">
            <article class="space-y-10 lg:col-span-8">
                {{-- 1. Kapan Diperlukan --}}
                <section id="kapan-diperlukan" class="scroll-mt-24 rounded-2xl border border-[#E2E1DC] bg-[#F2F1EC] p-6 sm:p-7">
                    <h2 class="text-lg font-semibold tracking-[-0.015em] text-[#17191A] sm:text-xl">
                        Kapan layanan ini diperlukan?
                    </h2>
                    <p class="mt-2.5 text-[0.96875rem] leading-[1.7] text-[#4F5659]">
                        {{ $module['when_needed'] }}
                    </p>
                </section>

                {{-- 2. Langkah Praktis (Unified Numbered Editorial Card) --}}
                <section id="langkah-praktis" class="scroll-mt-24">
                    <h2 class="text-xl font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.375rem]">
                        Langkah praktis sebelum &amp; saat ke loket
                    </h2>
                    <ol class="mt-4 divide-y divide-[#E2E1DC] overflow-hidden rounded-2xl border border-[#E2E1DC] bg-white shadow-[0_10px_30px_-14px_rgba(7,61,48,0.08)]">
                        @foreach ($module['steps'] as $idx => $step)
                            <li class="flex items-start gap-4 px-5 py-4.5 sm:px-6 sm:py-5">
                                <span class="tabular-nums mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#E6F4EC] text-xs font-semibold text-[#00703C]">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="text-[0.96875rem] leading-[1.7] text-[#17191A]">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>

                {{-- 3. Checklist Persiapan (Unified Editorial Card) --}}
                <section id="checklist-berkas" class="scroll-mt-24">
                    <h2 class="text-xl font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.375rem]">
                        Checklist persiapan berkas
                    </h2>
                    <ul class="mt-4 divide-y divide-[#E2E1DC] overflow-hidden rounded-2xl border border-[#E2E1DC] bg-white shadow-[0_10px_30px_-14px_rgba(7,61,48,0.08)]">
                        @foreach ($module['checklist'] as $item)
                            <li class="flex items-start gap-3.5 px-5 py-4 text-[0.96875rem] leading-[1.65] text-[#17191A] sm:px-6">
                                <i data-lucide="check-circle-2" class="mt-1 h-[18px] w-[18px] shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 4. Kesalahan Umum (Unified Warm Amber Callout Card) --}}
                <section id="kesalahan-umum" class="scroll-mt-24">
                    <h2 class="text-xl font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.375rem]">
                        Kesalahan umum yang sering membuat bolak-balik
                    </h2>
                    <ul class="mt-4 divide-y divide-[#EAD7B0]/80 overflow-hidden rounded-2xl border border-[#EAD7B0] bg-[#FBF3E1]/70">
                        @foreach ($module['common_mistakes'] as $mistake)
                            <li class="flex items-start gap-3.5 px-5 py-4 text-[0.96875rem] leading-[1.65] text-[#17191A] sm:px-6">
                                <i data-lucide="alert-triangle" class="mt-1 h-[18px] w-[18px] shrink-0 text-[#B38129]" aria-hidden="true"></i>
                                <span>{{ $mistake }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 5. Tips Keamanan & Anti-Pungli (Unified Mint Callout Card) --}}
                <section id="tips-keamanan" class="scroll-mt-24">
                    <h2 class="text-xl font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.375rem]">
                        Tips keamanan, privasi &amp; hak warga
                    </h2>
                    <ul class="mt-4 divide-y divide-[#C3EBDA]/80 overflow-hidden rounded-2xl border border-[#C3EBDA] bg-[#F3FBF7]">
                        @foreach ($module['security_tips'] as $tip)
                            <li class="flex items-start gap-3.5 px-5 py-4 text-[0.96875rem] leading-[1.65] text-[#142B24] sm:px-6">
                                <i data-lucide="shield-check" class="mt-1 h-[18px] w-[18px] shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 6. Sumber Resmi & Catatan Verifikasi --}}
                <section id="sumber-resmi" class="scroll-mt-24 rounded-2xl border border-[#E2E1DC] bg-[#F2F1EC] p-6 sm:p-7">
                    <h2 class="text-lg font-semibold tracking-[-0.015em] text-[#17191A] sm:text-xl">
                        Sumber rujukan &amp; cakupan verifikasi
                    </h2>
                    <p class="mt-2 text-sm leading-[1.65] text-[#4F5659]">
                        {{ $module['governance_note'] }}
                    </p>
                    <ul class="mt-4 divide-y divide-[#E2E1DC] overflow-hidden rounded-xl border border-[#E2E1DC] bg-white">
                        @foreach ($module['sources'] as $src)
                            <li class="p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1D70B8] hover:text-[#003078] hover:underline">
                                        <span>{{ $src['title'] }}</span>
                                        <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                    <span class="rounded-md bg-[#E6F4EC] px-2.5 py-0.5 text-[11px] font-semibold text-[#00703C]">
                                        {{ $src['status'] }}
                                    </span>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#4F5659]">{{ $src['scope'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </article>

            {{-- Desktop Sticky Table of Contents & Quick Help --}}
            <aside class="hidden lg:col-span-4 lg:block">
                <div class="sticky top-24 space-y-5">
                    <nav aria-label="Daftar isi modul" class="rounded-2xl border border-[#E2E1DC] bg-white p-5 shadow-[0_10px_30px_-14px_rgba(7,61,48,0.08)]">
                        <p class="text-xs font-semibold tracking-[0.08em] text-[#6E767A] uppercase">Daftar Isi Modul</p>
                        <ul class="mt-3.5 space-y-1 text-sm">
                            @php
                                $tocItems = [
                                    ['id' => 'kapan-diperlukan', 'label' => '1. Kapan diperlukan'],
                                    ['id' => 'langkah-praktis', 'label' => '2. Langkah praktis'],
                                    ['id' => 'checklist-berkas', 'label' => '3. Checklist berkas'],
                                    ['id' => 'kesalahan-umum', 'label' => '4. Kesalahan umum'],
                                    ['id' => 'tips-keamanan', 'label' => '5. Keamanan & hak warga'],
                                    ['id' => 'sumber-resmi', 'label' => '6. Sumber & verifikasi'],
                                ];
                            @endphp
                            @foreach ($tocItems as $toc)
                                <li>
                                    <a
                                        href="#{{ $toc['id'] }}"
                                        class="block rounded-lg border-l-2 px-3 py-1.5 transition-colors"
                                        :class="activeSection === '{{ $toc['id'] }}'
                                            ? 'border-[#00703C] bg-[#F3FBF7] font-semibold text-[#00703C]'
                                            : 'border-transparent font-medium text-[#4F5659] hover:bg-[#FAFAF7] hover:text-[#17191A]'"
                                    >
                                        {{ $toc['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>

                    <div class="rounded-2xl border border-[#C3EBDA] bg-[#F3FBF7] p-5">
                        <h2 class="text-[0.95rem] font-semibold text-[#17191A]">Butuh arahan sesuai kasus Anda?</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#4F5659]">
                            Susun urutan berkas lintas-instansi lewat Diagnosa Kasus, atau latih keputusan di Civic Quest.
                        </p>
                        <div class="mt-4 flex flex-col gap-2">
                            <a href="{{ route('diagnose') }}" class="btn-gov min-h-[44px] w-full px-4 py-2 text-xs">
                                <span>Buka Diagnosa Kasus</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('edukasi.index') }}#civic-quest" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#E2E1DC] bg-white px-4 py-2 text-xs font-semibold text-[#17191A] transition-colors hover:border-[#00703C] hover:text-[#00703C]">
                                Latihan di Civic Quest
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Related Modules Band (#F2F1EC) --}}
    @if (! empty($relatedModules))
        <section aria-labelledby="heading-related" class="mt-16 border-t border-[#E2E1DC] bg-[#F2F1EC] py-14 sm:mt-20 sm:py-16">
            <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 id="heading-related" class="text-xl font-semibold tracking-[-0.02em] text-[#17191A] sm:text-2xl">
                            Materi terkait lainnya
                        </h2>
                    </div>
                    <a href="{{ route('edukasi.index') }}#katalog-edukasi" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#00703C] hover:text-[#005A30]">
                        <span>Lihat semua modul</span>
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedModules as $rel)
                        <a href="{{ route('edukasi.show', ['slug' => $rel['slug']]) }}" class="edu-card group flex flex-col justify-between rounded-[20px] border border-[#E2E1DC] bg-white p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-[#00703C]">{{ $rel['category_label'] }}</p>
                                    <span class="tabular-nums rounded-md bg-[#F2F1EC] px-2 py-0.5 text-[11px] font-medium text-[#6E767A]">
                                        {{ $rel['read_time'] }}
                                    </span>
                                </div>
                                <h3 class="mt-2.5 text-[1.0625rem] font-semibold leading-snug text-[#17191A] group-hover:text-[#00703C]">
                                    {{ $rel['title'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#4F5659]">
                                    {{ $rel['summary'] }}
                                </p>
                            </div>
                            <span class="mt-5 inline-flex items-center gap-1.5 border-t border-[#ECEAE4] pt-4 text-sm font-semibold text-[#00703C]">
                                <span>Pelajari</span>
                                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
@endsection
