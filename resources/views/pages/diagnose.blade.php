@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Diagnosa Urusan & Syarat Berkas - SAKPINTU')

@section('content')
    @php
        $isWargaPortal = request()->routeIs('portal.warga.*');
        $diagnoseAction = $isWargaPortal ? route('portal.warga.diagnose') : route('diagnose');
        $inspectorRouteName = $isWargaPortal ? 'portal.warga.inspector' : 'inspector';
        $studioRouteName = $isWargaPortal ? 'portal.warga.studio' : 'studio';
        $mapsRouteName = $isWargaPortal ? 'portal.warga.maps' : 'maps';
        $currentReturnTo = request()->getRequestUri();

        $chainPayload = ($result && $result['chain']->isNotEmpty())
            ? $result['chain']->map(function ($srv, $idx) {
                $reqs = collect($srv->requirements ?? [])->values()->map(function ($req, $rIdx) use ($srv) {
                    return [
                        'id' => $srv->slug.'::'.$rIdx,
                        'label' => $req['label'] ?? '',
                        'detail' => $req['detail'] ?? '',
                        'needsPhotoCheck' => ! empty($req['needsPhotoCheck']),
                    ];
                })->all();

                return [
                    'slug' => $srv->slug,
                    'order' => $idx + 1,
                    'short_name' => $srv->short_name,
                    'name' => $srv->name,
                    'agency' => $srv->agency,
                    'official_fee' => (int) $srv->official_fee,
                    'formatted_fee' => $srv->formatted_fee,
                    'fee_note' => $srv->fee_note,
                    'legal_basis' => $srv->legal_basis,
                    'official_portal_name' => $srv->official_portal_name,
                    'official_portal_url' => $srv->official_portal_url,
                    'verified_at' => $srv->verified_at?->translatedFormat('d M Y') ?? '-',
                    'has_support_cost' => str_contains(mb_strtolower($srv->fee_note ?? ''), 'belum termasuk')
                        || str_contains(mb_strtolower($srv->fee_note ?? ''), 'ditambah'),
                    'requirements' => $reqs,
                ];
            })->values()->all()
            : [];
    @endphp
    <!-- Editorial Top Search Header -->
    <section class="no-print border-b border-[#17191A]/[0.08] bg-[#F2F1EC]">
        <div class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12">
            @unless ($isWargaPortal)
                <p class="text-[0.8125rem] font-medium text-[#005A30]">Diagnosa lintas-instansi</p>
                <h1 class="mt-1.5 text-[1.75rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Diagnosa Urusan &amp; Lembar Siap ke Loket
                </h1>
            @endunless

            <form action="{{ $diagnoseAction }}" method="GET" class="{{ $isWargaPortal ? '' : 'mt-6' }} max-w-3xl">
                <input type="hidden" name="kota" value="{{ $city }}">
                <div class="flex flex-col gap-2 rounded-xl border border-[#17191A]/15 bg-white p-2 shadow-[0_2px_12px_rgba(23,25,26,0.04)] focus-within:border-[#00703C] sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-3 px-3" data-ai-guide="diagnose-search-input">
                        <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#6E767A]"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Misal: Dompet hilang, buat SIM, Paspor"
                            class="w-full appearance-none border-0 bg-transparent py-2 text-[16px] text-[#17191A] placeholder:text-[#6E767A] focus:outline-none focus:ring-0 sm:text-[0.9375rem]"
                        >
                    </div>
                    <button
                        type="submit"
                        data-ai-guide="diagnose-search-submit"
                        class="btn-gov min-h-[44px] shrink-0 px-5 py-2.5 text-[0.9375rem]"
                    >
                        Cari Syarat
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </form>

            <!-- Instant Quick Diagnosis Chips -->
            <div data-ai-guide="diagnose-quick-chips" class="mt-4 flex flex-wrap items-center gap-2">
                @foreach ([
                    'Dompet hilang' => 'dompet hilang',
                    'Buat SIM C' => 'Buat SIM C baru',
                    'Bikin Paspor' => 'Bikin Paspor baru',
                    'Buat SKCK' => 'Buat SKCK',
                    'NIB UMKM' => 'Daftar NIB UMKM gratis',
                ] as $label => $chipQuery)
                    <a
                        href="{{ route($isWargaPortal ? 'portal.warga.diagnose' : 'diagnose', ['q' => $chipQuery, 'kota' => $city]) }}"
                        class="rounded-lg border px-3.5 py-1.5 text-[0.8125rem] font-medium transition-colors {{ mb_strtolower($query) === mb_strtolower($chipQuery) ? 'border-[#00703C] bg-[#00703C] text-white' : 'border-[#17191A]/12 bg-white text-[#17191A] hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/60 hover:text-[#005A30]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div
        x-data="diagnoseWorkspace({
            city: @js($city),
            diagnoseUrl: @js($diagnoseAction),
            chain: @js($chainPayload),
        })"
        class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12"
    >
        @if ($result && $result['chain']->isNotEmpty())
            @php
                $chain = $result['chain'];
                $firstService = $chain->first();
                $activeSlugs = $chain->pluck('slug')->values()->all();
                $docToggleOptions = [
                    ['slug' => 'ktp-hilang', 'label' => 'KTP-el'],
                    ['slug' => 'sim-baru', 'label' => 'SIM C'],
                    ['slug' => 'stnk-hilang', 'label' => 'STNK'],
                    ['slug' => 'skck-baru', 'label' => 'SKCK'],
                    ['slug' => 'paspor-baru', 'label' => 'Paspor'],
                    ['slug' => 'nib-umkm', 'label' => 'NIB UMKM'],
                ];
            @endphp

            <!-- City & Document Correction Bar (Preserves shared checklist progress!) -->
            <div class="no-print mb-6 rounded-2xl border border-[#17191A]/[0.08] bg-white p-5 sm:p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-[0.8125rem] font-medium text-[#6E767A]">Dokumen terpilih</span>
                            <span class="rounded-md bg-[#F2F1EC] px-2 py-0.5 text-[0.6875rem] font-medium text-[#4F5659]">Bisa lebih dari 1</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach ($docToggleOptions as $opt)
                                @php $isSelected = in_array($opt['slug'], $activeSlugs, true); @endphp
                                <button
                                    type="button"
                                    @click="toggleDocumentSlug('{{ $opt['slug'] }}')"
                                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border px-3 py-1.5 text-[0.8125rem] font-medium transition-colors {{ $isSelected ? 'border-[#00703C]/30 bg-[#EAF4EE] text-[#005A30]' : 'border-[#17191A]/12 bg-[#FAFAF7] text-[#4F5659] hover:text-[#17191A]' }}"
                                >
                                    <span>{{ $isSelected ? '✓' : '+' }}</span>
                                    {{ $opt['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <span class="text-[0.8125rem] font-medium text-[#6E767A]">Wilayah:</span>
                        <div x-data="{ cityOpen: false }" @keydown.escape.window="cityOpen = false" class="relative">
                            <button
                                type="button"
                                @click="cityOpen = !cityOpen"
                                :aria-expanded="cityOpen.toString()"
                                aria-haspopup="listbox"
                                aria-label="Pilih wilayah"
                                class="inline-flex min-h-[38px] items-center justify-between gap-2.5 rounded-lg border border-[#17191A]/15 bg-[#FAFAF7] px-3 py-1.5 text-[0.8125rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 focus:border-[#00703C] focus:outline-none"
                            >
                                <span x-text="city"></span>
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 shrink-0 text-[#6E767A] transition-transform duration-150" :class="cityOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div
                                x-show="cityOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="cityOpen = false"
                                role="listbox"
                                class="absolute right-0 z-30 mt-2 w-40 overflow-hidden rounded-xl border border-[#17191A]/12 bg-white p-1.5 shadow-lg"
                            >
                                @foreach ($cities as $c)
                                    <button
                                        type="button"
                                        role="option"
                                        @click="city = @js($c); cityOpen = false; onCityChange()"
                                        :aria-selected="(city === @js($c)).toString()"
                                        :class="city === @js($c) ? 'bg-[#EAF4EE] text-[#005A30] font-medium' : 'text-[#17191A] hover:bg-[#F2F1EC]'"
                                        class="flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-left text-[0.8125rem] transition-colors"
                                    >
                                        <span>{{ $c }}</span>
                                        <i x-show="city === @js($c)" data-lucide="check" class="h-3.5 w-3.5 text-[#00703C]"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @if (! empty($result['ai_powered']) && ! empty($result['ai_summary']))
                    <div class="mt-3 flex items-start gap-2 rounded-xl border border-[#1D70B8]/30 bg-[#E8F1FA]/55 px-3 py-2 text-[0.78rem] text-[#111827]">
                        <i data-lucide="compass" class="mt-0.5 h-4 w-4 shrink-0 text-[#1D70B8]"></i>
                        <div>
                            <span class="font-bold text-[#1D70B8]">Triase Semantik Gemini AI:</span>
                            <span>{{ $result['ai_summary'] }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Denyut Loket Live: relevant field alerts for the diagnosed chain -->
            @php
                $chainCategories = $chain->pluck('category')->map(fn ($c) => mb_strtolower((string) $c))->all();
                $relevantOfficeTypes = [];
                foreach ($chainCategories as $cat) {
                    if (str_contains($cat, 'kependudukan')) {
                        $relevantOfficeTypes[] = 'dukcapil';
                    }
                    if (str_contains($cat, 'imigrasi')) {
                        $relevantOfficeTypes[] = 'imigrasi';
                    }
                    if (str_contains($cat, 'kepolisian')) {
                        $relevantOfficeTypes[] = 'satpas';
                        $relevantOfficeTypes[] = 'polsek';
                    }
                }
                $relevantLoketAlerts = collect($loketAlerts ?? [])
                    ->filter(fn ($a) => in_array($a['office_type'], $relevantOfficeTypes, true) && $a['status'] !== 'ada_calo')
                    ->values();
            @endphp
            @foreach ($relevantLoketAlerts as $loketAlert)
                <div class="no-print mb-4 rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5" data-ai-guide="diagnose-live-alert">
                    <p class="text-[0.75rem] font-bold tracking-[0.04em] text-red-800 uppercase">Peringatan lapangan live</p>
                    <p class="mt-1 text-[0.9375rem] font-semibold text-[#17191A]">
                        {{ $loketAlert['office_name'] }}: {{ $loketAlert['status_label'] }}
                        ({{ $loketAlert['active_reports'] }} laporan warga, {{ $loketAlert['last_updated'] }}).
                    </p>
                    @if ($loketAlert['alternative'])
                        <p class="mt-1 text-[0.8125rem] text-[#4F5659]">
                            Pertimbangkan dulu ke {{ $loketAlert['alternative']['name'] }}, perkiraan antre {{ $loketAlert['alternative']['estimated_wait_minutes'] }} menit.
                        </p>
                    @endif
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route($mapsRouteName) }}" class="btn-gov min-h-[44px] px-4 py-2 text-[0.8125rem]">Cek kondisi di peta</a>
                    </div>
                </div>
            @endforeach

            <!-- Titip Urus: shareable no-login packet for parents / family -->
            <div
                x-data="familyPacketForm({ storeUrl: @js(route('family.store')), serviceSlug: @js($firstService->slug), city: @js($city) })"
                class="no-print mb-6 rounded-2xl border border-[#17191A]/[0.08] bg-white p-5 sm:p-6"
                data-ai-guide="diagnose-family-packet"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[1.0625rem] font-semibold text-[#17191A]">Titip urus untuk orang tua atau keluarga</h2>
                        <p class="mt-1 text-[0.8125rem] leading-relaxed text-[#4F5659]">Buat tautan tanpa login berisi panduan besar dan suara Saka dalam bahasa pilihan. Kirim lewat WhatsApp.</p>
                    </div>
                    <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="min-h-[40px] shrink-0 rounded-lg border border-[#17191A]/15 bg-white px-3 text-[0.8125rem] font-semibold hover:bg-[#F2F1EC]" x-text="open ? 'Tutup' : 'Siapkan paket'"></button>
                </div>

                <form x-show="open" x-cloak @submit.prevent="submit()" class="mt-4 space-y-3">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-[0.8125rem] font-medium text-[#17191A]">
                            Sapaan penerima
                            <input type="text" x-model="recipient" maxlength="100" placeholder="Contoh: Ibu Siti" class="mt-1 min-h-[44px] w-full rounded-lg border border-[#17191A]/15 bg-white px-3 text-[16px] focus:border-[#00703C]">
                        </label>
                        <label class="block text-[0.8125rem] font-medium text-[#17191A]">
                            Nomor WhatsApp keluarga (opsional)
                            <input type="tel" x-model="phone" inputmode="numeric" maxlength="16" placeholder="628123456789" class="mt-1 min-h-[44px] w-full rounded-lg border border-[#17191A]/15 bg-white px-3 text-[16px] focus:border-[#00703C]">
                        </label>
                    </div>
                    <div>
                        <p class="text-[0.8125rem] font-medium text-[#17191A]">Bahasa suara Saka</p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <template x-for="opt in languages" :key="opt.code">
                                <button type="button" @click="language = opt.code" :aria-pressed="(language === opt.code).toString()" class="min-h-[40px] rounded-lg border px-3 text-[0.8125rem] font-semibold transition-colors" :class="language === opt.code ? 'border-[#00703C] bg-[#00703C] text-white' : 'border-[#17191A]/15 bg-white text-[#17191A] hover:bg-[#F2F1EC]'" x-text="opt.label"></button>
                            </template>
                        </div>
                    </div>
                    <label class="block text-[0.8125rem] font-medium text-[#17191A]">
                        Pesan singkat (opsional)
                        <input type="text" x-model="notes" maxlength="300" placeholder="Contoh: Masuk pintu utama lalu ambil nomor antrean" class="mt-1 min-h-[44px] w-full rounded-lg border border-[#17191A]/15 bg-white px-3 text-[16px] focus:border-[#00703C]">
                    </label>

                    <p x-show="error" x-cloak role="alert" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.8125rem] font-medium text-red-900" x-text="error"></p>

                    <button type="submit" :disabled="loading" class="btn-gov min-h-[44px] px-5 py-2.5 text-[0.9375rem] disabled:opacity-60">
                        <span x-text="loading ? 'Membuat paket...' : 'Buat tautan paket'"></span>
                    </button>
                </form>

                <div x-show="resultUrl" x-cloak class="mt-4 rounded-xl border border-[#00703C]/30 bg-[#EAF4EE] p-4" role="status" aria-live="polite">
                    <p class="text-[0.8125rem] font-semibold text-[#005A30]">Paket siap dikirim</p>
                    <p class="mt-1 break-all font-mono-num text-[0.8125rem] text-[#17191A]" x-text="resultUrl"></p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer" class="btn-gov min-h-[44px] px-4 py-2 text-[0.8125rem]">Kirim lewat WhatsApp</a>
                        <button type="button" @click="copyLink()" class="min-h-[44px] rounded-xl border border-[#17191A]/15 bg-white px-4 text-[0.8125rem] font-semibold hover:bg-[#F2F1EC]" x-text="copied ? 'Tautan tersalin' : 'Salin tautan'"></button>
                        <a :href="resultUrl" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-xl border border-[#17191A]/15 bg-white px-4 text-[0.8125rem] font-semibold hover:bg-[#F2F1EC]">Lihat tampilan orang tua</a>
                    </div>
                </div>
            </div>

            <!-- Compact Context Alert (Collapsible on Mobile) -->
            @if (! empty($result['alerts']))
                <div class="no-print mb-4 space-y-2 animate-fade-up">
                    @foreach ($result['alerts'] as $alertIdx => $alert)
                        @php
                            $style = match ($alert['type']) {
                                'pungli' => 'border-red-200 bg-red-50 text-red-950',
                                'rule' => 'border-amber-200 bg-amber-50 text-amber-950',
                                default => 'border-[#1D70B8]/60 bg-[#E8F1FA]/50 text-[#111827]',
                            };
                        @endphp
                        <div x-data="{ open: false }" class="rounded-xl border px-3.5 py-2.5 sm:px-4 sm:py-3 {{ $style }}">
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex w-full items-center justify-between gap-2 text-left"
                            >
                                <span class="flex items-center gap-2 text-[0.8125rem] font-bold">
                                    <i data-lucide="info" class="h-4 w-4 shrink-0"></i>
                                    {{ $alert['title'] }}
                                </span>
                                <span class="text-[0.72rem] font-semibold opacity-75 sm:hidden" x-text="open ? 'Tutup' : 'Detail'"></span>
                            </button>
                            <p class="mt-1 text-[0.8rem] leading-relaxed opacity-90 sm:block" :class="open ? 'block' : 'hidden sm:block'">
                                {{ $alert['message'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- 2-COLUMN MEJA PERSIAPAN WARGA (Left 8: Checklist Stages | Right 4: Sticky Lembar Siap ke Loket) -->
            <div class="no-print grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="space-y-6 lg:col-span-8">

            <!-- Quick Tools Bar (Action shortcuts for active checklist) -->
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#17191A]/[0.08] bg-white px-5 py-3.5">
                <p class="text-[0.8125rem] font-medium text-[#4F5659]">
                    Alat bantu dokumen &amp; lokasi
                </p>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($result['suggested_letter'])
                        <a
                            href="{{ route($studioRouteName, ['template' => $result['suggested_letter'], 'layanan' => $firstService->slug]) }}"
                            class="btn-gov px-3.5 py-2 text-[0.78rem]"
                        >
                            <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                            Buat Surat A4
                        </a>
                    @endif
                    <a
                        href="{{ route($mapsRouteName, ['q' => $query ?: $firstService->short_name]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-black/12 bg-white px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:border-[#111827]"
                    >
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                        Lihat di Peta
                    </a>
                    <a
                        href="{{ route($inspectorRouteName, ['layanan' => $firstService->slug, 'return_to' => $currentReturnTo]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-black/12 bg-white px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        <i data-lucide="scan-eye" class="h-3.5 w-3.5"></i>
                        Cek Berkas
                    </a>
                </div>
            </div>

            <!-- MUTUAL-EXCLUSIVE STAGE BUTTONS (Clean flex-wrap so all stages show without scrollbar!) -->
            @if ($chain->count() > 1)
                <div class="mb-4">
                    <p class="mb-2 text-[0.72rem] font-semibold tracking-[0.04em] text-[#6B7280] uppercase">Pilih Tahap Urutan:</p>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($chain as $index => $service)
                            <button
                                type="button"
                                @click="selectStage({{ $index }})"
                                :class="activeStage === {{ $index }} ? 'bg-[#111827] text-white border-[#111827] shadow-sm' : 'bg-white text-[#6B7280] border-black/12 hover:border-[#111827]/40 hover:text-[#111827]'"
                                class="inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-[0.78rem] font-semibold transition-all sm:px-3.5 sm:py-2.5 sm:text-[0.8125rem]"
                            >
                                <span
                                    :class="activeStage === {{ $index }} ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#111827]'"
                                    class="font-mono-num flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[0.7rem] font-bold"
                                >
                                    {{ $index + 1 }}
                                </span>
                                <span class="whitespace-nowrap">{{ $service->short_name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- ACTIVE STAGE CARD (Only the selected stage is visible!) -->
            @foreach ($chain as $index => $service)
                <article
                    x-show="activeStage === {{ $index }}"
                    x-transition.opacity.duration.150ms
                    class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white shadow-2xs"
                >
                    <!-- Stage Header -->
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-black/[0.06] bg-[#F3F2F1] px-4 py-4 sm:px-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 text-[0.72rem] font-medium text-[#6B7280]">
                                <span class="rounded-md bg-[#111827] px-2 py-0.5 font-bold text-white">Tahap {{ $index + 1 }}</span>
                                <span class="font-semibold text-[#111827]">{{ $service->agency }}</span>
                                <span class="text-black/20">·</span>
                                <span>SLA {{ $service->sla_estimate }}</span>
                            </div>
                            <h2 class="mt-1.5 text-[1.125rem] font-bold tracking-[-0.015em] text-[#111827] sm:text-[1.25rem]">
                                {{ $service->name }}
                            </h2>
                        </div>

                        <span class="font-mono-num shrink-0 rounded-full px-3 py-1 text-[0.8rem] font-bold {{ $service->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#111827]' }}">
                            {{ $service->formatted_fee }}
                        </span>
                    </div>

                    <!-- MUTUAL-EXCLUSIVE INFO BUTTONS (Click one -> replaces previous info!) -->
                    <div class="border-b border-black/[0.06] bg-white px-4 py-3 sm:px-6">
                        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                            <button
                                type="button"
                                @click="activePanel = 'syarat'"
                                :class="activePanel === 'syarat' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="list-checks" class="h-3.5 w-3.5"></i>
                                Syarat Berkas
                                <span class="font-mono-num text-[0.7rem] opacity-80" x-text="'(' + stageCheckedCount('{{ $service->slug }}') + '/{{ count($service->requirements) }})'"></span>
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'langkah'"
                                :class="activePanel === 'langkah' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="compass" class="h-3.5 w-3.5"></i>
                                Langkah Loket
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'tarif'"
                                :class="activePanel === 'tarif' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="scale" class="h-3.5 w-3.5"></i>
                                Tarif & Hukum
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'pungli'"
                                :class="activePanel === 'pungli' ? 'bg-red-600 text-white border-red-600 font-bold' : 'bg-red-50/70 text-red-700 border-red-200 font-medium hover:bg-red-50'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                Anti-Pungli
                            </button>
                        </div>
                    </div>

                    <!-- PANEL 1: SYARAT BERKAS (Compact Checklist + Dropdown Detail + "Lihat Contoh" Photo Preview) -->
                    <div x-show="activePanel === 'syarat'" x-transition.opacity.duration.150ms class="p-4 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[0.8rem] font-semibold text-[#111827]">Centang berkas yang sudah Anda siapkan:</p>
                            <span class="font-mono-num shrink-0 whitespace-nowrap text-[0.75rem] font-bold" :class="stageProgress('{{ $service->slug }}') === 100 ? 'text-emerald-700' : 'text-[#6B7280]'" x-text="stageProgress('{{ $service->slug }}') + '% siap'"></span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]">
                            <div class="h-full rounded-full bg-[#111827] transition-all duration-300" :style="'width: ' + stageProgress('{{ $service->slug }}') + '%'"></div>
                        </div>

                        <ul class="mt-4 divide-y divide-black/[0.06]">
                            @foreach ($service->requirements as $reqIdx => $req)
                                @php $stableReqId = $service->slug.'::'.$reqIdx; @endphp
                                <li x-data="{ showDetail: false }" class="py-3 first:pt-0 last:pb-0">
                                    <div class="flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            :checked="isItemChecked('{{ $stableReqId }}')"
                                            @change="toggleItem('{{ $stableReqId }}')"
                                            class="mt-0.5 h-5 w-5 shrink-0 cursor-pointer rounded border-black/25 text-[#00703C] focus:ring-[#00703C]"
                                        >
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-start justify-between gap-2">
                                                <button
                                                    type="button"
                                                    @click="toggleItem('{{ $stableReqId }}')"
                                                    class="text-left text-[0.875rem] font-semibold transition-colors"
                                                    :class="isItemChecked('{{ $stableReqId }}') ? 'text-[#94A3B8] line-through' : 'text-[#111827]'"
                                                >
                                                    {{ $req['label'] }}
                                                </button>
                                                <template x-if="itemInspection('{{ $stableReqId }}')">
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[0.68rem] font-bold"
                                                        :class="itemInspection('{{ $stableReqId }}').ready ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-amber-100 text-amber-900'"
                                                        x-text="itemInspection('{{ $stableReqId }}').statusLabel"
                                                    ></span>
                                                </template>
                                            </div>

                                            <!-- Action Pills Row: Unified Ink/Lime styling -->
                                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="openDocPreview(@js($req['label']), @js($req['detail'] ?? ''))"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-black/15 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30]"
                                                >
                                                    <i data-lucide="eye" class="h-3 w-3"></i>
                                                    Contoh
                                                </button>

                                                @if (! empty($req['detail']))
                                                    <button
                                                        type="button"
                                                        @click="showDetail = !showDetail"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-black/10 bg-white px-2.5 py-1 text-[0.72rem] font-medium text-[#6B7280] hover:text-[#111827]"
                                                    >
                                                        <span x-text="showDetail ? 'Tutup' : 'Rincian'"></span>
                                                        <i data-lucide="chevron-down" class="h-3 w-3 transition-transform" :class="showDetail ? 'rotate-180' : ''"></i>
                                                    </button>
                                                @endif

                                                @if (! empty($req['canGenerateLetter']))
                                                    <a
                                                        href="{{ route($studioRouteName, ['template' => $req['canGenerateLetter'], 'layanan' => $service->slug]) }}"
                                                        class="inline-flex items-center gap-1 rounded-lg bg-[#00703C] px-2.5 py-1 text-[0.72rem] font-bold text-white hover:bg-[#005A30]"
                                                    >
                                                        <i data-lucide="file-text" class="h-3 w-3"></i>
                                                        Buat Surat
                                                    </a>
                                                @endif

                                                @if (! empty($req['needsPhotoCheck']))
                                                    <a
                                                        href="{{ route($inspectorRouteName, ['layanan' => $service->slug, 'item' => $stableReqId, 'return_to' => $currentReturnTo]) }}"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-black/12 bg-white px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] hover:bg-gray-50"
                                                    >
                                                        <i data-lucide="scan-eye" class="h-3 w-3"></i>
                                                        <span x-text="itemInspection('{{ $stableReqId }}') ? 'Cek Ulang Foto' : 'Cek Foto'"></span>
                                                    </a>
                                                @endif
                                            </div>

                                            <!-- Collapsible Description Detail -->
                                            @if (! empty($req['detail']))
                                                <p
                                                    x-show="showDetail"
                                                    x-cloak
                                                    x-transition.opacity.duration.150ms
                                                    class="mt-2 rounded-lg bg-[#F3F2F1] px-3 py-2 text-[0.8rem] leading-relaxed text-[#6B7280]"
                                                >
                                                    {{ $req['detail'] }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- PANEL 2: LANGKAH LOKET (Collapsible Accordion Steps on Mobile) -->
                    <div x-show="activePanel === 'langkah'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6">
                        <p class="mb-3 text-[0.8rem] font-semibold text-[#6B7280]">Ketuk tiap langkah untuk melihat detailnya:</p>
                        <ol class="space-y-2.5">
                            @foreach ($service->steps as $stepIdx => $stepText)
                                @php
                                    $parts = preg_split('/[:.-]\s+/', $stepText, 2);
                                    $stepTitle = $parts[0] ?? $stepText;
                                    $stepBody = $parts[1] ?? null;
                                @endphp
                                <li x-data="{ expanded: {{ $stepIdx === 0 ? 'true' : 'false' }} }" class="rounded-xl border border-black/[0.08] bg-[#F3F2F1]">
                                    <button
                                        type="button"
                                        @click="expanded = !expanded"
                                        class="flex w-full items-center justify-between gap-3 px-3.5 py-3 text-left"
                                    >
                                        <span class="flex items-center gap-2.5">
                                            <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.7rem] font-bold text-white">
                                                {{ $stepIdx + 1 }}
                                            </span>
                                            <span class="text-[0.85rem] font-semibold text-[#111827]">
                                                {{ $stepBody ? $stepTitle : \Illuminate\Support\Str::limit($stepText, 64) }}
                                            </span>
                                        </span>
                                        <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#6B7280] transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-show="expanded" x-cloak class="border-t border-black/[0.06] bg-white px-4 py-3 text-[0.825rem] leading-relaxed text-[#6B7280] rounded-b-xl">
                                        {{ $stepText }}
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <div class="mt-4">
                            <a
                                href="{{ $service->official_portal_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full items-center justify-between rounded-xl border border-black/12 bg-white px-4 py-3 text-[0.825rem] font-semibold text-[#111827] hover:border-[#111827] sm:w-auto sm:gap-3"
                            >
                                <span>Buka Portal Resmi: {{ $service->official_portal_name }}</span>
                                <i data-lucide="external-link" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>

                    <!-- PANEL 3: TARIF & DASAR HUKUM -->
                    <div x-show="activePanel === 'tarif'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6 space-y-4">
                        <div class="rounded-xl border border-black/[0.08] bg-[#F3F2F1] p-4">
                            <p class="text-[0.7rem] font-semibold tracking-[0.06em] text-[#6B7280] uppercase">Tarif Resmi Negara</p>
                            <p class="font-mono-num mt-1 text-[1.5rem] font-bold {{ $service->official_fee === 0 ? 'text-emerald-700' : 'text-[#111827]' }}">
                                {{ $service->formatted_fee }}
                            </p>
                            <p class="mt-2 text-[0.85rem] leading-relaxed text-[#111827]">{{ $service->fee_note }}</p>
                            <p class="font-mono-num mt-2.5 text-[0.75rem] text-[#6B7280]">Dasar Hukum: {{ $service->legal_basis }}</p>
                            <p class="mt-1 text-[0.72rem] text-[#94A3B8]">Terverifikasi: {{ $service->verified_at->translatedFormat('d F Y') }}</p>
                        </div>

                        <a
                            href="{{ $service->official_portal_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-between rounded-xl border border-black/12 bg-white px-4 py-3 text-[0.825rem] font-semibold text-[#111827] hover:border-[#111827]"
                        >
                            <span>Portal Resmi: {{ $service->official_portal_name }}</span>
                            <i data-lucide="external-link" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <!-- PANEL 4: PERLINDUNGAN ANTI-PUNGLI -->
                    <div x-show="activePanel === 'pungli'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6 space-y-4">
                        <div class="rounded-xl border border-red-200 bg-red-50/70 p-4">
                            <div class="flex items-center gap-2 text-[0.78rem] font-bold text-red-800 uppercase">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                                Tips Anti-Pungli di Loket
                            </div>
                            <p class="mt-2 text-[0.85rem] leading-relaxed text-red-950">
                                {{ $service->anti_pungli_tip }}
                            </p>
                        </div>

                        <a
                            href="{{ route('radar', ['layanan' => $service->slug]) }}#kalkulator-pungli"
                            class="btn-gov w-full py-3 text-[0.85rem] sm:w-auto sm:px-5"
                        >
                            Diminta Biaya Tidak Wajar? Cek di Kalkulator Pungli
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <!-- Stage Navigation Footer (Compact, zero wrapping on 390px!) -->
                    @if ($chain->count() > 1)
                        <div class="flex items-center justify-between gap-2 border-t border-black/[0.06] bg-[#F3F2F1] px-4 py-3 sm:px-6">
                            <button
                                type="button"
                                @click="selectStage(Math.max(0, activeStage - 1))"
                                :disabled="activeStage === 0"
                                class="shrink-0 whitespace-nowrap rounded-lg border border-black/12 bg-white px-3 py-1.5 text-[0.76rem] font-semibold text-[#111827] disabled:opacity-40"
                            >
                                ← Sebelumnya
                            </button>
                            <span class="font-mono-num shrink-0 whitespace-nowrap text-[0.75rem] font-semibold text-[#6B7280]">{{ $index + 1 }} / {{ $chain->count() }}</span>
                            <button
                                type="button"
                                @click="selectStage(Math.min({{ $chain->count() - 1 }}, activeStage + 1))"
                                :disabled="activeStage === {{ $chain->count() - 1 }}"
                                class="shrink-0 whitespace-nowrap rounded-lg bg-[#111827] px-3 py-1.5 text-[0.76rem] font-semibold text-white disabled:opacity-40"
                            >
                                Berikutnya →
                            </button>
                        </div>
                    @endif
                </article>
            @endforeach

                    <!-- Quick Service Picker (Placed inside Left 8 cols to balance alongside Alur Lokasi!) -->
                    <div data-ai-guide="diagnose-verified-list" class="no-print border-t border-black/[0.06] pt-6">
                        <h2 class="text-[0.95rem] font-bold text-[#111827]">Pilih langsung layanan terverifikasi:</h2>
                        <div class="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            @foreach ($services as $srv)
                                <a
                                    href="{{ route($isWargaPortal ? 'portal.warga.diagnose' : 'diagnose', ['layanan' => $srv->slug, 'kota' => $city]) }}"
                                    class="flex items-center justify-between gap-3 rounded-xl border border-black/[0.08] bg-white px-4 py-3 text-[0.85rem] font-medium text-[#111827] transition-colors hover:border-[#00703C]"
                                >
                                    <span class="truncate">{{ $srv->short_name }}</span>
                                    <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.72rem] font-semibold {{ $srv->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#6B7280]' }}">
                                        {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div><!-- /Left 8 cols -->

                <!-- RIGHT 4 COLS: LEMBAR SIAP KE LOKET + ALUR LOKASI -->
                <aside class="lg:col-span-4 lg:pb-8">
                    <div class="rounded-2xl border-t-4 border-[#00703C] border-x border-b border-x-black/[0.08] border-b-black/[0.08] bg-[#F3F2F1] p-4 shadow-2xs sm:p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[0.68rem] font-bold tracking-[0.06em] text-[#005A30] uppercase">Ringkasan Persiapan</p>
                                <h2 class="mt-0.5 text-[1.2rem] font-bold tracking-[-0.02em] text-[#111827]">Lembar Siap ke Loket</h2>
                            </div>
                            <span class="rounded-md bg-white px-2 py-0.5 text-[0.7rem] font-bold text-[#111827] border border-black/10" x-text="city"></span>
                        </div>

                        <!-- Unified Urutan Tahap & Total Tarif Resmi -->
                        <div class="mt-3.5 grid grid-cols-2 gap-2.5">
                            <div class="rounded-xl border border-black/[0.06] bg-white px-3 py-2.5">
                                <p class="text-[0.6875rem] text-[#6B7280]">Urutan</p>
                                <p class="font-mono-num mt-0.5 text-[1rem] font-bold text-[#111827]">{{ $chain->count() }} Tahap</p>
                            </div>
                            <div class="rounded-xl border border-black/[0.06] bg-white px-3 py-2.5">
                                <p class="text-[0.6875rem] text-[#6B7280]">Total Tarif Resmi</p>
                                <p class="font-mono-num mt-0.5 text-[1rem] font-bold {{ $result['total_official_fee'] === 0 ? 'text-[#005A30]' : 'text-[#111827]' }}">
                                    {{ $result['total_official_fee'] === 0 ? 'Rp 0 (Gratis)' : 'Rp ' . number_format($result['total_official_fee'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <p aria-live="polite" class="mt-3.5 text-[0.84rem] font-semibold text-[#111827]" x-text="`${totalChecked()} dari ${totalItems()} persiapan ditandai siap`"></p>
                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white border border-black/10">
                            <div class="h-full rounded-full bg-[#00703C] transition-all duration-300" :style="`width: ${overallProgress()}%`"></div>
                        </div>

                        <p class="mt-3 min-h-[2.2rem] text-[0.8rem] leading-relaxed text-[#505A5F]" x-text="nextHint()"></p>

                        <!-- Unified Route Order (Tempat Dikunjungi) & Verified Fee Breakdown -->
                        <div class="mt-3.5 rounded-xl border border-black/[0.08] bg-white p-3.5 space-y-2.5">
                            <p class="text-[0.68rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Rute Tempat &amp; Rincian Tarif</p>
                            <ol class="relative space-y-2.5">
                                @foreach ($chain as $srvIdx => $srv)
                                    <li class="relative">
                                        @if ($srvIdx < $chain->count() - 1)
                                            <span class="absolute top-6 left-[11px] h-[calc(100%-4px)] border-l border-dashed border-[#00703C]/35"></span>
                                        @endif
                                        <button
                                            type="button"
                                            @click="selectStage({{ $srvIdx }})"
                                            :class="activeStage === {{ $srvIdx }} ? 'bg-[#EAF4EE]/70 border-[#00703C]/30' : 'border-transparent hover:bg-[#FAFAF7]'"
                                            class="flex w-full items-start justify-between gap-2 rounded-lg border px-1.5 py-1 text-left transition-colors"
                                        >
                                            <span class="flex min-w-0 items-start gap-2.5">
                                                <span
                                                    :class="activeStage === {{ $srvIdx }} ? 'bg-[#00703C] text-white' : 'bg-[#F2F1EC] text-[#111827]'"
                                                    class="font-mono-num relative z-10 mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[0.6875rem] font-bold"
                                                >
                                                    {{ $srvIdx + 1 }}
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block truncate text-[0.78rem] font-semibold text-[#111827]">{{ $srv->short_name }}</span>
                                                    <span class="block truncate text-[0.7rem] text-[#6B7280]">{{ $srv->agency }}</span>
                                                </span>
                                            </span>
                                            <span class="font-mono-num mt-0.5 shrink-0 text-[0.75rem] font-bold {{ $srv->official_fee === 0 ? 'text-[#005A30]' : 'text-[#111827]' }}">
                                                {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}
                                            </span>
                                        </button>
                                    </li>
                                @endforeach
                            </ol>
                            @if ($chain->contains(fn ($s) => str_contains(mb_strtolower($s->fee_note ?? ''), 'belum termasuk') || str_contains(mb_strtolower($s->fee_note ?? ''), 'ditambah')))
                                <p class="border-t border-black/[0.06] pt-2 text-[0.7rem] leading-snug text-amber-900">
                                    Catatan: biaya pendukung non-PNBP (mis. tes kesehatan/psikologi klinik) belum ditetapkan seragam negara - konfirmasi tarif di loket.
                                </p>
                            @endif
                        </div>

                        <div class="mt-4 space-y-2">
                            <button
                                type="button"
                                @click="printLoketSheet()"
                                class="btn-gov w-full py-3 text-[0.86rem]"
                            >
                                <i data-lucide="printer" class="h-4 w-4"></i>
                                Cetak Lembar ke Loket
                            </button>

                            <button
                                type="button"
                                @click="resetProgress()"
                                class="w-full py-1.5 text-center text-[0.75rem] font-semibold text-[#505A5F] underline underline-offset-4 hover:text-red-700"
                            >
                                Hapus progres di perangkat
                            </button>
                        </div>

                        <p x-show="feedbackMessage" x-cloak role="status" class="mt-2 text-[0.74rem] font-medium text-[#005A30]" x-text="feedbackMessage"></p>
                    </div>

                    @if (! empty($locationJourney) && ! empty($locationJourney['steps']))
                        <!-- Alur Lokasi Urus Dokumen (Tampil langsung di bawah Ringkasan Persiapan) -->
                        <div class="mt-5 overflow-hidden rounded-2xl border border-[#0E6245]/20 bg-[#F7FCFA] shadow-2xs">
                            <div class="border-b border-[#0E6245]/12 bg-[#E8F5EF] p-4">
                                <span class="inline-flex items-center rounded-md bg-[#0B5338] px-2.5 py-0.5 text-[0.68rem] font-bold text-white">
                                    Alur {{ count($locationJourney['steps']) }} Tahap
                                </span>
                                <h3 class="mt-2 text-[0.95rem] font-bold leading-snug text-[#0F172A]">
                                    {{ $locationJourney['title'] }}
                                </h3>
                                <p class="mt-1 text-[0.75rem] leading-relaxed text-[#374151]">
                                    {{ $locationJourney['summary'] }}
                                </p>
                            </div>
                            <div class="divide-y divide-[#E2ECE7] bg-white">
                                @foreach ($locationJourney['steps'] as $st)
                                    <div class="p-4">
                                        <div class="flex items-start gap-2.5">
                                            <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.72rem] font-bold text-white">
                                                {{ $st['step'] }}
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[0.84rem] font-bold text-[#0F172A]">{{ $st['title'] }}</p>
                                                <p class="mt-0.5 text-[0.76rem] font-semibold text-[#0E6245]">{{ $st['office']['name'] }}</p>
                                                <p class="mt-0.5 text-[0.72rem] text-[#6B7280]">
                                                    {{ number_format((float) ($st['office']['distance_km'] ?? 0), 2, ',', '.') }} km · {{ $st['fee'] }}
                                                </p>
                                                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                                    <a
                                                        href="{{ route($mapsRouteName, ['q' => $st['office']['name']]) }}"
                                                        class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-[0.72rem] font-semibold text-[#111827] hover:bg-gray-50"
                                                    >
                                                        Lihat Detail
                                                    </a>
                                                    <a
                                                        href="https://www.google.com/maps/dir/?api=1&destination={{ $st['office']['lat'] }},{{ $st['office']['lng'] }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex items-center rounded-lg bg-[#0B5338] px-2.5 py-1.5 text-[0.72rem] font-semibold text-white hover:bg-[#0E6245]"
                                                    >
                                                        Rute ke Lokasi
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div><!-- /2-Column Meja Persiapan -->

            <!-- A4 PRINT-ONLY LEMBAR SIAP KE LOKET (Exact live state from screen!) -->
            <section id="loket-print-sheet" class="hidden print:block print-sheet space-y-4 text-black">
                <div class="border-b-2 border-black pb-3">
                    <div class="flex items-baseline justify-between">
                        <strong class="text-[16pt] font-extrabold tracking-tight">SAKPINTU - Lembar Siap ke Loket</strong>
                        <span class="text-[9pt]">Persiapan Pribadi Warga</span>
                    </div>
                    <p class="mt-1 text-[9.5pt]" x-text="`Wilayah: ${city} · Dicetak: ${printedAtWib()} · Progres: ${totalChecked()} dari ${totalItems()} siap`"></p>
                </div>

                <template x-for="stage in chain" :key="stage.slug">
                    <div class="border-b border-black/25 pb-3" style="break-inside: avoid;">
                        <div class="flex items-baseline justify-between gap-2">
                            <h3 class="text-[11.5pt] font-bold" x-text="`Tahap ${stage.order}: ${stage.name} (${stage.agency})`"></h3>
                            <span class="font-mono-num text-[10pt] font-bold" x-text="stage.formatted_fee"></span>
                        </div>
                        <p class="text-[8.5pt] text-black/75" x-text="`Dasar hukum: ${stage.legal_basis} · Terverifikasi: ${stage.verified_at}`"></p>
                        <ul class="mt-2 space-y-1 text-[9.5pt]">
                            <template x-for="req in stage.requirements" :key="req.id">
                                <li class="flex items-start gap-2">
                                    <span class="font-mono-num font-bold" x-text="isItemChecked(req.id) ? '[SIAP]' : '[BELUM]'"></span>
                                    <div>
                                        <span x-text="req.label"></span>
                                        <template x-if="itemInspection(req.id)">
                                            <span class="ml-1 text-[8.5pt]" x-text="`(${itemInspection(req.id).statusLabel})`"></span>
                                        </template>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <div class="pt-1 text-[8.5pt] leading-relaxed text-black/80">
                    <strong>Catatan Transparansi &amp; Cakupan:</strong>
                    Dokumen ini adalah lembar persiapan pribadi untuk dibawa ke loket, bukan surat terbitan resmi instansi pemerintah. Konfirmasikan syarat mutakhir dan tarif komponen pendukung (jika ada) pada portal resmi instansi terkait.
                </div>
            </section>
        @elseif ($query !== '')
            <div class="rounded-2xl border border-black/[0.08] bg-white p-6 text-center sm:p-8">
                <p class="text-[1rem] font-bold text-[#111827]">Belum ditemukan hasil untuk "{{ $query }}"</p>
                <p class="mt-1 text-[0.85rem] text-[#6B7280]">
                    Coba ketik nama dokumen seperti KTP, KK, SIM, STNK, Paspor, SKCK, atau pilih dari daftar di bawah.
                </p>
            </div>
        @endif

        @if (! ($result && $result['chain']->isNotEmpty()) && $query === '')
            <div class="no-print mb-6 flex flex-col justify-between gap-3 rounded-2xl border border-[#17191A]/[0.08] bg-white p-5 sm:flex-row sm:items-center">
                <div>
                    <p class="text-[0.95rem] font-semibold text-[#17191A]">Menyiapkan berkas untuk orang tua atau keluarga?</p>
                    <p class="mt-0.5 text-[0.8125rem] text-[#4F5659]">Pilih layanan di bawah untuk membuat tautan khusus Mode Lansia tanpa login, atau coba contohnya sekarang.</p>
                </div>
                <a href="{{ route('family.show', ['token' => 'demo-lansia-mpp']) }}" class="inline-flex min-h-[42px] shrink-0 items-center justify-center rounded-xl border border-[#00703C] bg-[#EAF4EE] px-4 py-2 text-[0.8125rem] font-semibold text-[#005A30] hover:bg-[#00703C] hover:text-white transition-colors">
                    Lihat Contoh Mode Lansia
                </a>
            </div>

            <!-- Quick Service Picker (Empty state only) -->
            <div data-ai-guide="diagnose-verified-list" class="no-print mt-2">
                <h2 class="text-[0.95rem] font-bold text-[#111827]">Pilih langsung layanan terverifikasi:</h2>
                <div class="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    @foreach ($services as $srv)
                        <a
                            href="{{ route($isWargaPortal ? 'portal.warga.diagnose' : 'diagnose', ['layanan' => $srv->slug, 'kota' => $city]) }}"
                            class="flex items-center justify-between gap-3 rounded-xl border border-black/[0.08] bg-white px-4 py-3 text-[0.85rem] font-medium text-[#111827] transition-colors hover:border-[#00703C]"
                        >
                            <span class="truncate">{{ $srv->short_name }}</span>
                            <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.72rem] font-semibold {{ $srv->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#6B7280]' }}">
                                {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- DOCUMENT EXAMPLE PREVIEW MODAL / BOTTOM-SHEET (For Everyday Citizens) -->
        <div
            x-show="previewOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="previewOpen = false"
            @wheel.self.prevent="previewOpen = false"
            @touchmove.self.prevent="previewOpen = false"
            @keydown.escape.window="previewOpen = false"
            class="fixed inset-0 z-[60] flex items-end justify-center bg-black/50 p-0 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div
                @click.outside="previewOpen = false"
                x-sheet-dismiss="previewOpen = false"
                data-sheet-scroll
                class="max-h-[90dvh] w-full max-w-md overscroll-contain overflow-y-auto rounded-t-3xl bg-white p-5 pb-7 shadow-2xl sm:rounded-2xl sm:p-6"
            >
                <div data-sheet-handle class="mx-auto mb-3 h-1.5 w-10 cursor-grab rounded-full bg-black/15 sm:hidden"></div>
                <!-- Header -->
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="inline-block rounded-md bg-[#E6F4EC] px-2 py-0.5 text-[0.68rem] font-bold text-[#005A30] uppercase">Contoh Bentuk Berkas</span>
                        <h3 class="mt-1.5 text-[1.05rem] font-bold text-[#111827]" x-text="previewDoc.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="previewOpen = false"
                        aria-label="Tutup pratinjau"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F2F1] text-[#111827] hover:bg-black/10"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <!-- Realistic Visual Document Illustration Card -->
                <div class="mt-4 overflow-hidden rounded-2xl border border-black/10 bg-[#F3F2F1] p-4">
                    <!-- ID Card style (KTP / SIM / NPWP) -->
                    <template x-if="previewDoc.visual === 'card'">
                        <div class="mx-auto max-w-[18rem] rounded-xl border border-sky-300 bg-gradient-to-br from-sky-100 via-sky-50 to-white p-3.5 shadow-sm">
                            <div class="border-b border-sky-200 pb-1.5 text-center">
                                <p class="text-[0.6rem] font-extrabold tracking-[0.08em] text-sky-900 uppercase" x-text="previewDoc.badge"></p>
                                <p class="text-[0.55rem] font-semibold text-sky-700">REPUBLIK INDONESIA</p>
                            </div>
                            <div class="mt-2.5 flex items-center gap-3">
                                <div class="flex-1 space-y-1.5">
                                    <div class="h-2.5 w-28 rounded bg-sky-900/20"></div>
                                    <div class="h-2 w-24 rounded bg-sky-900/15"></div>
                                    <div class="h-2 w-20 rounded bg-sky-900/15"></div>
                                    <div class="h-2 w-24 rounded bg-sky-900/15"></div>
                                </div>
                                <div class="flex h-16 w-12 shrink-0 flex-col items-center justify-end overflow-hidden rounded bg-red-600/85 pt-2">
                                    <div class="h-4 w-4 rounded-full bg-white/90"></div>
                                    <div class="mt-1 h-6 w-8 rounded-t-full bg-white/90"></div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Pasfoto style -->
                    <template x-if="previewDoc.visual === 'photo'">
                        <div class="mx-auto flex max-w-[14rem] items-center justify-center gap-4 py-2">
                            <div class="flex h-28 w-22 flex-col items-center justify-end overflow-hidden rounded-lg border-2 border-white bg-red-600 shadow-md">
                                <div class="h-7 w-7 rounded-full bg-amber-100"></div>
                                <div class="mt-1 h-11 w-14 rounded-t-2xl bg-slate-900"></div>
                            </div>
                            <div class="text-[0.72rem] text-[#6B7280] space-y-1">
                                <p class="font-bold text-[#111827]">Latar Polos</p>
                                <p>Baju rapi/berkerah</p>
                                <p>Wajah menghadap depan</p>
                                <p>Tidak pakai kacamata hitam</p>
                            </div>
                        </div>
                    </template>

                    <!-- Official Letter / A4 Document style (KK, Surat Kehilangan, SKCK, Surat Pernyataan) -->
                    <template x-if="previewDoc.visual === 'document'">
                        <div class="mx-auto max-w-[16rem] rounded-lg border border-black/15 bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between border-b-2 border-[#111827] pb-2">
                                <div class="h-5 w-5 rounded-full bg-[#E8F1FA] border border-[#111827]/30"></div>
                                <div class="flex-1 px-2 text-center">
                                    <p class="text-[0.58rem] font-extrabold tracking-[0.06em] text-[#111827] uppercase" x-text="previewDoc.badge"></p>
                                    <div class="mx-auto mt-1 h-1.5 w-24 rounded bg-black/15"></div>
                                </div>
                                <div class="h-5 w-5"></div>
                            </div>
                            <div class="mt-3 space-y-1.5">
                                <div class="h-2 w-full rounded bg-black/10"></div>
                                <div class="h-2 w-5/6 rounded bg-black/10"></div>
                                <div class="h-2 w-4/6 rounded bg-black/10"></div>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <span class="rounded bg-[#E6F4EC] px-1.5 py-0.5 text-[0.55rem] font-bold text-[#005A30]">STEMPEL / QR RESMI</span>
                                <div class="text-right">
                                    <div class="ml-auto h-4 w-12 rounded border-b border-black/30"></div>
                                    <p class="mt-0.5 text-[0.52rem] text-[#6B7280]">Tanda Tangan</p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Practical Citizen Tips -->
                <div class="mt-4 space-y-2">
                    <p class="text-[0.75rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Yang Perlu Diperhatikan:</p>
                    <ul class="space-y-1.5 text-[0.82rem] text-[#111827]">
                        <template x-for="tip in previewDoc.tips" :key="tip">
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#00703C]"></i>
                                <span x-text="tip"></span>
                            </li>
                        </template>
                    </ul>
                    <p x-show="previewDoc.detail" class="mt-2 rounded-xl bg-[#F3F2F1] px-3 py-2 text-[0.78rem] text-[#6B7280]" x-text="previewDoc.detail"></p>
                </div>

                <div class="mt-5 flex items-center gap-2">
                    <a href="{{ route($inspectorRouteName, ['return_to' => $currentReturnTo]) }}" class="btn-gov flex-1 py-2.5 text-[0.82rem]">
                        Cek Kualitas Foto Saya
                    </a>
                    <button
                        type="button"
                        @click="previewOpen = false"
                        class="rounded-lg border border-black/15 px-4 py-2.5 text-[0.82rem] font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        const LOKET_SHEET_KEY = 'sakpintu.loket_sheet.v1';

        Alpine.data('familyPacketForm', (cfg = {}) => ({
            open: false,
            loading: false,
            error: '',
            recipient: '',
            phone: '',
            notes: '',
            language: 'jv',
            resultUrl: '',
            whatsappUrl: '',
            copied: false,
            languages: [
                { code: 'jv', label: 'Jawa Krama' },
                { code: 'su', label: 'Sunda Halus' },
                { code: 'id', label: 'Indonesia' },
            ],

            async submit() {
                if (this.loading) return;
                this.loading = true;
                this.error = '';
                this.resultUrl = '';
                try {
                    const res = await fetch(cfg.storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                        body: JSON.stringify({
                            service_slug: cfg.serviceSlug,
                            city: cfg.city,
                            recipient_name: this.recipient,
                            family_phone: this.phone.replace(/[^0-9+]/g, ''),
                            language: this.language,
                            notes: this.notes,
                        }),
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstError = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        this.error = firstError || data?.message || 'Paket belum bisa dibuat. Coba lagi.';
                        return;
                    }
                    this.resultUrl = data.url;
                    this.whatsappUrl = data.whatsapp_url;
                } catch (e) {
                    this.error = 'Koneksi bermasalah. Paket belum dibuat.';
                } finally {
                    this.loading = false;
                }
            },

            async copyLink() {
                try {
                    await navigator.clipboard.writeText(this.resultUrl);
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2200);
                } catch (e) {
                    this.error = 'Salin otomatis tidak didukung. Tekan lama pada tautan untuk menyalin.';
                }
            },
        }));

        Alpine.data('diagnoseWorkspace', (cfg = {}) => ({
            city: cfg.city || 'Semarang',
            diagnoseUrl: cfg.diagnoseUrl || '/diagnosa',
            chain: Array.isArray(cfg.chain) ? cfg.chain : [],
            activeStage: 0,
            activePanel: 'syarat',
            checkedIds: [],
            inspectorResults: {},
            storageAvailable: true,
            feedbackMessage: '',
            previewOpen: false,
            previewDoc: {
                title: '',
                badge: 'DOKUMEN RESMI',
                visual: 'document',
                detail: '',
                tips: [],
            },

            init() {
                this.loadSheetState();
            },

            loadSheetState() {
                try {
                    const raw = localStorage.getItem(LOKET_SHEET_KEY);
                    if (!raw) return;
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed?.checkedIds)) {
                        this.checkedIds = parsed.checkedIds.filter((id) => typeof id === 'string');
                    }
                    if (parsed?.inspectorResults && typeof parsed.inspectorResults === 'object') {
                        this.inspectorResults = parsed.inspectorResults;
                        // Auto-sync passing inspector checks into checkedIds without overwriting manual checks
                        Object.entries(this.inspectorResults).forEach(([itemId, res]) => {
                            if (res?.ready && !this.checkedIds.includes(itemId)) {
                                this.checkedIds.push(itemId);
                            }
                        });
                    }
                } catch {
                    this.storageAvailable = false;
                    this.feedbackMessage = 'Penyimpanan perangkat dibatasi - Anda tetap bisa mencentang dan mencetak pada sesi ini.';
                }
            },

            persistSheetState() {
                try {
                    const existing = JSON.parse(localStorage.getItem(LOKET_SHEET_KEY) || '{}');
                    localStorage.setItem(LOKET_SHEET_KEY, JSON.stringify({
                        ...existing,
                        city: this.city,
                        checkedIds: this.checkedIds,
                        inspectorResults: this.inspectorResults,
                    }));
                } catch {
                    this.storageAvailable = false;
                    this.feedbackMessage = 'Penyimpanan perangkat tidak tersedia. Anda masih dapat mencetak lembar ini.';
                }
            },

            isItemChecked(itemId) {
                return this.checkedIds.includes(itemId);
            },

            toggleItem(itemId) {
                if (this.checkedIds.includes(itemId)) {
                    this.checkedIds = this.checkedIds.filter((id) => id !== itemId);
                } else {
                    this.checkedIds = [...this.checkedIds, itemId];
                }
                this.persistSheetState();
            },

            itemInspection(itemId) {
                return this.inspectorResults?.[itemId] || null;
            },

            stageCheckedCount(slug) {
                const st = this.chain.find((s) => s.slug === slug);
                if (!st) return 0;
                return st.requirements.filter((r) => this.checkedIds.includes(r.id)).length;
            },

            stageProgress(slug) {
                const st = this.chain.find((s) => s.slug === slug);
                if (!st || st.requirements.length === 0) return 0;
                return Math.round((this.stageCheckedCount(slug) / st.requirements.length) * 100);
            },

            allRequirements() {
                return this.chain.flatMap((s) => s.requirements || []);
            },

            totalItems() {
                return this.allRequirements().length;
            },

            totalChecked() {
                return this.allRequirements().filter((r) => this.checkedIds.includes(r.id)).length;
            },

            overallProgress() {
                const total = this.totalItems();
                return total > 0 ? Math.round((this.totalChecked() / total) * 100) : 0;
            },

            nextHint() {
                const remaining = this.allRequirements().filter((r) => !this.checkedIds.includes(r.id));
                if (this.totalItems() === 0) return 'Pilih layanan atau dokumen untuk memulai persiapan.';
                if (remaining.length === 0) return 'Semua persiapan pribadi sudah ditandai siap. Anda dapat mencetak lembar ini ke loket.';
                return `Berikutnya: ${remaining[0].label}.`;
            },

            toggleDocumentSlug(slug) {
                const current = this.chain.map((s) => s.slug);
                let next = current.includes(slug)
                    ? current.filter((s) => s !== slug)
                    : [...current, slug];
                if (next.length === 0) {
                    next = [slug];
                }
                this.persistSheetState();
                const params = new URLSearchParams({
                    dokumen: next.join(','),
                    kota: this.city,
                });
                window.location.href = `${this.diagnoseUrl}?${params.toString()}`;
            },

            onCityChange() {
                this.persistSheetState();
                const current = this.chain.map((s) => s.slug);
                if (current.length > 0) {
                    const params = new URLSearchParams({
                        dokumen: current.join(','),
                        kota: this.city,
                    });
                    window.location.href = `${this.diagnoseUrl}?${params.toString()}`;
                }
            },

            printLoketSheet() {
                window.print();
            },

            resetProgress() {
                if (!window.confirm('Hapus semua tanda siap dan hasil cek foto dari perangkat ini?')) return;
                this.checkedIds = [];
                this.inspectorResults = {};
                try {
                    localStorage.removeItem(LOKET_SHEET_KEY);
                } catch {}
                this.feedbackMessage = 'Progres persiapan di perangkat telah dihapus.';
            },

            printedAtWib() {
                try {
                    return new Intl.DateTimeFormat('id-ID', {
                        dateStyle: 'long',
                        timeStyle: 'short',
                        timeZone: 'Asia/Jakarta',
                    }).format(new Date()) + ' WIB';
                } catch {
                    return new Date().toLocaleDateString('id-ID');
                }
            },

            selectStage(index) {
                this.activeStage = index;
                this.activePanel = 'syarat';
            },

            openDocPreview(label, detail) {
                const lower = (label || '').toLowerCase();
                let visual = 'document';
                let badge = 'DOKUMEN RESMI A4';
                let tips = [
                    'Pastikan seluruh tulisan, nomor surat, dan tanda tangan/QR terbaca jelas.',
                    'Bawa dokumen asli sekaligus 1–2 lembar fotokopi rapi jika diminta di loket.',
                    'Jika perlu diunggah online, cek ketajaman & ukuran file dulu di menu Cek Berkas.',
                ];

                if (lower.includes('ktp') || lower.includes('sim') || lower.includes('stnk') || lower.includes('npwp')) {
                    visual = 'card';
                    badge = lower.includes('sim') ? 'SURAT IZIN MENGEMUDI' : (lower.includes('stnk') ? 'STNK KENDARAAN' : 'KARTU IDENTITAS (e-KTP)');
                    tips = [
                        'Foto dalam posisi mendatar, semua 4 sudut kartu harus terlihat utuh.',
                        'Hindari pantulan lampu/flash tepat di atas NIK atau foto wajah.',
                        'Pastikan kartu masih terbaca jelas dan tidak patah di bagian nomor identitas.',
                    ];
                } else if (lower.includes('pasfoto') || lower.includes('pas foto') || lower.includes('foto')) {
                    visual = 'photo';
                    badge = 'PASFOTO RESMI';
                    tips = [
                        'Gunakan pakaian rapi berkerah dengan latar belakang polos (merah/biru sesuai ketentuan).',
                        'Wajah menghadap lurus ke kamera, pencahayaan merata tanpa bayangan gelap.',
                        'Ukuran file digital ideal ≤ 200 KB (format JPG) agar tidak ditolak portal.',
                    ];
                } else if (lower.includes('kk') || lower.includes('keluarga')) {
                    visual = 'document';
                    badge = 'KARTU KELUARGA (KK)';
                    tips = [
                        'KK terbaru sudah memakai kertas HVS A4 dengan QR Code (tidak perlu legalisir).',
                        'Pastikan nama, NIK, dan alamat pada KK sama persis dengan dokumen lain.',
                        'Foto/scan dari atas secara tegak lurus agar tabel anggota keluarga tidak miring.',
                    ];
                } else if (lower.includes('kehilangan') || lower.includes('polsek') || lower.includes('skck')) {
                    visual = 'document';
                    badge = lower.includes('skck') ? 'SKCK KEPOLISIAN' : 'SURAT KETERANGAN KEHILANGAN';
                    tips = [
                        'Periksa kembali nomor dokumen yang hilang sebelum meninggalkan loket Polsek.',
                        'Pastikan ada cap basah atau tanda tangan petugas yang berwenang.',
                        'Simpan foto cadangannya di HP sebelum menyerahkan lembar asli di loket berikutnya.',
                    ];
                }

                this.previewDoc = { title: label, badge, visual, detail, tips };
                this.previewOpen = true;
            },
        }));
    });
</script>
@endpush
