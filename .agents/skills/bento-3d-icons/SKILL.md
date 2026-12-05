---
name: bento-3d-icons
description: Standard for 3D layered colored vector SVG icons inside tinted Apple/iOS Bento & Liquid Glass squircles with GPU-accelerated micro-animations for SAKPINTU.
---

# SAKPINTU Bento 3D Icon & Liquid Glass Standard

Use this standard whenever creating or upgrading icons on feature cards, hero stat tiles, navigation drawers, empty states, or primary service entry points in SAKPINTU.

## Core Design Rules

1. **No Plain Wireframe Icons on Hero / Feature Cards**
   - Do not leave feature cards, bento launch tiles, metric cards, or mobile drawer cards with plain monochrome Lucide wireframe strokes.
   - Inline utility icons inside compact form buttons (`Cari`, `Cetak`, `×`, chevrons) may remain crisp minimal vectors so dense controls stay legible.

2. **Strictly Forbidden**
   - **Never** use legacy emojis/emoticons (`🔒`, `⚠`, `✨`, `🚀`, etc.) as UI icons.
   - **Never** use `Sparkles` (`✨`) icons anywhere in the interface.
   - **Never** place floating pills or shapes overlapping `h1` or `h2` titles.

3. **Layered 3D Vector Architecture (`<x-bento-icon />`)**
   Every 3D Bento icon MUST combine:
   - **Tinted Squircle Container** (`.bento-squircle` with semantic pastel surface tint, subtle inner specular top rim `rgba(255,255,255,0.85)`, and soft colored elevation shadow).
   - **Multi-layer SVG** containing:
     - `linearGradient` for directional 3D body shading.
     - `radialGradient` for soft glossy specular highlight.
     - `feDropShadow` filter for depth separation between foreground & base layers.
     - Top specular glass rim (`stroke="rgba(255,255,255,0.85)"`).
   - **Unique `<defs>` IDs per instance** (e.g., `$uid = 'bi_' . $name . '_' . substr(md5(uniqid('', true)), 0, 6)`) so rendering the same icon multiple times on one page never causes broken gradients/filters.

4. **Semantic Color Mapping for SAKPINTU**
   - **Emerald (`emerald`)**: Peta Instansi, Navigasi, Layanan Resmi Gratis, Status Aman/Bebas Pungli, Tiket Portal Warga.
   - **Ocean Blue (`blue`)**: Diagnosa Syarat, Urutan Lintas-Instansi, Dokumen Kependudukan (KTP/KK), Surat A4.
   - **Amber Gold (`amber`)**: Dompet Ajaib 3D, Estimasi Waktu / SLA Loket, Peringatan Verifikasi.
   - **Coral Red (`coral`)**: Radar Anti-Pungli, Lapor Pungli, Peringatan Risiko.
   - **Indigo / Violet (`indigo`)**: Cek & Kompres Foto Berkas (Inspektor On-Device), Upload Berkas.
   - **Slate Teal (`teal`)**: Akun Warga, Profil, Admin / Portal Masuk.

5. **GPU-Accelerated Micro-Animations & Accessibility**
   - Only animate compositor properties (`transform`, `opacity`).
   - Use `.bento-squircle` hover spring (`translateY(-2px) scale(1.04)`), specular sheen sweep (`::after`), and gentle `.bento-icon-float` / `.bento-icon-glow` accents.
   - Always disable idle/continuous animations under `@media (prefers-reduced-motion: reduce)`.

6. **Layout & Responsive Verification**
   - Always verify `0px` horizontal overflow at `360px` mobile and `1280px` desktop.
   - Keep SVG dimensions explicit (`shrink-0`) so flex/grid containers never compress icons.

## Usage

```blade
<x-bento-icon name="map-pin" size="md" />
<x-bento-icon name="wallet" size="lg" animate="float" />
<x-bento-icon name="shield-alert" size="sm" />
```

Available icon names:
`map-pin`, `navigation`, `compass`, `scan-eye`, `file-text`, `shield-alert`, `shield-check`, `wallet`, `ticket`, `clock`, `upload-cloud`, `user`, `login`, `dashboard`.
