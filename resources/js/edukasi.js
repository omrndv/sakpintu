/**
 * SAKPINTU Pusat Edukasi Warga - Alpine Components & Scoped Motion
 * Namespace storage: sakpintu:education:v1 (synthetic learning progress only; zero PII).
 */

const STORAGE_KEY = 'sakpintu:education:v1';

function readEduStorage() {
    try {
        const raw = window.localStorage?.getItem(STORAGE_KEY);
        if (!raw) {
            return { studied: [], saved: [], checklist: [], completedScenarios: [] };
        }
        const parsed = JSON.parse(raw);
        return {
            studied: Array.isArray(parsed?.studied) ? parsed.studied.filter((v) => typeof v === 'string') : [],
            saved: Array.isArray(parsed?.saved) ? parsed.saved.filter((v) => typeof v === 'string') : [],
            checklist: Array.isArray(parsed?.checklist) ? parsed.checklist.filter((v) => typeof v === 'string') : [],
            completedScenarios: Array.isArray(parsed?.completedScenarios)
                ? parsed.completedScenarios.filter((v) => typeof v === 'string')
                : [],
        };
    } catch (_) {
        return { studied: [], saved: [], checklist: [], completedScenarios: [] };
    }
}

function writeEduStorage(payload) {
    try {
        window.localStorage?.setItem(STORAGE_KEY, JSON.stringify({
            studied: payload.studied || [],
            saved: payload.saved || [],
            checklist: payload.checklist || [],
            completedScenarios: payload.completedScenarios || [],
        }));
    } catch (_) {
        // Graceful no-op when storage is disabled or quota exceeded
    }
}

function initEducationHeroStage() {
    const stage = document.getElementById('bookStage');
    const dropZone = document.getElementById('bookDropZone');
    const parallaxEl = document.getElementById('bookParallax');

    if (!stage || stage.dataset.eduHeroBound === '1') return;
    stage.dataset.eduHeroBound = '1';

    const bounceBook = () => {
        if (!dropZone) return;
        dropZone.classList.remove('is-bouncing');
        void dropZone.offsetWidth;
        dropZone.classList.add('is-bouncing');
        window.setTimeout(() => dropZone.classList.remove('is-bouncing'), 340);
    };

    dropZone?.addEventListener('click', bounceBook);

    // Smooth requestAnimationFrame 3D Spring Parallax
    if (parallaxEl) {
        let targetRX = 0;
        let targetRY = 0;
        let currentRX = 0;
        let currentRY = 0;

        stage.addEventListener('mousemove', (e) => {
            if (document.documentElement.classList.contains('mode-nyaman')) {
                return;
            }
            const rect = stage.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            targetRY = x * 16;
            targetRX = -y * 12;
        });

        stage.addEventListener('mouseleave', () => {
            targetRX = 0;
            targetRY = 0;
        });

        const animateParallax = () => {
            currentRX += (targetRX - currentRX) * 0.09;
            currentRY += (targetRY - currentRY) * 0.09;
            if (Math.abs(currentRX) > 0.01 || Math.abs(currentRY) > 0.01) {
                parallaxEl.style.transform = `rotateX(${currentRX.toFixed(2)}deg) rotateY(${currentRY.toFixed(2)}deg)`;
            } else {
                parallaxEl.style.transform = 'rotateX(0deg) rotateY(0deg)';
            }
            window.requestAnimationFrame(animateParallax);
        };
        window.requestAnimationFrame(animateParallax);
    }
}

