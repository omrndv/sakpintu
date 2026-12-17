import * as maplibregl from 'maplibre-gl';
import * as THREE from 'three';
import { buildDetailedCar, buildDetailedScooter, buildDetailedWalker } from './maps-3d-diorama.js';

const STATUS_COLORS = {
    green: 0x10b981,
    yellow: 0xf59e0b,
    red: 0xef4444,
    black: 0x1e293b,
};

const THEME_LIGHTING = {
    morning: {
        ambientColor: 0xfff5e6,
        ambientIntensity: 0.95,
        sunColor: 0xffe4b5,
        sunIntensity: 1.25,
        sunPos: [80, 95, 60],
        headlightOpacity: 0.14,
    },
    day: {
        ambientColor: 0xf4fbf7,
        ambientIntensity: 1.05,
        sunColor: 0xffffff,
        sunIntensity: 1.35,
        sunPos: [50, 140, 45],
        headlightOpacity: 0.08,
    },
    sunset: {
        ambientColor: 0xffd2a6,
        ambientIntensity: 0.85,
        sunColor: 0xff9d5c,
        sunIntensity: 1.45,
        sunPos: [-110, 55, 70],
        headlightOpacity: 0.36,
    },
    night: {
        ambientColor: 0x4b778a,
        ambientIntensity: 0.68,
        sunColor: 0x7dd3fc,
        sunIntensity: 0.95,
        sunPos: [40, 120, -60],
        headlightOpacity: 0.62,
    },
};

function disposeObject3D(root) {
    if (!root) return;
    root.traverse((obj) => {
        if (obj.geometry) obj.geometry.dispose();
        if (obj.material) {
            if (Array.isArray(obj.material)) {
                obj.material.forEach((m) => m.dispose());
            } else {
                obj.material.dispose();
            }
        }
    });
}

/**
 * Procedural low-poly 3D Emerald-White Scooter + Helmeted Rider (faces -Z / North).
 * Built purely in Three.js (~900 tris, 0 MB download) for instant 60fps performance.
 */
