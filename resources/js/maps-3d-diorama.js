import * as THREE from 'three';

const CATEGORY_ACCENTS = {
    mpp: { primary: 0x059669, secondary: 0x10b981, light: 0xd1fae5 },
    dukcapil: { primary: 0x6d28d9, secondary: 0x8b5cf6, light: 0xede9fe },
    imigrasi: { primary: 0x0d9488, secondary: 0x14b8a6, light: 0xccfbf1 },
    satpas: { primary: 0x2563eb, secondary: 0x3b82f6, light: 0xdbeafe },
    polsek: { primary: 0xd97706, secondary: 0xf59e0b, light: 0xfef3c7 },
    klinik_sim: { primary: 0xe11d48, secondary: 0xf43f5e, light: 0xffe4e6 },
};

const ATMOSPHERE_THEMES = {
    day: {
        skyTop: '#2493DF',
        skyMid: '#7DD3FC',
        skyHorizon: '#FFF4D4',
        sunColor: '#FFFBEB',
        sunHalo: 'rgba(255, 240, 180, 0.72)',
        fogColor: 0xdcf0fb,
        fogDensity: 0.0021,
        hemiSky: 0xc2e9ff,
        hemiGround: 0x86c98e,
        hemiInt: 1.05,
        sunLightColor: 0xfff7e0,
        sunInt: 2.05,
        sunPos: [56, 48, -72],
        fillColor: 0xbae6fd,
        fillInt: 0.55,
        windowEmissive: 0x000000,
        windowEmissiveInt: 0,
        lampGlow: 0.0,
        headlightOpacity: 0.24,
        cloudColor: 0xffffff,
        cloudOpacity: 0.92,
        exposure: 1.16,
    },
    sunset: {
        skyTop: '#312E81',
        skyMid: '#EA580C',
        skyHorizon: '#FDE68A',
        sunColor: '#FEF08A',
        sunHalo: 'rgba(253, 186, 116, 0.8)',
        fogColor: 0xf7caa2,
        fogDensity: 0.0028,
        hemiSky: 0xffd1a8,
        hemiGround: 0x70546b,
        hemiInt: 0.92,
        sunLightColor: 0xffb366,
        sunInt: 2.15,
        sunPos: [74, 22, -80],
        fillColor: 0xc4b5fd,
        fillInt: 0.48,
        windowEmissive: 0xfde047,
        windowEmissiveInt: 0.42,
        lampGlow: 0.65,
        headlightOpacity: 0.48,
        cloudColor: 0xffedd5,
        cloudOpacity: 0.88,
        exposure: 1.1,
    },
    night: {
        skyTop: '#040B1A',
        skyMid: '#0D213F',
        skyHorizon: '#164E63',
        sunColor: '#7DD3FC',
        sunHalo: 'rgba(56, 189, 248, 0.42)',
        fogColor: 0x0c2436,
        fogDensity: 0.0032,
        hemiSky: 0x38bdf8,
        hemiGround: 0x0f172a,
        hemiInt: 0.68,
        sunLightColor: 0x93c5fd,
        sunInt: 0.9,
        sunPos: [-44, 52, -64],
        fillColor: 0x34d399,
        fillInt: 0.35,
        windowEmissive: 0xfef08a,
        windowEmissiveInt: 0.95,
        lampGlow: 1.0,
        headlightOpacity: 0.72,
        cloudColor: 0x1e3a5f,
        cloudOpacity: 0.45,
        exposure: 1.06,
    },
};

/**
 * Generates a vibrant sunlit Sky Dome texture with glowing sun disc and warm horizon scatter.
 */
function createSkyTexture(theme) {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    const grad = ctx.createLinearGradient(0, 0, 0, 512);
    grad.addColorStop(0.0, theme.skyTop);
    grad.addColorStop(0.36, theme.skyMid);
    grad.addColorStop(0.54, theme.skyHorizon);
    grad.addColorStop(1.0, theme.skyHorizon);
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 1024, 512);

    // Radiant golden sun glow on upper-right horizon
    const sunGlow = ctx.createRadialGradient(690, 238, 6, 690, 238, 220);
    sunGlow.addColorStop(0, theme.sunColor);
    sunGlow.addColorStop(0.14, theme.sunHalo);
    sunGlow.addColorStop(0.48, 'rgba(255, 245, 210, 0.22)');
    sunGlow.addColorStop(1, 'rgba(255, 245, 210, 0)');
    ctx.fillStyle = sunGlow;
    ctx.fillRect(0, 0, 1024, 512);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

/**
 * Generates a lightweight procedural Studio/Sky PMREM reflection environment so clearcoat car paint,
 * glossy scooter fairings, chrome trim, glass curtain walls, and fountain water gleam realistically!
 */
function createProceduralEnvironment(renderer, theme) {
    const pmrem = new THREE.PMREMGenerator(renderer);
    pmrem.compileEquirectangularShader();

    const envScene = new THREE.Scene();
    const skyDome = new THREE.Mesh(
        new THREE.SphereGeometry(40, 24, 16),
        new THREE.MeshBasicMaterial({ map: createSkyTexture(theme), side: THREE.BackSide })
    );
    envScene.add(skyDome);

    // Bright overhead softbox light strips for sleek glossy vehicle clearcoat reflections
    const stripMat = new THREE.MeshBasicMaterial({ color: 0xffffff });
    const strip1 = new THREE.Mesh(new THREE.PlaneGeometry(24, 6), stripMat);
    strip1.position.set(14, 22, -10);
    strip1.lookAt(0, 0, 0);
    const strip2 = new THREE.Mesh(new THREE.PlaneGeometry(18, 5), new THREE.MeshBasicMaterial({ color: 0xfff5d6 }));
    strip2.position.set(-16, 18, 12);
    strip2.lookAt(0, 0, 0);
    envScene.add(strip1, strip2);

    const renderTarget = pmrem.fromScene(envScene, 0.035);
    skyDome.geometry.dispose();
    skyDome.material.map?.dispose();
    skyDome.material.dispose();
    strip1.geometry.dispose();
    strip2.geometry.dispose();
    stripMat.dispose();
    pmrem.dispose();
    return renderTarget;
}

/**
 * Clean modern asphalt texture with crisp white markings, curb edges, and subtle mineral grain.
 */
function createRoadTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#3C4652';
    ctx.fillRect(0, 0, 512, 512);

    for (let i = 0; i < 4200; i += 1) {
        const x = (i * 73) % 512;
        const y = (i * 137) % 512;
        ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.035)' : 'rgba(15,23,42,0.06)';
        ctx.fillRect(x, y, 2, 2);
    }

    // Crisp stone curb shoulders
    ctx.fillStyle = '#E2E8F0';
    ctx.fillRect(0, 0, 18, 512);
    ctx.fillRect(494, 0, 18, 512);

    // Outer solid lane borders
    ctx.fillStyle = 'rgba(255,255,255,0.82)';
    ctx.fillRect(28, 0, 6, 512);
    ctx.fillRect(478, 0, 6, 512);

    // Crisp dashed center divider
    ctx.fillStyle = 'rgba(255,255,255,0.92)';
    for (let y = 16; y < 512; y += 96) {
        ctx.fillRect(251, y, 10, 52);
    }

    // Secondary lane markers
    ctx.fillStyle = 'rgba(255,255,255,0.48)';
    for (let y = 16; y < 512; y += 96) {
        ctx.fillRect(140, y, 5, 40);
        ctx.fillRect(367, y, 5, 40);
    }

    const tex = new THREE.CanvasTexture(canvas);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

/**
 * Radiant architectural building facade texture with sky-reflecting blue glass windows & crisp mullions.
 */
function createBuildingFacadeTexture({
    wallColor = '#FAF7F0',
    accentColor = '#D5EDE1',
    glassTop = '#38BDF8',
    glassMid = '#0EA5E9',
    glassBot = '#1E3A5F',
    cols = 6,
    rows = 4,
} = {}) {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = wallColor;
    ctx.fillRect(0, 0, 512, 512);

    const rowH = 512 / rows;
    const colW = 512 / cols;

    for (let r = 0; r < rows; r += 1) {
        ctx.fillStyle = accentColor;
        ctx.fillRect(0, r * rowH, 512, 12);
        ctx.fillStyle = 'rgba(15, 23, 42, 0.08)';
        ctx.fillRect(0, r * rowH + 12, 512, 4);

        for (let c = 0; c < cols; c += 1) {
            const wx = c * colW + colW * 0.16;
            const wy = r * rowH + rowH * 0.22;
            const ww = colW * 0.68;
            const wh = rowH * 0.58;

            ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
            ctx.fillRect(wx - 2, wy - 2, ww + 4, wh + 4);

            const g = ctx.createLinearGradient(wx, wy, wx + ww, wy + wh);
            g.addColorStop(0, glassTop);
            g.addColorStop(0.45, glassMid);
            g.addColorStop(1, glassBot);
            ctx.fillStyle = g;
            ctx.fillRect(wx, wy, ww, wh);

            // Diagonal glossy sky sheen across window glass
            ctx.fillStyle = 'rgba(255, 255, 255, 0.22)';
            ctx.beginPath();
            ctx.moveTo(wx, wy);
            ctx.lineTo(wx + ww * 0.55, wy);
            ctx.lineTo(wx, wy + wh * 0.65);
            ctx.closePath();
            ctx.fill();

            ctx.strokeStyle = 'rgba(255,255,255,0.65)';
            ctx.lineWidth = 2.5;
            ctx.strokeRect(wx, wy, ww, wh);
            ctx.beginPath();
            ctx.moveTo(wx + ww / 2, wy);
            ctx.lineTo(wx + ww / 2, wy + wh);
            ctx.stroke();
        }
    }

    const tex = new THREE.CanvasTexture(canvas);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 4;
    return tex;
}

/**
 * Luminous glowing emerald-cyan route ribbon with crisp flowing white forward chevrons.
 */
function createRouteChevronTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 256;
    const ctx = canvas.getContext('2d');

    ctx.clearRect(0, 0, 256, 256);

    const grad = ctx.createLinearGradient(0, 0, 256, 0);
    grad.addColorStop(0.0, 'rgba(45, 212, 191, 0.0)');
    grad.addColorStop(0.12, 'rgba(45, 212, 191, 0.78)');
    grad.addColorStop(0.28, 'rgba(16, 185, 129, 0.94)');
    grad.addColorStop(0.5, 'rgba(110, 231, 183, 0.98)');
    grad.addColorStop(0.72, 'rgba(16, 185, 129, 0.94)');
    grad.addColorStop(0.88, 'rgba(45, 212, 191, 0.78)');
    grad.addColorStop(1.0, 'rgba(45, 212, 191, 0.0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 256, 256);

    ctx.fillStyle = 'rgba(236, 253, 245, 0.92)';
    ctx.fillRect(34, 0, 7, 256);
    ctx.fillRect(215, 0, 7, 256);

    const drawChevron = (cy) => {
        ctx.save();
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.98)';
        ctx.lineWidth = 15;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.shadowColor = 'rgba(255, 255, 255, 0.9)';
        ctx.shadowBlur = 14;
        ctx.beginPath();
        ctx.moveTo(74, cy + 36);
        ctx.lineTo(128, cy - 18);
        ctx.lineTo(182, cy + 36);
        ctx.stroke();
        ctx.restore();
    };

    drawChevron(68);
    drawChevron(196);

    const tex = new THREE.CanvasTexture(canvas);
    tex.wrapS = THREE.ClampToEdgeWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

/**
 * Builds a flat ribbon mesh along a THREE.Curve at a given elevation & width with smooth UV flow.
 */
function buildCurveRibbonGeometry(curve, width, segments = 140, yOffset = 0.04, uvRepeatPerMeter = 0.14) {
    const points = curve.getSpacedPoints(segments);
    const totalLen = curve.getLength();
    const positions = [];
    const uvs = [];
    const indices = [];
    const up = new THREE.Vector3(0, 1, 0);

    for (let i = 0; i <= segments; i += 1) {
        const pt = points[i];
        const t = i / segments;
        const tangent = curve.getTangentAt(t).normalize();
        const right = new THREE.Vector3().crossVectors(tangent, up).normalize().multiplyScalar(width * 0.5);

        const leftPt = pt.clone().sub(right);
        const rightPt = pt.clone().add(right);

        positions.push(leftPt.x, yOffset, leftPt.z);
        positions.push(rightPt.x, yOffset, rightPt.z);

        const v = t * totalLen * uvRepeatPerMeter;
        uvs.push(0, v);
        uvs.push(1, v);

        if (i < segments) {
            const base = i * 2;
            indices.push(base, base + 1, base + 2);
            indices.push(base + 1, base + 3, base + 2);
        }
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geo.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geo.setIndex(indices);
    geo.computeVertexNormals();
    return geo;
}

/**
 * Reusable realistic 5-spoke alloy wheel with rounded torus tire, metallic rim, and brake disc!
 */
function createSpokedAlloyWheel(radius = 0.4, tireWidth = 0.24, rimColor = 0xe2e8f0) {
    const group = new THREE.Group();
    const tube = Math.min(tireWidth * 0.45, radius * 0.34);
    const tireMat = new THREE.MeshStandardMaterial({ color: 0x18212f, roughness: 0.72, metalness: 0.08 });
    const rimMat = new THREE.MeshStandardMaterial({ color: rimColor, roughness: 0.16, metalness: 0.88 });
    const rotorMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.38, metalness: 0.72 });
    const caliperMat = new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.25, metalness: 0.45 });

    // Rounded realistic rubber tire
    const tire = new THREE.Mesh(new THREE.TorusGeometry(radius - tube * 0.75, tube, 14, 24), tireMat);
    tire.rotation.y = Math.PI / 2;
    tire.castShadow = true;
    group.add(tire);

    // Metallic rim barrel
    const barrel = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.64, radius * 0.64, tireWidth * 0.78, 18), rimMat);
    barrel.rotation.z = Math.PI / 2;
    group.add(barrel);

    // Recessed dark brake rotor
    const rotor = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.48, radius * 0.48, tireWidth * 0.82, 14), rotorMat);
    rotor.rotation.z = Math.PI / 2;
    group.add(rotor);

    // 5 crisp star spokes on outer face
    const spokeGeo = new THREE.BoxGeometry(tireWidth * 0.9, radius * 0.14, radius * 1.12);
    for (let i = 0; i < 5; i += 1) {
        const spoke = new THREE.Mesh(spokeGeo, rimMat);
        spoke.rotation.x = (i / 5) * Math.PI;
        group.add(spoke);
    }

    // Center hub cap with emerald badge
    const cap = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.17, radius * 0.17, tireWidth * 0.96, 12), caliperMat);
    cap.rotation.z = Math.PI / 2;
    group.add(cap);

    return group;
}

