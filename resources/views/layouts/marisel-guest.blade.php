<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => $title ?? null])
</head>
<body class="marisel-body min-h-screen font-marisel text-on-surface antialiased overflow-x-hidden selection:bg-secondary/20 selection:text-secondary relative"
      style="background: linear-gradient(145deg, #061A40 0%, #0353A4 40%, #0066CC 70%, #00A6FB 90%, #72DDF7 100%);">
    <x-marisel-marine-bg :showRain="true" :showFish="true" :showParticles="true" gradient="deep" />
    <main class="w-full min-h-screen flex items-center justify-center p-gutter relative overflow-hidden">
        <!-- Floating Animated Oceanic Glow Orbs (MARISEL Palette) -->
        <!-- Top-left: Electric Cyan #00A6FB -->
        <div class="absolute -top-32 -left-24 w-[28rem] h-[28rem] rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow" style="background: rgba(0,166,251,0.22);"></div>
        <!-- Bottom-right: Light Cyan #72DDF7 -->
        <div class="absolute -bottom-24 -right-24 w-[32rem] h-[32rem] rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow-reverse" style="background: rgba(114,221,247,0.16);"></div>
        <!-- Center: Deep Blue #0353A4 -->
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-80 h-80 rounded-full blur-3xl pointer-events-none -z-10 animate-pulse" style="background: rgba(3,83,164,0.28);"></div>
        <!-- Top-right: Ocean Blue #0066CC -->
        <div class="absolute -top-10 right-[10%] w-64 h-64 rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow" style="background: rgba(0,102,204,0.18); animation-delay: -6s;"></div>
        <!-- Bottom-left: Ice Blue #DFF6FF -->
        <div class="absolute bottom-[10%] left-[8%] w-56 h-56 rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow-reverse" style="background: rgba(223,246,255,0.12); animation-delay: -10s;"></div>

        <!-- Moving Ocean Waves at Bottom (MARISEL palette: Electric Cyan → Deep Blue → Midnight Navy) -->
        @include('partials.marisel-ocean-waves', ['variant' => 'deep', 'class' => 'h-32 sm:h-44'])

        <div class="flex flex-col w-full items-center justify-center relative py-12 z-10">
            {{ $slot }}

            <footer class="mt-8 py-4 text-center select-none">
                <p class="text-xs tracking-wider" style="color: rgba(223,246,255,0.70);">© 2026. MARISEL. Seluruh hak cipta dilindungi.</p>
            </footer>
        </div>
    </main>

    @fluxScripts
</body>
</html>
