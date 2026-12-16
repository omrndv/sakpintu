import * as THREE from 'three';

function makeMesh(geo, mat, cast = true, receive = true) {
    const m = new THREE.Mesh(geo, mat);
    m.castShadow = cast;
    m.receiveShadow = receive;
    return m;
}

function addPlinth(group, w, d, h, mats) {
    const base = makeMesh(new THREE.BoxGeometry(w, h, d), mats.limestone, true, true);
    base.position.y = h / 2;
    group.add(base);

    const step = makeMesh(new THREE.BoxGeometry(w + 0.12, h * 0.45, d + 0.12), mats.limestoneDark, false, true);
    step.position.y = h * 0.225;
    group.add(step);
}

function addWindowRow(group, count, width, height, y, z, spacing, mat) {
    const totalW = (count - 1) * spacing;
    for (let i = 0; i < count; i++) {
        const win = makeMesh(new THREE.BoxGeometry(width, height, 0.04), mat, false, false);
        win.position.set(-totalW / 2 + i * spacing, y, z);
        group.add(win);
    }
}

function addBeaconRing(group, radius, y, colorHex) {
    const ringMat = new THREE.MeshBasicMaterial({
        color: colorHex,
        transparent: true,
        opacity: 0.48,
        side: THREE.DoubleSide,
    });
    const ring = new THREE.Mesh(new THREE.RingGeometry(radius * 0.84, radius, 32), ringMat);
    ring.rotation.x = -Math.PI / 2;
    ring.position.y = y;
    group.add(ring);
    return ring;
}

/**
 * 1. GERBANG SAKPINTU - Signature Sculpted Open Civic Gateway
 */
function buildGateway(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.5, 0.9, 0.12, mats);

    // Sculpted arch outer frame via ExtrudeGeometry
    const shape = new THREE.Shape();
    shape.moveTo(-0.56, 0);
    shape.lineTo(-0.56, 0.85);
    shape.absarc(0, 0.85, 0.56, Math.PI, 0, true);
    shape.lineTo(0.56, 0);
    shape.lineTo(0.36, 0);
    shape.lineTo(0.36, 0.82);
    shape.absarc(0, 0.82, 0.36, 0, Math.PI, false);
    shape.lineTo(-0.36, 0);
    shape.closePath();

    const archGeo = new THREE.ExtrudeGeometry(shape, {
        depth: 0.24,
        bevelEnabled: true,
        bevelThickness: 0.03,
        bevelSize: 0.025,
        bevelSegments: 3,
        curveSegments: 20,
    });
    archGeo.translate(0, 0.12, -0.12);
    const arch = makeMesh(archGeo, mats.forest, true, true);
    g.add(arch);

    // Inner golden brass trim arch
    const innerArch = makeMesh(
        new THREE.TorusGeometry(0.37, 0.028, 10, 28, Math.PI),
        mats.gold,
        true,
        false
    );
    innerArch.position.set(0, 0.94, 0.13);
    g.add(innerArch);

    // Half-open welcoming door leaf inside the arch
    const doorPivot = new THREE.Group();
    doorPivot.position.set(-0.33, 0.12, 0.02);
    doorPivot.rotation.y = 0.58;
    const doorLeaf = makeMesh(new THREE.BoxGeometry(0.46, 0.98, 0.045), mats.emerald, true, true);
    doorLeaf.position.set(0.23, 0.49, 0);
    doorPivot.add(doorLeaf);

    const handle = makeMesh(new THREE.SphereGeometry(0.035, 10, 10), mats.gold, false, false);
    handle.position.set(0.39, 0.48, 0.035);
    doorPivot.add(handle);
    g.add(doorPivot);

    // Warm threshold light pad
    const lightPad = new THREE.Mesh(
        new THREE.CircleGeometry(0.42, 24),
        new THREE.MeshBasicMaterial({ color: 0xf7e6b7, transparent: true, opacity: 0.55 })
    );
    lightPad.rotation.x = -Math.PI / 2;
    lightPad.position.set(0, 0.125, 0.1);
    g.add(lightPad);

    return { group: g, labelY: 1.72, ring: addBeaconRing(g, 0.85, 0.02, 0x087f5b), doorPivot };
}

/**
 * 2. MAL PELAYANAN PUBLIK (MPP) - Flagship Terraced Atrium Center
 */
