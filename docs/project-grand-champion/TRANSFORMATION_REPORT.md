# PROJECT GRAND CHAMPION — SAKPINTU: THE LIVING CIVIC CITY
## TECHCOMFEST 2027 Transformation Report & Technical Documentation

---

## 1. Executive Summary

SAKPINTU has been transformed from a conventional static landing page into **SAKPINTU — The Living Civic City**, an original, architectural, interactive public-service preparedness web experience built on the existing Laravel 13 + Tailwind CSS v4 + Alpine.js + Three.js + Leaflet stack.

Every existing functional route, backend service, security hardening control, Saka AI guided navigation hook (`data-ai-guide`), authentication flow, and database integration has been preserved intact while dramatically elevating first-impression originality, visual craftsmanship, accessibility for ages 20–60+, and mobile/desktop polish.

---

## 2. Repository Audit Findings (Baseline)

- **Framework & Stack:** Laravel 13 (PHP 8.4), Blade SSR, Vite 8, Tailwind CSS v4, Alpine.js 3.17, Three.js 0.187, GSAP 3.15, Leaflet 1.9, MapLibre GL 6.21, Lucide Icons.
- **Database & Real Datasets:**
  - `CivicService` (10 verified Indonesian public services with official PNBP fees, legal bases, SLA estimates, requirements, and anti-pungli tips).
  - `PublicOffice` (24 public offices across 5 pilot cities: Semarang, Jakarta, Bandung, Surabaya, Yogyakarta — plus national city search support in `/peta`).
  - `TransparencyReport`, `LoketPulse`, `FamilyCarePacket`, `PungliTicket`, `ChatSession`.
  - `EducationCatalogService` (13 civic education modules + Civic Quest simulator).
- **Baseline Weaknesses Identified:**
  1. Hero relied on two static PNG images behind a card rather than an interactive civic world.
  2. No adaptive **Mode Interaktif / Mode Nyaman** accessibility switcher for older or low-vision citizens.
  3. Conventional 4-tab feature block with duplicated list layouts rather than bespoke feature storytelling.
  4. Hardcoded city pin arrays in `home.blade.php` instead of live database `PublicOffice` records, with overlapping map pin labels.
  5. Pre-existing test failure in `SakpintuUpdatesTest::test_home_cta_banner_has_mobile_centered_classes` due to earlier banner styling drift.
  6. No branded readiness-linked loading journey.
- **Git Safety:** Created dedicated branch `project-grand-champion` preserving all existing uncommitted workspace changes without resetting or discarding any user work.

---

## 3. Design System — The Living Civic City (`resources/css/civic-city.css`)

- **Color Palette (Three-Layer Token Architecture):**
  - Deep Forest `#073D30` · Emerald `#087F5B` · Jade `#35B88A` · Soft Mint `#E5F5ED`
  - Warm Ivory Canvas `#FAF9F5` · Limestone Band `#F4F2EA` · Golden Brass Accent `#D6A44A`
  - Primary Ink `#142B24` · Secondary Ink `#3B524A` · Muted Ink `#5E756D`
  - Radar Functional Palette (never color-only; always paired with text + icons): Aman `#087F5B`, Waspada `#B4690E`, Rawan `#C81E1E`, Kritis `#142B24`.
- **Typography:** `Plus Jakarta Sans` (weights 400–800) for authoritative Bahasa Indonesia display headlines, `Inter` for clean UI copy, `JetBrains Mono` / tabular numerals for tariffs & SLA figures. Fluid hero scaling via `clamp(2.35rem, 4.2vw, 4.15rem)`.
- **Adaptive Modes:**
  - **Mode Interaktif:** Full 3D Living Civic City diorama, articulated walking citizens, subtle camera parallax, interactive Bento micro-animations.
  - **Mode Nyaman:** Persisted in `localStorage['sakpintu:comfort-mode']` with early pre-paint boot script in `<head>` (zero FOUC). Scales base font to `112.5%` (18px), enlarges touch targets (`≥ 54px`), boosts border contrast, disables continuous animations, and swaps 3D WebGL cleanly to the crisp 2.5D architectural schematic while maintaining 100% functional parity.

---

## 4. Component & Module Architecture

