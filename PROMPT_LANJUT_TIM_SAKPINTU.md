# PANDUAN & PROMPT LANJUTAN TIM — SAKPINTU

Dokumen ini berisi daftar pekerjaan lanjutan dan master prompt lengkap yang siap langsung dijalankan oleh rekan tim (termasuk **Amar** untuk redesign Peta) di atas kondisi terbaru repository **SAKPINTU** (setelah implementasi `GONG #4 Denyut Loket Live` dan `GONG #6 Titip Urus & Saka Bahasa Ibu`).

> **Catatan Penting Sebelum Memulai:**
> - Tetap jaga seluruh fitur yang sudah berjalan (`Saka AI + CS Widget Terpadu`, `Edukasi & Civic Quest`, `Denyut Loket Live`, `Titip Urus & Saka Bahasa Ibu`, `Auth Split /masuk & /daftar + Google Simulation`, `NIK Validation`).
> - Jangan hapus atribut `data-ai-guide="..."` yang dipakai Saka Spotlight Engine.
> - Selalu jalankan `npm run build`, `vendor/bin/pint --format agent`, dan `php artisan test` sebelum push.

---

## BAGIAN 1 — REDESIGN HALAMAN AUTENTIKASI (`/masuk` & `/daftar`)

```markdown
# REDESIGN SAKPINTU AUTHENTICATION PAGE — PREMIUM GOVTECH EDITORIAL

Lakukan redesign pada halaman Login dan Register (Signup) SAKPINTU (`resources/views/pages/auth-login.blade.php`, `resources/views/pages/auth-register.blade.php`, `resources/views/pages/partials/auth-showcase-panel.blade.php`).

## 1. TUJUAN UTAMA

Saya ingin meningkatkan kualitas visual halaman autentikasi SAKPINTU agar terlihat seperti produk GovTech profesional, modern, terpercaya, dan memiliki identitas desain yang kuat.

Kondisi saat ini:
- Panel kanan (form login) sebenarnya sudah bagus dan harus dipertahankan sebagai fondasi desain.
- Panel kiri masih terlihat seperti hasil generate AI karena menggunakan mockup dashboard generik, kartu statistik dummy, angka yang tidak memiliki konteks, serta komponen visual yang terlalu ramai.

Fokus utama redesign adalah PANEL KIRI.

Jangan melakukan redesign total tanpa alasan.

## 2. ARAH DESAIN

Gunakan pendekatan:
PREMIUM GOVTECH + EDITORIAL MINIMALISM.

Referensi karakter visual:
- Produk digital pemerintahan modern.
- Website SaaS premium.
- Editorial typography.
- Swiss-inspired minimal layout.
- Clean, elegant, human-centered design.

Karakter yang ingin dicapai:
- Profesional, Kredibel, Minimalis, Modern, Humanis, Tidak terlihat seperti template AI.

## 3. REDESIGN PANEL KIRI

HAPUS:
- Mockup dashboard yang sekarang.
- Kartu statistik seperti 96% bersih.
- Angka 24 loket yang tidak memiliki konteks.
- Tarif Rp0 dan data dummy lainnya.
- Komponen UI dekoratif yang tidak memiliki fungsi.
- Efek visual berlebihan.

GANTI DENGAN:

A. Brand identity
- Logo atau simbol SAKPINTU.
- Nama SAKPINTU.
- Label kecil "SATU PINTU LAYANAN PUBLIK".

B. Headline editorial:
"Layanan publik, lebih mudah diakses. Informasi, lebih mudah dipahami."
Buat headline dengan typography besar, proporsional, dan memiliki hierarchy yang jelas.

C. Supporting description:
"Satu ruang digital untuk mengakses panduan, memahami prosedur, dan memperoleh informasi resmi mengenai layanan publik."

D. Tiga value proposition:
1. Informasi dalam satu pintu.
2. Panduan prosedur yang jelas.
3. Transparansi layanan publik.
Gunakan ikon outline Lucide yang konsisten, sederhana, dan tidak berlebihan.

E. Visual identity:
Buat elemen visual abstrak yang menggambarkan:
- Integrasi layanan publik.
- Alur informasi.
- Koneksi antarinstansi.
- Sistem pelayanan digital.
Gunakan garis tipis, titik koneksi, geometri sederhana, dan komposisi editorial.
Visual harus terasa seperti bagian dari brand identity, bukan ilustrasi stok atau mockup dashboard buatan AI.

## 4. COLOR SYSTEM

Pertahankan karakter hijau SAKPINTU:
- Deep forest green: #073B2D
- Dark green: #062D23
- Emerald accent: #10B981
- Soft mint: #D1FAE5
- White: #FFFFFF
- Warm neutral: #F8F9F7
Jangan menggunakan terlalu banyak warna.

## 5. PANEL KANAN — PERTAHANKAN

Pertahankan:
- Form email & Password input + toggle visibility.
- Tombol Masuk ke Akun.
- Google authentication (`/auth/google/redirect`, `/auth/google/demo` modal).
- Link Daftar Sekarang (`/daftar`) & Link Beranda (`/`).
- Typography dan whitespace yang sudah nyaman.
Jangan menghilangkan fitur autentikasi yang sudah berjalan (termasuk auto-register warga dan validasi di `AuthController`).

## 6. HALAMAN SIGNUP / REGISTER

Buat halaman Register (`/daftar`) dengan design system yang sama:
- Panel kiri tetap menggunakan brand identity SAKPINTU.
- Panel kanan menampilkan form pendaftaran yang rapi.
- Gunakan headline sesuai konteks pendaftaran, misal: "Mulai akses layanan publik dalam satu ruang."
- Form mengikuti field yang sudah dibutuhkan sistem saat ini (Nama Lengkap, Email, Kata Sandi). Jangan mengarang field baru.
- Pastikan perpindahan Login ↔ Register terasa konsisten.

## 7. RESPONSIVE DESIGN

- Desktop: split layout 2 kolom (panel kiri 48–50%, kanan 50–52%, vertical alignment presisi, whitespace lega).
- Tablet: sesuaikan proporsi panel agar form tetap nyaman.
- Mobile: jangan memaksakan split layout desktop; tampilkan brand SAKPINTU secara ringkas di atas, form sebagai fokus utama, 0px horizontal overflow.

## 8. MODE DEMO

Pertahankan Mode Demo Cepat Instansi jika masih digunakan untuk pengujian/juri, tetapi desain ulang agar lebih rapi, ringkas, tidak mendominasi halaman, dan pastikan tidak memberikan akses tidak semestinya di production (ikuti guard environment existing di `AuthController`).

## 9. TECHNICAL CONSTRAINTS & FINAL CHECK

- Audit struktur `auth-login.blade.php`, `auth-register.blade.php`, `auth-showcase-panel.blade.php`, `AuthController.php`, dan `routes/web.php` sebelum coding.
- Pertahankan seluruh auth logic, validasi, Google login, routing, role-based access, DB schema, dan `SakpintuUpdatesTest.php`.
- Hindari dependency baru yang tidak diperlukan.
```

