import * as THREE from 'three';
import { CIVIC_COLORS } from './palette';

function roundedRectShape(w, h, r) {
    const s = new THREE.Shape();
    const x = -w / 2;
    const y = -h / 2;
    s.moveTo(x + r, y);
    s.lineTo(x + w - r, y);
    s.quadraticCurveTo(x + w, y, x + w, y + r);
    s.lineTo(x + w, y + h - r);
    s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    s.lineTo(x + r, y + h);
    s.quadraticCurveTo(x, y + h, x, y + h - r);
    s.lineTo(x, y + r);
    s.quadraticCurveTo(x, y, x + r, y);
    return s;
}

export function buildCivicEnvironment(mats, profile = 'high') {
    const envGroup = new THREE.Group();

    // 1. Sculpted Rounded Architectural Diorama Plinth Island
    const islandShape = roundedRectShape(8.4, 6.8, 0.72);
    const islandGeo = new THREE.ExtrudeGeometry(islandShape, {
        depth: 0.34,
        bevelEnabled: true,
        bevelThickness: 0.06,
        bevelSize: 0.06,
        bevelSegments: 3,
    });
    islandGeo.rotateX(Math.PI / 2);
    const island = new THREE.Mesh(islandGeo, mats.limestone);
    island.position.y = -0.02;
    island.receiveShadow = true;
    envGroup.add(island);

    // Underside deep-forest architectural trim frame
    const underGeo = new THREE.ExtrudeGeometry(roundedRectShape(8.05, 6.45, 0.65), {
        depth: 0.14,
        bevelEnabled: false,
    });
    underGeo.rotateX(Math.PI / 2);
    const underBase = new THREE.Mesh(underGeo, mats.forest);
    underBase.position.y = -0.36;
    envGroup.add(underBase);

    // 2. Landscaped Park Zones (Warm Emerald Civic Greens)
    const parkPads = [
        { x: -1.4, z: 1.55, w: 1.35, d: 1.15 },
        { x: 1.55, z: -2.05, w: 1.35, d: 1.05 },
        { x: 1.45, z: 2.05, w: 1.25, d: 0.95 },
        { x: -3.35, z: -0.35, w: 0.85, d: 1.25 },
    ];
    parkPads.forEach((p) => {
        const pad = new THREE.Mesh(new THREE.BoxGeometry(p.w, 0.035, p.d), mats.grass);
        pad.position.set(p.x, 0.018, p.z);
        pad.receiveShadow = true;
        envGroup.add(pad);
    });

    // 3. Connected Civic Road Network & Sidewalks
    const roadSegments = [
        // Central East-West Civic Boulevard
        { x: 0, z: 0.78, w: 7.2, d: 0.64 },
        // Northern Institutional Avenue
        { x: 0, z: -1.18, w: 6.8, d: 0.56 },
        // Central North-South Spine from SAKPINTU Gateway -> MPP -> Dukcapil
        { x: 0.02, z: 0.35, w: 0.64, d: 4.5 },
        // West connector (Polsek <-> Imigrasi)
        { x: -2.05, z: -0.2, w: 0.54, d: 2.5 },
        // East connector (Samsat <-> Satpas)
        { x: 2.05, z: -0.2, w: 0.54, d: 2.5 },
    ];

    roadSegments.forEach((r) => {
        const sw = new THREE.Mesh(new THREE.BoxGeometry(r.w + 0.22, 0.016, r.d + 0.22), mats.sidewalk);
        sw.position.set(r.x, 0.008, r.z);
        sw.receiveShadow = true;
        envGroup.add(sw);

        const road = new THREE.Mesh(new THREE.BoxGeometry(r.w, 0.022, r.d), mats.asphalt);
        road.position.set(r.x, 0.014, r.z);
        road.receiveShadow = true;
        envGroup.add(road);
    });

    // Pedestrian Crosswalks & Center Lane Dashes
    const stripeMat = new THREE.MeshBasicMaterial({ color: 0xfaf9f5, transparent: true, opacity: 0.85 });
    const crosswalks = [
        { x: 0.02, z: 1.38, rot: 0 },
        { x: -1.1, z: 0.78, rot: Math.PI / 2 },
        { x: 1.15, z: 0.78, rot: Math.PI / 2 },
        { x: 0.02, z: -0.78, rot: 0 },
    ];
    crosswalks.forEach((cw) => {
        const g = new THREE.Group();
        g.position.set(cw.x, 0.028, cw.z);
        g.rotation.y = cw.rot;
        for (let i = -2; i <= 2; i++) {
            const bar = new THREE.Mesh(new THREE.PlaneGeometry(0.06, 0.28), stripeMat);
            bar.rotation.x = -Math.PI / 2;
            bar.position.x = i * 0.1;
            g.add(bar);
        }
        envGroup.add(g);
    });

    // 4. Instanced Stylized Architectural Trees (Optimized Draw Calls!)
    const treePositions = [
        [-3.55, 1.85], [-3.4, 2.45], [-1.75, 1.9], [-1.1, 1.35],
        [-3.55, -0.2], [-3.4, -0.75], [-3.55, -2.55], [-2.15, -2.7],
        [-0.3, -2.65], [1.15, -2.15], [1.75, -2.35], [3.55, -2.45],
        [3.65, -0.35], [3.55, 2.25], [1.6, 2.15], [1.15, 2.4],
        [-1.05, 2.55], [0.95, -1.68],
    ];
    const activeTrees = profile === 'high' ? treePositions : treePositions.slice(0, 12);

    const trunkGeo = new THREE.CylinderGeometry(0.032, 0.045, 0.24, 7);
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x6b5344, roughness: 0.9 });
    const crownGeo = new THREE.IcosahedronGeometry(0.22, 1);
    const crownMat = new THREE.MeshStandardMaterial({ color: CIVIC_COLORS.treeMid, roughness: 0.82 });

    const trunks = new THREE.InstancedMesh(trunkGeo, trunkMat, activeTrees.length);
    const crowns = new THREE.InstancedMesh(crownGeo, crownMat, activeTrees.length);
    trunks.castShadow = profile === 'high';
    crowns.castShadow = profile === 'high';
    crowns.receiveShadow = true;

    const dummy = new THREE.Object3D();
    const color = new THREE.Color();
    const canopyPalette = [CIVIC_COLORS.treeDark, CIVIC_COLORS.treeMid, CIVIC_COLORS.treeLight];

    activeTrees.forEach(([x, z], idx) => {
        const s = 0.82 + ((idx * 37) % 10) * 0.045;
        dummy.position.set(x, 0.12 * s, z);
        dummy.scale.set(s, s, s);
        dummy.rotation.y = idx * 0.8;
        dummy.updateMatrix();
        trunks.setMatrixAt(idx, dummy.matrix);

        dummy.position.set(x, 0.34 * s, z);
        dummy.scale.set(s, s * 1.15, s);
        dummy.updateMatrix();
        crowns.setMatrixAt(idx, dummy.matrix);

        color.setHex(canopyPalette[idx % canopyPalette.length]);
        crowns.setColorAt(idx, color);
    });

    envGroup.add(trunks);
    envGroup.add(crowns);

    // 5. Miniature Warm Civic Street Lamps (High profile)
    if (profile === 'high') {
        const lampSpots = [
            [-1.55, 0.38], [1.55, 0.38], [-0.42, 1.65], [0.46, 1.65], [-1.55, -1.55], [1.55, -1.55],
        ];
        const poleGeo = new THREE.CylinderGeometry(0.015, 0.02, 0.44, 6);
        const bulbGeo = new THREE.SphereGeometry(0.04, 8, 8);
        const bulbMat = new THREE.MeshBasicMaterial({ color: 0xffe4a1 });

        lampSpots.forEach(([x, z]) => {
            const pole = new THREE.Mesh(poleGeo, mats.forest);
            pole.position.set(x, 0.22, z);
            envGroup.add(pole);

            const bulb = new THREE.Mesh(bulbGeo, bulbMat);
            bulb.position.set(x, 0.45, z);
            envGroup.add(bulb);
        });
    }

    return envGroup;
}

