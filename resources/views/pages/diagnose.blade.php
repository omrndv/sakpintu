@extends('layouts.app')

@section('title', 'Diagnosa Kasus & Rantai Lintas-Instansi — SAKPINTU')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <p class="text-[12px] font-semibold tracking-[0.05em] text-[#1D4ED8] uppercase">Pilar 01 · Civic Intelligence Router</p>
            <h1 class="mt-1 text-[28px] font-extrabold tracking-[-0.025em] text-[#0F172A] sm:text-[34px]">
                Diagnosa Kasus & Urutan Lintas-Instansi
            </h1>
            <p class="mt-1.5 max-w-2xl text-[14.5px] text-slate-600">
                Ketik satu atau beberapa masalah dokumen sekaligus. Sistem otomatis menyusun urutan pengerjaan prasyarat agar Anda tidak ditolak di loket.
            </p>

            <form action="{{ route('diagnose') }}" method="GET" class="mt-5 max-w-3xl">
                <div class="flex flex-col gap-2 rounded-xl border border-slate-300 bg-white p-1.5 focus-within:border-[#1D4ED8] focus-within:ring-4 focus-within:ring-blue-50 sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-2.5 px-2.5">
                        <i data-lucide="search" class="h-4.5 w-4.5 shrink-0 text-slate-400"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Contoh: Dompet hilang di Semarang isinya KTP, SIM C, dan STNK..."
                            class="w-full border-0 bg-transparent py-2 text-[14.5px] text-[#0F172A] placeholder:text-slate-400 focus:outline-none"
                        >
                    </div>
                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#0F172A] px-5 py-2.5 text-[13.5px] font-semibold text-white transition-colors hover:bg-[#1D4ED8]"
                    >
                        Analisis Kasus
                    </button>
                </div>
            </form>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        @if ($result && $result['chain']->isNotEmpty())
            @php
                $chain = $result['chain'];
                $firstService = $chain->first();
            @endphp

            <!-- Context Alerts -->
            @if (! empty($result['alerts']))
                <div class="mb-6 space-y-3 animate-fade-up">
                    @foreach ($result['alerts'] as $alert)
                        @php
                            $style = match ($alert['type']) {
                                'pungli' => 'border-red-200 bg-red-50 text-red-950',
                                'rule' => 'border-amber-200 bg-amber-50 text-amber-950',
                                default => 'border-blue-200 bg-blue-50/70 text-slate-900',
                            };
                            $dot = match ($alert['type']) {
                                'pungli' => 'bg-red-600',
                                'rule' => 'bg-amber-600',
                                default => 'bg-[#1D4ED8]',
                            };
                        @endphp
                        <div class="flex items-start gap-3 rounded-xl border px-4 py-3.5 {{ $style }}">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $dot }}"></span>
                            <div>
                                <p class="text-[13.5px] font-bold">{{ $alert['title'] }}</p>
                                <p class="mt-0.5 text-[13px] opacity-90">{{ $alert['message'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Summary Action Strip (Seamless Context Carry-Over) -->
            <div class="mb-8 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center">
                <div class="flex flex-wrap items-center gap-6">
                    <div>
                        <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Rantai Urusan</p>
                        <p class="font-mono-num mt-0.5 text-[20px] font-bold text-[#0F172A]">
                            {{ $chain->count() }} Instansi / Tahap
                        </p>
                    </div>
                    <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                    <div>
                        <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Total Tarif Resmi Negara</p>
                        <p class="font-mono-num mt-0.5 text-[20px] font-bold {{ $result['total_official_fee'] === 0 ? 'text-emerald-700' : 'text-[#0F172A]' }}">
                            {{ $result['total_official_fee'] === 0 ? 'Rp 0 (Gratis)' : 'Rp ' . number_format($result['total_official_fee'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($result['suggested_letter'])
                        <a
                            href="{{ route('studio', ['template' => $result['suggested_letter'], 'layanan' => $firstService->slug]) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F172A] px-3.5 py-2 text-[13px] font-semibold text-white transition-colors hover:bg-[#1D4ED8]"
                        >
                            <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                            Buat Surat Resmi A4
                        </a>
                    @endif
                    <a
                        href="{{ route('inspector', ['layanan' => $firstService->slug]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50"
                    >
                        <i data-lucide="scan-eye" class="h-3.5 w-3.5"></i>
                        Cek Kualitas Berkas
                    </a>
                    <a
                        href="{{ route('radar', ['layanan' => $chain->last()->slug]) }}#kalkulator-pungli"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50/60 px-3.5 py-2 text-[13px] font-semibold text-red-700 transition-colors hover:bg-red-50"
                    >
                        <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                        Cek Pungli
                    </a>
                </div>
            </div>

            <!-- Multi-Case Dependency Chain -->
            <div class="space-y-6">
                @foreach ($chain as $index => $service)
                    <article
                        x-data="serviceChecklist('sakpintu_chk_{{ $service->slug }}', {{ count($service->requirements) }})"
                        class="rounded-xl border border-slate-200 bg-white overflow-hidden animate-fade-up"
                    >
                        <!-- Stage Header -->
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                            <div class="flex items-start gap-3.5">
                                <span class="font-mono-num mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#0F172A] text-[13px] font-bold text-white">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-[12px] font-medium text-slate-500">
                                        <span>Tahap {{ $index + 1 }}</span>
                                        <span class="text-slate-300">·</span>
                                        <span class="font-semibold text-slate-700">{{ $service->agency }}</span>
                                        <span class="text-slate-300">·</span>
                                        <span>SLA {{ $service->sla_estimate }}</span>
                                    </div>
                                    <h2 class="mt-0.5 text-[19px] font-bold tracking-[-0.015em] text-[#0F172A]">
                                        {{ $service->name }}
                                    </h2>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 self-end sm:self-center">
                                <div class="text-right">
                                    <span class="block text-[11px] font-semibold tracking-[0.04em] text-slate-400 uppercase">Tarif Resmi</span>
                                    <span class="font-mono-num text-[16px] font-bold {{ $service->official_fee === 0 ? 'text-emerald-700' : 'text-[#0F172A]' }}">
                                        {{ $service->formatted_fee }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Stage Body: 2-Column Asymmetric Split -->
                        <div class="grid grid-cols-1 divide-y divide-slate-200 lg:grid-cols-12 lg:divide-x lg:divide-y-0">
                            <!-- Left (7 cols): Interactive Requirements Checklist + Flow -->
                            <div class="p-5 sm:p-6 lg:col-span-7 space-y-6">
                                <!-- Requirements Checklist -->
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-[13px] font-bold tracking-[0.03em] text-[#0F172A] uppercase">
                                            Checklist Persyaratan Berkas
                                        </h3>
                                        <span class="font-mono-num text-[12px] font-semibold" :class="progress === 100 ? 'text-emerald-700' : 'text-slate-500'">
                                            <span x-text="checkedCount"></span> / {{ count($service->requirements) }} siap
                                        </span>
                                    </div>
                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full bg-[#1D4ED8] transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                                    </div>

                                    <ul class="mt-4 divide-y divide-slate-100">
                                        @foreach ($service->requirements as $reqIdx => $req)
                                            <li class="py-3 first:pt-0 last:pb-0">
                                                <label class="flex cursor-pointer items-start gap-3">
                                                    <input
                                                        type="checkbox"
                                                        :checked="isChecked({{ $reqIdx }})"
                                                        @change="toggle({{ $reqIdx }})"
                                                        class="mt-1 h-4 w-4 rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8]"
                                                    >
                                                    <div class="min-w-0 flex-1">
                                                        <p class="text-[14px] font-semibold transition-colors" :class="isChecked({{ $reqIdx }}) ? 'text-slate-400 line-through' : 'text-[#0F172A]'">
                                                            {{ $req['label'] }}
                                                        </p>
                                                        @if (! empty($req['detail']))
                                                            <p class="mt-0.5 text-[12.5px] leading-relaxed text-slate-500">
                                                                {{ $req['detail'] }}
                                                            </p>
                                                        @endif

                                                        <!-- Seamless Tool Deep Links -->
                                                        <div class="mt-2 flex flex-wrap gap-2">
                                                            @if (! empty($req['canGenerateLetter']))
                                                                <a
                                                                    href="{{ route('studio', ['template' => $req['canGenerateLetter'], 'layanan' => $service->slug]) }}"
                                                                    class="inline-flex items-center gap-1 rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-[11.5px] font-semibold text-[#1D4ED8] hover:bg-blue-100"
                                                                >
                                                                    <i data-lucide="file-text" class="h-3 w-3"></i>
                                                                    Buat surat ini di Studio A4
                                                                </a>
                                                            @endif
                                                            @if (! empty($req['needsPhotoCheck']))
                                                                <a
                                                                    href="{{ route('inspector', ['layanan' => $service->slug]) }}"
                                                                    class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11.5px] font-semibold text-slate-700 hover:bg-slate-100"
                                                                >
                                                                    <i data-lucide="scan-eye" class="h-3 w-3"></i>
                                                                    Cek & kompres foto berkas
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- Step-by-Step Loket Flow -->
                                <div class="border-t border-slate-200 pt-5">
                                    <h3 class="text-[13px] font-bold tracking-[0.03em] text-[#0F172A] uppercase">
                                        Alur Pengurusan di Loket / Portal
                                    </h3>
                                    <ol class="mt-3 space-y-2.5">
                                        @foreach ($service->steps as $stepIdx => $stepText)
                                            <li class="flex items-start gap-3 text-[13.5px] leading-relaxed text-slate-700">
                                                <span class="font-mono-num mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-600">
                                                    {{ $stepIdx + 1 }}
                                                </span>
                                                <span>{{ $stepText }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            </div>

                            <!-- Right (5 cols): Official Fee, Legal Basis, Portal & Anti-Pungli Shield -->
                            <aside class="bg-slate-50/40 p-5 sm:p-6 lg:col-span-5 space-y-5">
                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                    <p class="text-[11px] font-semibold tracking-[0.04em] text-slate-400 uppercase">Rincian Tarif & Dasar Hukum</p>
                                    <p class="mt-1 text-[13.5px] font-medium text-[#0F172A]">{{ $service->fee_note }}</p>
                                    <p class="font-mono-num mt-2 text-[12px] text-slate-500">
                                        Dasar: {{ $service->legal_basis }}
                                    </p>
                                    <p class="mt-1 text-[11.5px] text-slate-400">
                                        Terverifikasi: {{ $service->verified_at->translatedFormat('d F Y') }}
                                    </p>
                                </div>

                                <div class="rounded-lg border border-red-200/80 bg-red-50/50 p-4">
                                    <div class="flex items-center gap-2 text-[12px] font-bold text-red-800 uppercase tracking-[0.03em]">
                                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                                        Perlindungan Anti-Pungli
                                    </div>
                                    <p class="mt-1.5 text-[13px] leading-relaxed text-red-950/90">
                                        {{ $service->anti_pungli_tip }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <a
                                        href="{{ $service->official_portal_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex w-full items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-[#0F172A] transition-colors hover:border-[#1D4ED8] hover:text-[#1D4ED8]"
                                    >
                                        <span>Portal Resmi: {{ $service->official_portal_name }}</span>
                                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                    </a>
                                    <a
                                        href="{{ route('radar', ['layanan' => $service->slug]) }}#kalkulator-pungli"
                                        class="flex w-full items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-red-700"
                                    >
                                        <span>Diminta biaya di luar tarif resmi? Cek di sini</span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>
                            </aside>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif ($query !== '')
            <div class="rounded-xl border border-slate-200 bg-white p-8 text-center">
                <p class="text-[16px] font-bold text-[#0F172A]">Belum ditemukan kecocokan langsung untuk "{{ $query }}"</p>
                <p class="mt-1 text-[14px] text-slate-500">
                    Coba sebutkan jenis dokumennya seperti KTP, KK, SIM, STNK, Paspor, SKCK, Surat Pindah, atau NIB UMKM, atau pilih dari daftar layanan di bawah.
                </p>
            </div>
        @endif

        <!-- Quick Service Picker when idle or wanting to switch -->
        <div class="mt-10 border-t border-slate-200 pt-8">
            <h2 class="text-[15px] font-bold text-[#0F172A]">Atau pilih langsung dari layanan terverifikasi:</h2>
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $srv)
                    <a
                        href="{{ route('diagnose', ['layanan' => $srv->slug]) }}"
                        class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 text-[13.5px] font-medium text-[#0F172A] transition-colors hover:border-[#1D4ED8] hover:text-[#1D4ED8]"
                    >
                        <span class="truncate">{{ $srv->short_name }}</span>
                        <span class="font-mono-num shrink-0 text-[12px] {{ $srv->official_fee === 0 ? 'text-emerald-700' : 'text-slate-500' }}">
                            {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('serviceChecklist', (storageKey, total) => ({
            checked: [],
            init() {
                try {
                    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
                    if (Array.isArray(saved)) this.checked = saved;
                } catch {
                    this.checked = [];
                }
            },
            isChecked(idx) {
                return this.checked.includes(idx);
            },
            toggle(idx) {
                if (this.checked.includes(idx)) {
                    this.checked = this.checked.filter(i => i !== idx);
                } else {
                    this.checked.push(idx);
                }
                localStorage.setItem(storageKey, JSON.stringify(this.checked));
            },
            get checkedCount() {
                return this.checked.length;
            },
            get progress() {
                return total > 0 ? Math.round((this.checked.length / total) * 100) : 0;
            }
        }));
    });
</script>
@endpush
