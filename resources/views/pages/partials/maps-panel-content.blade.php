<!-- A. SELECTED OFFICE DETAIL CARD (Shown first on top when selected, even inside a multi-step journey!) -->
<template x-if="selectedOffice">
    <div class="border-b border-black/[0.08] bg-white p-3.5 space-y-3">
        <!-- Office Photo Banner -->
        <div class="relative overflow-hidden rounded-xl border border-black/[0.06] bg-[#F3F2F1]">
            <img
                :src="officePhotoUrl(selectedOffice)"
                :alt="selectedOffice.name"
                class="block h-32 w-full object-cover"
                loading="lazy"
            >
            <span
                class="absolute top-2 left-2 inline-flex items-center rounded-full bg-white/95 px-2.5 py-0.5 text-[0.68rem] font-bold shadow-sm backdrop-blur-xs"
                :class="selectedOffice.radar_level === 'red' || selectedOffice.radar_level === 'black' ? 'text-red-700' : 'text-[#005A30]'"
                x-text="selectedOffice.radar_label + ' · ' + selectedOffice.clean_rate + '%'"
            ></span>
            <button
                type="button"
                @click="closeSelectedOffice()"
                aria-label="Tutup detail lokasi"
                class="touch-manipulation absolute top-2 right-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/95 text-[#111827] shadow-sm hover:bg-white"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <!-- Title & Meta -->
        <div>
            <h3 class="text-[0.98rem] font-bold leading-snug text-[#111827]" x-text="selectedOffice.name"></h3>
            <p class="mt-0.5 text-[0.74rem] text-[#6B7280]" x-text="selectedOffice.address"></p>
            <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[0.72rem] text-[#505A5F]">
                <span class="font-mono-num font-bold text-[#111827]" x-text="(selectedOffice.distance_km ?? '-') + ' km'"></span>
                <span>·</span>
                <span x-text="selectedOffice.opening_hours"></span>
            </div>
        </div>

        <!-- Primary Action + Lihat Rute + Compact Utility Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                @click="loadRoutePreview(selectedOffice, false)"
                class="touch-manipulation inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#00703C] bg-[#E6F4EC] px-3 py-2.5 text-[0.78rem] font-bold text-[#005A30] hover:bg-[#00703C] hover:text-white transition-colors"
            >
                <i data-lucide="route" class="h-3.5 w-3.5 shrink-0"></i>
                <span x-text="routeOptions.length > 0 ? 'Perbarui Rute' : 'Cek Rute'"></span>
            </button>
            <button
                type="button"
                @click="startNavigation(selectedOffice)"
                class="btn-lime touch-manipulation flex-1 py-2.5 text-[0.78rem]"
            >
                <i data-lucide="navigation" class="h-3.5 w-3.5 shrink-0"></i>
                <span x-text="liveNav.active && liveNav.targetOffice?.id === selectedOffice.id ? 'Navigasi Aktif' : 'Mulai Navigasi'"></span>
            </button>
            <a
                :href="'https://www.google.com/maps/dir/?api=1&destination=' + selectedOffice.lat + ',' + selectedOffice.lng"
                target="_blank"
                rel="noopener noreferrer"
                title="Buka di Google Maps"
                aria-label="Buka di Google Maps"
                class="touch-manipulation flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-black/12 bg-white text-[#111827] hover:bg-[#F3F2F1]"
            >
                <i data-lucide="external-link" class="h-4 w-4"></i>
            </a>
            <a
                :href="'{{ route('portal.warga') }}?tab=lapor&office_id=' + selectedOffice.id"
                title="Lapor Pungli di lokasi ini"
                aria-label="Lapor Pungli"
                class="touch-manipulation flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-100"
            >
                <i data-lucide="shield-alert" class="h-4 w-4"></i>
            </a>
        </div>

        <!-- Transport Mode Selector: Motor / Mobil / Jalan Kaki (Tap any mode to calculate route!) -->
        <div class="border-t border-black/[0.06] pt-3">
            <div class="mb-2 flex items-center justify-between gap-2">
                <p class="text-[0.7rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Pilih Moda Kendaraan</p>
                <span x-show="routeOptions.length === 0" class="text-[0.68rem] font-medium text-[#005A30]">Ketuk untuk lihat rute</span>
            </div>
            <div class="grid grid-cols-3 gap-1.5">
                <button
                    type="button"
                    @click="setTravelMode('motor')"
                    :class="travelMode === 'motor' ? 'bg-[#00703C] text-white border-[#00703C] shadow-xs' : 'bg-[#F3F2F1] text-[#111827] border-transparent hover:border-black/15'"
                    class="touch-manipulation inline-flex items-center justify-center gap-1.5 rounded-xl border py-2 text-[0.75rem] font-bold transition-colors"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="5.5" cy="17" r="3" />
                        <circle cx="18.5" cy="17" r="3" />
                        <path d="M5.5 14h5.8l2-4.5H16" />
                        <path d="M14.2 6h2.2l2.1 11" />
                        <path d="M3.5 13c1.5-2 4.5-2.5 7-2" />
                    </svg>
                    Motor
                </button>
                <button
                    type="button"
                    @click="setTravelMode('mobil')"
                    :class="travelMode === 'mobil' ? 'bg-[#00703C] text-white border-[#00703C] shadow-xs' : 'bg-[#F3F2F1] text-[#111827] border-transparent hover:border-black/15'"
                    class="touch-manipulation inline-flex items-center justify-center gap-1.5 rounded-xl border py-2 text-[0.75rem] font-bold transition-colors"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                        <circle cx="7" cy="17" r="2"/>
                        <path d="M9 17h6"/>
                        <circle cx="17" cy="17" r="2"/>
                    </svg>
                    Mobil
                </button>
                <button
                    type="button"
                    @click="setTravelMode('jalan')"
                    :class="travelMode === 'jalan' ? 'bg-[#00703C] text-white border-[#00703C] shadow-xs' : 'bg-[#F3F2F1] text-[#111827] border-transparent hover:border-black/15'"
                    class="touch-manipulation inline-flex items-center justify-center gap-1.5 rounded-xl border py-2 text-[0.75rem] font-bold transition-colors"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="2"/>
                        <path d="m9 20 3-6 3 6"/>
                        <path d="m6 8 6 2 6-2"/>
                        <path d="M12 10v4"/>
                    </svg>
                    Jalan Kaki
                </button>
            </div>
        </div>

        <!-- Route Options List (Shows when route preview / navigation is loaded) -->
        <template x-if="routeOptions.length > 0">
            <div class="space-y-2 border-t border-black/[0.06] pt-3">
                <p class="text-[0.7rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Pilihan Rute</p>
                <template x-for="(opt, rIdx) in routeOptions" :key="rIdx">
                    <button
                        type="button"
                        @click="selectRouteOption(rIdx)"
                        :class="selectedRouteIdx === rIdx ? 'border-[#00703C] bg-[#E6F4EC]/50' : 'border-black/10 bg-white hover:bg-[#F3F2F1]'"
                        class="touch-manipulation flex w-full items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-left transition-colors"
                    >
                        <div class="min-w-0">
                            <p class="font-mono-num text-[0.82rem] font-bold text-[#111827]">
                                <span x-text="opt.durationText"></span>
                                <span class="font-normal text-[#6B7280]" x-text="'(' + opt.distanceText + ')'"></span>
                            </p>
                            <p class="truncate text-[0.7rem] text-[#6B7280]" x-text="opt.summary"></p>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-2 py-0.5 text-[0.65rem] font-bold"
                            :class="rIdx === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#505A5F]'"
                            x-text="rIdx === 0 ? 'Tercepat' : 'Alternatif'"
                        ></span>
                    </button>
                </template>
            </div>
        </template>

        <p
            x-show="selectedOffice.pungli_note"
            class="rounded-xl px-3 py-2 text-[0.73rem] leading-relaxed"
            :class="selectedOffice.radar_level === 'black' || selectedOffice.radar_level === 'red' ? 'bg-red-50 text-red-900 border border-red-200' : 'bg-[#F3F2F1] text-[#505A5F]'"
            x-text="selectedOffice.pungli_note"
        ></p>
    </div>
</template>

<!-- B. MULTI-STEP JOURNEY CARD -->
<template x-if="journey && !selectedOffice">
    <div>
        <div class="border-b border-black/[0.06] bg-[#E6F4EC]/70 p-3.5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="inline-block rounded-md bg-[#00703C] px-2 py-0.5 text-[0.64rem] font-bold text-white uppercase">Rute Berantai</span>
                    <h2 class="mt-1.5 text-[0.95rem] font-bold text-[#111827]" x-text="journey.title"></h2>
                    <p class="mt-0.5 text-[0.75rem] text-[#505A5F]" x-text="journey.summary"></p>
                </div>
                <button
                    type="button"
                    @click="clearJourney()"
                    class="touch-manipulation rounded-lg bg-white p-1.5 text-[#111827] border border-black/10 hover:bg-[#F3F2F1]"
                    aria-label="Tutup rute"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

        <div class="divide-y divide-black/[0.06]">
            <template x-for="st in journey.steps" :key="st.step">
                <div class="p-3.5 transition-colors hover:bg-[#F3F2F1]">
                    <div class="flex items-start gap-2.5">
                        <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#00703C] text-[0.72rem] font-bold text-white" x-text="st.step"></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <h3 class="text-[0.85rem] font-bold text-[#111827]" x-text="st.title"></h3>
                                <span
                                    class="inline-flex items-center rounded-full px-2 py-0.5 text-[0.65rem] font-bold"
                                    :class="radarBadgeClass(st.office.radar_level)"
                                    x-text="st.office.clean_rate + '%'"
                                ></span>
                            </div>
                            <p class="mt-0.5 text-[0.78rem] font-semibold text-[#111827]" x-text="st.office.name"></p>
                            <p class="mt-0.5 text-[0.72rem] text-[#6B7280]" x-text="st.desc"></p>
                            <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[0.7rem] text-[#6B7280]">
                                <span class="font-mono-num font-semibold text-[#111827]" x-text="(st.office.distance_km ?? '?') + ' km'"></span>
                                <span>·</span>
                                <span x-text="st.fee"></span>
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    @click="focusOffice(st.office)"
                                    class="touch-manipulation rounded-lg border border-black/12 bg-white px-2.5 py-1.5 text-[0.72rem] font-semibold text-[#111827] hover:border-[#111827]"
                                >
                                    Detail Lokasi
                                </button>
                                <button
                                    type="button"
                                    @click="startNavigation(st.office)"
                                    class="btn-lime touch-manipulation px-3 py-1.5 text-[0.72rem]"
                                >
                                    <i data-lucide="navigation" class="h-3.5 w-3.5"></i>
                                    Mulai Navigasi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="border-t border-black/[0.06] bg-[#F3F2F1] px-4 py-2.5">
            <a :href="journey.diagnose_url" class="text-[0.76rem] font-semibold text-[#111827] underline decoration-[#1D70B8] decoration-2 underline-offset-4">
                Buka Lembar Siap ke Loket →
            </a>
        </div>
    </div>
</template>

<!-- C. NEAREST OFFICES DIRECTORY LIST -->
<div x-show="!journey && !selectedOffice">
    <ul class="divide-y divide-black/[0.06]">
        <template x-for="office in offices" :key="office.id">
            <li
                @click="focusOffice(office)"
                class="touch-manipulation cursor-pointer px-4 py-3 transition-colors hover:bg-[#F3F2F1]"
                :class="selectedOffice && selectedOffice.id === office.id ? 'bg-[#E8F1FA]/45' : ''"
            >
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-[0.68rem] font-medium text-[#6B7280]">
                            <span x-text="office.city"></span>
                            <span>·</span>
                            <span class="truncate" x-text="office.category_label"></span>
                        </div>
                        <p class="mt-0.5 text-[0.83rem] font-bold text-[#111827]" x-text="office.name"></p>
                    </div>
                    <div class="shrink-0 text-right">
                        <span
                            class="inline-flex items-center rounded-full px-2 py-0.5 text-[0.66rem] font-bold"
                            :class="radarBadgeClass(office.radar_level)"
                            x-text="office.clean_rate + '%'"
                        ></span>
                        <p class="font-mono-num mt-1 text-[0.68rem] font-semibold text-[#6B7280]" x-text="(office.distance_km ?? '-') + ' km'"></p>
                    </div>
                </div>
            </li>
        </template>
    </ul>
</div>
