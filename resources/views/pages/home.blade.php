@extends('layouts.app')

@section('title', 'SAKPINTU — The Living Civic City · Satu Pintu Kesiapan Layanan Publik')

@section('content')
    @vite(['resources/js/leaflet-bundle.js'])

    {{-- Non-blocking optional replayable loader hook --}}
    @include('pages.home._journey-loader')

    {{-- 01. Clean Full-Bleed HD Architectural Hero --}}
    @include('pages.home._hero')

    {{-- Institutional Coverage & Reference Strip --}}
    @include('pages.home._institution-strip')

    {{-- 02. Interactive Multi-Document Civic Transit Simulator --}}
    @include('pages.home._transit-simulator')

    {{-- 02. Clean Editorial Service Directory ("Apa yang ingin Anda urus hari ini?") --}}
    @include('pages.home._quick-services')

    {{-- 03. Deep Forest Innovation Showcase (Dark Contrast Band) --}}
    @include('pages.home._bento-ecosystem')

    {{-- 04. Live Radar 4 Warna Experience (Real PublicOffice Database Integration) --}}
    @include('pages.home._radar-experience')

    {{-- 05. Saka AI, Legal Trust & The Open Door Closing CTA --}}
    @include('pages.home._transparency-trust')
    @include('pages.home._open-door-cta')

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('homeRadarMap', (cfg) => ({
                selectedCity: 'Semarang',
                selectedGoal: 'dompet hilang',
                activePinKey: '',
                map: null,
                markers: [],
                routeLine: null,
                photos: cfg.photos || {},
                rawOfficesByCity: cfg.officesByCity || {},

                cityCenters: {
                    Semarang: { center: [-6.9935, 110.4285], zoom: 12.4 },
                    Jakarta: { center: [-6.2088, 106.8456], zoom: 12.1 },
                    Bandung: { center: [-6.9175, 107.6191], zoom: 12.5 },
                    Surabaya: { center: [-7.2575, 112.7521], zoom: 12.4 },
                    Yogyakarta: { center: [-7.7956, 110.3695], zoom: 12.8 },
                },

                fallbackCityPins: {
                    Semarang: [
                        { key: 'mpp-semarang', short: 'MPP Semarang', name: 'Mal Pelayanan Publik (MPP) Kota Semarang', type: 'mpp', rate: 96, lat: -6.9825, lng: 110.4126, hours: 'Senin–Jumat, 08.00–15.00', note: 'Antrean digital tertib, layanan Adminduk & OSS gratis Rp 0.' },
                        { key: 'dukcapil-semarang', short: 'Disdukcapil', name: 'Disdukcapil Kota Semarang', type: 'dukcapil', rate: 92, lat: -6.9950, lng: 110.4437, hours: 'Senin–Jumat, 08.00–15.00', note: 'Cetak ulang e-KTP & KK gratis 100%, bawa STPLK jika hilang.' },
                        { key: 'satpas-semarang', short: 'Satpas SIM', name: 'Satpas Polrestabes Semarang', type: 'satpas', rate: 76, lat: -7.0160, lng: 110.4538, hours: 'Senin–Sabtu, 08.00–14.30', note: 'Bayar PNBP resmi lewat BRI VA, waspadai calo di luar.' },
                        { key: 'polsek-semarang', short: 'Polsek SPKT', name: 'Polsek Tembalang (SPKT & SKCK)', type: 'polsek', rate: 58, lat: -7.0528, lng: 110.4352, hours: 'Setiap Hari, 24 Jam', note: 'STPLK resmi gratis Rp 0 sesuai standar SPKT Polri.' },
                    ],
                },

                zoneMeta(rate) {
                    if (rate >= 90) return { color: '#087F5B', badgeClass: 'bg-[#E5F5ED] text-[#073D30]', zoneLabel: 'Aman (90–100%)' };
                    if (rate >= 70) return { color: '#B4690E', badgeClass: 'bg-[#FEF4E2] text-[#8A5A10]', zoneLabel: 'Waspada (70–89%)' };
                    if (rate >= 40) return { color: '#C81E1E', badgeClass: 'bg-[#FDECEC] text-[#9B1C1C]', zoneLabel: 'Rawan (40–69%)' };
                    return { color: '#142B24', badgeClass: 'bg-[#E7ECEA] text-[#142B24]', zoneLabel: 'Kritis (<40%)' };
                },

                shortOfficeName(office) {
                    const map = {
                        mpp: 'MPP Terpadu',
                        dukcapil: 'Disdukcapil',
                        satpas: 'Satpas SIM',
                        polsek: 'Polsek SPKT',
                        imigrasi: 'Imigrasi',
                        klinik_sim: 'Klinik SIM',
                    };
                    return map[office.type] || office.short || office.name.slice(0, 18);
                },

                currentPins() {
                    const dbRows = this.rawOfficesByCity[this.selectedCity];
                    const source = (dbRows && dbRows.length > 0)
                        ? dbRows.map((o) => ({
                            key: o.slug || String(o.id),
                            short: this.shortOfficeName(o),
                            name: o.name,
                            type: o.type,
                            rate: Number(o.clean_rate ?? 90),
                            lat: Number(o.lat),
                            lng: Number(o.lng),
                            hours: o.opening_hours || '',
                            note: o.pungli_note || o.address || '',
                        }))
                        : (this.fallbackCityPins[this.selectedCity] || this.fallbackCityPins.Semarang);

                    return source.map((p) => {
                        const zm = this.zoneMeta(p.rate);
                        return {
                            ...p,
                            ...zm,
                            photo: this.photos[p.type] || this.photos.mpp || '',
                        };
                    });
                },

                activePinData() {
                    const list = this.currentPins();
                    return list.find((p) => p.key === this.activePinKey) || list[0] || {
                        name: 'Mal Pelayanan Publik',
                        note: '',
                        hours: '',
                        rate: 96,
                        badgeClass: 'bg-[#E5F5ED] text-[#073D30]',
                        zoneLabel: 'Aman',
                        photo: '',
                    };
                },

                init() {
                    const pins = this.currentPins();
                    if (pins.length > 0) this.activePinKey = pins[0].key;

                    const boot = () => this.mountMap();
                    if (window.L) {
                        this.$nextTick(boot);
                    } else {
                        window.addEventListener('sakpintu:leaflet-ready', boot, { once: true });
                    }
                },

                mountMap() {
                    if (this.map || !this.$refs.homeMapCanvas || !window.L) return;
                    const c = this.cityCenters[this.selectedCity] || this.cityCenters.Semarang;

                    this.map = window.L.map(this.$refs.homeMapCanvas, {
                        center: c.center,
                        zoom: c.zoom,
                        zoomControl: false,
                        attributionControl: false,
                        scrollWheelZoom: false,
                        doubleClickZoom: false,
                        boxZoom: false,
                        dragging: true,
                    });

                    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                    }).addTo(this.map);

                    this.renderCityPins();
                },

                renderCityPins() {
                    if (!this.map || !window.L) return;
                    this.markers.forEach((m) => m.remove());
                    this.markers = [];
                    if (this.routeLine) {
                        this.routeLine.remove();
                        this.routeLine = null;
                    }

                    const pins = this.currentPins();
                    if (pins.length === 0) return;

                    const coords = pins.map((p) => [p.lat, p.lng]);

                    this.routeLine = window.L.polyline(coords, {
                        color: '#087F5B',
                        weight: 2.5,
                        opacity: 0.45,
                        dashArray: '6 8',
                    }).addTo(this.map);

                    pins.forEach((pin) => {
                        const isActive = pin.key === this.activePinKey;
                        const labelChip = isActive
                            ? `<span style="margin-top:3px;background:#073D30;color:#FAF9F5;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:9999px;white-space:nowrap;box-shadow:0 4px 10px rgba(7,61,48,0.32);border:1px solid rgba(214,164,74,0.65);">${pin.short} · ${pin.rate}%</span>`
                            : '';

                        const html = `
                            <div style="position:relative;display:flex;flex-direction:column;align-items:center;cursor:pointer;transform:${isActive ? 'scale(1.14)' : 'scale(0.96)'};transition:transform 160ms ease;z-index:${isActive ? 60 : 10};">
                                <div style="width:32px;height:32px;border-radius:9999px;background:${isActive ? pin.color : '#fff'};border:3px solid ${isActive ? '#fff' : pin.color};box-shadow:0 6px 14px -3px rgba(20,43,36,0.34);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:10px;color:${isActive ? '#fff' : pin.color};">
                                    ${pin.rate}
                                </div>
                                ${labelChip}
                            </div>
                        `;

                        const icon = window.L.divIcon({
                            html,
                            className: '',
                            iconSize: isActive ? [116, 56] : [36, 36],
                            iconAnchor: isActive ? [58, 18] : [18, 18],
                        });

                        const marker = window.L.marker([pin.lat, pin.lng], { icon, zIndexOffset: isActive ? 500 : 0 }).addTo(this.map);
                        marker.on('click', () => this.focusPin(pin.key));
                        this.markers.push(marker);
                    });

                    const bounds = window.L.latLngBounds(coords);
                    this.map.fitBounds(bounds, {
                        paddingTopLeft: [54, 66],
                        paddingBottomRight: [54, 48],
                        maxZoom: 12.6,
                        animate: false,
                    });
                },

                focusPin(key) {
                    this.activePinKey = key;
                    this.renderCityPins();
                    const pin = this.currentPins().find((p) => p.key === key);
                    if (pin && this.map) {
                        this.map.panTo([pin.lat, pin.lng], { animate: true, duration: 0.35 });
                    }
                },

                switchCity() {
                    const pins = this.currentPins();
                    this.activePinKey = pins[0]?.key || '';
                    if (!this.map) return;
                    this.renderCityPins();
                },
            }));
        });
    </script>
    @endpush
@endsection
