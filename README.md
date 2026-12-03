# SAKPINTU — Sistem Asistensi Kesiapan Pelayanan Publik Terpadu

> *"Satu pintu sebelum ke loket — anti bolak-balik, anti pungli."*

**SAKPINTU** adalah aplikasi web **Civic Intelligence** untuk **TECHCOMFEST 2027 — Web Application Competition (Sub-Tema 1: Smart Governance & Public Service — SDG 16: Peace, Justice, and Strong Institutions)**.

## 4 Pilar Fitur Terintegrasi

1. **Diagnosa Kasus & Rantai Lintas-Instansi** (`/diagnosa`)
   - Membedah keluhan warga berbahasa alami (misal *"Dompet hilang isinya KTP, SIM C, dan STNK"*) menjadi urutan prasyarat antar-instansi (*SPKT Polsek → Disdukcapil → Satpas/Samsat*), dilengkapi checklist persisten, aturan kritis (seperti SIM lewat masa berlaku), dasar hukum resmi (UU/PP PNBP), dan tautan portal resmi pemerintah.
2. **Inspektor & Kompresor Berkas On-Device** (`/inspektor-berkas`)
   - Menganalisis ketajaman (*Laplacian blur variance*), pencahayaan, dan batas ukuran file (M-Paspor/IKD ≤ 200 KB, OSS/SKCK ≤ 500 KB) lengkap dengan **1-klik Kompres Siap Unggah** — berjalan **100% lokal di browser** tanpa pernah mengunggah foto KTP/KK ke server.
3. **Studio Surat Resmi A4** (`/studio-surat`)
   - *Split-screen editor* dengan pratinjau kertas A4 langsung (*Surat Pernyataan Kehilangan, Surat Kuasa, Domisili, Perubahan Data*) siap cetak / simpan PDF gratis.
4. **Radar Transparansi & Kalkulator Anti-Pungli** (`/radar-transparansi`)
   - Menghitung selisih dugaan pungli terhadap tarif resmi negara, menghasilkan **draft pengaduan siap salin ke SP4N-LAPOR!**, menampilkan indeks transparansi layanan, serta menerima laporan anonim warga & usulan pembaruan aturan berbasis database.

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.4), SQLite / MySQL, Eloquent MVC
- **Frontend:** PHP Blade, Tailwind CSS v4, Alpine.js, Lucide Icons
- **On-Device Vision:** HTML5 Canvas API (Laplacian Blur Detection & Iterative JPEG Compression)

## Menjalankan Secara Lokal

```bash
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve
```

## Skrip Demo Video 3 Menit (TECHCOMFEST 2027)

- **00:00 – 00:30 (Masalah Nyata):** Ceritakan kasus nyata *"Dompet hilang di perantauan (KTP, SIM C, STNK)"* — warga sering bolak-balik loket, ditolak karena foto buram/file kebesaran, dan rawan pungli.
- **00:30 – 01:15 (Diagnosa Lintas-Instansi):** Ketik kasus di *Command Search* Beranda → tunjukkan rantai otomatis 4 tahap (`STPLK → KTP-el Rp 0 → SIM C → STNK`), centang checklist, sorot dasar hukum UU 24/2013 & PP 76/2020.
- **01:15 – 01:55 (Inspektor Berkas & Studio Surat A4):** Klik *Cek Kualitas Berkas* → klik *Uji Sampel Buram/Besar* → tunjukkan deteksi blur & klik **Kompres Siap Unggah (≤ 200 KB)** (tekankan 100% on-device). Lanjut ke *Studio Surat* → klik *Isi data contoh* → tunjukkan pratinjau A4 live & tombol Cetak PDF.
- **01:55 – 02:45 (Radar Anti-Pungli):** Buka *Radar Anti-Pungli* → klik *Simulasi KTP Diminta Rp 150.000* → tunjukkan selisih pungli `+Rp 150.000` & salin draft SP4N-LAPOR! → kirim 1 laporan anonim live ke database dan tunjukkan indeks langsung terbarui.
- **02:45 – 03:00 (Penutup SDG 16):** Ringkas dampak nyata SAKPINTU untuk pelayanan publik yang efisien, transparan, dan bebas korupsi.
