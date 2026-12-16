import * as THREE from 'three';
import {
    INSTITUTIONS,
    HERO_JOURNEYS,
    createSharedMaterials,
    detectRenderProfile,
} from './palette';
import { buildAllCivicBuildings } from './buildings';
import { buildCivicEnvironment, buildJourneyRouteVisual } from './environment';
import { CivicCitizenRig } from './citizen';

export class CivicCityScene {
    constructor(container, callbacks = {}) {
        this.container = container;
        this.callbacks = callbacks;
        this.profile = callbacks.profile || detectRenderProfile();

        this.destroyed = false;
        this.paused = false;
        this.rafId = null;

        this.activeJourneyKey = 'dompet';
        this.selectedInstitutionKey = 'mpp';
        this.hoveredInstitutionKey = null;

        this.routeGroup = null;
        this.routeCurve = null;
        this.citizenT = 0;
        this.citizenPauseTimer = 0;
        this.currentStopIdx = 0;

        this.pointerNdc = new THREE.Vector2(-99, -99);
        this.parallaxTarget = { x: 0, y: 0 };
        this.cameraBasePos = new THREE.Vector3(0.25, 7.15, 8.15);
        this.cameraLookTarget = new THREE.Vector3(0, 0.25, 0.1);
        this.currentLookAt = this.cameraLookTarget.clone();

        this.raycaster = new THREE.Raycaster();
        this.tempVec = new THREE.Vector3();
        this.clock = new THREE.Clock();

        this.initRendererAndScene();
        this.buildWorld();
        this.setJourney(this.activeJourneyKey);
        this.bindEvents();
        this.animate();

        // Signal real WebGL first-frame readiness for Civic Journey Loader
        requestAnimationFrame(() => {
            if (!this.destroyed) {
                this.callbacks.onReady?.({ mode: '3d', profile: this.profile });
            }
        });
    }

    initRendererAndScene() {
        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 480;

        this.scene = new THREE.Scene();
        this.scene.fog = new THREE.FogExp2(0xf4f9f6, 0.028);

        this.camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 60);
        this.camera.position.copy(this.cameraBasePos);
        this.camera.lookAt(this.cameraLookTarget);