### Newly Created Modules
- `resources/css/civic-city.css` — Complete design tokens, Mode Nyaman rules, loader, Bento, and Open Door styles.
- `resources/js/civic-city/palette.js` — Shared PBR materials, institution metadata, 4 hero journey definitions, and adaptive hardware/accessibility render profile detector (`high` / `balanced` / `lightweight`).
- `resources/js/civic-city/buildings.js` — Procedural Three.js architectural miniature builder for 7 differentiated civic structures (*Gerbang SAKPINTU*, *Polsek*, *Disdukcapil*, *MPP Terpadu*, *Satpas SIM*, *Samsat*, *Imigrasi*).
- `resources/js/civic-city/citizen.js` — Articulated stylized adult citizen character rig (`CivicCitizenRig`) with proportional limbs, smart batik-emerald tunic, carried golden document folder, sinusoidal walk cycle, idle breathing, and checkpoint completion gesture.
- `resources/js/civic-city/environment.js` — Sculpted beveled diorama island plinth, connected road network, zebra crosswalks, instanced architectural trees (minimized draw calls), street lamps, and dynamic glowing route ribbon (`TubeGeometry`).
- `resources/js/civic-city/CivicCityScene.js` — Lazy-loaded Three.js scene controller with raycast hover/click, camera focus drift, projected HTML pin coordinates, `IntersectionObserver` + `visibilitychange` auto-pause, and full GPU geometry/material disposal.
- `resources/js/civic-city.js` — Registers Alpine components (`civicJourneyLoader`, `livingCivicHero`, `bentoEcosystem`, `sakaShowcase`) and global `toggleSakpintuComfortMode()`.
- Modular Blade Landing Page Partials (`resources/views/pages/home/`):
  - `_journey-loader.blade.php`
  - `_hero.blade.php`
  - `_quick-services.blade.php`
  - `_civic-journey.blade.php`
  - `_bento-ecosystem.blade.php`
  - `_radar-experience.blade.php`
  - `_human-stories.blade.php`
  - `_saka-ai.blade.php`
  - `_transparency-trust.blade.php`
  - `_faq.blade.php`
  - `_open-door-cta.blade.php`
- `tests/Feature/LivingCivicCityTest.php` — Automated verification of all Living Civic City sections, real DB data hydration, and Saka AI `data-ai-guide` hook preservation.

### Modified Core Files
- `app/Http/Controllers/SakpintuController.php` — Passes real `PublicOffice` records grouped by pilot cities, total offices/cities count, and `EducationCatalogService` module count to `pages.home`.
- `resources/css/app.css` — Imports `./civic-city.css`.
- `resources/js/app.js` — Registers `registerCivicCity(Alpine)`, adds icons (`DoorOpen`, `Mic`, `SlidersHorizontal`), improves scroll-reveal responsiveness.
- `resources/views/layouts/app.blade.php` — Adds early Mode Nyaman restore script, header/mobile-drawer/footer Mode Nyaman toggle, responsive 320px-safe header spacing, and transparent independent-platform footer note.
- `resources/views/components/bento-icon.blade.php` — Adds `xs` size variant for compact hero action buttons.
- `resources/views/pages/home.blade.php` — Orchestrates all 12 modular sections + real DB-backed `homeRadarMap` controller.
- `vite.config.js` — Adds `Plus Jakarta Sans` weight `800`.
- `tests/Feature/SakpintuUpdatesTest.php` — Updates CTA banner assertion for the new mobile-centered Open Door CTA.

---

## 5. Asset Inventory

| Asset | Production Method | Purpose | Location |
|---|---|---|---|
| Living Civic City (Island, Roads, Crosswalks, Instanced Trees, Lamps) | Procedural Three.js (Method C) | Interactive Hero 3D World | `resources/js/civic-city/environment.js` |
| 7 Architectural Civic Buildings + SAKPINTU Gateway | Procedural Three.js Extrusions & Meshes (Method C) | Interactive Institution Miniatures | `resources/js/civic-city/buildings.js` |
| Articulated Walking Citizen + Document Folder | Procedural Modular Three.js Rig (Method C) | Living Citizen Journey Simulation | `resources/js/civic-city/citizen.js` |
| 2.5D Isometric Civic City Schematic | Original Layered SVG (Method D) | Instant LCP & Mode Nyaman / Low-End Fallback | `resources/views/pages/home/_hero.blade.php` |
| Civic Journey Loader Miniature Pathway & Citizen | Original Layered SVG + CSS Motion (Method D) | Readiness-Linked Arrival Experience | `resources/views/pages/home/_journey-loader.blade.php` |
| Saka AI Architectural Mascot | Original Vector Illustration (Method D) | Mature Friendly Assistant Showcase | `resources/views/pages/home/_saka-ai.blade.php` |
| The Open Door Animated Gateway | Original Interactive SVG + CSS 3D Perspective (Method D) | Signature Closing CTA | `resources/views/pages/home/_open-door-cta.blade.php` |
| Brand Logo & Local Office Photos | Reused Existing Local Workspace Assets | Header, Footer, Radar Cards, Scenarios | `public/images/sakpintu/logo-sakpintu.png`, `public/images/offices/*.jpg`, `public/images/hero-citizen.jpg` |

