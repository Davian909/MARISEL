<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => $title ?? null])
</head>
<body class="marisel-body min-h-screen font-marisel text-on-surface antialiased overflow-x-hidden selection:bg-secondary/20 selection:text-secondary relative"
      style="background: linear-gradient(145deg, #061A40 0%, #0353A4 45%, #0066CC 72%, #00A6FB 100%);">
    <main class="w-full min-h-screen flex items-center justify-center p-gutter relative overflow-hidden">
        <!-- MARISEL Palette Animated Glow Orbs -->
        <div class="absolute -top-24 -left-20 w-96 h-96 rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow" style="background: rgba(0,166,251,0.18);"></div>
        <div class="absolute -bottom-20 -right-20 w-[30rem] h-[30rem] rounded-full blur-3xl pointer-events-none -z-10 animate-ocean-glow-reverse" style="background: rgba(114,221,247,0.12);"></div>
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-80 h-80 rounded-full blur-3xl pointer-events-none -z-10 animate-pulse" style="background: rgba(3,83,164,0.22);"></div>

        <!-- Moving Ocean Waves at Bottom — Deep variant untuk background gelap -->
        @include('partials.marisel-ocean-waves', ['variant' => 'deep', 'class' => 'h-32 sm:h-40'])

        <div class="flex flex-col w-full items-center justify-center relative py-12 z-10">
            {{ $slot }}

            <footer class="mt-8 py-4 text-center select-none">
                <p class="text-xs text-white/50 tracking-wider">© 2026. MARISEL. Seluruh hak cipta dilindungi.</p>
            </footer>
        </div>
    </main>

    @fluxScripts
</body>
</html>
