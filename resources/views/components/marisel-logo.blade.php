@props([
    'variant' => 'horizontal', // 'horizontal', 'stacked', 'icon', 'full'
    'class' => '',
    'size' => null, // 'sm', 'md', 'lg', 'xl'
])

@php
    $hasPng = file_exists(public_path('images/logo-marisel.png'));
    $hasIcon = file_exists(public_path('images/logo-marisel-icon.png'));
    $hasSvg = file_exists(public_path('images/logo-marisel.svg'));

    // Determine height based on size prop or variant
    $heightClass = match ($size) {
        'sm' => 'h-8 sm:h-9',
        'md' => 'h-10 sm:h-11',
        'lg' => 'h-12 sm:h-14',
        'xl' => 'h-24 sm:h-28',
        default => match ($variant) {
            'stacked' => 'h-32 sm:h-36',
            'icon' => 'h-10 w-10',
            'full' => 'h-14 sm:h-16',
            default => 'h-11 sm:h-12',
        },
    };
@endphp

@if ($variant === 'icon')
    @if ($hasIcon)
        <img src="{{ asset('images/logo-marisel-icon.png') }}" alt="MARISEL Icon" {{ $attributes->merge(['class' => 'object-contain rounded-full ' . $heightClass . ' ' . $class]) }}>
    @elseif ($hasPng)
        <img src="{{ asset('images/logo-marisel.png') }}" alt="MARISEL Icon" {{ $attributes->merge(['class' => 'object-contain ' . $heightClass . ' ' . $class]) }}>
    @else
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => 'object-contain ' . $heightClass . ' ' . $class]) }}>
            <rect width="40" height="40" rx="10" fill="#082B4C" />
            <path d="M8 27C12 21 16 21 20 27C24 33 28 33 32 27" stroke="#7BD0FF" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M8 21C12 15 16 15 20 21C24 27 28 27 32 21" stroke="#12B8B0" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="28" cy="13" r="3" fill="#FFC857" />
        </svg>
    @endif
@elseif ($variant === 'stacked')
    <div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center ' . $class]) }}>
        @if ($hasPng)
            <img src="{{ asset('images/logo-marisel.png') }}" alt="MARISEL Logo" class="{{ $heightClass }} w-auto object-contain">
        @else
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-16 h-16">
                <rect width="64" height="64" rx="18" fill="#082B4C" />
                <path d="M14 42C19 35 25 35 30 42C35 49 42 49 48 42" stroke="#7BD0FF" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14 34C19 27 25 27 30 34C35 41 42 41 48 34" stroke="#12B8B0" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="44" cy="22" r="5" fill="#FFC857" />
            </svg>
            <div class="text-center mt-2">
                <span class="font-headline-md tracking-wider font-extrabold text-primary text-xl block leading-tight">MARISEL</span>
                <span class="text-[10px] uppercase tracking-widest font-semibold text-secondary block">Marine Intelligence</span>
            </div>
        @endif
    </div>
@else
    {{-- Default / Horizontal Variant --}}
    <div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none ' . $class]) }}>
        @if ($hasPng)
            <img src="{{ asset('images/logo-marisel.png') }}" alt="MARISEL Logo" class="{{ $heightClass }} w-auto max-w-[240px] object-contain">
        @else
            <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 shrink-0">
                <rect width="40" height="40" rx="10" fill="#082B4C" />
                <path d="M8 27C12 21 16 21 20 27C24 33 28 33 32 27" stroke="#7BD0FF" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M8 21C12 15 16 15 20 21C24 27 28 27 32 21" stroke="#12B8B0" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="28" cy="13" r="3" fill="#FFC857" />
            </svg>
            <div class="flex flex-col leading-none">
                <span class="font-headline font-extrabold text-primary text-lg tracking-wider">MARISEL</span>
                <span class="text-[9px] uppercase tracking-widest font-semibold text-secondary">Intelligence</span>
            </div>
        @endif
    </div>
@endif
