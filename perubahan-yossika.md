# Catatan Perubahan — Yossika (`SAKPINTU`)

Dokumen ini merangkum seluruh pembaruan **fitur, UI/UX, aksesibilitas, keamanan, performa, dan pengujian** yang dikerjakan setelah `git pull` dari commit terakhir di `origin/main` (`1dae359 — feat: add Dompet Ajaib 3D wallet, MapLibre 3D flythrough, live replan, and Mode Satu Jempol`).

---

## 1. Fitur Baru & Peningkatan Fungsional Utama

### A. Saka — Live Voice AI Co-Pilot & Agentic Guided Navigation
Asisten AI suara Bahasa Indonesia dua arah yang dapat berdiskusi sekaligus memandu layar pengguna lintas halaman secara otomatis.
- **UI Action & Route Registry (`resources/js/ai-guide/registry.js`):** Memetakan seluruh route utama SAKPINTU (termasuk `/edukasi`) dan `36+` elemen interaktif (`data-ai-guide`) di berbagai halaman Blade.
- **Pipeline Audio Live (`resources/js/ai-guide/voicePipeline.js`):**
  - Menangkap mikrofon secara real-time dengan Web Audio API (visualizer 7-bar hidup), mode *Push-to-Talk* & *Hands-Free Live Mode*, dukungan **Barge-In / Interrupt** (audio Saka otomatis berhenti saat pengguna mulai bicara).
  - Output suara Bahasa Indonesia natural melalui endpoint TTS backend (mendukung ElevenLabs / `gemini-3.8-flash-lite-tts` PCM-to-WAV) dengan fallback otomatis ke Web Speech Synthesis `id-ID`.
- **Interactive Spotlight Engine (`resources/js/ai-guide/spotlightEngine.js`):**
  - Backdrop dimming dengan **SVG Cutout / Hole** mengikuti posisi elemen target secara responsif, pulsing ring, panah penunjuk animasi, kartu instruksi langkah demi langkah, dan auto-advance saat pengguna mengklik elemen target.
  - Persisten lintas halaman via `sessionStorage` (`resources/js/ai-guide/sakaController.js`).
- **Backend AI Tool Calling (`app/Http/Controllers/SakaAssistantController.php` & `app/Services/GeminiService.php`):**
  - Endpoint `POST /api/ai-assistant/chat` dan `POST /api/ai-assistant/tts` (rate-limited `45/menit`).
  - Mendukung native Gemini `functionDeclarations` (`navigate_to_page`, `focus_and_highlight`, `run_guided_workflow`, `clear_guide`) dengan automatic multi-model failover (`gemini-3.5-flash-lite` → `gemini-3.1-flash-lite`) dan fallback lokal yang aman bila API key belum diatur.
- **Komponen Global (`resources/views/components/saka-live-assistant.blade.php`):** Avatar karakter 3D Liquid Glass dengan 5 ekspresi state (`idle`, `listening`, `thinking`, `speaking`, `guiding`), terpasang di layout publik dan Portal Warga.

### B. Pusat Edukasi Warga & Civic Quest (`/edukasi`)
Pusat pembelajaran layanan publik interaktif yang dapat diakses publik tanpa login untuk mengubah warga dari bingung prosedur menjadi siap mengambil tindakan di loket.
- **Routing:**
  - `GET /edukasi` (`edukasi.index`) — Halaman utama Pusat Edukasi.
  - `GET /edukasi/{slug}` (`edukasi.show`) — Halaman detail materi (mengembalikan `404` untuk slug tidak valid).
  - `GET /edukasii` → Redirect permanen `301` ke `/edukasi`.
- **Katalog 13 Modul Substantif (`config/education.php` & `app/Services/EducationCatalogService.php`):**
  - Administrasi Kependudukan (KTP-el, KK, KIA, Akta, Domisili), Layanan Kepolisian (SIM, SKCK, STPLK), Kendaraan/Samsat (STNK, BPKB, Pajak), Keimigrasian/Paspor, Perizinan Usaha (NIB/OSS), Panduan Dompet Hilang, Anti-Pungli & Hak Warga, Persiapan Foto & Berkas, Surat Resmi A4, Peta & Indeks Radar 4 Warna, Keamanan Digital (NIK/OTP/Phishing), Pengaduan & Pelacakan Tiket, serta Asisten Warga AI & CS.
  - Setiap modul memuat kapan diperlukan, langkah praktis, checklist berkas, kesalahan umum, tips keamanan, catatan batas cakupan jujur, sumber primer pemerintah, serta CTA terhubung langsung ke route aktual SAKPINTU.