const LEARNING_PATH_SCENARIOS = [
    {
        id: 'umum',
        label: 'Alur Umum',
        icon: 'compass',
        steps: [
            {
                shortTitle: 'Kenali kebutuhan layanan',
                title: 'Kenali kebutuhan layanan Anda sejak awal',
                desc: 'Bedakan apakah urusan Anda tergolong permohonan baru, perpanjangan, hilang, atau ubah data untuk menentukan instansi tujuan.',
                actions: [
                    'Tentukan jenis layanan: baru, perpanjangan, hilang, rusak, atau ubah data.',
                    'Pastikan domisili pada KTP-el sesuai dengan wilayah kerja kantor tujuan.',
                    'Periksa apakah pengajuan awal tersedia secara daring (IKD, M-Paspor, atau OSS).'
                ],
                ctaLabel: 'Mulai Diagnosa',
                routeKey: 'diagnose',
                agency: 'Disdukcapil / MPP / Instansi Terkait',
                tariff: 'Rp 0 (Gratis) untuk Dukcapil',
                tariffFree: true,
                trap: 'Perubahan data KK atau penggantian KTP-el rusak tidak memerlukan surat kehilangan polisi - cukup bawa dokumen lama yang asli.'
            },
            {
                shortTitle: 'Susun urutan antar-instansi',
                title: 'Susun urutan kunjungan antar-instansi',
                desc: 'Pahami dokumen prasyarat antar-kantor agar kunjungan berjalan berurutan tanpa bolak-balik antre ulang.',
                actions: [
                    'Catat seluruh dokumen yang perlu diurus dalam satu daftar berurutan.',
                    'Dahulukan dokumen prasyarat utama (mis. STPLK atau KTP-el aktif) sebelum mengurus layanan turunan.',
                    'Perhitungkan jam pelayanan dan jeda waktu antar-kantor agar tidak bentrok kuota.'
                ],
                ctaLabel: 'Simulasi Lintas Instansi',
                routeKey: 'dompet',
                agency: 'Polri (SPKT) → Dukcapil → Instansi Lain',
                tariff: 'Bervariasi sesuai instansi tujuan',
                tariffFree: false,
                trap: 'Datang ke Satpas atau Samsat sebelum memiliki STPLK dan KTP-el aktif hampir pasti membuat berkas ditolak di loket awal.'
            },
            {
                shortTitle: 'Siapkan & cek berkas',
                title: 'Siapkan berkas asli dan periksa kualitas foto',
                desc: 'Pastikan seluruh berkas asli, salinan, dan foto unggahan terbaca jelas agar lolos verifikasi pertama.',
                actions: [
                    'Cocokkan ejaan nama, tanggal lahir, dan 16 digit NIK di seluruh dokumen pendukung.',
                    'Potret dokumen di tempat terang, tegak lurus, tanpa bayangan atau pantulan laminasi.',
                    'Sesuaikan format dan batas ukuran file portal (umumnya JPG/PDF di bawah 500 KB).'
                ],
                ctaLabel: 'Cek Foto Berkas',
                routeKey: 'inspector',
                agency: 'Persiapan Mandiri di Rumah',
                tariff: 'Rp 0 (Gratis)',
                tariffFree: true,
                trap: 'Penolakan berkas daring paling sering dipicu pantulan lampu pada plastik laminasi KTP/KK yang menutupi angka NIK.'
            },
            {
                shortTitle: 'Cek tarif & lokasi kantor',
                title: 'Periksa acuan tarif resmi dan lokasi loket',
                desc: 'Cek layanan gratis vs tarif PNBP resmi, jam buka loket, dan kuota antrean sebelum berangkat.',
                actions: [
                    'Cek rincian tarif resmi negara (Rp 0 vs PNBP) agar terhindar dari biaya tidak resmi.',
                    'Periksa jam buka loket, jam istirahat, dan ketersediaan layanan di Mal Pelayanan Publik (MPP).',
                    'Tinjau Indeks Radar Transparansi lokasi kantor tujuan melalui Peta Instansi.'
                ],
                ctaLabel: 'Buka Peta & Tarif',
                routeKey: 'maps',
                agency: 'Loket Resmi / Mal Pelayanan Publik',
                tariff: 'Rp 0 (Dukcapil) / PNBP Resmi Negara',
                tariffFree: false,
                trap: 'Banyak warga tidak tahu bahwa layanan di Mal Pelayanan Publik (MPP) sering memiliki antrean lebih tertib dibanding kantor dinas induk.'
            },
            {
                shortTitle: 'Urus atau laporkan kendala',
                title: 'Selesaikan di loket atau laporkan kendala secara aman',
                desc: 'Pastikan setiap pembayaran PNBP disertai resi resmi negara, dan gunakan kanal aman bila menemui pungli.',
                actions: [
                    'Periksa nama, NIK, dan masa berlaku pada dokumen baru sebelum meninggalkan loket.',
                    'Selalu minta bukti setor resmi negara untuk setiap layanan berbayar PNBP.',
                    'Catat waktu, nomor loket, dan kronologi jika diminta biaya di luar ketentuan resmi.'
                ],
                ctaLabel: 'Buka Radar Transparansi',
                routeKey: 'radar',
                agency: 'Loket Layanan / SP4N-LAPOR!',
                tariff: 'Rp 0 (Gratis untuk pelaporan)',
                tariffFree: true,
                trap: 'Jangan pernah menyerahkan uang tunai tanpa resi resmi atau membayar ke rekening pribadi atas nama petugas.'
            }
        ]
    },
    {
        id: 'dompet',
        label: 'Dompet Hilang',
        icon: 'wallet',
        steps: [
            {
                shortTitle: 'Blokir bank & inventaris',
                title: 'Blokir kartu bank dan catat seluruh dokumen hilang',
                desc: 'Prioritaskan blokir kartu bank dalam 15 menit pertama, lalu catat daftar dokumen yang hilang.',
                actions: [
                    'Segera blokir kartu ATM/kredit via mobile banking atau call center resmi bank.',
                    'Catat daftar dokumen yang hilang beserta nomornya (NIK, nomor SIM, pelat nomor STNK) dari arsip foto/KK.',
                    'Siapkan fotokopi Kartu Keluarga atau akses Identitas Kependudukan Digital (IKD) di ponsel.'
                ],
                ctaLabel: 'Simulasi Dompet Hilang',
                routeKey: 'dompet',
                agency: 'Bank Penerbit & Persiapan Mandiri',
                tariff: 'Rp 0 (Gratis untuk pemblokiran)',
                tariffFree: true,
                trap: 'Hindari mengunggah foto KTP atau STNK lama ke media sosial untuk meminta bantuan pencarian - data NIK sangat rawan disalahgunakan.'
            },
            {
                shortTitle: 'Buat STPLK di SPKT',
                title: 'Terbitkan Surat Keterangan Hilang (STPLK) di SPKT Polri',
                desc: 'Buat Surat Keterangan Hilang (STPLK) di SPKT Polsek atau Polres terdekat sebagai syarat utama instansi lain.',
                actions: [
                    'Bawa fotokopi KK, foto KTP lama (jika ada), dan daftar rincian dokumen yang hilang.',
                    'Pastikan seluruh dokumen yang hilang (KTP-el, SIM, STNK, ATM) tertulis lengkap dalam satu STPLK.',
                    'Periksa kesesuaian ejaan nama dan nomor dokumen pada STPLK sebelum ditandatangani petugas.'
                ],
                ctaLabel: 'Cek Lokasi SPKT Terdekat',
                routeKey: 'maps',
                agency: 'SPKT Polsek / Polres Terdekat',
                tariff: 'Rp 0 (Gratis)',
                tariffFree: true,
                trap: 'Jika lupa mencantumkan salah satu dokumen (misalnya STNK) di STPLK, Anda harus kembali lagi ke kantor polisi untuk merevisi surat.'
            },
            {
                shortTitle: 'Cetak ulang KTP-el',
                title: 'Cetak ulang KTP-el terlebih dahulu di Dukcapil',
                desc: 'Urus cetak ulang KTP-el terlebih dahulu di Dukcapil/MPP menggunakan STPLK dan KK tanpa pengantar RT/RW.',
                actions: [
                    'Bawa STPLK asli dari kepolisian dan fotokopi Kartu Keluarga terbaru.',
                    'Lakukan verifikasi biometrik singkat jika diminta petugas loket Dukcapil.',
                    'Aktifkan Identitas Kependudukan Digital (IKD) di ponsel sebagai cadangan resmi.'
                ],
                ctaLabel: 'Cek Syarat Dukcapil',
                routeKey: 'diagnose',
                agency: 'Disdukcapil / Kecamatan / MPP',
                tariff: 'Rp 0 (Gratis)',
                tariffFree: true,
                trap: 'Berdasarkan Perpres 96/2018, penggantian KTP-el hilang tidak lagi mensyaratkan surat pengantar RT/RW maupun kelurahan.'
            },
            {
                shortTitle: 'Urus ulang SIM & STNK',
                title: 'Urus penggantian SIM di Satpas dan STNK di Samsat',
                desc: 'Setelah KTP-el jadi, lanjutkan cetak ulang SIM di Satpas Polres dan STNK di Samsat Induk.',
                actions: [
                    'Untuk SIM hilang: bawa KTP-el baru, STPLK, surat keterangan sehat, dan tes psikologi ke Satpas.',
                    'Untuk STNK hilang: bawa KTP-el, BPKB asli + fotokopi, STPLK, dan kendaraan untuk cek fisik di Samsat.',
                    'Bayar PNBP resmi langsung melalui loket bank yang ditunjuk di area Satpas/Samsat.'
                ],
                ctaLabel: 'Buka Peta & Tarif PNBP',
                routeKey: 'maps',
                agency: 'Satpas Polres (SIM) & Samsat Induk (STNK)',
                tariff: 'SIM C Rp 75.000 · SIM A Rp 80.000 · STNK Motor Rp 100.000',
                tariffFree: false,
                trap: 'Pengurusan STNK hilang wajib dilakukan di Samsat Induk (bukan Samsat Keliling/gerai) karena memerlukan cek fisik kendaraan dan verifikasi BPKB.'
            },
            {
                shortTitle: 'Simpan bukti & lapor',
                title: 'Simpan resi resmi dan laporkan jika ada pungli',
                desc: 'Simpan bukti setor PNBP resmi dan laporkan jika ada permintaan biaya tambahan tanpa kuitansi negara.',
                actions: [
                    'Foto seluruh dokumen baru Anda dan simpan di penyimpanan pribadi yang terkunci.',
                    'Simpan bukti pembayaran bank/PNBP resmi dari Satpas dan Samsat.',
                    'Laporkan segala permintaan biaya tidak resmi melalui kanal pengaduan yang tersedia.'
                ],
                ctaLabel: 'Buka Radar Transparansi',
                routeKey: 'radar',
                agency: 'Portal Warga SAKPINTU / SP4N-LAPOR!',
                tariff: 'Rp 0 (Gratis)',
                tariffFree: true,
                trap: 'Jangan tergiur jasa calo yang menjanjikan cetak SIM/STNK hilang tanpa cek fisik atau tanpa kehadiran pemilik.'
            }
        ]
    },
    {
        id: 'simstnk',
        label: 'Perpanjang SIM / STNK',
        icon: 'car',
        steps: [
            {
                shortTitle: 'Cek masa berlaku & pajak',
                title: 'Periksa masa berlaku SIM dan jenis pajak STNK Anda',
                desc: 'Pastikan SIM belum kedaluwarsa dan bedakan pajak STNK tahunan dengan ganti pelat 5 tahunan.',
                actions: [
                    'Cek tanggal kedaluwarsa SIM minimal 14–30 hari sebelum habis masa berlakunya.',
                    'Pastikan apakah pajak STNK Anda tahunan (cukup pengesahan) atau 5 tahunan (wajib cek fisik & ganti pelat).',
                    'Periksa status tilang elektronik (ETLE) agar tidak terblokir saat pengesahan STNK.'
                ],
                ctaLabel: 'Mulai Diagnosa',
                routeKey: 'diagnose',
                agency: 'Cek Mandiri / Portal ETLE & Samsat',
                tariff: 'Rp 0 (Gratis untuk pengecekan)',
                tariffFree: true,
                trap: 'SIM yang telat diperpanjang meski hanya 1 hari tidak bisa diperpanjang dan wajib mengikuti ujian teori serta praktik pembuatan SIM baru.'
            },
            {
                shortTitle: 'Pilih kanal online / gerai',
                title: 'Pilih kanal paling cepat: aplikasi online atau gerai resmi',
                desc: 'Gunakan aplikasi resmi SINAR/SIGNAL atau gerai MPP untuk menghindari antrean panjang di kantor induk.',
                actions: [
                    'Perpanjang SIM online melalui aplikasi Digital Korlantas Polri (SINAR) atau SIM Keliling.',
                    'Bayar pajak STNK tahunan melalui aplikasi SIGNAL atau gerai Samsat di MPP/pusat perbelanjaan.',
                    'Khusus pajak STNK 5 tahunan (ganti kaleng), wajib datang langsung ke Samsat Induk.'
                ],
                ctaLabel: 'Buka Peta Gerai Terdekat',
                routeKey: 'maps',
                agency: 'Aplikasi SINAR / SIGNAL / Gerai MPP',
                tariff: 'Sesuai PNBP + biaya kirim (jika online)',
                tariffFree: false,
                trap: 'Gerai Samsat Keliling dan aplikasi SIGNAL tidak melayani perpanjangan 5 tahunan (ganti STNK & pelat nomor) maupun balik nama.'
            },
            {
                shortTitle: 'Siapkan berkas & tes',
                title: 'Lengkapi berkas asli dan tes kesehatan/psikologi',
                desc: 'Siapkan dokumen asli dan hasil tes kesehatan/psikologi daring sebelum mendaftar atau ke loket.',
                actions: [
                    'SIM: siapkan SIM lama, KTP-el asli, kepesertaan JKN/BPJS aktif, hasil tes kesehatan (e-Rikkes), dan psikologi (e-PPsi).',
                    'STNK: siapkan STNK asli, KTP-el asli sesuai nama di STNK, serta BPKB asli (khusus 5 tahunan).',
                    'Pastikan foto KTP, pas foto berlatar biru, dan tanda tangan di kertas putih tajam dan terang.'
                ],
                ctaLabel: 'Cek Foto Berkas',
                routeKey: 'inspector',
                agency: 'Persiapan Mandiri / Klinik e-Rikkes',
                tariff: 'Tes kesehatan & psikologi bervariasi per daerah',
                tariffFree: false,
                trap: 'Pas foto perpanjangan SIM online sering ditolak verifikasi otomatis karena memakai latar belakang selain biru atau menggunakan kacamata.'
            },
            {
                shortTitle: 'Cek PNBP & antrean',
                title: 'Periksa rincian tarif PNBP resmi dan kuota loket',
                desc: 'Bedakan tarif PNBP penerbitan, pajak daerah (PKB/SWDKLLJ), dan biaya tes kesehatan sebelum membayar.',
                actions: [
                    'Catat tarif PNBP perpanjangan SIM (SIM C Rp 75.000, SIM A Rp 80.000) di luar biaya tes kesehatan & psikologi.',
                    'Periksa rincian PKB, SWDKLLJ, dan PNBP cetak STNK/TNKB (untuk 5 tahunan) pada notice pajak.',
                    'Datang lebih awal jika memilih layanan SIM Keliling karena kuota antrean harian terbatas.'
                ],
                ctaLabel: 'Buka Peta & Tarif',
                routeKey: 'maps',
                agency: 'Satpas Polres / Samsat Induk / Bank Daerah',
                tariff: 'SIM C Rp 75.000 · SIM A Rp 80.000 · STNK 5 Thn Rp 100.000–200.000',
                tariffFree: false,
                trap: 'Jika nama di STNK berbeda dengan KTP Anda (belum balik nama), pengesahan pajak tidak bisa diproses tanpa KTP asli pemilik sebelumnya atau proses BBNKB.'
            },
            {
                shortTitle: 'Terima dokumen & resi',
                title: 'Verifikasi dokumen baru dan simpan resi resmi',
                desc: 'Periksa kembali data pada SIM atau STNK baru sebelum meninggalkan loket dan simpan resi resmi.',
                actions: [
                    'Periksa ejaan nama, alamat, golongan SIM, serta nomor pelat dan rangka pada STNK baru.',
                    'Pastikan nominal di resi pembayaran sama persis dengan yang Anda bayarkan.',
                    'Laporkan melalui kanal resmi jika menemukan pungutan liar atau penolakan tanpa dasar jelas.'
                ],
                ctaLabel: 'Buka Radar Transparansi',
                routeKey: 'radar',
                agency: 'Loket Penyerahan / Pos Indonesia (Online)',
                tariff: 'Rp 0 (Gratis untuk verifikasi & pelaporan)',
                tariffFree: true,
                trap: 'Kesalahan cetak nama atau nomor polisi pada STNK jauh lebih mudah dan gratis diperbaiki jika langsung dilaporkan di hari yang sama.'
            }
        ]
    },
    {
        id: 'paspor',
        label: 'Buat Paspor Baru',
        icon: 'book-open',
        steps: [
            {
                shortTitle: 'Pilih biasa / elektronik',
                title: 'Tentukan jenis paspor biasa atau elektronik (E-Paspor)',
                desc: 'Pilih Paspor Biasa atau E-Paspor (chip biometrik) sesuai kebutuhan perjalanan dan masa berlaku.',
                actions: [
                    'Bandingkan masa berlaku (5 tahun atau 10 tahun) dan fitur antara Paspor Biasa dan E-Paspor.',
                    'Pastikan apakah kantor imigrasi tujuan Anda menyediakan layanan cetak E-Paspor.',
                    'Tentukan apakah Anda memerlukan layanan reguler (3–4 hari kerja) atau percepatan di hari yang sama.'
                ],
                ctaLabel: 'Mulai Diagnosa',
                routeKey: 'diagnose',
                agency: 'Direktorat Jenderal Imigrasi',
                tariff: 'Mulai Rp 350.000 – Rp 950.000 (sesuai jenis & masa berlaku)',
                tariffFree: false,
                trap: 'Tidak semua Unit Layanan Paspor (ULP) di mal menyediakan kuota E-Paspor - selalu cek ketersediaannya sebelum memilih lokasi.'
            },
            {
                shortTitle: 'Daftar kuota M-Paspor',
                title: 'Daftar antrean dan unggah berkas di aplikasi M-Paspor',
                desc: 'Daftar antrean dan unggah berkas secara daring melalui aplikasi resmi M-Paspor.',
                actions: [
                    'Unduh aplikasi resmi M-Paspor, buat akun, dan pilih menu Permohonan Paspor Reguler.',
                    'Pilih Kantor Imigrasi atau ULP terdekat beserta jadwal kedatangan yang masih tersedia.',
                    'Isi kuesioner tujuan perjalanan dengan jujur dan unggah foto berkas persyaratan.'
                ],
                ctaLabel: 'Cek Lokasi Kantor Imigrasi',
                routeKey: 'maps',
                agency: 'Aplikasi M-Paspor / Kantor Imigrasi',
                tariff: 'Rp 0 (Gratis untuk pendaftaran aplikasi)',
                tariffFree: true,
                trap: 'Jangan membeli "jasa cari kuota M-Paspor" dari pihak tidak resmi - kuota baru biasanya dibuka rutin oleh kantor imigrasi di hari Jumat.'
            },
            {
                shortTitle: 'Cek kesesuaian 3 berkas',
                title: 'Pastikan ejaan nama identik di KTP, KK, dan Akta/Ijazah',
                desc: 'Pastikan ejaan nama, tanggal lahir, dan tempat lahir identik di KTP, KK, dan Akta/Ijazah.',
                actions: [
                    'Siapkan KTP-el asli, Kartu Keluarga asli, serta salah satu dari Akta Kelahiran / Ijazah / Buku Nikah.',
                    'Cocokkan ejaan nama, tempat, dan tanggal lahir di ketiga dokumen tersebut hingga per huruf.',
                    'Periksa ketajaman foto dokumen sebelum diunggah ke M-Paspor agar tidak buram.'
                ],
                ctaLabel: 'Cek Foto Berkas',
                routeKey: 'inspector',
                agency: 'Persiapan Mandiri di Rumah',
                tariff: 'Rp 0 (Gratis)',
                tariffFree: true,
                trap: 'Perbedaan satu huruf saja antara KTP dan Akta Kelahiran (mis. "Muhamad" vs "Muhammad") akan menunda wawancara hingga data disinkronkan di Dukcapil.'
            },
            {
                shortTitle: 'Bayar kode billing PNBP',
                title: 'Bayar kode billing PNBP resmi dalam batas waktu 2 jam',
                desc: 'Bayar kode billing MPN G2 dalam batas 2 jam agar jadwal antrean M-Paspor tidak otomatis hangus.',
                actions: [
                    'Salin kode billing 15 digit dari aplikasi M-Paspor segera setelah muncul.',
                    'Bayar melalui mobile banking, ATM, marketplace resmi, atau Kantor Pos dalam batas waktu 2 jam.',
                    'Simpan bukti bayar dan unduh surat pengantar/QR kode antrean dari M-Paspor.'
                ],
                ctaLabel: 'Buka Peta & Tarif PNBP',
                routeKey: 'maps',
                agency: 'Bank Persepsi / Pos Indonesia (MPN G2)',
                tariff: 'Sesuai PNBP Resmi (5 Thn / 10 Thn)',
                tariffFree: false,
                trap: 'Jika melewati batas 2 jam tanpa membayar kode billing, pengajuan batal otomatis dan Anda harus mengulang pendaftaran dari awal.'
            },
            {
                shortTitle: 'Wawancara & ambil paspor',
                title: 'Ikuti wawancara biometrik dan ambil paspor jadi',
                desc: 'Hadir 15–30 menit lebih awal dengan berkas asli lengkap untuk wawancara dan foto biometrik.',
                actions: [
                    'Kenakan pakaian berkerah dan hindari warna putih agar kontras dengan latar foto imigrasi.',
                    'Jawab pertanyaan petugas wawancara mengenai tujuan perjalanan dengan tenang dan konsisten.',
                    'Ambil paspor jadi sesuai jadwal dengan membawa resi asli, atau pilih layanan kirim Pos Indonesia.'
                ],
                ctaLabel: 'Buka Radar Transparansi',
                routeKey: 'radar',
                agency: 'Kantor Imigrasi / ULP Pilihan Anda',
                tariff: 'Rp 0 (Sudah lunas via kode billing)',
                tariffFree: true,
                trap: 'Tidak ada biaya tambahan tunai apa pun di loket foto maupun pengambilan paspor selain kode billing PNBP yang sudah Anda bayar.'
            }
        ]
    }
];

