# Catatan Perubahan UI/UX & Refactor Frontend — SAKPINTU (Nadiv)

Dokumen ini merangkum seluruh perubahan desain, tata letak, pemisahan halaman autentikasi, perbaikan bug UI, dan pemasangan skill yang dilakukan pada sesi redesign frontend SAKPINTU. Ditulis sebagai panduan dan bahan sinkronisasi untuk seluruh anggota tim.

---

## 1. Latar Belakang & Arah Desain Baru

Sebelumnya, antarmuka SAKPINTU memiliki beberapa kendala utama:
- **Garis tepi tidak sejajar:** Header memakai `max-w-7xl` (`1280px`), sedangkan isi halaman dan footer memakai `max-w-6xl` (`1152px`), sehingga tepi kiri–kanan tampak meleset `48px` di desktop.
- **Margin & padding terlalu sempit (*rempet*):** Kartu, form, dan section terasa berdesakan, ditambah bug `0px` padding pada CTA banner bawah di desktop.
- **Tampilan masih terasa seperti template fintech generik:** Hero gelap dengan radial glow, lime neon `#A3E635`, 4 kartu miring melayang, heading `font-extrabold` (`800`), label `UPPERCASE` dengan tracking lebar, dan efek shimmer/spring berlebihan.
- **Halaman Masuk & Daftar masih digabung** dalam satu file Blade dengan tab switch.

### Sistem Desain SAKPINTU Sekarang (Warm Editorial Civic)
| Token / Aspek | Standar Baru |
|---|---|
| **Latar halaman (Canvas)** | `#FAFAF7` (kertas arsip hangat) |
| **Latar band pemisah** | `#F2F1EC` (warm stone) |
| **Kartu & permukaan** | `#FFFFFF` dengan hairline `border-[#17191A]/[0.08]` |
| **Teks utama / sekunder / muted** | `#17191A` / `#4F5659` / `#6E767A` |
| **Aksen tunggal instansi** | `#00703C` (hover `#005A30`, soft tint `#EAF4EE`) |
| **Container utama (sejajar penuh)** | `mx-auto max-w-7xl px-6 sm:px-10 lg:px-12` (`x=128..1312` di `1440px`) |
| **Tipografi** | `Plus Jakarta Sans` + `JetBrains Mono` (`tabular-nums`), bobot `400` / `500` / `600`, *Sentence case* tanpa titik akhir di headline |
| **Transisi & motion** | Halus `cubic-bezier(0.22, 1, 0.36, 1)`, lift kartu `2px`, tanpa shimmer glare / spring overshoot |

---

## 2. Skill Antigravity yang Dipasang

Dua skill baru dipasang di workspace agar standar desain tetap konsisten ke depannya:
- `.agents/skills/design-taste-frontend/` (dari `Leonxlnx/taste-skill`, lengkap dengan `SKILL.md`, `assets/`, `library/`, `references/`, `scripts/`)
- `.agents/skills/unslop/` (dari `heydamir/unslop`, lengkap dengan `SKILL.md`, `agents/`, `references/`, `scripts/`)

---

## 3. Perubahan Global CSS & Layout Utama

- **`resources/css/app.css`**
  - Memperbarui CSS theme tokens (`--color-canvas`, `--color-band`, `--color-ink`, `--color-ink-secondary`, `--color-ink-muted`, `--color-border`).
  - Memindahkan `.bg-paper`, `.bg-paper-band`, `.btn-gov` (`.btn-lime`), dan `.card-spring` ke dalam `@layer components` agar tidak lagi menimpa utilitas responsif Tailwind v4.
  - Menghapus shimmer glare `::after` dan animasi spring berlebihan pada tombol & kartu.
  - Menambahkan override `select.appearance-none` untuk dukungan lintas browser.
- **`resources/views/layouts/app.blade.php`**
  - Menyamakan latar body ke `#FAFAF7` dan tepi container header & footer ke `max-w-7xl px-6 sm:px-10 lg:px-12`.
  - Mengubah judul kolom footer menjadi *Sentence case* dan menampilkan kembali 4 kolom navigasi footer di viewport mobile (`390px`).

---

## 4. Ringkasan Perubahan Per Halaman

