# SAKPINTU Design System

Dokumentasi standar desain visual, token CSS, tipografi, komponen, dan aksesibilitas yang digunakan pada aplikasi **SAKPINTU** (*Satu Pintu Kesiapan Layanan Publik*).

Sumber implementasi utama:
- [resources/css/app.css](file:///Users/nadiv/sakpintu/resources/css/app.css) — Base Tailwind v4 `@theme`, komponen global, Bento 3D Liquid Glass Icons, micro-animations, dan print styling.
- [resources/css/civic-city.css](file:///Users/nadiv/sakpintu/resources/css/civic-city.css) — *The Living Civic City Design System* (arsitektur token 3 lapis, diorama 3D, dan **Mode Nyaman**).
- [resources/views/components/bento-icon.blade.php](file:///Users/nadiv/sakpintu/resources/views/components/bento-icon.blade.php) — Komponen ikon vektor 3D berlapis di dalam squircle *Liquid Glass*.

---

## 1. Arsitektur Token (Three-Layer Architecture)

```text
Primitive (raw values)  ──▶  Semantic (purpose aliases)  ──▶  Component (component-specific)
```

### A. Core App Theme (`@theme` di `app.css`)

| Kategori | Token | Nilai | Kegunaan |
| :--- | :--- | :--- | :--- |
| **Surface** | `--color-canvas` | `#FAFAF7` | Latar utama kertas arsip hangat (*warm archival paper*) |
| | `--color-band` | `#F2F1EC` | Latar section band / batu alam lembut |
| | `--color-surface` | `#FFFFFF` | Permukaan kartu & panel utama |
| | `--color-border` | `#E2E1DC` | Garis pemisah & border halus |
| **Ink / Text** | `--color-ink` | `#17191A` | Teks utama kontras tinggi |
| | `--color-ink-secondary` | `#4F5659` | Teks sekunder / deskripsi |
| | `--color-ink-muted` | `#6E767A` | Teks caption / metadata |
| **Brand & State** | `--color-gov-green` | `#00703C` | Hijau institusional utama (CTA & fokus) |
| | `--color-gov-green-hover` | `#005A30` | Hover state hijau institusional |
| | `--color-gov-green-soft` | `#E6F4EC` | Badge / highlight hijau lembut |
| | `--color-gov-blue` | `#1D70B8` | Biru informasional / tautan layanan |
| | `--color-gov-blue-hover` | `#003078` | Hover state biru |
| | `--color-gov-blue-soft` | `#E8F1FA` | Latar aksen biru lembut |
| | `--color-gov-focus` | `#FFDD00` | Kuning fokus / selection highlight |
| | `--color-gov-red` | `#D4351C` | Peringatan / error / bahaya |

### B. Living Civic City Palette (`:root` di `civic-city.css`)

| Kelompok | Token | Nilai |
| :--- | :--- | :--- |
| **Forest & Emerald** | `--civic-forest-950` / `900` / `800` | `#04251D` / `#073D30` / `#0A5442` |
| | `--civic-emerald-700` / `600` | `#006B44` / `#087F5B` |
| | `--civic-jade-500` | `#35B88A` |
| | `--civic-mint-200` / `100` / `50` | `#C3EBDA` / `#E5F5ED` / `#F3FBF7` |
| **Ivory & Gold** | `--civic-ivory-50` / `100` | `#FAF9F5` / `#F4F2EA` |
| | `--civic-limestone-200` | `#E8E5DA` |
| | `--civic-gold-500` / `600` / `100` | `#D6A44A` / `#B38129` / `#FBF3E1` |
| **Civic Ink** | `--civic-ink-950` / `700` / `600` / `500` | `#142B24` / `#3B524A` / `#4C635B` / `#5E756D` |
| **Radar Status** | `--radar-safe` / `-bg` | `#087F5B` / `#E5F5ED` |
| *(selalu disertai teks + ikon)* | `--radar-warn` / `-bg` | `#B4690E` / `#FEF4E2` |
| | `--radar-danger` / `-bg` | `#C81E1E` / `#FDECEC` |
| | `--radar-critical` / `-bg` | `#142B24` / `#E7ECEA` |

---

## 2. Tipografi & Skala

### Font Family
- **`--font-sans`**: `'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif`
- **`--font-mono` & `--font-num`**: `'Inter', 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif`
- Angka statistik & nominal memakai `.font-mono-num` / `.tabular-nums` (`font-variant-numeric: tabular-nums`).

### Fluid Typography Scale (`civic-city.css`)
- **Hero**: `--text-hero: clamp(2.35rem, 4.2vw, 4.15rem)` (`line-height: 1.06`, `letter-spacing: -0.032em`, `font-weight: 800`)
- **Section**: `--text-section: clamp(1.85rem, 3.1vw, 2.85rem)` (`line-height: 1.12`, `letter-spacing: -0.026em`, `font-weight: 700`)
- **Card Title**: `--text-card: clamp(1.2rem, 1.5vw, 1.45rem)`
- **Body / Body Large**: `1rem` / `1.0625rem` (`line-height: 1.5`)

---

## 3. Elevation, Radius & Motion

- **Radius**: `--radius-card: 1.25rem` (`20px`), `--radius-stage: 1.75rem` (`28px`)
- **Shadows**:
  - `--shadow-ambient`: `0 10px 30px -14px rgba(7, 61, 48, 0.12), 0 2px 8px -3px rgba(20, 43, 36, 0.06)`
  - `--shadow-card-hover`: `0 18px 40px -16px rgba(7, 61, 48, 0.16), 0 4px 12px -4px rgba(20, 43, 36, 0.06)`
  - `--shadow-diorama`: `0 28px 64px -24px rgba(7, 61, 48, 0.22), 0 8px 22px -10px rgba(20, 43, 36, 0.08)`
- **Easing & Duration**:
  - `--ease-civic`: `cubic-bezier(0.22, 1, 0.36, 1)`
  - `--ease-spring`: `cubic-bezier(0.16, 1, 0.3, 1)`
  - `--dur-fast`: `180ms` | `--dur-base`: `340ms` | `--dur-slow`: `640ms`
- **Z-Index Scale**:
  - `--z-sticky-nav: 40` | `--z-mobile-bar: 50` | `--z-sheet: 60` | `--z-loader: 80`

---

## 4. Komponen & Utilitas UI Utama

### Tombol (Buttons)
- `.btn-gov` / `.btn-lime`: Tombol CTA hijau institusional (`linear-gradient(180deg, #007E44 0%, #006636 100%)`), radius `0.625rem`.
- `.civic-btn-primary`: Tinggi minimal `46px`, radius `0.875rem`, gradien `#098A63` → `#076A4B`.
- `.civic-btn-secondary`: Tinggi minimal `46px`, radius `0.875rem`, latar `#FFFFFF` dengan border `--border-strong`, hover ke `--civic-mint-50`.

### Kartu & Surface
- `.civic-card` / `.civic-card-forest`: Kartu standar (`--surface-card`) dan kartu forest gradient gelap (`#063228` → `#0B6A4E`).
- `.acru-card` & `.acru-nav-active`: Kartu bento dashboard (`border-radius: 1.25rem`) dan indikator navigasi aktif dengan bar vertikal `#00703C`.
- `.card-spring`: Efek hover naik `2px` (`translateY(-2px)`).
- `.civic-kawung-dark` & `.civic-band-dark`: Latar gelap emerald dengan tekstur geometris Kawung Indonesia (opasitas halus).

### Bento 3D Liquid Glass Icons (`<x-bento-icon />`)
Komponen Blade [bento-icon.blade.php](file:///Users/nadiv/sakpintu/resources/views/components/bento-icon.blade.php) menggunakan `.bento-squircle` dengan kilau kaca diagonal:
- **Sizes**: `xs` (`28px`), `sm` (`36px`), `md` (`40px`, default), `lg` (`56px`)
- **Tones**: `emerald`, `blue`, `amber`, `coral`, `indigo`, `teal`
- **Animate**: `none`, `float` (`.bento-icon-float`), `glow` (`.bento-icon-glow`)
- **Ikon tersedia**: `map-pin`, `navigation`, `shield-check`, `ticket`, `dashboard`, `compass`, `file-text`, `wallet`, `clock`, `shield-alert`, `scan-eye`, `upload-cloud`, `user`, `login`.

---

## 5. Aksesibilitas & Mode Nyaman

### Mode Nyaman (`html.mode-nyaman`)
Dirancang inklusif untuk pengguna usia 20–60+ tahun:
- Ukuran font dasar naik ke `112.5%` (`18px` base), `line-height: 1.72`.
- Tombol utama diperbesar (`min-height: 54px`, `font-size: 1.05rem`).
- Border kartu dipertegas untuk kontras lebih baik.
- Seluruh animasi ambien dan scroll reveal dinonaktifkan (`animation: none !important`).

### Focus & Reduced Motion
- Focus ring interaktif (`a, button, summary, [tabindex]`): `outline: 2px solid #00703C` + soft glow `rgba(0, 112, 60, 0.15)`.
- Mendukung `@media (prefers-reduced-motion: reduce)` untuk menonaktifkan animasi gerak dan transisi.
