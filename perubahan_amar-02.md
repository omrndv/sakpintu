# Catatan Perubahan #02 — Amar (`SAKPINTU`)

**Tanggal:** 8 Desember 2026  
**Untuk Rekan Tim:** Yossika & Nadiv  

Dokumen ini merangkum pembaruan **standar UI/UX, redesign Halaman Login (Desktop & No-Scroll Mobile), pembaruan Halaman Peta Layanan Publik (`/peta`), serta redesign Widget Chat & tombol pemicu Saka AI & CS** pada proyek **SAKPINTU** (Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js). Seluruh fungsi backend, routing, autentikasi CSRF, telemetri peta, suara/TTS, dan handoff Agen CS tetap dipertahankan normal.

---

## 1. Instalasi & Konfigurasi Skill UI/UX Pro Max
- Menambahkan paket `ui-ux-pro-max-cli` dan menginisialisasi koleksi skill desain di direktori `.agents/skills/` (`ui-ux-pro-max`, `ui-styling`, `design`, `design-system`, `brand`, `banner-design`, dan `slides`) sebagai acuan konsistensi visual, tipografi (`Plus Jakarta Sans` / `Inter`), aksesibilitas, dan sistem warna hijau emerald tua (`#0B5338` / `#0E6245`), mint lembut (`#EDF7F2` / `#E8F5EF`), serta permukaan putih bersih (`#FFFFFF`).

---

## 2. Redesign Halaman Login (Desktop & No-Scroll Mobile)
- **Tampilan Desktop — Split-Screen Card (`resources/views/pages/auth-login.blade.php`):**
  - Container utama terpusat (`rounded-3xl`, bayangan halus) di atas latar hijau mint muda (`#EDF7F2`).
  - **Kolom Kiri:** Logo **SAKPINTU** (`SATU PINTU LAYANAN PUBLIK`), headline bertingkat (*"Layanan publik, lebih mudah diakses."* + *"Informasi, lebih mudah dipahami."*), sub-deskripsi, 3 poin keunggulan horizontal dengan ikon garis minimalis, ornamen lengkung tipis dengan 3 badge ikon bulat mengambang, serta foto gedung instansi (`public/images/offices/mpp.jpg`) bernuansa hijau mint lembut di bagian bawah.
  - **Kolom Kanan:** Tombol pill interaktif **Mode Demo Cepat Instansi** (dengan popover 4 peran demo: CS/Moderator, Polisi/Propam, Pemda/Dukcapil, Super Admin), judul *"Selamat Datang di SAKPINTU"*, input *Email atau username* berikon amplop, input *Password* berikon gembok + toggle lihat/sembunyikan, tombol utama hijau emerald tua (**"Masuk ke Akun →"**), pemisah *"atau"*, tombol **"Masuk dengan Google"** (tetap terhubung ke OAuth / modal simulasi lokal), link **"Daftar Sekarang"**, serta tombol **"Kembali ke Beranda"**.
- **Optimasi Tampilan Mobile — Single Viewport / No-Scroll (`< 1024px`):**
  - Container mobile dikunci pada satu layar penuh (`h-dvh max-h-dvh overflow-hidden flex flex-col justify-between`) agar tidak perlu scroll di layar HP.
  - **Header Atas Kompak (~22% layar):** Gradasi mint lembut (`#E8F5EF` ke `#D8EFE4`), siluet gedung halus, 2 ikon mengambang samar (gedung & warga), logo **SAKPINTU**, dan tagline ringkas *"Layanan publik lebih mudah diakses & dipahami."*.
  - **Card Form Utama (~78% layar, `rounded-t-[28px]`):** Badge pill *Mode Demo Cepat Instansi* aksen amber/gold di kanan atas, judul rata kiri **"Masuk ke Akun"** + subjudul *"Silakan masuk untuk mengakses layanan publik"* (tanpa pengulangan teks `SAKPINTU`), input ber-border mint muda (`#D1E7DD`) dengan placeholder `"••••••••"` pada password, tombol aksi utama, tombol Google, link daftar, hingga **"Kembali ke Beranda"** seluruhnya terlihat utuh di dalam viewport.

---

