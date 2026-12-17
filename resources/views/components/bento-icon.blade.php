@props([
    'name' => 'shield-check',
    'size' => 'md',
    'tone' => null,
    'animate' => 'none',
])

@php
    $defaultTones = [
        'map-pin' => 'emerald',
        'navigation' => 'emerald',
        'shield-check' => 'emerald',
        'ticket' => 'emerald',
        'dashboard' => 'emerald',
        'compass' => 'blue',
        'file-text' => 'blue',
        'wallet' => 'amber',
        'clock' => 'amber',
        'shield-alert' => 'coral',
        'scan-eye' => 'indigo',
        'upload-cloud' => 'indigo',
        'user' => 'teal',
        'login' => 'teal',
        'bell-alert' => 'coral',
        'headphones' => 'emerald',
        'heart-handshake' => 'coral',
        'book-open' => 'blue',
    ];

    $resolvedTone = $tone ?? ($defaultTones[$name] ?? 'emerald');

    $sizeClasses = match ($size) {
        'xs' => 'h-7 w-7 rounded-[0.625rem] p-1',
        'sm' => 'h-9 w-9 rounded-[0.8rem] p-1.5',
        'lg' => 'h-14 w-14 rounded-[1.15rem] p-2.5',
        default => 'h-10 w-10 rounded-[0.9rem] p-1.5',
    };

    $animClass = match ($animate) {
        'float' => 'bento-icon-float',
        'glow' => 'bento-icon-glow',
        default => '',
    };

    $uid = 'bi_' . preg_replace('/[^a-z0-9]/i', '', $name) . '_' . substr(md5(uniqid('', true)), 0, 6);
@endphp

<span
    {{ $attributes->merge([
        'class' => "bento-squircle bento-tone-{$resolvedTone} {$sizeClasses} {$animClass} relative inline-flex shrink-0 items-center justify-center overflow-hidden select-none",
    ]) }}
    aria-hidden="true"
