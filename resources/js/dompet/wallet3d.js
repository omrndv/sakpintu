import * as THREE from 'three';
import gsap from 'gsap';

const CARD_SPECS = [
    {
        key: 'ktp',
        label: 'KTP-el',
        sub: 'REPUBLIK INDONESIA',
        number: '3374 0812 0598 0001',
        bgTop: '#0369A1',
        bgBottom: '#38BDF8',
        accent: '#E0F2FE',
        textColor: '#FFFFFF',
        slotX: -1.15,
        slotZ: -0.26,
        slotY: 0.42,
    },
    {
        key: 'sim',
        label: 'SIM C',
        sub: 'KORLANTAS POLRI',
        number: '9805-1208-000412',
        bgTop: '#B91C1C',
        bgBottom: '#F8FAFC',
        accent: '#FEE2E2',
        textColor: '#0B0C0C',
        slotX: -0.38,
        slotZ: -0.10,
        slotY: 0.56,
    },
    {
        key: 'stnk',
        label: 'STNK',
        sub: 'SAMSAT • PAJAK',
        number: 'H 4281 BGA',
        bgTop: '#0F766E',
        bgBottom: '#CCFBF1',
        accent: '#115E59',
        textColor: '#0B0C0C',
        slotX: 0.38,
        slotZ: 0.06,
        slotY: 0.48,
    },
    {
        key: 'atm',
        label: 'ATM / JKN',
        sub: 'BANK & BPJS',
        number: '•••• 4821',
        bgTop: '#0B0C0C',
        bgBottom: '#1F2937',
        accent: '#00703C',
        textColor: '#FFFFFF',
        slotX: 1.15,
        slotZ: 0.22,
        slotY: 0.36,
    },
];

function roundRectPath(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.lineTo(x + w - r, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + r);
    ctx.lineTo(x + w, y + h - r);
    ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    ctx.lineTo(x + r, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - r);
    ctx.lineTo(x, y + r);
    ctx.quadraticCurveTo(x, y, x + r, y);
    ctx.closePath();
}

function drawBlurredText(ctx, text, x, y, font, color, blurPx = 8) {
    ctx.save();
    ctx.font = font;
    ctx.fillStyle = color;
    ctx.filter = `blur(${blurPx}px)`;
    ctx.fillText(text, x, y);
    ctx.restore();
}

function drawBlurredPortrait(ctx, x, y, w, h, bgColor) {
    ctx.save();
    roundRectPath(ctx, x, y, w, h, 14);
    ctx.clip();

    // Official red/blue photo background
    ctx.fillStyle = bgColor;
    ctx.fillRect(x, y, w, h);

    // Realistic portrait silhouette blurred for privacy
    ctx.filter = 'blur(9px)';
    // Shoulders / formal batik/shirt collar
    ctx.fillStyle = '#1E293B';
    ctx.beginPath();
    ctx.ellipse(x + w / 2, y + h + 12, w * 0.48, h * 0.38, 0, Math.PI, 0);
    ctx.fill();
    // Neck
    ctx.fillStyle = '#D9A78B';
    ctx.fillRect(x + w * 0.39, y + h * 0.56, w * 0.22, h * 0.16);
    // Head / Face
    ctx.fillStyle = '#E6B89C';
    ctx.beginPath();
    ctx.ellipse(x + w / 2, y + h * 0.42, w * 0.24, h * 0.23, 0, 0, Math.PI * 2);
    ctx.fill();
    // Hair
    ctx.fillStyle = '#17191A';
    ctx.beginPath();
    ctx.ellipse(x + w / 2, y + h * 0.27, w * 0.25, h * 0.14, 0, Math.PI, 0);
    ctx.fill();
    ctx.restore();

    // Subtle frosted privacy badge over photo bottom
    ctx.save();
    roundRectPath(ctx, x + 8, y + h - 28, w - 16, 20, 6);
    ctx.fillStyle = 'rgba(15, 23, 42, 0.58)';
    ctx.fill();
    ctx.fillStyle = '#FFFFFF';
    ctx.font = '700 10px "Plus Jakarta Sans", sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('PRIVASI BLUR', x + w / 2, y + h - 14);
    ctx.restore();

    // Crisp border
    ctx.strokeStyle = 'rgba(255,255,255,0.75)';
    ctx.lineWidth = 3;
    roundRectPath(ctx, x, y, w, h, 14);
    ctx.stroke();
}

