<!-- ===================================================================== -->
<!-- DETAIL LENGKAP INSTANSI & DENYUT LOKET LIVE (Modal / Expanded Sheet)  -->
<!-- ===================================================================== -->
<template x-if="selectedOffice">
    <div class="space-y-4 bg-white p-4 sm:p-5">
        <!-- Foto Lokasi + Badge Status + Sumber Foto -->
        <div class="relative overflow-hidden rounded-2xl border border-[#DCE7E1] bg-[#EDF7F2]">
            <template x-if="officePhotoUrl(selectedOffice) && !brokenPhotoIds[selectedOffice.id]">
                <img
                    :src="officePhotoUrl(selectedOffice)"
                    :alt="'Foto lokasi ' + selectedOffice.name"
                    x-on:error="markPhotoBroken(selectedOffice.id, selectedOffice)"
                    class="block h-44 w-full object-cover"
                    loading="lazy"
                >
            </template>
            <template x-if="!officePhotoUrl(selectedOffice) || brokenPhotoIds[selectedOffice.id]">
                <div class="flex h-40 w-full flex-col items-center justify-center gap-2 bg-[#F2F7F4] text-[#4B5563]">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#0B5338] shadow-xs">
                        <i :data-lucide="officeIconName(selectedOffice.type)" class="h-6 w-6"></i>
                    </span>
                    <p class="text-[0.8125rem] font-semibold text-[#111827]">Foto belum tersedia</p>
                    <p class="text-[0.72rem] text-[#6B7280]">Gunakan tombol Google Maps untuk melihat tampilan jalan.</p>
                </div>
            </template>

            <span
                class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[0.75rem] font-bold shadow-sm backdrop-blur-xs"
                :class="statusTextClass(selectedOffice.radar_level, selectedOffice.has_sufficient_data)"
            >
                <i :data-lucide="statusIconName(selectedOffice.radar_level, selectedOffice.has_sufficient_data)" class="h-3.5 w-3.5 shrink-0"></i>
                <span x-text="selectedOffice.has_sufficient_data !== false ? (shortRadarLabel(selectedOffice.radar_level) + ' · ' + selectedOffice.clean_rate + '% bersih') : 'Belum Cukup Data'"></span>
            </span>

            <span
                :class="isRealBuildingPhoto(selectedOffice) ? 'bg-[#0B5338]/85' : 'bg-[#111827]/75'"
                class="absolute bottom-2.5 left-3 rounded-lg px-2 py-0.5 text-[0.68rem] font-semibold text-white backdrop-blur-xs"
                x-text="photoBadgeLabel(selectedOffice)"
            ></span>

            <a
                :href="streetViewUrl(selectedOffice)"
                target="_blank"
                rel="noopener noreferrer"
                class="touch-manipulation absolute right-3 bottom-2.5 inline-flex items-center gap-1 rounded-lg bg-white/95 px-2.5 py-1 text-[0.7rem] font-bold text-[#0B5338] shadow-sm backdrop-blur-xs transition-colors hover:bg-[#E8F5EF]"
            >
                <i data-lucide="compass" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Street View 360°</span>
            </a>

            <button
                type="button"
                @click="detailModalOpen = false"
                aria-label="Tutup detail instansi"
                class="touch-manipulation absolute top-3 right-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#111827] shadow-sm transition-colors hover:bg-white"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <!-- Kredit Sumber Foto (Atribusi Legal .go.id / Wikimedia / Google) & Pratinjau Satelit -->
        <div class="-mt-2 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-1.5 rounded-xl bg-[#F8FBF9] px-3 py-1.5 text-[0.72rem] text-[#4B5563]">
                <span class="min-w-0 flex-1 leading-snug" x-text="selectedOffice.photo_attribution || 'Ilustrasi gedung kategori instansi SAKPINTU.'"></span>
                <template x-if="selectedOffice.photo_source_url && isRealBuildingPhoto(selectedOffice)">
                    <a :href="selectedOffice.photo_source_url" target="_blank" rel="noopener noreferrer" class="shrink-0 font-semibold text-[#0B5338] underline" x-text="selectedOffice.photo_status === 'official_gov' ? 'Portal Resmi' : 'Wikimedia Commons'"></a>
                </template>
            </div>

            <button
                type="button"
                @click="satellitePreviewOpen = !satellitePreviewOpen"
                class="touch-manipulation flex min-h-[38px] w-full items-center justify-between gap-2 rounded-xl border border-[#DCE7E1] bg-white px-3 py-1.5 text-[0.76rem] font-semibold text-[#0B5338] transition-colors hover:bg-[#F2FAF6]"
            >
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="map" class="h-3.5 w-3.5 shrink-0"></i>
                    <span x-text="satellitePreviewOpen ? 'Tutup Pratinjau Satelit Google Maps' : 'Lihat Pratinjau Satelit Lokasi Asli (Google Maps)'"></span>
                </span>
                <i data-lucide="chevron-down" class="h-3.5 w-3.5 shrink-0 transition-transform" :class="satellitePreviewOpen && 'rotate-180'"></i>
            </button>

            <template x-if="satellitePreviewOpen && selectedOffice.google_maps_embed_url">
                <div class="overflow-hidden rounded-2xl border border-[#DCE7E1] bg-[#EDF5F0]">
                    <iframe
                        :src="selectedOffice.google_maps_embed_url"
                        :title="'Pratinjau satelit ' + selectedOffice.name"
                        class="block h-52 w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </template>
        </div>

        <!-- Identitas Instansi & Transparansi Sumber -->
        <div>
            <div class="flex flex-wrap items-center gap-1.5 text-[0.75rem] font-semibold text-[#0E6245]">
                <span x-text="selectedOffice.city"></span>
                <span aria-hidden="true">·</span>
                <span x-text="selectedOffice.category_label"></span>
            </div>
            <h3 class="mt-1 text-[1.125rem] font-bold leading-snug text-[#0F172A]" x-text="selectedOffice.name"></h3>
            <p class="mt-1 text-[0.875rem] leading-relaxed text-[#4B5563]" x-text="selectedOffice.address"></p>

            <div class="mt-3 flex flex-wrap items-center gap-2 text-[0.8125rem] text-[#374151]">
                <span class="font-mono-num inline-flex items-center gap-1.5 rounded-lg bg-[#E8F5EF] px-2.5 py-1 font-semibold text-[#0B5338]">
                    <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                    <span x-text="formatKm(selectedOffice.distance_km) + (selectedOffice.distance_basis === 'gps' ? ' dari GPS Anda' : ' dari pusat kota')"></span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#F3F4F6] px-2.5 py-1 font-medium text-[#374151]">
                    <i data-lucide="clock" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                    <span x-text="selectedOffice.opening_hours || 'Konfirmasi jam layanan setempat'"></span>
                </span>
            </div>

            <!-- Badge Sumber & Verifikasi Data -->
            <div class="mt-3 flex flex-wrap items-center gap-2 rounded-xl border border-[#DCE7E1] bg-[#F8FBF9] px-3 py-2 text-[0.75rem] text-[#374151]">
                <span class="inline-flex items-center gap-1 font-semibold text-[#0B5338]">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span x-text="selectedOffice.verification_label || 'Terverifikasi Kurasi Tim'"></span>
                </span>
                <span aria-hidden="true">·</span>
                <span x-text="selectedOffice.source_label || 'Data Terkurasi SAKPINTU (Simulasi)'"></span>
                <span class="w-full text-[0.72rem] text-[#6B7280]" x-text="'Informasi ini terakhir diverifikasi pada ' + (selectedOffice.verified_at_label || '17 Des 2026') + ' · Basis: ' + (selectedOffice.reports_count || 0) + ' laporan moderasi.'"></span>
            </div>
        </div>

        <!-- Layanan Tersedia Tags -->
        <div>
            <p class="mb-2 text-[0.75rem] font-bold tracking-wide text-[#4B5563] uppercase">Layanan Tersedia di Lokasi Ini</p>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="(tag, idx) in officeServiceTags(selectedOffice, 10)" :key="'m-tag-' + idx">
                    <span class="rounded-lg border border-[#0E6245]/15 bg-[#F4FAF7] px-2.5 py-1 text-[0.78rem] font-semibold text-[#0B5338]" x-text="tag"></span>
                </template>
            </div>
        </div>

        <!-- Aksi Utama (Target Sentuh >= 44px, Label Jelas) -->
        <div class="grid grid-cols-2 gap-2">
            <button
                type="button"
                @click="detailModalOpen = false; openNavigationBoard(selectedOffice)"
                class="touch-manipulation col-span-2 inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-[#0B5338] px-4 py-2.5 text-[0.875rem] font-semibold text-white transition-colors hover:bg-[#0E6245]"
            >
                <i data-lucide="navigation" class="h-4 w-4 shrink-0"></i>
                <span>Rute ke Lokasi</span>
            </button>

            <a
                :href="streetViewUrl(selectedOffice)"
                target="_blank"
                rel="noopener noreferrer"
                class="touch-manipulation inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#0B5338]/25 bg-[#F2FAF6] px-3 py-2 text-[0.8125rem] font-semibold text-[#0B5338] transition-colors hover:bg-[#E4F4EC]"
            >
                <i data-lucide="compass" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                <span>Street View 360°</span>
            </a>

            <a
                :href="selectedOffice.google_maps_url || ('https://www.google.com/maps/dir/?api=1&destination=' + selectedOffice.lat + ',' + selectedOffice.lng)"
                target="_blank"
                rel="noopener noreferrer"
                class="touch-manipulation inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8125rem] font-semibold text-[#111827] transition-colors hover:bg-gray-50"
            >
                <i data-lucide="external-link" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                <span>Buka Google Maps</span>
            </a>

            <button
                type="button"
                @click="copyAddress(selectedOffice)"
                class="touch-manipulation col-span-2 inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8125rem] font-semibold text-[#111827] transition-colors hover:bg-gray-50"
            >
                <i data-lucide="copy" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                <span>Salin Alamat Lengkap</span>
            </button>

            <template x-if="selectedOffice.phone">
                <a
                    :href="'tel:' + selectedOffice.phone.replace(/[^0-9+]/g, '')"
                    class="touch-manipulation inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8125rem] font-semibold text-[#111827] transition-colors hover:bg-gray-50"
                >
                    <i data-lucide="phone" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                    <span>Telepon</span>
                </a>
            </template>

            <template x-if="selectedOffice.website_uri || selectedOffice.source_uri">
                <a
                    :href="selectedOffice.website_uri || selectedOffice.source_uri"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="touch-manipulation inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8125rem] font-semibold text-[#111827] transition-colors hover:bg-gray-50"
                >
                    <i data-lucide="globe" class="h-4 w-4 shrink-0 text-[#0B5338]"></i>
                    <span>Website Resmi</span>
                </a>
            </template>

            <a
                :href="'{{ route('portal.warga.create') }}?office_id=' + selectedOffice.id"
                class="touch-manipulation col-span-2 inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-[0.8125rem] font-semibold text-red-700 transition-colors hover:bg-red-100"
            >
                <i data-lucide="shield-alert" class="h-4 w-4 shrink-0"></i>
                <span>Laporkan Perubahan / Indikasi Pungli</span>
            </a>
        </div>

        <!-- Denyut Loket Live (Telemetri lapangan + Waktu Emas + 5 tombol 1 ketuk) -->
        <template x-if="selectedOffice.telemetry">
            <div class="space-y-3 rounded-2xl border p-4" :class="telemetryToneClasses(selectedOffice.telemetry.tone)" data-ai-guide="peta-denyut-card">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[0.72rem] font-bold tracking-wide uppercase opacity-80">Denyut Loket Live</p>
                        <p class="mt-0.5 text-[0.95rem] font-bold leading-tight" x-text="selectedOffice.telemetry.status_label"></p>
                    </div>
                    <span class="font-mono-num shrink-0 rounded-lg bg-white/90 px-2.5 py-1 text-[0.78rem] font-bold text-[#111827]" x-text="'± ' + selectedOffice.telemetry.estimated_wait_minutes + ' mnt'"></span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-[0.78rem]">
                    <div class="rounded-xl bg-white/90 p-2.5">
                        <p class="text-[0.72rem] font-medium text-[#6B7280]">Stok blanko</p>
                        <p class="mt-0.5 font-bold text-[#111827]" x-text="selectedOffice.telemetry.blanko_status"></p>
                    </div>
                    <div class="rounded-xl bg-white/90 p-2.5">
                        <p class="text-[0.72rem] font-medium text-[#6B7280]">Laporan warga</p>
                        <p class="mt-0.5 font-bold text-[#111827]" x-text="selectedOffice.telemetry.active_reports + ' (' + selectedOffice.telemetry.gps_verified_reports + ' GPS)'"></p>
                    </div>
                </div>
                <p class="text-[0.72rem] opacity-80" x-text="'Diperbarui: ' + selectedOffice.telemetry.last_updated + ' · Data kontribusi komunitas'"></p>

                <template x-if="selectedOffice.telemetry.needs_reroute && selectedOffice.telemetry.alternative">
                    <div class="rounded-xl bg-white p-3">
                        <p class="text-[0.8rem] font-bold text-[#111827]" x-text="'Saran: alihkan ke ' + selectedOffice.telemetry.alternative.name"></p>
                        <button type="button" @click="detailModalOpen = false; rerouteToAlternative(selectedOffice.telemetry.alternative)" class="touch-manipulation mt-2 min-h-[44px] w-full rounded-xl bg-[#0B5338] px-3 py-2 text-[0.8125rem] font-semibold text-white hover:bg-[#0E6245]">
                            Alihkan rute ke alternatif
                        </button>
                    </div>
                </template>

                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[0.75rem] font-semibold text-[#111827]">
                        <span>Waktu emas berangkat</span>
                        <span class="text-[#0B5338]">Batang hijau = lengang</span>
                    </div>
                    <div class="grid h-14 grid-cols-7 items-end gap-1">
                        <template x-for="slot in selectedOffice.telemetry.golden_hours" :key="slot.hour">
                            <div class="flex h-full flex-col items-center justify-end gap-0.5">
                                <div class="w-full rounded-t" :style="'height:' + slot.load + '%'" :class="slot.level === 'best' ? 'bg-[#0E6245]' : (slot.level === 'moderate' ? 'bg-amber-500' : 'bg-red-500')"></div>
                                <span class="font-mono-num text-[0.65rem] text-[#4B5563]" x-text="slot.hour"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="border-t border-black/10 pt-3">
                    <p class="mb-2 text-[0.75rem] font-bold text-[#111827]">Sedang di lokasi? Kirim denyut 1 ketuk</p>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button type="button" :disabled="pulseSending" @click="sendPulse('lancar')" class="touch-manipulation min-h-[44px] rounded-xl border border-[#0E6245]/30 bg-white px-2.5 py-2 text-[0.78rem] font-semibold text-[#0B5338] hover:bg-[#E8F5EF] disabled:opacity-60">Lancar</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('padat')" class="touch-manipulation min-h-[44px] rounded-xl border border-amber-300 bg-white px-2.5 py-2 text-[0.78rem] font-semibold text-amber-800 hover:bg-amber-50 disabled:opacity-60">Antre padat</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('blanko_habis')" class="touch-manipulation min-h-[44px] rounded-xl border border-red-300 bg-white px-2.5 py-2 text-[0.78rem] font-semibold text-red-800 hover:bg-red-50 disabled:opacity-60">Blanko habis</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('server_eror')" class="touch-manipulation min-h-[44px] rounded-xl border border-red-300 bg-white px-2.5 py-2 text-[0.78rem] font-semibold text-red-800 hover:bg-red-50 disabled:opacity-60">Server eror</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('ada_calo')" class="touch-manipulation col-span-2 min-h-[44px] rounded-xl border border-gray-300 bg-white px-2.5 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-gray-50 disabled:opacity-60">Ada calo di sekitar loket</button>
                    </div>
                    <p class="mt-2 text-[0.72rem] leading-snug text-[#4B5563]">Laporan berlaku 3 jam dan tidak langsung mengubah skor integritas publik sebelum moderasi. Aktifkan GPS agar terverifikasi di lokasi.</p>
                </div>
            </div>
        </template>

        <!-- Catatan Integritas / Pungli -->
        <div
            x-show="selectedOffice.pungli_note"
            class="rounded-xl px-3.5 py-3 text-[0.8125rem] leading-relaxed"
            :class="selectedOffice.radar_level === 'black' || selectedOffice.radar_level === 'red' ? 'border border-red-200 bg-red-50 text-red-900' : 'bg-[#F4FAF7] text-[#374151] border border-[#0E6245]/12'"
        >
            <p class="font-bold">Catatan Layanan &amp; Integritas</p>
            <p class="mt-1" x-text="selectedOffice.pungli_note"></p>
        </div>
    </div>
</template>
