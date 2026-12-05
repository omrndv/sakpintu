{{-- Original Editorial Civic Vector Illustration: Dokumen -> Checklist -> Loket -> Perisai --}}
<div class="edu-hero-visual relative mx-auto w-full max-w-[520px] select-none" role="img" aria-label="Ilustrasi alur kesiapan warga: dokumen identitas, daftar periksa berkas, loket layanan publik, dan perisai perlindungan hak warga">
    <svg viewBox="0 0 520 390" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-auto w-full">
        <defs>
            <linearGradient id="eduCardGrad" x1="0" y1="0" x2="520" y2="390" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFFFFF"/>
                <stop offset="100%" stop-color="#F6FAF7"/>
            </linearGradient>
            <linearGradient id="eduGreenGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#0F8B50"/>
                <stop offset="100%" stop-color="#00703C"/>
            </linearGradient>
            <linearGradient id="eduShieldGrad" x1="390" y1="226" x2="466" y2="320" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#109255"/>
                <stop offset="100%" stop-color="#005A30"/>
            </linearGradient>
            <filter id="eduSoftShadow" x="-10%" y="-10%" width="120%" height="125%">
                <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#0B0C0C" flood-opacity="0.06"/>
            </filter>
        </defs>

        {{-- Subtle Editorial Canvas Backdrop --}}
        <rect x="12" y="14" width="496" height="362" rx="24" fill="url(#eduCardGrad)" stroke="#D8DDE0" stroke-width="1.2"/>

        {{-- Editorial Grid Lines --}}
        <path d="M12 88 H508 M12 162 H508 M12 236 H508 M12 310 H508" stroke="#0B0C0C" stroke-opacity="0.035" stroke-width="1"/>
        <path d="M136 14 V376 M260 14 V376 M384 14 V376" stroke="#0B0C0C" stroke-opacity="0.035" stroke-width="1"/>

        {{-- Choreographed Connector Path (Draws smoothly on entry) --}}
        <path
            class="edu-draw-path"
            d="M174 128 C218 128, 224 114, 256 114 C312 114, 322 178, 286 218 C256 252, 316 276, 376 276"
            stroke="#00703C"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-dasharray="6 6"
            stroke-opacity="0.55"
        />

        {{-- 1. Dokumen Card (Slides 8px and settles) --}}
        <g class="edu-stage-doc" filter="url(#eduSoftShadow)">
            <rect x="38" y="54" width="142" height="148" rx="16" fill="#FFFFFF" stroke="#D8DDE0" stroke-width="1.2"/>
            <rect x="54" y="72" width="48" height="34" rx="8" fill="#E6F4EC"/>
            <circle cx="78" cy="85" r="6" fill="#00703C"/>
            <path d="M67 99 C67 93.5 72 91 78 91 C84 91 89 93.5 89 99" stroke="#00703C" stroke-width="2.2" stroke-linecap="round"/>
            <rect x="110" y="76" width="54" height="7" rx="3.5" fill="#0B0C0C" fill-opacity="0.82"/>
            <rect x="110" y="90" width="38" height="6" rx="3" fill="#6F777B" fill-opacity="0.45"/>
            <rect x="54" y="120" width="110" height="7" rx="3.5" fill="#E5E8EB"/>
            <rect x="54" y="135" width="90" height="7" rx="3.5" fill="#E5E8EB"/>
            <rect x="54" y="156" width="84" height="26" rx="8" fill="#E6F4EC"/>
            <text x="96" y="173" text-anchor="middle" font-size="11" font-weight="700" fill="#005A30">BERKAS SIAP</text>
        </g>

        {{-- 2. Checklist Card (Staggered Checkmarks appear one by one) --}}
        <g class="edu-stage-checklist" filter="url(#eduSoftShadow)">
            <rect x="242" y="44" width="236" height="146" rx="16" fill="#FFFFFF" stroke="#D8DDE0" stroke-width="1.2"/>
            <text x="262" y="71" font-size="11" font-weight="800" letter-spacing="0.06em" fill="#505A5F">URUTAN &amp; SYARAT</text>

            {{-- Row 1 --}}
            <g class="edu-check-item edu-check-1">
                <rect x="262" y="84" width="20" height="20" rx="6" fill="#00703C"/>
                <path d="M267.5 94 L270.8 97.2 L277 90.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="292" y="89" width="132" height="10" rx="5" fill="#0B0C0C" fill-opacity="0.14"/>
            </g>

            {{-- Row 2 --}}
            <g class="edu-check-item edu-check-2">
                <rect x="262" y="116" width="20" height="20" rx="6" fill="#00703C"/>
                <path d="M267.5 126 L270.8 129.2 L277 122.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="292" y="121" width="154" height="10" rx="5" fill="#0B0C0C" fill-opacity="0.14"/>
            </g>

            {{-- Row 3 --}}
            <g class="edu-check-item edu-check-3">
                <rect x="262" y="148" width="20" height="20" rx="6" fill="#00703C"/>
                <path d="M267.5 158 L270.8 161.2 L277 154.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="292" y="153" width="112" height="10" rx="5" fill="#00703C" fill-opacity="0.22"/>
            </g>
        </g>

        {{-- 3. Loket Layanan Publik Card --}}
        <g class="edu-stage-loket" filter="url(#eduSoftShadow)">
            <rect x="44" y="230" width="250" height="118" rx="16" fill="#FFFFFF" stroke="#D8DDE0" stroke-width="1.2"/>
            <rect x="62" y="248" width="214" height="28" rx="8" fill="#0B0C0C"/>
            <text x="169" y="266" text-anchor="middle" font-size="11" font-weight="700" letter-spacing="0.04em" fill="#FFFFFF">LOKET LAYANAN RESMI</text>
            {{-- Counter Window Bars --}}
            <rect x="62" y="286" width="98" height="44" rx="10" fill="#F3F2F1" stroke="#D8DDE0"/>
            <text x="111" y="305" text-anchor="middle" font-size="10" font-weight="700" fill="#505A5F">TARIF ACUAN</text>
            <text x="111" y="321" text-anchor="middle" font-size="12" font-weight="800" fill="#00703C">TRANSPARAN</text>

            <rect x="172" y="286" width="104" height="44" rx="10" fill="#E6F4EC"/>
            <text x="224" y="305" text-anchor="middle" font-size="10" font-weight="700" fill="#005A30">STATUS BERKAS</text>
            <text x="224" y="321" text-anchor="middle" font-size="12" font-weight="800" fill="#005A30">TERVERIFIKASI</text>
        </g>

        {{-- 4. Perisai Hak Warga (Appears last as protective finale) --}}
        <g class="edu-stage-shield" filter="url(#eduSoftShadow)">
            <rect x="344" y="218" width="134" height="130" rx="20" fill="#FFFFFF" stroke="#00703C" stroke-opacity="0.28" stroke-width="1.4"/>
            <path
                d="M411 236 L446 248 V274 C446 297 431 314 411 322 C391 314 376 297 376 274 V248 L411 236 Z"
                fill="url(#eduShieldGrad)"
                stroke="rgba(255,255,255,0.85)"
                stroke-width="1.2"
            />
            <path d="M397 278 L407 288 L427 266" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
            <text x="411" y="339" text-anchor="middle" font-size="10" font-weight="800" letter-spacing="0.04em" fill="#005A30">HAK WARGA</text>
        </g>
    </svg>
</div>
