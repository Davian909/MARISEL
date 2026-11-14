@props([
    'variant' => 'deep', // 'deep' for dark hero, 'light' for light backgrounds
    'waveClass' => 'h-24 sm:h-28',
    'bubbles' => true,
    'particles' => true,
])

{{--
    MARISEL Ocean Hero Background
    Standardized decorative animated background for all blue-themed hero sections.
    - Pure CSS GPU-accelerated animations
    - pointer-events: none on all decorative elements
    - Full prefers-reduced-motion support (via app.css)
    - z-index managed: glow=0, bubbles=1, particles=1, waves=0 (layered within z-10 relative container)
--}}

{{-- Ambient Ocean Glow Orbs — MARISEL Blue & Cyan palette --}}
<div class="pointer-events-none absolute inset-0 overflow-hidden z-0" aria-hidden="true">
    <div class="absolute top-[-20%] left-[-10%] w-[55%] h-[55%] rounded-full blur-3xl animate-ocean-glow" style="background: rgba(0,166,251,0.12);"></div>
    <div class="absolute bottom-[-15%] right-[-5%] w-[45%] h-[60%] rounded-full blur-3xl animate-ocean-glow-reverse" style="background: rgba(114,221,247,0.09);"></div>
    <div class="absolute top-[30%] right-[20%] w-[25%] h-[30%] rounded-full blur-2xl animate-ocean-glow" style="animation-delay: -4s; background: rgba(0,102,204,0.10);"></div>
</div>

@if($bubbles)
{{-- Rising Marine Bubbles --}}
<div class="pointer-events-none absolute inset-0 overflow-hidden z-[1]" aria-hidden="true">
    <div class="marine-bubble absolute rounded-full bg-white/8 backdrop-blur-[1px] border border-white/10"
         style="width:8px;height:8px;left:12%;bottom:-12px;animation-delay:0s;animation-duration:12s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/6 backdrop-blur-[1px] border border-white/8"
         style="width:14px;height:14px;left:28%;bottom:-18px;animation-delay:-3s;animation-duration:16s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/10 backdrop-blur-[1px] border border-white/12"
         style="width:6px;height:6px;left:45%;bottom:-8px;animation-delay:-6s;animation-duration:11s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/7 backdrop-blur-[1px] border border-white/9"
         style="width:11px;height:11px;left:62%;bottom:-14px;animation-delay:-9s;animation-duration:14s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/9 backdrop-blur-[1px] border border-white/11"
         style="width:5px;height:5px;left:78%;bottom:-7px;animation-delay:-2s;animation-duration:10s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/6 backdrop-blur-[1px] border border-white/8"
         style="width:16px;height:16px;left:88%;bottom:-20px;animation-delay:-7s;animation-duration:18s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/8 backdrop-blur-[1px] border border-white/10"
         style="width:9px;height:9px;left:5%;bottom:-11px;animation-delay:-11s;animation-duration:13s;"></div>
    <div class="marine-bubble absolute rounded-full bg-white/7 backdrop-blur-[1px] border border-white/9"
         style="width:12px;height:12px;left:55%;bottom:-15px;animation-delay:-5s;animation-duration:15s;"></div>
</div>
@endif

@if($particles)
{{-- Drifting Marine Particles --}}
<div class="pointer-events-none absolute inset-0 overflow-hidden z-[1]" aria-hidden="true">
    <div class="marine-particle absolute rounded-full bg-secondary-container/30"
         style="width:4px;height:4px;top:20%;left:8%;animation-delay:0s;animation-duration:20s;"></div>
    <div class="marine-particle absolute rounded-full bg-tertiary-container/25"
         style="width:3px;height:3px;top:60%;left:22%;animation-delay:-8s;animation-duration:25s;"></div>
    <div class="marine-particle absolute rounded-full bg-secondary-container/20"
         style="width:5px;height:5px;top:35%;left:70%;animation-delay:-15s;animation-duration:22s;"></div>
    <div class="marine-particle absolute rounded-full bg-tertiary-container/30"
         style="width:3px;height:3px;top:75%;left:85%;animation-delay:-5s;animation-duration:18s;"></div>
    <div class="marine-particle absolute rounded-full bg-secondary-container/25"
         style="width:4px;height:4px;top:10%;left:50%;animation-delay:-12s;animation-duration:28s;"></div>
    <div class="marine-particle absolute rounded-full bg-tertiary-container/20"
         style="width:6px;height:6px;top:50%;left:40%;animation-delay:-3s;animation-duration:24s;"></div>
