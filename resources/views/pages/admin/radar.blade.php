@extends('layouts.admin')

@section('title', 'Radar Peta & Instansi - SAKPINTU')

@section('content')
    @php
        $officePayload = $offices->map(fn ($o) => [
            'id' => $o->id,
            'name' => $o->name,
            'city' => $o->city,
            'type' => $o->type,
            'category_label' => $o->category_label,
            'address' => $o->address,
            'latitude' => (float) $o->latitude,
            'longitude' => (float) $o->longitude,
            'opening_hours' => $o->opening_hours ?: '',
            'clean_rate' => (int) $o->clean_rate,
            'radar_level' => $o->radar_level,
            'reports_count' => (int) $o->reports_count,
            'pungli_note' => (string) ($o->pungli_note ?? ''),
            'is_active' => (bool) ($o->is_active ?? true),
            'manual_score_reason' => (string) ($o->manual_score_reason ?? ''),
            'radar_url' => route('admin.office.radar', $o),
            'profile_url' => route('admin.office.profile', $o),
            'destroy_url' => route('admin.office.destroy', $o),
            'search' => mb_strtolower($o->name . ' ' . $o->city . ' ' . $o->category_label . ' ' . $o->address),
        ])->values();
    @endphp

    <section
        x-data="adminRadarManager(@js($officePayload))"
        class="space-y-4"
    >
        <!-- Top Toolbar: Search, Filters, Map Toggle, View Switch & + Tambah Instansi -->
        <div class="flex flex-col gap-3 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs xl:flex-row xl:items-center xl:justify-between">
            <div class="flex flex-1 flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#F6F7F5] px-3 py-2 focus-within:border-[#0B5338] focus-within:bg-white">
                    <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#94A3B8]"></i>
                    <input
                        type="text"
                        x-model="officeQuery"
                        @input="page = 1; syncOverviewMarkers()"
                        placeholder="Cari nama kantor, kota, atau alamat..."
                        class="w-full border-0 bg-transparent text-[16px] text-[#111827] focus:outline-none sm:text-[0.82rem]"
                    >
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex">
                    <select x-model="officeCity" @change="page = 1; syncOverviewMarkers(true)" class="admin-select w-full min-w-0 rounded-xl border border-black/12 bg-white px-3 py-2 text-[16px] font-semibold text-[#111827] sm:w-auto sm:text-[0.8rem]">
                        <option value="Semua">Semua Kota</option>
                        @foreach ($offices->pluck('city')->unique() as $cityName)
                            <option value="{{ $cityName }}">{{ $cityName }}</option>
                        @endforeach
                    </select>
                    <select x-model="officeRadar" @change="page = 1; syncOverviewMarkers(true)" class="admin-select w-full min-w-0 rounded-xl border border-black/12 bg-white px-3 py-2 text-[16px] font-semibold text-[#111827] sm:w-auto sm:text-[0.8rem]">
                        <option value="all">Semua Warna</option>
                        <option value="green">Hijau (≥90%)</option>
                        <option value="yellow">Kuning (70–89%)</option>
                        <option value="red">Merah (40–69%)</option>
                        <option value="black">Hitam (&lt;40%)</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 xl:justify-end">
                <button
                    type="button"
                    @click="toggleMap()"
                    :class="mapExpanded ? 'border-[#0B5338]/30 bg-[#EDF7F2] text-[#0B5338]' : 'border-black/10 bg-[#F4F5F7] text-[#4B5563]'"
                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border px-3 py-1.5 text-[0.75rem] font-bold transition-colors"
                >
                    <i data-lucide="map" class="h-3.5 w-3.5"></i>
                    <span x-text="mapExpanded ? 'Sembunyikan Peta' : 'Tampilkan Peta'"></span>
                </button>

                <!-- View Switcher: Kartu vs Tabel Ringkas -->
                <div class="inline-flex rounded-xl border border-black/[0.08] bg-[#F4F5F7] p-1 text-[0.74rem] font-bold">
                    <button
                        type="button"
                        @click="viewMode = 'cards'"
                        :class="viewMode === 'cards' ? 'bg-white text-[#111827] shadow-2xs' : 'text-[#6B7280]'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 transition-colors"
                    >
                        <i data-lucide="layout-grid" class="h-3.5 w-3.5"></i>
                        <span>Kartu</span>
                    </button>
                    <button
                        type="button"
                        @click="viewMode = 'table'"
                        :class="viewMode === 'table' ? 'bg-white text-[#111827] shadow-2xs' : 'text-[#6B7280]'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 transition-colors"
                    >
                        <i data-lucide="table-2" class="h-3.5 w-3.5"></i>
                        <span>Tabel</span>
                    </button>
                </div>

                <button
                    type="button"
                    @click="openAddModal()"
                    class="btn-gov min-h-[40px] px-4 py-2 text-[0.78rem] font-bold"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah Instansi</span>
                </button>
            </div>
        </div>

        <!-- INTERACTIVE LEAFLET OVERVIEW MAP -->
        <div x-show="mapExpanded" x-transition class="overflow-hidden rounded-2xl border border-black/[0.07] bg-white shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAFAF7] px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="map-pinned" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <p class="text-[0.8rem] font-extrabold text-[#111827]">Peta Sebaran Instansi &amp; Radar Pungli</p>
                        <p class="text-[0.68rem] text-[#6B7280]">Klik pin di peta untuk melihat lokasi asli atau langsung mengedit profil instansi.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 text-[0.68rem] font-bold text-[#4B5563]">
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-[#0E7A50]"></span>Aman</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-[#D97706]"></span>Waspada</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-[#DC2626]"></span>Ada Laporan</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-[#111827]"></span>Berisiko</span>
                </div>
            </div>
            <div id="admin-radar-overview-map" class="relative z-10 h-[280px] w-full sm:h-[340px]"></div>
        </div>

        <!-- Micro Summary + Pagination Info -->
        <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-[0.75rem] text-[#6B7280]">
            <p class="tabular-nums">
                Menampilkan <strong class="font-bold text-[#111827]" x-text="paginated().length"></strong> dari
                <strong class="font-bold text-[#111827]" x-text="filtered().length + ' instansi'"></strong>
                &middot; Halaman <strong class="font-bold text-[#111827]" x-text="page + ' / ' + totalPages()"></strong>
            </p>
            <p class="text-[0.72rem] text-[#6B7280]">
                Penyesuaian manual skor wajib mencantumkan alasan &amp; tercatat di <a href="{{ route('admin.audit') }}" class="font-bold text-[#0B5338] hover:underline">Log Audit</a>.
            </p>
        </div>

        <!-- MODE 1: CARD GRID VIEW -->
        <div x-show="viewMode === 'cards'" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <template x-for="office in paginated()" :key="office.id">
                <form
                    :action="office.radar_url"
                    method="POST"
                    x-data="{
                        origRate: office.clean_rate,
                        origNote: office.pungli_note,
                        rate: office.clean_rate,
                        note: office.pungli_note,
                        manualMode: false,
                        reason: '',
                        isDirty() {
                            return Number(this.rate) !== Number(this.origRate) || this.note.trim() !== this.origNote.trim();
                        },
                        canSubmit() {
                            if (!this.isDirty()) return false;
                            if (Number(this.rate) !== Number(this.origRate) && this.reason.trim().length < 5) return false;
                            return true;
                        }
                    }"
                    class="flex flex-col justify-between space-y-3.5 rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs transition-shadow hover:shadow-md"
                >
                    @csrf
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <p class="text-[0.7rem] font-semibold text-[#6B7280]" x-text="office.city + ' · ' + office.category_label"></p>
                                    <span
                                        class="rounded-full px-1.5 py-0.5 text-[0.6rem] font-bold"
                                        :class="office.is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700'"
                                        x-text="office.is_active ? 'Aktif' : 'Nonaktif'"
                                    ></span>
                                </div>
                                <h3 class="mt-0.5 text-[0.94rem] font-extrabold text-[#111827]" x-text="office.name"></h3>
                                <p class="mt-0.5 truncate text-[0.72rem] text-[#6B7280]" x-text="office.address"></p>
                            </div>
                            <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.72rem] font-bold" :class="badgeClass(office.radar_level)" x-text="office.clean_rate + '%'"></span>
                        </div>

                        <!-- System Score vs Manual Override Toggle -->
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-black/[0.06] bg-[#FAFAF7] px-3 py-2">
                            <div class="text-[0.72rem]">
                                <span class="font-semibold text-[#6B7280]">Skor Sistem:</span>
                                <strong class="font-mono-num ml-1 text-[#111827]" x-text="office.clean_rate + '%'"></strong>
                                <span class="text-[#9CA3AF]" x-text="'(' + office.reports_count + ' laporan)'"></span>
                            </div>
                            <button
                                type="button"
                                @click="manualMode = !manualMode; if (!manualMode) { rate = origRate; reason = ''; }"
                                class="rounded-lg border px-2.5 py-1 text-[0.68rem] font-bold transition-colors"
                                :class="manualMode ? 'border-amber-300 bg-amber-50 text-amber-900' : 'border-black/10 bg-white text-[#374151] hover:border-[#0B5338] hover:text-[#0B5338]'"
                                x-text="manualMode ? 'Batal Override' : 'Sesuaikan Manual'"
                            ></button>
                        </div>

                        <input type="hidden" name="clean_rate" :value="rate">

                        <!-- Manual Override Panel -->
                        <div x-show="manualMode" x-cloak class="space-y-2 rounded-xl border border-amber-200 bg-amber-50/50 p-3">
                            <div class="grid grid-cols-12 gap-2.5">
                                <div class="col-span-4">
                                    <label class="block text-[0.68rem] font-bold text-amber-950">Skor Baru (%)</label>
                                    <input
                                        type="number"
                                        min="0"
                                        max="100"
                                        x-model.number="rate"
                                        class="font-mono-num mt-1 w-full rounded-lg border border-amber-300 bg-white px-2.5 py-1.5 text-[16px] font-bold text-[#111827] sm:text-[0.82rem]"
                                    >
                                </div>
                                <div class="col-span-8">
                                    <label class="block text-[0.68rem] font-bold text-amber-950">Alasan Penyesuaian (Wajib)</label>
                                    <input
                                        type="text"
                                        name="override_reason"
                                        x-model="reason"
                                        placeholder="Mis. hasil inspeksi Ombudsman..."
                                        class="mt-1 w-full rounded-lg border border-amber-300 bg-white px-2.5 py-1.5 text-[16px] text-[#111827] sm:text-[0.78rem]"
                                    >
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[0.68rem] font-semibold text-[#6B7280]">Catatan Peta</label>
                            <textarea
                                name="pungli_note"
                                rows="2"
                                x-model="note"
                                class="mt-1 w-full rounded-lg border border-black/15 px-2.5 py-1.5 text-[16px] leading-snug text-[#111827] focus:border-[#0B5338] focus:outline-none sm:text-[0.78rem]"
                            ></textarea>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.05] pt-3">
                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="focusOnMap(office)"
                                class="inline-flex items-center gap-1 rounded-xl border border-black/10 bg-[#FAFAF7] px-2.5 py-1.5 text-[0.72rem] font-bold text-[#374151] transition-colors hover:border-[#0B5338]/30 hover:bg-[#EDF7F2] hover:text-[#0B5338]"
                            >
                                <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                                <span>Lihat Peta</span>
                            </button>
                            <button
                                type="button"
                                @click="openEdit(office)"
                                class="inline-flex items-center gap-1 rounded-xl border border-black/10 bg-[#FAFAF7] px-2.5 py-1.5 text-[0.72rem] font-bold text-[#374151] transition-colors hover:border-[#0B5338]/30 hover:bg-[#EDF7F2] hover:text-[#0B5338]"
                            >
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                <span>Edit Profil</span>
                            </button>
                        </div>

                        <button
                            type="submit"
                            :disabled="!canSubmit()"
                            :class="canSubmit() ? 'btn-gov' : 'cursor-not-allowed rounded-xl bg-[#E5E7EB] text-[#9CA3AF]'"
                            class="min-h-[38px] px-4 py-1.5 text-[0.76rem] font-bold transition-all"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </template>
        </div>

        <!-- MODE 2: COMPACT TABLE VIEW -->
        <div x-show="viewMode === 'table'" x-cloak class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-[0.8rem]">
                    <thead class="border-b border-black/[0.06] bg-[#FAFAF7] text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">
                        <tr>
                            <th class="px-4 py-3">Instansi &amp; Kota</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Koordinat</th>
                            <th class="px-4 py-3">Skor</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="office in paginated()" :key="office.id">
                            <tr class="hover:bg-[#FAFAF7]">
                                <td class="px-4 py-3">
                                    <p class="font-bold text-[#111827]" x-text="office.name"></p>
                                    <p class="text-[0.7rem] text-[#6B7280]" x-text="office.city"></p>
                                </td>
                                <td class="px-4 py-3 text-[0.74rem] text-[#4B5563]" x-text="office.category_label"></td>
                                <td class="font-mono-num px-4 py-3 text-[0.7rem] text-[#6B7280]" x-text="office.latitude.toFixed(4) + ', ' + office.longitude.toFixed(4)"></td>
                                <td class="px-4 py-3">
                                    <span class="font-mono-num rounded-full px-2.5 py-0.5 text-[0.72rem] font-bold" :class="badgeClass(office.radar_level)" x-text="office.clean_rate + '%'"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-2 py-0.5 text-[0.66rem] font-bold"
                                        :class="office.is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700'"
                                        x-text="office.is_active ? 'Aktif' : 'Nonaktif'"
                                    ></span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="focusOnMap(office)" class="rounded-lg border border-black/10 bg-white px-2.5 py-1 text-[0.72rem] font-bold text-[#374151] hover:bg-[#EDF7F2]">Peta</button>
                                        <button type="button" @click="openEdit(office)" class="rounded-lg border border-black/10 bg-white px-2.5 py-1 text-[0.72rem] font-bold text-[#0B5338] hover:bg-[#EDF7F2]">Edit</button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Controls -->
        <div x-show="totalPages() > 1" class="flex items-center justify-between gap-2 rounded-2xl border border-black/[0.06] bg-white px-4 py-2.5 shadow-2xs">
            <button
                type="button"
                @click="if (page > 1) { page--; window.scrollTo({ top: 0, behavior: 'smooth' }); }"
                :disabled="page <= 1"
                class="rounded-xl border border-black/10 bg-[#FAFAF7] px-3.5 py-1.5 text-[0.76rem] font-bold text-[#374151] hover:bg-[#EDF7F2] disabled:opacity-40"
            >
                &larr; Sebelumnya
            </button>
            <span class="font-mono-num text-[0.76rem] font-bold text-[#111827]" x-text="'Halaman ' + page + ' dari ' + totalPages()"></span>
            <button
                type="button"
                @click="if (page < totalPages()) { page++; window.scrollTo({ top: 0, behavior: 'smooth' }); }"
                :disabled="page >= totalPages()"
                class="rounded-xl border border-black/10 bg-[#FAFAF7] px-3.5 py-1.5 text-[0.76rem] font-bold text-[#374151] hover:bg-[#EDF7F2] disabled:opacity-40"
            >
                Berikutnya &rarr;
            </button>
        </div>

        <!-- MODAL: + TAMBAH INSTANSI BARU (WITH INTERACTIVE LOCATION PICKER MAP) -->
        <div x-show="addModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[90] flex items-center justify-center bg-[#111827]/55 p-3 backdrop-blur-xs">
            <div @click.outside="addModalOpen = false" class="max-h-[92dvh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-black/[0.06] pb-3">
                    <div>
                        <h2 class="text-[1.02rem] font-extrabold text-[#111827]">Tambah Instansi Baru</h2>
                        <p class="text-[0.72rem] text-[#6B7280]">Klik peta atau geser pin untuk menentukan koordinat lokasi asli.</p>
                    </div>
                    <button type="button" @click="addModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                </div>

                <!-- Interactive Picker Map -->
                <div class="mb-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[0.72rem] font-bold text-[#0B5338]">Pilih Titik Lokasi di Peta</span>
                        <div class="flex flex-wrap gap-1">
                            <button type="button" @click="jumpPicker('add', -6.9932, 110.4203)" class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.66rem] font-bold text-[#0B5338]">Semarang</button>
                            <button type="button" @click="jumpPicker('add', -1.2654, 116.8312)" class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.66rem] font-bold text-[#0B5338]">Balikpapan</button>
                            <button type="button" @click="jumpPicker('add', -6.2088, 106.8456)" class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.66rem] font-bold text-[#0B5338]">Jakarta</button>
                            <button type="button" @click="jumpPicker('add', -7.2575, 112.7521)" class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.66rem] font-bold text-[#0B5338]">Surabaya</button>
                        </div>
                    </div>
                    <div id="add-office-picker-map" class="h-[210px] w-full overflow-hidden rounded-xl border border-black/12"></div>
                </div>

                <form action="{{ route('admin.office.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Nama Instansi</label>
                        <input type="text" name="name" required placeholder="Mis. Mal Pelayanan Publik Kota Solo" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Kota / Kab</label>
                            <input type="text" name="city" required placeholder="Semarang" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Tipe Instansi</label>
                            <select name="type" required class="admin-select mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2 text-[16px] font-semibold sm:text-[0.82rem]">
                                <option value="mpp">MPP (Terpadu)</option>
                                <option value="disdukcapil">Disdukcapil</option>
                                <option value="polisi">Polisi / Satpas</option>
                                <option value="imigrasi">Imigrasi</option>
                                <option value="samsat">Samsat</option>
                                <option value="klinik">Klinik SIM</option>
                                <option value="kecamatan">Kecamatan</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Label Kategori</label>
                        <input type="text" name="category_label" required placeholder="Mis. Mal Pelayanan Publik (Terpadu)" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Alamat Lengkap</label>
                        <input type="text" name="address" required placeholder="Jl. Pemuda No. 148..." class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Latitude</label>
                            <input type="number" step="any" name="latitude" x-model="addForm.latitude" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 bg-[#FAFAF7] px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Longitude</label>
                            <input type="number" step="any" name="longitude" x-model="addForm.longitude" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 bg-[#FAFAF7] px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Jam Operasional</label>
                            <input type="text" name="opening_hours" value="Senin–Jumat 08.00–15.00 WIB" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Skor Awal (%)</label>
                            <input type="number" name="clean_rate" min="0" max="100" required value="90" class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Catatan Peta</label>
                        <textarea name="pungli_note" rows="2" placeholder="Catatan singkat transparansi loket..." class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="addModalOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                        <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Instansi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: EDIT PROFIL LOKASI (WITH INTERACTIVE LOCATION PICKER MAP) -->
        <div x-show="editModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[90] flex items-center justify-center bg-[#111827]/55 p-3 backdrop-blur-xs">
            <div @click.outside="editModalOpen = false" class="max-h-[92dvh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-black/[0.06] pb-3">
                    <div>
                        <h2 class="text-[1.02rem] font-extrabold text-[#111827]">Edit Profil &amp; Titik Lokasi</h2>
                        <p class="text-[0.72rem] text-[#6B7280]">Geser pin atau klik peta untuk memperbaiki koordinat lokasi asli.</p>
                    </div>
                    <button type="button" @click="editModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                </div>

                <!-- Interactive Edit Picker Map -->
                <div class="mb-4">
                    <div id="edit-office-picker-map" class="h-[210px] w-full overflow-hidden rounded-xl border border-black/12"></div>
                </div>

                <form :action="editForm.profile_url" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Nama Instansi</label>
                        <input type="text" name="name" x-model="editForm.name" required class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Kota</label>
                            <input type="text" name="city" x-model="editForm.city" required class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Status Lokasi</label>
                            <select name="is_active" x-model="editForm.is_active" class="admin-select mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2 text-[16px] font-semibold sm:text-[0.82rem]">
                                <option value="1">Aktif (Tampil di Peta)</option>
                                <option value="0">Nonaktif / Tutup Sementara</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Label Kategori</label>
                        <input type="text" name="category_label" x-model="editForm.category_label" required class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Alamat</label>
                        <input type="text" name="address" x-model="editForm.address" required class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Latitude</label>
                            <input type="number" step="any" name="latitude" x-model="editForm.latitude" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 bg-[#FAFAF7] px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Longitude</label>
                            <input type="number" step="any" name="longitude" x-model="editForm.longitude" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 bg-[#FAFAF7] px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Jam Operasional</label>
                        <input type="text" name="opening_hours" x-model="editForm.opening_hours" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] pt-3">
                        <button
                            type="button"
                            @click="if (confirm('Hapus instansi ini secara permanen dari Peta & Radar?')) $refs.deleteOfficeForm.submit()"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-[0.76rem] font-bold text-red-700 hover:bg-red-100"
                        >
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            <span>Hapus Instansi</span>
                        </button>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editModalOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                            <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Profil</button>
                        </div>
                    </div>
                </form>
                <form x-ref="deleteOfficeForm" :action="editForm.destroy_url" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
@vite(['resources/js/leaflet-bundle.js'])
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminRadarManager', (initialOffices) => ({
            offices: initialOffices || [],
            officeQuery: '',
            officeCity: 'Semua',
            officeRadar: 'all',
            viewMode: 'cards',
            mapExpanded: true,
            page: 1,
            perPage: 12,
            addModalOpen: false,
            editModalOpen: false,
            addForm: { latitude: -6.9932, longitude: 110.4203 },
            editForm: { id: null, name: '', city: '', category_label: '', address: '', latitude: -6.9932, longitude: 110.4203, opening_hours: '', is_active: '1', profile_url: '', destroy_url: '' },
            overviewMap: null,
            overviewLayer: null,
            addPickerMap: null,
            addPickerMarker: null,
            editPickerMap: null,
            editPickerMarker: null,

            init() {
                const bootMap = () => this.$nextTick(() => this.initOverviewMap());
                if (window.L) {
                    bootMap();
                } else {
                    window.addEventListener('sakpintu:leaflet-ready', bootMap, { once: true });
                }
                window.__adminRadarEditById = (id) => {
                    const found = this.offices.find((o) => Number(o.id) === Number(id));
                    if (found) this.openEdit(found);
                };
            },

            filtered() {
                const q = this.officeQuery.trim().toLowerCase();
                return this.offices.filter((o) => {
                    const matchCity = this.officeCity === 'Semua' || o.city === this.officeCity;
                    const matchRadar = this.officeRadar === 'all' || o.radar_level === this.officeRadar;
                    const matchQ = !q || o.search.includes(q);
                    return matchCity && matchRadar && matchQ;
                });
            },

            totalPages() {
                return Math.max(1, Math.ceil(this.filtered().length / this.perPage));
            },

            paginated() {
                if (this.page > this.totalPages()) this.page = 1;
                const start = (this.page - 1) * this.perPage;
                return this.filtered().slice(start, start + this.perPage);
            },

            radarColor(level) {
                if (level === 'green') return '#0E7A50';
                if (level === 'yellow') return '#D97706';
                if (level === 'red') return '#DC2626';
                return '#111827';
            },

            badgeClass(level) {
                if (level === 'green') return 'bg-emerald-100 text-emerald-900';
                if (level === 'yellow') return 'bg-amber-100 text-amber-900';
                if (level === 'red') return 'bg-red-100 text-red-900';
                return 'bg-[#111827] text-white';
            },

            toggleMap() {
                this.mapExpanded = !this.mapExpanded;
                if (this.mapExpanded) {
                    this.$nextTick(() => {
                        if (!this.overviewMap) this.initOverviewMap();
                        else setTimeout(() => this.overviewMap.invalidateSize(), 160);
                    });
                }
            },

            initOverviewMap() {
                if (!window.L || this.overviewMap) return;
                const el = document.getElementById('admin-radar-overview-map');
                if (!el) return;
                this.overviewMap = window.L.map(el, { scrollWheelZoom: false }).setView([-2.5, 114.0], 5);
                window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap',
                }).addTo(this.overviewMap);
                this.overviewLayer = window.L.layerGroup().addTo(this.overviewMap);
                this.syncOverviewMarkers(true);
            },

            syncOverviewMarkers(fit = false) {
                if (!this.overviewMap || !this.overviewLayer || !window.L) return;
                this.overviewLayer.clearLayers();
                const list = this.filtered();
                const bounds = [];
                list.forEach((o) => {
                    if (!o.latitude || !o.longitude) return;
                    const color = this.radarColor(o.radar_level);
                    const marker = window.L.circleMarker([o.latitude, o.longitude], {
                        radius: 8,
                        fillColor: color,
                        color: '#ffffff',
                        weight: 2.5,
                        fillOpacity: 0.92,
                    });
                    const safeName = String(o.name).replace(/</g, '&lt;');
                    const safeCity = String(o.city).replace(/</g, '&lt;');
                    marker.bindPopup(`
                        <div style="min-width:190px;font-family:inherit">
                            <p style="font-size:11px;color:#6B7280;margin:0">${safeCity}</p>
                            <p style="font-size:13px;font-weight:800;color:#111827;margin:2px 0">${safeName}</p>
                            <p style="font-size:12px;font-weight:700;color:${color};margin:4px 0">Skor Bersih: ${o.clean_rate}%</p>
                            <button type="button" onclick="window.__adminRadarEditById(${o.id})" style="margin-top:6px;width:100%;background:#0B5338;color:#fff;border:0;border-radius:8px;padding:6px 10px;font-size:11px;font-weight:700;cursor:pointer">Edit Profil &amp; Lokasi</button>
                        </div>
                    `);
                    marker.addTo(this.overviewLayer);
                    bounds.push([o.latitude, o.longitude]);
                });
                if (fit && bounds.length > 0) {
                    this.overviewMap.fitBounds(bounds, { padding: [30, 30], maxZoom: 13 });
                }
            },

            focusOnMap(o) {
                if (!this.mapExpanded) this.mapExpanded = true;
                this.$nextTick(() => {
                    if (!this.overviewMap) this.initOverviewMap();
                    if (this.overviewMap) {
                        this.overviewMap.invalidateSize();
                        this.overviewMap.setView([o.latitude, o.longitude], 16, { animate: true });
                        document.getElementById('admin-radar-overview-map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            },

            openAddModal() {
                this.addModalOpen = true;
                this.$nextTick(() => setTimeout(() => this.initAddPicker(), 120));
            },

            initAddPicker() {
                if (!window.L) return;
                const el = document.getElementById('add-office-picker-map');
                if (!el) return;
                const lat = Number(this.addForm.latitude) || -6.9932;
                const lng = Number(this.addForm.longitude) || 110.4203;
                if (!this.addPickerMap) {
                    this.addPickerMap = window.L.map(el).setView([lat, lng], 13);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.addPickerMap);
                    this.addPickerMarker = window.L.marker([lat, lng], { draggable: true }).addTo(this.addPickerMap);
                    this.addPickerMarker.on('dragend', (e) => {
                        const pos = e.target.getLatLng();
                        this.addForm.latitude = Number(pos.lat.toFixed(6));
                        this.addForm.longitude = Number(pos.lng.toFixed(6));
                    });
                    this.addPickerMap.on('click', (e) => {
                        this.addPickerMarker.setLatLng(e.latlng);
                        this.addForm.latitude = Number(e.latlng.lat.toFixed(6));
                        this.addForm.longitude = Number(e.latlng.lng.toFixed(6));
                    });
                } else {
                    this.addPickerMap.invalidateSize();
                    this.addPickerMap.setView([lat, lng], 13);
                    this.addPickerMarker.setLatLng([lat, lng]);
                }
            },

            openEdit(o) {
                this.editForm = {
                    id: o.id,
                    name: o.name,
                    city: o.city,
                    category_label: o.category_label,
                    address: o.address,
                    latitude: o.latitude,
                    longitude: o.longitude,
                    opening_hours: o.opening_hours,
                    is_active: o.is_active ? '1' : '0',
                    profile_url: o.profile_url,
                    destroy_url: o.destroy_url,
                };
                this.editModalOpen = true;
                this.$nextTick(() => setTimeout(() => this.initEditPicker(), 120));
            },

            initEditPicker() {
                if (!window.L) return;
                const el = document.getElementById('edit-office-picker-map');
                if (!el) return;
                const lat = Number(this.editForm.latitude) || -6.9932;
                const lng = Number(this.editForm.longitude) || 110.4203;
                if (!this.editPickerMap) {
                    this.editPickerMap = window.L.map(el).setView([lat, lng], 15);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.editPickerMap);
                    this.editPickerMarker = window.L.marker([lat, lng], { draggable: true }).addTo(this.editPickerMap);
                    this.editPickerMarker.on('dragend', (e) => {
                        const pos = e.target.getLatLng();
                        this.editForm.latitude = Number(pos.lat.toFixed(6));
                        this.editForm.longitude = Number(pos.lng.toFixed(6));
                    });
                    this.editPickerMap.on('click', (e) => {
                        this.editPickerMarker.setLatLng(e.latlng);
                        this.editForm.latitude = Number(e.latlng.lat.toFixed(6));
                        this.editForm.longitude = Number(e.latlng.lng.toFixed(6));
                    });
                } else {
                    this.editPickerMap.invalidateSize();
                    this.editPickerMap.setView([lat, lng], 15);
                    this.editPickerMarker.setLatLng([lat, lng]);
                }
            },

            jumpPicker(which, lat, lng) {
                if (which === 'add') {
                    this.addForm.latitude = lat;
                    this.addForm.longitude = lng;
                    if (this.addPickerMap && this.addPickerMarker) {
                        this.addPickerMap.setView([lat, lng], 13);
                        this.addPickerMarker.setLatLng([lat, lng]);
                    }
                }
            },
        }));
    });
</script>
@endpush
