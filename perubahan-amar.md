# Catatan Perubahan — Amar (`SAKPINTU`)

Dokumen ini merangkum seluruh pembaruan **autentikasi, validasi form, penggabungan asisten AI & CS, responsivitas mobile, serta pengujian** yang dikerjakan pada proyek **SAKPINTU** (Laravel 13 + SQLite + Tailwind CSS v4 + Alpine.js).

---

## 1. Validasi Input NIK di Form Surat Resmi A4 (`/studio-surat`)
- **Validasi Numerik 16 Digit (`resources/views/pages/studio.blade.php`):**
  - Menambahkan atribut HTML5 `inputmode="numeric"`, `pattern="[0-9]*"`, `maxlength="16"`, dan `autocomplete="off"` pada kolom **NIK (16 Digit)** serta **NIK Penerima Kuasa** agar keyboard numerik otomatis tampil di perangkat mobile.
  - Menambahkan sanitasi real-time berbasis Alpine.js (`@input="$el.value = $el.value.replace(/\D/g, '').slice(0, 16); form.nik = $el.value"`) sehingga karakter non-angka langsung dibersihkan baik saat diketik maupun saat *paste*.
  - Menambahkan indikator jumlah digit (`0/16` – `16/16`) yang berubah hijau saat genap 16 digit.

---

## 2. Perbaikan Autentikasi Laravel 13 + SQLite, Registrasi Warga, & Login with Google
- **Perbaikan Bug Session & Login Email/Kata Sandi (`app/Http/Controllers/AuthController.php`, `app/Models/User.php`):**
  - Memperbaiki bug di mana kegagalan login pada `/masuk` ketika masih ada sesi lama memantul kembali ke `/portal-warga` dengan akun lama (seperti akun dummy/sebelumnya). `login()` kini memutus sesi lama (`Auth::logout()` + invalidate session) sebelum memproses `Auth::attempt(['email' => ..., 'password' => ...])` secara asli terhadap tabel `users` di SQLite.
  - **Auto-Register saat Login (Tab Masuk — `POST /masuk`):**
    - Jika email belum terdaftar di database SQLite pada form **Masuk Sekarang**, sistem otomatis membuatkan akun warga baru (`role = 'warga'`, password di-hash dengan `Hash::make()`, `name` diambil dan diformat otomatis dari prefix email sebelum `@`, mis. `afiefamar@gmail.com` → `Afiefamar` atau `irfan.fandi@gmail.com` → `Irfan Fandi`), langsung menjalankan `Auth::login($user)`, regenerasi session, dan mengarahkan ke Portal Warga tanpa memunculkan error email belum terdaftar.
    - Jika email sudah terdaftar di tabel `users`, sistem tetap memverifikasi kata sandi seperti biasa dengan `Auth::attempt()`; bila kata sandi salah, sistem menampilkan pesan error `Kata sandi tidak sesuai.` tanpa pernah jatuh ke sesi akun lain.
    - Tab **Daftar Warga** tetap dipertahankan bagi pengguna yang ingin mendaftar secara lengkap dengan mengisi nama lengkap secara manual.
  - Menambahkan header `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` pada `showLogin()` agar halaman `/masuk` tidak tersaji dari *browser cache* setelah login/logout.
  - Memperbarui `register()` untuk menyimpan pendaftar baru ke SQLite dengan `Hash::make()` dan `role = 'warga'`, langsung `Auth::login($user, true)`, membersihkan `sakpintu_chat_token` lama, dan melakukan `$request->session()->regenerate()`.
  - Memperbarui `User::isCitizen()` agar menerima role `'warga'` maupun `'citizen'`, serta memastikan nama pengguna pada header, profil, dan hero **Portal Warga** (`resources/views/pages/portal-warga.blade.php`) tampil dinamis dari `Auth::user()->name`.