/**
 * Vibrant Tropical Canopy Tree with layered sunlit emerald-lime foliage & blooming flowerbed base!
 */
function buildLushTree(scale = 1, seed = 0) {
    const group = new THREE.Group();
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x7c5338, roughness: 0.86 });
    const leafColors = [0x22c55e, 0x16a34a, 0x4ade80, 0x15803d, 0x65a30d];

    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.22 * scale, 0.36 * scale, 2.7 * scale, 10), trunkMat);
    trunk.position.y = 1.35 * scale;
    trunk.castShadow = true;
    trunk.receiveShadow = true;
    group.add(trunk);

    const clusters = [
        [0, 3.7, 0, 1.9],
        [-1.0, 3.0, 0.55, 1.38],
        [0.95, 3.1, -0.45, 1.4],
        [0.25, 4.55, 0.18, 1.25],
        [-0.55, 3.15, -0.78, 1.22],
        [0.65, 2.95, 0.72, 1.15],
    ];

    clusters.forEach(([x, y, z, r], idx) => {
        const mat = new THREE.MeshStandardMaterial({
            color: leafColors[(idx + seed) % leafColors.length],
            roughness: 0.62,
            metalness: 0.04,
        });
        const crown = new THREE.Mesh(new THREE.IcosahedronGeometry(r * scale, 2), mat);
        crown.position.set(x * scale, y * scale, z * scale);
        crown.scale.y = 0.88;
        crown.castShadow = true;
        crown.receiveShadow = true;
        group.add(crown);
    });

    // Colorful tropical flowerbed planter at tree base (bougainvillea pink, coral, sunny marigold!)
    const flowerPalette = [0xec4899, 0xf97316, 0xfacc15, 0xa855f7];
    const planter = new THREE.Mesh(
        new THREE.CylinderGeometry(1.15 * scale, 1.25 * scale, 0.34 * scale, 12),
        new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.6 })
    );
    planter.position.y = 0.17 * scale;
    planter.receiveShadow = true;
    group.add(planter);

    for (let f = 0; f < 5; f += 1) {
        const ang = (f / 5) * Math.PI * 2 + seed;
        const bloom = new THREE.Mesh(
            new THREE.SphereGeometry(0.24 * scale, 8, 8),
            new THREE.MeshStandardMaterial({ color: flowerPalette[(f + seed) % flowerPalette.length], roughness: 0.5 })
        );
        bloom.position.set(Math.cos(ang) * 0.72 * scale, 0.42 * scale, Math.sin(ang) * 0.72 * scale);
        group.add(bloom);
    }

    return group;
}

/**
 * Iconic Tropical Royal Palm Tree with gently arched trunk & swaying glossy emerald fronds!
 */
function buildPalmTree(scale = 1, seed = 0) {
    const group = new THREE.Group();
    const trunkCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(0, 0, 0),
        new THREE.Vector3(0.35 * scale, 2.8 * scale, 0.15 * scale),
        new THREE.Vector3(0.12 * scale, 5.8 * scale, -0.1 * scale),
        new THREE.Vector3(0, 7.6 * scale, 0),
    ]);
    const trunk = new THREE.Mesh(
        new THREE.TubeGeometry(trunkCurve, 14, 0.24 * scale, 8, false),
        new THREE.MeshStandardMaterial({ color: 0x926b4a, roughness: 0.85 })
    );
    trunk.castShadow = true;
    group.add(trunk);

    const crownGroup = new THREE.Group();
    crownGroup.position.set(0, 7.5 * scale, 0);
    const frondMat = new THREE.MeshStandardMaterial({
        color: 0x22c55e,
        roughness: 0.45,
        side: THREE.DoubleSide,
    });

    const frondShape = new THREE.Shape();
    frondShape.moveTo(0, 0);
    frondShape.quadraticCurveTo(0.42, 1.4, 0, 3.2);
    frondShape.quadraticCurveTo(-0.42, 1.4, 0, 0);
    const frondGeo = new THREE.ShapeGeometry(frondShape, 8);
    // Curve the frond gracefully downward
    const pos = frondGeo.attributes.position;
    for (let i = 0; i < pos.count; i += 1) {
        const y = pos.getY(i);
        pos.setZ(i, -(y * y) * 0.18);
    }
    frondGeo.computeVertexNormals();

    for (let i = 0; i < 8; i += 1) {
        const frond = new THREE.Mesh(frondGeo, frondMat);
        const angle = (i / 8) * Math.PI * 2 + seed * 0.4;
        frond.rotation.y = angle;
        frond.rotation.x = 0.72 + (i % 2) * 0.22;
        frond.scale.setScalar(scale);
        frond.castShadow = true;
        crownGroup.add(frond);
    }

    group.add(crownGroup);
    group.userData = { crownGroup, phase: seed * 1.1 };
    return group;
}

/**
 * Sleek modern curved boulevard streetlamp (with glowing warm bulb in Sunset/Night).
 */
function buildStreetLamp(facingSign = 1) {
    const group = new THREE.Group();
    const poleMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.3, metalness: 0.78 });
    const bulbMat = new THREE.MeshBasicMaterial({ color: 0xfef9c3 });

    const curve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(0, 0, 0),
        new THREE.Vector3(0, 5.2, 0),
        new THREE.Vector3(facingSign * 0.55, 6.2, 0),
        new THREE.Vector3(facingSign * 1.55, 6.08, 0),
    ]);
    const pole = new THREE.Mesh(new THREE.TubeGeometry(curve, 16, 0.1, 8, false), poleMat);
    pole.castShadow = true;
    group.add(pole);

    const lampHead = new THREE.Mesh(new THREE.CapsuleGeometry(0.16, 0.34, 6, 10), poleMat);
    lampHead.rotation.z = Math.PI / 2;
    lampHead.position.set(facingSign * 1.58, 6.04, 0);
    group.add(lampHead);

    const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.22, 10, 8), bulbMat);
    bulb.position.set(facingSign * 1.58, 5.9, 0);
    group.add(bulb);

    const haloMat = new THREE.MeshBasicMaterial({
        color: 0xfef08a,
        transparent: true,
        opacity: 0,
        depthWrite: false,
    });
    const halo = new THREE.Mesh(new THREE.SphereGeometry(1.25, 12, 10), haloMat);
    halo.position.set(facingSign * 1.58, 5.8, 0);
    group.add(halo);

    group.userData = { haloMat };
    return group;
}

/**
 * Glowing modern Indonesian Transit Shelter / SAKPINTU Smart Kiosk along the sidewalk!
 */
function buildSmartBusShelter() {
    const group = new THREE.Group();
    const frameMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.25, metalness: 0.72 });
    const roofMat = new THREE.MeshPhysicalMaterial({ color: 0x059669, roughness: 0.2, metalness: 0.25, clearcoat: 0.8 });
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: 0x7dd3fc,
        roughness: 0.08,
        metalness: 0.15,
        transparent: true,
        opacity: 0.55,
    });
    const screenMat = new THREE.MeshBasicMaterial({ color: 0x34d399 });

    const roof = new THREE.Mesh(new THREE.BoxGeometry(4.4, 0.18, 2.0), roofMat);
    roof.position.set(0, 2.85, 0);
    roof.castShadow = true;
    group.add(roof);

    [-1.9, 1.9].forEach((x) => {
        const post = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 2.8, 8), frameMat);
        post.position.set(x, 1.4, -0.75);
        post.castShadow = true;
        group.add(post);
    });

    const backGlass = new THREE.Mesh(new THREE.BoxGeometry(3.7, 2.3, 0.08), glassMat);
    backGlass.position.set(0, 1.4, -0.75);
    group.add(backGlass);

    const bench = new THREE.Mesh(new THREE.BoxGeometry(2.6, 0.16, 0.55), new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.5 }));
    bench.position.set(-0.35, 0.65, -0.2);
    group.add(bench);

    // Digital glowing transit board
    const totem = new THREE.Mesh(new THREE.BoxGeometry(0.75, 2.1, 0.18), frameMat);
    totem.position.set(1.6, 1.15, 0);
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(0.58, 1.3), screenMat);
    screen.position.set(1.6, 1.28, 0.1);
    group.add(totem, screen);

    return group;
}

/**
 * Animated Waving Indonesian Flag (Merah-Putih) on a gleaming chrome flagpole!
 */
function buildIndonesianFlag() {
    const group = new THREE.Group();
    const poleMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.18, metalness: 0.92 });
    const goldMat = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.22, metalness: 0.85 });

    const pedestal = new THREE.Mesh(new THREE.CylinderGeometry(0.6, 0.85, 0.6, 12), new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.5 }));
    pedestal.position.y = 0.3;
    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.09, 0.13, 13.5, 10), poleMat);
    pole.position.y = 7.0;
    pole.castShadow = true;
    const finial = new THREE.Mesh(new THREE.SphereGeometry(0.22, 12, 10), goldMat);
    finial.position.y = 13.85;
    group.add(pedestal, pole, finial);

    // Dual-stripe Merah-Putih canvas texture
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 160;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = '#DC2626';
    ctx.fillRect(0, 0, 256, 80);
    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, 80, 256, 80);
    const flagTex = new THREE.CanvasTexture(canvas);
    flagTex.colorSpace = THREE.SRGBColorSpace;

    const flagGeo = new THREE.PlaneGeometry(3.8, 2.35, 16, 6);
    flagGeo.translate(1.9, 0, 0);
    const flagMesh = new THREE.Mesh(
        flagGeo,
        new THREE.MeshStandardMaterial({ map: flagTex, roughness: 0.52, side: THREE.DoubleSide })
    );
    flagMesh.position.set(0.1, 12.25, 0);
    flagMesh.castShadow = true;
    group.add(flagMesh);

    group.userData = { flagGeo, basePos: Float32Array.from(flagGeo.attributes.position.array) };
    return group;
}

/**
 * Animated Sparkling Civic Plaza Water Fountain with shimmering turquoise pool & arching water jets!
 */
function buildPlazaFountain() {
    const group = new THREE.Group();
    const stoneMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.45 });
    const waterMat = new THREE.MeshPhysicalMaterial({
        color: 0x06b6d4,
        roughness: 0.08,
        metalness: 0.15,
        clearcoat: 1.0,
        transparent: true,
        opacity: 0.85,
    });

    const rim = new THREE.Mesh(new THREE.TorusGeometry(4.2, 0.34, 12, 36), stoneMat);
    rim.rotation.x = Math.PI / 2;
    rim.position.y = 0.56;
    rim.receiveShadow = true;
    group.add(rim);

    const waterDisc = new THREE.Mesh(new THREE.CircleGeometry(4.1, 36), waterMat);
    waterDisc.rotation.x = -Math.PI / 2;
    waterDisc.position.y = 0.62;
    group.add(waterDisc);

    const spire = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.78, 1.35, 14), stoneMat);
    spire.position.y = 1.05;
    group.add(spire);

    // 18 animated sparkling water droplets arcing outward from the center jet!
    const droplets = [];
    const dropGeo = new THREE.SphereGeometry(0.15, 8, 8);
    const dropMat = new THREE.MeshBasicMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.88 });
    for (let i = 0; i < 18; i += 1) {
        const drop = new THREE.Mesh(dropGeo, dropMat);
        drop.userData = {
            angle: (i / 18) * Math.PI * 2,
            phase: (i % 6) / 6,
            maxR: 2.3 + (i % 3) * 0.45,
            maxH: 2.8 + (i % 2) * 0.7,
        };
        group.add(drop);
        droplets.push(drop);
    }

    group.userData = { droplets, waterDisc };
    return group;
}

/**
 * Grand Neoclassical-Modern Indonesian Civic Hero Building (Radiant sunlit ivory, reflective glass atrium, lush plaza!).
 */