function buildMotorMesh() {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const emeraldMat = new THREE.MeshStandardMaterial({ color: 0x0e7a50, roughness: 0.28, metalness: 0.35 });
    const mintMat = new THREE.MeshStandardMaterial({ color: 0x34d399, roughness: 0.3, metalness: 0.25 });
    const whiteMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.25, metalness: 0.2 });
    const darkMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.6, metalness: 0.25 });
    const rimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.2, metalness: 0.7 });
    const lampMat = new THREE.MeshBasicMaterial({ color: 0xfef08a });
    const tailMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xf1c27d, roughness: 0.65 });

    // Wheels (spinning references stored on userData)
    const wheelGeo = new THREE.CylinderGeometry(0.42, 0.42, 0.24, 16);
    wheelGeo.rotateZ(Math.PI / 2);
    const hubGeo = new THREE.CylinderGeometry(0.22, 0.22, 0.26, 12);
    hubGeo.rotateZ(Math.PI / 2);

    const makeWheel = (zPos) => {
        const w = new THREE.Group();
        w.position.set(0, 0.42, zPos);
        w.add(new THREE.Mesh(wheelGeo, darkMat));
        w.add(new THREE.Mesh(hubGeo, rimMat));
        return w;
    };
    const frontWheel = makeWheel(-1.05);
    const rearWheel = makeWheel(0.95);
    tiltGroup.add(frontWheel, rearWheel);

    // Lower deck & rear fairing body
    const deck = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.22, 1.55), darkMat);
    deck.position.set(0, 0.44, 0.05);
    tiltGroup.add(deck);

    const rearBody = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.56, 1.25), emeraldMat);
    rearBody.position.set(0, 0.78, 0.48);
    tiltGroup.add(rearBody);

    const sideStripe = new THREE.Mesh(new THREE.BoxGeometry(0.8, 0.16, 0.98), whiteMat);
    sideStripe.position.set(0, 0.84, 0.48);
    tiltGroup.add(sideStripe);

    // Seat
    const seat = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.2, 0.96), darkMat);
    seat.position.set(0, 1.12, 0.35);
    tiltGroup.add(seat);

    // Front apron shield & steering stem
    const frontShield = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.92, 0.34), whiteMat);
    frontShield.position.set(0, 0.92, -0.82);
    frontShield.rotation.x = 0.2;
    tiltGroup.add(frontShield);

    const frontAccent = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.65, 0.38), emeraldMat);
    frontAccent.position.set(0, 0.94, -0.84);
    frontAccent.rotation.x = 0.2;
    tiltGroup.add(frontAccent);

    // Handlebar & headlamp cowling
    const cowl = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.26, 0.32), emeraldMat);
    cowl.position.set(0, 1.44, -0.86);
    tiltGroup.add(cowl);

    const bar = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 1.05, 8), darkMat);
    bar.rotation.z = Math.PI / 2;
    bar.position.set(0, 1.44, -0.84);
    tiltGroup.add(bar);

    const headlight = new THREE.Mesh(new THREE.SphereGeometry(0.14, 12, 10), lampMat);
    headlight.position.set(0, 1.38, -1.03);
    tiltGroup.add(headlight);

    const taillight = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.14, 0.08), tailMat);
    taillight.position.set(0, 0.95, 1.12);
    tiltGroup.add(taillight);

    // Volumetric glowing headlight cone beam (shines ahead on road!)
    const beamGeo = new THREE.ConeGeometry(1.35, 5.4, 18, 1, true);
    beamGeo.translate(0, -2.7, 0);
    beamGeo.rotateX(-Math.PI / 2 - 0.14);
    const beamMat = new THREE.MeshBasicMaterial({
        color: 0xfef08a,
        transparent: true,
        opacity: 0.18,
        side: THREE.DoubleSide,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
    const beamMesh = new THREE.Mesh(beamGeo, beamMat);
    beamMesh.position.set(0, 1.32, -1.08);
    tiltGroup.add(beamMesh);

    // Stylized Rider (Emerald SAKPINTU jacket + Glossy White/Emerald Helmet)
    const rider = new THREE.Group();
    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.32, 0.85, 12), mintMat);
    torso.position.set(0, 1.56, 0.22);
    torso.rotation.x = -0.18;
    rider.add(torso);

    const head = new THREE.Mesh(new THREE.SphereGeometry(0.28, 14, 12), emeraldMat);
    head.position.set(0, 2.18, 0.1);
    rider.add(head);

    const visor = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.18, 0.22), darkMat);
    visor.position.set(0, 2.18, -0.11);
    rider.add(visor);

    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.12, 0.14, 8), skinMat);
    neck.position.set(0, 1.94, 0.14);
    rider.add(neck);

    // Arms reaching handlebars
    const armGeo = new THREE.CylinderGeometry(0.08, 0.075, 0.82, 8);
    armGeo.rotateX(Math.PI / 2 - 0.35);
    const leftArm = new THREE.Mesh(armGeo, emeraldMat);
    leftArm.position.set(-0.34, 1.62, -0.34);
    const rightArm = new THREE.Mesh(armGeo, emeraldMat);
    rightArm.position.set(0.34, 1.62, -0.34);
    rider.add(leftArm, rightArm);

    tiltGroup.add(rider);

    // Realistic soft dark contact shadow + crisp emerald ring under Scooter
    const contactShadow = new THREE.Mesh(
        new THREE.CircleGeometry(1.35, 24),
        new THREE.MeshBasicMaterial({
            color: 0x0f172a,
            transparent: true,
            opacity: 0.34,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    contactShadow.rotation.x = -Math.PI / 2;
    contactShadow.position.y = 0.05;
    root.add(contactShadow);

    const shadowRing = new THREE.Mesh(
        new THREE.RingGeometry(1.32, 1.78, 28),
        new THREE.MeshBasicMaterial({
            color: 0x059669,
            transparent: true,
            opacity: 0.72,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    shadowRing.rotation.x = -Math.PI / 2;
    shadowRing.position.y = 0.09;
    root.add(shadowRing);

    root.userData = {
        tiltGroup,
        wheels: [frontWheel, rearWheel],
        headlightBeams: [beamMat],
        auraRing: shadowRing,
        scaleFactor: 4.8, // Crisp hero scale visible at zoom 16.2!
    };
    return root;
}

/**
 * Procedural low-poly 3D Modern City Car (faces -Z / North).
 */
function buildCarMesh() {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const bodyMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.22, metalness: 0.38 });
    const trimMat = new THREE.MeshStandardMaterial({ color: 0x0b5338, roughness: 0.3, metalness: 0.35 });
    const glassMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.12, metalness: 0.85 });
    const tireMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.7 });
    const rimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.2, metalness: 0.75 });
    const lampMat = new THREE.MeshBasicMaterial({ color: 0xfef08a });
    const tailMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });

    // Lower chassis
    const lower = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.62, 3.9), bodyMat);
    lower.position.set(0, 0.66, 0);
    tiltGroup.add(lower);

    // Emerald side trim
    const trim = new THREE.Mesh(new THREE.BoxGeometry(1.9, 0.18, 3.6), trimMat);
    trim.position.set(0, 0.45, 0);
    tiltGroup.add(trim);

    // Upper cabin
    const cabin = new THREE.Mesh(new THREE.BoxGeometry(1.58, 0.62, 2.05), glassMat);
    cabin.position.set(0, 1.24, 0.15);
    tiltGroup.add(cabin);

    const roof = new THREE.Mesh(new THREE.BoxGeometry(1.5, 0.12, 1.75), bodyMat);
    roof.position.set(0, 1.56, 0.18);
    tiltGroup.add(roof);

    // 4 wheels
    const wheelGeo = new THREE.CylinderGeometry(0.38, 0.38, 0.24, 16);
    wheelGeo.rotateZ(Math.PI / 2);
    const hubGeo = new THREE.CylinderGeometry(0.2, 0.2, 0.26, 12);
    hubGeo.rotateZ(Math.PI / 2);

    const wheelPositions = [
        [-0.92, 0.38, -1.2],
        [0.92, 0.38, -1.2],
        [-0.92, 0.38, 1.2],
        [0.92, 0.38, 1.2],
    ];
    const wheels = wheelPositions.map(([x, y, z]) => {
        const w = new THREE.Group();
        w.position.set(x, y, z);
        w.add(new THREE.Mesh(wheelGeo, tireMat));
        w.add(new THREE.Mesh(hubGeo, rimMat));
        tiltGroup.add(w);
        return w;
    });

    // Dual headlights + dual glowing cones
    const beamMat = new THREE.MeshBasicMaterial({
        color: 0xe0f2fe,
        transparent: true,
        opacity: 0.2,
        side: THREE.DoubleSide,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
    const beamGeo = new THREE.ConeGeometry(1.15, 6.2, 16, 1, true);
    beamGeo.translate(0, -3.1, 0);
    beamGeo.rotateX(-Math.PI / 2 - 0.1);

    [-0.64, 0.64].forEach((x) => {
        const hl = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.18, 0.1), lampMat);
        hl.position.set(x, 0.72, -1.96);
        tiltGroup.add(hl);

        const beam = new THREE.Mesh(beamGeo, beamMat);
        beam.position.set(x, 0.7, -2.02);
        tiltGroup.add(beam);

        const tl = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.16, 0.08), tailMat);
        tl.position.set(x, 0.74, 1.96);
        tiltGroup.add(tl);
    });

    const contactShadow = new THREE.Mesh(
        new THREE.CircleGeometry(2.15, 28),
        new THREE.MeshBasicMaterial({
            color: 0x0f172a,
            transparent: true,
            opacity: 0.34,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    contactShadow.rotation.x = -Math.PI / 2;
    contactShadow.position.y = 0.05;
    root.add(contactShadow);

    const shadowRing = new THREE.Mesh(
        new THREE.RingGeometry(2.1, 2.55, 32),
        new THREE.MeshBasicMaterial({
            color: 0x2563eb,
            transparent: true,
            opacity: 0.72,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    shadowRing.rotation.x = -Math.PI / 2;
    shadowRing.position.y = 0.09;
    root.add(shadowRing);

    root.userData = {
        tiltGroup,
        wheels,
        headlightBeams: [beamMat],
        auraRing: shadowRing,
        scaleFactor: 3.9,
    };
    return root;
}

/**
 * Procedural 3D Walking Citizen Avatar with animated stride & document folder (faces -Z).
 */
function buildWalkerMesh() {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const jacketMat = new THREE.MeshStandardMaterial({ color: 0x0e7a50, roughness: 0.4 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.6 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xf1c27d, roughness: 0.55 });
    const folderMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.35, metalness: 0.2 });

    const legGeo = new THREE.CylinderGeometry(0.14, 0.12, 0.85, 10);
    legGeo.translate(0, -0.42, 0);
    const leftLeg = new THREE.Mesh(legGeo, pantsMat);
    leftLeg.position.set(-0.2, 0.88, 0);
    const rightLeg = new THREE.Mesh(legGeo, pantsMat);
    rightLeg.position.set(0.2, 0.88, 0);
    tiltGroup.add(leftLeg, rightLeg);

    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.28, 0.92, 12), jacketMat);
    torso.position.set(0, 1.34, 0);
    tiltGroup.add(torso);

    const head = new THREE.Mesh(new THREE.SphereGeometry(0.28, 14, 12), skinMat);
    head.position.set(0, 2.04, 0);
    tiltGroup.add(head);

    const armGeo = new THREE.CylinderGeometry(0.1, 0.09, 0.72, 8);
    armGeo.translate(0, -0.32, 0);
    const leftArm = new THREE.Mesh(armGeo, jacketMat);
    leftArm.position.set(-0.42, 1.68, 0);
    const rightArm = new THREE.Mesh(armGeo, jacketMat);
    rightArm.position.set(0.42, 1.68, 0);

    // Carrying orange document folder (berkas KTP/SIM!)
    const folder = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.42, 0.34), folderMat);
    folder.position.set(0.08, -0.52, -0.1);
    rightArm.add(folder);
    tiltGroup.add(leftArm, rightArm);

    const shadowRing = new THREE.Mesh(
        new THREE.RingGeometry(0.85, 1.25, 24),
        new THREE.MeshBasicMaterial({
            color: 0xd97706,
            transparent: true,
            opacity: 0.78,
            side: THREE.DoubleSide,
            depthWrite: false,
        })
    );
    shadowRing.rotation.x = -Math.PI / 2;
    shadowRing.position.y = 0.08;
    root.add(shadowRing);

    root.userData = {
        tiltGroup,
        wheels: [],
        limbs: { leftLeg, rightLeg, leftArm, rightArm },
        headlightBeams: [],
        auraRing: shadowRing,
        scaleFactor: 5.4,
    };
    return root;
}