- **Fitur Login with Google & Mode Simulasi Lokal (`routes/web.php`, `config/services.php`, `app/Http/Controllers/AuthController.php`, `resources/views/pages/auth-login.blade.php`):**
  - Menambahkan konfigurasi `services.google` (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`) dan route:
    - `GET /auth/google/redirect` (`auth.google.redirect`)
    - `GET /auth/google/callback` (`auth.google.callback`)
    - `POST /auth/google/demo` (`auth.google.demo`)
  - Jika `laravel/socialite` atau kredensial Google belum diatur di `.env`, tombol **"Masuk / Daftar dengan Google"** membuka modal simulasi Google OAuth lokal yang bersih (tanpa akun dummy *hardcoded*), di mana pengguna mengisi **Nama Lengkap** dan **Email Google** lalu backend menjalankan `User::updateOrCreate()` ke SQLite dengan `role = 'warga'` dan langsung `Auth::login($user)`.
- **Penataan Ulang Halaman `/masuk` (`resources/views/pages/auth-login.blade.php`):**
  - Menghapus tombol besar **Masuk Demo Warga** dari bagian atas dan menghapus daftar akun dummy statis dari modal Google.
  - Fokus utama halaman diarahkan ke tombol **Masuk / Daftar dengan Google** dan tab form **Masuk / Daftar Warga** (dengan preservasi state tab `auth_mode` dan `old()` saat validasi gagal).
  - Memindahkan 4 tombol instansi (**CS / Moderator**, **Polisi / Propam**, **Pemda / Dukcapil**, **Super Admin**) ke bagian paling bawah card dalam kotak kecil berlabel **"Mode Demo Cepat Instansi (Khusus Pengujian / Juri)"**.

---

## 3. Penggabungan Widget "Saka (Pemandu AI)" & "Tanya CS / AI"
- **Penghapusan Widget Ganda Pojok Kiri Bawah (`resources/views/layouts/app.blade.php`, `resources/views/layouts/warga.blade.php`):**
  - Menghapus `@include('components.saka-live-assistant')` di pojok kiri bawah dan tombol `Saka` terpisah pada navbar mobile/portal.
- **Satu Widget Terpadu Pojok Kanan Bawah (`resources/views/components/live-chat-widget.blade.php`, `resources/js/ai-guide/sakaController.js`, `app/Http/Controllers/ChatController.php`):**
  - Menggabungkan antarmuka **Saka · Asisten AI SAKPINTU** (chat teks, mikrofon Push-to-Talk, Mode Suara Live + visualizer audio 7-bar, dan Spotlight Guided Navigation) dengan **Live Chat Agen CS** dalam satu komponen Alpine.js di pojok kanan bawah seluruh halaman warga.
  - Menyediakan tombol eskalasi **"Alihkan ke Agen CS"**, tombol umpan balik **"Kurang membantu?"** pada setiap balasan AI, serta kartu tawaran eskalasi otomatis bila AI kurang yakin atau terkendala.
  - Saat dialihkan ke mode **Live Chat Agen CS**, indikator status koneksi CS aktif tampil di header, **riwayat percakapan Saka AI tetap tampil di atas pembatas handover**, dan ringkasan konteks percakapan AI (`context_summary`) ikut diteruskan ke endpoint `POST /api/chat/request-agent` agar Agen CS di `/admin` memahami konteks masalah warga.
  - Menambahkan proteksi pergantian akun pada `localStorage` (`sakpintu_chat_user_id`) agar token chat tidak terbawa lintas akun setelah login/daftar baru.

---

## 4. Perbaikan Responsivitas Tampilan Mobile (Tailwind CSS v4)
- **Navbar & Widget Mobile `< 768px` (`resources/views/layouts/app.blade.php`, `resources/views/layouts/warga.blade.php`, `resources/views/components/live-chat-widget.blade.php`):**
  - Memperkecil ukuran teks (`text-xs`), padding (`px-2.5 py-1.5`), dan jarak antar-tombol pada tombol **Chat**, **Masuk**, dropdown profil, serta launcher widget **Saka AI & CS** di pojok kanan bawah (`right-3 bottom-[4.75rem] max-w-[calc(100vw-1.5rem)]`) agar tidak terjadi *horizontal overflow* dan tidak menutupi tombol aksi utama di layar HP.
- **CTA Banner Beranda (`resources/views/pages/home.blade.php`):**
  - Pada section *"Siap sebelum berangkat ke loket pelayanan."*, tata letak mobile dibuat rata tengah (`text-center items-center`, badge `justify-center`, tombol `w-full sm:w-auto`), sedangkan tata letak desktop tetap rata kiri (`md:items-start md:text-left`) sejajar dengan grid utama.
- Konfigurasi `@import "tailwindcss";` dan struktur CSS Tailwind v4 di `resources/css/app.css` tetap dipertahankan tanpa perubahan.

---

## 5. Ringkasan File yang Dibuat & Diubah

- **Backend & Config:**
  - Diubah: `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/ChatController.php`, `app/Models/User.php`, `config/services.php`, `routes/web.php`.
- **Frontend (Views & JS):**
  - Diubah: `resources/views/pages/studio.blade.php`, `resources/views/pages/auth-login.blade.php`, `resources/views/pages/portal-warga.blade.php`, `resources/views/pages/home.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/warga.blade.php`, `resources/views/components/live-chat-widget.blade.php`, `resources/js/ai-guide/sakaController.js`.
- **Tests & Dokumentasi:**
  - Baru: `tests/Feature/SakpintuUpdatesTest.php`, `perubahan-amar.md`.

---

## 6. Hasil Verifikasi
- **Vite Build (`npm run build`):** Lulus tanpa error (aset `public/build/*` terbarui).
- **Automated Tests (`php artisan test`):** **25/25 tests passed (205 assertions)** mencakup seluruh fitur inti eksisting, Saka AI, Pusat Edukasi Warga, validasi NIK Surat A4, alur Daftar Baru → Keluar → Masuk Kembali, auto-register saat login email baru, penolakan kata sandi salah tanpa *fallback* sesi lama, simulasi Google OAuth lokal, widget terpadu Saka AI & CS + handover konteks, serta kelas responsif CTA Beranda.
- **Live HTTP Verification (`http://127.0.0.1:8000`):** `/`, `/dompet-ajaib`, `/diagnosa`, `/inspektor-berkas`, `/studio-surat`, `/peta`, `/radar-transparansi`, `/masuk`, dan `/portal-warga` seluruhnya mengembalikan status `200`.
