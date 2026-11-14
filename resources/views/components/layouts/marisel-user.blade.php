<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => $title ?? null])
</head>
<body class="marisel-body min-h-screen bg-[#F4F9FC] font-marisel text-on-surface antialiased overflow-x-hidden selection:bg-secondary/20 selection:text-secondary flex flex-col">
    <!-- Fixed Top Navbar -->
    @include('partials.marisel-navbar')

    <!-- Main Content Area -->
    <main class="w-full pt-20 bg-gradient-to-b from-[#EAF4FA]/60 via-[#F5FAFD] to-[#F5FAFC] flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('partials.marisel-footer')

    <!-- Logout Modal -->
    @include('partials.marisel-logout-modal')

    @fluxScripts
</body>
</html>
