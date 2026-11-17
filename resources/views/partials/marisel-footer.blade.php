<footer class="w-full py-8 border-t border-[#72DDF7]/30 text-center relative overflow-hidden"
        style="background: linear-gradient(180deg, #DFF6FF 0%, #c8eaf8 40%, #a8d8f0 100%);">
    {{-- Multi-layer ocean wave animation using MARISEL palette --}}
    @include('partials.marisel-ocean-waves', ['variant' => 'light', 'class' => 'h-14 opacity-70'])

    {{-- Subtle Light Cyan glow orbs in footer --}}
    <div class="pointer-events-none absolute -top-6 left-1/4 w-48 h-24 rounded-full blur-2xl opacity-40"
         style="background: rgba(0,166,251,0.18);"></div>
    <div class="pointer-events-none absolute -top-4 right-1/4 w-40 h-20 rounded-full blur-2xl opacity-30"
         style="background: rgba(114,221,247,0.22);"></div>

    <div class="relative z-10 flex flex-col items-center justify-center gap-2 pt-2">
        {{-- MARISEL palette accent stripe --}}
        <div class="flex items-center gap-1.5 mb-1" aria-hidden="true">
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#061A40;opacity:0.7;"></span>
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#0353A4;opacity:0.75;"></span>
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#0066CC;opacity:0.80;"></span>
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#00A6FB;opacity:0.85;"></span>
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#72DDF7;opacity:0.90;"></span>
            <span class="inline-block w-3 h-1.5 rounded-full" style="background:#DFF6FF;opacity:0.95;"></span>
        </div>
        <p class="text-xs font-bold tracking-wide" style="color:#0353A4;">MARISEL — Marine &amp; Intelegence For Sustainable Fisharies and Coastal Resillience</p>
        <p class="text-[11px]" style="color:#526579;">Wilayah Studi Perairan Sekitar Pulau Sangiang &amp; Selat Sunda · © 2026 Hak Cipta Dilindungi</p>
    </div>
</footer>
