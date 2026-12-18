{{-- Floating Book Stage & Live Line Animations --}}
<div class="flex items-center justify-center">
    <div id="bookStage" class="book-stage" aria-label="Ilustrasi buku panduan warga melayang">
        {{-- Gentle Expanding Editorial Ripple Waves --}}
        <div class="ripple-wave" aria-hidden="true"></div>
        <div class="ripple-wave delay-1" aria-hidden="true"></div>

        {{-- Precision Architectural SVG Backdrop (viewBox="0 0 560 500") --}}
        <svg id="stageBackdropSvg" class="stage-svg" viewBox="0 0 560 500" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                {{-- Tapered Light Streak Gradients --}}
                <linearGradient id="streakEmerald" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#00703C" stop-opacity="0" />
                    <stop offset="65%" stop-color="#00703C" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#35B88A" stop-opacity="1" />
                </linearGradient>

                <linearGradient id="streakJade" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#35B88A" stop-opacity="0" />
                    <stop offset="65%" stop-color="#087F5B" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#35B88A" stop-opacity="1" />
                </linearGradient>

                <linearGradient id="streakGold" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#D6A44A" stop-opacity="0" />
                    <stop offset="65%" stop-color="#B38129" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#D6A44A" stop-opacity="1" />
                </linearGradient>

                {{-- Four Graceful Cubic-Bezier Signal Guide Paths --}}
                <path id="signalPath1" d="M 64 108 C 142 132, 186 178, 242 218" />
                <path id="signalPath2" d="M 496 104 C 418 130, 374 176, 318 218" />
                <path id="signalPath3" d="M 76 388 C 150 358, 192 314, 242 276" />
                <path id="signalPath4" d="M 484 386 C 410 356, 368 312, 318 276" />
            </defs>

            {{-- Outer Reference Hairline Circle + Subtle Cardinal Coordinate Ticks --}}
            <g opacity="0.85">
                <circle cx="280" cy="246" r="204" stroke="#00703C" stroke-opacity="0.13" stroke-width="1" />
                <line x1="280" y1="34" x2="280" y2="48" stroke="#00703C" stroke-opacity="0.32" stroke-width="1.2" />
                <line x1="280" y1="444" x2="280" y2="458" stroke="#00703C" stroke-opacity="0.32" stroke-width="1.2" />
                <line x1="68" y1="246" x2="82" y2="246" stroke="#00703C" stroke-opacity="0.32" stroke-width="1.2" />
                <line x1="478" y1="246" x2="492" y2="246" stroke="#00703C" stroke-opacity="0.32" stroke-width="1.2" />
            </g>

            {{-- Counter-Rotating Geometric Orbital Circles --}}
            <g class="orbit-cw">
                <circle cx="280" cy="246" r="172" stroke="#00703C" stroke-opacity="0.2" stroke-width="1.15" stroke-dasharray="5 9" />
                <circle cx="280" cy="74" r="3.5" fill="#00703C" />
                <circle cx="280" cy="418" r="3" fill="#D6A44A" />
            </g>

            <g class="orbit-ccw">
                <circle cx="280" cy="246" r="134" stroke="#00703C" stroke-opacity="0.15" stroke-width="1" stroke-dasharray="2 8" />
                <circle cx="414" cy="246" r="3" fill="#35B88A" />
                <circle cx="146" cy="246" r="2.8" fill="#D6A44A" />
            </g>

            {{-- Four Curved Cubic-Bezier Signal Guide Lines (Base + Animated Dash Flow) --}}
            <use href="#signalPath1" stroke="#00703C" stroke-opacity="0.14" stroke-width="1.25" stroke-linecap="round" />
            <use href="#signalPath1" stroke="#00703C" stroke-opacity="0.32" stroke-width="1.25" stroke-linecap="round" class="signal-flow" />

            <use href="#signalPath2" stroke="#087F5B" stroke-opacity="0.14" stroke-width="1.25" stroke-linecap="round" />
            <use href="#signalPath2" stroke="#35B88A" stroke-opacity="0.34" stroke-width="1.25" stroke-linecap="round" class="signal-flow reverse" />

            <use href="#signalPath3" stroke="#D6A44A" stroke-opacity="0.18" stroke-width="1.25" stroke-linecap="round" />
            <use href="#signalPath3" stroke="#D6A44A" stroke-opacity="0.38" stroke-width="1.25" stroke-linecap="round" class="signal-flow" />

            <use href="#signalPath4" stroke="#00703C" stroke-opacity="0.14" stroke-width="1.25" stroke-linecap="round" />
            <use href="#signalPath4" stroke="#00703C" stroke-opacity="0.3" stroke-width="1.25" stroke-linecap="round" class="signal-flow reverse" />

            {{-- Smooth Tapered Light Streaks Gliding via SVG <animateMotion> --}}
            <g>
                <rect x="-26" y="-1.5" width="28" height="3" rx="1.5" fill="url(#streakEmerald)" />
                <circle cx="2" cy="0" r="2.4" fill="#35B88A" />
                <animateMotion dur="4.2s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines="0.25 0.1 0.25 1">
                    <mpath href="#signalPath1" />
                </animateMotion>
            </g>

            <g>
                <rect x="-24" y="-1.5" width="26" height="3" rx="1.5" fill="url(#streakJade)" />
                <circle cx="2" cy="0" r="2.3" fill="#35B88A" />
                <animateMotion dur="4.6s" begin="1.1s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines="0.25 0.1 0.25 1">
                    <mpath href="#signalPath2" />
                </animateMotion>
            </g>

            <g>
                <rect x="-24" y="-1.5" width="26" height="3" rx="1.5" fill="url(#streakGold)" />
                <circle cx="2" cy="0" r="2.3" fill="#D6A44A" />
                <animateMotion dur="4.4s" begin="2.1s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines="0.25 0.1 0.25 1">
                    <mpath href="#signalPath3" />
                </animateMotion>
            </g>

            <g>
                <rect x="-22" y="-1.4" width="24" height="2.8" rx="1.4" fill="url(#streakEmerald)" />
                <circle cx="2" cy="0" r="2.2" fill="#00703C" />
                <animateMotion dur="4.8s" begin="3.0s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines="0.25 0.1 0.25 1">
                    <mpath href="#signalPath4" />
                </animateMotion>
            </g>
        </svg>

        {{-- Centerpiece: Levitating SAKPINTU Edukasi Illustration + Floor Shadow --}}
        <div id="bookParallax" class="book-parallax">
            <div id="bookDropZone" class="book-levitate">
                {{-- Hero Illustration PNG --}}
                <img
                    id="customBookImg"
                    src="{{ asset('images/sakpintu/hero-edukasi.webp') }}"
                    alt="Ilustrasi SAKPINTU Edukasi: belajar, simulasi, dan siap mengurus layanan publik"
                    class="h-auto w-[320px] select-none object-contain drop-shadow-[0_24px_30px_rgba(7,61,48,0.18)] sm:w-[390px] lg:w-[410px]"
                />
            </div>

            {{-- Synchronized Soft Oval Floor Shadow --}}
            <div class="book-shadow" aria-hidden="true"></div>
        </div>
    </div>
</div>
