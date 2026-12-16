/**
 * SAKPINTU UI Action & Route Registry
 * Maps every route, interactive element (`data-ai-guide`), and curated multi-step guided workflows
 * for Saka — Live Voice AI Co-Pilot & Agentic Guided Navigation.
 */

export const SAKPINTU_ROUTES = [
    {
        path: '/',
        name: 'Beranda SAKPINTU',
        purpose: 'Halaman utama untuk mencari layanan publik, mengakses pintasan cepat, dan melihat direktori layanan resmi.',
    },
    {
        path: '/dompet-ajaib',
        name: 'Dompet Ajaib 3D',
        purpose: 'Simulasi interaktif kasus dompet hilang (KTP-el, SIM C, STNK, ATM/JKN), urutan ketergantungan dokumen, peta 3D, dan mode satu jempol.',
    },
    {
        path: '/diagnosa',
        name: 'Diagnosa Syarat & Lembar Siap ke Loket',
        purpose: 'Analisis keluhan warga menjadi urutan tahap lintas-instansi, checklist syarat berkas, tarif resmi PNBP, dan cetak Lembar Siap ke Loket A4.',
    },
    {
        path: '/peta',
        name: 'Peta Instansi & Radar Pungli 4 Warna',
        purpose: 'Peta interaktif lokasi instansi publik (MPP, Disdukcapil, Satpas, Imigrasi, Polsek, Samsat), filter radar 4 warna, pilihan moda Motor/Mobil/Jalan Kaki, dan navigasi live GPS.',
    },
    {
        path: '/inspektor-berkas',
        name: 'Cek & Kompres Foto Berkas On-Device',
        purpose: 'Memeriksa ketajaman, pencahayaan, dan mengompres foto dokumen ≤200KB/500KB 100% lokal di perangkat warga tanpa unggah ke server.',
    },
    {
        path: '/studio-surat',
        name: 'Studio Surat Resmi A4',
        purpose: 'Membuat dan mencetak surat pernyataan resmi gratis (Surat Kehilangan, Kuasa, Domisili, Perubahan Data) format A4 siap tanda tangan.',
    },
    {
        path: '/radar-transparansi',
        name: 'Radar Anti-Pungli & Kalkulator Tarif',
        purpose: 'Menghitung selisih pungli dibanding tarif resmi UU/PP, melihat skor kebersihan instansi, dan mengirim laporan transparansi.',
    },
    {
        path: '/edukasi',
        name: 'Pusat Edukasi Warga',
        purpose: 'Belajar prosedur layanan publik lintas instansi, hak warga, keamanan digital, checklist kesiapan, serta simulasi Civic Quest tanpa login.',
    },
    {
        path: '/paket-keluarga/demo-lansia-mpp',
        name: 'Titip Urus & Saka Bahasa Ibu',
        purpose: 'Tautan tanpa login dengan huruf besar kontras tinggi, suara Saka dalam Bahasa Jawa/Sunda/Indonesia, dan kartu Tunjukkan ke Petugas untuk orang tua.',
    },
    {
        path: '/portal-warga',
        name: 'Dashboard Portal Warga',
        purpose: 'Pusat kontrol warga login untuk melacak tiket laporan pungli, mengakses 6 layanan cepat, dan membuat laporan resmi baru.',
    },
    {
        path: '/masuk',
        name: 'Masuk / Daftar Portal Warga',
        purpose: 'Halaman login 1-klik peran demo (Warga, CS, Polisi, Pemda, Admin) atau masuk/daftar akun warga menggunakan email.',
    },
];

