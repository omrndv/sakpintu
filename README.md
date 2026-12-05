# SAKPINTU — Satu Pintu Kesiapan Layanan Publik

> *"Satu pintu sebelum ke loket — anti bolak-balik, anti pungli."*

**SAKPINTU** adalah aplikasi web **Civic-Tech / Smart Governance** untuk warga Indonesia (semua kalangan umur: remaja hingga lansia), dikembangkan untuk **TECHCOMFEST 2027 — Web Application Competition (Sub-Tema 1: Smart Governance & Public Service — SDG 16: Peace, Justice, and Strong Institutions)**.

---

## Ringkasan Masalah yang Diselesaikan

1. **Bolak-balik antar instansi** karena warga tidak tahu urutan prasyarat lintas-instansi (contoh: dompet hilang harus ke Polsek → Dukcapil → Satpas → Samsat).
2. **Penolakan berkas di loket / portal online** karena foto buram, pencahayaan kurang, atau ukuran file melebihi batas (≤200 KB).
3. **Pungli & ketidakpastian tarif** di kantor layanan publik akibat kurangnya transparansi tarif resmi PNBP dan ketiadaan kanal pelaporan yang mudah dilacak.
4. **Hambatan aksesibilitas** bagi masyarakat umum & lansia terhadap situs birokrasi yang rumit.

---

## Fitur yang Sudah Dibangun Saat Ini (Fase 1 – Fase 3)

### 1. Diagnosa Kasus & Rantai Lintas-Instansi (`/diagnosa`)
- Pencarian bahasa alami (mis. *"Dompet hilang isinya KTP, SIM, STNK"* atau *"Bikin SIM baru"*).
- Menampilkan urutan tahap lintas-instansi, checklist syarat persisten, modal **"Lihat Contoh Berkas"**, dasar hukum resmi (UU/PP PNBP), dan tautan portal resmi.

### 2. Peta Instansi, Navigasi GPS & Radar Pungli 4 Warna (`/peta`)
- Peta interaktif **OpenStreetMap + Leaflet + OSRM road routing** dengan 24 instansi publik (Semarang, Jakarta, Bandung, Surabaya, Yogyakarta).
- Pencarian berbasis tujuan multi-stop (mis. *"ingin buat SIM"* → `1. Tes Kesehatan → 2. Uji Praktik → 3. Cetak SIM`).
- **Indeks Radar Pungli 4 Warna** di peta:
  - 🟢 **Hijau (90–100%)**: Bersih / bebas pungli
  - 🟡 **Kuning (70–89%)**: Waspada
  - 🔴 **Merah (40–69%)**: Rawan pungli
  - ⚫ **Hitam (<40%)**: Zona kritis pungli
- GPS akurasi tinggi + **Live Navigation HUD turn-by-turn** (`watchPosition`) bagi pengguna yang login.

### 3. Cek & Kompres Foto Berkas On-Device (`/inspektor-berkas`)
- Berjalan **100% lokal di browser** (HTML5 Canvas API, tanpa pernah mengunggah foto KTP/KK ke server).
- Mendeteksi ketajaman (*Laplacian blur variance*), pencahayaan, dan kompresi 1-klik siap unggah (≤200 KB / ≤500 KB).

### 4. Studio Surat Resmi A4 (`/studio-surat`)
- Editor interaktif dengan pratinjau kertas A4 real-time (*Surat Kehilangan, Surat Kuasa, Surat Domisili, Perubahan Data*) siap cetak / simpan PDF gratis.

### 5. Radar Anti-Pungli & Kalkulator Selisih Tarif (`/radar-transparansi`)
- Menghitung selisih dugaan pungli terhadap tarif resmi negara + generator draft laporan siap salin ke **SP4N-LAPOR!**.
- Tabel indeks kebersihan instansi & laporan warga.

### 6. Portal Warga (`/portal-warga`) & Portal Admin Multi-Role (`/admin`)
- **Portal Warga:** Sidebar desktop collapsible + **Bottom Bar Mobile**, akses seluruh layanan di dalam dashboard (`/portal-warga/peta`, `/diagnosa`, `/berkas`, `/surat`, `/radar`), kirim tiket laporan pungli (dengan unggah bukti foto opsional), dan lacak status tiket (`SKP-2026-XXXX`).
- **Portal Admin Multi-Role:** Sidebar dark collapsible + Bottom Bar Mobile, mendukung 4 role:
  - `citizen` (Warga)
  - `cs` (Customer Service — verifikasi tiket sebelum memperbarui skor peta anti-spam, serta membalas Live Chat warga)
  - `agency` (Instansi: Kepolisian/Propam, Pemda/Inspektorat, Imigrasi, Ombudsman — menindaklanjuti tiket terverifikasi)
  - `super_admin` (Kelola 24 instansi radar peta, filter kota/warna, dan manajemen role akun)