function drawGuillocheWaves(ctx, w, h, strokeColor) {
    ctx.save();
    ctx.strokeStyle = strokeColor;
    ctx.lineWidth = 1.4;
    for (let i = 0; i < 8; i++) {
        ctx.beginPath();
        const baseY = 90 + i * 38;
        for (let x = 0; x <= w; x += 24) {
            const y = baseY + Math.sin(x * 0.015 + i * 0.65) * 18;
            if (x === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
        }
        ctx.stroke();
    }
    ctx.restore();
}

function createCardTexture(spec) {
    const W = 1024;
    const H = 640;
    const canvas = document.createElement('canvas');
    canvas.width = W;
    canvas.height = H;
    const ctx = canvas.getContext('2d');

    ctx.save();
    roundRectPath(ctx, 0, 0, W, H, 36);
    ctx.clip();

    if (spec.key === 'ktp') {
        // Authentic Indonesian e-KTP Cyan-Sky Blue Security Background
        const bg = ctx.createLinearGradient(0, 0, W, H);
        bg.addColorStop(0, '#7DD3FC');
        bg.addColorStop(0.45, '#BAE6FD');
        bg.addColorStop(1, '#38BDF8');
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);

        drawGuillocheWaves(ctx, W, H, 'rgba(2, 132, 199, 0.16)');

        // Top official header
        ctx.fillStyle = '#0C4A6E';
        ctx.font = '800 28px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('PROVINSI JAWA TENGAH', W / 2, 58);
        ctx.font = '800 26px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('KOTA SEMARANG', W / 2, 92);

        // Divider line
        ctx.strokeStyle = 'rgba(12, 74, 110, 0.35)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(44, 112);
        ctx.lineTo(W - 44, 112);
        ctx.stroke();

        // Field labels (left) + blurred sensitive values
        ctx.textAlign = 'left';
        ctx.fillStyle = '#0F172A';
        ctx.font = '800 25px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('NIK', 48, 164);
        ctx.fillText(':', 248, 164);
        drawBlurredText(ctx, '3374 0812 0598 0001', 270, 164, '700 30px "JetBrains Mono", monospace', '#0F172A', 9);

        const rows = [
            ['Nama', 'CONTOH NAMA WARGA'],
            ['Tempat/Tgl Lahir', 'SEMARANG, 12-05-1998'],
            ['Jenis Kelamin', 'LAKI-LAKI    Gol. Darah: O'],
            ['Alamat', 'JL. PEMUDA NO. 148'],
            ['RT/RW', '003 / 007'],
            ['Kel/Desa', 'SEKAYU'],
            ['Kecamatan', 'SEMARANG TENGAH'],
            ['Berlaku Hingga', 'SEUMUR HIDUP'],
        ];

        rows.forEach(([label, val], idx) => {
            const y = 216 + idx * 46;
            ctx.fillStyle = '#0F172A';
            ctx.font = '700 20px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(label, 48, y);
            ctx.fillText(':', 248, y);
            if (label === 'Berlaku Hingga') {
                ctx.fillStyle = '#0C4A6E';
                ctx.font = '700 20px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(val, 270, y);
            } else {
                drawBlurredText(ctx, val, 270, y, '700 20px "Plus Jakarta Sans", sans-serif', '#0F172A', 7);
            }
        });

        // Red-background official pasfoto (blurred face)
        drawBlurredPortrait(ctx, 738, 150, 232, 290, '#DC2626');

        // City date + blurred signature under portrait
        ctx.fillStyle = '#0F172A';
        ctx.font = '700 18px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('KOTA SEMARANG', 854, 474);
        ctx.font = '600 16px "JetBrains Mono", monospace';
        ctx.fillText('08-12-2026', 854, 498);
        drawBlurredText(ctx, 'Ttd. Pemilik', 804, 548, 'italic 700 26px serif', '#0F172A', 6);
    } else if (spec.key === 'sim') {
        // Authentic Indonesian Smart SIM (Korlantas Polri) Red-White Design
        ctx.fillStyle = '#F8FAFC';
        ctx.fillRect(0, 0, W, H);
        drawGuillocheWaves(ctx, W, H, 'rgba(185, 28, 28, 0.08)');

        // Top Red Header Band
        const headerGrad = ctx.createLinearGradient(0, 0, W, 0);
        headerGrad.addColorStop(0, '#991B1B');
        headerGrad.addColorStop(0.65, '#DC2626');
        headerGrad.addColorStop(1, '#7F1D1D');
        ctx.fillStyle = headerGrad;
        ctx.fillRect(0, 0, W, 146);

        // White-gold crest circle on top-left
        ctx.fillStyle = 'rgba(255,255,255,0.2)';
        ctx.beginPath();
        ctx.arc(88, 73, 42, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#FDE047';
        ctx.font = '800 24px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('RI', 88, 82);

        // Header Titles
        ctx.textAlign = 'left';
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 24px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('KEPOLISIAN NEGARA REPUBLIK INDONESIA', 152, 58);
        ctx.fillStyle = '#FEE2E2';
        ctx.font = '700 20px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('SURAT IZIN MENGEMUDI · DRIVING LICENSE', 152, 92);
        ctx.font = '600 16px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('INDONESIA', 152, 122);

        // Big "C" Badge on top-right
        roundRectPath(ctx, W - 148, 28, 104, 90, 18);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();
        ctx.fillStyle = '#B91C1C';
        ctx.font = '800 58px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('C', W - 96, 94);

        // Blue-background SIM portrait on left (blurred face)
        drawBlurredPortrait(ctx, 48, 182, 224, 282, '#1D4ED8');

        // SIM Number + Blurred Holder Details on right
        ctx.textAlign = 'left';
        ctx.fillStyle = '#991B1B';
        ctx.font = '700 18px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('NO. SIM', 310, 210);
        drawBlurredText(ctx, '9805-1208-000412', 410, 210, '700 26px "JetBrains Mono", monospace', '#0F172A', 8);

        const simRows = [
            ['1. NAMA', 'CONTOH PEMEGANG SIM'],
            ['2. TTL', 'SEMARANG, 12-05-1998'],
            ['3. GOL. DARAH', 'O  ·  PRIA'],
            ['4. ALAMAT', 'JL. SENDANGGUWO SELATAN'],
            ['5. PEKERJAAN', 'KARYAWAN SWASTA'],
            ['6. BERLAKU', '12-05-2031 · POLRESTABES'],
        ];
        simRows.forEach(([lbl, val], idx) => {
            const y = 264 + idx * 52;
            ctx.fillStyle = '#475569';
            ctx.font = '700 17px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(lbl, 310, y);
            drawBlurredText(ctx, val, 470, y, '700 20px "Plus Jakarta Sans", sans-serif', '#0F172A', 7);
        });

        // Bottom security stripe
        ctx.fillStyle = '#DC2626';
        ctx.fillRect(0, H - 28, W, 28);
    } else if (spec.key === 'stnk') {
        // Authentic Indonesian STNK Security Cream-Teal Document Style
        const bg = ctx.createLinearGradient(0, 0, W, H);
        bg.addColorStop(0, '#F0FDFA');
        bg.addColorStop(0.5, '#CCFBF1');
        bg.addColorStop(1, '#99F6E4');
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);

        drawGuillocheWaves(ctx, W, H, 'rgba(15, 118, 110, 0.16)');

        // Header Band
        ctx.fillStyle = '#115E59';
        ctx.fillRect(0, 0, W, 128);
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 26px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('SURAT TANDA NOMOR KENDARAAN BERMOTOR', W / 2, 58);
        ctx.fillStyle = '#CCFBF1';
        ctx.font = '700 19px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('KEPOLISIAN NEGARA REPUBLIK INDONESIA · SAMSAT', W / 2, 94);

        // License Plate Highlight Box (blurred)
        roundRectPath(ctx, 48, 160, 420, 82, 16);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();
        ctx.strokeStyle = '#0F766E';
        ctx.lineWidth = 3;
        ctx.stroke();

        ctx.textAlign = 'left';
        ctx.fillStyle = '#0F766E';
        ctx.font = '700 15px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('NOMOR REGISTRASI', 70, 188);
        drawBlurredText(ctx, 'H 4281 BGA', 70, 228, '800 34px "JetBrains Mono", monospace', '#0F172A', 8);

        // Vehicle & Owner Blurred Info
        const stnkRows = [
            ['NAMA PEMILIK', 'CONTOH PEMILIK KENDARAAN'],
            ['ALAMAT', 'JL. SETIABUDI BANYUMANIK'],
            ['MERK / TYPE', 'HONDA · SEPEDA MOTOR 150CC'],
            ['NO. RANGKA', 'MH1JM9110PK004821'],
            ['NO. MESIN', 'JM91E-1004821'],
            ['BERLAKU S/D', '08 DESEMBER 2030'],
        ];
        stnkRows.forEach(([lbl, val], idx) => {
            const y = 290 + idx * 50;
            ctx.fillStyle = '#134E4A';
            ctx.font = '700 18px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(lbl, 48, y);
            ctx.fillText(':', 240, y);
            drawBlurredText(ctx, val, 262, y, '700 20px "JetBrains Mono", monospace', '#0F172A', 7);
        });

        // Official Samsat Validation Stamp on right
        ctx.save();
        ctx.strokeStyle = 'rgba(15, 118, 110, 0.45)';
        ctx.lineWidth = 5;
        ctx.beginPath();
        ctx.arc(856, 360, 96, 0, Math.PI * 2);
        ctx.stroke();
        ctx.fillStyle = '#0F766E';
        ctx.font = '800 20px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('SAMSAT', 856, 352);
        ctx.font = '700 16px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('TERVALIDASI', 856, 380);
        ctx.restore();
    } else {
        // Authentic Indonesian Bank ATM / JKN-KIS Dual-Tone Chip Card
        const bg = ctx.createLinearGradient(0, 0, W, H);
        bg.addColorStop(0, '#062D23');
        bg.addColorStop(0.55, '#0F3D2E');
        bg.addColorStop(1, '#111827');
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, W, H);

        drawGuillocheWaves(ctx, W, H, 'rgba(16, 185, 129, 0.14)');

        // Top Brand Strip
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 30px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'left';
        ctx.fillText('ATM DEBIT · KARTU JKN', 56, 86);
        ctx.fillStyle = '#A7F3D0';
        ctx.font = '700 18px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('BANK NASIONAL & BPJS KESEHATAN', 56, 120);

        // EMV Gold Chip
        roundRectPath(ctx, 56, 182, 122, 92, 16);
        const chipGrad = ctx.createLinearGradient(56, 182, 178, 274);
        chipGrad.addColorStop(0, '#FDE68A');
        chipGrad.addColorStop(0.5, '#F59E0B');
        chipGrad.addColorStop(1, '#B45309');
        ctx.fillStyle = chipGrad;
        ctx.fill();
        ctx.strokeStyle = 'rgba(120, 53, 15, 0.55)';
        ctx.lineWidth = 2.5;
        ctx.strokeRect(86, 182, 62, 92);
        ctx.beginPath();
        ctx.moveTo(56, 228);
        ctx.lineTo(178, 228);
        ctx.stroke();

        // Blurred Card Number (last 4 digits visible)
        drawBlurredText(ctx, '5289  4102  8834', 56, 378, '700 42px "JetBrains Mono", monospace', '#FFFFFF', 10);
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '700 42px "JetBrains Mono", monospace';
        ctx.fillText('4821', 540, 378);

        // Blurred Cardholder Name + Valid Thru
        ctx.fillStyle = 'rgba(255,255,255,0.68)';
        ctx.font = '600 16px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('PEMEGANG KARTU', 56, 466);
        drawBlurredText(ctx, 'CONTOH NAMA NASABAH', 56, 512, '700 28px "Plus Jakarta Sans", sans-serif', '#FFFFFF', 8);

        ctx.fillStyle = 'rgba(255,255,255,0.68)';
        ctx.font = '600 16px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('VALID THRU', 690, 466);
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '700 26px "JetBrains Mono", monospace';
        ctx.fillText('12/29', 690, 512);

        // Contactless / GPN emblem badge
        roundRectPath(ctx, W - 166, 48, 114, 58, 12);
        ctx.fillStyle = 'rgba(255,255,255,0.14)';
        ctx.fill();
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('GPN', W - 109, 85);
    }

    // Subtle card edge rim
    ctx.strokeStyle = 'rgba(23, 25, 26, 0.16)';
    ctx.lineWidth = 6;
    roundRectPath(ctx, 3, 3, W - 6, H - 6, 34);
    ctx.stroke();
    ctx.restore();

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 4;
    return texture;
}

