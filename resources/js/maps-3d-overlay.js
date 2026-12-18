import { Sakpintu3DDiorama } from './maps-3d-diorama.js';
import { SakpintuReal3DMap } from './maps-3d-real.js';

/**
 * Dual-Engine 3D Orchestrator for SAKPINTU:
 *  - 'diorama': Sakpintu3DDiorama (Living Animated Architectural 3D City - Ilustrasi Hidup)
 *  - 'real': SakpintuReal3DMap (Real GPS MapLibre + Three.js Extruded 3D City & Route Tracking)
 * Lazily boots each engine on demand and pauses the inactive one at 0% GPU.
 */
export class Sakpintu3DMap {
    constructor(container, opts = {}) {
        this.container = container;
        this.opts = opts;
        this.variant = opts.variant === 'real' ? 'real' : 'diorama';

        this.dioramaHost = document.createElement('div');
        this.dioramaHost.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;';
        this.realHost = document.createElement('div');
        this.realHost.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;display:none;';

        this.container.innerHTML = '';
        this.container.appendChild(this.dioramaHost);
        this.container.appendChild(this.realHost);

        this.dioramaEngine = null;
        this.realEngine = null;

        this.currentOffice = null;
        this.cachedOffices = [];
        this.cachedJourneySteps = null;
        this.cachedRouteGeoJson = null;
        this.lastInitOpts = {};
        this.theme = 'day';
        this.vehicleMode = 'motor';
        this.cameraMode = 'chase';
        this.soundEnabled = true;
        this.rideActive = false;
        this.ridePaused = false;
    }

    activeEngine() {
        return this.variant === 'real' ? this.realEngine : this.dioramaEngine;
    }

    async ensureVariantInitialized(variant, initOpts = {}) {
        if (variant === 'real') {
            if (!this.realEngine) {
                this.realEngine = new SakpintuReal3DMap(this.realHost, {
                    onOfficeClick: this.opts.onOfficeClick,
                    onRotate: this.opts.onRotate,
                    onRideProgress: this.opts.onRideProgress,
                    onRideArrive: this.opts.onRideArrive,
                });
                await this.realEngine.init({ ...this.lastInitOpts, ...initOpts, targetOffice: this.currentOffice || initOpts.targetOffice });
                this.realEngine.setTheme(this.theme);
                this.realEngine.setVehicleMode(this.vehicleMode);
                if (this.cachedOffices.length > 0) {
                    this.realEngine.setMarkers(this.cachedOffices, this.cachedJourneySteps, this.currentOffice?.id ?? null);
                }
                if (this.cachedRouteGeoJson) {
                    this.realEngine.setRouteGeoJson(this.cachedRouteGeoJson);
                }
            } else {
                this.realEngine.setActive(true);
                this.realEngine.resize();
            }
            return this.realEngine;
        }

        if (!this.dioramaEngine) {
            this.dioramaEngine = new Sakpintu3DDiorama(this.dioramaHost, {
                onRideProgress: this.opts.onRideProgress,
                onRideArrive: this.opts.onRideArrive,
                onRotate: this.opts.onRotate,
            });
            this.dioramaEngine.init({ targetOffice: this.currentOffice || initOpts.targetOffice });
            this.dioramaEngine.setTheme(this.theme);
            this.dioramaEngine.setSoundEnabled(this.soundEnabled);
            this.dioramaEngine.setVehicleMode(this.vehicleMode);
        } else {
            this.dioramaEngine.setActive(true);
            this.dioramaEngine.resize();
        }
        return this.dioramaEngine;
    }

    async init(opts = {}) {
        this.lastInitOpts = opts;
        if (opts.targetOffice) this.currentOffice = opts.targetOffice;
        if (opts.variant) this.variant = opts.variant === 'real' ? 'real' : 'diorama';
        await this.setEngineVariant(this.variant, opts);
    }

    async setEngineVariant(variant = 'diorama', initOpts = {}) {
        const next = variant === 'real' ? 'real' : 'diorama';
        this.variant = next;

        if (next === 'real') {
            this.dioramaHost.style.display = 'none';
            this.dioramaEngine?.setActive(false);
            this.realHost.style.display = 'block';
            await this.ensureVariantInitialized('real', initOpts);
            this.realEngine?.setTheme(this.theme);
            this.realEngine?.setVehicleMode(this.vehicleMode);
        } else {
            this.realHost.style.display = 'none';
            this.realEngine?.setActive(false);
            this.dioramaHost.style.display = 'block';
            await this.ensureVariantInitialized('diorama', initOpts);
            this.dioramaEngine?.setTheme(this.theme);
            this.dioramaEngine?.setVehicleMode(this.vehicleMode);
        }
    }