/**
 * 3D Holographic Arrival Celebration Portal (triple rotating emerald rings + rising particles).
 */
function buildArrivalPortal() {
    const group = new THREE.Group();

    // Rich NormalBlending emerald materials so the portal is 100% vivid in bright DAYLIGHT, SUNSET & NIGHT!
    const ringMat1 = new THREE.MeshBasicMaterial({
        color: 0x059669,
        transparent: true,
        opacity: 0.94,
    });
    const ringMat2 = new THREE.MeshBasicMaterial({
        color: 0x10b981,
        transparent: true,
        opacity: 0.82,
    });
    const cylMat = new THREE.MeshBasicMaterial({
        color: 0x10b981,
        transparent: true,
        opacity: 0.24,
        side: THREE.DoubleSide,
        depthWrite: false,
    });
    const floorMat = new THREE.MeshBasicMaterial({
        color: 0x0e7a50,
        transparent: true,
        opacity: 0.22,
        side: THREE.DoubleSide,
        depthWrite: false,
    });

    // Sleek glowing ground halo disc + crisp emerald glass cylinder portal matching Screenshot 2!
    const floorDisc = new THREE.Mesh(new THREE.CircleGeometry(28, 48), floorMat);
    floorDisc.rotation.x = -Math.PI / 2;
    floorDisc.position.y = 0.3;

    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(28, 1.35, 12, 56), ringMat1);
    ring1.rotation.x = Math.PI / 2;
    ring1.position.y = 1.6;

    const ring2 = new THREE.Mesh(new THREE.TorusGeometry(26, 0.85, 12, 56), ringMat2);
    ring2.rotation.x = Math.PI / 2;
    ring2.position.y = 14;

    const ring3 = new THREE.Mesh(new THREE.TorusGeometry(24, 0.65, 10, 48), ringMat2);
    ring3.rotation.x = Math.PI / 2;
    ring3.position.y = 25;

    const cylinder = new THREE.Mesh(new THREE.CylinderGeometry(27, 28, 25, 40, 1, true), cylMat);
    cylinder.position.y = 12.8;

    // Refined modern architectural GovTech Civic Pavilion inside the portal (guarantees landmark presence even in sparse OSM suburbs!)
    const pavilion = new THREE.Group();
    const wallMat = new THREE.MeshStandardMaterial({ color: 0xf8faf9, roughness: 0.35, metalness: 0.1 });
    const facadeMat = new THREE.MeshStandardMaterial({ color: 0x0e6245, roughness: 0.28, metalness: 0.35 });
    const glassMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.15, metalness: 0.65, transparent: true, opacity: 0.72 });

    const baseBlock = new THREE.Mesh(new THREE.BoxGeometry(22, 14, 15), wallMat);
    baseBlock.position.set(0, 7, 0);
    const roofTrim = new THREE.Mesh(new THREE.BoxGeometry(23.5, 2.2, 16.5), facadeMat);
    roofTrim.position.set(0, 15, 0);
    const glassFront = new THREE.Mesh(new THREE.BoxGeometry(16, 9, 15.6), glassMat);
    glassFront.position.set(0, 7.2, 0);
    const entranceCanopy = new THREE.Mesh(new THREE.BoxGeometry(8, 1.2, 5), facadeMat);
    entranceCanopy.position.set(0, 4.8, 9.2);
    pavilion.add(baseBlock, roofTrim, glassFront, entranceCanopy);

    // 18 vivid rising light orbs (NormalBlending so clearly visible in daylight!)
    const particles = [];
    const orbGeo = new THREE.SphereGeometry(1.15, 10, 10);
    for (let i = 0; i < 18; i += 1) {
        const color = i % 3 === 0 ? 0xf59e0b : (i % 2 === 0 ? 0x10b981 : 0x0ea5e9);
        const orb = new THREE.Mesh(
            orbGeo,
            new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.92 })
        );
        const angle = (i / 18) * Math.PI * 2;
        const radius = 17 + (i % 3) * 4.5;
        orb.userData = { angle, radius, phase: i * 0.55, speed: 0.6 + (i % 3) * 0.2 };
        orb.position.set(Math.cos(angle) * radius, (i % 8) * 3.5, Math.sin(angle) * radius);
        orb.visible = false;
        group.add(orb);
        particles.push(orb);
    }

    group.add(floorDisc, pavilion, ring1, ring2, ring3, cylinder);
    group.userData = { rings: [ring1, ring2, ring3], cylinder, particles, celebratory: false };
    group.visible = false;
    return group;
}