export class Wallet3DController {
    constructor(container, { onToggleCard, initialSelected = [] } = {}) {
        this.container = container;
        this.onToggleCard = onToggleCard;
        this.selected = new Set(initialSelected);
        this.recovered = new Set();
        this.cardMeshes = new Map();
        this.hoveredKey = null;
        this.destroyed = false;
        this.rafId = null;

        this.initScene();
        this.buildWallet();
        this.buildCards();
        this.bindEvents();
        this.syncStates(false);
        this.animate();
    }

    initScene() {
        const w = this.container.clientWidth || 560;
        const h = this.container.clientHeight || 340;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color('#FFFFFF');

        this.camera = new THREE.PerspectiveCamera(34, w / h, 0.1, 100);
        this.camera.position.set(0, 2.35, 6.4);
        this.camera.lookAt(0, 0.35, 0);

        this.renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.setSize(w, h);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;

        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Clean studio lighting (matches pure white GOV.UK canvas)
        const ambient = new THREE.AmbientLight(0xffffff, 1.35);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.4);
        keyLight.position.set(4, 7, 6);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 1024;
        keyLight.shadow.mapSize.height = 1024;
        this.scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xdbeafe, 0.65);
        rimLight.position.set(-5, 3, -4);
        this.scene.add(rimLight);

        // Soft shadow catcher floor
        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(14, 14),
            new THREE.ShadowMaterial({ opacity: 0.09 })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.position.y = -1.15;
        floor.receiveShadow = true;
        this.scene.add(floor);

        this.root = new THREE.Group();
        this.root.position.y = -0.18;
        this.scene.add(this.root);

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2(-99, -99);
    }

    buildWallet() {
        const leatherMat = new THREE.MeshStandardMaterial({
            color: 0x16191d,
            roughness: 0.72,
            metalness: 0.08,
        });

        const accentMat = new THREE.MeshStandardMaterial({
            color: 0x00703c,
            roughness: 0.45,
            metalness: 0.12,
        });

        // Back wall of wallet
        const backBody = new THREE.Mesh(new THREE.BoxGeometry(4.1, 1.85, 0.24), leatherMat);
        backBody.position.set(0, -0.15, -0.46);
        backBody.castShadow = true;
        backBody.receiveShadow = true;
        this.root.add(backBody);

        // Front pocket wall (slightly lower so cards peek out cleanly)
        const frontBody = new THREE.Mesh(new THREE.BoxGeometry(4.14, 1.42, 0.22), leatherMat);
        frontBody.position.set(0, -0.36, 0.44);
        frontBody.castShadow = true;
        frontBody.receiveShadow = true;
        this.root.add(frontBody);

        // Bottom base
        const bottom = new THREE.Mesh(new THREE.BoxGeometry(4.14, 0.18, 1.1), leatherMat);
        bottom.position.set(0, -1.0, 0);
        bottom.castShadow = true;
        this.root.add(bottom);

        // Side walls
        const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.5, 1.04), leatherMat);
        leftWall.position.set(-1.98, -0.32, 0);
        this.root.add(leftWall);

        const rightWall = leftWall.clone();
        rightWall.position.x = 1.98;
        this.root.add(rightWall);

        // GOV.UK Green emblem strip on front of wallet
        const strip = new THREE.Mesh(new THREE.BoxGeometry(0.92, 0.14, 0.04), accentMat);
        strip.position.set(1.25, -0.68, 0.56);
        this.root.add(strip);
    }

    buildCards() {
        const cardGeo = new THREE.BoxGeometry(1.52, 0.96, 0.05);
        const sideMat = new THREE.MeshStandardMaterial({ color: 0xe5e7eb, roughness: 0.5 });

        CARD_SPECS.forEach((spec) => {
            const frontTex = createCardTexture(spec);
            const faceMat = new THREE.MeshStandardMaterial({
                map: frontTex,
                roughness: 0.32,
                metalness: 0.06,
            });

            const materials = [sideMat, sideMat, sideMat, sideMat, faceMat, faceMat];
            const mesh = new THREE.Mesh(cardGeo, materials);
            mesh.position.set(spec.slotX, spec.slotY, spec.slotZ);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            mesh.userData = { cardKey: spec.key, spec };

            this.root.add(mesh);
            this.cardMeshes.set(spec.key, mesh);
        });
    }

    setSelectedCards(keys, animate = true) {
        this.selected = new Set(keys);
        this.syncStates(animate);
    }

    flyCardBack(cardKey) {
        this.recovered.add(cardKey);
        this.selected.delete(cardKey);
        const mesh = this.cardMeshes.get(cardKey);
        if (!mesh) return;
        const { spec } = mesh.userData;

        gsap.timeline()
            .to(mesh.position, { y: spec.slotY + 1.85, z: spec.slotZ + 0.55, duration: 0.35, ease: 'power2.out' })
            .to(mesh.rotation, { y: Math.PI * 2, x: 0, z: 0, duration: 0.55, ease: 'power2.inOut' }, '<')
            .to(mesh.position, { x: spec.slotX, y: spec.slotY, z: spec.slotZ, duration: 0.5, ease: 'back.out(1.4)' })
            .set(mesh.rotation, { y: 0 });
    }

    syncStates(animate = true) {
        this.cardMeshes.forEach((mesh, key) => {
            const { spec } = mesh.userData;
            const isOut = this.selected.has(key);
            const isHover = this.hoveredKey === key;

            const targetY = isOut ? spec.slotY + 1.28 : (isHover ? spec.slotY + 0.24 : spec.slotY);
            const targetZ = isOut ? spec.slotZ + 0.42 : (isHover ? spec.slotZ + 0.1 : spec.slotZ);
            const targetRotX = isOut ? -0.14 : 0;
            const targetRotZ = isOut ? (spec.slotX * -0.05) : 0;

            if (animate) {
                gsap.to(mesh.position, {
                    x: spec.slotX,
                    y: targetY,
                    z: targetZ,
                    duration: 0.52,
                    ease: 'back.out(1.55)',
                    overwrite: 'auto',
                });
                gsap.to(mesh.rotation, {
                    x: targetRotX,
                    z: targetRotZ,
                    duration: 0.45,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            } else {
                mesh.position.set(spec.slotX, targetY, targetZ);
                mesh.rotation.set(targetRotX, 0, targetRotZ);
            }
        });
    }

    bindEvents() {
        const dom = this.renderer.domElement;

        this.handlePointerMove = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            // Gentle parallax tilt of the whole wallet
            gsap.to(this.root.rotation, {
                y: this.pointer.x * 0.22,
                x: -this.pointer.y * 0.1,
                duration: 0.6,
                ease: 'power2.out',
                overwrite: 'auto',
            });

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(Array.from(this.cardMeshes.values()));
            const nextHover = hits.length > 0 ? hits[0].object.userData.cardKey : null;
            if (nextHover !== this.hoveredKey) {
                this.hoveredKey = nextHover;
                dom.style.cursor = nextHover ? 'pointer' : 'grab';
                this.syncStates(true);
            }
        };

        this.handlePointerLeave = () => {
            this.hoveredKey = null;
            dom.style.cursor = 'default';
            gsap.to(this.root.rotation, { x: 0, y: 0, duration: 0.7, ease: 'power2.out' });
            this.syncStates(true);
        };

        this.handleClick = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(Array.from(this.cardMeshes.values()));
            if (hits.length > 0) {
                const key = hits[0].object.userData.cardKey;
                this.onToggleCard?.(key);
            }
        };

        dom.addEventListener('pointermove', this.handlePointerMove);
        dom.addEventListener('pointerleave', this.handlePointerLeave);
        dom.addEventListener('click', this.handleClick);

        this.resizeObserver = new ResizeObserver(() => {
            if (this.destroyed) return;
            const w = this.container.clientWidth || 560;
            const h = this.container.clientHeight || 340;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });
        this.resizeObserver.observe(this.container);
    }

    animate() {
        if (this.destroyed) return;
        this.rafId = requestAnimationFrame(() => this.animate());
        const t = performance.now() * 0.0018;
        this.root.position.y = -0.18 + Math.sin(t) * 0.04;
        this.renderer.render(this.scene, this.camera);
    }

    destroy() {
        this.destroyed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);
        this.resizeObserver?.disconnect();
        const dom = this.renderer?.domElement;
        if (dom) {
            dom.removeEventListener('pointermove', this.handlePointerMove);
            dom.removeEventListener('pointerleave', this.handlePointerLeave);
            dom.removeEventListener('click', this.handleClick);
        }
        this.renderer?.dispose();
    }
}
