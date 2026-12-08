import * as maplibregl from 'maplibre-gl';
import maplibreWorkerUrl from 'maplibre-gl/dist/maplibre-gl-worker.mjs?url';
import 'maplibre-gl/dist/maplibre-gl.css';

if (typeof maplibregl.setWorkerUrl === 'function') {
    maplibregl.setWorkerUrl(maplibreWorkerUrl);
}

const OPENFREEMAP_LIBERTY = 'https://tiles.openfreemap.org/styles/liberty';

export class Sakpintu3DMap {
    constructor(container, { onOfficeClick, onRotate } = {}) {
        this.container = container;
        this.onOfficeClick = onOfficeClick;
        this.onRotate = onRotate;
        this.map = null;
        this.loaded = false;
        this.markers = [];
        this.vehicleMarker = null;
        this.pendingRoute = null;
    }

    async init({ lat, lng, zoom = 13.5 }) {
        if (this.map) return;

        return new Promise((resolve) => {
            this.map = new maplibregl.Map({
                container: this.container,
                style: OPENFREEMAP_LIBERTY,
                center: [lng, lat],
                zoom: Math.max(11, Math.min(17.5, zoom)),
                pitch: 52,
                bearing: -18,
                antialias: true,
                attributionControl: false,
            });

            this.map.on('load', () => {
                this.loaded = true;
                this.add3DBuildingsLayer();
                this.addRouteLayer();
                if (this.pendingRoute) {
                    this.setRouteGeoJson(this.pendingRoute);
                    this.pendingRoute = null;
                }
                this.onRotate?.(this.map.getBearing(), this.map.getPitch());
                resolve();
            });

            this.map.on('rotate', () => {
                this.onRotate?.(this.map.getBearing(), this.map.getPitch());
            });

            this.map.on('pitch', () => {
                this.onRotate?.(this.map.getBearing(), this.map.getPitch());
            });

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
            if (!style?.layers || !style.sources?.openmaptiles) return;

            let labelLayerId;
            for (const layer of style.layers) {
                if (layer.type === 'symbol' && layer.layout?.['text-field']) {
                    labelLayerId = layer.id;
                    break;
                }
            }

            if (!this.map.getLayer('sakpintu-3d-buildings')) {
                this.map.addLayer(
                    {
                        id: 'sakpintu-3d-buildings',
                        source: 'openmaptiles',
                        'source-layer': 'building',
                        type: 'fill-extrusion',
                        minzoom: 13.0,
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
                            'fill-extrusion-opacity': 0.85,
                        },
                    },
                    labelLayerId
                );
            }
        } catch {}
    }

    addRouteLayer() {
        if (!this.map || this.map.getSource('sakpintu-3d-route')) return;
        this.map.addSource('sakpintu-3d-route', {
            type: 'geojson',
            data: { type: 'FeatureCollection', features: [] },
        });
        this.map.addLayer({
            id: 'sakpintu-3d-route-casing',
            type: 'line',
            source: 'sakpintu-3d-route',
            layout: { 'line-join': 'round', 'line-cap': 'round' },
            paint: { 'line-color': '#FFFFFF', 'line-width': 8, 'line-opacity': 0.9 },
        });
        this.map.addLayer({
            id: 'sakpintu-3d-route-line',
            type: 'line',
            source: 'sakpintu-3d-route',
            layout: { 'line-join': 'round', 'line-cap': 'round' },
            paint: { 'line-color': '#1D70B8', 'line-width': 4.5, 'line-opacity': 0.95 },
        });
    }

    setView({ lat, lng, zoom }) {
        if (!this.map) return;
        this.map.jumpTo({
            center: [lng, lat],
            zoom: Math.max(10, Math.min(18, zoom)),
        });
    }

    getView() {
        if (!this.map) return null;
        const c = this.map.getCenter();
        return { lat: c.lat, lng: c.lng, zoom: Math.round(this.map.getZoom()) };
    }

    zoomIn() {
        this.map?.zoomIn();
    }

    zoomOut() {
        this.map?.zoomOut();
    }

    resetNorth() {
        if (!this.map) return;
        this.map.easeTo({
            bearing: 0,
            pitch: 0,
            duration: 500,
        });
    }

    getBearing() {
        return this.map ? this.map.getBearing() : 0;
    }

    resize() {
        this.map?.resize();
    }

    setMarkers(offices, journeySteps = null) {
        if (!this.map) return;
        this.markers.forEach((m) => m.remove());
        this.markers = [];

        const stepByOfficeId = {};
        if (Array.isArray(journeySteps)) {
            journeySteps.forEach((st) => {
                stepByOfficeId[st.office.id] = st.step;
            });
        }

        const list = Array.isArray(journeySteps) ? journeySteps.map((s) => s.office) : offices;
        const colorHex = (level) => (level === 'green' ? '#16A34A' : level === 'yellow' ? '#EAB308' : level === 'red' ? '#DC2626' : '#111827');

        list.forEach((office) => {
            const stepNum = stepByOfficeId[office.id];
            const el = document.createElement('button');
            el.type = 'button';
            el.style.cssText = `
                width:${stepNum ? 32 : 24}px;
                height:${stepNum ? 32 : 24}px;
                border-radius:9999px;
                background:${colorHex(office.radar_level)};
                color:#FFFFFF;
                border:2.5px solid #FFFFFF;
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:800;
                font-size:12px;
                cursor:pointer;
                box-shadow:0 6px 14px rgba(0,0,0,0.28);
            `;
            el.innerHTML = stepNum ? `${stepNum}` : '<span style="width:7px;height:7px;border-radius:9999px;background:#FFFFFF;"></span>';
            el.addEventListener('click', () => this.onOfficeClick?.(office));

            const marker = new maplibregl.Marker({ element: el, anchor: 'center' })
                .setLngLat([office.lng, office.lat])
                .addTo(this.map);
            this.markers.push(marker);
        });
    }

    setRouteGeoJson(geometry) {
        if (!this.map) return;
        const src = this.map.getSource('sakpintu-3d-route');
        if (!src) {
            this.pendingRoute = geometry;
            return;
        }
        if (!geometry) {
            src.setData({ type: 'FeatureCollection', features: [] });
            return;
        }
        src.setData({
            type: 'FeatureCollection',
            features: [{ type: 'Feature', geometry }],
        });
    }

    setVehiclePosition(lat, lng, html) {
        if (!this.map) return;
        if (!this.vehicleMarker) {
            const el = document.createElement('div');
            el.innerHTML = html;
            this.vehicleMarker = new maplibregl.Marker({ element: el, anchor: 'center' })
                .setLngLat([lng, lat])
                .addTo(this.map);
        } else {
            this.vehicleMarker.getElement().innerHTML = html;
            this.vehicleMarker.setLngLat([lng, lat]);
        }
    }

    clearVehicle() {
        this.vehicleMarker?.remove();
        this.vehicleMarker = null;
    }

    destroy() {
        this.clearVehicle();
        this.markers.forEach((m) => m.remove());
        this.markers = [];
        this.map?.remove();
        this.map = null;
        this.loaded = false;
    }
}

window.createSakpintu3DMap = (container, opts) => new Sakpintu3DMap(container, opts);
