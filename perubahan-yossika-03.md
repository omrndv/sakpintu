# Catatan Perubahan 03 — Yossika (`SAKPINTU`)

Dokumen ini merangkum pembaruan yang dikerjakan pada branch `project-grand-champion` (commit `a74ebf5`, merge `7acbab7`, dan commit `83e77fe`).

---

## 1. Upgrade `/peta` — Pencarian Layanan Publik, Peta 3D/Diorama, & Foto Asli Instansi (`a74ebf5` & `83e77fe`)

- **Backend, Service & Data Instansi:**
  - `app/Services/PublicServiceSearchService.php` — Deteksi intent layanan publik berbahasa Indonesia alami (KTP baru/hilang/rusak/pindah, SIM baru/perpanjang, Paspor, SKCK, NIB, dompet hilang), deteksi kota otomatis dari kueri, klarifikasi 1-klik, dan penyusun alur multi-tahap (`buildJourney()`).
  - `app/Services/GooglePlacesService.php` & `app/Contracts/PlaceProviderInterface.php` — Adapter server-side **Google Maps Platform Places API (New)** dengan `X-Goog-FieldMask` eksplisit, streaming foto *on-demand* lewat `/api/peta/place-photo`, dan fallback aman ke data terkurasi lokal bila API key belum diaktifkan.
  - `app/Services/WikimediaCommonsPhotoService.php`, `database/data/wikimedia_office_photos.php`, & `public/images/offices/real/` (21 foto asli instansi lintas kota).
  - `app/Console/Commands/SyncGooglePlaceIdsCommand.php` & `app/Console/Commands/SyncWikimediaPhotosCommand.php` — Command Artisan untuk sinkronisasi `provider_place_id` dan foto instansi.
  - `database/migrations/2026_12_17_000007_add_metadata_columns_to_public_offices_table.php` & `database/migrations/2026_12_17_000008_add_photo_columns_to_public_offices_table.php` — Tambahan kolom metadata & foto pada `public_offices`.
  - `app/Http/Controllers/MapController.php`, `app/Models/PublicOffice.php`, `database/seeders/PublicOfficeSeeder.php`, `config/services.php`, `.env.example`, `routes/web.php` — Perluasan cakupan kota seluruh Indonesia, endpoint `GET /api/peta/place-photo` dan `GET /api/peta/office/{office}/live-place`, serta kompatibilitas `journeyForQuery()` untuk alur `/diagnosa`.
- **Frontend & Komponen `/peta`:**
  - `resources/views/pages/maps.blade.php` & `resources/views/pages/partials/maps-panel-content.blade.php` — Pembaruan UX pencarian, filter kategori/radar, panel detail instansi, alur tahap layanan, dan integrasi mode peta 2D/3D.
  - `resources/js/maps-3d-overlay.js`, `resources/js/maps-3d-diorama.js`, `resources/js/maps-3d-real.js`, `resources/js/maps-3d-scene.js` — Visualisasi peta 3D & diorama interaktif.
  - `resources/views/components/peta/` (`place-skeleton.blade.php`, `service-icon.blade.php`, `status-legend.blade.php`) & `resources/views/components/bento-icon.blade.php`.
- **Pengujian:**
  - `tests/Feature/PublicServiceMapFlowTest.php` — 8 test skenario pencarian `/peta`, deteksi kota, alur multi-tahap, dan fallback Google Places.

---

## 2. Mobile Bottom Dock, Footer, & Polish UI Lintas Halaman (`a74ebf5` & `83e77fe`)

- **Navigasi Mobile & Footer Terpadu:**
  - `resources/views/components/mobile-bottom-dock.blade.php` & `resources/views/components/site-footer.blade.php` — Komponen dock navigasi mobile bergaya liquid-glass collapsible dan footer terpadu di `resources/views/layouts/app.blade.php` serta `resources/views/layouts/warga.blade.php`.
- **Animasi GSAP, Parallax & Onboarding Portal Warga:**
  - `resources/js/global-gsap.js`, `resources/js/home-gsap.js`, `resources/js/hero-officer-parallax.js`, `vite.config.js` — Animasi scroll/transisi GSAP dan efek parallax pada landing page & halaman utama.
  - `resources/js/warga-onboarding-tour.js` & `resources/views/components/warga-onboarding-tour.blade.php` — Tur panduan interaktif untuk pengguna Portal Warga.
- **Polish Halaman & Aset Visual:**
  - Pembaruan tampilan dan aset pada `home.blade.php`, `dompet-ajaib.blade.php` (`resources/js/dompet-ajaib.js`), `diagnose.blade.php`, `edukasi/*` (`config/education.php`, `resources/js/edukasi.js`), `inspector.blade.php`, `paket-keluarga.blade.php`, `radar.blade.php`, `studio.blade.php`, serta `warga/*` (`overview`, `tickets`, `edukasi`, `edukasi-show`, `create`).
  - Tambahan aset gambar di `public/images/sakpintu/` (`edu-berkas.jpg`, `edu-dompet.jpg`, `edu-keamanan.jpg`, `edu-peta.jpg`, `portal-warga-couple.jpg`, `portal-warga-woman.jpg`).
  - Pembaruan styling & ikon `lucide` pada `resources/css/app.css` dan `resources/js/app.js`.

---

## 3. Keamanan HTTP (`83e77fe`)

- `app/Http/Middleware/SecurityHeaders.php` & `bootstrap/app.php` — Menambahkan middleware `SecurityHeaders` secara global untuk memperkuat header keamanan HTTP aplikasi.

---

## 4. Hasil Verifikasi Sebelum Push

- **PHP Syntax Check (`php -l`):** Seluruh file PHP baru & yang diubah lolos tanpa error.
- **Vite Production Build (`npm run build`):** Sukses (`vite v8.4.1`, `built in 1.16s`).
- **PHPUnit (`tests/Feature/PublicServiceMapFlowTest.php`):** 8/8 tests passed (`106 assertions`).
- **Status Git:** Branch `project-grand-champion` sinkron dengan `origin/project-grand-champion` (`a74ebf5` → `7acbab7` → `83e77fe`). File lokal/internal (`.vercel/`, `docker/`, PDF, `sakpintu-kit/`, `.agents/skills/`) tidak ikut di-push.
