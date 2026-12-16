{{-- SECTION 06: LIVE RADAR 4 WARNA EXPERIENCE (Real PublicOffice Data + Non-Color-Only Status) --}}
<section
    data-reveal
    x-data="homeRadarMap({
        officesByCity: @js($officesByCity),
        photos: {
            mpp: '{{ asset('images/offices/mpp.jpg') }}',
            dukcapil: '{{ asset('images/offices/dukcapil.jpg') }}',
            satpas: '{{ asset('images/offices/satpas.jpg') }}',
            polsek: '{{ asset('images/offices/polsek.jpg') }}',
            imigrasi: '{{ asset('images/offices/imigrasi.jpg') }}',
            klinik_sim: '{{ asset('images/offices/klinik.jpg') }}'
        }
    })"
    class="civic-band border-y border-[#142B24]/[0.08] py-24 sm:py-32 lg:py-36"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

            {{-- LEFT: Real OpenStreetMap Calm Radar Canvas + Clean Non-Overlapping Summary --}}
            <div class="lg:col-span-6">
                <div class="home-calm-map relative isolate z-0 overflow-hidden rounded-3xl border border-[#142B24]/12 bg-[#EAE9E4] shadow-[0_20px_48px_-22px_rgba(7,61,48,0.22)]">
                    <style>
                        .home-calm-map .leaflet-tile-pane {
                            filter: grayscale(80%) brightness(1.04) contrast(0.94) saturate(0.35);
                        }
                    </style>
                    <div class="relative">
                        <div x-ref="homeMapCanvas" class="h-[320px] w-full sm:h-[430px]" aria-label="Peta interaktif Radar Pungli 4 Warna"></div>

                        <div class="pointer-events-none absolute top-3.5 left-3.5 z-[450] inline-flex items-center gap-2 rounded-xl border border-[#142B24]/12 bg-white/95 px-3 py-1.5 text-[0.75rem] font-bold text-[#142B24] shadow-xs backdrop-blur-xs">
                            <span class="h-2 w-2 rounded-full bg-[#087F5B]"></span>
                            <span x-text="`Peta Radar · ${selectedCity}`"></span>
                        </div>
                    </div>

                    {{-- Docked Office Inspector Below Map (Zero Overlap With Pins!) --}}
                    <div class="border-t border-[#142B24]/10 bg-white p-4 sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <img
                                    x-show="activePinData().photo"
                                    :src="activePinData().photo"
                                    :alt="activePinData().name"
                                    loading="lazy"
                                    class="h-12 w-12 shrink-0 rounded-xl border border-[#142B24]/10 object-cover"
                                >
                                <div class="min-w-0">
                                    <p class="text-[0.9375rem] leading-snug font-bold text-[#142B24]" x-text="activePinData().name"></p>
                                    <p class="mt-0.5 text-[0.8125rem] leading-relaxed text-[#4C635B]" x-text="activePinData().note"></p>
                                    <p class="mt-1 text-[0.72rem] font-medium text-[#5E756D]" x-text="activePinData().hours ? `Jam layanan: ${activePinData().hours}` : ''"></p>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <span
                                    class="font-mono-num inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-[0.8125rem] font-bold"
                                    :class="activePinData().badgeClass"
                                    x-text="`${activePinData().rate}%`"
                                ></span>
                                <p class="mt-1 text-[0.7rem] font-bold text-[#4C635B]" x-text="activePinData().zoneLabel"></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Explicit Data Transparency Disclaimer --}}
                <p class="mt-3 flex items-start gap-2 text-[0.78rem] leading-relaxed text-[#5E756D]">
                    <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#087F5B]"></i>
                    <span>
                        Skor Radar merangkum laporan warga terverifikasi CS serta data simulasi demonstrasi kota percontohan - bukan pemantauan resmi pemerintah secara langsung.
                    </span>
                </p>
            </div>

            {{-- RIGHT: Headline + City/Service Launcher + Non-Color-Only 4-Zone Legend + Clickable Office List --}}
            <div class="lg:col-span-6">
                <p class="civic-kicker">Peta Radar 4 Warna</p>
                <h2 class="civic-headline-section mt-3">
                    Pilih loket paling bersih dan rute tercepat sebelum berangkat
                </h2>
                <p class="mt-3 text-[1rem] leading-relaxed text-[#4C635B]">
                    Bandingkan skor transparansi antar kantor layanan di kota Anda, lihat peringatan lapangan warga (Denyut Loket), lalu buka rute jalan nyata OSRM.
                </p>

                {{-- Direct Map Search Form --}}
                <form action="{{ route('maps') }}" method="GET" class="mt-6">
                    <div class="flex flex-col gap-2.5 rounded-2xl border border-[#142B24]/14 bg-white p-3 shadow-xs sm:flex-row sm:items-center">
                        <div class="flex-1 px-2.5 py-1 sm:border-r sm:border-[#142B24]/10 sm:pr-4">
                            <label for="home-map-city" class="block text-[0.78rem] font-semibold text-[#5E756D]">Lokasi kota</label>
                            <select
                                id="home-map-city"
                                name="city"
                                x-model="selectedCity"
                                @change="switchCity()"
                                class="min-h-[44px] w-full border-0 bg-transparent py-1 text-[0.95rem] font-bold text-[#142B24] focus:outline-none focus:ring-0"
                            >
                                @foreach ($pilotCities as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex-1 border-t border-[#142B24]/[0.08] px-2.5 pt-2.5 pb-1 sm:border-t-0 sm:py-1">
                            <label for="home-map-goal" class="block text-[0.78rem] font-semibold text-[#5E756D]">Urusan layanan</label>
                            <select
                                id="home-map-goal"
                                name="q"
                                x-model="selectedGoal"
                                class="min-h-[44px] w-full border-0 bg-transparent py-1 text-[0.95rem] font-bold text-[#142B24] focus:outline-none focus:ring-0"
                            >
                                <option value="dompet hilang">Dompet / KTP Hilang</option>
                                <option value="ingin buat sim">Buat / Perpanjang SIM</option>
                                <option value="paspor">Bikin Paspor</option>
                                <option value="skck">Buat SKCK</option>
                                <option value="nib umkm">Daftar NIB UMKM</option>
                            </select>
                        </div>

                        <button
                            type="submit"
                            class="civic-btn-primary shrink-0 px-5 py-3 text-[0.9rem]"
                        >
                            <i data-lucide="search" class="h-4 w-4"></i>
                            <span>Buka Peta</span>
                        </button>
                    </div>
                </form>

                {{-- Non-Color-Only 4-Zone Radar Legend (Shape + Icon + Text Label) --}}
                <div class="mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                    <div class="flex items-center gap-2 rounded-xl border border-[#087F5B]/20 bg-[#E5F5ED]/75 px-3 py-2 text-[0.75rem] font-bold text-[#073D30]">
                        <i data-lucide="shield-check" class="h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <div>
                            <p>Aman</p>
                            <p class="font-mono-num text-[0.7rem] font-semibold opacity-80">90–100%</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-[#B4690E]/25 bg-[#FEF4E2] px-3 py-2 text-[0.75rem] font-bold text-[#8A5A10]">
                        <i data-lucide="alert-triangle" class="h-4 w-4 shrink-0 text-[#B4690E]"></i>
                        <div>
                            <p>Waspada</p>
                            <p class="font-mono-num text-[0.7rem] font-semibold opacity-80">70–89%</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-[#C81E1E]/20 bg-[#FDECEC] px-3 py-2 text-[0.75rem] font-bold text-[#9B1C1C]">
                        <i data-lucide="shield-alert" class="h-4 w-4 shrink-0 text-[#C81E1E]"></i>
                        <div>
                            <p>Rawan</p>
                            <p class="font-mono-num text-[0.7rem] font-semibold opacity-80">40–69%</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-[#142B24]/25 bg-[#E7ECEA] px-3 py-2 text-[0.75rem] font-bold text-[#142B24]">
                        <i data-lucide="info" class="h-4 w-4 shrink-0 text-[#142B24]"></i>
                        <div>
                            <p>Kritis</p>
                            <p class="font-mono-num text-[0.7rem] font-semibold opacity-80">&lt;40%</p>
                        </div>
                    </div>
                </div>

                {{-- Accessible Keyboard/Touch List of Seeded Offices in Selected City --}}
                <div class="mt-5 space-y-2">
                    <p class="text-[0.78rem] font-bold tracking-[0.04em] text-[#5E756D] uppercase">
                        Instansi terpantau di <span x-text="selectedCity"></span> (pilih untuk sorot peta):
                    </p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <template x-for="pin in currentPins()" :key="pin.key">
                            <button
                                type="button"
                                @click="focusPin(pin.key)"
                                class="flex min-h-[54px] items-center justify-between gap-2 rounded-xl border px-3.5 py-2.5 text-left transition-all"
                                :class="activePinKey === pin.key
                                    ? 'border-[#087F5B] bg-white shadow-sm ring-2 ring-[#087F5B]/15'
                                    : 'border-[#142B24]/10 bg-white/70 hover:border-[#087F5B]/45 hover:bg-white'"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-[0.84rem] font-bold text-[#142B24]" x-text="pin.short"></p>
                                    <p class="truncate text-[0.72rem] text-[#5E756D]" x-text="pin.zoneLabel"></p>
                                </div>
                                <span
                                    class="font-mono-num shrink-0 rounded-md px-2 py-0.5 text-[0.75rem] font-bold"
                                    :class="pin.badgeClass"
                                    x-text="`${pin.rate}%`"
                                ></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