/**
 * Shared-Context MapLibre Custom 3D WebGL Layer powered by Three.js.
 * Renders:
 *  - Procedural 3D Motor / Mobil / Pejalan Kaki with banking, spinning wheels & headlight beams
 *  - Spawn Pulse Ring + 3D Arrival Celebration Portal with rising light orbs
 *  - 3D Multi-Step Journey Sky-Bridge Arcs + Holographic Checkpoint Gates (Step 1 -> 2 -> 3)
 *  - 3D Radar Pungli Integrity Force-Field Domes + Live Crowd Queue Spires
 */
export class Sakpintu3DSceneLayer {
    constructor({ id = 'sakpintu-three-scene', originLng, originLat } = {}) {
        this.id = id;
        this.type = 'custom';
        this.renderingMode = '3d';

        this.originLng = originLng;
        this.originLat = originLat;
        this.originMercator = null;
        this.meterScale = 1;

        this.map = null;
        this.camera = null;
        this.scene = null;
        this.renderer = null;

        this.ambientLight = null;
        this.sunLight = null;
        this.theme = 'day';

        // Scene sub-groups
        this.radarGroup = null;
        this.journeyGroup = null;
        this.vehicleGroup = null;
        this.arrivalPortal = null;
        this.spawnRing = null;

        // Vehicle state
        this.vehicleMode = 'motor';
        this.vehicleMeshes = {};
        this.activeVehicle = null;
        this.vehicleVisible = false;
        this.vehiclePos = { x: 0, y: 0, z: 0 };
        this.vehicleBearingRad = 0;
        this.vehicleBankRad = 0;
        this.vehicleSpin = 0;
        this.spawnPulseT = 0;

        // Feature toggles & data queues
        this.showRadarDomes = false;
        this.pendingOffices = null;
        this.pendingJourneySteps = null;
        this.journeyOrbs = [];
        this.radarDomes = [];
        this.arrivalActive = false;
        this.paused = false;
        this.clockStart = performance.now();
    }