function buildMPP(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.85, 1.45, 0.14, mats);

    // Ground civic pavilion
    const floor1 = makeMesh(new THREE.BoxGeometry(1.58, 0.56, 1.15), mats.ivory, true, true);
    floor1.position.y = 0.42;
    g.add(floor1);

    // Emerald glass atrium facade
    const atrium = makeMesh(new THREE.CylinderGeometry(0.44, 0.48, 0.72, 20), mats.glass, true, true);
    atrium.position.set(0, 0.5, 0.32);
    g.add(atrium);

    // Upper terraced wing
    const floor2 = makeMesh(new THREE.BoxGeometry(1.24, 0.48, 0.88), mats.ivory, true, true);
    floor2.position.set(0, 0.94, -0.06);
    g.add(floor2);

    // Roof overhang & emerald parapet
    const roof = makeMesh(new THREE.BoxGeometry(1.42, 0.08, 1.04), mats.forest, true, true);
    roof.position.set(0, 1.22, -0.06);
    g.add(roof);

    // Skylight dome + golden spire crest
    const dome = makeMesh(
        new THREE.SphereGeometry(0.32, 20, 12, 0, Math.PI * 2, 0, Math.PI * 0.5),
        mats.emerald,
        true,
        false
    );
    dome.position.set(0, 1.25, -0.04);
    g.add(dome);

    const spire = makeMesh(new THREE.CylinderGeometry(0.015, 0.03, 0.22, 8), mats.gold, false, false);
    spire.position.set(0, 1.62, -0.04);
    g.add(spire);

    // Front welcoming canopy
    const canopy = makeMesh(new THREE.BoxGeometry(0.84, 0.06, 0.34), mats.gold, true, false);
    canopy.position.set(0, 0.52, 0.68);
    g.add(canopy);

    addWindowRow(g, 4, 0.18, 0.22, 0.94, 0.39, 0.26, mats.windowGlow);

    return { group: g, labelY: 1.98, ring: addBeaconRing(g, 1.08, 0.02, 0x087f5b) };
}

/**
 * 3. POLSEK (SPKT & SKCK) - Portico Station with Slanted Civic Roof
 */
function buildPolsek(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.4, 1.15, 0.12, mats);

    const body = makeMesh(new THREE.BoxGeometry(1.18, 0.72, 0.86), mats.ivory, true, true);
    body.position.y = 0.48;
    g.add(body);

    // Navy-slate civic band
    const band = makeMesh(new THREE.BoxGeometry(1.22, 0.14, 0.9), mats.polsek, true, true);
    band.position.y = 0.84;
    g.add(band);

    // Slanted architectural hip roof
    const roof = makeMesh(new THREE.ConeGeometry(0.88, 0.38, 4), mats.forest, true, true);
    roof.rotation.y = Math.PI / 4;
    roof.position.y = 1.1;
    g.add(roof);

    // Front portico columns
    for (const x of [-0.3, 0.3]) {
        const col = makeMesh(new THREE.CylinderGeometry(0.04, 0.045, 0.52, 10), mats.ivory, true, true);
        col.position.set(x, 0.38, 0.52);
        g.add(col);
    }
    const porchRoof = makeMesh(new THREE.BoxGeometry(0.76, 0.07, 0.34), mats.polsek, true, false);
    porchRoof.position.set(0, 0.66, 0.52);
    g.add(porchRoof);

    // Entrance door + warm windows
    const door = makeMesh(new THREE.BoxGeometry(0.24, 0.38, 0.05), mats.forest, false, false);
    door.position.set(0, 0.31, 0.44);
    g.add(door);
    addWindowRow(g, 2, 0.2, 0.22, 0.52, 0.44, 0.74, mats.windowGlow);

    return { group: g, labelY: 1.62, ring: addBeaconRing(g, 0.86, 0.02, 0xc81e1e) };
}

/**
 * 4. DISDUKCAPIL - Layered Modern Limestone & Vertical Louver Hall
 */
function buildDukcapil(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.5, 1.15, 0.12, mats);

    const mainWing = makeMesh(new THREE.BoxGeometry(1.26, 0.96, 0.84), mats.ivory, true, true);
    mainWing.position.y = 0.6;
    g.add(mainWing);

    // Emerald glass corner tower
    const tower = makeMesh(new THREE.BoxGeometry(0.44, 1.18, 0.54), mats.glass, true, true);
    tower.position.set(0.45, 0.71, 0.2);
    g.add(tower);

    // Vertical architectural louvers
    for (let i = 0; i < 4; i++) {
        const fin = makeMesh(new THREE.BoxGeometry(0.035, 0.76, 0.08), mats.emerald, true, false);
        fin.position.set(-0.46 + i * 0.2, 0.64, 0.44);
        g.add(fin);
    }

    // Flat cantilevered cornice
    const roof = makeMesh(new THREE.BoxGeometry(1.38, 0.08, 0.96), mats.forest, true, true);
    roof.position.y = 1.12;
    g.add(roof);

    // Rooftop mini planter strip
    const garden = makeMesh(new THREE.BoxGeometry(0.86, 0.07, 0.32), mats.grass, false, true);
    garden.position.set(-0.15, 1.19, 0);
    g.add(garden);

    addWindowRow(g, 3, 0.16, 0.24, 0.82, 0.43, 0.22, mats.windowGlow);

    return { group: g, labelY: 1.68, ring: addBeaconRing(g, 0.9, 0.02, 0x087f5b) };
}

/**
 * 5. SATPAS SIM - Horizontal Pavilion + Practice Track Arc
 */