const CQ_STORAGE_KEY = 'sakpintu_cq_completed_v2';

const CQ_SCENARIOS = [
    {
        id: 'dompet',
        title: 'Dompet Hilang (KTP-el, SIM, STNK & ATM)',
        subtitle: 'Lintas Instansi · 3 keputusan',
        icon: 'wallet',
        steps: [
            {
                location: '08:15 WIB · Dalam perjalanan menuju kantor',
                narrative: 'Anda baru menyadari dompet terjatuh. Di dalamnya ada KTP-el, SIM C, STNK motor, dan kartu ATM. Apa tindakan pertama Anda dalam 15 menit pertama?',
                options: [
                    {
                        key: 'A',
                        label: 'Segera blokir kartu ATM via call center/m-banking, lalu catat daftar dokumen yang hilang.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Saldo rekening langsung aman dari penyalahgunaan, dan Anda punya daftar rapi untuk laporan polisi.',
                        rule: 'Pengamanan finansial selalu menjadi prioritas pertama sebelum mengurus administrasi lintas instansi.'
                    },
                    {
                        key: 'B',
                        label: 'Langsung putar balik menuju Satpas untuk mencetak ulang SIM agar tetap bisa berkendara.',
                        verdict: 'warn',
                        daysAdded: 2,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Anda ditolak di loket Satpas karena belum membawa Surat Kehilangan (STPLK) dan KTP-el aktif, sehingga bolak-balik.',
                        rule: 'Penerbitan ulang SIM hilang mensyaratkan STPLK asli dari SPKT Polri dan identitas kependudukan yang sah.'
                    },
                    {
                        key: 'C',
                        label: 'Unggah foto KTP lama ke grup Facebook warga setempat agar dibantu mencari dompet.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: true,
                        impact: 'NIK dan data pribadi Anda tersebar luas di ruang publik - rawan disalahgunakan untuk pinjol ilegal atau phishing.',
                        rule: 'Sesuai UU Perlindungan Data Pribadi (UU PDP), NIK dan foto KTP adalah data sensitif yang tidak boleh dipublikasikan.'
                    }
                ]
            },
            {
                location: '09:30 WIB · Menentukan kantor instansi pertama',
                narrative: 'Rekening sudah diblokir dan daftar dokumen sudah dicatat. Instansi mana yang paling tepat Anda datangi pertama kali?',
                options: [
                    {
                        key: 'A',
                        label: 'Datang ke SPKT Polsek/Polres terdekat untuk membuat Surat Kehilangan (STPLK) resmi.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Anda memperoleh STPLK asli dalam waktu singkat tanpa biaya, yang menjadi kunci pembuka layanan di Dukcapil dan Samsat.',
                        rule: 'Penerbitan Surat Tanda Penerimaan Laporan Kehilangan (STPLK) di SPKT Polri tidak dipungut biaya (Rp 0).'
                    },
                    {
                        key: 'B',
                        label: 'Langsung ke kantor Samsat untuk mengurus STNK hilang tanpa membawa surat kehilangan.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Berkas tidak bisa diproses karena syarat wajib kehilangan STNK belum terpenuhi - Anda harus kembali besoknya.',
                        rule: 'Pengurusan STNK hilang di Samsat wajib melampirkan STPLK, BPKB asli/fotokopi, dan KTP pemilik kendaraan.'
                    },
                    {
                        key: 'C',
                        label: 'Menggunakan jasa calo di depan kantor polisi seharga Rp 150.000 agar tidak perlu antre.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 150000,
                        riskTriggered: true,
                        impact: 'Anda kehilangan Rp 150.000 untuk layanan yang seharusnya gratis, sekaligus menyerahkan data pribadi ke pihak tak resmi.',
                        rule: 'Hindari perantara tidak resmi; layanan SPKT Polri bersifat langsung, transparan, dan gratis Rp 0.'
                    }
                ]
            },
            {
                location: '11:00 WIB · Sudah memegang STPLK asli',
                narrative: 'STPLK dari SPKT Polri sudah di tangan. Dari dokumen yang hilang, mana yang seharusnya Anda urus terlebih dahulu?',
                options: [
                    {
                        key: 'A',
                        label: 'Cetak ulang KTP-el di Disdukcapil (gratis Rp 0) sebagai syarat identitas utama instansi lain.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'KTP-el aktif langsung memperlancar pengurusan ulang SIM di Satpas, STNK di Samsat, dan kartu ATM baru di bank.',
                        rule: 'Berdasarkan UU No. 24 Tahun 2013 Pasal 79A, cetak ulang KTP-el hilang di Disdukcapil tidak dipungut biaya (Rp 0).'
                    },
                    {
                        key: 'B',
                        label: 'Urus ulang SIM di Satpas terlebih dahulu, baru kemudian ke Disdukcapil mengurus KTP-el.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Proses di Satpas tertunda karena verifikasi identitas tetap meminta KTP-el aktif atau IKD terdaftar.',
                        rule: 'Dahulukan dokumen hulu (KTP-el) yang menjadi prasyarat administratif bagi instansi hilir (Satpas/Samsat/Bank).'
                    },
                    {
                        key: 'C',
                        label: 'Menunggu satu bulan dulu siapa tahu ada orang baik yang mengembalikan dompet.',
                        verdict: 'danger',
                        daysAdded: 2,
                        costAdded: 0,
                        riskTriggered: true,
                        impact: 'Menunda pengurusan memperbesar risiko penyalahgunaan fisik dokumen dan menghambat aktivitas berkendara/perbankan.',
                        rule: 'Segera urus penggantian dokumen penting setelah STPLK terbit agar catatan administrasi terbaru segera aktif.'
                    }
                ]
            }
        ],
        debrief: {
            takeaways: [
                'Amankan rekening/ATM dalam 15 menit pertama dan jangan pernah unggah foto KTP ke media sosial.',
                'Urutan paling efisien: Blokir ATM → STPLK di SPKT (Rp 0) → KTP-el di Disdukcapil (Rp 0) → SIM/STNK (tarif PNBP resmi).',
                'Selalu dahulukan dokumen yang menjadi syarat wajib bagi instansi berikutnya agar 0× bolak-balik.'
            ],
            scriptTitle: 'Catatan Urutan Darurat Dompet Hilang',
            scriptText: 'Urutan Aman Dompet Hilang:\n1. Blokir kartu ATM via m-banking / call center.\n2. Buat STPLK di SPKT Polri (Gratis Rp 0).\n3. Cetak ulang KTP-el di Disdukcapil bawa STPLK & fotokopi KK (Gratis Rp 0).\n4. Urus ulang SIM (Satpas), STNK (Samsat), dan kartu ATM baru di bank.'
        }
    },
    {
        id: 'pungli',
        title: 'Diminta Biaya Tambahan di Luar Loket',
        subtitle: 'Hak Warga & Anti-Pungli · 3 keputusan',
        icon: 'shield-alert',
        steps: [
            {
                location: '09:10 WIB · Lorong sebelum loket Disdukcapil',
                narrative: 'Saat menuju loket cetak KTP-el, seseorang tanpa tanda pengenal resmi menghampiri Anda dengan suara pelan.',
                quote: {
                    speaker: 'Oknum di luar loket berkata:',
                    tone: 'warn',
                    text: '"Antrean cetak sedang panjang sampai 2 minggu, Pak/Bu. Kalau mau jadi hari ini, titip berkas dan biaya jalur cepat Rp 150.000 di saya saja."'
                },
                options: [
                    {
                        key: 'A',
                        label: 'Tolak dengan sopan dan tetap mengambil nomor antrean resmi di loket pelayanan.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Anda tetap dilayani secara resmi dan gratis tanpa menyerahkan data kependudukan ke perantara.',
                        rule: 'Seluruh layanan administrasi kependudukan di Disdukcapil tidak dipungut biaya (Rp 0) sesuai UU No. 24 Tahun 2013.'
                    },
                    {
                        key: 'B',
                        label: 'Bayar Rp 150.000 karena sedang buru-buru dan ingin langsung selesai hari ini.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 150000,
                        riskTriggered: true,
                        impact: 'Anda dirugikan Rp 150.000 tanpa tanda terima sah dan berisiko berkas bermasalah tanpa perlindungan hukum.',
                        rule: 'Pembayaran di luar mekanisme resmi tidak memiliki bukti setor negara dan melanggengkan praktik pungli.'
                    },
                    {
                        key: 'C',
                        label: 'Berdebat keras sambil merekam wajahnya dengan nada marah di tengah lorong.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Situasi memanas, memicu keributan dengan keamanan setempat, dan urusan berkas Anda ikut tertunda.',
                        rule: 'Menolak secara tenang dan asertif jauh lebih aman bagi diri sendiri sebelum melapor lewat kanal resmi.'
                    }
                ]
            },
            {
                location: '10:40 WIB · Loket layanan ber-PNBP (SIM / SKCK)',
                narrative: 'Di loket layanan berbayar resmi negara, petugas menyebut nominal yang lebih tinggi dari papan tarif tanpa memberikan rincian tertulis.',
                quote: {
                    speaker: 'Petugas di loket berkata:',
                    tone: 'green',
                    text: '"Totalnya sekian ya Pak/Bu, bayar tunai langsung di sini saja biar cepat, tidak usah pakai struk."'
                },
                options: [
                    {
                        key: 'A',
                        label: 'Minta rincian tarif resmi PNBP dan bukti setor negara yang sah dengan sikap tenang.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Petugas mengarahkan Anda ke loket pembayaran resmi (bank/QRIS PNBP) sesuai tarif negara beserta bukti bayar sah.',
                        rule: 'Setiap layanan ber-PNBP wajib mengikuti tarif PP yang berlaku dan disertai bukti setor resmi negara.'
                    },
                    {
                        key: 'B',
                        label: 'Langsung bayar tunai tanpa struk agar proses tidak dipersulit.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 100000,
                        riskTriggered: false,
                        impact: 'Anda membayar selisih Rp 100.000 di luar ketentuan negara dan tidak memiliki bukti transaksi yang sah.',
                        rule: 'Warga berhak menolak pembayaran tunai tanpa kuitansi resmi pada layanan publik ber-PNBP.'
                    },
                    {
                        key: 'C',
                        label: 'Meninggalkan berkas begitu saja dan pulang tanpa kejelasan status antrean.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Urusan Anda tidak selesai dan Anda harus mengulang antrean dari awal di hari lain.',
                        rule: 'Tanyakan kejelasan tarif resmi di meja informasi/pengaduan instansi sebelum meninggalkan lokasi.'
                    }
                ]
            },
            {
                location: '11:30 WIB · Setelah selesai dari area loket',
                narrative: 'Anda telah mencatat adanya indikasi permintaan biaya di luar ketentuan. Langkah pelaporan mana yang paling aman dan efektif?',
                options: [
                    {
                        key: 'A',
                        label: 'Catat waktu, nomor loket, dan kronologi singkat, lalu laporkan via SP4N-LAPOR! atau Portal Warga.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Laporan Anda terverifikasi, kerahasiaan pelapor terlindungi, dan dapat ditindaklanjuti oleh unit pengawasan instansi.',
                        rule: 'SP4N-LAPOR! (lapor.go.id) dan kanal pengaduan resmi menjamin pelacakan tiket serta perlindungan identitas pelapor.'
                    },
                    {
                        key: 'B',
                        label: 'Menyebarkan tuduhan disertai foto wajah petugas tanpa bukti kuat ke kolom komentar media sosial.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: true,
                        impact: 'Berisiko memicu persoalan hukum terkait pencemaran nama baik serta tidak menyelesaikan perbaikan sistem loket.',
                        rule: 'Gunakan kanal pengaduan resmi berbasis fakta (waktu, loket, kronologi) agar aman secara hukum dan efektif.'
                    },
                    {
                        key: 'C',
                        label: 'Membiarkannya saja karena merasa malas ribet dan urusan pribadi sudah beres.',
                        verdict: 'warn',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Anda memang aman hari ini, tetapi praktik pungli berpotensi terus berulang menimpa warga lainnya.',
                        rule: 'Partisipasi laporan warga lewat kanal resmi membantu meningkatkan indeks transparansi layanan publik.'
                    }
                ]
            }
        ],
        debrief: {
            takeaways: [
                'Bedakan layanan gratis Rp 0 (Dukcapil, STPLK SPKT) dengan layanan ber-PNBP resmi yang wajib memiliki bukti setor sah.',
                'Tolak pungli secara tenang dan berbasis aturan - hindari konfrontasi emosional yang merugikan diri sendiri.',
                'Laporkan indikasi pungli dengan data faktual (waktu, nomor loket, kronologi) melalui SP4N-LAPOR! atau Portal Warga.'
            ],
            scriptTitle: 'Skrip Sopan Menolak Pungli di Loket',
            scriptText: 'Mohon maaf Pak/Bu, saya ingin mengikuti jalur reguler sesuai antrean resmi. Jika memang ada biaya resmi negara (PNBP), mohon rincian tertulis beserta bukti setor sahnya. Terima kasih.'
        }
    },
    {
        id: 'berkas',
        title: 'Foto Berkas Ditolak Portal Online',
        subtitle: 'Kualitas Dokumen · 3 keputusan',
        icon: 'scan-line',
        steps: [
            {
                location: '19:20 WIB · Mengunggah KTP-el ke portal layanan',
                narrative: 'Sistem verifikasi otomatis menolak foto KTP-el Anda dengan keterangan "NIK tidak terbaca". Perhatikan pratinjau hasil foto Anda di bawah ini:',
                visualType: 'glare',
                options: [
                    {
                        key: 'A',
                        label: 'Matikan flash kamera, lalu foto ulang di tempat bercahaya terang merata sedikit miring agar bebas pantulan.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Pantulan putih hilang sepenuhnya; seluruh 16 digit NIK dan pasfoto terbaca jelas oleh sistem OCR portal.',
                        rule: 'Permukaan laminasi KTP-el mudah memantulkan flash - gunakan cahaya ruangan/alami yang merata tanpa flash.'
                    },
                    {
                        key: 'B',
                        label: 'Naikkan kontras dan kurangi brightness di aplikasi edit foto hingga silaunya berkurang.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Area yang tertutup pantulan flash tetap kosong (hilang detail piksel), sehingga unggahan kembali ditolak sistem.',
                        rule: 'Pengeditan warna tidak dapat memulihkan teks yang sudah tertutup cahaya putih (overexposed) dan berisiko dianggap manipulasi.'
                    },
                    {
                        key: 'C',
                        label: 'Memotret ulang layar HP lain yang menyimpan foto KTP lama Anda.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Muncul garis piksel layar (efek moiré) dan foto tampak buram sehingga gagal verifikasi otomatis.',
                        rule: 'Portal pemerintah mensyaratkan foto langsung dari dokumen fisik asli, bukan foto dari layar perangkat lain.'
                    }
                ]
            },
            {
                location: '19:28 WIB · Percobaan unggah kedua',
                narrative: 'Cahaya sudah bebas silau, tetapi sistem kembali menolak dengan pesan "Tepi dokumen tidak terdeteksi utuh". Cek pratinjau berikut:',
                visualType: 'cropped',
                options: [
                    {
                        key: 'A',
                        label: 'Letakkan KTP di atas alas gelap polos, lalu foto tegak lurus dari atas hingga keempat sudut terlihat utuh.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Kontras antara tepi kartu dan alas gelap membuat keempat sudut terdeteksi presisi oleh sistem verifikasi.',
                        rule: 'Sisakan sedikit ruang latar gelap polos di keempat sisi dokumen agar pemindai otomatis mengenali batas kartu.'
                    },
                    {
                        key: 'B',
                        label: 'Pegang KTP dengan jari di sudut kartu supaya kamera tidak goyang.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Jari menutupi sebagian tepi/sudut kartu sehingga verifikasi otomatis tetap menolak berkas.',
                        rule: 'Hindari memegang dokumen saat memotret; letakkan mendatar di meja agar stabil dan tidak ada bagian tertutup.'
                    },
                    {
                        key: 'C',
                        label: 'Potong (crop) gambar mepet tepat di tepi teks agar ukuran gambarnya lebih kecil.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Bingkai kartu terpotong sehingga sistem menganggap dokumen tidak lengkap atau hasil suntingan.',
                        rule: 'Keutuhan seluruh permukaan dan keempat sudut kartu fisik adalah syarat wajib keabsahan unggahan digital.'
                    }
                ]
            },
            {
                location: '19:35 WIB · Tahap akhir unggah berkas',
                narrative: 'Foto sudah tajam dan keempat sudutnya utuh, tetapi tombol unggah gagal karena ukuran file 4,8 MB melebihi batas maksimal 500 KB.',
                visualType: 'oversized',
                options: [
                    {
                        key: 'A',
                        label: 'Kompres lokal di perangkat ke kisaran 300–450 KB, lalu periksa kembali bahwa angka NIK tetap tajam.',
                        verdict: 'optimal',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Berkas langsung lolos batas 500 KB dengan teks tajam, dan foto KTP tidak pernah keluar ke server pihak ketiga.',
                        rule: 'Kompresi lokal di perangkat menjaga privasi data kependudukan sekaligus memenuhi batas ukuran portal (umumnya 200–500 KB).'
                    },
                    {
                        key: 'B',
                        label: 'Kirim foto ke chat WhatsApp lalu unduh ulang berkali-kali sampai ukurannya kecil.',
                        verdict: 'warn',
                        daysAdded: 1,
                        costAdded: 0,
                        riskTriggered: false,
                        impact: 'Kompresi agresif berulang membuat angka NIK pecah/buram sehingga ditolak saat pemeriksaan petugas.',
                        rule: 'Hindari kompresi berantai via aplikasi pesan karena menurunkan resolusi teks di bawah standar keterbacaan.'
                    },
                    {
                        key: 'C',
                        label: 'Unggah foto KTP ke situs kompresor gratis tak dikenal yang meminta login akun.',
                        verdict: 'danger',
                        daysAdded: 0,
                        costAdded: 0,
                        riskTriggered: true,
                        impact: 'Salinan KTP-el Anda tersimpan di server pihak ketiga yang tidak jelas kebijakan penghapusan datanya.',
                        rule: 'Jangan pernah mengunggah dokumen identitas (KTP/KK/Paspor) ke layanan kompresi daring yang tidak terverifikasi.'
                    }
                ]
            }
        ],
        debrief: {
            takeaways: [
                'Matikan flash dan gunakan cahaya ruangan merata agar laminasi KTP tidak memantul menutupi NIK.',
                'Letakkan dokumen mendatar di atas alas gelap polos dan foto tegak lurus hingga keempat sudut terlihat utuh.',
                'Lakukan kompresi file secara lokal di perangkat (target 300–450 KB) tanpa mengunggah KTP ke situs kompres tak dikenal.'
            ],
            scriptTitle: 'Checklist Cepat Sebelum Unggah Portal',
            scriptText: 'Checklist Foto Berkas Portal:\n1. Flash mati, cahaya terang merata (tanpa silau).\n2. Dokumen diletakkan datar di alas gelap polos, 4 sudut utuh.\n3. Kompres lokal di perangkat (target 300–450 KB), bukan via situs asing.\n4. Zoom 100% untuk memastikan 16 digit NIK terbaca tajam.'
        }
    }
];

