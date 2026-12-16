@extends('layouts.warga')

@section('title', $module['title'] . ' - Pusat Edukasi SAKPINTU')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-5 p-4 sm:p-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[0.82rem] text-[#6B7280]">
            <a href="{{ route('portal.warga.edukasi') }}" class="inline-flex items-center gap-1.5 font-semibold text-[#0B5338] hover:underline">
                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                Kembali ke Pusat Edukasi
            </a>
            <span class="text-black/20">|</span>
            <span class="font-semibold text-[#111827] truncate">{{ $module['title'] }}</span>
        </nav>

        <!-- Main Article Card -->
        <article class="rounded-2xl border border-black/8 bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-[#EDF7F2] px-2.5 py-1 text-[0.72rem] font-bold text-[#0B5338]">
                    {{ $module['category_label'] }}
                </span>
                @if (! empty($module['official_fee']))
                    <span class="rounded-lg bg-[#F3F4F6] px-2.5 py-1 text-[0.72rem] font-semibold text-[#374151]">
                        Tarif Resmi: {{ $module['official_fee'] }}
                    </span>
                @endif
            </div>

            <h1 class="mt-3 text-[1.45rem] leading-tight font-bold tracking-[-0.02em] text-[#111827] sm:text-[1.75rem]">
                {{ $module['title'] }}
            </h1>
            <p class="mt-2 text-[0.92rem] leading-relaxed text-[#4B5563]">
                {{ $module['summary'] }}
            </p>

            @if (! empty($module['requirements']))
                <div class="mt-6 rounded-xl border border-black/8 bg-[#FAFBFA] p-4 sm:p-5">
                    <h2 class="text-[0.92rem] font-bold text-[#111827]">Berkas & Syarat Wajib</h2>
                    <ul class="mt-2.5 space-y-2 text-[0.84rem] text-[#374151]">
                        @foreach ($module['requirements'] as $req)
                            <li class="flex items-start gap-2">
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
                    <ol class="mt-3 space-y-2.5">
                        @foreach ($module['steps'] as $idx => $step)
                            <li class="flex items-start gap-3 text-[0.85rem] text-[#374151]">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.72rem] font-bold text-white">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="pt-0.5">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-black/8 pt-5">
                <a href="{{ route('portal.warga.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2.5 text-[0.82rem] font-bold text-white hover:bg-[#0E6245]">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Laporkan Pungli di Layanan Ini
                </a>
                <a href="{{ route('portal.warga.inspector') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-black/12 bg-white px-4 py-2.5 text-[0.82rem] font-semibold text-[#111827] hover:bg-[#F3F4F6]">
                    Cek Kelengkapan Berkas
                </a>
            </div>
        </article>

        <!-- Related Modules -->
        @if (! empty($relatedModules))
            <div>
                <h2 class="text-[0.95rem] font-bold text-[#111827]">Panduan Terkait</h2>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach ($relatedModules as $rel)
                        <a href="{{ route('portal.warga.edukasi.show', $rel['slug']) }}" class="rounded-2xl border border-black/8 bg-white p-4 transition-all hover:border-[#0B5338]/35 hover:shadow-sm">
                            <span class="text-[0.68rem] font-bold text-[#0B5338]">{{ $rel['category_label'] }}</span>
                            <p class="mt-1 text-[0.86rem] font-bold text-[#111827]">{{ $rel['title'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