    setOrigin(lng, lat) {
        this.originLng = Number(lng);
        this.originLat = Number(lat);
        this.originMercator = maplibregl.MercatorCoordinate.fromLngLat([this.originLng, this.originLat], 0);
        this.meterScale = this.originMercator.meterInMercatorCoordinateUnits();
    }

    lngLatToLocal(lng, lat, altMeters = 0) {
        if (!this.originMercator) this.setOrigin(lng, lat);
        const mc = maplibregl.MercatorCoordinate.fromLngLat([Number(lng), Number(lat)], altMeters);
        return {
            x: (mc.x - this.originMercator.x) / this.meterScale,
            y: altMeters,
            z: (mc.y - this.originMercator.y) / this.meterScale,
        };
    }

    onAdd(map, gl) {
        this.map = map;
        if (!this.originMercator) {
            const c = map.getCenter();
            this.setOrigin(this.originLng ?? c.lng, this.originLat ?? c.lat);
        }

        this.camera = new THREE.Camera();
        this.scene = new THREE.Scene();

        this.ambientLight = new THREE.AmbientLight(0xf4fbf7, 1.05);
        this.sunLight = new THREE.DirectionalLight(0xffffff, 1.35);
        this.sunLight.position.set(50, 140, 45);
        this.scene.add(this.ambientLight, this.sunLight);

        this.radarGroup = new THREE.Group();
        this.journeyGroup = new THREE.Group();
        this.vehicleGroup = new THREE.Group();
        this.scene.add(this.radarGroup, this.journeyGroup, this.vehicleGroup);

        // Pre-build sleek sculpted 3D vehicles (zero boxy rectangles!)
        const attachAura = (mesh, ringRadius, ringColor, scaleFactor) => {
            const contactShadow = new THREE.Mesh(
                new THREE.CircleGeometry(ringRadius * 0.85, 24),
                new THREE.MeshBasicMaterial({ color: 0x0f172a, transparent: true, opacity: 0.34, side: THREE.DoubleSide, depthWrite: false })
            );
            contactShadow.rotation.x = -Math.PI / 2;
            contactShadow.position.y = 0.04;
            mesh.add(contactShadow);

            const auraRing = new THREE.Mesh(
                new THREE.RingGeometry(ringRadius * 0.82, ringRadius * 1.12, 28),
                new THREE.MeshBasicMaterial({ color: ringColor, transparent: true, opacity: 0.72, side: THREE.DoubleSide, depthWrite: false })
            );
            auraRing.rotation.x = -Math.PI / 2;
            auraRing.position.y = 0.08;
            mesh.add(auraRing);

            mesh.userData = { ...(mesh.userData || {}), auraRing, scaleFactor };
            return mesh;
        };

        this.vehicleMeshes = {
            motor: attachAura(buildDetailedScooter(), 1.65, 0x059669, 4.4),
            mobil: attachAura(buildDetailedCar(0xf8fafc, 0x059669, 1.0), 2.35, 0x2563eb, 3.6),
            jalan: attachAura(buildDetailedWalker(0x059669, 1.0), 1.35, 0xf59e0b, 4.8),
        };
        Object.values(this.vehicleMeshes).forEach((m) => {
            m.visible = false;
            this.vehicleGroup.add(m);
        });
        this.activeVehicle = this.vehicleMeshes.motor;

        // Spawn burst ring (NormalBlending so vivid in daylight!)
        this.spawnRing = new THREE.Mesh(
            new THREE.RingGeometry(5, 8.2, 32),
            new THREE.MeshBasicMaterial({
                color: 0x059669,
                transparent: true,
                opacity: 0,
                side: THREE.DoubleSide,
                depthWrite: false,
            })
        );
        this.spawnRing.rotation.x = -Math.PI / 2;
        this.spawnRing.position.y = 0.4;
        this.spawnRing.visible = false;
        this.scene.add(this.spawnRing);

        // Arrival Celebration Portal
        this.arrivalPortal = buildArrivalPortal();
        this.scene.add(this.arrivalPortal);

        this.renderer = new THREE.WebGLRenderer({
            canvas: map.getCanvas(),
            context: gl,
            antialias: true,
        });
        this.renderer.autoClear = false;

        this.applyTheme(this.theme);

        if (this.pendingOffices) {
            this.setOffices(this.pendingOffices);
            this.pendingOffices = null;
        }
        if (this.pendingJourneySteps) {
            this.setJourneySteps(this.pendingJourneySteps);
            this.pendingJourneySteps = null;
        }
    }

    applyTheme(themeName = 'day') {
        this.theme = THEME_LIGHTING[themeName] ? themeName : 'day';
        const cfg = THEME_LIGHTING[this.theme];
        if (this.ambientLight) {
            this.ambientLight.color.setHex(cfg.ambientColor);
            this.ambientLight.intensity = cfg.ambientIntensity;
        }
        if (this.sunLight) {
            this.sunLight.color.setHex(cfg.sunColor);
            this.sunLight.intensity = cfg.sunIntensity;
            this.sunLight.position.set(...cfg.sunPos);
        }
        Object.values(this.vehicleMeshes).forEach((mesh) => {
            (mesh.userData?.headlightBeams || []).forEach((mat) => {
                mat.opacity = cfg.headlightOpacity;
            });
        });
        this.map?.triggerRepaint();
    }

    setShowRadarDomes(show) {
        this.showRadarDomes = Boolean(show);
        if (this.radarGroup) this.radarGroup.visible = this.showRadarDomes;
        this.map?.triggerRepaint();
    }