</div>
@endif

{{-- Ocean Wave Divider at bottom --}}
@include('partials.marisel-ocean-waves', ['variant' => $variant, 'class' => $waveClass])

{{-- 🐟 Fish Swimming + Rain Effect + Small Jumping Fish --}}
{{-- SVG Fish 1: main swimmer (left to right) --}}
<div class="pointer-events-none absolute inset-0 overflow-hidden z-[2]" aria-hidden="true">
    {{-- Swimming fish 1 --}}
    <div class="animate-fish-swim-1 absolute" style="bottom: 18%; left: -60px;">
        <svg width="38" height="18" viewBox="0 0 38 18" fill="none" xmlns="http://www.w3.org/2000/svg" opacity="0.55">
            <ellipse cx="22" cy="9" rx="14" ry="7" fill="#72DDF7"/>
            <polygon points="0,2 12,9 0,16" fill="#00A6FB"/>
            <circle cx="32" cy="7" r="2" fill="#061A40" opacity="0.8"/>
            <line x1="10" y1="9" x2="20" y2="9" stroke="#DFF6FF" stroke-width="1" opacity="0.4"/>
        </svg>
    </div>
    {{-- Swimming fish 2 (smaller, different depth) --}}
    <div class="animate-fish-swim-2 absolute" style="bottom: 32%; left: -40px; transform: scaleX(-1);">
        <svg width="26" height="13" viewBox="0 0 38 18" fill="none" xmlns="http://www.w3.org/2000/svg" opacity="0.40">
            <ellipse cx="22" cy="9" rx="14" ry="7" fill="#00A6FB"/>
            <polygon points="0,2 12,9 0,16" fill="#0066CC"/>
            <circle cx="32" cy="7" r="2" fill="#061A40" opacity="0.8"/>
        </svg>
    </div>
    {{-- Small jumping fish (brief arc from water surface) --}}
    <div class="animate-fish-jump absolute" style="bottom: 8%; left: 65%;">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" opacity="0.60">
            <ellipse cx="10" cy="12" rx="7" ry="4" fill="#72DDF7" transform="rotate(-35 10 12)"/>
            <polygon points="2,18 8,10 3,8" fill="#00A6FB"/>
            <circle cx="14" cy="9" r="1.2" fill="#061A40" opacity="0.9"/>
        </svg>
    </div>
    {{-- Second small jumping fish --}}
    <div class="animate-fish-jump absolute" style="bottom: 8%; left: 30%; animation-delay: -8s; animation-duration: 25s;">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" opacity="0.45">
            <ellipse cx="10" cy="12" rx="7" ry="4" fill="#DFF6FF" transform="rotate(-40 10 12)"/>
            <polygon points="2,18 8,10 3,8" fill="#72DDF7"/>
            <circle cx="14" cy="9" r="1.2" fill="#0353A4" opacity="0.9"/>
        </svg>
    </div>
    {{-- Rain streaks (subtle, 6 drops) --}}
    <div class="animate-rain-streak absolute rounded-full" style="width:1.5px;height:12px;top:-5%;left:15%;background:rgba(114,221,247,0.30);animation-delay:0s;animation-duration:2.8s;"></div>
    <div class="animate-rain-streak absolute rounded-full" style="width:1px;height:9px;top:-5%;left:30%;background:rgba(0,166,251,0.22);animation-delay:-0.9s;animation-duration:3.2s;"></div>
    <div class="animate-rain-streak absolute rounded-full" style="width:1.5px;height:14px;top:-5%;left:50%;background:rgba(114,221,247,0.28);animation-delay:-1.6s;animation-duration:2.6s;"></div>
    <div class="animate-rain-streak absolute rounded-full" style="width:1px;height:10px;top:-5%;left:68%;background:rgba(0,166,251,0.20);animation-delay:-0.4s;animation-duration:3.5s;"></div>
    <div class="animate-rain-streak absolute rounded-full" style="width:1.5px;height:11px;top:-5%;left:82%;background:rgba(114,221,247,0.25);animation-delay:-2.1s;animation-duration:2.9s;"></div>
    <div class="animate-rain-streak absolute rounded-full" style="width:1px;height:8px;top:-5%;left:92%;background:rgba(223,246,255,0.18);animation-delay:-1.3s;animation-duration:3.1s;"></div>
</div>