---

## BAGIAN 2 — PERBAIKAN SPESIFIK `/peta`, DATA ASLI INDONESIA & ASET `/dompet-ajaib`

Kerjakan poin-poin perbaikan operasional dan aset di bawah ini agar pengalaman warga benar-benar presisi dan berbasis data asli:

1. **Data Instansi Asli Seluruh Indonesia + Koordinat & Foto Lokasi Asli Google Maps:**
   - Perbarui `database/seeders/PublicOfficeSeeder.php` (dan foto lokal di `public/images/offices/`) dengan **data asli instansi layanan publik di berbagai kota/provinsi seluruh Indonesia** (tidak hanya 24 lokasi pilot di 5 kota).
   - Gunakan **koordinat latitude/longitude asli** yang akurat sesuai titik di Google Maps (Disdukcapil, MPP, Satpas SIM, Polres/Polsek, Samsat, Kantor Imigrasi) lengkap dengan alamat, jam operasional nyata, dan foto bangunan asli tiap lokasi (simpan secara lokal atau asset terverifikasi agar cepat dimuat & bebas broken link).
2. **Perbaikan Sinkronisasi Shortcut di Bawah Search Bar `/peta` (Bug Klik 2x):**
   - Perbaiki bug pada `/peta` (`resources/views/pages/maps.blade.php`) ketika pengguna mengklik chip shortcut di bawah search bar (misalnya **"Ingin buat SIM"**, **"Dompet hilang"**, **"Bikin Paspor"**): langkah berantai `Step 1 - 2 - 3` dan marker/rute di peta harus **langsung sinkron pada klik pertama** (jangan sampai harus diklik dua kali baru sinkron antara daftar step, pin peta, dan rute).
   - Pastikan state `journey`, `selectedOffice`, `renderMapPins()`, `drawJourneyRoute()`, dan sinkronisasi 3D MapLibre selesai bersih dalam satu siklus tanpa race condition.
3. **Pisahkan Tampilan `Mulai Navigasi` (Board/Overlay Khusus Rute & Moda):**
   - Saat pengguna menekan tombol **Mulai Navigasi**, buka tampilan/board/panel navigasi terpisah khusus (tetap berada di dalam board `/peta`, bukan menumpuk semua elemen detail kantor + form denyut + pilihan rute + live HUD di satu kotak yang sama).
   - Di dalam mode/popup **Mulai Navigasi** inilah pengguna memilih moda (**Motor / Mobil / Jalan Kaki**), melihat opsi rute, dan mengikuti petunjuk arah belokan secara fokus dan lega.
