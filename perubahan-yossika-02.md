# Catatan Perubahan 02 — Yossika (`SAKPINTU`)

Dokumen ini merangkum seluruh pembaruan yang dikerjakan setelah menarik pembaruan tim di `origin/main` (`996bbc6 — feat(ui): redesign SAKPINTU warm editorial layout, split /masuk & /daftar, and add team changelog`). Seluruh perubahan mengikuti sistem desain **Warm Editorial Civic** (`#FAFAF7` / `#F2F1EC` / `#00703C`).

---

## 1. Implementasi Top 2 Fitur Super Gong

### A. GONG #4 — `Denyut Loket Live` (*Waze Birokrasi + Radar Blanko & Waktu Emas*)
Fitur intelijen kondisi lapangan berbasis laporan warga (*crowd telemetry*) dengan auto-decay **TTL 3 jam** dan verifikasi radius GPS (**Geofence ≤ 500 m**).

- **Database, Model & Service:**
  - `database/migrations/2026_12_08_000005_create_super_gong_tables.php` — Membuat tabel `loket_pulses` (`pulse_type`: `lancar`, `padat`, `blanko_habis`, `server_eror`, `ada_calo`; `wait_minutes`, `reporter_lat`, `reporter_lng`, `distance_meters`, `gps_verified`, `expires_at`).
  - `app/Models/LoketPulse.php` — Model + scope `active()` (hanya menghitung laporan yang belum kedaluwarsa).
  - `app/Services/LoketTelemetryService.php` — Merangkum status aktif per kantor (`status`, `status_label`, `tone`, `blanko_status`, `estimated_wait_minutes`, `active_reports`, `gps_verified_reports`), menghitung jarak Haversine meter, menghasilkan profil grafik batang **Waktu Emas Berangkat** (08.00–15.00), mencari **kantor alternatif sehat terdekat** di kota yang sama (*Auto-Reroute*), serta mengagregasi alert kota (`cityAlerts()`).
  - `database/seeders/SuperGongSeeder.php` — Seed kondisi awal realistis (Semarang: Disdukcapil berstatus *Blanko Habis* dengan saran pengalihan ke MPP Kota Semarang yang *Lancar 12 mnt*, serta Satpas berstatus *Antre Padat 48 mnt*) dan terdaftar di `database/seeders/DatabaseSeeder.php`.
- **Controller, API & Sinkronisasi Endpoint:**
  - `app/Http/Controllers/LoketPulseController.php` —
    - `GET /api/loket-pulse` (`loket.pulse.index`, throttle `60/mnt`)
    - `POST /api/loket-pulse` (`loket.pulse.store`, throttle `12/mnt`, validasi jarak GPS ≤ 500m, TTL 3 jam)
  - `app/Http/Controllers/MapController.php` — Memuat `initialAlerts` pada `GET /peta` serta menyertakan `telemetry` dan `alerts` pada `GET /api/peta/search`.
  - `app/Http/Controllers/SakpintuController.php` — Mengirim `loketAlerts` ke `/diagnosa`.
  - `app/Http/Controllers/AdminPortalController.php` — Mengirim `loketAlerts` lintas kota ke `/admin`.
- **UI & Pengalaman Lintas Halaman:**
  - **Peta (`/peta` — `resources/views/pages/maps.blade.php`, `resources/views/pages/partials/maps-panel-content.blade.php`, `resources/css/app.css`):**
    - Panel **Peringatan Lapangan Live** lengkap dengan tombol 1-ketuk *Alihkan ke MPP / Alternatif* (`rerouteToAlternative()`).
    - Cincin animasi `.loket-pulse-ring` pada marker kantor yang sedang mengalami gangguan aktif (mematuhi `prefers-reduced-motion`).
    - Kartu **Denyut Loket Live** di detail kantor terpilih: status loket, perkiraan menit tunggu, stok blanko, jumlah laporan + verifikasi GPS, grafik batang *Waktu Emas Berangkat*, serta **5 tombol Denyut 1-Ketuk** (`Lancar`, `Antre padat`, `Blanko habis`, `Server eror`, `Ada calo di sekitar loket`).
  - **Diagnosa (`/diagnosa` — `resources/views/pages/diagnose.blade.php`):** Menampilkan banner *Peringatan lapangan live* otomatis apabila layanan yang sedang didiagnosis bersinggungan dengan kantor yang sedang bermasalah (blanko habis/server eror).
  - **Portal Admin (`/admin` — `resources/views/pages/portal-admin.blade.php`):** Menambahkan panel *Denyut loket live: butuh perhatian instansi* untuk instansi & admin pemantau.

---

### B. GONG #6 — `Titip Urus & Saka Bahasa Ibu` (*Mode Lansia Kontras Tinggi + Bahasa Jawa/Sunda/Indonesia*)
Fitur inklusif bagi orang tua, lansia, atau anggota keluarga yang kurang terbiasa menggunakan aplikasi birokrasi: anak menyiapkan paket dari rumah, orang tua tinggal membuka tautan **tanpa perlu login**.