    setOffices(offices = [], selectedOfficeId = null) {
        if (!this.radarGroup) {
            this.pendingOffices = offices;
            return;
        }

        // Re-anchor origin if city changed significantly (> 15km away)
        if (offices.length > 0 && this.originMercator) {
            const first = offices[0];
            const distCheck = this.lngLatToLocal(first.lng, first.lat, 0);
            if (Math.hypot(distCheck.x, distCheck.z) > 18000) {
                this.setOrigin(first.lng, first.lat);
            }
        }

        disposeObject3D(this.radarGroup);
        this.radarGroup.clear();
        this.radarDomes = [];

        const domeGeo = new THREE.SphereGeometry(1, 20, 12, 0, Math.PI * 2, 0, Math.PI / 2);

        (offices || []).forEach((office) => {
            const lat = Number(office.lat);
            const lng = Number(office.lng);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

            const pos = this.lngLatToLocal(lng, lat, 0);
            const isSelected = String(office.id) === String(selectedOfficeId);
            const colorHex = STATUS_COLORS[office.radar_level] ?? STATUS_COLORS.green;
            const radius = isSelected ? 34 : 24;

            // 1. Translucent 3D Radar Pungli Integrity Shield Dome
            const domeMat = new THREE.MeshBasicMaterial({
                color: colorHex,
                transparent: true,
                opacity: isSelected ? 0.24 : 0.14,
                side: THREE.DoubleSide,
                depthWrite: false,
                blending: THREE.AdditiveBlending,
            });
            const dome = new THREE.Mesh(domeGeo, domeMat);
            dome.position.set(pos.x, 0.5, pos.z);
            dome.scale.set(radius, radius * 0.72, radius);
            dome.userData = { baseOpacity: isSelected ? 0.24 : 0.14, phase: (office.id || 1) * 0.9 };
            this.radarGroup.add(dome);
            this.radarDomes.push(dome);

            // Ground perimeter glowing ring
            const ring = new THREE.Mesh(
                new THREE.RingGeometry(radius - 1.5, radius + 0.8, 32),
                new THREE.MeshBasicMaterial({
                    color: colorHex,
                    transparent: true,
                    opacity: isSelected ? 0.72 : 0.45,
                    side: THREE.DoubleSide,
                    depthWrite: false,
                })
            );
            ring.rotation.x = -Math.PI / 2;
            ring.position.set(pos.x, 0.35, pos.z);
            this.radarGroup.add(ring);

            // 2. Live Crowd Queue Telemetry Spire (height proportional to estimated_wait_minutes)
            const waitMins = Math.max(8, Math.min(60, Number(office.telemetry?.estimated_wait_minutes ?? 15)));
            const spireHeight = 14 + (waitMins / 60) * 38;
            const spireColor = waitMins >= 35 ? 0xef4444 : (waitMins >= 22 ? 0xf59e0b : 0x10b981);
            const spire = new THREE.Mesh(
                new THREE.CylinderGeometry(2.2, 3.0, spireHeight, 6),
                new THREE.MeshStandardMaterial({
                    color: spireColor,
                    emissive: spireColor,
                    emissiveIntensity: 0.45,
                    transparent: true,
                    opacity: 0.78,
                    roughness: 0.2,
                })
            );
            spire.position.set(pos.x + radius * 0.62, spireHeight / 2, pos.z - radius * 0.35);
            this.radarGroup.add(spire);
        });

        this.radarGroup.visible = this.showRadarDomes;
        this.map?.triggerRepaint();
    }

