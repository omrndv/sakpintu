import * as THREE from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import gsap from 'gsap';

const CARD_SPECS = [
    {
        key: 'ktp',
        side: 'left',
        label: 'KTP-el',
        sub: 'REPUBLIK INDONESIA',
        number: '3374 0812 0598 0001',
        bgTop: '#0369A1',
        bgBottom: '#38BDF8',
        accent: '#E0F2FE',
        textColor: '#FFFFFF',
        slotX: -0.06,
        slotZ: 0.105,
        slotY: 0.22,
        outRotZ: 0.09,
        outLiftY: 0.44,
        outLiftZ: 0.0,
    },
    {
        key: 'sim',
        side: 'left',
        label: 'SIM C',
        sub: 'KORLANTAS POLRI',
        number: '9805-1208-000412',
        bgTop: '#B91C1C',
        bgBottom: '#F8FAFC',
        accent: '#FEE2E2',
        textColor: '#0B0C0C',
        slotX: 0.10,
        slotZ: 0.195,
        slotY: -0.05,
        outRotZ: -0.07,
        outLiftY: 0.36,
        outLiftZ: 0.0,
    },
    {
        key: 'stnk',
        side: 'right',
        label: 'STNK',
        sub: 'SAMSAT • PAJAK',
        number: 'H 4281 BGA',
        bgTop: '#0F766E',
        bgBottom: '#CCFBF1',
        accent: '#115E59',
        textColor: '#0B0C0C',
        slotX: -0.08,
        slotZ: 0.105,
        slotY: 0.22,
        outRotZ: -0.07,
        outLiftY: 0.44,
        outLiftZ: 0.0,
    },
    {
        key: 'atm',
        side: 'right',
        label: 'ATM / JKN',
        sub: 'BANK & BPJS',
        number: '•••• 4821',
        bgTop: '#0B0C0C',
        bgBottom: '#1F2937',
        accent: '#00703C',
        textColor: '#FFFFFF',
        slotX: 0.08,
        slotZ: 0.195,
        slotY: -0.05,
        outRotZ: 0.05,
        outLiftY: 0.36,
        outLiftZ: 0.0,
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

function createPebbledLeatherTextures() {
    const size = 512;

    // Color map (#282726 charcoal/espresso base with subtle grain variation)
    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const cCtx = colorCanvas.getContext('2d');
    cCtx.fillStyle = '#282726';
    cCtx.fillRect(0, 0, size, size);

    // Bump & roughness map
    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bCtx = bumpCanvas.getContext('2d');
    bCtx.fillStyle = '#6e6e6e';
    bCtx.fillRect(0, 0, size, size);

    const roughCanvas = document.createElement('canvas');
    roughCanvas.width = size;
    roughCanvas.height = size;
    const rCtx = roughCanvas.getContext('2d');
    rCtx.fillStyle = '#a0a0a0';
    rCtx.fillRect(0, 0, size, size);

    for (let i = 0; i < 4200; i++) {
        const x = Math.random() * size;
        const y = Math.random() * size;
        const r = 1.6 + Math.random() * 2.8;

        const cShade = 36 + Math.floor(Math.random() * 14);
        cCtx.fillStyle = `rgb(${cShade + 2},${cShade},${cShade - 1})`;
        cCtx.beginPath();
        cCtx.arc(x, y, r, 0, Math.PI * 2);
        cCtx.fill();

        const bShade = 135 + Math.floor(Math.random() * 85);
        bCtx.fillStyle = `rgb(${bShade},${bShade},${bShade})`;
        bCtx.beginPath();
        bCtx.arc(x, y, r, 0, Math.PI * 2);
        bCtx.fill();

        const rShade = 125 + Math.floor(Math.random() * 65);
        rCtx.fillStyle = `rgb(${rShade},${rShade},${rShade})`;
        rCtx.beginPath();
        rCtx.arc(x, y, r * 0.9, 0, Math.PI * 2);
        rCtx.fill();
    }

    const wrap = (canvas, isColor = false) => {
        const tex = new THREE.CanvasTexture(canvas);
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(3.5, 3.5);
        if (isColor) tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    };

    return {
        map: wrap(colorCanvas, true),
        bumpMap: wrap(bumpCanvas),
        roughnessMap: wrap(roughCanvas),
    };
}

function createRoundedRectShape(w, h, r) {
    const shape = new THREE.Shape();
    const x = -w / 2;
    const y = -h / 2;
    shape.moveTo(x + r, y);
    shape.lineTo(x + w - r, y);
    shape.quadraticCurveTo(x + w, y, x + w, y + r);
    shape.lineTo(x + w, y + h - r);
    shape.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    shape.lineTo(x + r, y + h);
    shape.quadraticCurveTo(x, y + h, x, y + h - r);
    shape.lineTo(x, y + r);
    shape.quadraticCurveTo(x, y, x + r, y);
    return shape;
}

function createRoundedPanel(w, h, depth, radius, material, bevel = 0.03) {
    const shape = createRoundedRectShape(w, h, radius);
    const geo = new THREE.ExtrudeGeometry(shape, {
        depth,
        bevelEnabled: true,
        bevelThickness: bevel,
        bevelSize: bevel,
        bevelSegments: 4,
    });
    geo.center();
    const mesh = new THREE.Mesh(geo, material);
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    return mesh;
}

function createDashedStitchLoop(w, h, radius, zOffset) {
    const shape = createRoundedRectShape(w, h, radius);
    const pts = shape.getPoints(56).map((p) => new THREE.Vector3(p.x, p.y, zOffset));
    pts.push(pts[0].clone());
    const geo = new THREE.BufferGeometry().setFromPoints(pts);
    const mat = new THREE.LineDashedMaterial({
        color: 0x8c6239,
        dashSize: 0.075,
        gapSize: 0.045,
    });
    const line = new THREE.Line(geo, mat);
    line.computeLineDistances();
    return line;
}

function createPocketLipStitch(w, yOffset, zOffset) {
    const pts = [new THREE.Vector3(-w / 2, yOffset, zOffset), new THREE.Vector3(w / 2, yOffset, zOffset)];
    const geo = new THREE.BufferGeometry().setFromPoints(pts);
    const mat = new THREE.LineDashedMaterial({
        color: 0x8c6239,
        dashSize: 0.065,
        gapSize: 0.04,
    });
    const line = new THREE.Line(geo, mat);
    line.computeLineDistances();
    return line;
}

export class Wallet3DController {
    constructor(container, { onToggleCard, onCardPositions, initialSelected = [] } = {}) {
        this.container = container;
        this.onToggleCard = onToggleCard;
        this.onCardPositions = onCardPositions;
        this.selected = new Set(initialSelected);
        this.recovered = new Set();
        this.cardMeshes = new Map();
        this.hoveredKey = null;
        this.destroyed = false;
        this.rafId = null;
        this.baseYaw = 0;
        this.isDragging = false;
        this.dragMoved = false;
        this.dragStartX = 0;
        this.dragStartYaw = 0;

        this.initScene();
        this.buildWallet();
        this.buildCards();
        this.bindEvents();
        this.syncStates(false);
        this.animate();
    }

    initScene() {
        const w = this.container.clientWidth || 560;
        const h = this.container.clientHeight || 460;

        this.scene = new THREE.Scene();

        // 3/4 slightly from upper-left camera angle with generous framing
        this.camera = new THREE.PerspectiveCamera(30, w / h, 0.1, 100);
        this.camera.position.set(-1.15, 2.25, w < 440 ? 12.2 : 10.2);
        this.camera.lookAt(0, 0.05, 0);

        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.setSize(w, h);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.05;

        const pmrem = new THREE.PMREMGenerator(this.renderer);
        this.envRT = pmrem.fromScene(new RoomEnvironment(), 0.04);
        this.scene.environment = this.envRT.texture;
        pmrem.dispose();

        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Warm studio lighting
        const ambient = new THREE.AmbientLight(0xfffaf0, 0.55);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xfff5e4, 1.75);
        keyLight.position.set(4.5, 8.0, 5.5);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 24;
        keyLight.shadow.camera.left = -4.5;
        keyLight.shadow.camera.right = 4.5;
        keyLight.shadow.camera.top = 4.5;
        keyLight.shadow.camera.bottom = -4.5;
        keyLight.shadow.bias = -0.0004;
        this.scene.add(keyLight);

        const fillLight = new THREE.DirectionalLight(0xfef3c7, 0.45);
        fillLight.position.set(-5, 3, -3);
        this.scene.add(fillLight);

        // Thin studio disc pedestal (#DDD3C2)
        const pedestalGroup = new THREE.Group();
        const pedestalHeight = 0.12;
        const pedestalY = -1.05;
        pedestalGroup.position.set(0, pedestalY, 0);

        const pedestalMat = new THREE.MeshStandardMaterial({
            color: 0xddd3c2,
            roughness: 0.78,
            metalness: 0.02,
        });
        const pedestalBody = new THREE.Mesh(new THREE.CylinderGeometry(2.35, 2.40, pedestalHeight, 64), pedestalMat);
        pedestalBody.receiveShadow = true;
        pedestalBody.castShadow = true;
        pedestalGroup.add(pedestalBody);

        const bevelHeight = 0.025;
        const pedestalBevel = new THREE.Mesh(
            new THREE.CylinderGeometry(2.30, 2.35, bevelHeight, 64),
            new THREE.MeshStandardMaterial({ color: 0xe6ddd0, roughness: 0.68 })
        );
        pedestalBevel.position.y = pedestalHeight / 2 + bevelHeight / 2;
        pedestalBevel.receiveShadow = true;
        pedestalGroup.add(pedestalBevel);
        this.scene.add(pedestalGroup);

        this.pedestalTopY = pedestalY + pedestalHeight / 2 + bevelHeight;

        // Soft contact shadow catcher right on top of pedestal
        const contactShadow = new THREE.Mesh(
            new THREE.CircleGeometry(2.28, 48),
            new THREE.ShadowMaterial({ opacity: 0.24 })
        );
        contactShadow.rotation.x = -Math.PI / 2;
        contactShadow.position.y = this.pedestalTopY + 0.001;
        contactShadow.receiveShadow = true;
        this.scene.add(contactShadow);

        // Soft shadow catcher floor below pedestal
        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(16, 16),
            new THREE.ShadowMaterial({ opacity: 0.10 })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.position.y = pedestalY - pedestalHeight / 2 - 0.01;
        floor.receiveShadow = true;
        this.scene.add(floor);

        this.root = new THREE.Group();
        this.scene.add(this.root);

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2(-99, -99);
    }

    buildWallet() {
        const { map, bumpMap, roughnessMap } = createPebbledLeatherTextures();
        const leatherMat = new THREE.MeshStandardMaterial({
            color: 0xffffff,
            map,
            bumpMap,
            bumpScale: 0.018,
            roughnessMap,
            roughness: 0.58,
            metalness: 0.08,
        });

        const innerLeatherMat = new THREE.MeshStandardMaterial({
            color: 0xd8d5d2,
            map,
            bumpMap,
            bumpScale: 0.014,
            roughnessMap,
            roughness: 0.64,
            metalness: 0.06,
        });

        // Larger bifold wings (2.30 x 1.78) so outer leather border & bottom stitching are clearly visible
        // Pockets occupy only ~55% of wallet height, tucked inside the leather frame
        this.leftWing = new THREE.Group();
        this.leftWing.position.set(-1.14, 0, 0.06);
        this.leftWing.rotation.y = 0.22;

        const leftBack = createRoundedPanel(2.30, 1.78, 0.09, 0.14, leatherMat, 0.032);
        this.leftWing.add(leftBack);
        this.leftWing.add(createDashedStitchLoop(2.16, 1.64, 0.10, 0.082));

        // 3 slim stepped pockets on left (~55% height, leaving clear bottom & top leather frame)
        const leftPocket1 = createRoundedPanel(1.94, 0.96, 0.035, 0.07, innerLeatherMat, 0.015);
        leftPocket1.position.set(0.02, -0.22, 0.155);
        this.leftWing.add(leftPocket1);
        this.leftWing.add(createPocketLipStitch(1.84, 0.25, 0.192));

        const leftPocket2 = createRoundedPanel(1.94, 0.68, 0.035, 0.06, leatherMat, 0.015);
        leftPocket2.position.set(0.02, -0.36, 0.245);
        this.leftWing.add(leftPocket2);
        this.leftWing.add(createPocketLipStitch(1.84, -0.03, 0.282));

        const leftPocket3 = createRoundedPanel(1.94, 0.40, 0.035, 0.05, innerLeatherMat, 0.015);
        leftPocket3.position.set(0.02, -0.50, 0.305);
        this.leftWing.add(leftPocket3);
        this.leftWing.add(createPocketLipStitch(1.84, -0.31, 0.342));

        this.root.add(this.leftWing);

        // Right bifold wing (2 slim pockets + clear leather frame)
        this.rightWing = new THREE.Group();
        this.rightWing.position.set(1.14, 0, 0.06);
        this.rightWing.rotation.y = -0.22;

        const rightBack = createRoundedPanel(2.30, 1.78, 0.09, 0.14, leatherMat, 0.032);
        this.rightWing.add(rightBack);
        this.rightWing.add(createDashedStitchLoop(2.16, 1.64, 0.10, 0.082));

        const rightPocket1 = createRoundedPanel(1.94, 0.96, 0.035, 0.07, innerLeatherMat, 0.015);
        rightPocket1.position.set(-0.02, -0.22, 0.155);
        this.rightWing.add(rightPocket1);
        this.rightWing.add(createPocketLipStitch(1.84, 0.25, 0.192));

        const rightPocket2 = createRoundedPanel(1.94, 0.62, 0.035, 0.06, leatherMat, 0.015);
        rightPocket2.position.set(-0.02, -0.39, 0.245);
        this.rightWing.add(rightPocket2);
        this.rightWing.add(createPocketLipStitch(1.84, -0.09, 0.282));

        this.root.add(this.rightWing);

        // Smooth curved center bifold spine
        const spine = new THREE.Mesh(new THREE.CylinderGeometry(0.125, 0.125, 1.76, 28), leatherMat);
        spine.position.set(0, 0, -0.18);
        spine.castShadow = true;
        spine.receiveShadow = true;
        this.root.add(spine);

        // Ground wallet bottom flush on top of pedestal (no sinking!)
        this.root.updateMatrixWorld(true);
        const walletBox = new THREE.Box3().setFromObject(this.root);
        this.baseRootY = this.pedestalTopY - walletBox.min.y + 0.005;
        this.root.position.y = this.baseRootY;
    }

    buildCards() {
        // Scaled ~1.18x (1.42 x 0.895, standard 1.586:1 ratio) to fit pocket width cleanly
        const cardGeo = new THREE.BoxGeometry(1.42, 0.895, 0.035);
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

            const parentWing = spec.side === 'left' ? this.leftWing : this.rightWing;
            parentWing.add(mesh);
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

            const targetY = isOut ? spec.slotY + (spec.outLiftY ?? 0.50) : (isHover ? spec.slotY + 0.14 : spec.slotY);
            const targetZ = isOut ? spec.slotZ + (spec.outLiftZ ?? 0.0) : spec.slotZ;
            const targetRotX = 0;
            const targetRotY = 0;
            const targetRotZ = isOut ? (spec.outRotZ ?? 0) : 0;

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
                    y: targetRotY,
                    z: targetRotZ,
                    duration: 0.45,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            } else {
                mesh.position.set(spec.slotX, targetY, targetZ);
                mesh.rotation.set(targetRotX, targetRotY, targetRotZ);
            }
        });
    }

    rotate360() {
        if (this.destroyed) return;
        this.baseYaw += Math.PI * 2;
        gsap.to(this.root.rotation, {
            y: this.baseYaw,
            duration: 1.35,
            ease: 'power2.inOut',
            overwrite: 'auto',
        });
    }

    resetView() {
        if (this.destroyed) return;
        this.baseYaw = 0;
        gsap.to(this.root.rotation, {
            x: 0,
            y: 0,
            z: 0,
            duration: 0.7,
            ease: 'power2.out',
            overwrite: 'auto',
        });
    }

    bindEvents() {
        const dom = this.renderer.domElement;

        this.handlePointerDown = (e) => {
            this.isDragging = true;
            this.dragMoved = false;
            this.dragStartX = e.clientX;
            this.dragStartYaw = this.root.rotation.y;
            dom.style.cursor = 'grabbing';
        };

        this.handlePointerMove = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            if (this.isDragging) {
                const dx = e.clientX - this.dragStartX;
                if (Math.abs(dx) > 4) this.dragMoved = true;
                this.baseYaw = this.dragStartYaw + dx * 0.01;
                this.root.rotation.y = this.baseYaw;
                return;
            }

            // Gentle parallax tilt of the whole wallet
            gsap.to(this.root.rotation, {
                y: this.baseYaw + this.pointer.x * 0.18,
                x: -this.pointer.y * 0.08,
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

        this.handlePointerUp = () => {
            this.isDragging = false;
            dom.style.cursor = this.hoveredKey ? 'pointer' : 'grab';
        };

        this.handlePointerLeave = () => {
            this.isDragging = false;
            this.hoveredKey = null;
            dom.style.cursor = 'default';
            gsap.to(this.root.rotation, { x: 0, y: this.baseYaw, duration: 0.7, ease: 'power2.out' });
            this.syncStates(true);
        };

        this.handleClick = (e) => {
            if (this.dragMoved) return;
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

        dom.addEventListener('pointerdown', this.handlePointerDown);
        dom.addEventListener('pointermove', this.handlePointerMove);
        window.addEventListener('pointerup', this.handlePointerUp);
        dom.addEventListener('pointerleave', this.handlePointerLeave);
        dom.addEventListener('click', this.handleClick);

        this.resizeObserver = new ResizeObserver(() => {
            if (this.destroyed) return;
            const w = this.container.clientWidth || 560;
            const h = this.container.clientHeight || 460;
            this.camera.aspect = w / h;
            this.camera.position.z = w < 440 ? 12.2 : 10.2;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });
        this.resizeObserver.observe(this.container);
    }

    emitCardPositions() {
        if (!this.onCardPositions) return;
        const w = this.container.clientWidth || 560;
        const h = this.container.clientHeight || 460;
        const positions = {};
        const vec = new THREE.Vector3();

        this.cardMeshes.forEach((mesh, key) => {
            // Project top-right corner of each scaled card (1.42 x 0.895)
            vec.set(0.54, 0.34, 0.03);
            mesh.localToWorld(vec);
            vec.project(this.camera);
            positions[key] = {
                x: Math.round(((vec.x + 1) / 2) * w),
                y: Math.round(((-vec.y + 1) / 2) * h),
                visible: vec.z < 1,
            };
        });
        this.onCardPositions(positions);
    }

    animate() {
        if (this.destroyed) return;
        this.rafId = requestAnimationFrame(() => this.animate());
        // Keep wallet firmly grounded on top of pedestal (no sinking)
        this.root.position.y = this.baseRootY;
        this.renderer.render(this.scene, this.camera);
        this.emitCardPositions();
    }

    destroy() {
        this.destroyed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);
        this.resizeObserver?.disconnect();
        const dom = this.renderer?.domElement;
        if (dom) {
            dom.removeEventListener('pointerdown', this.handlePointerDown);
            dom.removeEventListener('pointermove', this.handlePointerMove);
            dom.removeEventListener('pointerleave', this.handlePointerLeave);
            dom.removeEventListener('click', this.handleClick);
        }
        window.removeEventListener('pointerup', this.handlePointerUp);
        this.envRT?.dispose();
        this.renderer?.dispose();
    }
}
