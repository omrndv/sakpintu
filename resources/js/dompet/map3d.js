import * as maplibregl from 'maplibre-gl';
import maplibreWorkerUrl from 'maplibre-gl/dist/maplibre-gl-worker.mjs?url';
import 'maplibre-gl/dist/maplibre-gl.css';

if (typeof maplibregl.setWorkerUrl === 'function') {
    maplibregl.setWorkerUrl(maplibreWorkerUrl);
}

const OPENFREEMAP_LIBERTY = 'https://tiles.openfreemap.org/styles/liberty';

function getLngLat(office) {
    const lng = Number(office?.lng ?? office?.longitude);
    const lat = Number(office?.lat ?? office?.latitude);
    return [lng, lat];
}

export class Map3DController {
    constructor(container, { onStepClick } = {}) {
        this.container = container;
        this.onStepClick = onStepClick;
        this.map = null;
        this.loaded = false;
        this.markers = [];
        this.flythroughTimers = [];
        this.currentPlan = null;
        this.activeIndex = 0;
        this.completedIds = new Set();
        this.currentHour = 9;
    }

    async init(home) {
        if (this.map) return;

        return new Promise((resolve) => {
            this.map = new maplibregl.Map({
                container: this.container,
                style: OPENFREEMAP_LIBERTY,
                center: [home.lng, home.lat],
                zoom: 13.8,
                pitch: 52,
                bearing: -18,
                antialias: true,
                attributionControl: false,
            });

            this.map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');

            this.map.on('load', () => {
                this.loaded = true;
                this.add3DBuildingsLayer();
                this.addRouteLayers();
                resolve();
            });

            // Safety fallback so UI never hangs if external tiles are slow
            setTimeout(() => {
                if (!this.loaded) {
                    this.loaded = true;
                    resolve();
                }
            }, 3500);
        });
    }

    add3DBuildingsLayer() {
        try {
            const style = this.map.getStyle();
            if (!style || !style.layers) return;

            let labelLayerId;
            for (const layer of style.layers) {
                if (layer.type === 'symbol' && layer.layout && layer.layout['text-field']) {
                    labelLayerId = layer.id;
                    break;
                }
            }

            if (!this.map.getLayer('sakpintu-3d-buildings') && style.sources?.openmaptiles) {
                this.map.addLayer(
                    {
                        id: 'sakpintu-3d-buildings',
                        source: 'openmaptiles',
                        'source-layer': 'building',
                        type: 'fill-extrusion',
                        minzoom: 13.2,
                        paint: {
                            'fill-extrusion-color': [
                                'interpolate',
                                ['linear'],
                                ['coalesce', ['get', 'render_height'], 12],
                                0, '#E5E7EB',
                                25, '#CBD5E1',
                                80, '#94A3B8',
                            ],
                            'fill-extrusion-height': ['coalesce', ['get', 'render_height'], 12],
                            'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], 0],
                            'fill-extrusion-opacity': 0.82,
                        },
                    },
                    labelLayerId
                );
            }
        } catch {
            // Gracefully ignore if vector style omits openmaptiles source
        }
    }