        this.renderer = new THREE.WebGLRenderer({
            antialias: this.profile === 'high',
            alpha: true,
            powerPreference: 'high-performance',
        });
        const maxDpr = this.profile === 'high' ? 2 : 1.5;
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxDpr));
        this.renderer.setSize(width, height);
        this.renderer.outputColorSpace = THREE.SRGBColorSpace;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.06;

        if (this.profile !== 'lightweight') {
            this.renderer.shadowMap.enabled = true;
            this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        }

        this.container.innerHTML = '';
        this.renderer.domElement.className = 'civic-stage-canvas';
        this.renderer.domElement.setAttribute('aria-hidden', 'true');
        this.container.appendChild(this.renderer.domElement);

        // Soft Architectural Studio Lighting
        const hemi = new THREE.HemisphereLight(0xf3fbf7, 0xd8d3c4, 1.25);
        this.scene.add(hemi);

        const sun = new THREE.DirectionalLight(0xfff7e8, 1.55);
        sun.position.set(6.5, 11.5, 6.5);
        if (this.profile !== 'lightweight') {
            sun.castShadow = true;
            const shadowSize = this.profile === 'high' ? 1024 : 512;
            sun.shadow.mapSize.set(shadowSize, shadowSize);
            sun.shadow.camera.near = 2;
            sun.shadow.camera.far = 26;
            sun.shadow.camera.left = -6.5;
            sun.shadow.camera.right = 6.5;
            sun.shadow.camera.top = 6.5;
            sun.shadow.camera.bottom = -6.5;
            sun.shadow.bias = -0.0008;
        }
        this.scene.add(sun);

        // Cool emerald rim backlight for architectural depth
        const rim = new THREE.DirectionalLight(0x8ee2c2, 0.52);
        rim.position.set(-7, 5, -6);
        this.scene.add(rim);

        // Contact shadow catcher below island
        const shadowFloor = new THREE.Mesh(
            new THREE.PlaneGeometry(18, 18),
            new THREE.ShadowMaterial({ opacity: 0.12 })
        );
        shadowFloor.rotation.x = -Math.PI / 2;
        shadowFloor.position.y = -0.52;
        shadowFloor.receiveShadow = true;
        this.scene.add(shadowFloor);
    }

    buildWorld() {
        this.worldRoot = new THREE.Group();
        this.scene.add(this.worldRoot);

        this.mats = createSharedMaterials();

        // Environment island, roads, crosswalks, instanced trees, street lamps
        this.environment = buildCivicEnvironment(this.mats, this.profile);
        this.worldRoot.add(this.environment);

        // 7 Differentiated Civic Buildings + SAKPINTU Gateway
        this.buildings = buildAllCivicBuildings(INSTITUTIONS, this.mats);
        this.hitboxes = [];
        this.buildings.forEach((b) => {
            this.worldRoot.add(b.group);
            this.hitboxes.push(b.hitbox);
        });

        // Signature Articulated Walking Citizen carrying civic document folder
        this.citizen = new CivicCitizenRig({
            shirtColor: 0x087f5b,
            pantsColor: 0x163128,
            folderColor: 0xd6a44a,
            scale: 0.88,
        });
        this.worldRoot.add(this.citizen.root);

        // Secondary ambient strolling citizen on northern boulevard (High profile)
        this.ambientCitizen = null;
        if (this.profile === 'high') {
            this.ambientCitizen = new CivicCitizenRig({
                shirtColor: 0x1d5b86,
                pantsColor: 0x263532,
                folderColor: 0x35b88a,
                scale: 0.78,
            });
            this.ambientCitizen.root.position.set(-2.2, 0.03, -1.18);
            this.worldRoot.add(this.ambientCitizen.root);
        }
    }

    setJourney(journeyKey) {
        const journey = HERO_JOURNEYS[journeyKey] || HERO_JOURNEYS.dompet;
        this.activeJourneyKey = journey.key;

        // Clean previous route visual
        if (this.routeGroup) {
            this.worldRoot.remove(this.routeGroup);
            this.routeGroup.traverse((obj) => {
                if (obj.geometry) obj.geometry.dispose();
                if (obj.material) obj.material.dispose();
            });
        }

        const { group, curve } = buildJourneyRouteVisual(journey.stops, INSTITUTIONS);
        this.routeGroup = group;
        this.routeCurve = curve;
        this.worldRoot.add(this.routeGroup);

        // Reset citizen to start of journey
        this.citizenT = 0;
        this.citizenPauseTimer = 0.6;
        this.currentStopIdx = 0;

        // Highlight first real institution stop
        const firstFocus = journey.stops[1] || journey.stops[0];
        this.selectInstitution(firstFocus, false);
    }

    selectInstitution(key, emit = true) {
        if (!this.buildings.has(key)) return;
        this.selectedInstitutionKey = key;

        const inst = INSTITUTIONS[key];
        if (inst) {
            this.cameraLookTarget.set(inst.pos[0] * 0.22, 0.28, inst.pos[2] * 0.22);
        }
        if (emit) {
            this.callbacks.onSelectInstitution?.(key);
        }
    }

    bindEvents() {
        const dom = this.renderer.domElement;

        this.onPointerMove = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointerNdc.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointerNdc.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.parallaxTarget.x = this.pointerNdc.x * 0.45;
            this.parallaxTarget.y = this.pointerNdc.y * 0.25;

            this.raycaster.setFromCamera(this.pointerNdc, this.camera);
            const hits = this.raycaster.intersectObjects(this.hitboxes, false);
            const nextHover = hits.length > 0 ? hits[0].object.userData.institutionKey : null;

            if (nextHover !== this.hoveredInstitutionKey) {
                this.hoveredInstitutionKey = nextHover;
                dom.style.cursor = nextHover ? 'pointer' : 'default';
            }
        };

        this.onPointerLeave = () => {
            this.hoveredInstitutionKey = null;
            this.parallaxTarget.x = 0;
            this.parallaxTarget.y = 0;
            dom.style.cursor = 'default';
        };

        this.onClick = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointerNdc.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointerNdc.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointerNdc, this.camera);
            const hits = this.raycaster.intersectObjects(this.hitboxes, false);
            if (hits.length > 0) {
                const key = hits[0].object.userData.institutionKey;
                this.selectInstitution(key, true);
            }
        };

        dom.addEventListener('pointermove', this.onPointerMove, { passive: true });
        dom.addEventListener('pointerleave', this.onPointerLeave, { passive: true });
        dom.addEventListener('click', this.onClick);

        this.resizeObserver = new ResizeObserver(() => {
            if (this.destroyed) return;
            const w = this.container.clientWidth || 640;
            const h = this.container.clientHeight || 480;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });
        this.resizeObserver.observe(this.container);

        // Pause loop automatically when hero is offscreen
        this.intersectionObserver = new IntersectionObserver(
            (entries) => {
                const visible = entries[0]?.isIntersecting ?? true;
                this.setPaused(!visible);
            },
            { threshold: 0.05 }
        );
        this.intersectionObserver.observe(this.container);

        // Pause when tab is hidden
        this.onVisibilityChange = () => {
            this.setPaused(document.hidden);
        };
        document.addEventListener('visibilitychange', this.onVisibilityChange);
    }

    setPaused(shouldPause) {
        if (this.paused === shouldPause) return;
        this.paused = shouldPause;
        if (!shouldPause && !this.destroyed) {
            this.clock.getDelta();
            this.animate();
        }
    }

    projectLabelPositions() {
        const w = this.container.clientWidth;
        const h = this.container.clientHeight;
        if (!w || !h) return null;

        const positions = {};
        const journeyStops = HERO_JOURNEYS[this.activeJourneyKey]?.stops || [];

        this.buildings.forEach((b, key) => {
            this.tempVec.set(b.group.position.x, b.group.position.y + b.labelY, b.group.position.z);
            this.tempVec.project(this.camera);

            const x = (this.tempVec.x * 0.5 + 0.5) * w;
            const y = (-this.tempVec.y * 0.5 + 0.5) * h;
            const stepIndex = journeyStops.indexOf(key);

            positions[key] = {
                x: Math.round(x),
                y: Math.round(y),
                inJourney: stepIndex >= 0,
                stepNumber: stepIndex >= 0 ? stepIndex : null,
            };
        });

        return positions;
    }

    animate() {
        if (this.destroyed || this.paused) return;
        this.rafId = requestAnimationFrame(() => this.animate());

        const dt = Math.min(this.clock.getDelta(), 0.05);
        const elapsed = this.clock.elapsedTime;

        // 1. Subtle architectural camera breathing + gentle pointer parallax
        const targetCamX = this.cameraBasePos.x + this.parallaxTarget.x + Math.sin(elapsed * 0.35) * 0.12;
        const targetCamY = this.cameraBasePos.y + this.parallaxTarget.y;
        this.camera.position.x = THREE.MathUtils.lerp(this.camera.position.x, targetCamX, 0.05);
        this.camera.position.y = THREE.MathUtils.lerp(this.camera.position.y, targetCamY, 0.05);
        this.currentLookAt.lerp(this.cameraLookTarget, 0.05);
        this.camera.lookAt(this.currentLookAt);

        // 2. Building elevation & beacon ring emphasis
        const journeyStops = HERO_JOURNEYS[this.activeJourneyKey]?.stops || [];
        this.buildings.forEach((b, key) => {
            const isSelected = key === this.selectedInstitutionKey;
            const isHover = key === this.hoveredInstitutionKey;
            const isInJourney = journeyStops.includes(key);

            const liftTarget = isSelected ? 0.14 : (isHover ? 0.09 : 0);
            b.group.position.y = THREE.MathUtils.lerp(b.group.position.y, b.baseY + liftTarget, 0.12);

            if (b.ring) {
                const targetOpacity = isSelected ? 0.88 : (isInJourney ? 0.58 : (isHover ? 0.65 : 0.14));
                b.ring.material.opacity = THREE.MathUtils.lerp(b.ring.material.opacity, targetOpacity, 0.1);
                const pulse = isSelected ? 1 + Math.sin(elapsed * 3.4) * 0.06 : 1;
                b.ring.scale.setScalar(pulse);
            }

            // Welcome open-door subtle sway on SAKPINTU Gateway
            if (b.doorPivot) {
                const doorTarget = (isSelected || isHover) ? 1.05 : 0.62 + Math.sin(elapsed * 1.1) * 0.06;
                b.doorPivot.rotation.y = THREE.MathUtils.lerp(b.doorPivot.rotation.y, doorTarget, 0.08);
            }
        });

        // 3. Articulated Citizen walking naturally along the active civic journey curve
        if (this.routeCurve) {
            let isWalking = false;
            if (this.citizenPauseTimer > 0) {
                this.citizenPauseTimer -= dt;
            } else {
                isWalking = true;
                this.citizenT += dt * 0.085;
                if (this.citizenT >= 1) {
                    this.citizenT = 1;
                    this.citizen.triggerCelebrate();
                    this.citizenPauseTimer = 2.0;
                    // Loop back to gateway smoothly after celebration
                    setTimeout(() => {
                        if (!this.destroyed) {
                            this.citizenT = 0;
                        }
                    }, 1850);
                }
            }

            const clampedT = Math.min(0.999, Math.max(0, this.citizenT));
            const pos = this.routeCurve.getPointAt(clampedT);
            const lookPos = this.routeCurve.getPointAt(Math.min(1, clampedT + 0.02));
            this.citizen.root.position.set(pos.x, 0.03, pos.z);

            const dx = lookPos.x - pos.x;
            const dz = lookPos.z - pos.z;
            if (Math.hypot(dx, dz) > 0.0005) {
                const targetRotY = Math.atan2(dx, dz);
                // Smooth angular lerp
                let diff = targetRotY - this.citizen.root.rotation.y;
                while (diff > Math.PI) diff -= Math.PI * 2;
                while (diff < -Math.PI) diff += Math.PI * 2;
                this.citizen.root.rotation.y += diff * 0.14;
            }

            this.citizen.update(dt, isWalking, elapsed);
        }

        // 4. Secondary ambient citizen strolling along northern avenue
        if (this.ambientCitizen) {
            const ambX = Math.sin(elapsed * 0.24) * 2.1;
            const prevX = this.ambientCitizen.root.position.x;
            this.ambientCitizen.root.position.x = ambX;
            this.ambientCitizen.root.rotation.y = ambX >= prevX ? Math.PI / 2 : -Math.PI / 2;
            this.ambientCitizen.update(dt, true, elapsed + 2);
        }

        this.renderer.render(this.scene, this.camera);

        // Emit projected 2D screen positions for crisp accessible HTML pins (throttled every 2nd frame)
        this._frameCount = (this._frameCount || 0) + 1;
        if (this._frameCount % 2 === 0 && this.callbacks.onProjectionUpdate) {
            const projected = this.projectLabelPositions();
            if (projected) this.callbacks.onProjectionUpdate(projected);
        }
    }

    destroy() {
        this.destroyed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);
        this.resizeObserver?.disconnect();
        this.intersectionObserver?.disconnect();
        document.removeEventListener('visibilitychange', this.onVisibilityChange);

        const dom = this.renderer?.domElement;
        if (dom) {
            dom.removeEventListener('pointermove', this.onPointerMove);
            dom.removeEventListener('pointerleave', this.onPointerLeave);
            dom.removeEventListener('click', this.onClick);
        }

        this.scene?.traverse((obj) => {
            if (obj.geometry) obj.geometry.dispose();
            if (obj.material) {
                if (Array.isArray(obj.material)) obj.material.forEach((m) => m.dispose());
                else obj.material.dispose();
            }
        });
        this.renderer?.dispose();
    }
}
