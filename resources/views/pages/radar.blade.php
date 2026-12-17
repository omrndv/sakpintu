@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Radar Anti-Pungli & Cek Tarif Resmi - SAKPINTU')

@section('content')
    @php
        $sortedServiceStats = collect($serviceStats)
            ->sortByDesc(fn ($row) => $row['count'] > 0 ? 1 : 0)
            ->values();
    @endphp

    @if (request()->routeIs('portal.warga.*'))
        <div
            x-data="{
                activeTab: '{{ session('report_success') ? 'indeks' : ((session('suggestion_success') || $errors->any()) ? 'lapor' : 'kalkulator') }}',
                showAllReports: false,
                init() {
                    if (window.location.hash === '#usulan-aturan') this.activeTab = 'lapor';
                    if (window.location.hash === '#kalkulator-pungli') this.activeTab = 'kalkulator';
                }
            }"
            class="mx-auto w-full max-w-[1280px] space-y-6 px-4 pt-6 pb-24 sm:px-6 lg:px-8"
        >
            <header class="space-y-1">
                <h1 class="text-[1.45rem] leading-tight font-bold tracking-[-0.025em] text-[#111827] sm:text-[1.65rem]">
                    Radar Anti-Pungli &amp; Cek Tarif Resmi
                </h1>
                <p class="text-[0.86rem] text-[#6B7280]">
                    Transparansi tarif layanan publik—hitung selisih pungutan, pantau indeks daerah, dan lapor anonim.
                </p>
            </header>
    @else
        <section class="border-b border-[#17191A]/[0.08] bg-[#F2F1EC]">
            <div class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12">
                <p class="text-[0.8125rem] font-medium text-[#005A30]">Transparansi tarif layanan</p>
                <h1 class="mt-1.5 text-[1.75rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Radar Anti-Pungli &amp; Cek Tarif Resmi
                </h1>
            </div>
        </section>

        <div
            x-data="{
                activeTab: '{{ session('report_success') ? 'indeks' : ((session('suggestion_success') || $errors->any()) ? 'lapor' : 'kalkulator') }}',
                showAllReports: false,
                init() {
                    if (window.location.hash === '#usulan-aturan') this.activeTab = 'lapor';
                    if (window.location.hash === '#kalkulator-pungli') this.activeTab = 'kalkulator';
                }
            }"
            class="mx-auto max-w-7xl space-y-8 px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12"
        >
    @endif
        <!-- Flash Messages -->
        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[0.85rem] font-medium text-red-800">
                {{ $errors->first() }}
            </div>
        @endif
        @if (session('report_success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.85rem] font-medium text-emerald-900">
                {{ session('report_success') }}
            </div>
        @endif
        @if (session('suggestion_success'))
            <div class="rounded-2xl border border-[#1D70B8] bg-[#E8F1FA]/55 px-4 py-3 text-[0.85rem] font-medium text-[#111827]">
                {{ session('suggestion_success') }}
            </div>
        @endif

        <!-- Clean 3-Tab Switcher (Consistent btn-gov active state, zero 2-line wrap on 390px) -->
        <div data-ai-guide="radar-tabs" class="grid grid-cols-3 gap-1.5 rounded-2xl bg-[#F3F2F1] p-1.5 sm:inline-grid sm:w-auto">
            <button
                type="button"
                @click="activeTab = 'kalkulator'"
                :class="activeTab === 'kalkulator' ? 'btn-gov shadow-xs font-bold' : 'text-[#6B7280] hover:text-[#111827] font-medium'"
                class="whitespace-nowrap rounded-xl px-2.5 py-2.5 text-[0.76rem] transition-all sm:px-5 sm:text-[0.85rem]"
            >
                Cek Pungli
            </button>
            <button
                type="button"
                @click="activeTab = 'indeks'"
                :class="activeTab === 'indeks' ? 'btn-gov shadow-xs font-bold' : 'text-[#6B7280] hover:text-[#111827] font-medium'"
                class="whitespace-nowrap rounded-xl px-2.5 py-2.5 text-[0.76rem] transition-all sm:px-5 sm:text-[0.85rem]"
            >
                <span class="sm:hidden">Skor</span>
                <span class="hidden sm:inline">Skor & Laporan</span>
            </button>
            <button
                type="button"
                @click="activeTab = 'lapor'"
                :class="activeTab === 'lapor' ? 'btn-gov shadow-xs font-bold' : 'text-[#6B7280] hover:text-[#111827] font-medium'"
                class="whitespace-nowrap rounded-xl px-2.5 py-2.5 text-[0.76rem] transition-all sm:px-5 sm:text-[0.85rem]"
            >
                <span class="sm:hidden">Lapor</span>
                <span class="hidden sm:inline">Kirim Data Radar</span>
            </button>
        </div>

        <!-- TAB 1: KALKULATOR CEK PUNGLI & DRAFT SP4N-LAPOR! -->
        <section
            id="kalkulator-pungli"
            x-show="activeTab === 'kalkulator'"
            x-transition.opacity.duration.150ms
            x-data="pungliCalculator(@js($services->map(fn ($s) => [
                'id' => $s->id,
                'slug' => $s->slug,
                'name' => $s->name,
                'short_name' => $s->short_name,
                'agency' => $s->agency,
                'official_fee' => $s->official_fee,
                'legal_basis' => $s->legal_basis,
                'fee_note' => $s->fee_note,
            ])->values()), '{{ $selectedSlug }}')"
            class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white shadow-2xs"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#17191A]/[0.08] bg-[#F2F1EC]/70 px-6 py-5 sm:px-8">
                <div>
                    <h2 class="text-[1.0625rem] font-semibold text-[#17191A]">Kalkulator Cek Pungli</h2>
                    <p class="mt-0.5 text-[0.8125rem] text-[#4F5659]">Masukkan nominal yang diminta di loket untuk cek selisihnya terhadap tarif resmi.</p>
                </div>
                <button
                    type="button"
                    @click="simulatePungli()"
                    class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-[0.8125rem] font-medium text-red-700 transition-colors hover:bg-red-100"
                >
                    Coba Simulasi Pungli
                </button>
            </div>

            <div data-ai-guide="radar-calculator-form" class="grid grid-cols-1 divide-y divide-[#17191A]/[0.08] lg:grid-cols-12 lg:divide-x lg:divide-y-0">
                <!-- Left (5 cols): Inputs -->
                <div class="space-y-5 p-6 sm:p-8 lg:col-span-5">
                    <div>
                        <label class="block text-[0.8125rem] font-medium text-[#17191A]">Jenis layanan publik</label>
                        <select x-model="selectedSlug" class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#17191A]/15 bg-white px-3.5 py-2.5 text-[0.875rem] text-[#17191A] transition-colors focus:border-[#00703C] focus:outline-none">
                            <template x-for="srv in services" :key="srv.slug">
                                <option :value="srv.slug" x-text="srv.short_name + ' - ' + srv.agency"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[0.78rem] font-semibold text-[#111827]">Nominal yang Diminta di Loket (Rp)</label>
                        <input
                            type="number"
                            min="0"
                            step="5000"
                            x-model.number="amountAsked"
                            placeholder="Contoh: 150000"
                            class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2.5 text-[1rem] font-semibold focus:border-[#111827] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-[0.78rem] font-semibold text-[#111827]">Lokasi Kantor / Kota (opsional)</label>
                        <input
                            type="text"
                            x-model="location"
                            placeholder="Contoh: Loket Kecamatan / Kota Semarang"
                            class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none"
                        >
                    </div>

                    <div class="rounded-xl bg-[#F3F2F1] p-3.5 text-[0.78rem] text-[#6B7280]">
                        <p class="font-semibold text-[#111827]" x-text="currentService()?.name"></p>
                        <p class="mt-1" x-text="currentService()?.fee_note"></p>
                        <p class="font-mono-num mt-1.5 text-[0.72rem] font-medium text-[#4F5659]" x-text="'Dasar: ' + currentService()?.legal_basis"></p>
                    </div>
                </div>

                <!-- Right (7 cols): Instant Verdict & SP4N-LAPOR! Draft -->
                <div class="space-y-5 p-6 sm:p-8 lg:col-span-7">
                    <div class="grid grid-cols-3 gap-3 sm:gap-4">
                        <div class="rounded-xl border border-[#17191A]/[0.06] bg-[#FAFAF7] p-4">
                            <p class="text-[0.75rem] text-[#6E767A]">Tarif resmi</p>
                            <p class="font-mono-num mt-1.5 text-[1rem] font-semibold text-[#005A30] sm:text-[1.25rem]" x-text="formatRp(currentService()?.official_fee || 0)"></p>
                        </div>
                        <div class="rounded-xl border border-[#17191A]/[0.06] bg-[#FAFAF7] p-4">
                            <p class="text-[0.75rem] text-[#6E767A]">Diminta</p>
                            <p class="font-mono-num mt-1.5 text-[1rem] font-semibold text-[#17191A] sm:text-[1.25rem]" x-text="formatRp(amountAsked || 0)"></p>
                        </div>
                        <div
                            :class="delta() > 0 ? 'border-red-200 bg-red-50' : 'border-[#00703C]/20 bg-[#EAF4EE]'"
                            class="rounded-xl border p-4"
                        >
                            <p class="text-[0.75rem]" :class="delta() > 0 ? 'text-red-700' : 'text-[#005A30]'">
                                <span x-text="delta() > 0 ? 'Selisih pungli' : 'Status'"></span>
                            </p>
                            <p class="font-mono-num mt-1.5 text-[1rem] font-semibold sm:text-[1.25rem]" :class="delta() > 0 ? 'text-red-700' : 'text-[#005A30]'" x-text="delta() > 0 ? '+' + formatRp(delta()) : 'Resmi'"></p>
                        </div>
                    </div>

                    <div
                        x-show="delta() === 0"
                        class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 text-[0.85rem] text-emerald-950"
                    >
                        <p class="font-bold">Tidak terindikasi pungutan liar.</p>
                        <p class="mt-1 text-emerald-900/90">Nominal sesuai tarif resmi negara. Selalu minta bukti bayar resmi / Virtual Account.</p>
                    </div>

                    <div
                        x-show="delta() > 0"
                        x-cloak
                        class="space-y-3 rounded-2xl border border-red-200 bg-red-50/60 p-4"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[0.85rem] font-bold text-red-900">
                                Indikasi pungli <span class="font-mono-num" x-text="formatRp(delta())"></span>
                            </p>
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-[0.7rem] font-bold text-red-800">Siap Lapor</span>
                        </div>

                        <div>
                            <label class="block text-[0.72rem] font-semibold tracking-[0.03em] text-red-900/80 uppercase">Draft Pengaduan SP4N-LAPOR!</label>
                            <textarea
                                readonly
                                rows="4"
                                :value="complaintDraft()"
                                class="mt-1.5 w-full rounded-xl border border-red-200 bg-white p-3 text-[0.8rem] leading-relaxed text-[#111827] focus:outline-none"
                            ></textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                @click="copyDraft()"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-red-700 px-4 py-2.5 text-[0.8rem] font-semibold text-white transition-colors hover:bg-red-800"
                            >
                                <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                                <span x-text="copied ? 'Draft Tersalin!' : 'Salin Draft'"></span>
                            </button>
                            <a
                                href="https://www.lapor.go.id/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-[0.8rem] font-semibold text-red-800 hover:bg-red-50"
                            >
                                Buka SP4N-LAPOR!
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                            <button
                                type="button"
                                @click="activeTab = 'lapor'"
                                class="btn-gov px-4 py-2.5 text-[0.8rem]"
                            >
                                Catat di Radar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB 2: INDEKS TRANSPARANSI & LAPORAN WARGA -->
        <section x-show="activeTab === 'indeks'" x-cloak x-transition.opacity.duration.150ms class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Transparency Index (Card list on Mobile, Clean Table on Desktop) -->
            <div class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white lg:col-span-7">
                <div class="border-b border-black/[0.06] px-4 py-4 sm:px-5">
                    <h2 class="text-[1rem] font-bold text-[#111827]">Indeks Transparansi Layanan</h2>
                    <p class="text-[0.78rem] text-[#6B7280]">Tarif resmi negara vs rata-rata laporan warga terverifikasi (periode pilot berjalan).</p>
                </div>

                <!-- Mobile Card List -->
                <ul class="divide-y divide-black/[0.06] sm:hidden">
                    @foreach ($sortedServiceStats as $row)
                        <li class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[0.875rem] font-bold text-[#111827]">{{ $row['service']->short_name }}</p>
                                    <p class="text-[0.72rem] text-[#6B7280]">{{ $row['count'] }} laporan terverifikasi @if($row['avg_wait']) · ~{{ $row['avg_wait'] }} mnt @endif</p>
                                </div>
                                @if ($row['clean_percent'] === null)
                                    <span class="rounded-full bg-[#F3F2F1] px-2.5 py-0.5 text-[0.72rem] font-semibold text-[#505A5F]">Belum ada data</span>
                                @else
                                    <span class="font-mono-num rounded-full px-2.5 py-0.5 text-[0.75rem] font-bold {{ $row['clean_percent'] >= 80 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-amber-100 text-amber-900' }}">
                                        {{ $row['clean_percent'] }}% Sesuai
                                    </span>
                                @endif
                            </div>
                            <div class="mt-2.5 grid grid-cols-2 gap-2 rounded-xl bg-[#F3F2F1] p-2.5 text-[0.75rem]">
                                <div>
                                    <span class="block text-[0.65rem] text-[#6B7280]">Tarif Resmi</span>
                                    <span class="font-mono-num font-bold text-emerald-700">Rp {{ number_format($row['service']->official_fee, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[0.65rem] text-[#6B7280]">Rata Lapangan</span>
                                    <span class="font-mono-num font-bold {{ $row['avg_asked'] > $row['service']->official_fee ? 'text-red-700' : 'text-[#111827]' }}">
                                        {{ $row['count'] > 0 ? 'Rp ' . number_format($row['avg_asked'], 0, ',', '.') : 'Belum ada data' }}
                                    </span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <!-- Desktop Table -->
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-[0.825rem]">
                        <thead class="border-b border-black/[0.06] bg-[#F3F2F1] text-[0.7rem] font-semibold tracking-[0.04em] text-[#6B7280] uppercase">
                            <tr>
                                <th class="px-5 py-3">Layanan</th>
                                <th class="px-4 py-3">Tarif Resmi</th>
                                <th class="px-4 py-3">Rata Lapangan</th>
                                <th class="px-5 py-3 text-right">Kesesuaian Tarif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/[0.05]">
                            @foreach ($sortedServiceStats as $row)
                                <tr class="hover:bg-[#F3F2F1]">
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-[#111827]">{{ $row['service']->short_name }}</p>
                                        <p class="text-[0.72rem] text-[#6B7280]">{{ $row['count'] }} laporan terverifikasi @if($row['avg_wait']) · ~{{ $row['avg_wait'] }} mnt @endif</p>
                                    </td>
                                    <td class="font-mono-num px-4 py-3 font-medium text-emerald-700">
                                        Rp {{ number_format($row['service']->official_fee, 0, ',', '.') }}
                                    </td>
                                    <td class="font-mono-num px-4 py-3 font-semibold {{ $row['avg_asked'] > $row['service']->official_fee ? 'text-red-700' : 'text-[#111827]' }}">
                                        {{ $row['count'] > 0 ? 'Rp ' . number_format($row['avg_asked'], 0, ',', '.') : 'Belum ada data' }}
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        @if ($row['clean_percent'] === null)
                                            <span class="inline-flex items-center rounded-full bg-[#F3F2F1] px-2.5 py-0.5 text-[0.72rem] font-semibold text-[#505A5F]">Belum ada data</span>
                                        @else
                                            <span class="font-mono-num inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[0.75rem] font-bold {{ $row['clean_percent'] >= 80 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-amber-100 text-amber-900' }}">
                                                {{ $row['clean_percent'] }}%
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Live Feed of Citizen Reports -->
            <div class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white lg:col-span-5">
                <div class="flex items-center justify-between border-b border-black/[0.06] px-4 py-4 sm:px-5">
                    <div>
                        <h2 class="text-[1rem] font-bold text-[#111827]">Laporan Warga Terbaru</h2>
                        <p class="text-[0.75rem] text-[#6B7280]">Pengalaman nyata dari loket daerah.</p>
                    </div>
                    <span class="font-mono-num rounded-full bg-[#F3F2F1] px-2.5 py-0.5 text-[0.72rem] font-semibold text-[#111827]">{{ $reports->count() }}</span>
                </div>

                <ul class="divide-y divide-black/[0.06]">
                    @foreach ($reports as $rep)
                        <li x-show="showAllReports || {{ $loop->index }} < 6" class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[0.85rem] font-bold text-[#111827]">{{ $rep->service?->short_name }}</p>
                                    <p class="text-[0.75rem] text-[#59635E]">
                                        @if ($rep->city && ! str_contains(mb_strtolower($rep->office_name), mb_strtolower($rep->city)))
                                            {{ $rep->office_name }} ({{ $rep->city }})
                                        @else
                                            {{ $rep->office_name }}
                                        @endif
                                    </p>
                                </div>
                                <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $rep->pungli_delta > 0 ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-[#E6F4EC] text-[#005A30]' }}">
                                    {{ $rep->pungli_delta > 0 ? '+Rp ' . number_format($rep->pungli_delta, 0, ',', '.') : 'Resmi' }}
                                </span>
                            </div>
                            @if ($rep->notes)
                                <p class="mt-1.5 text-[0.78rem] leading-relaxed text-[#4B5563]">{{ $rep->notes }}</p>
                            @endif
                            <div class="mt-2 flex items-center gap-2.5 text-[0.72rem] font-medium text-[#59635E]">
                                <span class="font-mono-num">{{ $rep->wait_minutes }} mnt</span>
                                <span>·</span>
                                <span>Rating {{ $rep->rating }}/5</span>
                                <span>·</span>
                                <span>{{ $rep->is_sample ? 'Sampel' : 'Warga Live' }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($reports->count() > 6)
                    <div class="border-t border-black/[0.06] bg-[#FAFBFA] px-4 py-3 text-center">
                        <button
                            type="button"
                            @click="showAllReports = !showAllReports"
                            class="text-[0.78rem] font-semibold text-[#006636] hover:underline"
                            x-text="showAllReports ? 'Tampilkan ringkas (6 terbaru)' : 'Lihat semua ({{ $reports->count() }} laporan)'"
                        ></button>
                    </div>
                @endif
            </div>
        </section>

        <!-- TAB 3: KIRIM DATA ANONIM RADAR & USULAN PEMBARUAN ATURAN -->
        <section x-show="activeTab === 'lapor'" x-cloak x-transition.opacity.duration.150ms class="space-y-4">
            <!-- Clear distinction banner: Anonymous Radar vs Official Tracked Ticket -->
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-black/10 bg-[#E6F4EC] px-4 py-3.5 sm:px-5">
                <p class="text-[0.82rem] text-[#111827]">
                    <strong>Butuh tindak lanjut resmi ke Propam / Inspektorat + kode pelacakan?</strong> Gunakan form tiket resmi di Portal Warga.
                </p>
                <a href="{{ route('portal.warga.create') }}" class="btn-gov px-3.5 py-2 text-[0.78rem] font-semibold">
                    Buat Tiket Resmi →
                </a>
            </div>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Submit Live Transparency Report -->
            <div
                x-data="{
                    radarServices: @js($services->map(fn ($s) => ['id' => (string) $s->id, 'fee' => (int) $s->official_fee])->values()),
                    radarOffices: @js(($offices ?? collect())->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'city' => $o->city])->values()),
                    radarCities: @js(($offices ?? collect())->pluck('city')->filter()->unique()->sort()->values()),
                    radarServiceId: '{{ $services->firstWhere('slug', $selectedSlug)?->id ?? $services->first()?->id }}',
                    radarCity: @js(old('city', '')),
                    cityDropdownOpen: false,
                    radarOffice: @js(old('office_name', '')),
                    officeDropdownOpen: false,
                    radarAmount: @js((string) old('amount_asked', '')),
                    filteredCities() {
                        const q = (this.radarCity || '').trim().toLowerCase();
                        if (!q) return this.radarCities;
                        return this.radarCities.filter(c => c.toLowerCase().includes(q));
                    },
                    pickCity(c) {
                        this.radarCity = c;
                        this.cityDropdownOpen = false;
                        this.radarOffice = '';
                    },
                    filteredOffices() {
                        const cityQ = (this.radarCity || '').trim().toLowerCase();
                        if (!cityQ) return [];
                        const byCity = this.radarOffices.filter(o => (o.city || '').toLowerCase().includes(cityQ));
                        const pool = byCity.length > 0 ? byCity : this.radarOffices;
                        const q = (this.radarOffice || '').trim().toLowerCase();
                        if (!q) return pool;
                        return pool.filter(o => o.name.toLowerCase().includes(q));
                    },
                    pickOffice(off) {
                        this.radarOffice = off.name;
                        if (off.city) this.radarCity = off.city;
                        this.officeDropdownOpen = false;
                    },
                    radarOfficialFee() {
                        const s = this.radarServices.find(item => item.id === String(this.radarServiceId));
                        return s ? s.fee : 0;
                    },
                    radarDelta() {
                        if (this.radarAmount === '' || isNaN(Number(this.radarAmount))) return null;
                        return Math.max(0, Number(this.radarAmount) - this.radarOfficialFee());
                    },
                    formatRp(val) {
                        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
                    }
                }"
                class="rounded-2xl border border-black/[0.08] bg-white p-5 sm:p-6 lg:col-span-7"
            >
                <h2 class="text-[1.05rem] font-bold text-[#111827]">Kirim Laporan Anonim ke Radar</h2>
                <p class="mt-1 text-[0.8rem] text-[#6B7280]">
                    Bagikan pengalaman biaya &amp; waktu tunggu Anda di loket agar warga lain mendapat gambaran nyata.
                </p>

                <form action="{{ route('radar.report') }}" method="POST" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[0.78rem] font-semibold text-[#111827]">Layanan</label>
                        <select name="civic_service_id" x-model="radarServiceId" required class="mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2.5 text-[0.85rem] focus:border-[#00703C] focus:outline-none">
                            @foreach ($services as $srv)
                                <option value="{{ $srv->id }}" @selected($srv->slug === $selectedSlug)>{{ $srv->short_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="relative" @click.outside="cityDropdownOpen = false">
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Kota / Kab</label>
                            <input
                                type="text"
                                name="city"
                                autocomplete="off"
                                x-model="radarCity"
                                @focus="cityDropdownOpen = true"
                                @input="cityDropdownOpen = true"
                                required
                                placeholder="Contoh: Semarang"
                                class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] placeholder:text-[#9CA3AF] focus:border-[#00703C] focus:outline-none"
                            >
                            <div
                                x-show="cityDropdownOpen && filteredCities().length > 0"
                                x-cloak
                                class="absolute z-20 mt-1 max-h-48 w-full overflow-y-auto rounded-xl border border-black/10 bg-white py-1 shadow-lg"
                            >
                                <p class="px-3 py-1 text-[0.65rem] font-bold tracking-wider text-[#6B7280] uppercase">Pilih Kota</p>
                                <template x-for="c in filteredCities()" :key="c">
                                    <button
                                        type="button"
                                        @click="pickCity(c)"
                                        class="block w-full px-3 py-1.5 text-left text-[0.82rem] font-medium text-[#111827] hover:bg-[#EDF7F2] hover:text-[#0B5338]"
                                        x-text="c"
                                    ></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Waktu Tunggu (mnt)</label>
                            <input type="number" name="wait_minutes" required min="1" placeholder="Contoh: 30" class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] placeholder:font-sans placeholder:text-[#9CA3AF] focus:border-[#00703C] focus:outline-none">
                        </div>
                    </div>

                    <div class="relative" @click.outside="officeDropdownOpen = false">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Nama Kantor / Loket</label>
                            <span x-show="!radarCity.trim()" class="text-[0.7rem] font-medium text-[#9CA3AF]">Isi kota dulu</span>
                        </div>
                        <input
                            type="text"
                            name="office_name"
                            autocomplete="off"
                            x-model="radarOffice"
                            :disabled="!radarCity.trim()"
                            @focus="if (radarCity.trim()) officeDropdownOpen = true"
                            @input="officeDropdownOpen = true"
                            required
                            :placeholder="radarCity.trim() ? ('Ketik atau pilih kantor di ' + radarCity + '...') : 'Isi Kota / Kab terlebih dahulu...'"
                            class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] placeholder:text-[#9CA3AF] focus:border-[#00703C] focus:outline-none disabled:cursor-not-allowed disabled:bg-[#F3F4F6] disabled:text-[#9CA3AF]"
                        >
                        <div
                            x-show="officeDropdownOpen && radarCity.trim() && filteredOffices().length > 0"
                            x-cloak
                            class="absolute z-20 mt-1 max-h-52 w-full overflow-y-auto rounded-xl border border-black/10 bg-white py-1 shadow-lg"
                        >
                            <p class="px-3 py-1 text-[0.65rem] font-bold tracking-wider text-[#6B7280] uppercase">Rekomendasi Kantor di <span x-text="radarCity"></span></p>
                            <template x-for="off in filteredOffices()" :key="off.id">
                                <button
                                    type="button"
                                    @click="pickOffice(off)"
                                    class="flex w-full items-center justify-between gap-2 px-3 py-1.5 text-left text-[0.82rem] text-[#111827] hover:bg-[#EDF7F2]"
                                >
                                    <span class="font-medium" x-text="off.name"></span>
                                    <span class="shrink-0 rounded bg-[#F3F4F6] px-1.5 py-0.5 text-[0.68rem] text-[#6B7280]" x-text="off.city"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Biaya Diminta (Rp)</label>
                            <input type="number" name="amount_asked" x-model="radarAmount" required min="0" placeholder="0" class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] placeholder:text-[#9CA3AF] focus:border-[#00703C] focus:outline-none">
                            <template x-if="radarDelta() !== null">
                                <p
                                    class="mt-1 text-[0.72rem] font-semibold"
                                    :class="radarDelta() > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]'"
                                    x-text="radarDelta() > 0 ? ('Selisih +' + formatRp(radarDelta()) + ' di atas tarif resmi (' + formatRp(radarOfficialFee()) + ')') : ('Sesuai tarif resmi (' + formatRp(radarOfficialFee()) + ')')"
                                ></p>
                            </template>
                        </div>
                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Rating Layanan</label>
                            <select name="rating" class="mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2 text-[0.85rem] focus:border-[#00703C] focus:outline-none">
                                <option value="5">5 - Sangat Baik</option>
                                <option value="4" selected>4 - Baik</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Kurang</option>
                                <option value="1">1 - Buruk / Pungli</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[0.78rem] font-semibold text-[#111827]">Catatan Pengalaman</label>
                        <textarea name="notes" rows="2" placeholder="Ceritakan singkat alur, ketepatan tarif, atau kendala di loket..." class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#00703C] focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="btn-gov w-full py-3 text-[0.875rem]">
                        Simpan Laporan Anonim
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </button>
                </form>
            </div>

            <!-- Suggest Rule Update -->
            <div id="usulan-aturan" class="rounded-2xl border border-black/[0.08] bg-white p-5 sm:p-6 lg:col-span-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-[1rem] font-bold text-[#111827]">Usulkan Pembaruan Aturan</h2>
                    <span class="font-mono-num rounded-full bg-[#F3F2F1] px-2.5 py-0.5 text-[0.72rem] font-semibold text-[#6B7280]">{{ $suggestionsCount }} usulan</span>
                </div>
                <p class="mt-1 text-[0.8rem] text-[#6B7280]">
                    Ada perubahan tarif PP PNBP atau aturan syarat daerah terbaru? Kirim agar data tetap akurat.
                </p>

                <form action="{{ route('radar.suggestion') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <select name="civic_service_id" class="w-full rounded-xl border border-black/15 bg-white px-3 py-2.5 text-[0.85rem] focus:border-[#00703C] focus:outline-none">
                        <option value="">Umum / Layanan Baru</option>
                        @foreach ($services as $srv)
                            <option value="{{ $srv->id }}">{{ $srv->short_name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="city" placeholder="Wilayah / Nasional (opsional)" class="w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#00703C] focus:outline-none">
                    <textarea name="description" required rows="3" placeholder="Jelaskan perubahan syarat atau tarif resmi terbaru..." class="w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#00703C] focus:outline-none"></textarea>
                    <input type="url" name="source_url" placeholder="Tautan sumber resmi (opsional)" class="w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#00703C] focus:outline-none">
                    <button type="submit" class="btn-gov w-full py-2.5 text-[0.85rem] font-semibold">
                        Kirim Usulan Pembaruan
                    </button>
                </form>
            </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pungliCalculator', (services, initialSlug) => ({
            services,
            selectedSlug: initialSlug || services[0]?.slug || '',
            amountAsked: 0,
            location: '',
            copied: false,

            currentService() {
                return this.services.find(s => s.slug === this.selectedSlug) || this.services[0];
            },
            delta() {
                const official = this.currentService()?.official_fee || 0;
                const asked = Number(this.amountAsked) || 0;
                return Math.max(0, asked - official);
            },
            formatRp(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            },
            simulatePungli() {
                this.selectedSlug = 'ktp-hilang';
                this.amountAsked = 150000;
                this.location = 'Loket Pengurusan KTP Kecamatan Setempat';
            },
            complaintDraft() {
                const srv = this.currentService();
                if (!srv) return '';
                const loc = this.location || '[Sebutkan Nama Kantor/Loket & Kota]';
                return `Yth. Tim SP4N-LAPOR! / Saber Pungli,\n\nSaya melaporkan dugaan pungutan di luar tarif resmi saat mengurus layanan "${srv.name}" di ${loc}. Berdasarkan ${srv.legal_basis}, tarif resmi negara adalah ${this.formatRp(srv.official_fee)}, namun saya diminta membayar ${this.formatRp(this.amountAsked)} (selisih tidak resmi ${this.formatRp(this.delta())}). Mohon ditindaklanjuti demi transparansi pelayanan publik.`;
            },
            async copyDraft() {
                try {
                    await navigator.clipboard.writeText(this.complaintDraft());
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2200);
                } catch {
                    this.copied = false;
                }
            }
        }));
    });
</script>
@endpush