4. **Kontrol Peta: Tambah Reset Arah Utara & Hapus Duplikasi Tombol GPS:**
   - Tambahkan tombol **Reset Arah Utara (Compass / North Reset)** seperti di Google Maps (terutama saat peta diputar/dimiringkan di mode 3D MapLibre maupun orientasi peta, klik tombol langsung mereset bearing `0°` & pitch kembali rapi).
   - **Hapus duplikasi tombol `GPS Saya`:** tombol pusatkan GPS sudah ada di kontrol floating kanan bawah (`bottom-right`), sehingga tombol `GPS Saya` duplikat di bar kanan atas **dihapus** agar tampilan di atas peta lebih bersih.
5. **Update Aset Kartu Dokumen di `/dompet-ajaib`:**
   - Pada `http://127.0.0.1:8000/dompet-ajaib` (`resources/views/pages/dompet-ajaib.blade.php` & `resources/js/dompet-ajaib.js`), model 3D-nya sudah bagus — sekarang perbarui **aset tekstur/gambar kartunya** agar mengambil desain visual asli dokumen Indonesia (**e-KTP, SIM C, STNK, Kartu ATM/JKN**), **namun bagian foto wajah dan detail identitas sensitif (NIK, nama, alamat) wajib di-blur / disensor bersih sebagai contoh privasi** sehingga terlihat autentik sekaligus aman secara data.

---

## BAGIAN 3 — MASTER PROMPT UNTUK AMAR: REDESIGN PETA (`/peta`)

Prompt khusus berikut ditujukan untuk **Amar** guna mengeksekusi redesign UI/UX menyeluruh halaman `/peta` yang menyatu dengan perbaikan pada Bagian 2 serta fitur `Denyut Loket Live` yang sudah terpasang:

```markdown
# SAKPINTU — UI/UX REDESIGN & RESPONSIVE IMPLEMENTATION (HALAMAN PETA)

Bertindak sebagai Senior UI/UX Designer dan Senior Frontend Engineer. Lakukan evaluasi dan redesign menyeluruh terhadap halaman Peta interaktif SAKPINTU (`/peta`, `resources/views/pages/maps.blade.php`, `resources/views/pages/partials/maps-panel-content.blade.php`).

## 1. Tujuan Utama

Transformasikan tampilan peta SAKPINTU menjadi modern government-tech platform yang:
- Profesional dan terpercaya.
- Minimalis, bersih, dan mudah dipahami.
- User-friendly untuk masyarakat umum.
- Responsive di desktop, tablet, dan mobile.
- Memiliki hierarki informasi yang jelas.
- Mempertahankan seluruh fungsi existing (termasuk Denyut Loket Live, GPS tracking, OSRM routing, Radar 4 Warna, dan Mode 3D MapLibre).

## 2. Design Direction

Gunakan pendekatan:
- Modern SaaS Dashboard & Government Technology Platform.
- Clean UI dengan whitespace yang cukup.
- Inspirasi kualitas visual Apple Maps, Linear, dan aplikasi layanan publik modern, tanpa menyalin desainnya.

Color palette:
- Primary: Emerald / Dark Green (`#00703C` / `#005A30`).
- Background: White / Soft Slate (`#FAFAF7` / `#FFFFFF`).
- Text: Dark Slate (`#17191A` / `#4F5659`).
- Border: Light Gray.
- Status: Green, Amber, Red, dan Dark Slate.

Typography:
- Gunakan Plus Jakarta Sans / Inter.
- Heading tegas dan mudah dibaca, body text nyaman, hindari terlalu banyak variasi ukuran font.

## 3. Redesign Halaman Peta

Desktop:
- Navbar horizontal yang ringkas.
- Peta menjadi area utama.
- Sidebar kiri untuk pencarian dan daftar instansi.
- Search bar memiliki autocomplete.
- Quick action untuk SIM, KTP, Paspor, SKCK, dan NIB UMKM (pastikan sinkronisasi langsung pada klik pertama!).
- Live alert (`Peringatan Lapangan Live` / Denyut Loket) dipisahkan rapi dari daftar instansi.
- Filter marker (Radar 4 Warna) diletakkan bersih di atas peta.
- Floating map controls disusun rapi (tanpa duplikasi tombol GPS).
- Detail instansi menggunakan panel yang konsisten, dengan alur `Mulai Navigasi` di board/overlay tersendiri.

