<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => $title ?? null])
</head>
<body class="marisel-body min-h-screen bg-[#F5FAFC] font-marisel text-on-surface antialiased overflow-x-hidden selection:bg-secondary/20 selection:text-secondary">
    <!-- Admin Sidebar -->
    @include('partials.marisel-admin-sidebar')

    <!-- Content Area Offset by Sidebar -->
    <div class="pl-0 lg:pl-64 flex flex-col min-h-screen">
        <!-- Top Status Bar -->
        <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-[#F5FAFC]/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-outline-variant/15 z-40 flex items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleAdminSidebar()" class="p-2 text-on-surface-variant hover:text-on-surface lg:hidden -ml-1.5 flex items-center justify-center rounded-lg hover:bg-surface-container" aria-label="Buka navigasi admin">
                    <span class="material-symbols-outlined notranslate text-2xl" translate="no">menu</span>
                </button>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm text-on-surface-variant">
                    <a href="{{ request()->is('_preview*') ? route('preview.admin.dashboard') : route('admin.dashboard') }}" class="hover:text-on-surface transition-colors">Admin</a>
                    <span class="material-symbols-outlined notranslate text-xs" translate="no">chevron_right</span>
                    <span class="text-on-surface font-semibold">{{ $breadcrumb ?? 'Dashboard' }}</span>
                </div>
                <div class="h-4 w-[1px] bg-outline-variant/40"></div>
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 bg-surface-container-high rounded-full text-xs text-on-surface font-medium">
                    <span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim animate-pulse"></span>
                    <span>Wilayah Studi: P. Sangiang, Banten</span>
                </div>
                <div class="hidden md:flex items-center gap-1.5 px-3 py-1 bg-surface-container-high rounded-full text-xs text-on-surface font-medium">
                    <span class="material-symbols-outlined notranslate text-xs text-on-tertiary-container" translate="no">check_circle</span>
                    <span>Sistem Optimal</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="relative p-2 rounded-full hover:bg-surface-container-high transition-colors text-on-surface-variant">
                    <span class="material-symbols-outlined notranslate text-xl" translate="no">notifications</span>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full"></span>
                </button>
                <div class="flex items-center gap-2 pl-2 border-l border-outline-variant/30">
                    <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center text-xs">
                        AD
                    </div>
                    <span class="text-xs font-semibold text-on-surface hidden sm:inline">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="pt-16 bg-[#F5FAFC] flex-1 pb-12">
            {{ $slot }}
        </main>
    </div>

    <!-- Logout Modal -->
    @include('partials.marisel-logout-modal')

    @fluxScripts
</body>
</html>