    addRouteLayers() {
        if (!this.map.getSource('route-main')) {
            this.map.addSource('route-main', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] },
            });
            this.map.addLayer({
                id: 'route-main-casing',
                type: 'line',
                source: 'route-main',
                layout: { 'line-join': 'round', 'line-cap': 'round' },
                paint: { 'line-color': '#FFFFFF', 'line-width': 9, 'line-opacity': 0.9 },
            });
            this.map.addLayer({
                id: 'route-main-line',
                type: 'line',
                source: 'route-main',
                layout: { 'line-join': 'round', 'line-cap': 'round' },
                paint: { 'line-color': '#00703C', 'line-width': 5, 'line-opacity': 0.95 },
            });
        }

        if (!this.map.getSource('route-rejected')) {
            this.map.addSource('route-rejected', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] },
            });
            this.map.addLayer({
                id: 'route-rejected-line',
                type: 'line',
                source: 'route-rejected',
                layout: { 'line-join': 'round', 'line-cap': 'round' },
                paint: {
                    'line-color': '#D4351C',
                    'line-width': 5,
                    'line-dasharray': [2, 2],
                    'line-opacity': 0.95,
                },
            });
        }

        if (!this.map.getSource('route-replan')) {
            this.map.addSource('route-replan', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] },
            });
            this.map.addLayer({
                id: 'route-replan-line',
                type: 'line',
                source: 'route-replan',
                layout: { 'line-join': 'round', 'line-cap': 'round' },
                paint: { 'line-color': '#1D70B8', 'line-width': 5.5, 'line-opacity': 0.98 },
            });
        }
    }

    async renderPlan(plan, { activeIndex = 0, completedIds = [], hour = 9 } = {}) {
        if (!this.map) return;
        this.currentPlan = plan;
        this.activeIndex = activeIndex;
        this.completedIds = new Set(completedIds);
        this.currentHour = hour;

        this.clearMarkers();
        this.clearReplanLayers();

        // Home marker
        const homeEl = document.createElement('div');
        homeEl.className = 'flex items-center gap-1 rounded-full border-2 border-white bg-[#0B0C0C] px-2.5 py-1 text-[11px] font-bold text-white shadow-lg';
        homeEl.innerHTML = '<span>Rumah</span>';
        const homeMarker = new maplibregl.Marker({ element: homeEl })
            .setLngLat([plan.home.lng, plan.home.lat])
            .addTo(this.map);
        this.markers.push(homeMarker);

        const waypoints = [[plan.home.lng, plan.home.lat]];

        plan.steps.forEach((step, idx) => {
            const office = step.office;
            const coords = getLngLat(office);
            waypoints.push(coords);

            const isDone = this.completedIds.has(step.id);
            const isActive = idx === this.activeIndex && !isDone;
            const isLocked = idx > this.activeIndex && !isDone;
            const isClosed = step.close_hour < 24 && (this.currentHour < step.open_hour || this.currentHour >= step.close_hour);

            const el = document.createElement('button');
            el.type = 'button';
            el.style.cursor = 'pointer';
            el.className = 'group relative flex flex-col items-center focus:outline-none';

            const bg = isDone
                ? '#005A30'
                : isClosed
                    ? '#6F777B'
                    : isActive
                        ? '#00703C'
                        : '#0B0C0C';

            const opacity = isClosed ? '0.52' : isLocked ? '0.78' : '1';
            const badgeText = isDone ? '✓' : isLocked ? `🔒 ${step.order}` : `${step.order}`;

            el.innerHTML = `
                ${isActive ? '<span style="position:absolute;inset:-6px;border-radius:9999px;background:rgba(0,112,60,0.28);animation:ping 1.5s cubic-bezier(0,0,0.2,1) infinite;"></span>' : ''}
                <div style="position:relative;display:flex;align-items:center;gap:5px;border-radius:9999px;border:2px solid #FFFFFF;background:${bg};color:#FFFFFF;padding:5px 10px;font-size:11px;font-weight:700;box-shadow:0 8px 20px rgba(11,12,12,0.28);opacity:${opacity};white-space:nowrap;">
                    <span>${badgeText}</span>
                    <span>${step.card_label}</span>
                    ${isClosed ? '<span style="background:#D4351C;padding:1px 5px;border-radius:9999px;font-size:9px;">Tutup</span>' : ''}
                </div>
            `;

            el.addEventListener('click', () => {
                this.flyToOffice(office, 15.6);
                this.onStepClick?.(idx);
            });

            const m = new maplibregl.Marker({ element: el, anchor: 'bottom' })
                .setLngLat(coords)
                .addTo(this.map);
            this.markers.push(m);
        });

        await this.drawOSRMRoute('route-main', waypoints);
        this.fitAll(waypoints);
    }

    async drawOSRMRoute(sourceId, coords) {
        if (!this.map?.getSource(sourceId) || coords.length < 2) return;

        let lineCoords = coords;
        try {
            const coordStr = coords.map((c) => `${c[0]},${c[1]}`).join(';');
            const ctrl = new AbortController();
            const timer = setTimeout(() => ctrl.abort(), 3500);
            const res = await fetch(
                `https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson`,
                { signal: ctrl.signal }
            );
            clearTimeout(timer);
            const json = await res.json();
            if (json?.routes?.[0]?.geometry?.coordinates?.length > 1) {
                lineCoords = json.routes[0].geometry.coordinates;
            }
        } catch {
            // Keep direct fallback polyline
        }

        this.map.getSource(sourceId).setData({
            type: 'FeatureCollection',
            features: [
                {
                    type: 'Feature',
                    geometry: { type: 'LineString', coordinates: lineCoords },
                },
            ],
        });
    }

    async triggerReplan(fromCoord, rejectedOffice, altOffice) {
        if (!this.map) return;

        const rejCoords = getLngLat(rejectedOffice);
        const altCoords = getLngLat(altOffice);

        // 1. Show rejected segment in dashed GOV.UK red
        await this.drawOSRMRoute('route-rejected', [fromCoord, rejCoords]);

        // 2. Branch to alternative office in bright GOV.UK blue
        await this.drawOSRMRoute('route-replan', [fromCoord, altCoords]);

        // 3. Drop glowing alternative marker
        const el = document.createElement('div');
        el.innerHTML = `
            <div style="display:flex;align-items:center;gap:5px;border-radius:9999px;border:2px solid #FFFFFF;background:#1D70B8;color:#FFFFFF;padding:6px 11px;font-size:11px;font-weight:800;box-shadow:0 10px 24px rgba(29,112,184,0.45);white-space:nowrap;">
                <span>JALUR BARU: ${altOffice.name.slice(0, 26)}</span>
            </div>
        `;
        const altMarker = new maplibregl.Marker({ element: el, anchor: 'bottom' })
            .setLngLat(altCoords)
            .addTo(this.map);
        this.markers.push(altMarker);

        // 4. Fly camera dramatically to new office
        this.flyToOffice(altOffice, 15.6, 25);
    }

    clearReplanLayers() {
        const empty = { type: 'FeatureCollection', features: [] };
        this.map?.getSource('route-rejected')?.setData(empty);
        this.map?.getSource('route-replan')?.setData(empty);
    }

    flyToOffice(office, zoom = 15.5, bearing = -15) {
        if (!this.map || !office) return;
        const coords = getLngLat(office);
        if (Number.isNaN(coords[0]) || Number.isNaN(coords[1])) return;
        this.map.flyTo({
            center: coords,
            zoom,
            pitch: 58,
            bearing,
            duration: 1700,
            essential: true,
        });
    }

    fitAll(waypoints) {
        if (!this.map || waypoints.length === 0) return;
        if (waypoints.length === 1) {
            this.map.flyTo({ center: waypoints[0], zoom: 14.5, pitch: 48, duration: 900 });
            return;
        }
        const bounds = new maplibregl.LngLatBounds();
        waypoints.forEach((pt) => bounds.extend(pt));
        this.map.fitBounds(bounds, { padding: 70, pitch: 48, bearing: -15, duration: 1100, maxZoom: 15 });
    }

    playFutureFlythrough(plan, { onCaption, onFinish } = {}) {
        this.stopFlythrough();
        if (!this.map || !plan?.steps?.length) {
            onFinish?.();
            return;
        }

        const totalSteps = plan.steps.length;
        const stepMs = Math.max(2600, Math.floor(16000 / totalSteps));

        // 0s: Home departure
        onCaption?.({
            badge: 'PUTAR MASA DEPAN · 00:00',
            title: `Berangkat dari ${plan.home.label}`,
            body: `Total ${totalSteps} titik misi • Estimasi ${plan.total_days} hari kerja`,
            warning: null,
            progress: 8,
        });
        this.map.flyTo({
            center: [plan.home.lng, plan.home.lat],
            zoom: 14.6,
            pitch: 56,
            bearing: -25,
            duration: 1400,
            essential: true,
        });

        plan.steps.forEach((step, idx) => {
            const t = setTimeout(() => {
                const pct = Math.round(((idx + 1) / (totalSteps + 1)) * 100);
                onCaption?.({
                    badge: `TAHAP ${step.order} · ${step.eta_start} WIB`,
                    title: `${step.title} - ${step.office.name}`,
                    body: `${step.fee} • Estimasi ~${step.duration_min} menit`,
                    warning: step.radar_warning,
                    progress: pct,
                });
                this.flyToOffice(step.office, 15.8, -20 + idx * 28);
            }, 1800 + idx * stepMs);
            this.flythroughTimers.push(t);
        });

        // Final overview
        const endTimer = setTimeout(() => {
            const waypoints = [[plan.home.lng, plan.home.lat], ...plan.steps.map((s) => getLngLat(s.office))];
            this.fitAll(waypoints);
            onCaption?.({
                badge: 'PRATINJAU SELESAI',
                title: 'Rute siap dijalankan - Penuhkan lagi dompetmu!',
                body: 'Lanjut ke Mode Satu Jempol saat Anda sudah mulai berangkat.',
                warning: null,
                progress: 100,
            });
            onFinish?.();
        }, 1800 + totalSteps * stepMs + 800);
        this.flythroughTimers.push(endTimer);
    }

    stopFlythrough() {
        this.flythroughTimers.forEach((id) => clearTimeout(id));
        this.flythroughTimers = [];
    }

    clearMarkers() {
        this.markers.forEach((m) => m.remove());
        this.markers = [];
    }

    resize() {
        this.map?.resize();
    }

    destroy() {
        this.stopFlythrough();
        this.clearMarkers();
        this.map?.remove();
        this.map = null;
    }
}
