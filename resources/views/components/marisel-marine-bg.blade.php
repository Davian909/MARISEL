@props([
    'showRain' => false,
    'showFish' => true,
    'showParticles' => true,
    'gradient' => 'ocean', // 'ocean', 'deep', 'aquatic', 'teal'
])

@php
    $gradientClass = match($gradient) {
        'deep' => 'bg-gradient-to-b from-[#00172e] via-[#00274c] to-[#013364]',
        'aquatic' => 'bg-gradient-to-b from-[#0b2545] via-[#134074] to-[#1d5b79]',
        'teal' => 'bg-gradient-to-b from-[#022c43] via-[#053f5e] to-[#115173]',
        default => 'bg-gradient-to-b from-[#002244] via-[#023e7d] to-[#0466c8]',
    };
@endphp

<div class="fixed inset-0 pointer-events-none -z-10 select-none overflow-hidden {{ $gradientClass }}" aria-hidden="true">
    {{-- Ambient Radial Glow Orbs --}}
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-sky-400/10 blur-3xl animate-ocean-glow"></div>
    <div class="absolute -bottom-32 -right-32 w-[32rem] h-[32rem] rounded-full bg-teal-400/10 blur-3xl animate-ocean-glow-reverse"></div>
    <div class="absolute top-1/2 left-1/3 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-cyan-300/5 blur-3xl animate-gentle-float"></div>

    {{-- Subtle Rain Shimmer (if enabled) --}}
    @if($showRain)
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-[15%] w-[1.5px] h-16 bg-gradient-to-b from-transparent to-sky-200 animate-rain-streak" style="animation-duration: 2.4s; animation-delay: 0.2s;"></div>
            <div class="absolute top-0 left-[35%] w-[1.5px] h-20 bg-gradient-to-b from-transparent to-cyan-200 animate-rain-streak" style="animation-duration: 3.1s; animation-delay: 0.7s;"></div>
            <div class="absolute top-0 left-[55%] w-[1.5px] h-14 bg-gradient-to-b from-transparent to-sky-300 animate-rain-streak" style="animation-duration: 2.7s; animation-delay: 1.2s;"></div>
            <div class="absolute top-0 left-[75%] w-[1.5px] h-18 bg-gradient-to-b from-transparent to-blue-200 animate-rain-streak" style="animation-duration: 2.9s; animation-delay: 0.4s;"></div>
            <div class="absolute top-0 left-[90%] w-[1.5px] h-16 bg-gradient-to-b from-transparent to-cyan-300 animate-rain-streak" style="animation-duration: 3.3s; animation-delay: 1.6s;"></div>
        </div>
    @endif

    {{-- Floating Oceanic Bubbles & Particles (if enabled) --}}
    @if($showParticles)
        <div class="absolute inset-0">
            <div class="marine-bubble w-3 h-3 left-[10%]" style="animation-duration: 16s; animation-delay: 0s;"></div>
            <div class="marine-bubble w-4 h-4 left-[28%]" style="animation-duration: 18s; animation-delay: 3s;"></div>
            <div class="marine-bubble w-2.5 h-2.5 left-[48%]" style="animation-duration: 14s; animation-delay: 6s;"></div>
            <div class="marine-bubble w-3.5 h-3.5 left-[68%]" style="animation-duration: 20s; animation-delay: 2s;"></div>
            <div class="marine-bubble w-2 h-2 left-[86%]" style="animation-duration: 15s; animation-delay: 5s;"></div>
            <div class="marine-particle w-1.5 h-1.5 top-[25%] left-[20%]" style="animation-duration: 9s; animation-delay: 1s;"></div>
            <div class="marine-particle w-2 h-2 top-[55%] left-[70%]" style="animation-duration: 12s; animation-delay: 4s;"></div>
            <div class="marine-particle w-1.5 h-1.5 top-[80%] left-[40%]" style="animation-duration: 10s; animation-delay: 2.5s;"></div>
        </div>
    @endif

    {{-- Swimming Fish Silhouettes (Selar Kuning / Selaroides leptolepis) --}}
    @if($showFish)
        {{-- Fish 1: Upper Swimmer (Left to Right) --}}
        <div class="absolute top-[28%] left-0 animate-fish-swim-1">
            <svg class="w-16 h-8 text-cyan-200/25 drop-shadow-[0_2px_8px_rgba(56,189,248,0.2)]" viewBox="0 0 100 40" fill="currentColor">
                <!-- Selaroides leptolepis stylized streamlined body with distinctive yellow lateral stripe accent -->
                <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" />
                <path d="M30 11 Q 45 4, 52 12 Z" opacity="0.7" />
                <path d="M42 27 Q 48 34, 55 26 Z" opacity="0.6" />
                <!-- Lateral stripe -->
                <path d="M22 20 Q 50 17, 85 20" stroke="rgba(253, 224, 71, 0.45)" stroke-width="2" fill="none" />
            </svg>
        </div>

        {{-- Fish 2: Lower-Mid Swimmer (Delayed Left to Right) --}}
        <div class="absolute top-[62%] left-0 animate-fish-swim-2">
            <svg class="w-20 h-10 text-sky-200/20 drop-shadow-[0_2px_8px_rgba(56,189,248,0.15)]" viewBox="0 0 100 40" fill="currentColor">
                <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" />
                <path d="M30 11 Q 45 4, 52 12 Z" opacity="0.7" />
                <path d="M42 27 Q 48 34, 55 26 Z" opacity="0.6" />
                <path d="M22 20 Q 50 17, 85 20" stroke="rgba(253, 224, 71, 0.35)" stroke-width="2" fill="none" />
            </svg>
        </div>

        {{-- Fish 3: Breaching/Jumping Fish (Surfacing/Jumping briefly) --}}
        <div class="absolute bottom-[22%] right-[18%] animate-fish-jump">
            <svg class="w-14 h-7 text-cyan-300/30 drop-shadow-[0_2px_8px_rgba(56,189,248,0.25)]" viewBox="0 0 100 40" fill="currentColor">
                <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" />
                <path d="M30 11 Q 45 4, 52 12 Z" opacity="0.7" />
                <path d="M42 27 Q 48 34, 55 26 Z" opacity="0.6" />
                <path d="M22 20 Q 50 17, 85 20" stroke="rgba(253, 224, 71, 0.45)" stroke-width="2" fill="none" />
            </svg>
            <div class="w-8 h-2 rounded-full border border-cyan-200/30 mx-auto -mt-1 scale-75 animate-ping opacity-25"></div>
        </div>
    @endif
</div>