---

## 6. Browser Inspection & Three-Pass Visual Refinement Log

- **Pass 01 (Initial Redesign Inspection @ 1440px, 390px, 320px):**
  - Confirmed 0 console errors, 0 failed network requests, working 3D Living Civic City render, working Civic Journey Loader overlay, and working Mode Nyaman toggle.
  - Caught 6 defects: (1) `.civic-card` unlayered CSS overrode the dark forest Dompet Ajaib 3D Bento card background; (2) header padding caused horizontal overflow at 320px; (3) hero stage toolbar wrapped to 2 rows; (4) Radar map pins collided in Semarang; (5) Open Door CTA & Quick Service labels wrapped awkwardly; (6) scroll-reveal threshold caused brief lag on rapid scroll.
- **Pass 02 (Verification After Fixes @ 1440px & 320px):**
  - Confirmed ALL critical defects resolved: high-contrast deep-forest Dompet Ajaib Bento card, single-row hero toolbar with full above-the-fold balance, single-line Open Door CTA buttons, clean compact Radar pins, and verified **0px horizontal overflow at 320px** (`bodyWidth: 320`, `hScrollShifted: false`).
- **Pass 03 (Final Craftsmanship Polish):**
  - Moved the hero 3D hint pill to bottom-left so upper building labels (`Imigrasi`, `Dukcapil`, `MPP Terpadu`) sit completely unobstructed.
  - Curated 4 geographically well-spaced offices per pilot city in `SakpintuController::home()` so both the Radar map markers and the 2x2 office selector grid align cleanly with zero orphan cards.

---

## 7. Build, Testing & Performance Results

- **Vite Production Build (`npm run build`):** Succeeded in `~0.7s` with zero errors.
  - `app.js`: `131.57 kB` (`44.53 kB` gzip)
  - `CivicCityScene.js` (lazy async chunk): `21.70 kB` (`7.14 kB` gzip)
  - `app.css`: `196.95 kB` (`33.27 kB` gzip)
  - Three.js (`three.module` / `three.core`) is loaded strictly lazily on demand after first paint, never blocking hero text/search LCP and skipped entirely in Mode Nyaman or reduced-motion environments.
- **Automated Tests (`php artisan test`):** **47 / 47 passed (375 assertions, 0 failures)**.
- **Browser Health:** `0` console errors, `0` failed HTTP requests across desktop and mobile sessions.

---

## 8. Security, Privacy & Data Integrity

- No environment variables, API keys, or credentials modified or exposed.
- All demonstration cards in Bento / Dompet Ajaib use clearly fictional placeholders (`contoh-berkas-ktp.jpg`, `Identitas Pemohon (Contoh)`).
- Official fees and legal bases (`UU No. 24/2013 Pasal 79A`, `Perpres 96/2018`, `PP 76/2020`, `PP 28/2019`, `PP 5/2021`, `Perpol 7/2022`) come directly from seeded `CivicService` records.
- Explicit disclaimers clearly distinguish SAKPINTU as an independent citizen preparedness platform (not an official government portal) and distinguish verified/demo radar data from live government feeds.
- All authentication, RBAC, throttling, and private ticket evidence policies remain untouched and verified by `SecurityHardeningTest` and `SakpintuCoreTest`.

---

## 9. Remaining Limitations

1. **Blender / External 3D Pipeline Unavailable:** Blender was not installed in this environment; all 3D architectural buildings, gateway, roads, and articulated citizens were engineered procedurally in Three.js with instancing and adaptive LOD profiles.
2. **Real-User Field CWV & Lighthouse CLI:** Sandboxed browser evaluation restricted `page.evaluate` paint-timing extraction; local lab bundle size and lazy-loading architecture were verified, while real-user field Core Web Vitals should be measured once deployed to a staging/preview URL.
3. **Demo Data vs. Live Government APIs:** Public office radar ratings and demonstration citizen telemetry remain seeded/community-moderated demonstration datasets as disclosed directly in the UI.

---

## 10. Local Execution & Preview Deployment

### Local Development
```bash
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```
Open `http://127.0.0.1:8000` in a modern browser.

### Preview Deployment (Vercel — Pre-Configured)
Do not deploy to production without explicit authorization. For a safe preview deployment on Vercel when ready:
```bash
npx vercel
```