function buildHeroCivicBuilding(accent = CATEGORY_ACCENTS.mpp) {
    const group = new THREE.Group();

    const creamMat = new THREE.MeshStandardMaterial({ color: 0xfbfaf5, roughness: 0.34, metalness: 0.06 });
    const stoneMat = new THREE.MeshStandardMaterial({ color: 0xebe8df, roughness: 0.5 });
    const roofMat = new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.38, metalness: 0.3 });
    const accentMat = new THREE.MeshPhysicalMaterial({ color: accent.primary, roughness: 0.22, metalness: 0.28, clearcoat: 0.7 });
    const glassTex = createBuildingFacadeTexture({
        wallColor: '#FAF8F2',
        accentColor: '#D1FAE5',
        glassTop: '#7DD3FC',
        glassMid: '#0284C7',
        glassBot: '#1E3A5F',
        cols: 8,
        rows: 3,
    });
    const wingFacadeMat = new THREE.MeshStandardMaterial({ map: glassTex, roughness: 0.28, metalness: 0.25 });
    const centerGlassMat = new THREE.MeshPhysicalMaterial({
        color: 0x0284c7,
        roughness: 0.08,
        metalness: 0.65,
        clearcoat: 1.0,
    });

    const podium = new THREE.Mesh(new THREE.BoxGeometry(36, 1.3, 22), stoneMat);
    podium.position.set(0, 0.65, 0);
    podium.receiveShadow = true;
    group.add(podium);

    const mainBody = new THREE.Mesh(new THREE.BoxGeometry(28, 12.6, 15.5), wingFacadeMat);
    mainBody.position.set(0, 7.5, -0.5);
    mainBody.castShadow = true;
    mainBody.receiveShadow = true;
    group.add(mainBody);

    [-14.5, 14.5].forEach((xPos) => {
        const wing = new THREE.Mesh(new THREE.BoxGeometry(8.5, 10.6, 13.5), wingFacadeMat);
        wing.position.set(xPos, 6.5, 0.6);
        wing.castShadow = true;
        wing.receiveShadow = true;
        group.add(wing);

        const wingRoof = new THREE.Mesh(new THREE.ConeGeometry(7.2, 2.9, 4), roofMat);
        wingRoof.rotation.y = Math.PI / 4;
        wingRoof.scale.set(1.05, 1, 1.45);
        wingRoof.position.set(xPos, 13.2, 0.6);
        wingRoof.castShadow = true;
        group.add(wingRoof);
    });

    const atriumGlass = new THREE.Mesh(new THREE.BoxGeometry(11.6, 10.4, 0.9), centerGlassMat);
    atriumGlass.position.set(0, 6.9, 7.25);
    group.add(atriumGlass);

    for (let i = 0; i < 6; i += 1) {
        const px = -5.6 + i * 2.24;
        const pillar = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.38, 11.4, 14), creamMat);
        pillar.position.set(px, 6.9, 8.1);
        pillar.castShadow = true;
        group.add(pillar);
    }

    const cornice = new THREE.Mesh(new THREE.BoxGeometry(30.4, 1.1, 17.6), creamMat);
    cornice.position.set(0, 14.1, 0.2);
    cornice.castShadow = true;
    group.add(cornice);

    const accentBand = new THREE.Mesh(new THREE.BoxGeometry(15.6, 0.92, 1.25), accentMat);
    accentBand.position.set(0, 13.25, 8.18);
    group.add(accentBand);

    const mainRoof = new THREE.Mesh(new THREE.ConeGeometry(16.4, 4.5, 4), roofMat);
    mainRoof.rotation.y = Math.PI / 4;
    mainRoof.scale.set(1.38, 1, 0.92);
    mainRoof.position.set(0, 16.8, -0.2);
    mainRoof.castShadow = true;
    group.add(mainRoof);

    const canopy = new THREE.Mesh(new THREE.BoxGeometry(11.6, 0.72, 4.4), creamMat);
    canopy.position.set(0, 4.7, 9.6);
    canopy.castShadow = true;
    group.add(canopy);

    const canopyTrim = new THREE.Mesh(new THREE.BoxGeometry(11.8, 0.3, 4.6), accentMat);
    canopyTrim.position.set(0, 5.06, 9.6);
    group.add(canopyTrim);

    // Bright landscaped civic front plaza
    const plaza = new THREE.Mesh(
        new THREE.CylinderGeometry(11.6, 12.4, 0.4, 48),
        new THREE.MeshStandardMaterial({ color: 0xf1f5f2, roughness: 0.55 })
    );
    plaza.position.set(0, 0.2, 13.5);
    plaza.receiveShadow = true;
    group.add(plaza);

    group.userData = { accentMat, wingFacadeMat, centerGlassMat };
    return group;
}

/**
 * Luminous Frosted Emerald Arrival Portal with rising celebration orbs!
 */
function buildArrivalPortal() {
    const group = new THREE.Group();

    const floorMat = new THREE.MeshBasicMaterial({
        color: 0x34d399,
        transparent: true,
        opacity: 0.22,
        side: THREE.DoubleSide,
        depthWrite: false,
    });
    const ringMat1 = new THREE.MeshBasicMaterial({ color: 0x10b981, transparent: true, opacity: 0.95 });
    const ringMat2 = new THREE.MeshBasicMaterial({ color: 0x6ee7b7, transparent: true, opacity: 0.8 });
    const cylMat = new THREE.MeshBasicMaterial({
        color: 0x34d399,
        transparent: true,
        opacity: 0.18,
        side: THREE.DoubleSide,
        depthWrite: false,
    });

    const floorDisc = new THREE.Mesh(new THREE.CircleGeometry(10.6, 48), floorMat);
    floorDisc.rotation.x = -Math.PI / 2;
    floorDisc.position.y = 0.44;

    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(10.6, 0.34, 14, 64), ringMat1);
    ring1.rotation.x = Math.PI / 2;
    ring1.position.y = 0.65;

    const ring2 = new THREE.Mesh(new THREE.TorusGeometry(10.1, 0.22, 12, 64), ringMat2);
    ring2.rotation.x = Math.PI / 2;
    ring2.position.y = 4.2;

    const ring3 = new THREE.Mesh(new THREE.TorusGeometry(9.6, 0.16, 10, 56), ringMat2);
    ring3.rotation.x = Math.PI / 2;
    ring3.position.y = 7.4;

    const cylinder = new THREE.Mesh(new THREE.CylinderGeometry(10.2, 10.6, 8.2, 48, 1, true), cylMat);
    cylinder.position.y = 4.5;

    const particles = [];
    const orbGeo = new THREE.SphereGeometry(0.32, 10, 10);
    for (let i = 0; i < 24; i += 1) {
        const color = i % 3 === 0 ? 0xfef08a : (i % 2 === 0 ? 0x34d399 : 0x38bdf8);
        const orb = new THREE.Mesh(orbGeo, new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0.92 }));
        const angle = (i / 24) * Math.PI * 2;
        const radius = 6.2 + (i % 3) * 1.9;
        orb.userData = { angle, radius, phase: i * 0.44, speed: 0.58 + (i % 3) * 0.18 };
        orb.position.set(Math.cos(angle) * radius, 1 + (i % 6), Math.sin(angle) * radius);
        orb.visible = false;
        group.add(orb);
        particles.push(orb);
    }

    group.add(floorDisc, ring1, ring2, ring3, cylinder);
    group.userData = { rings: [ring1, ring2, ring3], cylinder, particles, celebratory: false };
    return group;
}

/**
 * SCULPTED AERODYNAMIC 3D SMART SCOOTER (Vespa Elettrica / PCX-inspired) + STYLIZED RIDER (ZERO BOXES! Faces -Z).
 */
export function buildDetailedScooter() {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const emeraldGloss = new THREE.MeshPhysicalMaterial({
        color: 0x059669,
        roughness: 0.14,
        metalness: 0.34,
        clearcoat: 1.0,
        clearcoatRoughness: 0.06,
    });
    const pearlWhite = new THREE.MeshPhysicalMaterial({
        color: 0xf8fafc,
        roughness: 0.14,
        metalness: 0.2,
        clearcoat: 1.0,
        clearcoatRoughness: 0.08,
    });
    const jacketMat = new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.38, metalness: 0.08 });
    const leatherMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.62, metalness: 0.12 });
    const chromeMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.12, metalness: 0.95 });
    const visorGlassMat = new THREE.MeshPhysicalMaterial({
        color: 0x0f172a,
        roughness: 0.06,
        metalness: 0.5,
        clearcoat: 1.0,
        transparent: true,
        opacity: 0.88,
    });
    const lampMat = new THREE.MeshBasicMaterial({ color: 0xfffbeb });
    const tailMat = new THREE.MeshBasicMaterial({ color: 0xff2e44 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.68 });

    // 1. Spoked Alloy Front & Rear Wheels
    const frontWheel = createSpokedAlloyWheel(0.42, 0.24);
    frontWheel.position.set(0, 0.42, -1.08);
    const rearWheel = createSpokedAlloyWheel(0.42, 0.26);
    rearWheel.position.set(0, 0.42, 0.96);
    tiltGroup.add(frontWheel, rearWheel);

    // 2. Sculpted Curved Front Mudguard Fender + Twin Chrome Fork Tubes
    const fenderGeo = new THREE.CylinderGeometry(0.48, 0.48, 0.3, 16, 1, true, -Math.PI * 0.42, Math.PI * 0.72);
    fenderGeo.rotateZ(Math.PI / 2);
    const frontFender = new THREE.Mesh(fenderGeo, emeraldGloss);
    frontFender.position.set(0, 0.44, -1.08);
    frontFender.castShadow = true;
    tiltGroup.add(frontFender);

    [-0.16, 0.16].forEach((fx) => {
        const fork = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.032, 0.84, 8), chromeMat);
        fork.position.set(fx, 0.84, -0.96);
        fork.rotation.x = 0.25;
        tiltGroup.add(fork);
    });

    // 3. Sculpted Aerodynamic Scooter Side Silhouette (Curved Apron + Step-Through Deck + Tapered Rear Cowl!)
    const bodyShape = new THREE.Shape();
    // 2D shape in (x = Z forward/back, y = Y height), then rotated so +x -> +Z
    bodyShape.moveTo(-1.12, 0.78); // front nose tip
    bodyShape.quadraticCurveTo(-1.05, 1.38, -0.78, 1.44); // sweeping front apron top
    bodyShape.quadraticCurveTo(-0.62, 1.42, -0.58, 0.66); // inner leg shield curve
    bodyShape.lineTo(0.02, 0.56); // floorboard top
    bodyShape.quadraticCurveTo(0.18, 0.96, 0.42, 1.06); // seat base rise
    bodyShape.quadraticCurveTo(0.95, 1.12, 1.32, 0.96); // sporty tail top
    bodyShape.quadraticCurveTo(1.38, 0.74, 1.16, 0.64); // sleek rounded tail tip
    bodyShape.quadraticCurveTo(0.84, 0.54, 0.56, 0.46); // rear wheel arch clearance
    bodyShape.lineTo(-0.56, 0.4); // under-deck keel
    bodyShape.quadraticCurveTo(-0.98, 0.48, -1.12, 0.78);

    const bodyGeo = new THREE.ExtrudeGeometry(bodyShape, {
        depth: 0.56,
        bevelEnabled: true,
        bevelThickness: 0.14,
        bevelSize: 0.11,
        bevelSegments: 5,
        curveSegments: 16,
    });
    bodyGeo.center();
    bodyGeo.rotateY(-Math.PI / 2); // align X->Z so front nose points toward -Z!
    const bodyMesh = new THREE.Mesh(bodyGeo, emeraldGloss);
    bodyMesh.position.set(0, 0.88, 0.08);
    bodyMesh.castShadow = true;
    bodyMesh.receiveShadow = true;
    tiltGroup.add(bodyMesh);

    // Sculpted Pearl-White Side Accent Cowls (gives Vespa/PCX two-tone luxury look!)
    const trimShape = new THREE.Shape();
    trimShape.moveTo(0.15, 0.65);
    trimShape.quadraticCurveTo(0.7, 0.95, 1.24, 0.84);
    trimShape.quadraticCurveTo(1.16, 0.62, 0.62, 0.54);
    trimShape.closePath();
    const trimGeo = new THREE.ExtrudeGeometry(trimShape, {
        depth: 0.76,
        bevelEnabled: true,
        bevelThickness: 0.06,
        bevelSize: 0.05,
        bevelSegments: 3,
    });
    trimGeo.center();
    trimGeo.rotateY(-Math.PI / 2);
    const sideCowls = new THREE.Mesh(trimGeo, pearlWhite);
    sideCowls.position.set(0, 0.78, 0.64);
    tiltGroup.add(sideCowls);

    // Pearl-White Front Shield Tie + Mini Tinted Windscreen
    const tie = new THREE.Mesh(new THREE.CapsuleGeometry(0.16, 0.56, 8, 12), pearlWhite);
    tie.position.set(0, 1.06, -0.96);
    tie.rotation.x = 0.24;
    tiltGroup.add(tie);

    const screenGeo = new THREE.CylinderGeometry(0.32, 0.36, 0.38, 14, 1, true, -Math.PI * 0.35, Math.PI * 0.7);
    const windscreen = new THREE.Mesh(screenGeo, visorGlassMat);
    windscreen.rotation.y = Math.PI;
    windscreen.rotation.x = -0.26;
    windscreen.position.set(0, 1.66, -0.82);
    tiltGroup.add(windscreen);

    // 4. Sculpted Contoured Two-Tier Leather Seat + Chrome Rear Grab Rail + Exhaust Pipe
    const seatShape = new THREE.Shape();
    seatShape.moveTo(-0.46, 0.0);
    seatShape.quadraticCurveTo(-0.34, 0.22, -0.02, 0.2);
    seatShape.quadraticCurveTo(0.24, 0.28, 0.56, 0.24);
    seatShape.quadraticCurveTo(0.64, 0.12, 0.52, 0.0);
    seatShape.closePath();
    const seatGeo = new THREE.ExtrudeGeometry(seatShape, {
        depth: 0.46,
        bevelEnabled: true,
        bevelThickness: 0.08,
        bevelSize: 0.07,
        bevelSegments: 4,
    });
    seatGeo.center();
    seatGeo.rotateY(-Math.PI / 2);
    const seat = new THREE.Mesh(seatGeo, leatherMat);
    seat.position.set(0, 1.18, 0.42);
    seat.castShadow = true;
    tiltGroup.add(seat);

    const grabCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(-0.28, 1.14, 0.86),
        new THREE.Vector3(-0.24, 1.22, 1.24),
        new THREE.Vector3(0, 1.24, 1.32),
        new THREE.Vector3(0.24, 1.22, 1.24),
        new THREE.Vector3(0.28, 1.14, 0.86),
    ]);
    const grabRail = new THREE.Mesh(new THREE.TubeGeometry(grabCurve, 16, 0.036, 8, false), chromeMat);
    tiltGroup.add(grabRail);

    // Chrome Muffler Exhaust on right side
    const exhaust = new THREE.Mesh(new THREE.CapsuleGeometry(0.085, 0.58, 8, 12), chromeMat);
    exhaust.rotation.x = Math.PI / 2 - 0.15;
    exhaust.position.set(0.38, 0.5, 0.9);
    tiltGroup.add(exhaust);

    // 5. Curved Chrome Handlebars, Grips, Round Mirrors, LED Halo Headlamp & Signature Tailbar
    const handleCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(-0.56, 1.48, -0.76),
        new THREE.Vector3(-0.26, 1.52, -0.88),
        new THREE.Vector3(0, 1.52, -0.9),
        new THREE.Vector3(0.26, 1.52, -0.88),
        new THREE.Vector3(0.56, 1.48, -0.76),
    ]);
    const handlebar = new THREE.Mesh(new THREE.TubeGeometry(handleCurve, 16, 0.04, 8, false), chromeMat);
    tiltGroup.add(handlebar);

    [-0.5, 0.5].forEach((side) => {
        const grip = new THREE.Mesh(new THREE.CapsuleGeometry(0.055, 0.14, 6, 8), leatherMat);
        grip.rotation.z = Math.PI / 2;
        grip.rotation.y = side > 0 ? -0.35 : 0.35;
        grip.position.set(side, 1.49, -0.79);
        tiltGroup.add(grip);

        // Mirror stalk & oval chrome-backed mirror
        const stalk = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.28, 6), chromeMat);
        stalk.position.set(side * 0.72, 1.64, -0.84);
        stalk.rotation.z = side > 0 ? -0.25 : 0.25;
        const mirror = new THREE.Mesh(new THREE.SphereGeometry(0.095, 10, 8), chromeMat);
        mirror.scale.set(1.2, 0.85, 0.45);
        mirror.position.set(side * 0.82, 1.77, -0.84);
        tiltGroup.add(stalk, mirror);
    });

    const headRing = new THREE.Mesh(new THREE.TorusGeometry(0.16, 0.035, 10, 20), chromeMat);
    headRing.position.set(0, 1.42, -1.03);
    const headlight = new THREE.Mesh(new THREE.SphereGeometry(0.14, 14, 12), lampMat);
    headlight.scale.set(1, 1, 0.65);
    headlight.position.set(0, 1.42, -1.04);
    tiltGroup.add(headRing, headlight);

    // Signature curved red LED tail light + crisp white license plate
    const taillight = new THREE.Mesh(new THREE.CapsuleGeometry(0.065, 0.34, 8, 12), tailMat);
    taillight.rotation.z = Math.PI / 2;
    taillight.position.set(0, 0.98, 1.32);
    const plate = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.16, 0.03), pearlWhite);
    plate.position.set(0, 0.76, 1.32);
    plate.rotation.x = -0.22;
    tiltGroup.add(taillight, plate);

    const beamGeo = new THREE.ConeGeometry(1.55, 6.8, 22, 1, true);
    beamGeo.translate(0, -3.4, 0);
    beamGeo.rotateX(-Math.PI / 2 - 0.14);
    const beamMat = new THREE.MeshBasicMaterial({
        color: 0xfef3c7,
        transparent: true,
        opacity: 0.24,
        side: THREE.DoubleSide,
        depthWrite: false,
    });
    const beam = new THREE.Mesh(beamGeo, beamMat);
    beam.position.set(0, 1.38, -1.1);
    tiltGroup.add(beam);

    // 6. Stylized Rounded Rider with Glossy Aerodynamic Helmet, Visor, Emerald Jacket & Capsule Limbs
    const rider = new THREE.Group();
    const torso = new THREE.Mesh(new THREE.CapsuleGeometry(0.28, 0.52, 10, 16), jacketMat);
    torso.scale.set(1.12, 1, 0.88);
    torso.position.set(0, 1.66, 0.24);
    torso.rotation.x = -0.18;
    torso.castShadow = true;
    rider.add(torso);

    // Sleek rounded Sakpintu backpack
    const pack = new THREE.Mesh(new THREE.CapsuleGeometry(0.2, 0.24, 8, 14), emeraldGloss);
    pack.scale.set(1.15, 1, 0.6);
    pack.position.set(0, 1.68, 0.54);
    pack.rotation.x = -0.18;
    rider.add(pack);

    // Natural seated thighs & calves
    [-0.22, 0.22].forEach((lx) => {
        const thigh = new THREE.Mesh(new THREE.CapsuleGeometry(0.11, 0.34, 8, 10), pantsMat);
        thigh.position.set(lx, 1.18, -0.02);
        thigh.rotation.x = Math.PI / 2 - 0.35;
        const shin = new THREE.Mesh(new THREE.CapsuleGeometry(0.095, 0.36, 8, 10), pantsMat);
        shin.position.set(lx, 0.84, -0.24);
        shin.rotation.x = 0.22;
        const shoe = new THREE.Mesh(new THREE.CapsuleGeometry(0.08, 0.14, 6, 8), pearlWhite);
        shoe.rotation.x = Math.PI / 2;
        shoe.position.set(lx, 0.62, -0.34);
        rider.add(thigh, shin, shoe);
    });

    // Glossy pearl-emerald aerodynamic helmet + curved reflective visor
    const helmet = new THREE.Mesh(new THREE.SphereGeometry(0.31, 20, 16), emeraldGloss);
    helmet.scale.set(0.98, 1.02, 1.1);
    helmet.position.set(0, 2.28, 0.1);
    helmet.castShadow = true;
    rider.add(helmet);

    const visor = new THREE.Mesh(
        new THREE.SphereGeometry(0.315, 18, 12, -Math.PI * 0.82, Math.PI * 0.64, Math.PI * 0.32, Math.PI * 0.34),
        visorGlassMat
    );
    visor.position.set(0, 2.28, 0.08);
    rider.add(visor);

    // Arms reaching smoothly from shoulders to handlebar grips
    [-1, 1].forEach((side) => {
        const armCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(side * 0.32, 1.88, 0.18),
            new THREE.Vector3(side * 0.44, 1.62, -0.26),
            new THREE.Vector3(side * 0.48, 1.5, -0.76),
        ]);
        const arm = new THREE.Mesh(new THREE.TubeGeometry(armCurve, 12, 0.088, 10, false), jacketMat);
        arm.castShadow = true;
        const glove = new THREE.Mesh(new THREE.SphereGeometry(0.085, 10, 8), leatherMat);
        glove.position.set(side * 0.49, 1.49, -0.78);
        rider.add(arm, glove);
    });

    tiltGroup.add(rider);

    root.scale.set(1.58, 1.58, 1.58);
    root.userData = { tiltGroup, wheels: [frontWheel, rearWheel], headlightBeams: [beamMat] };
    return root;
}