Mobile:
- Header compact.
- Search bar full width.
- Quick action berupa grid atau horizontal scroll tanpa overflow.
- Peta full width.
- Sidebar berubah menjadi draggable bottom sheet (pertahankan gestur `x-sheet-dismiss`).
- Bottom navigation konsisten untuk Beranda, Peta, Layanan, Dompet, dan Akun/Lainnya.
- Pastikan tombol dan interaksi nyaman digunakan dengan satu tangan (`min-h-[44px]`).
- Tidak boleh ada horizontal overflow.

## 4. Map Experience

Tingkatkan pengalaman penggunaan peta:
- Implementasikan marker clustering jika didukung library yang digunakan (`leaflet.markercluster` atau clustering terintegrasi bila kompatibel).
- Gunakan warna marker yang konsisten dengan status Radar 4 Warna & denyut live.
- Tambahkan legenda yang jelas.
- Berikan popup detail ketika marker diklik.
- Sediakan tombol GPS (cukup 1 titik di kontrol peta, tidak duplikat), zoom, layer (Default/Satelit/3D), Reset Arah Utara (Compass), dan reset location.
- Pastikan kontrol tidak bertabrakan dengan panel maupun layar mobile.

## 5. Institution Cards

Setiap card harus memiliki:
- Nama instansi.
- Kategori layanan.
- Jarak dari pengguna.
- Status operasional (antrean/blanko dari Denyut Loket Live).
- Status keamanan (Radar Pungli) jika tersedia.
- Tombol lihat detail.

Detail instansi dapat mencakup foto lokasi asli, alamat, jam operasional, layanan, kontak, dan tombol navigasi terpisah.

## 6. Responsive Requirements

Gunakan breakpoint:
- Mobile: `<640px`
- Tablet: `640–1023px`
- Desktop: `>=1024px`
- Wide: `>=1440px`
Jangan sekadar mengecilkan komponen desktop. Sesuaikan struktur dan interaksi pada setiap breakpoint.

## 7. Technical Constraints

Sebelum coding:
1. Audit struktur project (`maps.blade.php`, `maps-panel-content.blade.php`, `MapController.php`, `LoketPulseController.php`, `maps-3d-overlay.js`, `leaflet-bundle.js`, `registry.js`).
2. Identifikasi framework, library peta, routing, komponen, dan styling.
3. Identifikasi seluruh fungsi yang sudah berjalan.
4. Buat rencana perubahan singkat lalu langsung eksekusi.

Ketentuan:
- Jangan menghapus fitur existing (termasuk Denyut Loket Live `/api/loket-pulse`, filter radar, 3D overlay, dan `data-ai-guide` hook).
- Jangan mengganti API atau backend tanpa alasan teknis.
- Jangan menggunakan dummy data untuk menggantikan data produksi; gunakan koordinat & foto lokasi asli.
- Pertahankan seluruh integrasi dan autentikasi.
- Buat reusable components jika perlu, optimalkan performa peta, dan jaga accessibility.

## 8. Quality Assurance

Setelah implementasi:
- Tes desktop `1440px`, laptop `1366px`, tablet `768px`, dan mobile `390px` & `360px`.
- Tes seluruh tombol, shortcut quick action (1x klik langsung sinkron), filter, search autocomplete, GPS, Reset Arah Utara, mode `Mulai Navigasi`, dan Denyut Loket Live.
- Pastikan tidak ada layout overflow dan 0 console error.
- Jalankan `npm run build` & `php artisan test`.
```

---

## Ringkasan Pembagian Cek Sebelum Push Berikutnya
1. [ ] **Auth Redesign (`/masuk` & `/daftar`):** Panel kiri editorial GovTech (`#073B2D`, no AI dummy cards), konsisten Register, mobile clean, demo mode rapi.
2. [ ] **Data Asli Indonesia & Foto Lokasi:** Koordinat Google Maps asli seluruh Indonesia + foto bangunan asli di `PublicOfficeSeeder` & `public/images/offices/`.
3. [ ] **Perbaikan `/peta` + Redesign Amar:**
   - Shortcut di bawah search bar sinkron di klik ke-1.
   - `Mulai Navigasi` tampil di board/panel navigasi terpisah.
   - Tombol **Reset Arah Utara** aktif + hapus duplikat tombol `GPS Saya` di kanan atas.
   - Layout responsive `360px` / `390px` / `768px` / `1366px` / `1440px` bersih dengan `0px` overflow.
4. [ ] **Aset Kartu `/dompet-ajaib`:** Desain kartu e-KTP/SIM/STNK/ATM asli dengan wajah & identitas sensitif di-blur.
5. [ ] **Verifikasi Akhir:** `npm run build` + `vendor/bin/pint --format agent` + `php artisan test` lulus 100%.