- **Pencarian Nyata & Filter Kategori:** Debounced search terhadap judul, ringkasan, dan sinonim sehari-hari (`KTP hilang`, `buat SIM`, `biaya paspor`, `dompet hilang`, `lapor pungli`), filter kategori wrap responsif, counter `aria-live="polite"`, dan empty state dengan tombol reset.
- **Jalur Belajar 5 Tahap (*Persiapan sebelum ke loket*):** Dilengkapi progress bar dinamis yang tersinkronisasi dengan checklist kesiapan warga.
- **Civic Quest (Simulator Interaktif 3 Skenario):**
  - Skenario 1: *Dompet Hilang Lintas-Instansi*, Skenario 2: *Permintaan Biaya di Luar Tarif*, Skenario 3: *Foto Berkas Ditolak Portal Online*.
  - Menggunakan data sintetis (tanpa upload KTP/input NIK), stepper, alasan edukatif di setiap pilihan, tombol ulangi/reset, dan tombol next action ke fitur SAKPINTU terkait.
- **Checklist Kesiapan & FAQ Accordion Semantik:** Progres tersimpan lokal tanpa PII di `localStorage` (`sakpintu:education:v1`) dengan fallback aman bila storage nonaktif, tombol *Reset Progres*, dan FAQ accordion aksesibel (`aria-expanded`, `aria-controls`).
- **Signature Motion System (`.edu-page` di `resources/css/app.css` & `resources/js/edukasi.js`):** Ilustrasi hero SVG editorial orisinal (*Dokumen → Checklist → Loket → Perisai*) dengan animasi finite (~2,1 detik, tanpa loop mengganggu), reveal halus via IntersectionObserver, tetap terbaca jika JS dimatikan (Blade SSR), dan mematuhi `@media (prefers-reduced-motion: reduce)`.

### C. Upgrade Peta Instansi & Navigasi Live (`/peta`)
- **3 Mode Peta:** `Default` (OSM/Leaflet), `Satelit`, dan `3D` (MapLibre GL overlay di `resources/js/maps-3d-overlay.js`).
- **Alur Klik 2-Tahap yang Natural:** Klik pin/daftar instansi kini membuka popup + kartu detail lengkap (foto lokasi instansi di `public/images/offices/`, alamat, skor radar, jam layanan, dan pilihan moda **Motor / Mobil / Jalan Kaki**) terlebih dahulu; rute baru digambar setelah pengguna memilih moda atau menekan `Cek Rute` / `Mulai Navigasi`.
- **Ikon Motor Asli & Pergerakan GPS-Reaktif:** Mengganti ikon sepeda yang sebelumnya keliru menjadi vektor sepeda motor yang bergerak mengikuti perubahan koordinat GPS nyata (`watchPosition`) plus tombol opsional *Simulasi Gerak*.
- **Mobile-First Layout `/peta`:** Panel bawah mobile dimulai dalam kondisi ringkas (*minimized*) agar peta terlihat luas sejak awal, pencarian aman terhadap keyboard Android/iOS dengan *Saran Urusan Cepat*.

### D. Redesign Dashboard Portal Warga (`/portal-warga`) & Sesi Login Persisten
- **Tampilan Warga Modern:** Hero banner emerald yang bersih, kartu ringkasan status tiket, dan grid 6 kartu *Layanan Siap Pakai*.
- **Logo Gerbang Resmi SAKPINTU & Navigasi Halus:** Mengganti ikon placeholder `[S]` dengan logo gerbang resmi SAKPINTU yang membawa pengguna kembali ke landing page (`/`) dengan transisi halus (`sakpintuGo()`).
- **Sesi Login Persisten:** Pengguna yang sudah masuk tetap tercatat login saat kembali ke halaman publik; tombol `Masuk` otomatis berubah menjadi tombol akun dengan nama depan pengguna, dan akses ke `/masuk` saat sudah login otomatis mengarahkan ke dashboard sesuai role.

### E. Lembar Siap ke Loket & Traceable Cost Breakdown
- Peningkatan pada `/diagnosa` dan `/inspektor-berkas` agar warga memperoleh ringkasan kesiapan cetak dan rincian komponen biaya resmi yang dapat ditelusuri dasar hukumnya.

---

## 2. Pembaruan UI, Sistem Desain & UX Mobile/Desktop

- **Sistem Ikon 3D Bento & Liquid Glass (`resources/views/components/bento-icon.blade.php` & `.agents/skills/bento-3d-icons/SKILL.md`):**
  - Mengganti ikon polos/wireframe di kartu fitur utama, portal warga, navigasi mobile, inspektor berkas, dan halaman login menjadi 14 ikon SVG vektor berlapis (`linearGradient`, `radialGradient`, `feDropShadow`, kilap specular rim `rgba(255,255,255,0.85)`) di dalam *tinted squircles* berwarna semantik lembut.
  - Menghapus seluruh emoji jadul dan ikon `Sparkles` (`✨`) dari seluruh antarmuka.