- **Database, Model & Controller:**
  - `database/migrations/2026_12_08_000005_create_super_gong_tables.php` — Membuat tabel `family_care_packets` (`token` unik, `creator_name`, `recipient_name`, `service_title`, `office_name`, `office_address`, `office_lat`, `office_lng`, `fee_label`, `legal_basis`, `language`, `checklist_items`, `family_phone`, `notes`, `last_ping_status`, `last_ping_at`).
  - `app/Models/FamilyCarePacket.php` — Termasuk generator skrip ramah lansia `regionalScripts()` untuk **Bahasa Jawa Krama (`jv`)**, **Bahasa Sunda Halus (`su`)**, dan **Bahasa Indonesia Ramah (`id`)**.
  - `app/Http/Controllers/FamilyCareController.php` & `routes/web.php`:
    - `POST /api/paket-keluarga` (`family.store`, throttle `15/mnt`) — Membuat paket siap loket & URL share WhatsApp.
    - `GET /paket-keluarga/{token}` (`family.show`) — Halaman khusus Mode Lansia tanpa login (tautan demo bawaan: `/paket-keluarga/demo-lansia-mpp`).
    - `POST /api/paket-keluarga/{token}/ping` (`family.ping`, throttle `20/mnt`) — Mencatat status `sudah_tiba` / `butuh_bantuan` & menyiapkan tautan pesan WhatsApp ke anak.
- **Tampilan Mode Lansia (`resources/views/pages/paket-keluarga.blade.php`):**
  - Pengalih bahasa **Jawa / Sunda / Indonesia** di kanan atas, tipografi besar kontras tinggi, checklist berkas sederhana, dan kartu **Suara Saka** (terhubung ke `/api/ai-assistant/tts` dengan fallback Web Speech API).
  - 3 tombol raksasa kontras tinggi: **Tunjukkan ke petugas** (dialog layar penuh huruf besar berisi tujuan permohonan, tarif resmi, dasar hukum, dan berkas), **Buka arah jalan** (tautan arah Google Maps), dan **Kabari anak saya** + **Saya butuh bantuan di loket**.
- **Titik Masuk Lintas Aplikasi:**
  - **Diagnosa (`/diagnosa`):** Form *Titip urus untuk orang tua atau keluarga* saat hasil diagnosa muncul, plus kartu pintasan *Lihat Contoh Mode Lansia* saat halaman awal masih kosong.
  - **Portal Warga (`/portal-warga` — `resources/views/pages/portal-warga.blade.php`):** Menambahkan tautan *Titip Urus · Mode Lansia Bahasa Ibu*.

---

## 2. Integrasi Saka Voice AI & Pembersihan Kode
- **Saka AI (`app/Http/Controllers/SakaAssistantController.php` & `resources/js/ai-guide/registry.js`):**
  - Menambahkan `/edukasi` dan `/paket-keluarga/demo-lansia-mpp` ke `ALLOWED_PATHS` serta mendaftarkan target spotlight (`peta-live-alerts`, `peta-denyut-card`, `diagnose-family-packet`, `family-voice-card`, `family-show-card`).
  - Menambahkan fallback rute/target bawaan ketika klien memanggil `/api/ai-assistant/chat` tanpa mengirim `registry`, serta intent pintar untuk kata kunci `lansia`/`orang tua`/`bahasa jawa`/`sunda` dan `blanko`/`denyut`/`antre`.
- **Format Kode & Pengujian:**
  - Menambahkan `tests/Feature/SuperGongFeaturesTest.php` (12 skenario test: telemetri peta, pulse geofence ≤ 500m & > 500m, validasi input, TTL kedaluwarsa, diagnosa alert, pembuatan & tampilan paket keluarga, ping anak, 3 skrip bahasa daerah, serta panduan Saka AI).
  - Merapikan format PHP dengan Laravel Pint (`AdminPortalController.php`, `AuthController.php`, `MapController.php`, `SakpintuController.php`, `CivicService.php`, `LocalChatBotService.php`).

---

## 3. Ringkasan File yang Dibuat & Diubah (Sesi 02)
- **File Baru:**
  - `app/Http/Controllers/LoketPulseController.php`
  - `app/Http/Controllers/FamilyCareController.php`
  - `app/Models/LoketPulse.php`
  - `app/Models/FamilyCarePacket.php`
  - `app/Services/LoketTelemetryService.php`
  - `database/migrations/2026_12_08_000005_create_super_gong_tables.php`
  - `database/seeders/SuperGongSeeder.php`
  - `resources/views/pages/paket-keluarga.blade.php`
  - `tests/Feature/SuperGongFeaturesTest.php`
  - `perubahan-yossika-02.md` & `PROMPT_LANJUT_TIM_SAKPINTU.md`
- **File Diubah:**
  - `routes/web.php`, `database/seeders/DatabaseSeeder.php`
  - `app/Http/Controllers/MapController.php`, `SakpintuController.php`, `AdminPortalController.php`, `SakaAssistantController.php`
  - `resources/views/pages/maps.blade.php`, `resources/views/pages/partials/maps-panel-content.blade.php`, `resources/views/pages/diagnose.blade.php`, `resources/views/pages/portal-admin.blade.php`, `resources/views/pages/portal-warga.blade.php`
  - `resources/css/app.css`, `resources/js/ai-guide/registry.js`

---

## 4. Hasil Verifikasi Sebelum Serah Terima ke Tim
- **Laravel Pint:** `passed`
- **Vite Production Build (`npm run build`):** `built in 1.14s`
- **PHPUnit (`php artisan test`):** **37/37 tests passed (`261 assertions`, `3974ms`)**
- **Live HTTP Checks (`http://127.0.0.1:8000`):** `/peta` (`200`), `/diagnosa?dokumen=ktp-hilang&kota=Semarang` (`200`), `/paket-keluarga/demo-lansia-mpp` (`200`), `/portal-warga` (`200`), `/api/loket-pulse?city=Semarang` (`200`).
