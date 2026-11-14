<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => $title ?? null])
</head>
<body class="marisel-body min-h-screen bg-[#F4F9FC] font-marisel text-on-surface antialiased overflow-x-hidden selection:bg-secondary/20 selection:text-secondary flex flex-col">
    <!-- Fixed Top Navbar -->
    @include('partials.marisel-navbar')

    <!-- Main Content Area -->
    <main class="w-full pt-20 flex-1 relative overflow-hidden"
          style="background: linear-gradient(180deg, #DFF6FF 0%, #EAF4FA 20%, #F3F8FC 55%, #EDF5FA 100%);">
        {{-- Subtle Ambient Marine Atmosphere (MARISEL Palette: Ice Blue → Electric Cyan → Ocean Blue) --}}
        <div class="fixed inset-0 pointer-events-none -z-10 select-none overflow-hidden" aria-hidden="true">
            {{-- Marine Glow Orbs — MARISEL Blue & Cyan palette --}}
            <div class="absolute -top-40 -left-40 w-[32rem] h-[32rem] rounded-full blur-3xl animate-ocean-glow"
                 style="background: rgba(114,221,247,0.20);"></div>  {{-- Light Cyan #72DDF7 --}}
            <div class="absolute top-1/3 -right-32 w-[28rem] h-[28rem] rounded-full blur-3xl animate-ocean-glow-reverse"
                 style="background: rgba(0,166,251,0.14);"></div>    {{-- Electric Cyan #00A6FB --}}
            <div class="absolute bottom-10 left-1/4 w-96 h-96 rounded-full blur-3xl animate-gentle-float"
                 style="background: rgba(0,102,204,0.08);"></div>    {{-- Ocean Blue #0066CC --}}
            <div class="absolute top-[60%] right-[10%] w-72 h-72 rounded-full blur-3xl animate-ocean-glow"
                 style="background: rgba(3,83,164,0.06); animation-delay: -8s;"></div> {{-- Deep Blue #0353A4 --}}

            {{-- Swimming Fish Silhouettes (Subtle Selar Kuning) --}}
            <div class="absolute top-[32%] left-0 animate-fish-swim-1 opacity-25">
                <svg class="w-16 h-8" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" fill="#00A6FB" opacity="0.6"/>
                    <path d="M30 11 Q 45 4, 52 12 Z" fill="#0066CC" opacity="0.5"/>
                    <path d="M42 27 Q 48 34, 55 26 Z" fill="#0066CC" opacity="0.4"/>
                    <path d="M22 20 Q 50 17, 85 20" stroke="#FFC857" stroke-width="1.5" fill="none" opacity="0.5"/>
                </svg>
            </div>
            <div class="absolute top-[68%] left-0 animate-fish-swim-2 opacity-20">
                <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" fill="#72DDF7" opacity="0.55"/>
                    <path d="M30 11 Q 45 4, 52 12 Z" fill="#00A6FB" opacity="0.5"/>
                    <path d="M42 27 Q 48 34, 55 26 Z" fill="#00A6FB" opacity="0.4"/>
                    <path d="M22 20 Q 50 17, 85 20" stroke="#FFC857" stroke-width="1.5" fill="none" opacity="0.45"/>
                </svg>
            </div>

            {{-- Fish 3: Breaching/Jumping Fish --}}
            <div class="absolute bottom-[25%] right-[16%] animate-fish-jump opacity-20">
                <svg class="w-14 h-7" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 20 Q 25 8, 65 14 Q 82 17, 95 10 L 90 20 L 95 30 Q 82 23, 65 26 Q 25 32, 5 20 Z" fill="#0066CC" opacity="0.5"/>
                    <path d="M30 11 Q 45 4, 52 12 Z" fill="#0353A4" opacity="0.4"/>
                    <path d="M42 27 Q 48 34, 55 26 Z" fill="#0353A4" opacity="0.35"/>
                    <path d="M22 20 Q 50 17, 85 20" stroke="#FFC857" stroke-width="1.5" fill="none" opacity="0.5"/>
                </svg>
                <div class="w-8 h-2 rounded-full border mx-auto -mt-1 scale-75 animate-ping opacity-20"
                     style="border-color: rgba(0,166,251,0.5);"></div>
            </div>

            {{-- Floating Oceanic Micro-particles (MARISEL palette) --}}
            <div class="marine-particle w-1.5 h-1.5 absolute opacity-30" style="top:20%;left:15%;animation-duration:10s;background:rgba(0,166,251,0.6);"></div>
            <div class="marine-particle w-2 h-2 absolute opacity-25" style="top:45%;left:80%;animation-duration:13s;animation-delay:3s;background:rgba(114,221,247,0.5);"></div>
            <div class="marine-particle w-1.5 h-1.5 absolute opacity-35" style="top:75%;left:30%;animation-duration:11s;animation-delay:1.5s;background:rgba(0,102,204,0.4);"></div>
            <div class="marine-particle w-1 h-1 absolute opacity-20" style="top:60%;left:55%;animation-duration:16s;animation-delay:5s;background:rgba(3,83,164,0.4);"></div>
        </div>

        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('partials.marisel-footer')

    <!-- Logout Modal -->
    @include('partials.marisel-logout-modal')

    @fluxScripts
</body>
</html>