### A. Beranda (`/`) — `resources/views/pages/home.blade.php`
- **Hero split asimetris (terang editorial):** Mengganti hero gelap + 4 kartu miring + pill badge dengan layout 2 kolom lega — kiri berisi headline, search box diagnosa, dan 3 statistik ringkas; kanan berisi kartu pratinjau alur nyata *Dompet & KTP Hilang* (`Rp 0` / `Rp 75.000`) + 3 pintasan (`Cek berkas`, `Studio surat A4`, `Radar pungli`).
- **Fitur Utama (4 tab):** Menghapus duplikasi teks *"Estimasi Rute · 1 Hari Beres"*, menghapus teks overlay di atas foto, dan mengubah tab mobile menjadi grid 2×2 agar tidak terpotong di layar `390px`.
- **Peta Radar 4 Warna:** Merapikan ukuran pin dan memperbesar padding `fitBounds` sehingga pin `MPP`, `Dukcapil`, `Satpas`, dan `Polsek` tidak lagi saling menimpa.
- **Situasi Harian Warga (4 kartu):** Mengubah kartu dari teks-di-atas-foto gelap menjadi foto bersih di atas + konten lega `p-6` di bawah.
- **Closing CTA Banner:** Memperbaiki bug `0px` padding desktop (`sm:p-0`) menjadi `p-8 sm:p-12 lg:p-14` yang rapi dan proporsional.
- **Test contract:** Memperbarui assertion kelas CTA banner di `tests/Feature/SakpintuUpdatesTest.php`.

### B. Dompet Ajaib 3D (`/dompet-ajaib`) — `resources/views/pages/dompet-ajaib.blade.php`
- Menyamakan container ke `max-w-7xl px-6 sm:px-10 lg:px-12` di atas latar `#FAFAF7` (memperbaiki selisih `48px` terhadap header & footer).
- Merapikan top bar, HUD `Isi dompet`, dan stepper (`1. Dompet`, `2. Peta 3D`, `3. Satu Jempol`) ke dalam segmented control.
- Menyeragamkan kartu **Urutan ketergantungan** menjadi 3 baris konsisten (`judul → instansi & jam → tarif resmi`) sehingga tarif tidak lagi patah baris tidak merata.
- Menyelaraskan Fase 2 (Peta 3D), Fase 3 (Mode Satu Jempol), Fase 4, dan Modal *Bantu Saya* dengan sistem warna & spasi baru tanpa mengubah hook `data-ai-guide`, Three.js, atau MapLibre.

### C. Peta Instansi (`/peta`) — `resources/views/pages/maps.blade.php`
- Memberi inset lebih lega pada floating action bar kanan atas (`top-5 right-6`), menyelaraskan tombol `Lapor Pungli` ke `.btn-gov`, dan mengganti dropdown kota desktop dengan custom Alpine dropdown.

### D. Pusat Edukasi (`/edukasi` & `/edukasi/{slug}`)
- `resources/views/pages/edukasi/index.blade.php`
- `resources/views/pages/edukasi/show.blade.php`
- `resources/views/pages/edukasi/partials/learning-path.blade.php`
- `resources/views/pages/edukasi/partials/simulator.blade.php`
- `resources/views/pages/edukasi/partials/checklist-faq.blade.php`
- Menyamakan seluruh container ke `max-w-7xl px-6 sm:px-10 lg:px-12`, latar `#FAFAF7`/`#F2F1EC`, gap katalog `gap-6 lg:gap-8`, padding kartu `p-6`, dan bobot heading `font-semibold`.

### E. Diagnosa (`/diagnosa`) — `resources/views/pages/diagnose.blade.php`
- Memperlebar header band `#F2F1EC` (`py-8 sm:py-10 lg:py-12`), menyamakan container `max-w-7xl`, memperlebar grid 2 kolom (`gap-8 lg:gap-10`), dan mengganti dropdown `Wilayah` menjadi custom Alpine dropdown.

### F. Inspektor Berkas (`/inspektor-berkas`) — `resources/views/pages/inspector.blade.php`
- Menyamakan container `max-w-7xl`, memperlebar padding kartu preset (`p-6`), kotak upload (`p-6 sm:p-8`), dan panel hasil inspeksi (`p-6 sm:p-7`).

### G. Studio Surat A4 (`/studio-surat`) — `resources/views/pages/studio.blade.php`
- Menyamakan container `max-w-7xl`, memperlebar padding form & pemilih template (`p-6`), gap grid `gap-8 lg:gap-10`, dan tetap menjaga validasi input NIK 16 digit.

### H. Radar Transparansi (`/radar-transparansi`) — `resources/views/pages/radar.blade.php`
- Menyamakan container `max-w-7xl`, memperlebar header band, 3 kartu metrik (`Tarif resmi`, `Diminta`, `Status`), dan form kalkulator (`p-6 sm:p-8`).

