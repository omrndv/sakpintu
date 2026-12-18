import * as maplibregl from 'maplibre-gl';
import maplibreWorkerUrl from 'maplibre-gl/dist/maplibre-gl-worker.mjs?url';
import 'maplibre-gl/dist/maplibre-gl.css';
import { Sakpintu3DSceneLayer } from './maps-3d-scene.js';

if (typeof maplibregl.setWorkerUrl === 'function') {
    maplibregl.setWorkerUrl(maplibreWorkerUrl);
}

const OPENFREEMAP_LIBERTY = 'https://tiles.openfreemap.org/styles/liberty';

const RASTER_FALLBACK_STYLE = {
    version: 8,
    sources: {
        osm: {
            type: 'raster',
            tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
            tileSize: 256,
            attribution: '&copy; OpenStreetMap contributors',
        },
    },
    layers: [
        {
            id: 'osm-tiles',
            type: 'raster',
            source: 'osm',
            minzoom: 0,
            maxzoom: 19,
        },
    ],
};

function haversineMeters([lng1, lat1], [lng2, lat2]) {
    const R = 6371000;
    const toRad = (d) => (d * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function bearingDegrees([lng1, lat1], [lng2, lat2]) {
    const toRad = (d) => (d * Math.PI) / 180;
    const toDeg = (r) => (r * 180) / Math.PI;
    const phi1 = toRad(lat1);
    const phi2 = toRad(lat2);
    const dLon = toRad(lng2 - lng1);
    const y = Math.sin(dLon) * Math.cos(phi2);
    const x = Math.cos(phi1) * Math.sin(phi2) - Math.sin(phi1) * Math.cos(phi2) * Math.cos(dLon);
    return (toDeg(Math.atan2(y, x)) + 360) % 360;
}

function shortestAngleDiff(fromDeg, toDeg) {
    return ((toDeg - fromDeg + 540) % 360) - 180;
}

export class SakpintuReal3DMap {
    constructor(container, opts = {}) {
        this.container = container;
        this.onOfficeClick = opts.onOfficeClick;
        this.onRotate = opts.onRotate;
        this.onRideProgress = opts.onRideProgress;
        this.onRideArrive = opts.onRideArrive;

        this.map = null;
        this.threeLayer = null;
        this.loaded = false;
        this.active = true;
        this.markers = [];

        this.pendingRoute = null;
        this.pendingOffices = null;
        this.pendingJourneySteps = null;
        this.pendingSelectedId = null;

        this.theme = 'day';
        this.cameraMode = 'chase';
        this.vehicleMode = 'motor';
        this.rideSpeedMultiplier = 1;
        this.zoomOffset = 0;

        this.rideCoords = [];
        this.rideCumDist = [];
        this.rideTotalDist = 0;
        this.rideProgress = 0;
        this.rideActive = false;
        this.ridePaused = false;
        this.rideTargetOffice = null;
        this.rideFrameId = null;
        this.rideLastTs = null;
        this.prevBearing = 0;
        this.smoothCamCenter = null;
        this.smoothCamBearing = 0;
        this.smoothCamZoom = 17.0;
        this.orbitFrameId = null;
    }

    async init({ lat = -6.9932, lng = 110.4203, zoom = 16.8, targetOffice = null } = {}) {
        if (this.map) {
            this.map.resize();
            if (targetOffice) this.flyToOffice(targetOffice);
            return;
        }

        const cLat = targetOffice ? Number(targetOffice.lat) : lat;
        const cLng = targetOffice ? Number(targetOffice.lng) : lng;

        this.container.innerHTML = '';

        const loadingBadge = document.createElement('div');
        loadingBadge.setAttribute('aria-live', 'polite');
        loadingBadge.style.cssText = 'position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);z-index:20;pointer-events:none;display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:9999px;background:rgba(255,255,255,0.95);border:1px solid rgba(23,25,26,0.1);box-shadow:0 4px 14px rgba(23,25,26,0.08);font-size:12px;font-weight:500;color:#17191A;';
        loadingBadge.innerHTML = '<span style="width:12px;height:12px;border:1.5px solid rgba(0,112,60,0.25);border-top-color:#00703C;border-radius:9999px;animation:spin 0.8s linear infinite;"></span><span>Memuat peta 3D...</span>';
        this.container.appendChild(loadingBadge);
        const removeLoadingBadge = () => {
            if (loadingBadge.parentNode) loadingBadge.remove();
        };

        let styleToUse = RASTER_FALLBACK_STYLE;
        try {
            const ctrl = new AbortController();
            const timer = setTimeout(() => ctrl.abort(), 3200);
            const probe = await fetch(OPENFREEMAP_LIBERTY, { signal: ctrl.signal });
            clearTimeout(timer);
            if (probe.ok) {
                styleToUse = await probe.json();
            }
        } catch {
            styleToUse = RASTER_FALLBACK_STYLE;
        }

        return new Promise((resolve) => {
            this.map = new maplibregl.Map({
                container: this.container,
                style: styleToUse,
                center: [cLng, cLat],
                zoom: Math.max(15.5, Math.min(18.0, zoom)),
                pitch: 66,
                bearing: -18,
                maxPitch: 75,
                antialias: true,
                attributionControl: false,
            });

            this.threeLayer = new Sakpintu3DSceneLayer({
                originLng: cLng,
                originLat: cLat,
            });

            const finalizeLoad = () => {
                if (this.loaded) return;
                this.loaded = true;
                removeLoadingBadge();
                this.add3DBuildingsLayer();
                this.addRouteLayers();
                if (!this.map.getLayer(this.threeLayer.id)) {
                    this.map.addLayer(this.threeLayer);
                }
                this.threeLayer.setShowRadarDomes(true);
                this.threeLayer.applyTheme(this.theme);
                if (this.pendingOffices) {
                    this.setMarkers(this.pendingOffices, this.pendingJourneySteps, this.pendingSelectedId);
                }
                if (this.pendingRoute) {
                    this.setRouteGeoJson(this.pendingRoute);
                }
                this.onRotate?.(this.map.getBearing(), this.map.getPitch());
                resolve();
            };

            this.map.on('load', finalizeLoad);
            this.map.on('error', () => {
                if (!this.loaded) finalizeLoad();
            });
            this.map.on('rotate', () => {
                this.onRotate?.(this.map.getBearing(), this.map.getPitch());
            });

            setTimeout(() => finalizeLoad(), 3600);
        });
    }

    add3DBuildingsLayer() {
        try {
            const style = this.map?.getStyle();
            if (!style?.layers || !style.sources?.openmaptiles) return;

            for (const layer of style.layers) {
                if (layer.id === 'building-3d' || (layer['source-layer'] === 'building' && layer.type === 'fill-extrusion' && layer.id !== 'sakpintu-3d-buildings')) {
                    try { this.map.setLayoutProperty(layer.id, 'visibility', 'none'); } catch {}
                }
            }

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
                        minzoom: 12.2,
                        paint: {
                            'fill-extrusion-color': [
                                'interpolate',
                                ['linear'],
                                ['coalesce', ['get', 'render_height'], 10],
                                0, '#EDF5F0',
                                12, '#CDE4D7',
                                32, '#9CC9B3',
                                75, '#6FA890',
                            ],
                            'fill-extrusion-height': ['max', 7, ['coalesce', ['get', 'render_height'], 10]],
                            'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], 0],
                            'fill-extrusion-opacity': 0.9,
                        },
                    },
                    labelLayerId
                );
            }
        } catch {}
    }

    addRouteLayers() {
        try {
            if (!this.map.getSource('sakpintu-3d-route')) {
                this.map.addSource('sakpintu-3d-route', {
                    type: 'geojson',
                    data: { type: 'FeatureCollection', features: [] },
                });
            }
            if (!this.map.getLayer('sakpintu-3d-route-glow')) {
                this.map.addLayer({
                    id: 'sakpintu-3d-route-glow',
                    type: 'line',
                    source: 'sakpintu-3d-route',
                    layout: { 'line-join': 'round', 'line-cap': 'round' },
                    paint: {
                        'line-color': '#34D399',
                        'line-width': 14,
                        'line-opacity': 0.42,
                    },
                });
            }
            if (!this.map.getLayer('sakpintu-3d-route-line')) {
                this.map.addLayer({
                    id: 'sakpintu-3d-route-line',
                    type: 'line',
                    source: 'sakpintu-3d-route',
                    layout: { 'line-join': 'round', 'line-cap': 'round' },
                    paint: {
                        'line-color': '#059669',
                        'line-width': 6,
                        'line-opacity': 0.96,
                    },
                });
            }
        } catch {}
    }

    setTheme(themeName = 'day') {
        this.theme = ['day', 'sunset', 'night'].includes(themeName) ? themeName : 'day';
        this.threeLayer?.applyTheme(this.theme);
    }

    setVehicleMode(mode = 'motor') {
        this.vehicleMode = mode;
        this.threeLayer?.setVehicleMode(mode);
    }

    setCameraMode(mode = 'chase') {
        this.cameraMode = ['chase', 'drone', 'orbit'].includes(mode) ? mode : 'chase';
        this.zoomOffset = 0;
        if (this.cameraMode === 'orbit') {
            this.startOrbitLoop();
        } else {
            this.stopOrbitLoop();
            if (this.map) {
                const targetZoom = this.cameraMode === 'drone' ? 15.4 : 17.0;
                const targetPitch = this.cameraMode === 'drone' ? 52 : 68;
                this.map.easeTo({ pitch: targetPitch, zoom: targetZoom, duration: 480 });
            }
        }
    }

    startOrbitLoop() {
        this.stopOrbitLoop();
        if (this.map) {
            this.map.easeTo({ pitch: 60, zoom: 16.0, duration: 450 });
        }
        const step = () => {
            if (!this.active || this.cameraMode !== 'orbit' || !this.map) {
                this.orbitFrameId = null;
                return;
            }
            this.map.setBearing((this.map.getBearing() + 0.18) % 360);
            this.orbitFrameId = requestAnimationFrame(step);
        };
        this.orbitFrameId = requestAnimationFrame(step);
    }

    stopOrbitLoop() {
        if (this.orbitFrameId) {
            cancelAnimationFrame(this.orbitFrameId);
            this.orbitFrameId = null;
        }
    }

    setActive(active) {
        this.active = Boolean(active);
        this.threeLayer?.setPaused(!this.active);
        if (this.active) {
            this.map?.resize();
            if (this.rideActive && !this.ridePaused) {
                this.rideLastTs = null;
                this.startRideLoop();
            }
        } else {
            this.stopOrbitLoop();
            if (this.rideFrameId) {
                cancelAnimationFrame(this.rideFrameId);
                this.rideFrameId = null;
            }
        }
    }

    setMarkers(offices = [], journeySteps = null, selectedOfficeId = null) {
        this.pendingOffices = offices;
        this.pendingJourneySteps = journeySteps;
        this.pendingSelectedId = selectedOfficeId;

        if (!this.map || !this.loaded) return;

        this.threeLayer?.setOffices(offices, selectedOfficeId);
        this.threeLayer?.setJourneySteps(journeySteps);

        this.markers.forEach((m) => m.remove());
        this.markers = [];

        (offices || []).forEach((office) => {
            const lat = Number(office.lat);
            const lng = Number(office.lng);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

            const isSelected = String(office.id) === String(selectedOfficeId);
            const color = office.radar_level === 'green' ? '#059669' : (office.radar_level === 'yellow' ? '#D97706' : '#DC2626');
            const el = document.createElement('button');
            el.type = 'button';
            el.className = `sakpintu-3d-marker-wrap ${isSelected ? 'is-selected' : ''}`;
            el.setAttribute('aria-label', office.name);
            el.innerHTML = `
                <div class="sakpintu-3d-marker-label">${office.name}</div>
                <div class="sakpintu-3d-marker-head" style="width:${isSelected ? 38 : 30}px;height:${isSelected ? 38 : 30}px;background:#ffffff;border:2.5px solid ${color};box-shadow:0 8px 18px rgba(15,23,42,0.28);">
                    <span style="width:10px;height:10px;border-radius:9999px;background:${color};"></span>
                </div>
                <div class="sakpintu-3d-marker-stem" style="background:${color};"></div>
                <div class="sakpintu-3d-marker-base" style="background:${color};"></div>
            `;
            el.addEventListener('click', (ev) => {
                ev.stopPropagation();
                this.onOfficeClick?.(office);
            });

            const m = new maplibregl.Marker({ element: el, anchor: 'bottom' })
                .setLngLat([lng, lat])
                .addTo(this.map);
            this.markers.push(m);
        });
    }

    setRouteGeoJson(geometry) {
        this.pendingRoute = geometry;
        if (!this.map || !this.loaded) return;
        const src = this.map.getSource('sakpintu-3d-route');
        if (src) {
            src.setData(
                geometry
                    ? { type: 'Feature', geometry }
                    : { type: 'FeatureCollection', features: [] }
            );
        }
    }

    startRideSimulation(coordsLngLat = [], { mode = 'motor', targetOffice = null, cameraMode = 'chase', speed = 1 } = {}) {
        this.vehicleMode = mode;
        this.rideSpeedMultiplier = speed === 2 ? 2 : 1;
        this.rideTargetOffice = targetOffice;
        this.zoomOffset = 0;
        if (cameraMode) this.cameraMode = ['chase', 'drone', 'orbit'].includes(cameraMode) ? cameraMode : 'chase';

        let coords = Array.isArray(coordsLngLat) && coordsLngLat.length >= 2 ? coordsLngLat : [];
        if (coords.length < 2 && targetOffice) {
            const toLng = Number(targetOffice.lng);
            const toLat = Number(targetOffice.lat);
            const startLng = toLng - 0.0065;
            const startLat = toLat - 0.0055;
            coords = [
                [startLng, startLat],
                [(startLng + toLng) / 2, (startLat + toLat) / 2 + 0.001],
                [toLng, toLat],
            ];
        }
        if (coords.length < 2) return false;

        this.rideCoords = coords;
        this.rideCumDist = [0];
        let total = 0;
        for (let i = 1; i < coords.length; i += 1) {
            total += haversineMeters(coords[i - 1], coords[i]);
            this.rideCumDist.push(total);
        }
        this.rideTotalDist = Math.max(50, total);
        this.rideProgress = 0;
        this.rideActive = true;
        this.ridePaused = false;
        this.rideLastTs = null;

        const [lng0, lat0] = coords[0];
        const b0 = bearingDegrees(coords[0], coords[1]);
        this.prevBearing = b0;
        this.smoothCamCenter = [lng0, lat0];
        this.smoothCamBearing = b0;
        this.smoothCamZoom = this.cameraMode === 'drone' ? 15.4 : 17.0;

        this.threeLayer?.setOrigin(lng0, lat0);
        this.threeLayer?.spawnVehicleAt(lat0, lng0, mode, b0);
        const [endLng, endLat] = coords[coords.length - 1];
        this.threeLayer?.showArrivalPortalAt(endLat, endLng, false);

        if (this.map) {
            this.map.jumpTo({
                center: [lng0, lat0],
                zoom: this.smoothCamZoom,
                pitch: this.cameraMode === 'drone' ? 52 : 68,
                bearing: b0,
            });
        }

        if (this.cameraMode === 'orbit') this.startOrbitLoop();
        this.startRideLoop();
        return true;
    }

    sampleAlongRoute(progress) {
        const targetDist = Math.max(0, Math.min(1, progress)) * this.rideTotalDist;
        let idx = 0;
        while (idx < this.rideCumDist.length - 2 && this.rideCumDist[idx + 1] < targetDist) {
            idx += 1;
        }
        const dStart = this.rideCumDist[idx];
        const dEnd = this.rideCumDist[idx + 1] || dStart + 1;
        const frac = Math.max(0, Math.min(1, (targetDist - dStart) / Math.max(0.01, dEnd - dStart)));
        const p1 = this.rideCoords[idx];
        const p2 = this.rideCoords[idx + 1] || p1;
        return {
            lng: p1[0] + (p2[0] - p1[0]) * frac,
            lat: p1[1] + (p2[1] - p1[1]) * frac,
            bearing: bearingDegrees(p1, p2),
        };
    }

    startRideLoop() {
        if (this.rideFrameId) cancelAnimationFrame(this.rideFrameId);
        const tick = (ts) => {
            if (!this.active || !this.rideActive || this.ridePaused) {
                this.rideFrameId = null;
                return;
            }
            const dt = this.rideLastTs ? Math.min(0.05, (ts - this.rideLastTs) / 1000) : 0.016;
            this.rideLastTs = ts;

            const km = this.rideTotalDist / 1000;
            const paceFactor = this.vehicleMode === 'jalan' ? 14 : (this.vehicleMode === 'mobil' ? 4.8 : 4.2);
            const baseSec = Math.min(72, Math.max(38, km * paceFactor));
            const nextProg = Math.min(1, this.rideProgress + (dt / baseSec) * this.rideSpeedMultiplier);
            const distDeltaMeters = (nextProg - this.rideProgress) * this.rideTotalDist;
            this.rideProgress = nextProg;

            const pose = this.sampleAlongRoute(this.rideProgress);
            const turnDelta = shortestAngleDiff(this.prevBearing, pose.bearing);
            this.prevBearing = pose.bearing;

            this.threeLayer?.updateVehiclePose(pose.lat, pose.lng, pose.bearing, turnDelta, Math.min(1.6, distDeltaMeters * 0.25));

            if (this.map && this.cameraMode !== 'orbit') {
                const posLerp = 1 - Math.exp(-dt * 4.2);
                const rotLerp = 1 - Math.exp(-dt * 2.4);

                if (!this.smoothCamCenter) this.smoothCamCenter = [pose.lng, pose.lat];
                this.smoothCamCenter[0] += (pose.lng - this.smoothCamCenter[0]) * posLerp;
                this.smoothCamCenter[1] += (pose.lat - this.smoothCamCenter[1]) * posLerp;
                this.smoothCamBearing = (this.smoothCamBearing + shortestAngleDiff(this.smoothCamBearing, pose.bearing) * rotLerp + 360) % 360;

                const desiredZoom = (this.cameraMode === 'drone' ? 15.4 : 17.0) + this.zoomOffset;
                const desiredPitch = this.cameraMode === 'drone' ? 52 : 68;
                this.smoothCamZoom += (desiredZoom - this.smoothCamZoom) * posLerp;

                this.map.jumpTo({
                    center: this.smoothCamCenter,
                    zoom: Math.max(13.0, Math.min(18.2, this.smoothCamZoom)),
                    pitch: desiredPitch,
                    ...(this.cameraMode === 'chase' ? { bearing: this.smoothCamBearing } : {}),
                });
            }

            this.onRideProgress?.({
                progress: this.rideProgress,
                remainingRatio: Math.max(0, 1 - this.rideProgress),
            });

            if (this.rideProgress >= 0.999) {
                this.rideActive = false;
                const end = this.rideCoords[this.rideCoords.length - 1];
                if (end) this.threeLayer?.showArrivalPortalAt(end[1], end[0], true);
                this.onRideArrive?.(this.rideTargetOffice);
                this.rideFrameId = null;
                return;
            }

            this.rideFrameId = requestAnimationFrame(tick);
        };
        this.rideFrameId = requestAnimationFrame(tick);
    }

    pauseRideSimulation() {
        this.ridePaused = true;
    }

    resumeRideSimulation() {
        if (!this.rideActive) {
            this.startRideSimulation(this.rideCoords, {
                mode: this.vehicleMode,
                targetOffice: this.rideTargetOffice,
                cameraMode: this.cameraMode,
                speed: this.rideSpeedMultiplier,
            });
            return;
        }
        this.ridePaused = false;
        this.rideLastTs = null;
        this.startRideLoop();
    }

    stopRideSimulation() {
        this.rideActive = false;
        this.ridePaused = false;
        if (this.rideFrameId) {
            cancelAnimationFrame(this.rideFrameId);
            this.rideFrameId = null;
        }
        this.threeLayer?.clearVehicle();
    }

    flyToOffice(office) {
        if (!office || !this.map) return;
        this.rideTargetOffice = office;
        this.threeLayer?.setOrigin(Number(office.lng), Number(office.lat));
        this.map.flyTo({
            center: [Number(office.lng), Number(office.lat)],
            zoom: 17.0,
            pitch: 66,
            duration: 750,
        });
    }

    setView({ lat, lng, zoom = 16.4, pitch = 66 } = {}) {
        if (!this.map || !Number.isFinite(Number(lat)) || !Number.isFinite(Number(lng))) return;
        this.map.jumpTo({ center: [Number(lng), Number(lat)], zoom, pitch });
    }

    getView() {
        if (!this.map) return null;
        const c = this.map.getCenter();
        return { lat: c.lat, lng: c.lng, zoom: this.map.getZoom() };
    }

    zoomIn() {
        this.zoomOffset = Math.min(1.2, this.zoomOffset + 0.45);
        this.map?.zoomIn({ duration: 250 });
    }

    zoomOut() {
        this.zoomOffset = Math.max(-2.5, this.zoomOffset - 0.45);
        this.map?.zoomOut({ duration: 250 });
    }

    resetNorth() {
        this.zoomOffset = 0;
        this.smoothCamBearing = 0;
        this.map?.easeTo({ bearing: 0, pitch: 64, duration: 400 });
    }

    resize() {
        this.map?.resize();
    }

    destroy() {
        this.stopOrbitLoop();
        this.stopRideSimulation();
        this.markers.forEach((m) => m.remove());
        this.markers = [];
        this.map?.remove();
        this.map = null;
        this.loaded = false;
    }
}