    setTheme(themeName) {
        this.theme = themeName;
        this.dioramaEngine?.setTheme(themeName);
        this.realEngine?.setTheme(themeName);
    }

    setSoundEnabled(enabled) {
        this.soundEnabled = Boolean(enabled);
        this.dioramaEngine?.setSoundEnabled(enabled);
    }

    setActive(active) {
        const a = Boolean(active);
        if (!a) {
            this.dioramaEngine?.setActive(false);
            this.realEngine?.setActive(false);
            return;
        }
        this.activeEngine()?.setActive(true);
    }

    setCameraMode(mode) {
        this.cameraMode = mode;
        this.activeEngine()?.setCameraMode(mode);
    }

    setVehicleMode(mode) {
        this.vehicleMode = mode;
        this.dioramaEngine?.setVehicleMode(mode);
        this.realEngine?.setVehicleMode(mode);
    }

    setRideSpeed(mult) {
        const speed = mult === 2 ? 2 : 1;
        if (this.dioramaEngine) this.dioramaEngine.rideSpeedMultiplier = speed;
        if (this.realEngine) this.realEngine.rideSpeedMultiplier = speed;
    }

    startRideSimulation(coordsLngLat, { mode = 'motor', targetOffice = null, cameraMode = 'chase', speed = 1 } = {}) {
        if (targetOffice) this.currentOffice = targetOffice;
        this.vehicleMode = mode;
        this.cameraMode = cameraMode;

        if (this.variant === 'real' && this.realEngine) {
            this.realEngine.startRideSimulation(coordsLngLat, {
                mode,
                targetOffice: targetOffice || this.currentOffice,
                cameraMode,
                speed,
            });
            this.rideActive = true;
            this.ridePaused = false;
            return true;
        }

        if (this.dioramaEngine) {
            this.dioramaEngine.rideSpeedMultiplier = speed === 2 ? 2 : 1;
            this.dioramaEngine.startRide({
                mode,
                targetOffice: targetOffice || this.currentOffice,
                cameraMode,
                restart: true,
            });
            this.rideActive = true;
            this.ridePaused = false;
            return true;
        }

        return false;
    }

    pauseRideSimulation() {
        if (this.variant === 'real') this.realEngine?.pauseRideSimulation();
        else this.dioramaEngine?.pauseRide();
        this.ridePaused = true;
    }

    resumeRideSimulation() {
        if (this.variant === 'real') this.realEngine?.resumeRideSimulation();
        else this.dioramaEngine?.resumeRide();
        this.ridePaused = false;
    }

    stopRideSimulation() {
        this.dioramaEngine?.pauseRide();
        this.realEngine?.stopRideSimulation();
        this.rideActive = false;
        this.ridePaused = false;
    }

    setMarkers(offices, journeySteps = null, selectedOfficeId = null) {
        this.cachedOffices = Array.isArray(offices) ? offices : [];
        this.cachedJourneySteps = journeySteps;
        const active = this.cachedOffices.find((o) => String(o.id) === String(selectedOfficeId)) || this.cachedOffices[0];
        if (active) {
            this.currentOffice = active;
            this.dioramaEngine?.setDestinationOffice(active);
        }
        this.realEngine?.setMarkers(this.cachedOffices, journeySteps, selectedOfficeId);
    }

    flyToOffice(office) {
        if (!office) return;
        this.currentOffice = office;
        this.dioramaEngine?.setDestinationOffice(office);
        this.realEngine?.flyToOffice(office);
    }

    setRouteGeoJson(geometry) {
        this.cachedRouteGeoJson = geometry;
        this.realEngine?.setRouteGeoJson(geometry);
    }

    setView(opts) {
        this.realEngine?.setView(opts);
    }

    getView() {
        if (this.variant === 'real') return this.realEngine?.getView() || null;
        if (this.currentOffice) {
            return { lat: Number(this.currentOffice.lat), lng: Number(this.currentOffice.lng), zoom: 14 };
        }
        return null;
    }

    zoomIn() {
        this.activeEngine()?.zoomIn();
    }

    zoomOut() {
        this.activeEngine()?.zoomOut();
    }

    resetNorth() {
        this.activeEngine()?.resetNorth();
    }

    resize() {
        this.activeEngine()?.resize();
    }

    destroy() {
        this.dioramaEngine?.dispose();
        this.realEngine?.destroy();
        this.dioramaEngine = null;
        this.realEngine = null;
    }
}

window.createSakpintu3DMap = (container, opts = {}) => new Sakpintu3DMap(container, opts);
window.createSakpintuDiorama = (container, opts = {}) => new Sakpintu3DDiorama(container, opts);
