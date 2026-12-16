@extends('layouts.warga')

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
        class="mx-auto w-full max-w-6xl space-y-5 p-4 sm:p-6"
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
                            ? 'bg-[#0B5338] text-white border-[#0B5338]'
                            : 'bg-white text-[#374151] border-black/10 hover:bg-[#F3F4F6]'"
                        class="rounded-xl border px-3 py-1.5 text-[0.78rem] font-semibold transition-colors"
                    >
                        {{ $cat['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Module Grid -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($modules as $mod)
                <a
                    href="{{ route('portal.warga.edukasi.show', $mod['slug']) }}"
                    x-show="matches('{{ $mod['slug'] }}', '{{ $mod['category'] }}')"
                    class="group flex flex-col justify-between rounded-2xl border border-black/8 bg-white p-5 transition-all hover:border-[#0B5338]/35 hover:shadow-md"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg bg-[#EDF7F2] px-2.5 py-1 text-[0.7rem] font-bold text-[#0B5338]">
                                {{ $mod['category_label'] }}
                            </span>
                            @if (! empty($mod['official_fee']))
                                <span class="text-[0.72rem] font-semibold text-[#6B7280]">{{ $mod['official_fee'] }}</span>
                            @endif
                        </div>

                        <h2 class="mt-3 text-[0.98rem] leading-snug font-bold text-[#111827] group-hover:text-[#0B5338]">
                            {{ $mod['title'] }}
                        </h2>
                        <p class="mt-1.5 line-clamp-2 text-[0.8rem] leading-relaxed text-[#6B7280]">
                            {{ $mod['summary'] }}
                        </p>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-black/6 pt-3 text-[0.76rem] font-semibold text-[#0B5338]">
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
                class="mt-4 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8rem] font-bold text-white hover:bg-[#0E6245]"
            >
                Reset Filter
            </button>
        </div>
    </div>
@endsection
