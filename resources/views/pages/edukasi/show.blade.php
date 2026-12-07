@extends('layouts.app')

@section('title', $module['title'] . ' — Pusat Edukasi SAKPINTU')

@section('content')
<div
    class="edu-page bg-[#FAFAF7] py-10 sm:py-14 lg:py-16"
    x-data="sakpintuEducationDetail({ slug: @js($module['slug']) })"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        {{-- Breadcrumb & Back to Catalog --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.06] pb-4 text-xs font-semibold text-[#505A5F]">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-[#0B0C0C]">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('edukasi.index') }}" class="hover:text-[#0B0C0C]">Pusat Edukasi</a></li>
                <li aria-hidden="true">/</li>
                <li class="font-bold text-[#0B0C0C]" aria-current="page">{{ $module['category_label'] }}</li>
            </ol>
            <a href="{{ route('edukasi.index') }}#katalog-edukasi" class="inline-flex items-center gap-1.5 font-bold text-[#00703C] hover:text-[#005A30]">
                <i data-lucide="chevron-up" class="h-3.5 w-3.5 -rotate-90" aria-hidden="true"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </nav>

        {{-- Header Block --}}
        <header class="mt-8 max-w-3xl">
            <div class="flex flex-wrap items-center gap-3.5">
                <x-bento-icon :name="$module['icon']" size="md" />
                <div>
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">{{ $module['category_label'] }}</p>
                    <p class="mt-0.5 text-[0.75rem] text-[#6E767A]">Estimasi baca {{ $module['read_time'] }} · Akses publik tanpa login</p>
                </div>
            </div>

            <h1 class="mt-5 text-[1.875rem] font-semibold leading-[1.12] tracking-[-0.025em] text-[#17191A] sm:text-[2.5rem]">
                {{ $module['title'] }}
            </h1>
            <p class="mt-4 text-[1.0625rem] leading-[1.65] text-[#4F5659]">
                {{ $module['summary'] }}
            </p>

            {{-- Action Row + Mark as Studied --}}
            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                @foreach ($module['actions'] as $action)
                    @if (! empty($action['action']) && $action['action'] === 'open-chat')
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#D8DDE0] bg-white font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]' }} min-h-[46px] px-4 py-2.5 text-sm"
                        >
                            <span>{{ $action['label'] }}</span>
                            <i data-lucide="message-circle" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    @elseif (! empty($action['action']) && $action['action'] === 'open-saka')
                        <button
                            type="button"
                            @click="$dispatch('open-saka-assistant')"
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#D8DDE0] bg-white font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]' }} min-h-[46px] px-4 py-2.5 text-sm"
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
                            class="{{ ($action['style'] ?? 'secondary') === 'primary' ? 'btn-gov' : 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#D8DDE0] bg-white font-bold text-[#0B0C0C] hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]' }} min-h-[46px] px-4 py-2.5 text-sm transition-colors"
                        >
                            <span>{{ $action['label'] }}</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    @endif
                @endforeach

                <button
                    type="button"
                    @click="toggleStudied()"
                    :aria-pressed="isStudied ? 'true' : 'false'"
                    class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-bold transition-colors"
                    :class="isStudied
                        ? 'border-[#00703C] bg-[#E6F4EC] text-[#005A30]'
                        : 'border-[#D8DDE0] bg-[#F3F2F1] text-[#0B0C0C] hover:bg-black/5'"
                >
                    <i data-lucide="circle-check" class="h-4 w-4" aria-hidden="true"></i>
                    <span x-text="isStudied ? 'Sudah Dipelajari' : 'Tandai Sudah Dipelajari'">Tandai Sudah Dipelajari</span>
                </button>
            </div>
        </header>

        {{-- Two-column Editorial Layout: Content + Sticky Table of Contents --}}
        <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12">
            <article class="space-y-8 lg:col-span-8">
                {{-- 1. Kapan Diperlukan --}}
                <section id="kapan-diperlukan" class="rounded-2xl border border-[#D8DDE0] bg-[#F3F2F1] p-5 sm:p-6">
                    <h2 class="text-lg font-extrabold text-[#0B0C0C]">Kapan layanan ini diperlukan?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#505A5F] sm:text-base">{{ $module['when_needed'] }}</p>
                </section>

                {{-- 2. Langkah Praktis --}}
                <section id="langkah-praktis">
                    <h2 class="text-xl font-extrabold text-[#0B0C0C]">Langkah praktis sebelum &amp; saat ke loket</h2>
                    <ol class="mt-4 space-y-3">
                        @foreach ($module['steps'] as $idx => $step)
                            <li class="flex items-start gap-3.5 rounded-2xl border border-[#D8DDE0] bg-white p-4">
                                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#00703C] text-xs font-extrabold text-white">
                                    {{ $idx + 1 }}
                                </span>
                                <p class="text-sm leading-relaxed text-[#0B0C0C] sm:text-base">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>

                {{-- 3. Checklist Persiapan --}}
                <section id="checklist-berkas">
                    <h2 class="text-xl font-extrabold text-[#0B0C0C]">Checklist persiapan berkas</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($module['checklist'] as $item)
                            <li class="flex items-start gap-3 rounded-xl border border-[#D8DDE0] bg-white px-4 py-3 text-sm text-[#0B0C0C] sm:text-base">
                                <i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 4. Kesalahan Umum --}}
                <section id="kesalahan-umum">
                    <h2 class="text-xl font-extrabold text-[#0B0C0C]">Kesalahan umum yang sering membuat warga bolak-balik</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($module['common_mistakes'] as $mistake)
                            <li class="flex items-start gap-3 rounded-xl border border-[#B45309]/25 bg-[#FEF3C7]/45 px-4 py-3 text-sm text-[#0B0C0C] sm:text-base">
                                <i data-lucide="alert-triangle" class="mt-1 h-4 w-4 shrink-0 text-[#B45309]" aria-hidden="true"></i>
                                <span>{{ $mistake }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 5. Tips Keamanan & Anti-Pungli --}}
                <section id="tips-keamanan">
                    <h2 class="text-xl font-extrabold text-[#0B0C0C]">Tips keamanan, privasi &amp; hak warga</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($module['security_tips'] as $tip)
                            <li class="flex items-start gap-3 rounded-xl border border-[#00703C]/25 bg-[#E6F4EC]/55 px-4 py-3 text-sm text-[#0B0C0C] sm:text-base">
                                <i data-lucide="shield-check" class="mt-1 h-4 w-4 shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- 6. Sumber Resmi & Catatan Verifikasi --}}
                <section id="sumber-resmi" class="rounded-2xl border border-[#D8DDE0] bg-[#F3F2F1] p-5 sm:p-6">
                    <h2 class="text-lg font-extrabold text-[#0B0C0C]">Sumber rujukan &amp; cakupan verifikasi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#505A5F]">
                        {{ $module['governance_note'] }}
                    </p>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($module['sources'] as $src)
                            <li class="rounded-xl border border-[#D8DDE0] bg-white p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1D70B8] hover:text-[#003078]">
                                        <span>{{ $src['title'] }}</span>
                                        <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                    <span class="rounded-md bg-[#E6F4EC] px-2 py-0.5 text-[11px] font-bold text-[#005A30]">
                                        {{ $src['status'] }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-[#505A5F]">{{ $src['scope'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </article>

            {{-- Sticky Table of Contents & Quick Help --}}
            <aside class="space-y-5 lg:col-span-4">
                <div class="sticky top-24 space-y-5">
                    <div class="rounded-2xl border border-[#D8DDE0] bg-[#F3F2F1] p-5">
                        <p class="text-xs font-extrabold tracking-[0.06em] text-[#505A5F] uppercase">Daftar Isi Modul</p>
                        <ul class="mt-3 space-y-2 text-sm font-semibold text-[#505A5F]">
                            <li><a href="#kapan-diperlukan" class="block py-1 hover:text-[#00703C]">1. Kapan diperlukan</a></li>
                            <li><a href="#langkah-praktis" class="block py-1 hover:text-[#00703C]">2. Langkah praktis</a></li>
                            <li><a href="#checklist-berkas" class="block py-1 hover:text-[#00703C]">3. Checklist berkas</a></li>
                            <li><a href="#kesalahan-umum" class="block py-1 hover:text-[#00703C]">4. Kesalahan umum</a></li>
                            <li><a href="#tips-keamanan" class="block py-1 hover:text-[#00703C]">5. Keamanan &amp; hak warga</a></li>
                            <li><a href="#sumber-resmi" class="block py-1 hover:text-[#00703C]">6. Sumber &amp; verifikasi</a></li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-[#00703C]/25 bg-[#E6F4EC]/55 p-5">
                        <h2 class="text-sm font-extrabold text-[#0B0C0C]">Butuh arahan sesuai kasus Anda?</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#505A5F]">
                            Gunakan Diagnosa Kasus untuk menyusun urutan dokumen lintas-instansi, atau tanyakan langsung ke CS/AI SAKPINTU.
                        </p>
                        <div class="mt-4 flex flex-col gap-2">
                            <a href="{{ route('diagnose') }}" class="btn-gov min-h-[44px] w-full px-4 py-2 text-xs">
                                Buka Diagnosa Kasus
                            </a>
                            <a href="{{ route('edukasi.index') }}#civic-quest" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#0B0C0C]/15 bg-white px-4 py-2 text-xs font-bold text-[#0B0C0C] hover:bg-[#F3F2F1]">
                                Latihan di Civic Quest
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Related Modules --}}
        @if (! empty($relatedModules))
            <section aria-labelledby="heading-related" class="mt-14 border-t border-black/[0.08] pt-10">
                <h2 id="heading-related" class="text-xl font-extrabold text-[#0B0C0C]">Materi terkait lainnya</h2>
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedModules as $rel)
                        <a href="{{ route('edukasi.show', ['slug' => $rel['slug']]) }}" class="edu-card group flex flex-col justify-between rounded-2xl border border-[#D8DDE0] bg-white p-5">
                            <div>
                                <p class="text-[11px] font-bold tracking-[0.04em] text-[#005A30] uppercase">{{ $rel['category_label'] }}</p>
                                <h3 class="mt-1.5 text-base font-extrabold text-[#0B0C0C] group-hover:text-[#00703C]">{{ $rel['title'] }}</h3>
                                <p class="mt-1.5 text-sm text-[#505A5F]">{{ $rel['summary'] }}</p>
                            </div>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#00703C]">
                                Pelajari ({{ $rel['read_time'] }})
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