/**
 * SCULPTED AERODYNAMIC 3D ELECTRIC FASTBACK CAR (Smooth curves, clearcoat gloss, LED lightbars, 5-spoke alloys! Faces -Z).
 */
export function buildDetailedCar(primaryHex = 0xf8fafc, accentHex = 0x059669, scaleFactor = 1.38) {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const bodyPaint = new THREE.MeshPhysicalMaterial({
        color: primaryHex,
        roughness: 0.12,
        metalness: 0.32,
        clearcoat: 1.0,
        clearcoatRoughness: 0.05,
    });
    const accentTrim = new THREE.MeshPhysicalMaterial({
        color: accentHex,
        roughness: 0.18,
        metalness: 0.36,
        clearcoat: 0.9,
    });
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: 0x0f172a,
        roughness: 0.05,
        metalness: 0.45,
        clearcoat: 1.0,
        clearcoatRoughness: 0.04,
    });
    const darkTrim = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55, metalness: 0.25 });
    const drlMat = new THREE.MeshBasicMaterial({ color: 0xf0fdfa });
    const headLampMat = new THREE.MeshBasicMaterial({ color: 0xfffbeb });
    const tailBarMat = new THREE.MeshBasicMaterial({ color: 0xff2442 });

    // 1. Sleek Fastback Aerodynamic Lower Chassis Profile (ExtrudeGeometry with smooth Bezier curves!)
    const lowerShape = new THREE.Shape();
    lowerShape.moveTo(-2.12, 0.36); // front splitter nose
    lowerShape.quadraticCurveTo(-2.16, 0.72, -1.94, 0.86); // sculpted front bumper
    lowerShape.quadraticCurveTo(-1.46, 0.96, -0.96, 0.98); // sleek sloping hood
    lowerShape.lineTo(1.26, 1.02); // crisp beltline
    lowerShape.quadraticCurveTo(1.88, 1.02, 2.08, 0.88); // rear decklid lip
    lowerShape.quadraticCurveTo(2.16, 0.62, 2.04, 0.36); // rear diffuser bumper
    lowerShape.lineTo(-2.12, 0.36);

    const lowerGeo = new THREE.ExtrudeGeometry(lowerShape, {
        depth: 1.72,
        bevelEnabled: true,
        bevelThickness: 0.15,
        bevelSize: 0.11,
        bevelSegments: 5,
        curveSegments: 18,
    });
    lowerGeo.center();
    lowerGeo.rotateY(-Math.PI / 2); // -Z forward!
    const lowerBody = new THREE.Mesh(lowerGeo, bodyPaint);
    lowerBody.position.set(0, 0.68, 0);
    lowerBody.castShadow = true;
    lowerBody.receiveShadow = true;
    tiltGroup.add(lowerBody);

    // 2. Sculpted Sleek Panoramic Fastback Cabin Greenhouse (raked windshield + arched fastback rear!)
    const cabinShape = new THREE.Shape();
    cabinShape.moveTo(-1.02, 0.0); // windshield base
    cabinShape.quadraticCurveTo(-0.56, 0.54, -0.18, 0.62); // smooth raked windshield
    cabinShape.quadraticCurveTo(0.32, 0.66, 0.78, 0.56); // aerodynamic roof arch
    cabinShape.quadraticCurveTo(1.26, 0.42, 1.62, 0.02); // sleek fastback rear glass
    cabinShape.closePath();

    const cabinGeo = new THREE.ExtrudeGeometry(cabinShape, {
        depth: 1.38,
        bevelEnabled: true,
        bevelThickness: 0.12,
        bevelSize: 0.08,
        bevelSegments: 4,
        curveSegments: 16,
    });
    cabinGeo.center();
    cabinGeo.rotateY(-Math.PI / 2);
    const cabinMesh = new THREE.Mesh(cabinGeo, glassMat);
    cabinMesh.position.set(0, 1.24, 0.24);
    cabinMesh.castShadow = true;
    tiltGroup.add(cabinMesh);

    // Body-colored sculptural roof canopy & side pillars arch over the panoramic glass
    const roofCapShape = new THREE.Shape();
    roofCapShape.moveTo(-0.34, 0.0);
    roofCapShape.quadraticCurveTo(0.24, 0.12, 0.84, 0.0);
    roofCapShape.lineTo(0.84, -0.06);
    roofCapShape.lineTo(-0.34, -0.06);
    roofCapShape.closePath();
    const roofCapGeo = new THREE.ExtrudeGeometry(roofCapShape, {
        depth: 1.26,
        bevelEnabled: true,
        bevelThickness: 0.05,
        bevelSize: 0.04,
        bevelSegments: 3,
    });
    roofCapGeo.center();
    roofCapGeo.rotateY(-Math.PI / 2);
    const roofCap = new THREE.Mesh(roofCapGeo, accentTrim);
    roofCap.position.set(0, 1.56, 0.22);
    tiltGroup.add(roofCap);

    // Sporty Emerald Side Rocker Skirts + Front & Rear Diffuser
    const skirt = new THREE.Mesh(new THREE.BoxGeometry(1.98, 0.14, 3.85), accentTrim);
    skirt.position.set(0, 0.36, 0);
    tiltGroup.add(skirt);

    const grille = new THREE.Mesh(new THREE.CapsuleGeometry(0.12, 1.12, 6, 10), darkTrim);
    grille.rotation.z = Math.PI / 2;
    grille.position.set(0, 0.56, -2.14);
    tiltGroup.add(grille);

    // Sculpted Side Wing Mirrors
    [-0.98, 0.98].forEach((mx) => {
        const mirror = new THREE.Mesh(new THREE.CapsuleGeometry(0.08, 0.14, 6, 8), bodyPaint);
        mirror.rotation.z = Math.PI / 2;
        mirror.position.set(mx, 1.06, -0.58);
        tiltGroup.add(mirror);
    });

    // 3. Four Spoked 5-Star Alloy Wheels tucked cleanly under the fenders!
    const wheels = [
        [-0.96, 0.4, -1.3],
        [0.96, 0.4, -1.3],
        [-0.96, 0.4, 1.28],
        [0.96, 0.4, 1.28],
    ].map(([x, y, z]) => {
        const w = createSpokedAlloyWheel(0.41, 0.26);
        w.position.set(x, y, z);
        tiltGroup.add(w);
        return w;
    });

    // 4. Full-Width Glowing LED DRL Front Lightbar + Volumetric Headlights + Crimson Rear Lightbar!
    const frontDrl = new THREE.Mesh(new THREE.CapsuleGeometry(0.045, 1.48, 6, 10), drlMat);
    frontDrl.rotation.z = Math.PI / 2;
    frontDrl.position.set(0, 0.82, -2.14);
    tiltGroup.add(frontDrl);

    const rearLightBar = new THREE.Mesh(new THREE.CapsuleGeometry(0.055, 1.56, 6, 10), tailBarMat);
    rearLightBar.rotation.z = Math.PI / 2;
    rearLightBar.position.set(0, 0.88, 2.13);
    tiltGroup.add(rearLightBar);

    const plate = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.16, 0.04), new THREE.MeshBasicMaterial({ color: 0xffffff }));
    plate.position.set(0, 0.62, 2.14);
    tiltGroup.add(plate);

    const beamMat = new THREE.MeshBasicMaterial({
        color: 0xfef9c3,
        transparent: true,
        opacity: 0.24,
        side: THREE.DoubleSide,
        depthWrite: false,
    });
    const beamGeo = new THREE.ConeGeometry(1.3, 7.0, 18, 1, true);
    beamGeo.translate(0, -3.5, 0);
    beamGeo.rotateX(-Math.PI / 2 - 0.1);

    [-0.68, 0.68].forEach((x) => {
        const hl = new THREE.Mesh(new THREE.SphereGeometry(0.11, 10, 8), headLampMat);
        hl.scale.set(1.6, 0.75, 0.5);
        hl.position.set(x, 0.78, -2.15);
        tiltGroup.add(hl);

        const beam = new THREE.Mesh(beamGeo, beamMat);
        beam.position.set(x, 0.76, -2.18);
        tiltGroup.add(beam);
    });

    root.scale.setScalar(scaleFactor);
    root.userData = { tiltGroup, wheels, headlightBeams: [beamMat] };
    return root;
}

/**
 * Lightweight Sculpted Ambient Traffic Car (Aerodynamic Fastback Profile - ZERO boxes, 10x lighter for 60fps Mobile!).
 */
let _sharedTrafficBodyGeo = null;
let _sharedTrafficCabinGeo = null;
let _sharedTrafficWheelGeo = null;
let _sharedTrafficHubGeo = null;