function buildSatpas(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.55, 1.18, 0.12, mats);

    const hall = makeMesh(new THREE.BoxGeometry(1.24, 0.68, 0.72), mats.ivory, true, true);
    hall.position.set(0, 0.46, -0.1);
    g.add(hall);

    const roof = makeMesh(new THREE.BoxGeometry(1.38, 0.09, 0.86), mats.satpas, true, true);
    roof.position.set(0, 0.84, -0.1);
    roof.rotation.x = 0.06;
    g.add(roof);

    // Miniature curved practice lane on front apron
    const track = new THREE.Mesh(
        new THREE.RingGeometry(0.24, 0.36, 20, 1, 0, Math.PI),
        mats.asphalt
    );
    track.rotation.x = -Math.PI / 2;
    track.position.set(0, 0.128, 0.34);
    g.add(track);

    // Mini traffic cones (golden brass accents)
    for (const x of [-0.34, 0, 0.34]) {
        const cone = makeMesh(new THREE.ConeGeometry(0.035, 0.09, 8), mats.gold, false, false);
        cone.position.set(x, 0.17, 0.44);
        g.add(cone);
    }

    addWindowRow(g, 4, 0.18, 0.24, 0.5, 0.27, 0.26, mats.windowGlow);

    return { group: g, labelY: 1.48, ring: addBeaconRing(g, 0.9, 0.02, 0xb4690e) };
}

/**
 * 6. SAMSAT - Drive-Thru Civic Canopy & Service Wing
 */
function buildSamsat(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.46, 1.1, 0.12, mats);

    const office = makeMesh(new THREE.BoxGeometry(0.84, 0.78, 0.82), mats.ivory, true, true);
    office.position.set(-0.24, 0.51, 0);
    g.add(office);

    const topTrim = makeMesh(new THREE.BoxGeometry(0.9, 0.1, 0.88), mats.samsat, true, true);
    topTrim.position.set(-0.24, 0.94, 0);
    g.add(topTrim);

    // Drive-thru canopy bay on right side
    const bayRoof = makeMesh(new THREE.BoxGeometry(0.64, 0.08, 0.76), mats.emerald, true, true);
    bayRoof.position.set(0.36, 0.62, 0.02);
    g.add(bayRoof);

    for (const z of [-0.26, 0.28]) {
        const pillar = makeMesh(new THREE.CylinderGeometry(0.035, 0.035, 0.5, 8), mats.gold, true, false);
        pillar.position.set(0.6, 0.37, z);
        g.add(pillar);
    }

    addWindowRow(g, 2, 0.22, 0.28, 0.56, 0.42, 0.34, mats.windowGlow);

    return { group: g, labelY: 1.5, ring: addBeaconRing(g, 0.86, 0.02, 0x087f5b) };
}

/**
 * 7. IMIGRASI - Colonnaded Civic Hall with Brass Arch Crest
 */
function buildImigrasi(mats) {
    const g = new THREE.Group();
    addPlinth(g, 1.45, 1.15, 0.12, mats);

    const body = makeMesh(new THREE.BoxGeometry(1.16, 0.94, 0.82), mats.ivory, true, true);
    body.position.y = 0.59;
    g.add(body);

    const frieze = makeMesh(new THREE.BoxGeometry(1.26, 0.12, 0.92), mats.imigrasi, true, true);
    frieze.position.y = 1.1;
    g.add(frieze);

    // Four slim civic columns
    for (const x of [-0.42, -0.15, 0.15, 0.42]) {
        const col = makeMesh(new THREE.CylinderGeometry(0.032, 0.036, 0.86, 10), mats.limestone, true, true);
        col.position.set(x, 0.55, 0.45);
        g.add(col);
    }

    // Brass globe/arch emblem atop pediment
    const emblem = makeMesh(new THREE.TorusGeometry(0.16, 0.026, 10, 20), mats.gold, true, false);
    emblem.position.set(0, 1.32, 0.1);
    g.add(emblem);

    addWindowRow(g, 3, 0.18, 0.3, 0.62, 0.42, 0.28, mats.windowGlow);

    return { group: g, labelY: 1.72, ring: addBeaconRing(g, 0.88, 0.02, 0x087f5b) };
}

export function buildAllCivicBuildings(institutions, mats) {
    const builders = {
        gerbang: buildGateway,
        mpp: buildMPP,
        polsek: buildPolsek,
        dukcapil: buildDukcapil,
        satpas: buildSatpas,
        samsat: buildSamsat,
        imigrasi: buildImigrasi,
    };

    const registry = new Map();

    Object.entries(institutions).forEach(([key, meta]) => {
        const builder = builders[key];
        if (!builder) return;

        const built = builder(mats);
        built.group.position.set(meta.pos[0], meta.pos[1], meta.pos[2]);

        // Add invisible hitbox for comfortable hover/click raycasting
        const hitbox = new THREE.Mesh(
            new THREE.BoxGeometry(1.65, 1.7, 1.45),
            new THREE.MeshBasicMaterial({ visible: false })
        );
        hitbox.position.y = 0.85;
        hitbox.userData = { institutionKey: key };
        built.group.add(hitbox);

        // Tag child meshes too
        built.group.traverse((child) => {
            if (child.isMesh) {
                child.userData.institutionKey = key;
            }
        });

        registry.set(key, {
            key,
            meta,
            group: built.group,
            ring: built.ring,
            doorPivot: built.doorPivot || null,
            hitbox,
            baseY: meta.pos[1],
            labelY: built.labelY,
        });
    });

    return registry;
}