function readCqCompleted() {
    try {
        const raw = window.localStorage?.getItem(CQ_STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed.filter((v) => typeof v === 'string') : [];
    } catch (_) {
        return [];
    }
}

function writeCqCompleted(ids) {
    try {
        window.localStorage?.setItem(CQ_STORAGE_KEY, JSON.stringify(ids || []));
    } catch (_) {}
}

export function registerEducationCenter(Alpine) {
    Alpine.data('sakpintuEducation', (config) => ({
        rawQuery: config.initialQuery || '',
        query: (config.initialQuery || '').trim().toLowerCase(),
        activeCategory: config.initialCategory || 'semua',
        modules: Array.isArray(config.modules) ? config.modules : [],
        totalChecklist: Number(config.totalChecklist || 5),
        debounceTimer: null,

        studiedModules: [],
        savedModules: [],
        checkedItems: [],
        completedScenarios: [],

        perPage: 3,
        currentPage: 1,
        showAll: false,
        drawerModule: null,

        lpScenarios: LEARNING_PATH_SCENARIOS,
        lpRoutes: config.lpRoutes || {},
        activeLpScenarioIdx: 0,
        activeLpStepIdx: 0,

        cqScenarios: CQ_SCENARIOS,
        cqCompletedIds: [],
        cqActiveScenarioIdx: null,
        cqStepIdx: 0,
        cqSelectedOptionIdx: null,
        cqIsDebrief: false,
        cqSessionAnswers: [],
        cqCopiedScript: false,

        activeScenario: config.defaultScenario || 'dompet-hilang',
        scenarioSteps: {},
        scenarioAnswers: {},
        scenarioFeedback: {},

        openFaq: config.defaultFaq || null,

        init() {
            const saved = readEduStorage();
            this.studiedModules = saved.studied;
            this.savedModules = saved.saved;
            this.checkedItems = saved.checklist;
            this.completedScenarios = saved.completedScenarios;
            this.cqCompletedIds = readCqCompleted();

            this.$nextTick(() => {
                initEducationHeroStage();
                window.refreshLucideIcons?.();
            });

            window.addEventListener('keydown', (e) => {
                if (this.cqActiveScenarioIdx !== null) {
                    if (e.key === 'Escape') {
                        e.preventDefault();
                        this.cqCloseTheater();
                        return;
                    }
                    if (!this.cqIsDebrief) {
                        if (this.cqSelectedOptionIdx === null && ['1', '2', '3'].includes(e.key)) {
                            e.preventDefault();
                            this.cqChooseOption(Number(e.key) - 1);
                        } else if (this.cqSelectedOptionIdx !== null && e.key === 'Enter') {
                            e.preventDefault();
                            this.cqProceedNext();
                        }
                    }
                    return;
                }

                const tag = e.target?.tagName?.toLowerCase() || '';
                if (tag === 'input' || tag === 'textarea' || tag === 'select' || this.drawerModule) return;
                if (e.key === 'ArrowRight') {
                    this.lpStepNext();
                } else if (e.key === 'ArrowLeft') {
                    this.lpStepPrev();
                }
            });
        },

        persist() {
            writeEduStorage({
                studied: this.studiedModules,
                saved: this.savedModules,
                checklist: this.checkedItems,
                completedScenarios: this.completedScenarios,
            });
        },

        handleSearchInput() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.query = this.rawQuery.trim().toLowerCase();
                this.currentPage = 1;
            }, 120);
        },

        clearSearch() {
            clearTimeout(this.debounceTimer);
            this.rawQuery = '';
            this.query = '';
            this.currentPage = 1;
        },

        applyQuickQuery(term) {
            clearTimeout(this.debounceTimer);
            this.activeCategory = 'semua';
            this.rawQuery = term;
            this.query = term.trim().toLowerCase();
            this.currentPage = 1;
        },

        setCategory(catId) {
            this.activeCategory = catId;
            this.currentPage = 1;
        },

        resetFilters() {
            this.clearSearch();
            this.activeCategory = 'semua';
            this.currentPage = 1;
        },

        isModuleVisible(slug) {
            const mod = this.modules.find((m) => m.slug === slug);
            if (!mod) return true;

            const matchCategory = this.activeCategory === 'semua'
                ? true
                : this.activeCategory === 'tersimpan'
                    ? this.savedModules.includes(mod.slug)
                    : mod.category === this.activeCategory;
            if (!matchCategory) return false;

            if (!this.query) return true;
            const tokens = this.query.split(/\s+/).filter(Boolean);
            return tokens.every((token) => mod.haystack.includes(token));
        },

        get filteredSlugs() {
            return this.modules.filter((m) => this.isModuleVisible(m.slug)).map((m) => m.slug);
        },

        get visibleCount() {
            return this.filteredSlugs.length;
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.visibleCount / this.perPage));
        },

        get pageSlugs() {
            if (this.showAll) return this.filteredSlugs;
            const safePage = Math.min(this.currentPage, this.totalPages);
            const start = (safePage - 1) * this.perPage;
            return this.filteredSlugs.slice(start, start + this.perPage);
        },

        get rangeLabel() {
            if (this.visibleCount === 0) return '0';
            if (this.showAll) return `1–${this.visibleCount}`;
            const safePage = Math.min(this.currentPage, this.totalPages);
            const start = (safePage - 1) * this.perPage + 1;
            const end = Math.min(start + this.perPage - 1, this.visibleCount);
            return `${start}–${end}`;
        },

        isModuleOnPage(slug) {
            return this.pageSlugs.includes(slug);
        },

        changePage(page) {
            const target = Math.max(1, Math.min(page, this.totalPages));
            this.currentPage = target;
        },

        toggleShowAll() {
            this.showAll = !this.showAll;
            this.currentPage = 1;
        },

        toggleSaved(slug) {
            if (this.savedModules.includes(slug)) {
                this.savedModules = this.savedModules.filter((s) => s !== slug);
            } else {
                this.savedModules = [...this.savedModules, slug];
            }
            this.persist();
        },

        openDrawer(slug) {
            const mod = this.modules.find((m) => m.slug === slug);
            if (!mod) return;
            this.drawerModule = mod;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        closeDrawer() {
            this.drawerModule = null;
            document.body.style.overflow = '';
        },

        toggleStudied(slug) {
            if (this.studiedModules.includes(slug)) {
                this.studiedModules = this.studiedModules.filter((s) => s !== slug);
            } else {
                this.studiedModules = [...this.studiedModules, slug];
            }
            this.persist();
        },

        toggleChecklist(id) {
            if (this.checkedItems.includes(id)) {
                this.checkedItems = this.checkedItems.filter((item) => item !== id);
            } else {
                this.checkedItems = [...this.checkedItems, id];
            }
            this.persist();
        },

        get checklistProgress() {
            if (this.totalChecklist <= 0) return 0;
            return Math.round((this.checkedItems.length / this.totalChecklist) * 100);
        },

        isPathStepDone(index) {
            return this.checkedItems.length > index;
        },

        // Section 3: Jalur Belajar Utama (4 Scenarios × 5 Steps)
        get currentLpScenario() {
            return this.lpScenarios[this.activeLpScenarioIdx] || this.lpScenarios[0];
        },

        get currentLpStep() {
            return this.currentLpScenario.steps[this.activeLpStepIdx] || this.currentLpScenario.steps[0];
        },

        get lpTrackPercent() {
            const total = this.currentLpScenario.steps.length;
            if (total <= 1) return 0;
            return (this.activeLpStepIdx / (total - 1)) * 100;
        },

        lpRouteUrl(key) {
            return this.lpRoutes[key] || '#';
        },

        lpSelectScenario(idx) {
            if (idx === this.activeLpScenarioIdx) return;
            this.activeLpScenarioIdx = idx;
            this.activeLpStepIdx = 0;
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        lpSelectStep(idx) {
            if (idx === this.activeLpStepIdx) return;
            this.activeLpStepIdx = idx;
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        lpStepPrev() {
            if (this.activeLpStepIdx > 0) {
                this.activeLpStepIdx -= 1;
                this.$nextTick(() => window.refreshLucideIcons?.());
            }
        },

        lpStepNext() {
            const max = this.currentLpScenario.steps.length - 1;
            if (this.activeLpStepIdx < max) {
                this.activeLpStepIdx += 1;
                this.$nextTick(() => window.refreshLucideIcons?.());
            }
        },

        // Section 4: Civic Quest Stage & Theater Modal
        get cqCurrentScenario() {
            if (this.cqActiveScenarioIdx === null) return null;
            return this.cqScenarios[this.cqActiveScenarioIdx] || null;
        },

        get cqCurrentStep() {
            if (!this.cqCurrentScenario) return null;
            return this.cqCurrentScenario.steps[this.cqStepIdx] || null;
        },

        get cqTelemetry() {
            let extraDays = 0;
            let extraCost = 0;
            let hasRisk = false;
            this.cqSessionAnswers.forEach((ans) => {
                extraDays += ans.daysAdded || 0;
                extraCost += ans.costAdded || 0;
                if (ans.riskTriggered) hasRisk = true;
            });
            return { extraDays, extraCost, hasRisk };
        },

        get cqOptimalCount() {
            return this.cqSessionAnswers.filter((a) => a.verdict === 'optimal').length;
        },

        cqNextIncompleteScenario() {
            const idx = this.cqScenarios.findIndex((s) => !this.cqCompletedIds.includes(s.id));
            return idx === -1 ? 0 : idx;
        },

        cqOpenTheater(scenarioIdx) {
            this.cqActiveScenarioIdx = scenarioIdx;
            this.cqStepIdx = 0;
            this.cqSelectedOptionIdx = null;
            this.cqIsDebrief = false;
            this.cqSessionAnswers = [];
            this.cqCopiedScript = false;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        cqCloseTheater() {
            this.cqActiveScenarioIdx = null;
            document.body.style.overflow = '';
        },

        cqChooseOption(optIdx) {
            if (this.cqSelectedOptionIdx !== null || this.cqIsDebrief || !this.cqCurrentStep) return;
            const chosen = this.cqCurrentStep.options[optIdx];
            if (!chosen) return;
            this.cqSelectedOptionIdx = optIdx;
            this.cqSessionAnswers = [...this.cqSessionAnswers, chosen];
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        cqProceedNext() {
            if (!this.cqCurrentScenario) return;
            if (this.cqStepIdx < this.cqCurrentScenario.steps.length - 1) {
                this.cqStepIdx += 1;
                this.cqSelectedOptionIdx = null;
            } else {
                this.cqIsDebrief = true;
                if (!this.cqCompletedIds.includes(this.cqCurrentScenario.id)) {
                    this.cqCompletedIds = [...this.cqCompletedIds, this.cqCurrentScenario.id];
                    writeCqCompleted(this.cqCompletedIds);
                }
            }
            this.$nextTick(() => {
                const body = document.getElementById('cqTheaterBody');
                if (body) body.scrollTop = 0;
                window.refreshLucideIcons?.();
            });
        },

        cqCopyDebriefScript() {
            const text = this.cqCurrentScenario?.debrief?.scriptText;
            if (!text) return;
            const markCopied = () => {
                this.cqCopiedScript = true;
                this.$nextTick(() => window.refreshLucideIcons?.());
                window.setTimeout(() => {
                    this.cqCopiedScript = false;
                    this.$nextTick(() => window.refreshLucideIcons?.());
                }, 2000);
            };
            if (navigator.clipboard?.writeText) {
                navigator.clipboard.writeText(text).then(markCopied).catch(() => {});
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    document.execCommand('copy');
                    markCopied();
                } catch (_) {}
                document.body.removeChild(textarea);
            }
        },

        resetAllProgress() {
            this.checkedItems = [];
            this.persist();
        },
    }));

    Alpine.data('sakpintuEducationDetail', (config) => ({
        slug: config.slug,
        isStudied: false,
        isSaved: false,
        tocOpenMobile: false,
        activeSection: 'kapan-diperlukan',

        init() {
            const data = readEduStorage();
            this.isStudied = data.studied.includes(this.slug);
            this.isSaved = data.saved.includes(this.slug);

            const hash = window.location.hash?.replace('#', '');
            if (hash) {
                this.activeSection = hash;
            }

            this.$nextTick(() => {
                window.refreshLucideIcons?.();

                const sectionIds = [
                    'kapan-diperlukan',
                    'langkah-praktis',
                    'checklist-berkas',
                    'kesalahan-umum',
                    'tips-keamanan',
                    'sumber-resmi',
                ];

                if (typeof IntersectionObserver !== 'undefined') {
                    const observer = new IntersectionObserver(
                        (entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    this.activeSection = entry.target.id;
                                }
                            });
                        },
                        { rootMargin: '-20% 0px -65% 0px', threshold: 0 }
                    );

                    sectionIds.forEach((id) => {
                        const el = document.getElementById(id);
                        if (el) observer.observe(el);
                    });
                }
            });
        },

        toggleStudied() {
            const data = readEduStorage();
            if (data.studied.includes(this.slug)) {
                data.studied = data.studied.filter((s) => s !== this.slug);
                this.isStudied = false;
            } else {
                data.studied = [...data.studied, this.slug];
                this.isStudied = true;
            }
            writeEduStorage(data);
        },

        toggleSaved() {
            const data = readEduStorage();
            if (data.saved.includes(this.slug)) {
                data.saved = data.saved.filter((s) => s !== this.slug);
                this.isSaved = false;
            } else {
                data.saved = [...data.saved, this.slug];
                this.isSaved = true;
            }
            writeEduStorage(data);
        },
    }));
}

if (typeof document !== 'undefined') {
    document.addEventListener('alpine:init', () => {
        if (window.Alpine) {
            registerEducationCenter(window.Alpine);
        }
    });
}