    /**
     * Renders glowing 3D elevated Sky-Bridge Arcs + Holographic Checkpoint Gates for multi-step journeys!
     */
    setJourneySteps(steps = null) {
        if (!this.journeyGroup) {
            this.pendingJourneySteps = steps;
            return;
        }
        disposeObject3D(this.journeyGroup);
        this.journeyGroup.clear();
        this.journeyOrbs = [];

        const officeSteps = (steps || []).filter((s) => s?.office && Number.isFinite(Number(s.office.lat)));
        if (officeSteps.length === 0) {
            this.map?.triggerRepaint();
            return;
        }

        const gateColors = [0x10b981, 0xf59e0b, 0x38bdf8, 0x0e7a50];

        // 1. Holographic 3D Checkpoint Archway Gate at each step building (bold daylight-visible scale!)
        const points = officeSteps.map((st, idx) => {
            const p = this.lngLatToLocal(st.office.lng, st.office.lat, 0);
            const color = gateColors[idx % gateColors.length];

            const arch = new THREE.Mesh(
                new THREE.TorusGeometry(36, 4.2, 14, 36, Math.PI),
                new THREE.MeshBasicMaterial({
                    color,
                    transparent: true,
                    opacity: 0.94,
                    side: THREE.DoubleSide,
                })
            );
            arch.position.set(p.x, 4, p.z);
            this.journeyGroup.add(arch);

            // Second perpendicular arch for 360-degree 3D visibility from every angle
            const archCross = arch.clone();
            archCross.rotation.y = Math.PI / 2;
            this.journeyGroup.add(archCross);

            const halo = new THREE.Mesh(
                new THREE.RingGeometry(32, 42, 36),
                new THREE.MeshBasicMaterial({
                    color,
                    transparent: true,
                    opacity: 0.72,
                    side: THREE.DoubleSide,
                    depthWrite: false,
                })
            );
            halo.rotation.x = -Math.PI / 2;
            halo.position.set(p.x, 0.8, p.z);
            this.journeyGroup.add(halo);

            return new THREE.Vector3(p.x, 26, p.z);
        });

        // 2. Sweeping Elevated Glowing Sky-Bridge Arcs between consecutive steps (1 -> 2 -> 3)
        for (let i = 0; i < points.length - 1; i += 1) {
            const start = points[i];
            const end = points[i + 1];
            const dist = start.distanceTo(end);
            if (dist < 25) continue;
            const peakHeight = Math.min(480, Math.max(110, dist * 0.28));
            const mid = new THREE.Vector3(
                (start.x + end.x) * 0.5,
                peakHeight,
                (start.z + end.z) * 0.5
            );
            const curve = new THREE.QuadraticBezierCurve3(start, mid, end);
            const coreRadius = Math.max(10, Math.min(26, dist * 0.0085));

            // Vibrant crisp inner core arc (visible even in bright daylight & city overview!)
            const coreGeo = new THREE.TubeGeometry(curve, 48, coreRadius, 10, false);
            const coreMat = new THREE.MeshBasicMaterial({
                color: i === 0 ? 0x059669 : 0x0284c7,
                transparent: true,
                opacity: 0.92,
            });
            this.journeyGroup.add(new THREE.Mesh(coreGeo, coreMat));

            // Soft luminous outer aura sheath
            const auraGeo = new THREE.TubeGeometry(curve, 48, coreRadius * 1.9, 10, false);
            const auraMat = new THREE.MeshBasicMaterial({
                color: i === 0 ? 0x34d399 : 0x38bdf8,
                transparent: true,
                opacity: 0.32,
                depthWrite: false,
            });
            this.journeyGroup.add(new THREE.Mesh(auraGeo, auraMat));

            // Glowing golden energy orbs gliding continuously along the Sky-Bridge!
            for (let k = 0; k < 3; k += 1) {
                const orb = new THREE.Mesh(
                    new THREE.SphereGeometry(coreRadius * 2.1, 12, 12),
                    new THREE.MeshBasicMaterial({
                        color: 0xfef08a,
                        transparent: true,
                        opacity: 0.96,
                    })
                );
                this.journeyGroup.add(orb);
                this.journeyOrbs.push({ mesh: orb, curve, offset: k / 3, speed: 0.26 });
            }
        }

        this.map?.triggerRepaint();
    }

    setVehicleMode(mode = 'motor') {
        const key = this.vehicleMeshes[mode] ? mode : 'motor';
        this.vehicleMode = key;
        Object.entries(this.vehicleMeshes).forEach(([k, mesh]) => {
            mesh.visible = this.vehicleVisible && k === key;
        });
        this.activeVehicle = this.vehicleMeshes[key];
        this.map?.triggerRepaint();
    }

    spawnVehicleAt(lat, lng, mode = 'motor', bearingDeg = 0) {
        this.vehicleVisible = true;
        this.setVehicleMode(mode);
        const pos = this.lngLatToLocal(lng, lat, 0);
        this.vehiclePos = pos;
        this.vehicleBearingRad = (bearingDeg * Math.PI) / 180;
        this.vehicleBankRad = 0;
        this.spawnPulseT = 1.0;

        if (this.spawnRing) {
            this.spawnRing.position.set(pos.x, 0.5, pos.z);
            this.spawnRing.visible = true;
        }
        this.applyVehicleTransform();
        this.map?.triggerRepaint();
    }

    updateVehiclePose(lat, lng, bearingDeg, turnDeltaDeg = 0, distanceDeltaMeters = 1) {
        if (!this.activeVehicle) return;
        this.vehicleVisible = true;
        this.activeVehicle.visible = true;
        this.vehiclePos = this.lngLatToLocal(lng, lat, 0);
        this.vehicleBearingRad = (bearingDeg * Math.PI) / 180;

        // Smooth banking lean into turns (motor leans noticeably, car leans subtly)
        const bankMultiplier = this.vehicleMode === 'motor' ? 0.016 : (this.vehicleMode === 'mobil' ? 0.005 : 0);
        const targetBank = Math.max(-0.42, Math.min(0.42, -turnDeltaDeg * bankMultiplier));
        this.vehicleBankRad += (targetBank - this.vehicleBankRad) * 0.22;
        this.vehicleSpin += Math.max(0.15, distanceDeltaMeters * 0.14);

        this.applyVehicleTransform();
        this.map?.triggerRepaint();
    }

    applyVehicleTransform() {
        if (!this.activeVehicle) return;
        const s = this.activeVehicle.userData?.scaleFactor || 3.2;
        this.activeVehicle.position.set(this.vehiclePos.x, 0.2, this.vehiclePos.z);
        this.activeVehicle.scale.set(s, s, s);
        this.activeVehicle.rotation.y = -this.vehicleBearingRad;

        const tiltGroup = this.activeVehicle.userData?.tiltGroup;
        if (tiltGroup) {
            tiltGroup.rotation.z = this.vehicleBankRad;
        }

        // Spin wheels or swing walker limbs
        (this.activeVehicle.userData?.wheels || []).forEach((w) => {
            w.rotation.x = -this.vehicleSpin;
        });

        const limbs = this.activeVehicle.userData?.limbs;
        if (limbs) {
            const swing = Math.sin(this.vehicleSpin * 1.4) * 0.55;
            limbs.leftLeg.rotation.x = swing;
            limbs.rightLeg.rotation.x = -swing;
            limbs.leftArm.rotation.x = -swing * 0.7;
            limbs.rightArm.rotation.x = swing * 0.4;
        }
    }