export const SAKPINTU_TARGETS = [
    // Global Navbar
    { id: 'nav-dompet', path: '/', label: 'Menu Dompet Ajaib', desc: 'Membuka simulasi Dompet Ajaib 3D untuk kasus dompet hilang.' },
    { id: 'nav-diagnosa', path: '/', label: 'Menu Diagnosa', desc: 'Membuka halaman diagnosa syarat berkas & urutan instansi.' },
    { id: 'nav-peta', path: '/', label: 'Menu Peta', desc: 'Membuka peta instansi & radar pungli 4 warna.' },
    { id: 'nav-berkas', path: '/', label: 'Menu Cek Berkas', desc: 'Membuka inspektor & kompresor foto berkas lokal.' },
    { id: 'nav-surat', path: '/', label: 'Menu Surat A4', desc: 'Membuka pembuat surat pernyataan resmi A4.' },
    { id: 'nav-radar', path: '/', label: 'Menu Radar Pungli', desc: 'Membuka kalkulator selisih pungli & laporan warga.' },
    { id: 'nav-auth', path: '/', label: 'Tombol Masuk / Akun', desc: 'Masuk ke Portal Warga atau membuka menu akun aktif.' },

    // Home (/)
    { id: 'home-search-input', path: '/', label: 'Kolom Cari Urusan', desc: 'Ketik urusan Anda seperti KTP hilang, bikin SIM, atau Paspor.' },
    { id: 'home-search-submit', path: '/', label: 'Tombol Diagnosa', desc: 'Mulai menganalisis syarat & urutan instansi berdasarkan ketikan Anda.' },
    { id: 'home-btn-dompet', path: '/', label: 'Tombol Dompet Ajaib 3D', desc: 'Langsung buka pengalaman interaktif dompet hilang.' },
    { id: 'home-card-peta', path: '/', label: 'Kartu Peta Instansi', desc: 'Pintasan ke peta lokasi instansi & radar pungli 4 warna.' },
    { id: 'home-card-berkas', path: '/', label: 'Kartu Cek Berkas', desc: 'Pintasan ke alat cek blur & kompres foto ≤200KB.' },
    { id: 'home-card-surat', path: '/', label: 'Kartu Surat A4', desc: 'Pintasan ke pembuat surat pernyataan resmi gratis.' },
    { id: 'home-card-radar', path: '/', label: 'Kartu Radar Pungli', desc: 'Pintasan ke kalkulator cek pungli & skor instansi.' },

    // Dompet Ajaib (/dompet-ajaib)
    { id: 'dompet-city-select', path: '/dompet-ajaib', label: 'Pilih Kota', desc: 'Pilih kota domisili untuk menyusun rute instansi lokal.' },
    { id: 'dompet-mode-toggle', path: '/dompet-ajaib', label: 'Ganti Mode 2D/3D', desc: 'Beralih antara Mode 2D Ringan dan Mode 3D Sinematik.' },
    { id: 'dompet-card-stage', path: '/dompet-ajaib', label: 'Pilih Kartu Hilang', desc: 'Ketuk kartu KTP-el, SIM C, STNK, atau ATM/JKN yang hilang.' },
    { id: 'dompet-launch-map', path: '/dompet-ajaib', label: 'Putar Masa Depan & Peta 3D', desc: 'Jalankan pratinjau perjalanan 20 detik menuju semua loket.' },

    // Diagnosa (/diagnosa)
    { id: 'diagnose-search-input', path: '/diagnosa', label: 'Kolom Keluhan Diagnosa', desc: 'Ketik keluhan layanan publik secara bebas.' },
    { id: 'diagnose-search-submit', path: '/diagnosa', label: 'Tombol Cari Syarat', desc: 'Tampilkan urutan instansi, syarat berkas, dan tarif resmi.' },
    { id: 'diagnose-quick-chips', path: '/diagnosa', label: 'Chip Kasus Cepat', desc: 'Pilih langsung skenario umum seperti Dompet hilang atau Buat SIM.' },
    { id: 'diagnose-verified-list', path: '/diagnosa', label: 'Daftar Layanan Terverifikasi', desc: 'Pilih satu layanan resmi untuk langsung melihat syaratnya.' },

    // Peta (/peta)
    { id: 'peta-search-input', path: '/peta', label: 'Kolom Cari Peta', desc: 'Cari tujuan layanan (misal: buat SIM, paspor, dompet hilang) atau nama kantor.' },
    { id: 'peta-search-submit', path: '/peta', label: 'Tombol Cari Peta', desc: 'Menampilkan rute berantai dan lokasi instansi terdekat.' },
    { id: 'peta-gps-button', path: '/peta', label: 'Tombol GPS Saya', desc: 'Deteksi posisi Anda saat ini untuk jarak & rute akurat.' },
    { id: 'peta-layer-button', path: '/peta', label: 'Ganti Mode Peta', desc: 'Pilih tampilan peta Default, Satelit, atau 3D.' },
    { id: 'peta-lapor-button', path: '/peta', label: 'Tombol Lapor Pungli', desc: 'Buka formulir pelaporan pungli resmi.' },
    { id: 'peta-live-alerts', path: '/peta', label: 'Peringatan Lapangan Live', desc: 'Daftar loket yang dilaporkan warga sedang blanko habis, server eror, atau ada calo, lengkap dengan saran alihkan ke kantor lain.' },
    { id: 'peta-denyut-card', path: '/peta', label: 'Denyut Loket Live', desc: 'Kondisi loket terpilih: perkiraan antre, stok blanko, waktu emas berangkat, dan tombol kirim denyut 1 ketuk.' },
    { id: 'diagnose-family-packet', path: '/diagnosa', label: 'Titip Urus untuk Keluarga', desc: 'Buat tautan tanpa login berisi panduan besar dan suara Saka berbahasa Jawa, Sunda, atau Indonesia untuk orang tua.' },
    { id: 'family-voice-card', path: '/paket-keluarga/demo-lansia-mpp', label: 'Kartu Suara Saka Bahasa Ibu', desc: 'Mendengarkan panduan loket dengan Bahasa Jawa Krama, Sunda Halus, atau Indonesia.' },
    { id: 'family-show-card', path: '/paket-keluarga/demo-lansia-mpp', label: 'Tunjukkan ke Petugas Loket', desc: 'Membuka layar huruf besar berisi tujuan permohonan, tarif resmi, dan dasar hukum.' },

    // Inspektor Berkas (/inspektor-berkas)
    { id: 'inspector-upload-btn', path: '/inspektor-berkas', label: 'Pilih Foto Berkas', desc: 'Unggah atau foto KTP/KK/pasfoto untuk diperiksa & dikompres lokal.' },
    { id: 'inspector-sample-good', path: '/inspektor-berkas', label: 'Tombol Sampel Tajam', desc: 'Coba simulasi inspeksi kualitas foto berkas secara instan.' },
    { id: 'inspector-presets', path: '/inspektor-berkas', label: 'Target Standar Portal', desc: 'Pilih batas ukuran portal: M-Paspor ≤200KB, OSS/SKCK ≤500KB, atau Arsip A4.' },

    // Studio Surat (/studio-surat)
    { id: 'studio-template-picker', path: '/studio-surat', label: 'Pilih Jenis Surat', desc: 'Pilih template Surat Kehilangan, Kuasa, Domisili, atau Perubahan Data.' },
    { id: 'studio-fill-example', path: '/studio-surat', label: 'Isi Contoh Otomatis', desc: 'Isi cepat contoh data surat untuk melihat pratinjau A4.' },
    { id: 'studio-print-btn', path: '/studio-surat', label: 'Cetak / Simpan PDF A4', desc: 'Cetak atau simpan surat pernyataan resmi ke PDF A4.' },

    // Radar Transparansi (/radar-transparansi)
    { id: 'radar-tabs', path: '/radar-transparansi', label: 'Tab Radar Anti-Pungli', desc: 'Pindah antara Kalkulator Cek Pungli, Skor Instansi, dan Kirim Laporan.' },
    { id: 'radar-calculator-form', path: '/radar-transparansi', label: 'Kalkulator Cek Pungli', desc: 'Masukkan tarif yang diminta petugas untuk cek apakah sesuai aturan resmi.' },

    // Portal Warga (/portal-warga)
    { id: 'portal-lapor-btn', path: '/portal-warga', label: 'Tombol Laporkan Pungli', desc: 'Kirim aduan pungli resmi disertai bukti foto & tiket pelacakan.' },
    { id: 'portal-pantau-tiket', path: '/portal-warga', label: 'Tombol Pantau Tiket', desc: 'Lacak progres 5 tahap tindak lanjut laporan Anda.' },
    { id: 'portal-services-grid', path: '/portal-warga', label: 'Layanan Siap Pakai', desc: 'Akses 6 fitur utama Sakpintu langsung dari Dashboard Warga.' },

    // Auth (/masuk)
    { id: 'auth-email-form', path: '/masuk', label: 'Form Masuk Akun', desc: 'Form email dan kata sandi untuk masuk ke Portal Warga atau Admin.' },
    { id: 'auth-email-form', path: '/masuk', label: 'Form Login Email', desc: 'Masuk atau daftar akun warga menggunakan email dan kata sandi.' },
];