- **Gestur Tutup Universal (`x-sheet-dismiss` di `resources/js/app.js`):** Seluruh bottom sheet dan modal mobile di berbagai halaman kini mendukung tutup lewat klik backdrop, klik tombol `×`/handle, gestur tarik/swipe ke bawah, maupun wheel overscroll.
- **Pembersihan Visual & Konsistensi Responsif (`360px`–`1280px+`, `0px` horizontal overflow):**
  - Menghilangkan kotak outline hitam bawaan browser pada seluruh kolom pencarian/input (`resources/css/app.css`).
  - Menghapus seluruh titik dekoratif di sebelah teks status/tombol (`• Chat`, `• Motor`, `• Hijau`, dll.).
  - Merapikan tata letak tombol `/masuk` di mobile, chip cepat di `/portal-warga/diagnosa`, serta posisi tombol Chat/Saka di viewport `1280x800`.

---

## 3. Keamanan, Stabilitas Backend & Integrasi

- **Otorisasi Bukti Tiket Privat (`app/Http/Controllers/CitizenPortalController.php`):** Stream bukti tiket (`/tiket/{ticket}/bukti`) dibatasi hanya untuk pemilik tiket, CS/Super Admin, atau instansi tujuan yang berwenang.
- **Proteksi Open-Redirect (`app/Http/Controllers/AuthController.php`):** Memastikan redirect pasca-login hanya mengarah ke path internal aplikasi yang aman.
- **Moderasi Laporan Radar Anonim (`app/Http/Controllers/SakpintuController.php`):** Memperketat validasi dan alur moderasi laporan warga pada `/radar-transparansi`.
- **Redirect Permanen `301`:** `/radar-pungli` → `/radar-transparansi` dan `/edukasii` → `/edukasi`.
- **Konfigurasi Lingkungan & Gemini (`config/services.php`, `.env.example`, `app/Services/GeminiService.php`):** Menambahkan dukungan konfigurasi model Gemini & TTS yang aman di sisi server tanpa membocorkan API key ke client.

---

## 4. Ringkasan File yang Dibuat & Diubah

- **Backend & Config:**
  - Baru: `app/Http/Controllers/SakaAssistantController.php`, `app/Http/Controllers/EducationController.php`, `app/Services/GeminiService.php`, `app/Services/EducationCatalogService.php`, `config/education.php`.
  - Diubah: `routes/web.php`, `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/ChatController.php`, `app/Http/Controllers/CitizenPortalController.php`, `app/Http/Controllers/DompetAjaibController.php`, `app/Http/Controllers/SakpintuController.php`, `app/Services/CivicDiagnosisService.php`, `app/Services/LocalChatBotService.php`, `config/app.php`, `config/services.php`, `database/seeders/DatabaseSeeder.php`, `.env.example`.
- **Frontend (Views, JS, CSS, Assets):**
  - Baru: `resources/views/components/bento-icon.blade.php`, `resources/views/components/saka-live-assistant.blade.php`, `resources/views/pages/edukasi/*`, `resources/views/pages/partials/*`, `resources/js/ai-guide/*`, `resources/js/edukasi.js`, `resources/js/leaflet-bundle.js`, `resources/js/maps-3d-overlay.js`, `public/images/offices/*`.
  - Diubah: `resources/css/app.css`, `resources/js/app.js`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/warga.blade.php`, `resources/views/components/live-chat-widget.blade.php`, `resources/views/pages/home.blade.php`, `resources/views/pages/maps.blade.php`, `resources/views/pages/diagnose.blade.php`, `resources/views/pages/dompet-ajaib.blade.php`, `resources/views/pages/inspector.blade.php`, `resources/views/pages/studio.blade.php`, `resources/views/pages/radar.blade.php`, `resources/views/pages/portal-warga.blade.php`, `resources/views/pages/portal-admin.blade.php`, `resources/views/pages/auth-login.blade.php`, `package.json`, `package-lock.json`, `vite.config.js`.
  - Dihapus: `resources/views/welcome.blade.php` (unused Laravel default view).
- **Tests & Dokumentasi:**
  - Baru: `tests/Feature/SakpintuCoreTest.php`, `tests/Feature/SakaAssistantTest.php`, `tests/Feature/EducationCenterTest.php`, `.agents/skills/bento-3d-icons/SKILL.md`, `perubahan-yossika.md`.
  - Diubah: `tests/Feature/ExampleTest.php`, `README.md`.

---

## 5. Hasil Verifikasi Sebelum Push

- **Vite Build (`npm run build`):** Lulus (`808ms`).
- **Code Style (`vendor/bin/pint --test`):** Lulus (`passed`).
- **Automated Tests (`php artisan test`):** **17/17 tests passed (136 assertions)** mencakup core routes, keamanan, Saka AI assistant, dan Pusat Edukasi Warga.
- **Live HTTP Verification (`http://127.0.0.1:8000`):** `/edukasi` (`200`), `/edukasii` (`301` → `/edukasi`), `/edukasi/administrasi-kependudukan` (`200`), `/edukasi/invalid-slug-test` (`404`).