## 3. Pembaruan Halaman Peta Layanan Publik (`/peta`)
- **Tata Letak Modern Berbasis Peta Interaktif (`resources/views/pages/maps.blade.php`, `resources/views/pages/partials/maps-panel-content.blade.php`, `resources/views/layouts/app.blade.php`):**
  - **Top Navbar Desktop:** Logo **SAKPINTU** (*Satu Akses Layanan Publik Terpadu*), navigasi `Beranda`, `Dompet Ajaib`, `Peta` (aktif hijau + garis bawah), `Layanan ▾`, `Edukasi`, tombol pill **Saka AI**, dropdown pemilih kota (`Semarang ▾`), tombol sinyal radar live, dan tombol hijau `Masuk` / profil user.
  - **Sidebar Kiri:** Search bar *"Cari instansi, layanan, atau lokasi..."* dengan autocomplete, 5 kartu kategori **Layanan Populer** (`SIM`, `Paspor`, `KTP`, `SKCK`, `NIB UMKM`), kartu **PERINGATAN LAPANGAN LIVE** (`• Live`), serta daftar **Instansi Terdekat** (ikon kategori, jarak format koma, badge status `Aman` / `Waspada` / `Ada Laporan` / `Berisiko Tinggi`, dan tombol *"Lihat semua instansi"*).
  - **Area Peta Interaktif & Floating Detail Card:** Kontrol mengambang `GPS Saya`, pemilih kota, tombol `Lapor Pungli`, bar filter 5 status (`Semua`, `Aman`, `Waspada`, `Ada Laporan`, `Berisiko Tinggi`), kontrol kanan (`Layer` Default/Satelit/3D, GPS, zoom `+`/`−`), papan navigasi turn-by-turn, serta **Floating Detail Card** saat instansi diklik (foto gedung, jarak, jam operasional, rating, tag layanan, tombol *"Lihat Detail"* untuk modal Denyut Loket Live, dan *"Rute ke Lokasi"*).
  - **Full-Height Map Canvas:** Menghapus 3 kartu informasi statis di bawah peta (`Peta Interaktif`, `Informasi Transparan`, `Laporan Mudah`) dan memperluas kanvas peta Leaflet mengisi penuh sampai batas bawah layar desktop (`lg:h-full lg:flex-1`) disertai pemanggilan `map.invalidateSize({ animate: false })` setelah inisialisasi agar tile peta langsung menyesuaikan tanpa celah abu-abu.
  - **Ikon Live Radar pada Top Navbar & Mobile Header:** Mengisi tombol indikator merah di sebelah dropdown kota `Semarang` dengan ikon SVG **sinyal live / broadcast radar** (`text-rose-600`), titik merah berdenyut (`bg-rose-500` + `animate-ping`), dan tooltip `title="Peringatan Lapangan Live"`.
  - **Responsivitas Mobile (`/peta`):** Header atas ringkas (menu hamburger, logo, tombol GPS/kota, pemicu ringkas Saka AI, tombol radar live, search bar), baris horizontal *Layanan Populer*, peta di tengah atas, bottom sheet putih (*Instansi Terdekat* + *Peringatan Lapangan Live*), serta **Bottom Navigation Bar** 5 tab (`Beranda`, `Peta`, `Layanan`, `Dompet`, `Akun`).

---

## 4. Redesign Widget Chat & Tombol Pemicu Saka AI & CS
- **Perbaikan Panel Chat Saka AI (`resources/views/components/live-chat-widget.blade.php`, `resources/css/app.css`):**
  - Memperlebar container modal chat menjadi `w-[460px] sm:w-[480px] max-w-[95vw]` (`rounded-2xl shadow-2xl`) agar seluruh elemen lega dan tidak bertabrakan.
  - **Header Utama (`#0B5338`):** Avatar bulat robot Saka dengan titik online `#22C55E`, judul utuh satu baris **"Saka · Asisten AI SAKPINTU"** + subjudul *"Asisten AI & Suara Aktif"*, serta 3 tombol aksi sejajar rapi di kanan (**Suara**, **Reset**, **Tutup `X`**).
  - **Bar Sub-Header Handoff CS (`#E8F5EF`):** Bar khusus di bawah header menampilkan ikon headset + *"Butuh bantuan langsung?"* di kiri dan tombol pill **"Alihkan ke Agen CS"** di kanan.
  - **Bubble Chat Ramah Semua Kalangan (`#F7F9F8`):** Bubble asisten putih bersih dengan label **"SAKA · ASISTEN AI"**, ukuran teks nyaman dibaca (`text-[15px] leading-[1.6] text-slate-800`), dan stempel waktu di kanan bawah; bubble pengguna rata kanan berwarna `#0B5338`.
  - **4 Pintasan Cepat 1 Baris Horizontal:** `Dompet hilang`, `Syarat SIM`, `Peta instansi`, dan `Lapor pungli` tampil rapi dalam satu baris (`overflow-x-auto no-scrollbar` dengan helper `.no-scrollbar` di `resources/css/app.css`).
  - **Input Bar Bawah:** Tombol mikrofon bulat besar (`w-11 h-11 bg-[#E8F5EF]`), input kapsul *"Tanya Saka AI atau tekan mic..."*, dan tombol kirim bulat solid hijau emerald tua (`w-11 h-11 bg-[#0B5338] opacity-100`).
