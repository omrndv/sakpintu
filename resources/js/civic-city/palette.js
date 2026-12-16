import * as THREE from 'three';

export const CIVIC_COLORS = {
    deepForest: 0x073d30,
    emerald: 0x087f5b,
    jade: 0x35b88a,
    softMint: 0xe5f5ed,
    warmIvory: 0xfaf9f5,
    limestone: 0xeeeae0,
    limestoneDark: 0xdad5c8,
    gold: 0xd6a44a,
    goldBright: 0xf2cb78,
    ink: 0x142b24,
    asphalt: 0x3b4844,
    sidewalk: 0xe6e3d8,
    parkGrass: 0x8cc9a8,
    treeDark: 0x1e6f52,
    treeMid: 0x2f8f6b,
    treeLight: 0x52b68c,
    windowWarm: 0xfff3d6,
    glassTint: 0x7bcbb0,
    polsekAccent: 0x264b6e,
    satpasAccent: 0xb95f24,
    imigrasiAccent: 0x1d5b86,
    samsatAccent: 0x0f766e,
};

export const INSTITUTIONS = {
    gerbang: {
        key: 'gerbang',
        short: 'Gerbang SAKPINTU',
        fullName: 'Gerbang SAKPINTU - Pintu Masuk Layanan',
        category: 'Pusat Navigasi Warga',
        pos: [0, 0, 2.35],
        fee: 'Rp 0 (Gratis)',
        sla: 'Mulai dalam 10 detik',
        legal: 'Akses informasi terbuka tanpa login',
        summary: 'Titik awal perjalanan warga: pilih kebutuhan Anda untuk melihat urutan instansi, syarat berkas, dan tarif resmi.',
        routeUrl: '/diagnosa',
        ctaLabel: 'Mulai Cek Syarat',
        radarColor: '#087F5B',
    },
    polsek: {
        key: 'polsek',
        short: 'Polsek',
        fullName: 'SPKT Polsek / Polres',
        category: 'STPLK & SKCK',
        pos: [-2.85, 0, 0.75],
        fee: 'STPLK Rp 0 · SKCK Rp 30.000',
        sla: '15–30 Menit',
        legal: 'Perpol No. 7/2022 & PP No. 76/2020',
        summary: 'Tahap pertama wajib untuk kasus dokumen hilang (STPLK gratis Rp 0) serta penerbitan SKCK resmi.',
        routeUrl: '/diagnosa?layanan=surat-kehilangan-polisi',
        ctaLabel: 'Lihat Syarat STPLK & SKCK',
        radarColor: '#C81E1E',
    },
    dukcapil: {
        key: 'dukcapil',
        short: 'Dukcapil',
        fullName: 'Disdukcapil (Kependudukan)',
        category: 'e-KTP, KK & Pindah Domisili',
        pos: [-1.45, 0, -1.95],
        fee: 'Rp 0 (Gratis Wajib)',
        sla: '1 Hari Kerja',
        legal: 'UU No. 24/2013 Pasal 79A & Perpres 96/2018',
        summary: 'Pencetakan ulang e-KTP hilang/rusak, pembaruan KK, dan SKPWNI tanpa pengantar RT/RW serta 100% gratis.',
        routeUrl: '/diagnosa?layanan=ktp-hilang',
        ctaLabel: 'Cek Syarat Dukcapil',
        radarColor: '#087F5B',
    },
    mpp: {
        key: 'mpp',
        short: 'MPP Terpadu',
        fullName: 'Mal Pelayanan Publik (MPP)',
        category: 'Layanan Terpadu & NIB UMKM',
        pos: [0.35, 0, -0.35],
        fee: 'Rp 0 (Adminduk & OSS)',
        sla: '15–45 Menit',
        legal: 'PermenPANRB & PP No. 5/2021 (OSS)',
        summary: 'Pusat pelayanan terpadu satu gedung dengan antrean digital tertib untuk Adminduk, NIB UMKM, dan gerai instansi.',
        routeUrl: '/diagnosa?layanan=nib-umkm',
        ctaLabel: 'Cek Layanan MPP & NIB',
        radarColor: '#087F5B',
    },
    satpas: {
        key: 'satpas',
        short: 'Satpas SIM',
        fullName: 'Satpas Korlantas Polri',
        category: 'SIM Baru & Perpanjangan',
        pos: [2.75, 0, -1.55],
        fee: 'Perpanjang Rp 75.000 · Baru Rp 100.000',
        sla: '30–60 Menit',
        legal: 'PP No. 76 Tahun 2020 (PNBP via BRI VA)',
        summary: 'Pengurusan perpanjangan maupun penerbitan SIM C/A dengan tarif PNBP transparan melalui loket bank resmi.',
        routeUrl: '/diagnosa?layanan=sim-perpanjang',
        ctaLabel: 'Lihat Tarif & Alur SIM',
        radarColor: '#B4690E',
    },
    samsat: {
        key: 'samsat',
        short: 'Samsat',
        fullName: 'Kantor Samsat Kendaraan',
        category: 'STNK Hilang & Pajak',
        pos: [2.85, 0, 1.15],
        fee: 'Duplikat STNK Motor Rp 100.000',
        sla: '1–2 Jam',
        legal: 'PP No. 76 Tahun 2020 (PNBP Polri)',
        summary: 'Penggantian STNK hilang setelah membawa STPLK Polsek, KTP-el aktif, BPKB, dan cek fisik kendaraan.',
        routeUrl: '/diagnosa?layanan=stnk-hilang',
        ctaLabel: 'Cek Syarat STNK',
        radarColor: '#087F5B',
    },
    imigrasi: {
        key: 'imigrasi',
        short: 'Imigrasi',
        fullName: 'Kantor Imigrasi (Paspor)',
        category: 'Paspor Biasa & E-Paspor',
        pos: [-2.75, 0, -1.45],
        fee: 'Biasa Rp 350.000 · E-Paspor Rp 650.000',
        sla: '3–4 Hari Kerja',
        legal: 'PP No. 28 Tahun 2019 (Daftar M-Paspor)',
        summary: 'Permohonan paspor baru atau penggantian lewat M-Paspor dengan verifikasi foto berkas ≤200KB sebelum berangkat.',
        routeUrl: '/diagnosa?layanan=paspor-baru',
        ctaLabel: 'Cek Syarat Paspor',
        radarColor: '#087F5B',
    },
};

