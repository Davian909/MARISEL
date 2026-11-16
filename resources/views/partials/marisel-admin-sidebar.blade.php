@php
    $isPreview    = request()->is('_preview*');
    $dashUrl      = $isPreview ? route('preview.admin.dashboard') : route('admin.dashboard');
    $penggunaUrl  = $isPreview ? route('preview.admin.pengguna')  : route('admin.pengguna');
    $datasetUrl   = $isPreview ? route('preview.admin.dataset')   : route('admin.dataset');
    $iklimUrl     = $isPreview ? route('preview.admin.iklim')     : route('admin.iklim');
    $iotUrl       = $isPreview ? route('preview.admin.iot')       : route('admin.iot');
    $analisisUrl  = $isPreview ? route('preview.admin.analisis')  : route('admin.analisis');
    $spasialUrl   = $isPreview ? route('preview.admin.spasial')   : route('admin.spasial');
    // User portal always points to the unified main dashboard (not a preview)
    $userPortalUrl = route('dashboard');
@endphp
<!-- Mobile Backdrop Overlay for Admin Sidebar Drawer -->
<div id="admin-sidebar-backdrop"
     onclick="toggleAdminSidebar()"
     class="fixed inset-0 bg-primary/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>

<aside id="admin-sidebar" class="fixed left-0 top-0 h-full w-64 bg-primary-container z-50 flex flex-col justify-between pt-6 pb-6 select-none shadow-xl border-r border-outline-variant/10 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
    <div>
        <!-- Brand Header -->
        <div class="px-5 mb-8 flex items-center justify-between">
            <a href="{{ $dashUrl }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-marisel-icon.png') }}" alt="MARISEL Icon" class="h-9 w-9 object-contain rounded-full shadow-sm bg-white p-0.5">
                <div class="flex flex-col leading-none">
                    <span class="text-base font-headline font-extrabold tracking-wider text-on-primary">MARISEL</span>
                    <span class="text-[9px] uppercase tracking-widest text-secondary-fixed font-semibold">Admin Console</span>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-secondary-container/20 text-secondary-fixed">
                    V1.0
                </span>
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-on-primary-container hover:text-on-primary p-1 -mr-1" aria-label="Tutup navigasi">
                    <span class="material-symbols-outlined notranslate text-xl" translate="no">close</span>
                </button>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="px-3 space-y-1">
            <a href="{{ $dashUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') || request()->routeIs('preview.admin.dashboard') || request()->is('admin') || request()->is('_preview/admin') || request()->is('_preview/admin/dashboard') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">dashboard</span>
                Dashboard
            </a>

            <a href="{{ $penggunaUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->is('*admin/pengguna*') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">group</span>
                Manajemen Pengguna
            </a>

            <a href="{{ $datasetUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->is('*admin/dataset*') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">database</span>
                Manajemen Dataset
            </a>

            <a href="{{ $iklimUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->is('*admin/iklim*') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">thermostat</span>
                Manajemen Data Iklim
            </a>

            <a href="{{ $analisisUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->is('*admin/analisis*') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">analytics</span>
                Pengelolaan Analisis
            </a>

            <a href="{{ $spasialUrl }}"
               class="flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->is('*admin/spasial*') ? 'bg-surface/15 text-on-primary font-bold shadow-sm' : 'text-on-primary-container hover:bg-surface/10 hover:text-on-primary' }}">
                <span class="material-symbols-outlined notranslate mr-3 text-secondary-fixed text-xl" translate="no">layers</span>
                Manajemen Data Spasial
            </a>

            <div class="pt-4 mt-4 border-t border-surface/10">
                <a href="{{ $userPortalUrl }}" class="flex items-center px-4 py-2 rounded-xl text-xs text-on-primary-container/80 hover:bg-surface/10 hover:text-on-primary transition-all">
                    <span class="material-symbols-outlined notranslate mr-2 text-sm" translate="no">visibility</span>
                    Lihat Portal User
                </a>
            </div>
        </nav>
    </div>

    <!-- User Profile Footer in Sidebar -->
    <div class="px-5 pt-4 border-t border-surface/10 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary-container font-bold flex items-center justify-center text-xs">
                {{ auth()->user()?->initials() ?? 'AD' }}
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="text-sm font-semibold text-on-primary truncate">{{ auth()->user()?->name ?? 'Admin MARISEL' }}</span>
                <span class="text-[11px] text-on-primary-container truncate">
                    @if(auth()->user()?->isAdminMaster())
                        Admin Master
                    @elseif(auth()->user()?->isRegularAdmin())
                        Administrator
                    @else
                        Pengguna
                    @endif
                </span>
            </div>
        </div>
        <button type="button" onclick="openLogoutModal()" class="text-on-primary-container hover:text-error transition-colors p-1" title="Keluar">
            <span class="material-symbols-outlined notranslate text-lg" translate="no">logout</span>
        </button>
    </div>
</aside>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        if (sidebar) {
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                if (backdrop) backdrop.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    }
</script>
