<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="google" content="notranslate">
<meta name="googlebot" content="notranslate">

<title>
    {{ filled($title ?? null) ? $title . ' — MARISEL' : 'MARISEL — Marine Intelligence System' }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<!-- Fonts: Inter & Material Symbols Outlined -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
    /* Prevent translation engines from breaking icon ligature glyphs */
    .material-symbols-outlined {
        font-family: 'Material Symbols Outlined' !important;
        font-feature-settings: 'liga' !important;
        -webkit-font-feature-settings: 'liga' !important;
        text-transform: none !important;
        white-space: nowrap !important;
        word-wrap: normal !important;
        direction: ltr !important;
        line-height: 1 !important;
    }
</style>

<script>
    // Automatically apply notranslate to all icon ligatures
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.material-symbols-outlined').forEach(function (icon) {
            icon.setAttribute('translate', 'no');
            icon.classList.add('notranslate');
        });
    });
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