export const HERO_JOURNEYS = {
    dompet: {
        key: 'dompet',
        label: 'Dompet & KTP Hilang',
        badge: '4 Instansi Berurutan',
        stops: ['gerbang', 'polsek', 'dukcapil', 'satpas', 'samsat'],
        summary: 'Mulai dari STPLK Polsek (Rp 0) → cetak e-KTP di Dukcapil (Rp 0) → ganti SIM di Satpas → duplikat STNK di Samsat.',
        actionUrl: '/dompet-ajaib',
        actionLabel: 'Buka Dompet Ajaib 3D',
    },
    paspor: {
        key: 'paspor',
        label: 'Paspor & SKCK',
        badge: '2–3 Tahap Siap Loket',
        stops: ['gerbang', 'dukcapil', 'polsek', 'imigrasi'],
        summary: 'Pastikan data KK/KTP sinkron di Dukcapil, urus SKCK di Polsek bila perlu, lalu wawancara di Kantor Imigrasi.',
        actionUrl: '/diagnosa?q=Paspor+baru+dan+SKCK',
        actionLabel: 'Lihat Rencana Paspor',
    },
    sim: {
        key: 'sim',
        label: 'Perpanjang SIM',
        badge: 'Tarif Resmi PP 76/2020',
        stops: ['gerbang', 'mpp', 'satpas'],
        summary: 'Cek kesiapan KTP & surat kesehatan, pilih gerai MPP atau Satpas dengan skor bebas pungli tertinggi.',
        actionUrl: '/diagnosa?layanan=sim-perpanjang',
        actionLabel: 'Cek Syarat SIM',
    },
    umkm: {
        key: 'umkm',
        label: 'NIB UMKM Gratis',
        badge: '1 Pintu · Rp 0',
        stops: ['gerbang', 'dukcapil', 'mpp'],
        summary: 'Siapkan NIK aktif lalu daftar NIB OSS mandiri atau dibantu petugas gratis di Mal Pelayanan Publik (MPP).',
        actionUrl: '/diagnosa?layanan=nib-umkm',
        actionLabel: 'Panduan NIB UMKM',
    },
};

export function createSharedMaterials() {
    return {
        ivory: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.warmIvory,
            roughness: 0.72,
            metalness: 0.03,
        }),
        limestone: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.limestone,
            roughness: 0.82,
            metalness: 0.02,
        }),
        limestoneDark: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.limestoneDark,
            roughness: 0.86,
            metalness: 0.02,
        }),
        forest: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.deepForest,
            roughness: 0.56,
            metalness: 0.08,
        }),
        emerald: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.emerald,
            roughness: 0.44,
            metalness: 0.1,
        }),
        jade: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.jade,
            roughness: 0.42,
            metalness: 0.08,
        }),
        gold: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.gold,
            roughness: 0.34,
            metalness: 0.52,
        }),
        glass: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.glassTint,
            roughness: 0.16,
            metalness: 0.25,
            transparent: true,
            opacity: 0.78,
        }),
        windowGlow: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.windowWarm,
            emissive: 0xffe2a8,
            emissiveIntensity: 0.32,
            roughness: 0.3,
        }),
        asphalt: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.asphalt,
            roughness: 0.92,
            metalness: 0.02,
        }),
        sidewalk: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.sidewalk,
            roughness: 0.88,
            metalness: 0.02,
        }),
        grass: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.parkGrass,
            roughness: 0.9,
            metalness: 0.0,
        }),
        polsek: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.polsekAccent,
            roughness: 0.52,
            metalness: 0.12,
        }),
        satpas: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.satpasAccent,
            roughness: 0.54,
            metalness: 0.08,
        }),
        imigrasi: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.imigrasiAccent,
            roughness: 0.48,
            metalness: 0.14,
        }),
        samsat: new THREE.MeshStandardMaterial({
            color: CIVIC_COLORS.samsatAccent,
            roughness: 0.48,
            metalness: 0.12,
        }),
    };
}

export function detectRenderProfile() {
    if (typeof window === 'undefined') return 'lightweight';
    const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
    const comfort = document.documentElement.classList.contains('mode-nyaman');
    if (reduced || comfort) return 'lightweight';

    try {
        const canvas = document.createElement('canvas');
        const gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
        if (!gl) return 'lightweight';
    } catch {
        return 'lightweight';
    }

    const cores = navigator.hardwareConcurrency || 4;
    const mem = navigator.deviceMemory || 4;
    const isNarrow = window.innerWidth < 768;

    if (cores <= 2 || mem <= 2) return 'lightweight';
    if (isNarrow || cores <= 4 || mem <= 4) return 'balanced';
    return 'high';
}