export const SAKPINTU_WORKFLOWS = {
    dompet_hilang: {
        workflowName: 'Panduan Urus Dompet Hilang',
        steps: [
            {
                path: '/dompet-ajaib',
                targetId: 'dompet-card-stage',
                title: 'Pilih Kartu yang Hilang',
                instruction: 'Ketuk kartu KTP-el, SIM C, atau STNK yang hilang di sini agar urutan instansi tersusun otomatis.',
                badgeText: 'Tahap 1',
            },
            {
                path: '/dompet-ajaib',
                targetId: 'dompet-launch-map',
                title: 'Lihat Simulasi Peta 3D',
                instruction: 'Klik tombol ini untuk memutar pratinjau rute 20 detik ke Polsek, Disdukcapil, Satpas, dan Samsat.',
                badgeText: 'Tahap 2',
            },
        ],
    },
    cek_berkas: {
        workflowName: 'Panduan Cek & Kompres Foto Berkas',
        steps: [
            {
                path: '/inspektor-berkas',
                targetId: 'inspector-presets',
                title: 'Pilih Standar Portal',
                instruction: 'Pilih dulu portal tujuan Anda, misalnya M-Paspor untuk batas maksimal 200 KB.',
                badgeText: 'Tahap 1',
            },
            {
                path: '/inspektor-berkas',
                targetId: 'inspector-upload-btn',
                title: 'Pilih atau Foto Berkas',
                instruction: 'Klik tombol ini untuk memilih foto berkas dari HP atau laptop Anda. Semua proses 100% lokal di perangkat.',
                badgeText: 'Tahap 2',
            },
        ],
    },
    cari_peta: {
        workflowName: 'Panduan Cari Instansi & Rute Aman',
        steps: [
            {
                path: '/peta',
                targetId: 'peta-search-input',
                title: 'Ketik Tujuan Layanan',
                instruction: 'Ketik urusan Anda di sini, misalnya buat SIM atau paspor, lalu tekan Cari.',
                badgeText: 'Tahap 1',
            },
            {
                path: '/peta',
                targetId: 'peta-layer-button',
                title: 'Coba Mode Satelit atau 3D',
                instruction: 'Anda juga bisa mengganti tampilan peta ke mode Satelit atau 3D lewat tombol ini.',
                badgeText: 'Tahap 2',
            },
        ],
    },
    lapor_pungli: {
        workflowName: 'Panduan Cek & Lapor Pungli',
        steps: [
            {
                path: '/radar-transparansi',
                targetId: 'radar-calculator-form',
                title: 'Hitung Selisih Pungli',
                instruction: 'Pilih layanan dan masukkan nominal yang diminta petugas untuk langsung mengecek tarif resminya.',
                badgeText: 'Tahap 1',
            },
            {
                path: '/portal-warga',
                targetId: 'portal-lapor-btn',
                title: 'Kirim Aduan Resmi',
                instruction: 'Kalau memang ada pungli, klik Laporkan Pungli di sini untuk membuat tiket pelacakan resmi.',
                badgeText: 'Tahap 2',
            },
        ],
    },
};

export function findTargetMeta(targetId) {
    return SAKPINTU_TARGETS.find((t) => t.id === targetId) || null;
}

export function buildRegistryPayload() {
    return {
        routes: SAKPINTU_ROUTES,
        targets: SAKPINTU_TARGETS,
    };
}