function buildCompactTrafficCar(colorHex) {
    const root = new THREE.Group();

    if (!_sharedTrafficBodyGeo) {
        const shape = new THREE.Shape();
        shape.moveTo(-1.85, 0.34);
        shape.quadraticCurveTo(-1.9, 0.68, -1.65, 0.8);
        shape.quadraticCurveTo(-1.15, 0.9, -0.75, 0.92);
        shape.lineTo(1.08, 0.94);
        shape.quadraticCurveTo(1.65, 0.94, 1.82, 0.78);
        shape.quadraticCurveTo(1.88, 0.56, 1.78, 0.34);
        shape.closePath();
        _sharedTrafficBodyGeo = new THREE.ExtrudeGeometry(shape, {
            depth: 1.54,
            bevelEnabled: true,
            bevelThickness: 0.1,
            bevelSize: 0.08,
            bevelSegments: 2,
            curveSegments: 8,
        });
        _sharedTrafficBodyGeo.center();
        _sharedTrafficBodyGeo.rotateY(-Math.PI / 2);

        const cab = new THREE.Shape();
        cab.moveTo(-0.85, 0);
        cab.quadraticCurveTo(-0.42, 0.48, -0.08, 0.54);
        cab.quadraticCurveTo(0.45, 0.56, 0.82, 0.46);
        cab.quadraticCurveTo(1.18, 0.34, 1.4, 0);
        cab.closePath();
        _sharedTrafficCabinGeo = new THREE.ExtrudeGeometry(cab, {
            depth: 1.24,
            bevelEnabled: true,
            bevelThickness: 0.08,
            bevelSize: 0.06,
            bevelSegments: 2,
            curveSegments: 8,
        });
        _sharedTrafficCabinGeo.center();
        _sharedTrafficCabinGeo.rotateY(-Math.PI / 2);

        _sharedTrafficWheelGeo = new THREE.CylinderGeometry(0.36, 0.36, 0.22, 12);
        _sharedTrafficWheelGeo.rotateZ(Math.PI / 2);
        _sharedTrafficHubGeo = new THREE.CylinderGeometry(0.2, 0.2, 0.24, 10);
        _sharedTrafficHubGeo.rotateZ(Math.PI / 2);
    }

    const paintMat = new THREE.MeshPhysicalMaterial({
        color: colorHex,
        roughness: 0.18,
        metalness: 0.28,
        clearcoat: 0.85,
    });
    const glassMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.12, metalness: 0.7 });
    const tireMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.72 });
    const rimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.22, metalness: 0.8 });

    const body = new THREE.Mesh(_sharedTrafficBodyGeo, paintMat);
    body.position.set(0, 0.62, 0);
    body.castShadow = true;
    const cabin = new THREE.Mesh(_sharedTrafficCabinGeo, glassMat);
    cabin.position.set(0, 1.12, 0.18);
    root.add(body, cabin);

    const headBar = new THREE.Mesh(new THREE.BoxGeometry(1.24, 0.1, 0.06), new THREE.MeshBasicMaterial({ color: 0xfffbeb }));
    headBar.position.set(0, 0.68, -1.9);
    const tailBar = new THREE.Mesh(new THREE.BoxGeometry(1.28, 0.1, 0.06), new THREE.MeshBasicMaterial({ color: 0xff2442 }));
    tailBar.position.set(0, 0.72, 1.88);
    root.add(headBar, tailBar);

    const wheels = [
        [-0.84, 0.36, -1.12],
        [0.84, 0.36, -1.12],
        [-0.84, 0.36, 1.12],
        [0.84, 0.36, 1.12],
    ].map(([x, y, z]) => {
        const w = new THREE.Group();
        w.position.set(x, y, z);
        w.add(new THREE.Mesh(_sharedTrafficWheelGeo, tireMat), new THREE.Mesh(_sharedTrafficHubGeo, rimMat));
        root.add(w);
        return w;
    });

    root.scale.setScalar(0.95);
    root.userData = { wheels, headlightBeams: [] };
    return root;
}

/**
 * Expressive Stylized 3D Walking Citizen with smooth capsule proportions, backpack, and Sakpintu folder (faces -Z).
 */
export function buildDetailedWalker(shirtHex = 0x059669, scaleFactor = 1.72) {
    const root = new THREE.Group();
    const tiltGroup = new THREE.Group();
    root.add(tiltGroup);

    const shirtMat = new THREE.MeshStandardMaterial({ color: shirtHex, roughness: 0.42 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.62 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xf0be86, roughness: 0.52 });
    const hairMat = new THREE.MeshStandardMaterial({ color: 0x1e1b18, roughness: 0.68 });
    const shoeMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.35 });
    const folderMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.32 });

    const makeLeg = (x) => {
        const g = new THREE.Group();
        g.position.set(x, 0.94, 0);
        const leg = new THREE.Mesh(new THREE.CapsuleGeometry(0.115, 0.6, 8, 10), pantsMat);
        leg.position.y = -0.42;
        leg.castShadow = true;
        const shoe = new THREE.Mesh(new THREE.CapsuleGeometry(0.095, 0.14, 6, 8), shoeMat);
        shoe.rotation.x = Math.PI / 2;
        shoe.position.set(0, -0.82, -0.06);
        g.add(leg, shoe);
        return g;
    };

    const leftLeg = makeLeg(-0.18);
    const rightLeg = makeLeg(0.18);
    tiltGroup.add(leftLeg, rightLeg);

    const torso = new THREE.Mesh(new THREE.CapsuleGeometry(0.28, 0.56, 10, 14), shirtMat);
    torso.scale.set(1.06, 1, 0.84);
    torso.position.set(0, 1.44, 0);
    torso.castShadow = true;
    tiltGroup.add(torso);

    const head = new THREE.Mesh(new THREE.SphereGeometry(0.27, 16, 14), skinMat);
    head.position.set(0, 2.12, 0);
    head.castShadow = true;
    const hair = new THREE.Mesh(new THREE.SphereGeometry(0.28, 14, 12, 0, Math.PI * 2, 0, Math.PI * 0.56), hairMat);
    hair.position.set(0, 2.15, 0.02);
    tiltGroup.add(head, hair);

    const makeArm = (x, withFolder = false) => {
        const g = new THREE.Group();
        g.position.set(x, 1.74, 0);
        const arm = new THREE.Mesh(new THREE.CapsuleGeometry(0.088, 0.52, 8, 10), shirtMat);
        arm.position.y = -0.34;
        arm.castShadow = true;
        g.add(arm);
        if (withFolder) {
            const folder = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.42, 0.34), folderMat);
            folder.position.set(0.08, -0.56, -0.08);
            g.add(folder);
        }
        return g;
    };

    const leftArm = makeArm(-0.4, false);
    const rightArm = makeArm(0.4, true);
    tiltGroup.add(leftArm, rightArm);

    root.scale.setScalar(scaleFactor);
    root.userData = { tiltGroup, wheels: [], limbs: { leftLeg, rightLeg, leftArm, rightArm }, headlightBeams: [] };
    return root;
}

/**
 * Fluffy multi-puff 3D Cloud for living sunlit sky!
 */
function buildCloud(scale = 1) {
    const group = new THREE.Group();
    const mat = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        roughness: 0.92,
        transparent: true,
        opacity: 0.92,
    });
    [
        [0, 0, 0, 3.6],
        [-3.2, -0.5, 0.4, 2.6],
        [3.3, -0.4, -0.3, 2.7],
        [1.2, 1.1, 0.2, 2.4],
        [-1.3, 0.9, -0.4, 2.2],
    ].forEach(([x, y, z, r]) => {
        const puff = new THREE.Mesh(new THREE.SphereGeometry(r * scale, 12, 10), mat);
        puff.scale.y = 0.65;
        puff.position.set(x * scale, y * scale, z * scale);
        group.add(puff);
    });
    group.userData = { mat };
    return group;
}

/**
 * Soaring Stylized White Bird with flapping V-wings!
 */
function buildBird() {
    const group = new THREE.Group();
    const mat = new THREE.MeshBasicMaterial({ color: 0xffffff, side: THREE.DoubleSide });
    const wingGeo = new THREE.PlaneGeometry(0.7, 0.22);
    wingGeo.translate(0.35, 0, 0);
    const rightWing = new THREE.Mesh(wingGeo, mat);
    const leftWing = new THREE.Mesh(wingGeo, mat);
    leftWing.scale.x = -1;
    group.add(leftWing, rightWing);
    group.userData = { leftWing, rightWing };
    return group;
}

function playArrivalChime() {
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const notes = [523.25, 659.25, 783.99, 1046.5];
        notes.forEach((freq, idx) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.value = freq;
            const start = ctx.currentTime + idx * 0.09;
            gain.gain.setValueAtTime(0.001, start);
            gain.gain.exponentialRampToValueAtTime(0.05, start + 0.03);
            gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.45);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(start);
            osc.stop(start + 0.48);
        });
    } catch {}
}

/**
 * SAKPINTU Live Interactive 3D Living City Preview Engine (Three.js PBR WebGL).
 * Features:
 *  - Procedural PMREM Studio-Sky Reflection Environment so glossy car clearcoat, scooter fairings & glass gleam!
 *  - Sculpted Aerodynamic 3D Smart Scooter, Modern EV Fastback Car, Expressive Citizen & Realistic Ambient Traffic (ZERO boxy vehicles!)
 *  - Living Radiant City: Animated Turquoise Plaza Fountain, Waving Merah-Putih Flag, Swaying Royal Palms, Blooming Flowerbeds,
 *    Colorful Shopfront Awnings, Smart Bus Shelters, Drifting Fluffy Clouds, Soaring Birds & Strolling Pedestrians!
 *  - Relaxed Luxury Cruise Pacing + Full Interactive Chase-Cam / Drone / Orbit 360° + Drag & Zoom.
 */
export class Sakpintu3DDiorama {
    constructor(container, { onRideProgress, onRideArrive, onRotate } = {}) {
        this.container = container;
        this.onRideProgress = onRideProgress;
        this.onRideArrive = onRideArrive;
        this.onRotate = onRotate;

        this.renderer = null;
        this.scene = null;
        this.camera = null;
        this.envTarget = null;
        this.frameId = null;
        this.active = true;
        this.disposed = false;

        this.theme = 'day';
        this.cameraMode = 'chase';
        this.vehicleMode = 'motor';
        this.soundEnabled = true;

        this.dragYaw = 0;
        this.dragPitch = 0;
        this.zoomScale = 1.0;
        this.pointerDragging = false;
        this.lastPointer = { x: 0, y: 0 };
        this.orbitAngle = 0;

        this.camPosCurrent = new THREE.Vector3(-4, 14, 58);
        this.camLookCurrent = new THREE.Vector3(0, 5, -24);

        this.rideActive = true;
        this.ridePaused = false;
        this.rideProgress = 0.08;
        this.rideSpeedMultiplier = 1;
        this.rideTargetOffice = null;
        this.vehicleSpin = 0;
        this.vehicleBank = 0;
        this.prevTangent = null;

        this.skyMesh = null;
        this.hemiLight = null;
        this.sunLight = null;
        this.fillLight = null;
        this.heroBuilding = null;
        this.arrivalPortal = null;
        this.fountain = null;
        this.flagObj = null;
        this.chevronTexture = null;
        this.routeCurve = null;
        this.overpassCurve = null;
        this.vehicles = {};
        this.activeVehicle = null;
        this.streetLamps = [];
        this.buildingFacadeMats = [];
        this.ambientCars = [];
        this.overpassCars = [];
        this.palms = [];
        this.clouds = [];
        this.birds = [];
        this.pedestrians = [];
        this.routeSparkles = [];
        this.labelEl = null;
        this.labelPos = { x: null, y: null };

        this.lastTs = null;
        this.clockStart = performance.now();
    }

