<!-- ===================================================================== -->
<!-- DETAIL LENGKAP INSTANSI & DENYUT LOKET LIVE (Modal / Drawer Content)  -->
<!-- ===================================================================== -->
<template x-if="selectedOffice">
    <div class="space-y-4 bg-white p-4 sm:p-5">
        <!-- Foto Lokasi Asli + Badge Status -->
        <div class="relative overflow-hidden rounded-2xl border border-[#0B5338]/10 bg-[#EDF7F2]">
            <img
                :src="officePhotoUrl(selectedOffice)"
                :alt="selectedOffice.name"
                class="block h-40 w-full object-cover"
                loading="lazy"
            >
            <span
                class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[0.72rem] font-bold shadow-sm backdrop-blur-xs"
                :class="statusTextClass(selectedOffice.radar_level)"
            >
                <span class="h-2 w-2 rounded-full" :class="radarDotClass(selectedOffice.radar_level)"></span>
                <span x-text="shortRadarLabel(selectedOffice.radar_level) + ' · ' + selectedOffice.clean_rate + '% bersih'"></span>
            </span>
            <button
                type="button"
                @click="detailModalOpen = false"
                aria-label="Tutup detail instansi"
                class="touch-manipulation absolute top-3 right-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-[#111827] shadow-sm transition-colors hover:bg-white"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <!-- Identitas Instansi -->
        <div>
            <div class="flex flex-wrap items-center gap-1.5 text-[0.72rem] font-semibold text-[#0E6245]">
                <span x-text="selectedOffice.city"></span>
                <span>·</span>
                <span x-text="selectedOffice.category_label"></span>
            </div>
            <h3 class="mt-1 text-[1.0625rem] font-bold leading-snug text-[#0F172A]" x-text="selectedOffice.name"></h3>
            <p class="mt-1 text-[0.8rem] leading-relaxed text-[#4B5563]" x-text="selectedOffice.address"></p>
            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[0.75rem] text-[#374151]">
                <span class="font-mono-num inline-flex items-center gap-1 rounded-lg bg-[#E8F5EF] px-2.5 py-1 font-semibold text-[#0B5338]">
                    <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                    <span x-text="formatKm(selectedOffice.distance_km)"></span>
                </span>
                <span class="inline-flex items-center gap-1 rounded-lg bg-[#F3F4F6] px-2.5 py-1 font-medium text-[#374151]">
                    <i data-lucide="clock" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                    <span x-text="selectedOffice.opening_hours || '08.00 - 15.00'"></span>
                </span>
            </div>
        </div>

        <!-- Layanan Tersedia Tags -->
        <div>
            <p class="mb-2 text-[0.72rem] font-bold tracking-wide text-[#4B5563] uppercase">Layanan Tersedia</p>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="(tag, idx) in officeServiceTags(selectedOffice, 8)" :key="idx">
                    <span class="rounded-lg border border-[#0E6245]/15 bg-[#F4FAF7] px-2.5 py-1 text-[0.72rem] font-semibold text-[#0B5338]" x-text="tag"></span>
                </template>
            </div>
        </div>

        <!-- Aksi Utama -->
        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="detailModalOpen = false; openNavigationBoard(selectedOffice)"
                class="touch-manipulation inline-flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-xl bg-[#0B5338] px-4 py-2.5 text-[0.82rem] font-semibold text-white transition-colors hover:bg-[#0E6245]"
            >
                <i data-lucide="navigation" class="h-4 w-4 shrink-0"></i>
                <span>Rute ke Lokasi</span>
            </button>
            <a
                :href="'https://www.google.com/maps/dir/?api=1&destination=' + selectedOffice.lat + ',' + selectedOffice.lng"
                target="_blank"
                rel="noopener noreferrer"
                title="Buka di Google Maps"
                aria-label="Buka di Google Maps"
                class="touch-manipulation flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-gray-200 bg-white text-[#111827] transition-colors hover:bg-gray-50"
            >
                <i data-lucide="external-link" class="h-4 w-4"></i>
            </a>
            <a
                :href="'{{ route('portal.warga') }}?tab=lapor&office_id=' + selectedOffice.id"
                title="Lapor Pungli di lokasi ini"
                aria-label="Lapor Pungli"
                class="touch-manipulation flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-700 transition-colors hover:bg-red-100"
            >
                <i data-lucide="shield-alert" class="h-4 w-4"></i>
            </a>
        </div>

        <!-- Denyut Loket Live (Telemetri lapangan + Waktu Emas + 5 tombol 1 ketuk) -->
        <template x-if="selectedOffice.telemetry">
            <div class="space-y-3 rounded-2xl border p-4" :class="telemetryToneClasses(selectedOffice.telemetry.tone)" data-ai-guide="peta-denyut-card">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[0.7rem] font-bold tracking-wide uppercase opacity-80">Denyut Loket Live</p>
                        <p class="mt-0.5 text-[0.95rem] font-bold leading-tight" x-text="selectedOffice.telemetry.status_label"></p>
                    </div>
                    <span class="font-mono-num shrink-0 rounded-lg bg-white/90 px-2.5 py-1 text-[0.76rem] font-bold text-[#111827]" x-text="'± ' + selectedOffice.telemetry.estimated_wait_minutes + ' mnt'"></span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-[0.74rem]">
                    <div class="rounded-xl bg-white/90 p-2.5">
                        <p class="text-[0.68rem] font-medium text-[#6B7280]">Stok blanko</p>
                        <p class="mt-0.5 font-bold text-[#111827]" x-text="selectedOffice.telemetry.blanko_status"></p>
                    </div>
                    <div class="rounded-xl bg-white/90 p-2.5">
                        <p class="text-[0.68rem] font-medium text-[#6B7280]">Laporan warga</p>
                        <p class="mt-0.5 font-bold text-[#111827]" x-text="selectedOffice.telemetry.active_reports + ' (' + selectedOffice.telemetry.gps_verified_reports + ' GPS)'"></p>
                    </div>
                </div>
                <p class="text-[0.7rem] opacity-80" x-text="'Diperbarui: ' + selectedOffice.telemetry.last_updated"></p>

                <template x-if="selectedOffice.telemetry.needs_reroute && selectedOffice.telemetry.alternative">
                    <div class="rounded-xl bg-white p-3">
                        <p class="text-[0.76rem] font-bold text-[#111827]" x-text="'Saran: alihkan ke ' + selectedOffice.telemetry.alternative.name"></p>
                        <button type="button" @click="detailModalOpen = false; rerouteToAlternative(selectedOffice.telemetry.alternative)" class="touch-manipulation mt-2 min-h-[40px] w-full rounded-xl bg-[#0B5338] px-3 py-2 text-[0.76rem] font-semibold text-white hover:bg-[#0E6245]">
                            Alihkan rute ke alternatif
                        </button>
                    </div>
                </template>

                <div>
                    <div class="mb-1.5 flex items-center justify-between text-[0.72rem] font-semibold text-[#111827]">
                        <span>Waktu emas berangkat</span>
                        <span class="text-[#0B5338]">Batang hijau = lengang</span>
                    </div>
                    <div class="grid h-14 grid-cols-7 items-end gap-1">
                        <template x-for="slot in selectedOffice.telemetry.golden_hours" :key="slot.hour">
                            <div class="flex h-full flex-col items-center justify-end gap-0.5">
                                <div class="w-full rounded-t" :style="'height:' + slot.load + '%'" :class="slot.level === 'best' ? 'bg-[#0E6245]' : (slot.level === 'moderate' ? 'bg-amber-500' : 'bg-red-500')"></div>
                                <span class="font-mono-num text-[0.62rem] text-[#4B5563]" x-text="slot.hour"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="border-t border-black/10 pt-3">
                    <p class="mb-2 text-[0.72rem] font-bold text-[#111827]">Sedang di lokasi? Kirim denyut 1 ketuk</p>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button type="button" :disabled="pulseSending" @click="sendPulse('lancar')" class="touch-manipulation min-h-[42px] rounded-xl border border-[#0E6245]/30 bg-white px-2.5 py-2 text-[0.74rem] font-semibold text-[#0B5338] hover:bg-[#E8F5EF] disabled:opacity-60">Lancar</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('padat')" class="touch-manipulation min-h-[42px] rounded-xl border border-amber-300 bg-white px-2.5 py-2 text-[0.74rem] font-semibold text-amber-800 hover:bg-amber-50 disabled:opacity-60">Antre padat</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('blanko_habis')" class="touch-manipulation min-h-[42px] rounded-xl border border-red-300 bg-white px-2.5 py-2 text-[0.74rem] font-semibold text-red-800 hover:bg-red-50 disabled:opacity-60">Blanko habis</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('server_eror')" class="touch-manipulation min-h-[42px] rounded-xl border border-red-300 bg-white px-2.5 py-2 text-[0.74rem] font-semibold text-red-800 hover:bg-red-50 disabled:opacity-60">Server eror</button>
                        <button type="button" :disabled="pulseSending" @click="sendPulse('ada_calo')" class="touch-manipulation col-span-2 min-h-[42px] rounded-xl border border-gray-300 bg-white px-2.5 py-2 text-[0.74rem] font-semibold text-[#111827] hover:bg-gray-50 disabled:opacity-60">Ada calo di sekitar loket</button>
                    </div>
                    <p class="mt-2 text-[0.68rem] leading-snug text-[#4B5563]">Laporan berlaku 3 jam. Aktifkan GPS agar denyut terverifikasi (maks. 500 m).</p>
                </div>
            </div>
        </template>

        <!-- Catatan Radar Pungli -->
        <p
            x-show="selectedOffice.pungli_note"
            class="rounded-xl px-3.5 py-2.5 text-[0.76rem] leading-relaxed"
            :class="selectedOffice.radar_level === 'black' || selectedOffice.radar_level === 'red' ? 'border border-red-200 bg-red-50 text-red-900' : 'bg-[#F4FAF7] text-[#374151] border border-[#0E6245]/12'"
            x-text="selectedOffice.pungli_note"
        ></p>
    </div>
</template>