    clearVehicle() {
        this.vehicleVisible = false;
        Object.values(this.vehicleMeshes).forEach((m) => { m.visible = false; });
        if (this.spawnRing) this.spawnRing.visible = false;
        this.hideArrivalPortal();
        this.map?.triggerRepaint();
    }

    showArrivalPortalAt(lat, lng, celebratory = true) {
        if (!this.arrivalPortal) return;
        const pos = this.lngLatToLocal(lng, lat, 0);
        this.arrivalPortal.position.set(pos.x, 0.3, pos.z);
        this.arrivalPortal.visible = true;
        this.arrivalPortal.userData.celebratory = Boolean(celebratory);
        (this.arrivalPortal.userData.particles || []).forEach((orb) => {
            orb.visible = Boolean(celebratory);
        });
        this.arrivalActive = true;
        this.map?.triggerRepaint();
    }

    hideArrivalPortal() {
        this.arrivalActive = false;
        if (this.arrivalPortal) this.arrivalPortal.visible = false;
        this.map?.triggerRepaint();
    }

    setPaused(paused) {
        this.paused = Boolean(paused);
    }

    render(gl, args) {
        if (!this.renderer || !this.scene || !this.camera || !this.originMercator) return;
        const rawMatrix = args?.defaultProjectionData?.mainMatrix || args?.modelViewProjectionMatrix || args;
        if (!rawMatrix || typeof rawMatrix.length !== 'number') return;

        const nowSec = (performance.now() - this.clockStart) / 1000;
        let needsContinuousRepaint = false;

        if (!this.paused) {
            // Animate Radar Pungli domes breathing
            if (this.showRadarDomes && this.radarDomes.length > 0) {
                this.radarDomes.forEach((dome) => {
                    const pulse = 1 + Math.sin(nowSec * 1.8 + dome.userData.phase) * 0.04;
                    dome.material.opacity = dome.userData.baseOpacity * (0.88 + Math.sin(nowSec * 1.8 + dome.userData.phase) * 0.18);
                    dome.scale.y = dome.scale.x * 0.72 * pulse;
                });
                needsContinuousRepaint = true;
            }

            // Animate Sky-Bridge glowing orbs
            if (this.journeyOrbs.length > 0) {
                this.journeyOrbs.forEach((item) => {
                    const t = (nowSec * item.speed + item.offset) % 1;
                    const pt = item.curve.getPoint(t);
                    item.mesh.position.copy(pt);
                });
                needsContinuousRepaint = true;
            }

            // Animate Spawn Pulse Ring
            if (this.spawnPulseT > 0 && this.spawnRing) {
                this.spawnPulseT = Math.max(0, this.spawnPulseT - 0.028);
                const expand = 1 + (1 - this.spawnPulseT) * 4.5;
                this.spawnRing.scale.set(expand, expand, 1);
                this.spawnRing.material.opacity = this.spawnPulseT * 0.85;
                if (this.spawnPulseT === 0) this.spawnRing.visible = false;
                needsContinuousRepaint = true;
            }

            // Animate 3D Glowing Destination / Arrival Portal!
            if (this.arrivalActive && this.arrivalPortal?.visible) {
                const { rings, particles, celebratory } = this.arrivalPortal.userData;
                rings[0].rotation.z = nowSec * 0.7;
                rings[1].rotation.z = -nowSec * 1.1;
                rings[2].rotation.z = nowSec * 1.4;
                rings[1].position.y = 12 + Math.sin(nowSec * 2.0) * 1.8;
                rings[2].position.y = 22 + Math.cos(nowSec * 1.8) * 2.0;

                if (celebratory) {
                    particles.forEach((orb) => {
                        const u = orb.userData;
                        const progress = ((nowSec * u.speed + u.phase) % 2.4) / 2.4;
                        const a = u.angle + nowSec * 0.75;
                        orb.position.set(
                            Math.cos(a) * u.radius,
                            2 + progress * 38,
                            Math.sin(a) * u.radius
                        );
                        orb.material.opacity = Math.sin(progress * Math.PI) * 0.92;
                    });
                }
                needsContinuousRepaint = true;
            }
        }

        // Exact MapLibre Mercator -> Three.js Y-up local meters matrix!
        const rotationX = new THREE.Matrix4().makeRotationAxis(new THREE.Vector3(1, 0, 0), Math.PI / 2);
        const l = new THREE.Matrix4()
            .makeTranslation(this.originMercator.x, this.originMercator.y, this.originMercator.z)
            .scale(new THREE.Vector3(this.meterScale, -this.meterScale, this.meterScale))
            .multiply(rotationX);

        const m = new THREE.Matrix4().fromArray(rawMatrix);
        this.camera.projectionMatrix = m.multiply(l);

        this.renderer.resetState();
        this.renderer.render(this.scene, this.camera);

        if (needsContinuousRepaint && !document.hidden) {
            this.map?.triggerRepaint();
        }
    }

    onRemove() {
        disposeObject3D(this.scene);
        this.renderer?.dispose();
        this.renderer = null;
        this.scene = null;
        this.camera = null;
        this.map = null;
    }
}