    init({ targetOffice = null } = {}) {
        if (this.renderer) {
            this.resize();
            if (targetOffice) this.setDestinationOffice(targetOffice);
            return;
        }

        const width = Math.max(320, this.container.clientWidth || window.innerWidth);
        const height = Math.max(260, this.container.clientHeight || window.innerHeight);
        const isMobile = width < 768;
        this.isMobile = isMobile;

        this.renderer = new THREE.WebGLRenderer({ antialias: !isMobile || (window.devicePixelRatio || 1) < 2, powerPreference: 'high-performance' });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.35 : 2));
        this.renderer.setSize(width, height);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.16;
        this.renderer.domElement.style.cssText = 'display:block;width:100%;height:100%;cursor:grab;touch-action:none;';

        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Apple-Maps-crisp frosted dark-glass floating label (GPU translate3d = ZERO jitter, silky gentle float!)
        this.labelEl = document.createElement('div');
        this.labelEl.style.cssText = `
            position:absolute;
            left:0;
            top:0;
            transform:translate3d(-9999px,-9999px,0);
            will-change:transform;
            pointer-events:none;
            text-align:center;
            font-weight:800;
            font-size:12px;
            line-height:1.25;
            color:#FFFFFF;
            background:rgba(15,23,42,0.62);
            backdrop-filter:blur(8px);
            -webkit-backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,0.28);
            border-radius:9999px;
            box-shadow:0 8px 22px -6px rgba(15,23,42,0.45);
            max-width:min(248px,84vw);
            padding:5px 12px;
            transition:opacity 240ms ease;
            z-index:10;
        `;
        this.container.appendChild(this.labelEl);

        this.scene = new THREE.Scene();
        this.scene.fog = new THREE.FogExp2(0xdcf0fb, 0.0021);

        const aspect = width / height;
        this.camera = new THREE.PerspectiveCamera(aspect < 0.85 ? 58 : 44, aspect, 0.5, 450);
        this.camera.position.copy(this.camPosCurrent);

        this.buildLightsAndSky();
        this.buildCityWorld();
        this.buildVehicles();
        this.applyTheme(this.theme);

        if (targetOffice) {
            this.setDestinationOffice(targetOffice);
        } else {
            this.updateLabelText('Mal Pelayanan Publik (MPP) Kota Semarang');
        }

        this.bindPointerInteractions();
        this.startLoop();
    }

    buildLightsAndSky() {
        const theme = ATMOSPHERE_THEMES[this.theme];

        const skyGeo = new THREE.SphereGeometry(295, 32, 20);
        const skyMat = new THREE.MeshBasicMaterial({ map: createSkyTexture(theme), side: THREE.BackSide, fog: false });
        this.skyMesh = new THREE.Mesh(skyGeo, skyMat);
        this.scene.add(this.skyMesh);

        this.hemiLight = new THREE.HemisphereLight(theme.hemiSky, theme.hemiGround, theme.hemiInt);
        this.scene.add(this.hemiLight);

        this.sunLight = new THREE.DirectionalLight(theme.sunLightColor, theme.sunInt);
        this.sunLight.position.set(...theme.sunPos);
        this.sunLight.castShadow = true;
        const shadowRes = this.isMobile ? 512 : 2048;
        this.sunLight.shadow.mapSize.set(shadowRes, shadowRes);
        this.sunLight.shadow.camera.near = 10;
        this.sunLight.shadow.camera.far = 230;
        this.sunLight.shadow.camera.left = -82;
        this.sunLight.shadow.camera.right = 82;
        this.sunLight.shadow.camera.top = 82;
        this.sunLight.shadow.camera.bottom = -82;
        this.sunLight.shadow.bias = -0.0005;
        this.scene.add(this.sunLight);

        // Luminous Sky-Blue Rim Fill Light so shadows stay bright & vibrant instead of dark/muddy!
        this.fillLight = new THREE.DirectionalLight(theme.fillColor, theme.fillInt);
        this.fillLight.position.set(-48, 28, 62);
        this.scene.add(this.fillLight);
    }

    buildCityWorld() {
        // 1. Bright Sunlit Parkland Ground + Lush Vibrant Emerald Lawns
        const ground = new THREE.Mesh(
            new THREE.PlaneGeometry(460, 460),
            new THREE.MeshStandardMaterial({ color: 0xdbece0, roughness: 0.88 })
        );
        ground.rotation.x = -Math.PI / 2;
        ground.receiveShadow = true;
        this.scene.add(ground);

        const parkMat = new THREE.MeshStandardMaterial({ color: 0x62c370, roughness: 0.82 });
        [
            [-32, 18, 36, 52],
            [32, 22, 36, 50],
            [-30, -44, 34, 34],
            [30, -44, 34, 34],
            [0, -78, 92, 34],
        ].forEach(([x, z, w, d]) => {
            const lawn = new THREE.Mesh(new THREE.PlaneGeometry(w, d), parkMat);
            lawn.rotation.x = -Math.PI / 2;
            lawn.position.set(x, 0.02, z);
            lawn.receiveShadow = true;
            this.scene.add(lawn);
        });

        // 2. Sweeping S-Curve Asphalt Boulevard
        this.routeCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-10, 0, 58),
            new THREE.Vector3(3, 0, 36),
            new THREE.Vector3(10, 0, 18),
            new THREE.Vector3(1, 0, 1),
            new THREE.Vector3(-4, 0, -14),
            new THREE.Vector3(0, 0, -28),
            new THREE.Vector3(0, 0, -34.5),
        ]);

        const sidewalkMat = new THREE.MeshStandardMaterial({ color: 0xf1efe9, roughness: 0.72 });
        const sidewalkMesh = new THREE.Mesh(buildCurveRibbonGeometry(this.routeCurve, 19.2, 120, 0.05, 0.1), sidewalkMat);
        sidewalkMesh.receiveShadow = true;
        this.scene.add(sidewalkMesh);

        const roadTex = createRoadTexture();
        const roadMat = new THREE.MeshStandardMaterial({ map: roadTex, roughness: 0.68, metalness: 0.1 });
        const roadMesh = new THREE.Mesh(buildCurveRibbonGeometry(this.routeCurve, 13.0, 140, 0.09, 0.075), roadMat);
        roadMesh.receiveShadow = true;
        this.scene.add(roadMesh);

        // Cross-intersection avenue + crisp zebra crosswalks
        const crossRoadTex = createRoadTexture();
        crossRoadTex.repeat.set(1, 10);
        const crossRoad = new THREE.Mesh(
            new THREE.PlaneGeometry(11.6, 200),
            new THREE.MeshStandardMaterial({ map: crossRoadTex, roughness: 0.68 })
        );
        crossRoad.rotation.x = -Math.PI / 2;
        crossRoad.rotation.z = Math.PI / 2;
        crossRoad.position.set(0, 0.07, -18);
        crossRoad.receiveShadow = true;
        this.scene.add(crossRoad);

        const stripeMat = new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.9 });
        for (let s = -4.2; s <= 4.2; s += 1.4) {
            const stripe = new THREE.Mesh(new THREE.PlaneGeometry(0.7, 3.0), stripeMat);
            stripe.rotation.x = -Math.PI / 2;
            stripe.position.set(s - 3.6, 0.12, -10.5);
            this.scene.add(stripe);
        }

        // Elevated curved overpass on far-left with sculpted traffic cruising across it!
        this.overpassCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-86, 7.6, -4),
            new THREE.Vector3(-56, 7.4, -32),
            new THREE.Vector3(-34, 6.4, -64),
            new THREE.Vector3(-16, 4.8, -108),
        ]);
        const overpassRoad = new THREE.Mesh(
            buildCurveRibbonGeometry(this.overpassCurve, 9.0, 60, 7.4, 0.09),
            roadMat
        );
        overpassRoad.castShadow = true;
        overpassRoad.receiveShadow = true;
        this.scene.add(overpassRoad);

        const pillarMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.55 });
        [0.16, 0.42, 0.68, 0.88].forEach((t) => {
            const pt = this.overpassCurve.getPointAt(t);
            const p = new THREE.Mesh(new THREE.CylinderGeometry(0.82, 1.02, 7.4, 12), pillarMat);
            p.position.set(pt.x, 3.7, pt.z);
            p.castShadow = true;
            this.scene.add(p);
        });

        // 3. Luminous Teal-Emerald Route Ribbon with Flowing Chevrons + Floating Energy Sparkles!
        this.chevronTexture = createRouteChevronTexture();
        const ribbonMesh = new THREE.Mesh(
            buildCurveRibbonGeometry(this.routeCurve, 3.65, 160, 0.2, 0.16),
            new THREE.MeshBasicMaterial({
                map: this.chevronTexture,
                transparent: true,
                opacity: 0.95,
                depthWrite: false,
            })
        );
        this.scene.add(ribbonMesh);

        // Rising emerald-gold energy motes hovering gently above the route
        const moteGeo = new THREE.SphereGeometry(0.18, 8, 8);
        for (let i = 0; i < 16; i += 1) {
            const t = 0.08 + (i / 16) * 0.86;
            const pt = this.routeCurve.getPointAt(t);
            const mote = new THREE.Mesh(
                moteGeo,
                new THREE.MeshBasicMaterial({ color: i % 2 === 0 ? 0x6ee7b7 : 0xfef08a, transparent: true, opacity: 0.8 })
            );
            mote.userData = { baseX: pt.x + (i % 2 === 0 ? -1.1 : 1.1), baseZ: pt.z, phase: i * 0.65 };
            mote.position.set(mote.userData.baseX, 0.6, pt.z);
            this.scene.add(mote);
            this.routeSparkles.push(mote);
        }

        const arrowShape = new THREE.Shape();
        arrowShape.moveTo(0, 2.9);
        arrowShape.lineTo(-2.5, -1.2);
        arrowShape.lineTo(0, -0.35);
        arrowShape.lineTo(2.5, -1.2);
        arrowShape.closePath();
        const arrowMesh = new THREE.Mesh(
            new THREE.ShapeGeometry(arrowShape),
            new THREE.MeshBasicMaterial({ color: 0x6ee7b7, transparent: true, opacity: 0.94, side: THREE.DoubleSide, depthWrite: false })
        );
        arrowMesh.rotation.x = -Math.PI / 2;
        arrowMesh.position.set(0, 0.25, -31.8);
        this.scene.add(arrowMesh);

        // 4. Hero Destination Civic Building + Arrival Portal + Animated Turquoise Fountain + Waving Merah-Putih Flag!
        this.heroBuilding = buildHeroCivicBuilding(CATEGORY_ACCENTS.mpp);
        this.heroBuilding.position.set(0, 0, -49);
        this.scene.add(this.heroBuilding);
        this.buildingFacadeMats.push(this.heroBuilding.userData.wingFacadeMat, this.heroBuilding.userData.centerGlassMat);

        this.arrivalPortal = buildArrivalPortal();
        this.arrivalPortal.position.set(0, 0, -35.5);
        this.scene.add(this.arrivalPortal);

        this.fountain = buildPlazaFountain();
        this.fountain.position.set(0, 0, -35.5);
        this.scene.add(this.fountain);

        this.flagObj = buildIndonesianFlag();
        this.flagObj.position.set(-14.2, 0, -35.2);
        this.scene.add(this.flagObj);

        // 5. Vibrant Architectural Neighboring City Blocks (Sunny Pastel Facades + Colorful Shopfront Awnings!)
        const mintFacade = new THREE.MeshStandardMaterial({
            map: createBuildingFacadeTexture({ wallColor: '#ECFDF5', accentColor: '#A7F3D0', glassTop: '#7DD3FC', glassMid: '#0284C7', glassBot: '#0F4C5C', cols: 5, rows: 3 }),
            roughness: 0.34,
            metalness: 0.18,
        });
        const ivoryFacade = new THREE.MeshStandardMaterial({
            map: createBuildingFacadeTexture({ wallColor: '#FFFBF2', accentColor: '#E5E7EB', glassTop: '#93C5FD', glassMid: '#2563EB', glassBot: '#1E3A8A', cols: 6, rows: 4 }),
            roughness: 0.34,
            metalness: 0.18,
        });
        const warmFacade = new THREE.MeshStandardMaterial({
            map: createBuildingFacadeTexture({ wallColor: '#FFF5EB', accentColor: '#FDE68A', glassTop: '#7DD3FC', glassMid: '#0EA5E9', glassBot: '#1E293B', cols: 5, rows: 5 }),
            roughness: 0.36,
            metalness: 0.18,
        });
        const glassTowerFacade = new THREE.MeshStandardMaterial({
            map: createBuildingFacadeTexture({ wallColor: '#E0F2FE', accentColor: '#BAE6FD', glassTop: '#38BDF8', glassMid: '#0284C7', glassBot: '#0F172A', cols: 6, rows: 8 }),
            roughness: 0.18,
            metalness: 0.55,
        });
        this.buildingFacadeMats.push(mintFacade, ivoryFacade, warmFacade, glassTowerFacade);

        const roofCapMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.5 });
        const terracottaRoofMat = new THREE.MeshStandardMaterial({ color: 0xc2593f, roughness: 0.52 });
        const awningColors = [0x059669, 0x0284c7, 0xf97316, 0xe11d48, 0xd97706];

        const neighborSpecs = [
            { x: -24, z: 12, w: 18, h: 11.5, d: 16, mat: mintFacade, pitched: false, awning: 0 },
            { x: -29, z: 32, w: 14, h: 9.8, d: 14, mat: ivoryFacade, pitched: true, awning: 2 },
            { x: 26, z: 24, w: 18, h: 14.2, d: 18, mat: ivoryFacade, pitched: false, awning: 1 },
            { x: 25, z: 2, w: 15, h: 11.2, d: 14, mat: warmFacade, pitched: true, awning: 3 },
            { x: -34, z: -28, w: 16, h: 10.8, d: 14, mat: warmFacade, pitched: true, awning: 4 },
            { x: 34, z: -28, w: 16, h: 12.8, d: 15, mat: ivoryFacade, pitched: false, awning: 0 },
            { x: -30, z: -56, w: 18, h: 15.5, d: 16, mat: ivoryFacade, pitched: false, awning: -1 },
            { x: 32, z: -56, w: 18, h: 17.0, d: 16, mat: mintFacade, pitched: false, awning: -1 },
            { x: 48, z: -6, w: 18, h: 20.5, d: 16, mat: glassTowerFacade, pitched: false, awning: -1 },
            { x: -50, z: 4, w: 18, h: 18.5, d: 16, mat: glassTowerFacade, pitched: false, awning: -1 },
        ];

        neighborSpecs.forEach((b) => {
            const box = new THREE.Mesh(new THREE.BoxGeometry(b.w, b.h, b.d), b.mat);
            box.position.set(b.x, b.h / 2, b.z);
            box.castShadow = true;
            box.receiveShadow = true;
            this.scene.add(box);

            if (b.pitched) {
                const roof = new THREE.Mesh(new THREE.ConeGeometry(Math.max(b.w, b.d) * 0.72, 3.4, 4), terracottaRoofMat);
                roof.rotation.y = Math.PI / 4;
                roof.position.set(b.x, b.h + 1.7, b.z);
                roof.castShadow = true;
                this.scene.add(roof);
            } else {
                const parapet = new THREE.Mesh(new THREE.BoxGeometry(b.w + 0.6, 0.7, b.d + 0.6), roofCapMat);
                parapet.position.set(b.x, b.h + 0.35, b.z);
                this.scene.add(parapet);

                // Lush rooftop garden patch!
                const roofGarden = new THREE.Mesh(
                    new THREE.BoxGeometry(b.w * 0.68, 0.45, b.d * 0.68),
                    new THREE.MeshStandardMaterial({ color: 0x4ade80, roughness: 0.78 })
                );
                roofGarden.position.set(b.x, b.h + 0.72, b.z);
                this.scene.add(roofGarden);
            }

            // Colorful streetfront café / kiosk awning facing the boulevard
            if (b.awning >= 0) {
                const faceSign = b.x < 0 ? 1 : -1;
                const awning = new THREE.Mesh(
                    new THREE.BoxGeometry(2.1, 0.22, b.d * 0.56),
                    new THREE.MeshStandardMaterial({ color: awningColors[b.awning], roughness: 0.42 })
                );
                awning.position.set(b.x + faceSign * (b.w / 2 + 0.9), 3.2, b.z);
                awning.rotation.z = faceSign * -0.25;
                awning.castShadow = true;
                this.scene.add(awning);
            }
        });

        // 6. Sunlit Glass Skyline Towers (Textured reflective towers - NO flat dull gray slabs!)
        const skylineCoords = [
            [-78, -94, 16, 46, 16], [-48, -110, 18, 58, 18], [-16, -122, 16, 42, 16],
            [18, -118, 17, 52, 17], [52, -106, 18, 64, 18], [82, -90, 16, 44, 16],
            [-96, -54, 16, 38, 16], [94, -48, 18, 48, 18], [98, 14, 16, 34, 16],
        ];
        skylineCoords.forEach(([x, z, w, h, d], idx) => {
            const tower = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), idx % 2 === 0 ? glassTowerFacade : ivoryFacade);
            tower.position.set(x, h / 2, z);
            this.scene.add(tower);

            const spire = new THREE.Mesh(new THREE.BoxGeometry(w * 0.55, 2.4, d * 0.55), roofCapMat);
            spire.position.set(x, h + 1.2, z);
            this.scene.add(spire);
        });

        // 7. Vibrant Tropical Trees + Swaying Royal Palms lining the Plaza & Boulevard!
        const treeSpots = [
            [-14, 42, 1.15], [-9, 26, 1.05], [-13, 10, 1.2], [-15, -4, 1.1], [-18, -28, 1.15],
            [14, 46, 1.1], [19, 30, 1.2], [18, 14, 1.15], [14, -4, 1.05], [15, -28, 1.15],
            [-26, -10, 1.25], [26, -12, 1.2], [-38, 22, 1.15], [38, 10, 1.2], [-22, -52, 1.1], [22, -52, 1.15],
        ];
        treeSpots.forEach(([x, z, sc], i) => {
            const tree = buildLushTree(sc, i);
            tree.position.set(x, 0, z);
            this.scene.add(tree);
        });

        // Iconic Royal Palms framing the Hero Building Plaza & Boulevard curve!
        [
            [-13.5, -39, 1.05], [13.5, -39, 1.08],
            [-18.5, -46, 1.12], [18.5, -46, 1.1],
            [-11.5, 34, 0.96], [16.5, 22, 1.02],
        ].forEach(([x, z, sc], i) => {
            const palm = buildPalmTree(sc, i);
            palm.position.set(x, 0, z);
            this.scene.add(palm);
            this.palms.push(palm);
        });

        // 8. Sleek Curved Streetlamps + Smart SAKPINTU Transit Shelters
        [0.14, 0.34, 0.56, 0.76].forEach((t, idx) => {
            const pt = this.routeCurve.getPointAt(t);
            const tan = this.routeCurve.getTangentAt(t).normalize();
            const right = new THREE.Vector3().crossVectors(tan, new THREE.Vector3(0, 1, 0)).normalize();
            const side = idx % 2 === 0 ? 1 : -1;
            const lampPos = pt.clone().add(right.multiplyScalar(side * 8.2));
            const lamp = buildStreetLamp(-side);
            lamp.position.set(lampPos.x, 0, lampPos.z);
            this.scene.add(lamp);
            this.streetLamps.push(lamp);
        });

        const shelter1 = buildSmartBusShelter();
        shelter1.position.set(16.6, 0.08, 6.5);
        shelter1.rotation.y = -Math.PI / 2 - 0.25;
        this.scene.add(shelter1);

        const shelter2 = buildSmartBusShelter();
        shelter2.position.set(-14.6, 0.08, -26.5);
        shelter2.rotation.y = Math.PI / 2;
        this.scene.add(shelter2);

        // 9. Sculpted Living Ambient Traffic (Adaptive count for silky 60fps on Mobile & rich Desktop!)
        const ambPalette = this.isMobile ? [0xffffff, 0x38bdf8] : [0xffffff, 0x38bdf8, 0xf97316, 0x10b981];
        ambPalette.forEach((col, i) => {
            const car = buildCompactTrafficCar(col);
            const dir = i % 2 === 0 ? 1 : -1;
            car.rotation.y = dir === 1 ? -Math.PI / 2 : Math.PI / 2;
            car.position.set(-68 + i * 44, 0.1, dir === 1 ? -15.0 : -21.0);
            this.scene.add(car);
            this.ambientCars.push({ mesh: car, dir, speed: 9.5 + (i % 3) * 2.2 });
        });

        const overpassColors = this.isMobile ? [0xfef08a, 0x60a5fa] : [0xfef08a, 0x60a5fa, 0xf43f5e];
        overpassColors.forEach((col, i) => {
            const car = buildCompactTrafficCar(col);
            this.scene.add(car);
            this.overpassCars.push({ mesh: car, t: (i * 0.34) % 1, speed: 0.055 + i * 0.01 });
        });

        // 10. Animated Strolling Sidewalk Pedestrians (adds human scale & warmth!)
        const pedShirts = [0x0ea5e9, 0xf97316, 0x8b5cf6, 0xec4899];
        const pedSpecs = [
            { x: -10.8, z: 18, zMin: 6, zMax: 30, dir: -1, speed: 2.1 },
            { x: 16.5, z: 26, zMin: 14, zMax: 36, dir: -1, speed: 1.9 },
            { x: -11.2, z: -26, zMin: -34, zMax: -22, dir: 1, speed: 1.7 },
            { x: 11.4, z: -30, zMin: -36, zMax: -22, dir: -1, speed: 1.8 },
        ];
        (this.isMobile ? pedSpecs.slice(0, 2) : pedSpecs).forEach((p, idx) => {
            const walker = buildDetailedWalker(pedShirts[idx % pedShirts.length], 0.92);
            walker.position.set(p.x, 0.08, p.z);
            this.scene.add(walker);
            this.pedestrians.push({ ...p, mesh: walker, phase: idx * 1.4 });
        });

        // 11. Drifting Fluffy 3D Clouds & Soaring White Birds in the Sunlit Sky!
        [
            [-68, 54, -95, 1.5], [-12, 62, -112, 1.8], [46, 56, -104, 1.4],
            [92, 50, -78, 1.3], [-95, 48, -42, 1.2],
        ].forEach(([x, y, z, sc], i) => {
            const cloud = buildCloud(sc);
            cloud.position.set(x, y, z);
            this.scene.add(cloud);
            this.clouds.push({ mesh: cloud, speed: 0.9 + (i % 3) * 0.35 });
        });

        for (let b = 0; b < 5; b += 1) {
            const bird = buildBird();
            bird.userData.orbitR = 16 + b * 4.5;
            bird.userData.height = 24 + (b % 3) * 3.5;
            bird.userData.phase = b * 1.3;
            bird.userData.speed = 0.24 + (b % 2) * 0.06;
            this.scene.add(bird);
            this.birds.push(bird);
        }
    }

    buildVehicles() {
        this.vehicles = {
            motor: buildDetailedScooter(),
            mobil: buildDetailedCar(0xf8fafc, 0x059669, 1.38),
            jalan: buildDetailedWalker(0x059669, 1.72),
        };
        Object.values(this.vehicles).forEach((v) => {
            v.visible = false;
            this.scene.add(v);
        });
        this.setVehicleMode(this.vehicleMode);
        this.positionVehicleOnCurve(this.rideProgress, 0);
    }

    bindPointerInteractions() {
        const dom = this.renderer.domElement;

        const onDown = (e) => {
            this.pointerDragging = true;
            dom.style.cursor = 'grabbing';
            const pt = e.touches ? e.touches[0] : e;
            this.lastPointer = { x: pt.clientX, y: pt.clientY };
        };

        const onMove = (e) => {
            if (!this.pointerDragging) return;
            const pt = e.touches ? e.touches[0] : e;
            const dx = pt.clientX - this.lastPointer.x;
            const dy = pt.clientY - this.lastPointer.y;
            this.lastPointer = { x: pt.clientX, y: pt.clientY };

            this.dragYaw -= dx * 0.0055;
            this.dragPitch = Math.max(-0.35, Math.min(0.45, this.dragPitch + dy * 0.004));
            this.onRotate?.((this.dragYaw * 180) / Math.PI);
        };

        const onUp = () => {
            this.pointerDragging = false;
            dom.style.cursor = 'grab';
        };

        const onWheel = (e) => {
            e.preventDefault();
            this.zoomScale = Math.max(0.68, Math.min(1.55, this.zoomScale + e.deltaY * 0.0007));
        };

        dom.addEventListener('mousedown', onDown);
        window.addEventListener('mousemove', onMove);
        window.addEventListener('mouseup', onUp);
        dom.addEventListener('touchstart', onDown, { passive: true });
        dom.addEventListener('touchmove', onMove, { passive: true });
        dom.addEventListener('touchend', onUp, { passive: true });
        dom.addEventListener('wheel', onWheel, { passive: false });

        this._cleanupEvents = () => {
            dom.removeEventListener('mousedown', onDown);
            window.removeEventListener('mousemove', onMove);
            window.removeEventListener('mouseup', onUp);
            dom.removeEventListener('touchstart', onDown);
            dom.removeEventListener('touchmove', onMove);
            dom.removeEventListener('touchend', onUp);
            dom.removeEventListener('wheel', onWheel);
        };
    }

    updateLabelText(name) {
        if (!this.labelEl) return;
        this.labelEl.textContent = name || 'Instansi Layanan Publik';
    }

    setDestinationOffice(office) {
        if (!office) return;
        this.rideTargetOffice = office;
        this.updateLabelText(office.name);

        const type = (office.type || 'mpp').toLowerCase();
        const accent = CATEGORY_ACCENTS[type] || CATEGORY_ACCENTS.mpp;
        if (this.heroBuilding?.userData?.accentMat) {
            this.heroBuilding.userData.accentMat.color.setHex(accent.primary);
        }
    }

    setTheme(themeName = 'day') {
        this.theme = ATMOSPHERE_THEMES[themeName] ? themeName : 'day';
        this.applyTheme(this.theme);
    }

    applyTheme(themeName) {
        const t = ATMOSPHERE_THEMES[themeName] || ATMOSPHERE_THEMES.day;
        if (!this.scene || !this.renderer) return;

        // Refresh procedural PMREM reflection environment for crisp clearcoat & glass reflections!
        if (this.envTarget) {
            this.envTarget.dispose();
            this.envTarget = null;
        }
        try {
            this.envTarget = createProceduralEnvironment(this.renderer, t);
            this.scene.environment = this.envTarget.texture;
        } catch {}

        if (this.skyMesh?.material) {
            this.skyMesh.material.map?.dispose();
            this.skyMesh.material.map = createSkyTexture(t);
            this.skyMesh.material.needsUpdate = true;
        }
        if (this.scene.fog) {
            this.scene.fog.color.setHex(t.fogColor);
            this.scene.fog.density = t.fogDensity;
        }
        if (this.hemiLight) {
            this.hemiLight.color.setHex(t.hemiSky);
            this.hemiLight.groundColor.setHex(t.hemiGround);
            this.hemiLight.intensity = t.hemiInt;
        }
        if (this.sunLight) {
            this.sunLight.color.setHex(t.sunLightColor);
            this.sunLight.intensity = t.sunInt;
            this.sunLight.position.set(...t.sunPos);
        }
        if (this.fillLight) {
            this.fillLight.color.setHex(t.fillColor);
            this.fillLight.intensity = t.fillInt;
        }
        this.renderer.toneMappingExposure = t.exposure;

        this.buildingFacadeMats.forEach((m) => {
            if (m && m.emissive) {
                m.emissive.setHex(t.windowEmissive);
                m.emissiveIntensity = t.windowEmissiveInt;
            }
        });

        this.streetLamps.forEach((lamp) => {
            if (lamp.userData?.haloMat) lamp.userData.haloMat.opacity = t.lampGlow;
        });

        this.clouds.forEach(({ mesh }) => {
            if (mesh.userData?.mat) {
                mesh.userData.mat.color.setHex(t.cloudColor);
                mesh.userData.mat.opacity = t.cloudOpacity;
            }
        });

        Object.values(this.vehicles).forEach((v) => {
            (v.userData?.headlightBeams || []).forEach((bm) => { bm.opacity = t.headlightOpacity; });
        });
    }

    setVehicleMode(mode = 'motor') {
        const key = this.vehicles[mode] ? mode : 'motor';
        this.vehicleMode = key;
        Object.entries(this.vehicles).forEach(([k, mesh]) => {
            mesh.visible = k === key;
        });
        this.activeVehicle = this.vehicles[key];
    }

    setCameraMode(mode = 'chase') {
        this.cameraMode = ['chase', 'drone', 'orbit'].includes(mode) ? mode : 'chase';
        if (mode !== 'orbit') {
            this.dragYaw *= 0.25;
            this.dragPitch = 0;
        }
    }

    setSoundEnabled(enabled) {
        this.soundEnabled = Boolean(enabled);
    }

    setActive(active) {
        const next = Boolean(active);
        if (this.active === next) return;
        this.active = next;
        if (this.active) {
            this.lastTs = null;
            this.resize();
            if (!this.frameId && !this.disposed) {
                this.startLoop();
            }
        } else if (this.frameId) {
            // Stop WebGL loop completely in 2D mode so mobile scrolling uses 0% GPU!
            cancelAnimationFrame(this.frameId);
            this.frameId = null;
        }
    }

    startRide({ mode = 'motor', targetOffice = null, cameraMode = 'chase', restart = true } = {}) {
        this.setVehicleMode(mode);
        if (targetOffice) this.setDestinationOffice(targetOffice);
        this.setCameraMode(cameraMode);

        if (restart) {
            this.rideProgress = 0.06;
            this.dragYaw = 0;
            this.dragPitch = 0;
            this.prevTangent = null;
            if (this.arrivalPortal) {
                this.arrivalPortal.userData.celebratory = false;
                this.arrivalPortal.userData.particles.forEach((p) => { p.visible = false; });
            }
        }
        this.rideActive = true;
        this.ridePaused = false;
        this.lastTs = null;
    }

    pauseRide() {
        this.ridePaused = true;
    }

    resumeRide() {
        if (!this.rideActive) {
            this.startRide({ mode: this.vehicleMode, targetOffice: this.rideTargetOffice, cameraMode: this.cameraMode, restart: true });
            return;
        }
        this.ridePaused = false;
        this.lastTs = null;
    }

    zoomIn() {
        this.zoomScale = Math.max(0.68, this.zoomScale - 0.14);
    }

    zoomOut() {
        this.zoomScale = Math.min(1.55, this.zoomScale + 0.14);
    }

    resetNorth() {
        this.dragYaw = 0;
        this.dragPitch = 0;
        this.zoomScale = 1.0;
        this.cameraMode = 'chase';
    }

    resize() {
        if (!this.renderer || !this.camera || !this.container) return;
        const w = this.container.clientWidth;
        const h = this.container.clientHeight;
        if (w <= 0 || h <= 0) return;
        const aspect = w / h;
        this.camera.fov = aspect < 0.85 ? 58 : 44;
        this.camera.aspect = aspect;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(w, h);
    }

    positionVehicleOnCurve(progress, dt) {
        if (!this.routeCurve || !this.activeVehicle) return;
        const t = Math.max(0.01, Math.min(0.995, progress));
        const pt = this.routeCurve.getPointAt(t);
        const tan = this.routeCurve.getTangentAt(t).normalize();

        let turnRate = 0;
        if (this.prevTangent) {
            turnRate = this.prevTangent.x * tan.z - this.prevTangent.z * tan.x;
        }
        this.prevTangent = tan.clone();

        const targetBank = this.vehicleMode === 'motor'
            ? Math.max(-0.28, Math.min(0.28, turnRate * 9.5))
            : (this.vehicleMode === 'mobil' ? Math.max(-0.07, Math.min(0.07, turnRate * 2.8)) : 0);
        this.vehicleBank += (targetBank - this.vehicleBank) * 0.12;

        // Subtle lifelike road suspension bob while cruising
        const bob = (this.rideActive && !this.ridePaused)
            ? Math.sin(this.vehicleSpin * 1.4) * (this.vehicleMode === 'jalan' ? 0.08 : 0.025)
            : 0;
        this.activeVehicle.position.set(pt.x, 0.14 + bob, pt.z);
        const yaw = Math.atan2(-tan.x, -tan.z);
        this.activeVehicle.rotation.y = yaw;

        if (this.activeVehicle.userData?.tiltGroup) {
            this.activeVehicle.userData.tiltGroup.rotation.z = this.vehicleBank;
        }

        if (dt > 0 && this.rideActive && !this.ridePaused) {
            this.vehicleSpin += dt * (this.vehicleMode === 'jalan' ? 4.2 : 7.2);
            (this.activeVehicle.userData?.wheels || []).forEach((w) => {
                w.rotation.x = -this.vehicleSpin;
            });
            const limbs = this.activeVehicle.userData?.limbs;
            if (limbs) {
                const swing = Math.sin(this.vehicleSpin) * 0.55;
                limbs.leftLeg.rotation.x = swing;
                limbs.rightLeg.rotation.x = -swing;
                limbs.leftArm.rotation.x = -swing * 0.65;
                limbs.rightArm.rotation.x = swing * 0.35;
            }
        }
    }

    updateCamera(dt, elapsed = 0) {
        if (!this.camera || !this.routeCurve) return;
        const t = Math.max(0.01, Math.min(0.995, this.rideProgress));
        const vPos = this.routeCurve.getPointAt(t);
        const vTan = this.routeCurve.getTangentAt(t).normalize();
        const heroCenter = new THREE.Vector3(0, 7.5, -42);

        const desiredPos = new THREE.Vector3();
        const desiredLook = new THREE.Vector3();

        if (this.cameraMode === 'orbit') {
            this.orbitAngle += dt * 0.24;
            const r = 44 * this.zoomScale;
            const a = this.orbitAngle + this.dragYaw;
            desiredPos.set(
                Math.sin(a) * r,
                (21 + this.dragPitch * 18) * this.zoomScale,
                -35 + Math.cos(a) * r
            );
            desiredLook.copy(heroCenter);
        } else if (this.cameraMode === 'drone') {
            const baseR = 46 * this.zoomScale;
            desiredPos.set(
                vPos.x * 0.4 + Math.sin(this.dragYaw - 0.35) * baseR,
                (34 + this.dragPitch * 16) * this.zoomScale,
                vPos.z * 0.4 + 24 + Math.cos(this.dragYaw - 0.35) * baseR * 0.6
            );
            desiredLook.set(vPos.x * 0.45, 3.5, Math.min(-18, vPos.z - 22));
        } else {
            const isPortrait = this.camera.aspect < 0.85;
            const backDist = (isPortrait ? 23.0 : 21.5) * this.zoomScale;
            const height = ((isPortrait ? 12.0 : 10.8) + this.dragPitch * 8) * this.zoomScale;
            const baseAngle = Math.atan2(-vTan.x, -vTan.z) + this.dragYaw;
            desiredPos.set(
                vPos.x + Math.sin(baseAngle) * backDist,
                height,
                vPos.z + Math.cos(baseAngle) * backDist
            );
            if (isPortrait) {
                const aheadPt = vPos.clone().add(vTan.clone().multiplyScalar(10));
                aheadPt.y = 1.4;
                const portraitTarget = new THREE.Vector3(0, 3.2, -36);
                desiredLook.lerpVectors(aheadPt, portraitTarget, 0.24 + t * 0.44);
            } else {
                // Keep the ENTIRE sculpted 3D Car/Scooter (wheels + lightbar + body) framed cleanly above bottom edge!
                const aheadPt = vPos.clone().add(vTan.clone().multiplyScalar(14));
                aheadPt.y = 2.4;
                const desktopTarget = new THREE.Vector3(0, 4.8, -39);
                desiredLook.lerpVectors(aheadPt, desktopTarget, 0.28 + t * 0.46);
            }
        }

        const smooth = 1 - Math.exp(-dt * 4.5);
        this.camPosCurrent.lerp(desiredPos, smooth);
        this.camLookCurrent.lerp(desiredLook, smooth);

        this.camera.position.copy(this.camPosCurrent);
        this.camera.lookAt(this.camLookCurrent);

        if (this.labelEl && this.container) {
            const roofPt = new THREE.Vector3(0, 21.8, -47);
            roofPt.project(this.camera);
            if (roofPt.z < 1) {
                const cw = this.container.clientWidth;
                const ch = this.container.clientHeight;
                const rawX = (roofPt.x * 0.5 + 0.5) * cw;
                const rawY = (-roofPt.y * 0.5 + 0.5) * ch;
                const safePad = Math.min(132, cw * 0.36);
                // Safe top clearance so pill NEVER touches Mobile slim vehicle bar (y=90px) or Desktop top pill!
                const minTopY = cw < 1024 ? 152 : 116;
                const targetX = Math.max(safePad, Math.min(cw - safePad, rawX));
                const targetY = Math.max(minTopY, Math.min(ch - 150, rawY));

                if (this.labelPos.x === null || this.labelPos.y === null) {
                    this.labelPos.x = targetX;
                    this.labelPos.y = targetY;
                } else {
                    const labelSmooth = 1 - Math.exp(-dt * 6.5);
                    this.labelPos.x += (targetX - this.labelPos.x) * labelSmooth;
                    this.labelPos.y += (targetY - this.labelPos.y) * labelSmooth;
                }

                // Gentle, silky GPU-composited hover float (zero subpixel layout jitter!)
                const gentleFloat = Math.sin(elapsed * 1.45) * 3.5;
                const gx = this.labelPos.x.toFixed(2);
                const gy = (this.labelPos.y + gentleFloat).toFixed(2);
                this.labelEl.style.transform = `translate3d(${gx}px, ${gy}px, 0) translate(-50%, -100%)`;
                this.labelEl.style.opacity = '1';
            } else {
                this.labelEl.style.opacity = '0';
            }
        }
    }

    startLoop() {
        if (this.frameId) cancelAnimationFrame(this.frameId);
        const tick = (ts) => {
            if (this.disposed || !this.active) {
                this.frameId = null;
                return;
            }
            this.frameId = requestAnimationFrame(tick);
            if (document.hidden || !this.renderer || !this.scene || !this.camera) return;

            const dt = this.lastTs ? Math.min(0.05, (ts - this.lastTs) / 1000) : 0.016;
            this.lastTs = ts;
            const elapsed = (ts - this.clockStart) / 1000;

            // 1. Flow glowing white chevron arrows gently forward along the teal route ribbon
            if (this.chevronTexture) {
                this.chevronTexture.offset.y -= dt * 0.72;
            }

            // 2. Float shimmering energy sparkles gently along route
            this.routeSparkles.forEach((m) => {
                const { phase } = m.userData;
                m.position.y = 0.45 + ((elapsed * 0.65 + phase) % 1.4);
                m.material.opacity = Math.sin((((elapsed * 0.65 + phase) % 1.4) / 1.4) * Math.PI) * 0.75;
            });

            // 3. Advance vehicle smoothly at calm, scenic pace (~34s motor, ~40s car, ~48s walk)
            if (this.rideActive && !this.ridePaused) {
                const baseDurationSec = this.vehicleMode === 'jalan' ? 48 : (this.vehicleMode === 'mobil' ? 40 : 34);
                const step = (dt / baseDurationSec) * this.rideSpeedMultiplier;
                this.rideProgress = Math.min(1, this.rideProgress + step);
                this.positionVehicleOnCurve(this.rideProgress, dt);

                this.onRideProgress?.({
                    progress: this.rideProgress,
                    remainingRatio: Math.max(0, 1 - this.rideProgress),
                });

                if (this.rideProgress >= 0.999) {
                    this.rideActive = false;
                    this.ridePaused = false;
                    if (this.arrivalPortal) {
                        this.arrivalPortal.userData.celebratory = true;
                        this.arrivalPortal.userData.particles.forEach((p) => { p.visible = true; });
                    }
                    if (this.soundEnabled) playArrivalChime();
                    this.onRideArrive?.(this.rideTargetOffice);
                }
            } else {
                this.positionVehicleOnCurve(this.rideProgress, 0);
            }

            // 4. Animate Emerald Arrival Portal rings & celebration orbs
            if (this.arrivalPortal) {
                const { rings, cylinder, particles, celebratory } = this.arrivalPortal.userData;
                rings.forEach((r, idx) => {
                    const pulse = 1 + Math.sin(elapsed * 2.2 + idx * 1.3) * 0.032;
                    r.scale.set(pulse, pulse, 1);
                    r.position.y = [0.65, 4.2, 7.4][idx] + Math.sin(elapsed * 1.6 + idx) * 0.25;
                });
                if (cylinder) {
                    cylinder.material.opacity = celebratory ? (0.28 + Math.sin(elapsed * 4) * 0.08) : 0.18;
                }
                if (celebratory) {
                    particles.forEach((p) => {
                        const { angle, radius, phase, speed } = p.userData;
                        const a = angle + elapsed * speed;
                        const h = 1.2 + ((elapsed * 2.1 + phase) % 10.5);
                        p.position.set(Math.cos(a) * radius, h, Math.sin(a) * radius);
                    });
                }
            }

            // 5. Animate Turquoise Plaza Fountain droplets
            if (this.fountain?.userData?.droplets) {
                this.fountain.userData.droplets.forEach((d) => {
                    const { angle, phase, maxR, maxH } = d.userData;
                    const u = (elapsed * 0.95 + phase) % 1;
                    const r = 0.25 + u * maxR;
                    const y = 1.45 + 4 * maxH * u * (1 - u);
                    d.position.set(Math.cos(angle) * r, Math.max(0.65, y), Math.sin(angle) * r);
                });
            }

            // 6. Real-time Waving Indonesian Flag (Merah-Putih)
            if (this.flagObj?.userData?.flagGeo) {
                const geo = this.flagObj.userData.flagGeo;
                const pos = geo.attributes.position;
                const base = this.flagObj.userData.basePos;
                for (let i = 0; i < pos.count; i += 1) {
                    const bx = base[i * 3];
                    const by = base[i * 3 + 1];
                    const factor = Math.min(1, bx / 3.8);
                    const wave = Math.sin(bx * 2.3 - elapsed * 5.2 + by * 0.6) * 0.28 * factor;
                    pos.setZ(i, wave);
                }
                pos.needsUpdate = true;
            }

            // 7. Gentle Tropical Breeze swaying Royal Palms
            this.palms.forEach((palm) => {
                const { crownGroup, phase } = palm.userData;
                if (crownGroup) {
                    crownGroup.rotation.z = Math.sin(elapsed * 1.4 + phase) * 0.05;
                    crownGroup.rotation.x = Math.cos(elapsed * 1.1 + phase) * 0.04;
                }
            });

            // 8. Living Sculpted Ambient Traffic (Cross-Avenue + Elevated Overpass!)
            this.ambientCars.forEach((ac) => {
                ac.mesh.position.x += ac.dir * ac.speed * dt;
                if (ac.mesh.position.x > 88) ac.mesh.position.x = -88;
                if (ac.mesh.position.x < -88) ac.mesh.position.x = 88;
                (ac.mesh.userData?.wheels || []).forEach((w) => { w.rotation.x -= dt * ac.speed * 1.6; });
            });

            if (this.overpassCurve) {
                this.overpassCars.forEach((oc) => {
                    oc.t = (oc.t + dt * oc.speed) % 1;
                    const pt = this.overpassCurve.getPointAt(oc.t);
                    const tan = this.overpassCurve.getTangentAt(oc.t).normalize();
                    oc.mesh.position.set(pt.x, 7.54, pt.z);
                    oc.mesh.rotation.y = Math.atan2(-tan.x, -tan.z);
                    (oc.mesh.userData?.wheels || []).forEach((w) => { w.rotation.x -= dt * 12; });
                });
            }

            // 9. Animated Strolling Pedestrians along sidewalks
            this.pedestrians.forEach((p) => {
                p.mesh.position.z += p.dir * p.speed * dt;
                if (p.mesh.position.z > p.zMax) p.dir = -1;
                if (p.mesh.position.z < p.zMin) p.dir = 1;
                p.mesh.rotation.y = p.dir > 0 ? Math.PI : 0;
                const swing = Math.sin(elapsed * 5.2 + p.phase) * 0.45;
                const limbs = p.mesh.userData?.limbs;
                if (limbs) {
                    limbs.leftLeg.rotation.x = swing;
                    limbs.rightLeg.rotation.x = -swing;
                    limbs.leftArm.rotation.x = -swing * 0.6;
                    limbs.rightArm.rotation.x = swing * 0.4;
                }
            });

            // 10. Drifting Fluffy Clouds & Soaring White Birds
            this.clouds.forEach((c) => {
                c.mesh.position.x += c.speed * dt;
                if (c.mesh.position.x > 135) c.mesh.position.x = -135;
            });

            this.birds.forEach((bird) => {
                const { orbitR, height, phase, speed, leftWing, rightWing } = bird.userData;
                const a = elapsed * speed + phase;
                bird.position.set(Math.cos(a) * orbitR, height + Math.sin(elapsed * 1.8 + phase) * 1.2, -38 + Math.sin(a) * orbitR);
                bird.rotation.y = -a;
                const flap = Math.sin(elapsed * 9.5 + phase) * 0.55;
                leftWing.rotation.z = -flap;
                rightWing.rotation.z = flap;
            });

            this.updateCamera(dt, elapsed);
            this.renderer.render(this.scene, this.camera);
        };

        this.frameId = requestAnimationFrame(tick);
    }

    dispose() {
        this.disposed = true;
        if (this.frameId) cancelAnimationFrame(this.frameId);
        this._cleanupEvents?.();
        if (this.envTarget) this.envTarget.dispose();
        if (this.renderer) {
            this.renderer.dispose();
            this.renderer = null;
        }
        if (this.labelEl && this.labelEl.parentNode) {
            this.labelEl.parentNode.removeChild(this.labelEl);
        }
    }
}
