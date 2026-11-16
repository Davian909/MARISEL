@php
    $dashUrl      = route('dashboard');
    $hotspellUrl  = Route::has('user.hotspell')   ? route('user.hotspell')   : url('/hotspell');
    $smartCatchUrl= Route::has('user.smart-catch') ? route('user.smart-catch') : url('/smart-catch');
    $petaUrl      = Route::has('user.peta')        ? route('user.peta')        : url('/peta');
    $ensoIodUrl   = Route::has('user.enso-iod')    ? route('user.enso-iod')    : url('/enso-iod');
    $adminUrl     = Route::has('admin.dashboard')  ? route('admin.dashboard')  : url('/admin');

    // Active nav detection (works for both authenticated and unauthenticated)
    $isDashActive     = request()->routeIs('dashboard') || request()->routeIs('home') || request()->is('/') || request()->is('dashboard');
    $isHotspellActive = request()->is('*hotspell*');
    $isSmartActive    = request()->is('*smart-catch*');
    $isPetaActive     = request()->is('*peta*');
    $isEnsoIodActive  = request()->is('*enso-iod*');
@endphp
<header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-outline-variant/10">
    <div class="h-20 max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between">
        <!-- Logo & Location Badge -->
        <div class="flex items-center gap-6">
            <a href="{{ $dashUrl }}" class="flex items-center gap-2">
                <x-marisel-logo />
            </a>
            <span class="hidden lg:inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-surface-container-high text-on-surface">
                Perairan sekitar Pulau Sangiang, Banten
            </span>
        </div>

        <!-- Navigation Links (Desktop) -->
        <nav class="hidden xl:flex items-center gap-6">
            <a href="{{ $dashUrl }}"
               class="{{ $isDashActive ? 'bg-primary-container text-on-primary-container font-bold rounded-lg px-3 py-1.5 text-sm' : 'text-sm text-on-surface-variant hover:text-on-surface transition-colors font-medium' }}">
                Dashboard
            </a>
            <a href="{{ $hotspellUrl }}"
               class="{{ $isHotspellActive ? 'bg-primary-container text-on-primary-container font-bold rounded-lg px-3 py-1.5 text-sm' : 'text-sm text-on-surface-variant hover:text-on-surface transition-colors font-medium' }}">
                Hotspell &amp; Lingkungan
            </a>
            <a href="{{ $smartCatchUrl }}"
               class="{{ $isSmartActive ? 'bg-primary-container text-on-primary-container font-bold rounded-lg px-3 py-1.5 text-sm' : 'text-sm text-on-surface-variant hover:text-on-surface transition-colors font-medium' }}">
                Smart Catch Forecast
            </a>
            <a href="{{ $petaUrl }}"
               class="{{ $isPetaActive ? 'bg-primary-container text-on-primary-container font-bold rounded-lg px-3 py-1.5 text-sm' : 'text-sm text-on-surface-variant hover:text-on-surface transition-colors font-medium' }}">
                Peta Integratif Kerentanan
            </a>
            <a href="{{ $ensoIodUrl }}"
               class="{{ $isEnsoIodActive ? 'bg-primary-container text-on-primary-container font-bold rounded-lg px-3 py-1.5 text-sm' : 'text-sm text-on-surface-variant hover:text-on-surface transition-colors font-medium' }}">
                ENSO &amp; IOD
            </a>
        </nav>

        <!-- Right Menu -->
        <div class="flex items-center gap-3">

            @auth
            {{-- ── AUTHENTICATED: Notifications + Profile Dropdown ── --}}


            <!-- Profile Dropdown -->
            <div class="relative" id="profile-container">
                <button type="button" onclick="toggleProfileDropdown(event)"
                        class="flex items-center gap-2 p-1 rounded-full hover:bg-surface-container transition-colors"
                        aria-label="Menu profil">
                    <div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary-container font-bold flex items-center justify-center text-xs">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </button>
                <div id="profile-dropdown"
                     class="absolute right-0 mt-2 w-56 bg-surface-container-lowest rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.08)] py-2 hidden z-50 border border-outline-variant/20">
                    <div class="px-4 py-3 border-b border-outline-variant/20">
                        <p class="text-sm font-bold text-on-surface truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
                        @if(auth()->user()->isAdmin())
                            <span class="inline-block mt-1.5 px-2 py-0.5 bg-secondary text-on-secondary text-[10px] rounded-full font-semibold">
                                Administrator MARISEL
                            </span>
                        @else
                            <span class="inline-block mt-1.5 px-2 py-0.5 bg-secondary-container/30 text-on-secondary-container text-[10px] rounded-full font-semibold">
                                Pengguna MARISEL
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-2 text-sm text-on-surface-variant hover:bg-surface-container hover:text-on-surface">
                        Profil Saya
                    </a>
                    <a href="{{ route('home') }}"
                       class="block px-4 py-2 text-sm text-on-surface-variant hover:bg-surface-container hover:text-on-surface">
                        Informasi MARISEL
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ $adminUrl }}"
                       class="block px-4 py-2 text-sm text-secondary font-medium hover:bg-secondary-container/20">
                        Panel Administrator
                    </a>
                    @endif
                    <div class="border-t border-outline-variant/20 my-1"></div>
                    <button type="button" onclick="openLogoutModal()"
                            class="w-full text-left block px-4 py-2 text-sm text-error hover:bg-error-container">
                        Keluar
                    </button>
                </div>
            </div>

            @else
            {{-- ── GUEST: Login + Register buttons ── --}}
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-secondary hover:bg-secondary/10 transition-colors">
                <span class="material-symbols-outlined notranslate text-lg" translate="no">login</span>
                <span>Masuk</span>
            </a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container shadow-sm transition-all">
                <span class="material-symbols-outlined notranslate text-lg" translate="no">person_add</span>
                <span>Daftar</span>
            </a>
            @endif
            @endauth

            <!-- Mobile Hamburger Toggle -->
            <button type="button" onclick="toggleMobileNav()" class="p-2 text-on-surface-variant hover:text-on-surface xl:hidden" aria-label="Menu navigasi">
                <span class="material-symbols-outlined notranslate" translate="no">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Backdrop Overlay for User Navbar Drawer -->
    <div id="mobile-nav-backdrop"
         onclick="closeMobileNav()"
         class="fixed inset-0 top-20 bg-primary/40 backdrop-blur-sm z-40 hidden xl:hidden transition-opacity"></div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav" class="hidden xl:hidden bg-surface-container-lowest border-t border-outline-variant/20 px-6 py-4 space-y-2 max-h-[calc(100vh-5rem)] overflow-y-auto shadow-2xl relative z-50">
        <a href="{{ $dashUrl }}"
           class="block py-2 text-sm font-semibold {{ $isDashActive ? 'text-secondary' : 'text-on-surface' }}">
            Dashboard
        </a>
        <a href="{{ $hotspellUrl }}"
           class="block py-2 text-sm font-semibold {{ $isHotspellActive ? 'text-secondary' : 'text-on-surface' }}">
            Hotspell &amp; Lingkungan
        </a>
        <a href="{{ $smartCatchUrl }}"
           class="block py-2 text-sm font-semibold {{ $isSmartActive ? 'text-secondary' : 'text-on-surface' }}">
            Smart Catch Forecast
        </a>
        <a href="{{ $petaUrl }}"
           class="block py-2 text-sm font-semibold {{ $isPetaActive ? 'text-secondary' : 'text-on-surface' }}">
            Peta Integratif Kerentanan
        </a>
        <a href="{{ $ensoIodUrl }}"
           class="block py-2 text-sm font-semibold {{ $isEnsoIodActive ? 'text-secondary' : 'text-on-surface' }}">
            ENSO &amp; IOD
        </a>
        @auth
        <div class="pt-2 border-t border-outline-variant/20 space-y-1">
            <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-on-surface-variant">Profil Saya</a>
            @if(auth()->user()->isAdmin())
            <a href="{{ $adminUrl }}" class="block py-2 text-sm text-secondary font-medium">Panel Administrator</a>
            @endif
            <button type="button" onclick="openLogoutModal()" class="block py-2 text-sm text-error font-medium">Keluar</button>
        </div>
        @else
        <div class="pt-2 border-t border-outline-variant/20 flex gap-3">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-secondary">Masuk</a>
            @if(Route::has('register'))
            <a href="{{ route('register') }}" class="text-sm font-semibold text-primary">Daftar</a>
            @endif
        </div>
        @endauth
    </div>
</header>

<script>
    function toggleProfileDropdown(e) {
        e.stopPropagation();
        const pd = document.getElementById('profile-dropdown');
        if (pd) pd.classList.toggle('hidden');
    }

    function toggleMobileNav() {
        const nav = document.getElementById('mobile-nav');
        const backdrop = document.getElementById('mobile-nav-backdrop');
        if (nav) {
            const isHidden = nav.classList.contains('hidden');
            if (isHidden) {
                nav.classList.remove('hidden');
                if (backdrop) backdrop.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                closeMobileNav();
            }
        }
    }

    function closeMobileNav() {
        const nav = document.getElementById('mobile-nav');
        const backdrop = document.getElementById('mobile-nav-backdrop');
        if (nav) nav.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
        document.body.style.overflow = '';
    }

    window.addEventListener('click', function(e) {
        const pd = document.getElementById('profile-dropdown');
        if (pd && !pd.contains(e.target)) pd.classList.add('hidden');

        const nav = document.getElementById('mobile-nav');
        const hamburgerBtn = e.target.closest('button[onclick="toggleMobileNav()"]');
        if (nav && !nav.contains(e.target) && !hamburgerBtn && !nav.classList.contains('hidden')) {
            closeMobileNav();
        }
    });
</script>