### 7. Live Chat Asisten AI → CS Manusia (Handover ala Shopee)
- Widget Live Chat AJAX polling (`2.5s`) yang diawali bot AI lokal (`LocalChatBotService`, siap di-swap ke Gemini API) dengan tombol eskalasi **"Chat dengan Agen (CS Manusia)"** langsung ke konsol CS di `/admin`.

### 8. Pusat Edukasi Warga & Civic Quest (`/edukasi`)
- **Route publik tanpa login:** `/edukasi` (`edukasi.index`), `/edukasi/{slug}` (`edukasi.show`, mengembalikan `404` untuk slug tidak valid), serta redirect permanen `/edukasii` → `/edukasi`.
- **Sumber data terstruktur:** Seluruh 13 modul materi, jalur belajar 5 tahap, simulator Civic Quest (3 skenario data sintetis), checklist kesiapan, FAQ, dan daftar rujukan resmi dikelola terpusat di `config/education.php` dan `app/Services/EducationCatalogService.php`.
- **Motion & Aksesibilitas:** Koreografi SVG hero finite (berhenti otomatis tanpa loop) serta reveal ringan yang di-scope pada `.edu-page`, menghormati `prefers-reduced-motion: reduce`, tetap terbaca tanpa JavaScript (Blade SSR), dan menyimpan progres lokal tanpa PII di `localStorage` (`sakpintu:education:v1`).
- **Pengujian:** Jalankan `php artisan test --filter=EducationCenterTest` untuk memverifikasi route publik, redirect `/edukasii`, detail modul, slug tidak valid (`404`), dan integrasi navigasi/CTA.

---

## Design System & UX

- **Palet Warna (GOV.UK Modern — Ramah Semua Umur 15–70 Tahun):**
  - Canvas Utama: `#FFFFFF` (Putih Murni)
  - Surface / Band: `#F3F2F1` (Abu Terang Netral)
  - Teks Utama: `#0B0C0C` (Hitam Pekat — WCAG AAA 19.6:1)
  - Primary CTA: `#00703C` (Hijau GOV.UK, hover `#005A30`, tint `#E6F4EC`)
  - Info / Link Accent: `#1D70B8` (Biru GOV.UK)
  - Focus Ring Aksesibilitas: `#FFDD00` + outline `#0B0C0C`
- **Navigasi Responsif:** Collapsible desktop sidebar pada kedua dashboard + Fixed Bottom Bar pada tampilan mobile (tanpa hamburger drawer di dashboard).
- **Timezone:** `Asia/Jakarta` (WIB, `+07:00`), Locale `id`.

---

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.4+), SQLite / MySQL, Eloquent MVC
- **Frontend:** Blade Templates, Tailwind CSS v4, Alpine.js, Lucide Icons (tree-shaken via Vite)
- **Maps & Routing:** Leaflet.js, OpenStreetMap, OSRM Public Routing API
- **Client-Side Processing:** HTML5 Canvas API (Laplacian Blur Detection & Iterative JPEG Compression)

---

## Akun Demo Lokal (`php artisan db:seed`)

Password semua akun demo: `password`

| Role | Email | Akses Utama |
|---|---|---|
| Warga | `warga@sakpintu.id` | Dashboard Warga, Navigasi Live, Buat & Lacak Tiket |
| Customer Service | `cs@sakpintu.id` | Verifikasi Tiket & Konsol Live Chat CS |
| Instansi Kepolisian | `polisi@sakpintu.id` | Tindak Lanjut Tiket Instansi Kepolisian |
| Instansi Pemda | `pemda@sakpintu.id` | Tindak Lanjut Tiket Instansi Pemda |
| Super Admin | `admin@sakpintu.id` | Semua Fitur + Kelola Radar 24 Instansi & Role User |

---

## Menjalankan Secara Lokal

```bash
composer install
npm install
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

> Catatan: Jalankan `php artisan serve` dan `npm run dev` di terminal terpisah.

---

## Tantangan / Fokus Pengembangan Berikutnya

Saat ini fitur inti sudah berjalan lengkap, namun sedang mencari **1–2 "Fitur GONG" (Killer Feature)** yang benar-benar **tidak bisa digantikan oleh sekadar mencari di Google atau bertanya ke ChatGPT**, agar SAKPINTU punya nilai pembeda kuat di lomba **TECHCOMFEST 2027** dan bermanfaat nyata bagi warga Indonesia lintas generasi.