### I. Pemisahan Halaman Masuk (`/masuk`) & Daftar (`/daftar`) — Layout Split 50/50 ala Sellora
- **`routes/web.php`:** Menambahkan route `GET /daftar` (`route('register')`) terpisah dari `GET /masuk` (`route('login')`).
- **`app/Http/Controllers/AuthController.php`:** Menambahkan method `showRegister()` untuk merender `pages.auth-register`.
- **`resources/views/pages/auth-login.blade.php` (`/masuk`):** Layout split 50/50 penuh — kolom kiri panel showcase berbingkai hijau tua, kolom kanan form login bersih (`max-w-[420px]`), toggle tampilkan/sembunyikan kata sandi, tombol Google OAuth, link **Daftar sekarang** → `/daftar`, dan kotak `Mode Demo Cepat Instansi (Khusus Pengujian / Juri)`.
- **`resources/views/pages/auth-register.blade.php` (`/daftar`):** Halaman pendaftaran warga tersendiri dengan form di kolom kanan (`Nama lengkap`, `Email`, `Kata sandi` min. 6 karakter), tombol Google OAuth, dan link **Masuk di sini** → `/masuk`.
- **`resources/views/pages/partials/auth-showcase-panel.blade.php`:** Panel kiri berbingkai hijau tua (`#072B1F`) menampilkan pratinjau dashboard *Alur Dompet & KTP Hilang*.
- **`resources/views/pages/partials/auth-google-modal.blade.php`:** Modal simulasi Google OAuth lokal yang dipakai bersama di `/masuk` dan `/daftar`.

---

## 5. Perbaikan Bug UI Penting

1. **Bug Panah Dropdown Kota (`Semarang ▼` / Panah Ganda `▼ ⌄`):**
   - Pada Chromium, elemen `<select>` bawaan tetap menggambar segitiga `▼` yang mepet dengan teks kota.
   - **Solusi:** Pemilih kota di `/dompet-ajaib`, `/diagnosa`, dan `/peta` (desktop) diganti dengan **custom Alpine.js dropdown** (pola yang sama dengan menu `Layanan` dan `Budi` di navbar) dengan 1 ikon Lucide `chevron-down` + centang aktif. Dropdown `<select>` form di Beranda dan Radar dibersihkan dari ikon ganda.
2. **Bug Cascade Tailwind v4 pada `.bg-paper-band`:**
   - Sebelumnya kelas unlayered `.bg-paper-band` mengalahkan utilitas `sm:bg-transparent`. Memindahkannya ke `@layer components` menyelesaikan konflik cascade.

---

## 6. Panduan Singkat untuk Anggota Tim

Jika menambah section atau halaman baru, ikuti konvensi berikut agar tetap konsisten:
1. **Container:** Selalu gunakan `mx-auto max-w-7xl px-6 sm:px-10 lg:px-12` (kecuali halaman full-bleed seperti peta `/peta` atau split auth `/masuk` & `/daftar`).
2. **Warna:** Gunakan `#FAFAF7` (canvas), `#F2F1EC` (band), `#FFFFFF` (kartu), `#17191A` (teks utama), `#4F5659` (teks sekunder), `#6E767A` (muted), dan `#00703C` (aksen utama). Hindari neon/glow/gradien warna-warni.
3. **Tipografi:** Maksimal `font-semibold` (`600`) untuk heading, gunakan *Sentence case*, dan `font-mono-num` (`tabular-nums`) untuk angka/tarif.
4. **Hook Saka AI:** Jangan menghapus atribut `data-ai-guide="..."` saat mengubah markup halaman.
5. **Build & Test sebelum commit/push:**
   ```bash
   npm run build
   php artisan test
   ```

---

## 7. Status Verifikasi Terakhir

- **`npm run build`:** Lulus (Vite production build sukses tanpa error).
- **`php artisan test`:** **25/25 test lulus** (`205 assertions`).
- **Verifikasi Browser (`1440×900` & `390×844`):**
  - Seluruh halaman utama (`/`, `/dompet-ajaib`, `/peta`, `/edukasi`, `/diagnosa`, `/inspektor-berkas`, `/studio-surat`, `/radar-transparansi`, `/masuk`, `/daftar`) dicek langsung — **HTTP 200**, **0 console error saat load**, **0 broken image**, **0px horizontal overflow**, dan tepi kiri–kanan sejajar penuh (`x=128..1312` di `1440px`).
