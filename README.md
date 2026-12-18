# SAKPINTU - Satu Pintu Kesiapan Layanan Publik

> *"Satu pintu sebelum ke loket: anti bolak-balik, anti pungli."*

**SAKPINTU** adalah platform web **Civic-Tech & Smart Governance** bagi warga Indonesia lintas generasi (remaja hingga lansia) yang dikembangkan untuk **TECHCOMFEST 2027: Web Application Competition (Sub-Tema 1: Smart Governance & Public Service, selaras SDG 16: Peace, Justice, and Strong Institutions)**.

- **Live Demo:** [https://sakpintu.my.id](https://sakpintu.my.id)
- **Fokus Dampak:** Menutup celah informasi sebelum warga datang ke loket fisik melalui urutan prasyarat lintas-instansi, validasi berkas *on-device* tanpa unggah server, radar transparansi tarif 4 warna, dan pemandu suara AI yang ramah lansia.

---

## 1. Latar Belakang & Masalah Nyata

1. **Bolak-balik antar instansi:** Warga sering ditolak di loket karena tidak mengetahui rantai prasyarat lintas-instansi (contoh: dompet hilang wajib berurutan ke Polsek -> Dukcapil -> Satpas -> Samsat).
2. **Penolakan berkas digital:** Foto KTP/KK sering gagal unggah di portal resmi (M-Paspor, IKD, Presisi) karena buram, kurang cahaya, atau ukuran file melebihi batas (<=200 KB).
3. **Ketidakpastian tarif & risiko pungli:** Kurangnya rujukan tarif resmi PNBP per layanan dan minimnya kanal pelaporan warga yang terverifikasi serta mudah dilacak.
4. **Kesenjangan aksesibilitas:** Portal birokrasi umumnya padat teks dan kurang ramah bagi pengguna awam maupun lansia.

---

## 2. Solusi & Fitur Unggulan (Nilai Pembeda Lomba)

### A. Simulasi Alur "Dompet Ajaib 3D" (`/dompet-ajaib`)
- Interaksi visual 3D (dengan *fallback* Mode Ringkas 2D) untuk memilih kartu/dokumen yang hilang (e-KTP, SIM, STNK, ATM) tanpa mengetik.
- Otomatis menyusun urutan kantor lintas-instansi, estimasi waktu berangkat/jam istirahat loket, dasar hukum, serta rute alternatif jika loket tutup.

### B. Diagnosa Syarat & Rantai Lintas-Instansi (`/diagnosa`)
- Pencarian bahasa alami (mis. *"Dompet hilang isinya KTP, SIM, STNK"* atau *"Bikin Paspor baru"*).
- Menampilkan tahapan berurutan, checklist berkas persisten, rujukan resmi UU/PP PNBP, serta peringatan kendala loket terkini (*Denyut Loket Live*).

### C. Peta Instansi, Navigasi GPS & Radar Pungli 4 Warna (`/peta`)
- Peta interaktif **OpenStreetMap + Leaflet + OSRM Routing** dengan mode **3D Diorama & 3D Real City (MapLibre GL + Three.js)** yang dimuat secara *lazy on-demand*.
- **Radar Transparansi 4 Warna** berbasis laporan warga terverifikasi:
  - **Hijau (90-100%):** Aman / bersih pungli
  - **Kuning (70-89%):** Waspada
  - **Merah (40-69%):** Rawan / ada laporan
  - **Hitam (<40%):** Zona kritis
- Dilengkapi pencarian berbasis tujuan multi-stop, info *Denyut Loket Live* (blanko habis, server gangguan, antre padat), dan navigasi *turn-by-turn*.

### D. Inspektor Berkas On-Device (`/inspektor-berkas`) & Studio Surat A4 (`/studio-surat`)
- **Privasi 100% lokal di browser:** Deteksi ketajaman (*Laplacian blur variance*), pencahayaan, dan kompresi 1-klik ke <=200 KB / <=500 KB via HTML5 Canvas API tanpa pernah mengirim foto KTP/KK ke server.
- **Studio Surat Resmi A4:** Generator surat siap cetak/PDF gratis (*Surat Kehilangan, Surat Kuasa, Surat Domisili, Perubahan Data*).

### E. Radar Anti-Pungli (`/radar-transparansi`) & Paket Keluarga (`/paket-keluarga/{token}`)
- Kalkulator selisih tarif terhadap PNBP resmi + pembuat draft laporan siap salin ke **SP4N-LAPOR!**.
- Fitur **Titip Urus / Paket Keluarga** tanpa login yang ramah lansia (teks besar, panduan audio, dan tombol kabar cepat WhatsApp ke keluarga).

### F. Asisten Suara AI "Saka" & Eskalasi Live Chat CS
- Pemandu suara Bahasa Indonesia dengan *guided spotlight* lintas halaman (Gemini Tool Calling + Neural TTS dengan *fallback* lokal).
- Mendukung eskalasi langsung ke petugas **CS Manusia** lewat konsol Live Chat di Portal Admin.

### G. Pusat Edukasi Warga & Civic Quest (`/edukasi`)
- 13 modul layanan publik terstruktur, jalur belajar 5 tahap, dan 3 simulator kasus interaktif (*Civic Quest*) yang dapat diakses gratis tanpa login.

### H. Portal Warga (`/portal-warga`) & Portal Admin Multi-Role (`/admin`)
- **Portal Warga:** Mode Lansia (pengaturan skala huruf 90%-140% + kontras tinggi), pelaporan pungli dengan unggah bukti terproteksi, dan pelacakan tiket (`SKP-2026-XXXX`).
- **Portal Admin Multi-Role:** Memisahkan hak akses `super_admin`, `cs` (verifikasi tiket anti-spam & Live Chat), dan `agency` (Kepolisian/Propam, Pemda/Inspektorat, Imigrasi, Ombudsman) lengkap dengan log audit dan laporan eksekutif.

---

## 3. Alur Demo Penjurian (3 Menit)

1. **Beranda (`/`):** Ketik *"KTP hilang"* pada kolom pencarian atau klik **Simulasi Urutan Dokumen** (`/dompet-ajaib`) untuk melihat penyusunan otomatis urutan Polsek -> Dukcapil -> Satpas.
2. **Peta & Radar 4 Warna (`/peta`):** Pilih kota (mis. Semarang), bandingkan skor kebersihan instansi, cek *Denyut Loket*, dan coba tombol **Mode 3D**.
3. **Cek Berkas & Surat A4 (`/inspektor-berkas`, `/studio-surat`):** Uji deteksi blur & kompresi foto <=200 KB langsung di browser, lalu cetak pratinjau Surat Kehilangan A4.
4. **Saka AI & Edukasi (`/edukasi`):** Buka tombol **Tanya Saka AI** di kanan bawah atau coba simulator *Civic Quest*.
5. **Alur Pelaporan End-to-End (`/masuk`):** Gunakan tombol **Akses Cepat Demo Juri** untuk berpindah peran antara **Warga** (buat tiket) -> **CS** (verifikasi & Live Chat) -> **Instansi** (tindak lanjut) -> **Super Admin** (kelola radar & moderasi).

---

## 4. Arsitektur & Teknologi

- **Backend:** Laravel 13 (PHP 8.3+), SQLite (WAL mode) / MySQL, Eloquent MVC, Policy & Role Middleware, Cache otomatis dengan invalidasi model.
- **Frontend:** Blade SSR, Tailwind CSS v4, Alpine.js, Vite 8 (*code-splitting* & *lazy dynamic import* untuk Leaflet, MapLibre GL, dan Three.js), Lucide Icons.
- **Pemetaan & 3D:** Leaflet.js, OpenStreetMap, OSRM Routing API, MapLibre GL, Three.js.
- **Privasi & Keamanan:** Pemrosesan foto 100% *client-side* (HTML5 Canvas), proteksi CSRF & rate limiting pada seluruh endpoint publik, *security headers* (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`), serta pembatasan akses file bukti tiket lewat `PungliTicketPolicy`.
- **Optimasi Performa:** Aset gambar terkompresi WebP, *immutable HTTP caching* di `public/.htaccess`, *lazy-loading* peta & engine 3D, serta caching konfigurasi/instansi.

---

## 5. Akun Demo Penjurian

Jika `php artisan db:seed` dijalankan (atau melalui tombol Demo Juri di `/masuk`), seluruh akun demo memakai password `password`:

| Peran | Email | Akses Utama |
| :--- | :--- | :--- |
| Warga | `warga@sakpintu.id` | Dashboard Warga, Mode Lansia, Buat & Lacak Tiket |
| Customer Service | `cs@sakpintu.id` | Verifikasi Tiket Anti-Spam & Konsol Live Chat CS |
| Instansi Kepolisian | `polisi@sakpintu.id` | Tindak Lanjut Tiket Terverifikasi (Kepolisian) |
| Instansi Pemda | `pemda@sakpintu.id` | Tindak Lanjut Tiket Terverifikasi (Pemda) |
| Super Admin | `admin@sakpintu.id` | Moderasi, Kelola Radar Instansi, Konten, Audit & Pengaturan |

---

## 6. Instalasi & Pengujian Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Untuk verifikasi pengujian otomatis:

```bash
php artisan test
```
