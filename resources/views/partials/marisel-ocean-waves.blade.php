@props([
    'class' => '',
    'variant' => 'light', // 'light' for light backgrounds, 'deep' for dark oceanic backgrounds
])

@php
    if ($variant === 'deep') {
        // MARISEL Blue & Cyan Futuristic palette — dark oceanic (login / register / hero)
        // Colors: Electric Cyan #00A6FB → Ocean Blue #0066CC → Deep Blue #0353A4 → Midnight Navy #061A40
        $fill1 = 'rgba(0,166,251,0.22)';   // Electric Cyan #00A6FB (top shimmer)
        $fill2 = 'rgba(0,102,204,0.38)';   // Ocean Blue #0066CC
        $fill3 = 'rgba(3,83,164,0.65)';    // Deep Blue #0353A4
        $fill4 = 'rgba(6,26,64,0.96)';     // Midnight Navy #061A40 (deepest layer)
    } else {
        // MARISEL Blue & Cyan Futuristic palette — light marine (user page bottom)
        // Colors: Light Cyan #72DDF7 → Electric Cyan #00A6FB → Ocean Blue #0066CC → Ice Blue #DFF6FF
        $fill1 = 'rgba(114,221,247,0.45)'; // Light Cyan #72DDF7 (top shimmer)
        $fill2 = 'rgba(0,166,251,0.28)';   // Electric Cyan #00A6FB
        $fill3 = 'rgba(0,102,204,0.18)';   // Ocean Blue #0066CC
        $fill4 = 'rgba(223,246,255,0.90)'; // Ice Blue #DFF6FF (soft bottom)
    }
@endphp

<div class="pointer-events-none absolute bottom-0 left-0 w-full overflow-hidden leading-none z-0 {{ $class }}">
    <svg class="ocean-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
         viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="marisel-gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="ocean-wave-parallax">
            <use xlink:href="#marisel-gentle-wave" x="48" y="0" fill="{{ $fill1 }}" />
            <use xlink:href="#marisel-gentle-wave" x="48" y="3" fill="{{ $fill2 }}" />
            <use xlink:href="#marisel-gentle-wave" x="48" y="5" fill="{{ $fill3 }}" />
            <use xlink:href="#marisel-gentle-wave" x="48" y="7" fill="{{ $fill4 }}" />
        </g>
    </svg>
</div>
