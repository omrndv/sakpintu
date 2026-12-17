@props([
    'type' => 'sim',
    'size' => 'md',
])

@php
    $tone = match ($type) {
        'sim' => 'blue',
        'paspor' => 'emerald',
        'ktp' => 'indigo',
        'skck' => 'amber',
        default => 'teal',
    };

    $boxSize = $size === 'sm' ? 'h-9 w-9 rounded-[0.8rem] p-1' : 'h-11 w-11 rounded-[0.95rem] p-1.5';
    $uid = 'ps_' . preg_replace('/[^a-z0-9]/i', '', $type) . '_' . substr(md5(uniqid('', true)), 0, 6);
@endphp

<span
    {{ $attributes->merge([
        'class' => "bento-squircle bento-tone-{$tone} {$boxSize} relative inline-flex shrink-0 items-center justify-center overflow-hidden select-none",
    ]) }}
    aria-hidden="true"
>
    <svg class="bento-svg relative z-10 h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <filter id="{{ $uid }}_ds" x="-25%" y="-20%" width="150%" height="155%">
                <feDropShadow dx="0" dy="2.2" stdDeviation="1.7" flood-color="#0B0C0C" flood-opacity="0.22"/>
            </filter>
            <radialGradient id="{{ $uid }}_spec" cx="28%" cy="20%" r="68%">
                <stop offset="0%" stop-color="rgba(255,255,255,0.88)"/>
                <stop offset="52%" stop-color="rgba(255,255,255,0.2)"/>
                <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
            </radialGradient>

            @if ($type === 'sim')
                <linearGradient id="{{ $uid }}_body" x1="5" y1="10" x2="31" y2="28" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38BDF8"/>
                    <stop offset="50%" stop-color="#2563EB"/>
                    <stop offset="100%" stop-color="#1E3A8A"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_glass" x1="10" y1="10" x2="26" y2="18" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#E0F2FE"/>
                    <stop offset="100%" stop-color="#7DD3FC"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_wheel" x1="0" y1="22" x2="0" y2="30" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#334155"/>
                    <stop offset="100%" stop-color="#0F172A"/>
                </linearGradient>
            @elseif ($type === 'paspor')
                <linearGradient id="{{ $uid }}_cover" x1="8" y1="4" x2="28" y2="32" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#34D399"/>
                    <stop offset="52%" stop-color="#059669"/>
                    <stop offset="100%" stop-color="#064E3B"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_gold" x1="12" y1="11" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FEF08A"/>
                    <stop offset="55%" stop-color="#F59E0B"/>
                    <stop offset="100%" stop-color="#B45309"/>
                </linearGradient>
            @elseif ($type === 'ktp')
                <linearGradient id="{{ $uid }}_card" x1="4" y1="7" x2="32" y2="29" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#A78BFA"/>
                    <stop offset="52%" stop-color="#7C3AED"/>
                    <stop offset="100%" stop-color="#4C1D95"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_photo" x1="7" y1="12" x2="17" y2="25" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#7DD3FC"/>
                    <stop offset="100%" stop-color="#0284C7"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_chip" x1="20" y1="13" x2="29" y2="17" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FDE68A"/>
                    <stop offset="100%" stop-color="#F59E0B"/>
                </linearGradient>
            @elseif ($type === 'skck')
                <linearGradient id="{{ $uid }}_shield" x1="6" y1="4" x2="30" y2="32" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FDE047"/>
                    <stop offset="48%" stop-color="#F59E0B"/>
                    <stop offset="100%" stop-color="#B45309"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_badge" x1="12" y1="12" x2="25" y2="25" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#34D399"/>
                    <stop offset="100%" stop-color="#047857"/>
                </linearGradient>
            @else
                <linearGradient id="{{ $uid }}_shop" x1="6" y1="14" x2="30" y2="31" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#2DD4BF"/>
                    <stop offset="55%" stop-color="#0D9488"/>
                    <stop offset="100%" stop-color="#115E59"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_roof" x1="5" y1="6" x2="31" y2="17" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FB7185"/>
                    <stop offset="55%" stop-color="#F97316"/>
                    <stop offset="100%" stop-color="#EA580C"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_door" x1="14" y1="20" x2="22" y2="31" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FEF3C7"/>
                    <stop offset="100%" stop-color="#FCD34D"/>
                </linearGradient>
            @endif
        </defs>

        @if ($type === 'sim')
            <g filter="url(#{{ $uid }}_ds)">
                {{-- Glossy 3D Car Body --}}
                <path d="M9.8 11.4C10.5 9.6 12.2 8.5 14.1 8.5H21.9C23.8 8.5 25.5 9.6 26.2 11.4L28.1 16H7.9L9.8 11.4Z" fill="url(#{{ $uid }}_body)" stroke="rgba(255,255,255,0.85)" stroke-width="0.9"/>
                <path d="M11.6 11.6C12 10.6 13 10 14.1 10H21.9C23 10 24 10.6 24.4 11.6L25.6 15.2H10.4L11.6 11.6Z" fill="url(#{{ $uid }}_glass)"/>
                <rect x="4.5" y="15.2" width="27" height="10.2" rx="4.2" fill="url(#{{ $uid }}_body)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                <rect x="4.5" y="15.2" width="27" height="10.2" rx="4.2" fill="url(#{{ $uid }}_spec)"/>
                {{-- Glowing Amber Headlights & Grille --}}
                <circle cx="9.2" cy="20.2" r="2.1" fill="#FEF08A" stroke="#FFFFFF" stroke-width="0.7"/>
                <circle cx="26.8" cy="20.2" r="2.1" fill="#FEF08A" stroke="#FFFFFF" stroke-width="0.7"/>
                <rect x="13.5" y="19" width="9" height="2.4" rx="1.2" fill="rgba(255,255,255,0.82)"/>
                {{-- Tactile Wheels --}}
                <rect x="7.2" y="24.2" width="5.2" height="4.2" rx="2.1" fill="url(#{{ $uid }}_wheel)"/>
                <rect x="23.6" y="24.2" width="5.2" height="4.2" rx="2.1" fill="url(#{{ $uid }}_wheel)"/>
            </g>
        @elseif ($type === 'paspor')
            <g filter="url(#{{ $uid }}_ds)">
                {{-- Layered Cream Page Spine --}}
                <rect x="10.5" y="4.5" width="18" height="25.5" rx="3.8" fill="#FEFCE8" stroke="rgba(255,255,255,0.9)" stroke-width="0.9"/>
                {{-- Glossy Emerald Passport Cover --}}
                <rect x="7.5" y="6" width="19" height="25.5" rx="4" fill="url(#{{ $uid }}_cover)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                <rect x="7.5" y="6" width="19" height="25.5" rx="4" fill="url(#{{ $uid }}_spec)"/>
                {{-- Embossed Golden Globe Crest --}}
                <circle cx="17" cy="17.2" r="5.2" fill="url(#{{ $uid }}_gold)" stroke="rgba(255,255,255,0.85)" stroke-width="0.8"/>
                <ellipse cx="17" cy="17.2" rx="2.3" ry="4.9" stroke="#78350F" stroke-opacity="0.55" stroke-width="0.9"/>
                <path d="M12.2 17.2H21.8" stroke="#78350F" stroke-opacity="0.55" stroke-width="0.9"/>
                {{-- Gold Foil Passport Title Strip --}}
                <rect x="12" y="25.2" width="10" height="2.2" rx="1.1" fill="#FDE68A"/>
            </g>
        @elseif ($type === 'ktp')
            <g filter="url(#{{ $uid }}_ds)">
                {{-- Glossy Violet-Indigo e-KTP Smart Card --}}
                <rect x="4" y="7.5" width="28" height="21" rx="5" fill="url(#{{ $uid }}_card)" stroke="rgba(255,255,255,0.88)" stroke-width="1.05"/>
                <rect x="4" y="7.5" width="28" height="21" rx="5" fill="url(#{{ $uid }}_spec)"/>
                {{-- Sky-Blue Portrait Frame + Avatar --}}
                <rect x="7.2" y="11.5" width="9.2" height="12.5" rx="2.6" fill="url(#{{ $uid }}_photo)" stroke="rgba(255,255,255,0.85)" stroke-width="0.8"/>
                <circle cx="11.8" cy="15.7" r="2.2" fill="#FFFFFF"/>
                <path d="M8.6 22.3C8.9 20.1 10.2 19 11.8 19C13.4 19 14.7 20.1 15 22.3H8.6Z" fill="#FFFFFF"/>
                {{-- Gold Smart Chip + Crisp Data Lines --}}
                <rect x="19.2" y="11.8" width="5.6" height="4" rx="1.2" fill="url(#{{ $uid }}_chip)" stroke="rgba(255,255,255,0.8)" stroke-width="0.6"/>
                <rect x="19.2" y="18.2" width="9.6" height="2.2" rx="1.1" fill="rgba(255,255,255,0.92)"/>
                <rect x="19.2" y="21.9" width="6.8" height="2" rx="1" fill="rgba(233,213,255,0.85)"/>
            </g>
        @elseif ($type === 'skck')
            <g filter="url(#{{ $uid }}_ds)">
                {{-- Glossy Amber-Gold Police Shield --}}
                <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_shield)" stroke="rgba(255,255,255,0.88)" stroke-width="1.1" stroke-linejoin="round"/>
                <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_spec)"/>
                {{-- Inner Emerald Verified Medallion --}}
                <circle cx="18" cy="17.8" r="6.4" fill="url(#{{ $uid }}_badge)" stroke="#FFFFFF" stroke-width="1.2"/>
                <path d="M14.8 17.9L17.1 20.2L21.5 15.5" stroke="#FFFFFF" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
        @else
            <g filter="url(#{{ $uid }}_ds)">
                {{-- Glossy Teal Store Body --}}
                <rect x="7" y="14.5" width="22" height="16" rx="3.8" fill="url(#{{ $uid }}_shop)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                <rect x="7" y="14.5" width="22" height="16" rx="3.8" fill="url(#{{ $uid }}_spec)"/>
                {{-- Sunlit Store Window & Golden Doorway --}}
                <rect x="10.2" y="20.4" width="6.4" height="5.4" rx="1.6" fill="#CCFBF1" stroke="#FFFFFF" stroke-width="0.7"/>
                <rect x="19" y="19.5" width="6.8" height="11" rx="2" fill="url(#{{ $uid }}_door)" stroke="#FFFFFF" stroke-width="0.7"/>
                {{-- Vibrant Coral-Orange 3D Striped Awning --}}
                <path d="M5.5 13.8L8.2 7.5C8.7 6.4 9.8 5.8 11 5.8H25C26.2 5.8 27.3 6.4 27.8 7.5L30.5 13.8C31 15.1 30 16.6 28.6 16.6H7.4C6 16.6 5 15.1 5.5 13.8Z" fill="url(#{{ $uid }}_roof)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                <path d="M13 6.2L12.2 16.2M23 6.2L23.8 16.2" stroke="rgba(255,255,255,0.65)" stroke-width="1.8" stroke-linecap="round"/>
            </g>
        @endif
    </svg>
</span>