- **Pemisahan Tombol Pemicu Saka AI Berdasarkan Halaman:**
  - **Halaman Beranda & Halaman Umum (Selain `/peta`):** Mengganti tombol lama berlapis bingkai hitam menjadi **Single Floating Pill Button** ramping (`rounded-full bg-[#0B5338] hover:bg-[#083F2A] shadow-lg`) bertuliskan **"Tanya Saka AI"** dengan avatar robot hijau `#10B981` + ikon gelombang suara di pojok kanan bawah (`fixed bottom-6 right-6 z-40`), serta menghapus tombol duplikat di navbar mobile `layouts/app.blade.php`.
  - **Khusus Halaman `/peta`:** Menyembunyikan tombol floating pojok kanan bawah dan memindahkannya ke **Top Navbar** tepat di sebelah kiri dropdown lokasi `Semarang` (`rounded-full bg-[#E8F5EF] border-[#BBF7D0] text-[#0B5338]`) pada desktop serta tombol ikon ringkas di header atas mobile, memicu panel chat yang sama melalui `@open-sakpintu-chat.window`.

---

## 5. Daftar File yang Dimodifikasi & Ditambahkan (Berdasarkan `git status`)

### File yang Dimodifikasi (`M`)
- **Views (Blade):**
  - `resources/views/pages/auth-login.blade.php` — Redesign halaman Login desktop split-screen & optimasi single-viewport no-scroll mobile.
  - `resources/views/pages/maps.blade.php` — Redesign halaman Peta `/peta`, full-height map canvas (penghapusan 3 kartu bawah + `invalidateSize()`), tombol navbar Saka AI, dan ikon live radar.
  - `resources/views/pages/partials/maps-panel-content.blade.php` — Pembaruan konten detail instansi & Denyut Loket Live sesuai tema emerald.
  - `resources/views/components/live-chat-widget.blade.php` — Redesign single floating pill button *"Tanya Saka AI"* (tersembunyi di `/peta`) dan redesign panel chat **Saka · Asisten AI SAKPINTU**.
  - `resources/views/layouts/app.blade.php` — Penyesuaian shell khusus route `/peta` dan penghapusan tombol duplikat Saka AI di header mobile umum.
- **Stylesheet & Scripts:**
  - `resources/css/app.css` — Penambahan helper `.no-scrollbar` untuk bar pintasan cepat chat.
  - `resources/js/dompet/wallet3d.js` *(perubahan lokal eksisting di working tree)*
  - `resources/js/maps-3d-overlay.js` *(perubahan lokal eksisting di working tree)*
- **Backend, Seeder & Test *(perubahan lokal eksisting di working tree)*:**
  - `app/Http/Controllers/MapController.php`
  - `database/seeders/PublicOfficeSeeder.php`
  - `tests/Feature/SakpintuUpdatesTest.php`

### File / Direktori Baru (`??`)
- **Skill UI/UX Pro Max & Desain:**
  - `.agents/skills/ui-ux-pro-max/`
  - `.agents/skills/ui-styling/`
  - `.agents/skills/design/`
  - `.agents/skills/design-system/`
  - `.agents/skills/brand/`
  - `.agents/skills/banner-design/`
  - `.agents/skills/slides/`
- **Aset Foto Instansi:**
  - `public/images/offices/imigrasi.jpg`
  - `public/images/offices/klinik.jpg`
  - `public/images/offices/polsek.jpg`
- **Dokumentasi:**
  - `perubahan_amar-02.md`

---

## 6. Verifikasi Build
- **Vite & Tailwind CSS v4 (`npm run build`):** Seluruh build produksi lulus tanpa error dan aset di `public/build/*` telah diperbarui.
- **Status Git:** Seluruh perubahan hanya disimpan secara lokal di working tree (belum di-`commit` maupun di-`push`) agar bisa ditinjau terlebih dahulu.