/**
 * Builds a glowing elevated civic route ribbon connecting selected institutions cleanly.
 */
export function buildJourneyRouteVisual(stopKeys, institutions) {
    const group = new THREE.Group();
    const rawPoints = [];

    stopKeys.forEach((key) => {
        const inst = institutions[key];
        if (!inst) return;
        // Pull waypoint gently onto the road apron in front of the building
        const [x, , z] = inst.pos;
        const apronX = x === 0 ? 0.02 : (Math.abs(x) > 2.2 ? x * 0.72 : x * 0.82);
        const apronZ = z > 1.8 ? z - 0.55 : (z < -1.2 ? z + 0.62 : z + 0.58);
        rawPoints.push(new THREE.Vector3(apronX, 0.055, apronZ));
    });

    if (rawPoints.length < 2) {
        return { group, curve: null };
    }

    const curve = new THREE.CatmullRomCurve3(rawPoints, false, 'catmullrom', 0.25);

    const tubeGeo = new THREE.TubeGeometry(curve, 64, 0.048, 8, false);
    const tubeMat = new THREE.MeshStandardMaterial({
        color: 0x35b88a,
        emissive: 0x087f5b,
        emissiveIntensity: 0.55,
        roughness: 0.3,
        transparent: true,
        opacity: 0.92,
    });
    const tube = new THREE.Mesh(tubeGeo, tubeMat);
    group.add(tube);

    // Golden checkpoint discs along each stop
    const markerGeo = new THREE.CylinderGeometry(0.14, 0.14, 0.03, 18);
    const markerMat = new THREE.MeshStandardMaterial({
        color: 0xd6a44a,
        emissive: 0xd6a44a,
        emissiveIntensity: 0.3,
        roughness: 0.35,
    });
    rawPoints.forEach((pt) => {
        const disc = new THREE.Mesh(markerGeo, markerMat);
        disc.position.set(pt.x, 0.04, pt.z);
        group.add(disc);
    });

    return { group, curve };
}