>
    <svg class="bento-svg relative z-10 h-full w-full overflow-visible" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <filter id="{{ $uid }}_ds" x="-25%" y="-20%" width="150%" height="155%">
                <feDropShadow dx="0" dy="2.2" stdDeviation="1.8" flood-color="#0B0C0C" flood-opacity="0.18"/>
            </filter>
            <radialGradient id="{{ $uid }}_spec" cx="30%" cy="22%" r="65%">
                <stop offset="0%" stop-color="rgba(255,255,255,0.85)"/>
                <stop offset="55%" stop-color="rgba(255,255,255,0.18)"/>
                <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
            </radialGradient>

            @switch($name)
                @case('map-pin')
                    <linearGradient id="{{ $uid }}_a" x1="6" y1="4" x2="28" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="55%" stop-color="#059669"/>
                        <stop offset="100%" stop-color="#005A30"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="4" y1="22" x2="32" y2="33" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#A7F3D0"/>
                        <stop offset="100%" stop-color="#6EE7B7"/>
                    </linearGradient>
                    @break
                @case('navigation')
                    <linearGradient id="{{ $uid }}_a" x1="8" y1="5" x2="28" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="100%" stop-color="#005A30"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="5" y1="18" x2="31" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#D1FAE5"/>
                        <stop offset="100%" stop-color="#6EE7B7"/>
                    </linearGradient>
                    @break
                @case('compass')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="5" x2="31" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#60A5FA"/>
                        <stop offset="55%" stop-color="#1D70B8"/>
                        <stop offset="100%" stop-color="#003078"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="12" y1="12" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#F87171"/>
                        <stop offset="100%" stop-color="#DC2626"/>
                    </linearGradient>
                    @break
                @case('scan-eye')
                    <linearGradient id="{{ $uid }}_a" x1="4" y1="4" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#818CF8"/>
                        <stop offset="55%" stop-color="#4F46E5"/>
                        <stop offset="100%" stop-color="#312E81"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="11" y1="11" x2="25" y2="25" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="100%" stop-color="#4F46E5"/>
                    </linearGradient>
                    @break
                @case('file-text')
                    <linearGradient id="{{ $uid }}_a" x1="7" y1="4" x2="29" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF"/>
                        <stop offset="100%" stop-color="#DBEAFE"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="19" y1="4" x2="30" y2="14" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#60A5FA"/>
                        <stop offset="100%" stop-color="#1D70B8"/>
                    </linearGradient>
                    @break
                @case('shield-alert')
                    <linearGradient id="{{ $uid }}_a" x1="6" y1="4" x2="30" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FB7185"/>
                        <stop offset="50%" stop-color="#E11D48"/>
                        <stop offset="100%" stop-color="#9F1239"/>
                    </linearGradient>
                    @break
                @case('shield-check')
                    <linearGradient id="{{ $uid }}_a" x1="6" y1="4" x2="30" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="55%" stop-color="#00703C"/>
                        <stop offset="100%" stop-color="#064E3B"/>
                    </linearGradient>
                    @break
                @case('wallet')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="11" x2="31" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FBBF24"/>
                        <stop offset="55%" stop-color="#D97706"/>
                        <stop offset="100%" stop-color="#92400E"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="9" y1="5" x2="27" y2="16" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="100%" stop-color="#1D70B8"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_c" x1="13" y1="7" x2="29" y2="16" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="100%" stop-color="#00703C"/>
                    </linearGradient>
                    @break
                @case('ticket')
                    <linearGradient id="{{ $uid }}_a" x1="4" y1="9" x2="32" y2="27" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="55%" stop-color="#00703C"/>
                        <stop offset="100%" stop-color="#064E3B"/>
                    </linearGradient>
                    @break
                @case('clock')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="5" x2="31" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FCD34D"/>
                        <stop offset="55%" stop-color="#F59E0B"/>
                        <stop offset="100%" stop-color="#B45309"/>
                    </linearGradient>
                    @break
                @case('upload-cloud')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="7" x2="31" y2="29" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#818CF8"/>
                        <stop offset="55%" stop-color="#4F46E5"/>
                        <stop offset="100%" stop-color="#3730A3"/>
                    </linearGradient>
                    @break
                @case('user')
                @case('login')
                    <linearGradient id="{{ $uid }}_a" x1="6" y1="5" x2="30" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#2DD4BF"/>
                        <stop offset="55%" stop-color="#0D9488"/>
                        <stop offset="100%" stop-color="#115E59"/>
                    </linearGradient>
                    @break
                @case('dashboard')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="5" x2="18" y2="18" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="100%" stop-color="#00703C"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="18" y1="5" x2="31" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#60A5FA"/>
                        <stop offset="100%" stop-color="#1D70B8"/>
                    </linearGradient>
                    @break
                @case('bell-alert')
                    <linearGradient id="{{ $uid }}_a" x1="7" y1="5" x2="29" y2="29" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FB7185"/>
                        <stop offset="52%" stop-color="#E11D48"/>
                        <stop offset="100%" stop-color="#9F1239"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="14" y1="26" x2="22" y2="32" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#D97706"/>
                    </linearGradient>
                    @break
                @case('headphones')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="5" x2="31" y2="30" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="52%" stop-color="#059669"/>
                        <stop offset="100%" stop-color="#064E3B"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="10" y1="16" x2="26" y2="30" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="100%" stop-color="#0284C7"/>
                    </linearGradient>
                    @break
                @case('heart-handshake')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="6" x2="31" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FB7185"/>
                        <stop offset="50%" stop-color="#EC4899"/>
                        <stop offset="100%" stop-color="#BE185D"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="10" y1="12" x2="26" y2="25" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FEF08A"/>
                        <stop offset="100%" stop-color="#F59E0B"/>
                    </linearGradient>
                    @break
                @case('book-open')
                    <linearGradient id="{{ $uid }}_a" x1="5" y1="6" x2="31" y2="30" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="52%" stop-color="#2563EB"/>
                        <stop offset="100%" stop-color="#1E3A8A"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_b" x1="16" y1="6" x2="22" y2="29" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#F59E0B"/>
                    </linearGradient>
                    @break
            @endswitch
        </defs>

        @switch($name)
            @case('map-pin')
                <ellipse cx="18" cy="29.5" rx="10.5" ry="3.4" fill="url(#{{ $uid }}_b)" opacity="0.85"/>
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M18 4.5C11.9 4.5 7 9.3 7 15.3C7 22.4 15.6 29.2 17.3 30.5C17.7 30.8 18.3 30.8 18.7 30.5C20.4 29.2 29 22.4 29 15.3C29 9.3 24.1 4.5 18 4.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <path d="M18 4.5C11.9 4.5 7 9.3 7 15.3C7 22.4 15.6 29.2 17.3 30.5C17.7 30.8 18.3 30.8 18.7 30.5C20.4 29.2 29 22.4 29 15.3C29 9.3 24.1 4.5 18 4.5Z" fill="url(#{{ $uid }}_spec)"/>
                    <circle cx="18" cy="14.8" r="4.4" fill="#FFFFFF"/>
                    <circle cx="18" cy="14.8" r="2" fill="#00703C"/>
                </g>
                @break

            @case('navigation')
                <circle cx="18" cy="18" r="13" fill="url(#{{ $uid }}_b)" opacity="0.5"/>
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M27.6 8.4L19.6 28.4C19.2 29.4 17.8 29.4 17.4 28.3L14.8 21.2L7.7 18.6C6.6 18.2 6.6 16.8 7.6 16.4L27.6 8.4Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1" stroke-linejoin="round"/>
                    <path d="M27.6 8.4L14.8 21.2L7.7 18.6C6.6 18.2 6.6 16.8 7.6 16.4L27.6 8.4Z" fill="url(#{{ $uid }}_spec)"/>
                </g>
                @break

            @case('compass')
                <g filter="url(#{{ $uid }}_ds)">
                    <circle cx="18" cy="18" r="13.2" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <circle cx="18" cy="18" r="13.2" fill="url(#{{ $uid }}_spec)"/>
                    <circle cx="18" cy="18" r="9.6" fill="rgba(255,255,255,0.16)"/>
                    <path d="M23.5 12.5L20.1 20.1L12.5 23.5L15.9 15.9L23.5 12.5Z" fill="#FFFFFF"/>
                    <path d="M23.5 12.5L20.1 20.1L15.9 15.9L23.5 12.5Z" fill="url(#{{ $uid }}_b)"/>
                    <circle cx="18" cy="18" r="1.7" fill="#FFFFFF"/>
                </g>
                @break

            @case('scan-eye')
                <g filter="url(#{{ $uid }}_ds)">
                    <rect x="4.5" y="4.5" width="27" height="27" rx="8" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <rect x="4.5" y="4.5" width="27" height="27" rx="8" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M10.5 13V11C10.5 10.2 11.2 9.5 12 9.5H14M22 9.5H24C24.8 9.5 25.5 10.2 25.5 11V13M25.5 23V25C25.5 25.8 24.8 26.5 24 26.5H22M14 26.5H12C11.2 26.5 10.5 25.8 10.5 25V23" stroke="rgba(255,255,255,0.9)" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="18" cy="18" r="5" fill="#FFFFFF"/>
                    <circle cx="18" cy="18" r="2.6" fill="url(#{{ $uid }}_b)"/>
                    <circle cx="16.9" cy="16.9" r="0.9" fill="#FFFFFF"/>
                </g>
                @break

            @case('file-text')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M9 5.5C9 4.4 9.9 3.5 11 3.5H21.2L28.5 10.8V29.5C28.5 30.6 27.6 31.5 26.5 31.5H11C9.9 31.5 9 30.6 9 29.5V5.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.9)" stroke-width="1.1"/>
                    <path d="M21 3.5V9.5C21 10.3 21.7 11 22.5 11H28.5L21 3.5Z" fill="url(#{{ $uid }}_b)"/>
                    <rect x="13" y="14.5" width="11.5" height="2.4" rx="1.2" fill="#1D70B8"/>
                    <rect x="13" y="19.2" width="11.5" height="2" rx="1" fill="#60A5FA"/>
                    <rect x="13" y="23.5" width="7.5" height="2" rx="1" fill="#93C5FD"/>
                    <circle cx="23.5" cy="25.5" r="2.8" fill="#00703C" stroke="#FFFFFF" stroke-width="1"/>
                </g>
                @break

            @case('shield-alert')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1" stroke-linejoin="round"/>
                    <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_spec)"/>
                    <rect x="16.6" y="11.5" width="2.8" height="8.5" rx="1.4" fill="#FFFFFF"/>
                    <circle cx="18" cy="23.6" r="1.7" fill="#FFFFFF"/>
                </g>
                @break

            @case('shield-check')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1" stroke-linejoin="round"/>
                    <path d="M18 4L29.5 8.5V17.4C29.5 24.4 24.6 29.6 18 32C11.4 29.6 6.5 24.4 6.5 17.4V8.5L18 4Z" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M13 18.2L16.5 21.7L23.5 14.5" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                @break

            @case('wallet')
                <g filter="url(#{{ $uid }}_ds)">
                    <rect x="8.5" y="5.5" width="17" height="11" rx="3" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.85)" stroke-width="0.9"/>
                    <rect x="12" y="8" width="16" height="10" rx="3" fill="url(#{{ $uid }}_c)" stroke="rgba(255,255,255,0.85)" stroke-width="0.9"/>
                    <rect x="5" y="11.5" width="26" height="19" rx="5.5" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <rect x="5" y="11.5" width="26" height="19" rx="5.5" fill="url(#{{ $uid }}_spec)"/>
                    <rect x="22" y="17.5" width="9.5" height="6.8" rx="3.4" fill="#FEF3C7" stroke="rgba(255,255,255,0.9)" stroke-width="0.9"/>
                    <circle cx="25.5" cy="20.9" r="1.5" fill="#B45309"/>
                </g>
                @break

            @case('ticket')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M6 10.5C6 9.1 7.1 8 8.5 8H27.5C28.9 8 30 9.1 30 10.5V15C28.3 15 27 16.3 27 18C27 19.7 28.3 21 30 21V25.5C30 26.9 28.9 28 27.5 28H8.5C7.1 28 6 26.9 6 25.5V21C7.7 21 9 19.7 9 18C9 16.3 7.7 15 6 15V10.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <path d="M6 10.5C6 9.1 7.1 8 8.5 8H27.5C28.9 8 30 9.1 30 10.5V15C28.3 15 27 16.3 27 18C27 19.7 28.3 21 30 21V25.5C30 26.9 28.9 28 27.5 28H8.5C7.1 28 6 26.9 6 25.5V21C7.7 21 9 19.7 9 18C9 16.3 7.7 15 6 15V10.5Z" fill="url(#{{ $uid }}_spec)"/>
                    <rect x="12.5" y="14.5" width="11" height="2.4" rx="1.2" fill="#FFFFFF"/>
                    <rect x="12.5" y="19.2" width="7.5" height="2" rx="1" fill="rgba(255,255,255,0.75)"/>
                </g>
                @break

            @case('clock')
                <g filter="url(#{{ $uid }}_ds)">
                    <circle cx="18" cy="18" r="13" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <circle cx="18" cy="18" r="13" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M18 11.2V18.2L22.6 20.8" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="18" cy="18.2" r="1.6" fill="#FFFFFF"/>
                </g>
                @break

            @case('upload-cloud')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M11 26.5H25.5C28.8 26.5 31.5 23.9 31.5 20.6C31.5 17.7 29.4 15.2 26.6 14.8C25.8 10.6 22.1 7.5 17.7 7.5C13.1 7.5 9.3 10.9 8.7 15.4C6.3 16.1 4.5 18.3 4.5 21C4.5 24 7.4 26.5 11 26.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <path d="M11 26.5H25.5C28.8 26.5 31.5 23.9 31.5 20.6C31.5 17.7 29.4 15.2 26.6 14.8C25.8 10.6 22.1 7.5 17.7 7.5C13.1 7.5 9.3 10.9 8.7 15.4C6.3 16.1 4.5 18.3 4.5 21C4.5 24 7.4 26.5 11 26.5Z" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M18 22.8V14.8M14.5 18L18 14.4L21.5 18" stroke="#FFFFFF" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                @break

            @case('user')
                <g filter="url(#{{ $uid }}_ds)">
                    <circle cx="18" cy="12.5" r="5.5" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <circle cx="18" cy="12.5" r="5.5" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M8.5 28.5C8.5 23.5 12.7 20 18 20C23.3 20 27.5 23.5 27.5 28.5C27.5 29.6 26.6 30.5 25.5 30.5H10.5C9.4 30.5 8.5 29.6 8.5 28.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <path d="M8.5 28.5C8.5 23.5 12.7 20 18 20C23.3 20 27.5 23.5 27.5 28.5C27.5 29.6 26.6 30.5 25.5 30.5H10.5C9.4 30.5 8.5 29.6 8.5 28.5Z" fill="url(#{{ $uid }}_spec)"/>
                </g>
                @break

            @case('login')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M10 29V15.5C10 10.5 13.6 6.5 18.5 6.5C23.4 6.5 27 10.5 27 15.5V29C27 30.1 26.1 31 25 31H12C10.9 31 10 30.1 10 29Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1.1"/>
                    <path d="M10 29V15.5C10 10.5 13.6 6.5 18.5 6.5C23.4 6.5 27 10.5 27 15.5V29C27 30.1 26.1 31 25 31H12C10.9 31 10 30.1 10 29Z" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M6.5 19H20.5M16.8 15.2L20.8 19L16.8 22.8" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                @break

            @case('dashboard')
                <g filter="url(#{{ $uid }}_ds)">
                    <rect x="5" y="5" width="11.5" height="11.5" rx="3.5" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <rect x="19.5" y="5" width="11.5" height="11.5" rx="3.5" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <rect x="5" y="19.5" width="11.5" height="11.5" rx="3.5" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                    <rect x="19.5" y="19.5" width="11.5" height="11.5" rx="3.5" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.85)" stroke-width="1"/>
                </g>
                @break

            @case('bell-alert')
                <g filter="url(#{{ $uid }}_ds)">
                    <circle cx="18" cy="27.8" r="3.4" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.85)" stroke-width="0.9"/>
                    <path d="M18 5.2C12.8 5.2 9.2 9.1 9.2 14.3V19.6L6.8 23.2C6.3 24 6.8 25 7.8 25H28.2C29.2 25 29.7 24 29.2 23.2L26.8 19.6V14.3C26.8 9.1 23.2 5.2 18 5.2Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.88)" stroke-width="1.1" stroke-linejoin="round"/>
                    <path d="M18 5.2C12.8 5.2 9.2 9.1 9.2 14.3V19.6L6.8 23.2C6.3 24 6.8 25 7.8 25H28.2C29.2 25 29.7 24 29.2 23.2L26.8 19.6V14.3C26.8 9.1 23.2 5.2 18 5.2Z" fill="url(#{{ $uid }}_spec)"/>
                    <circle cx="25.5" cy="9.5" r="3.2" fill="#FDE047" stroke="#FFFFFF" stroke-width="1"/>
                </g>
                @break

            @case('headphones')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M7.5 19V16.8C7.5 10.8 12.2 6 18 6C23.8 6 28.5 10.8 28.5 16.8V19" stroke="url(#{{ $uid }}_a)" stroke-width="3.4" stroke-linecap="round"/>
                    <rect x="5" y="16.5" width="6.2" height="11" rx="3.1" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                    <rect x="24.8" y="16.5" width="6.2" height="11" rx="3.1" fill="url(#{{ $uid }}_b)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                    <path d="M27.5 26.5C27.5 29 25 30.5 21 30.5H18.8" stroke="#059669" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="17.8" cy="30.5" r="2.2" fill="#34D399" stroke="#FFFFFF" stroke-width="0.9"/>
                </g>
                @break

            @case('heart-handshake')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M18 30.5C18 30.5 6 23.4 6 14.2C6 9.8 9.4 6.5 13.4 6.5C15.8 6.5 17.5 7.8 18 9.4C18.5 7.8 20.2 6.5 22.6 6.5C26.6 6.5 30 9.8 30 14.2C30 23.4 18 30.5 18 30.5Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.88)" stroke-width="1.1" stroke-linejoin="round"/>
                    <path d="M18 30.5C18 30.5 6 23.4 6 14.2C6 9.8 9.4 6.5 13.4 6.5C15.8 6.5 17.5 7.8 18 9.4C18.5 7.8 20.2 6.5 22.6 6.5C26.6 6.5 30 9.8 30 14.2C30 23.4 18 30.5 18 30.5Z" fill="url(#{{ $uid }}_spec)"/>
                    <path d="M13 17.5L16.5 21L23.5 14" stroke="url(#{{ $uid }}_b)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                @break

            @case('book-open')
                <g filter="url(#{{ $uid }}_ds)">
                    <path d="M5.5 9C5.5 7.6 6.6 6.5 8 6.5H15C16.7 6.5 18 7.8 18 9.5V29C18 27.6 16.9 26.5 15.5 26.5H8C6.6 26.5 5.5 25.4 5.5 24V9Z" fill="url(#{{ $uid }}_a)" stroke="rgba(255,255,255,0.88)" stroke-width="1"/>
                    <path d="M30.5 9C30.5 7.6 29.4 6.5 28 6.5H21C19.3 6.5 18 7.8 18 9.5V29C18 27.6 19.1 26.5 20.5 26.5H28C29.4 26.5 30.5 25.4 30.5 24V9Z" fill="#EFF6FF" stroke="rgba(255,255,255,0.9)" stroke-width="1"/>
                    <rect x="21" y="11.5" width="6.5" height="2" rx="1" fill="#3B82F6"/>
                    <rect x="21" y="15.8" width="6.5" height="2" rx="1" fill="#93C5FD"/>
                    <path d="M11 6.5H14.5V16L12.75 14.2L11 16V6.5Z" fill="url(#{{ $uid }}_b)"/>
                </g>
                @break
        @endswitch
    </svg>
</span>
