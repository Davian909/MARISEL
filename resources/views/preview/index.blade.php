<!DOCTYPE html>
<html lang="id" class="notranslate" translate="no">
<head>
    @include('partials.marisel-head', ['title' => 'Visual Preview Portal'])
</head>
<body class="bg-surface font-marisel text-on-surface antialiased min-h-screen flex flex-col selection:bg-secondary/20 selection:text-secondary">

    <!-- Top Bar -->
    <header class="bg-white border-b border-outline-variant/20 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-marisel-logo size="sm" />
                <div class="h-5 w-[1px] bg-outline-variant/30 hidden sm:block"></div>
                <span class="text-xs font-bold uppercase tracking-wider text-secondary px-2 py-0.5 rounded bg-secondary-container/40">
                    Local Preview Hub
                </span>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-tertiary-container/50 text-on-tertiary-container">
                    <span class="w-2 h-2 rounded-full bg-tertiary-fixed animate-pulse"></span>
                    APP_ENV: local
                </span>
                <a href="{{ route('home') }}" class="text-xs text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">home</span>
                    Halaman Publik
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-10 flex-1 w-full">
        <!-- Hero Banner -->
        <div class="bg-gradient-to-br from-primary via-primary-container to-secondary/30 rounded-3xl p-8 sm:p-10 text-white mb-10 shadow-lg relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                <span class="material-symbols-outlined text-[240px] notranslate" translate="no">preview</span>
            </div>
            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-tertiary-fixed mb-4 backdrop-blur-sm">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">verified</span>
                    MARISEL V1 — Visual Inspection Mode
                </div>
                <h1 class="text-3xl sm:text-4xl font-headline font-bold mb-3 tracking-tight">
                    Portal Preview Visual MARISEL V1
                </h1>
                <p class="text-inverse-primary text-sm sm:text-base leading-relaxed mb-4">
                    Gunakan portal ini untuk melakukan inspeksi visual terhadap seluruh halaman <strong>User</strong> dan <strong>Admin</strong> di browser secara mandiri tanpa memerlukan autentikasi login atau koneksi database MySQL.
                </p>
                <div class="flex flex-wrap items-center gap-2 text-xs text-inverse-primary/80 mb-6">
                    <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-xs text-emerald-400 notranslate" translate="no">check_circle</span> 4 Layar User Aktif</span>
                    <span class="mx-1">•</span>
                    <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-xs text-emerald-400 notranslate" translate="no">check_circle</span> 5 Layar Admin Aktif</span>
                    <span class="mx-1">•</span>
                    <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-xs text-emerald-400 notranslate" translate="no">check_circle</span> Data Demonstrasi Statis</span>
                    <span class="mx-1">•</span>
                    <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-xs text-emerald-400 notranslate" translate="no">check_circle</span> Rute Produksi Tetap Terproteksi</span>
                </div>

                <!-- One-click Quick Launch Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-white/10">
                    <button type="button" onclick="openAllUserTabs()" class="px-4 py-2.5 rounded-xl bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed transition-all flex items-center gap-2 text-xs shadow-md active:scale-95 cursor-pointer">
                        <span class="material-symbols-outlined text-base notranslate" translate="no">tab</span>
                        Buka Semua Layar User (4 Tab Sekaligus)
                    </button>
                    <button type="button" onclick="openAllAdminTabs()" class="px-4 py-2.5 rounded-xl bg-white/20 text-white border border-white/20 font-semibold hover:bg-white/30 transition-all flex items-center gap-2 text-xs backdrop-blur-sm active:scale-95 cursor-pointer">
                        <span class="material-symbols-outlined text-base notranslate" translate="no">admin_panel_settings</span>
                        Buka Semua Layar Admin (5 Tab Sekaligus)
                    </button>
                    <button type="button" onclick="openAllTabs()" class="px-4 py-2.5 rounded-xl bg-white/10 text-white/90 border border-white/10 font-medium hover:bg-white/20 transition-all flex items-center gap-2 text-xs active:scale-95 cursor-pointer">
                        <span class="material-symbols-outlined text-base notranslate" translate="no">open_in_new</span>
                        Buka Seluruh Layar (9 Tab)
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- User Screens Column -->
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-outline-variant/30">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-2xl notranslate" translate="no">person</span>
                        <h2 class="text-xl font-bold font-headline text-on-surface">Layar Pengguna (User)</h2>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary">
                        4 Halaman
                    </span>
                </div>
                <p class="text-xs text-on-surface-variant">
                    Modul analitik perikanan dan oseanografi untuk peneliti, dinas, dan nelayan:
                </p>

                <div class="space-y-3">
                    <!-- User 1: Dashboard -->
                    <a href="{{ route('dashboard') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-primary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">dashboard</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-primary transition-colors flex items-center gap-2">
                                        1. Dashboard Utama
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Halaman dashboard utama terintegrasi untuk pengunjung umum dan pengguna terautentikasi.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /dashboard
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- User 2: Hotspell -->
                    <a href="{{ route('preview.user.hotspell') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-primary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">thermostat</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-primary transition-colors flex items-center gap-2">
                                        2. Hotspell &amp; Lingkungan
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Analisis anomali suhu muka laut (SST), klorofil-a, dan deteksi gelombang panas laut.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/user/hotspell
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- User 3: Smart Catch -->
                    <a href="{{ route('preview.user.smart-catch') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-primary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">phishing</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-primary transition-colors flex items-center gap-2">
                                        3. Smart Catch Forecast
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Prediksi daerah penangkapan ikan Selar Kuning berbasis AI dan parameter oceanografi.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/user/smart-catch
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- User 4: Peta Integratif -->
                    <a href="{{ route('preview.user.peta') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-primary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">map</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-primary transition-colors flex items-center gap-2">
                                        4. Peta Integratif Kerentanan
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Peta multi-layer spasial interaktif (SST, klorofil, zona tangkapan, zonasi pulau).
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/user/peta
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-primary/10 group-hover:text-primary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Admin Screens Column -->
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-outline-variant/30">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-2xl notranslate" translate="no">admin_panel_settings</span>
                        <h2 class="text-xl font-bold font-headline text-on-surface">Layar Administrator (Admin)</h2>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container">
                        5 Halaman
                    </span>
                </div>
                <p class="text-xs text-on-surface-variant">
                    Modul manajemen sistem, data pipeline, perangkat IoT, dan pengelolaan analisis:
                </p>

                <div class="space-y-3">
                    <!-- Admin 1: Dashboard -->
                    <a href="{{ route('preview.admin.dashboard') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">space_dashboard</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-secondary transition-colors flex items-center gap-2">
                                        1. Dashboard Admin
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Health monitor sistem, status pipeline data, aktivitas pengguna, dan metrik server.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/admin/dashboard
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-secondary/10 group-hover:text-secondary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- Admin 2: Manajemen Pengguna -->
                    <a href="{{ route('preview.admin.pengguna') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">manage_accounts</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-secondary transition-colors flex items-center gap-2">
                                        2. Manajemen Pengguna
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Pengelolaan akun pengguna, status peran (admin/user), filter status verifikasi, dan aksi akun.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/admin/pengguna
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-secondary/10 group-hover:text-secondary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- Admin 3: Manajemen Dataset -->
                    <a href="{{ route('preview.admin.dataset') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">dataset</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-secondary transition-colors flex items-center gap-2">
                                        3. Manajemen Dataset
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Katalog dataset Copernicus, satelit MODIS, riwayat ingest data, dan parameter format.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/admin/dataset
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-secondary/10 group-hover:text-secondary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- Admin 4: Pengukuran Lapangan & IoT -->
                    <a href="{{ route('preview.admin.iot') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">sensors</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-secondary transition-colors flex items-center gap-2">
                                        4. Pengukuran Lapangan &amp; IoT
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Status buoy sensor lapangan di Pulau Sangiang, log telemetri, baterai, dan kalibrasi.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/admin/iot
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-secondary/10 group-hover:text-secondary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>

                    <!-- Admin 5: Pengelolaan Analisis -->
                    <a href="{{ route('preview.admin.analisis') }}" target="_blank" class="group block p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 hover:border-secondary/40 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-xl notranslate" translate="no">model_training</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-on-surface group-hover:text-secondary transition-colors flex items-center gap-2">
                                        5. Pengelolaan Analisis
                                        <span class="material-symbols-outlined text-sm opacity-0 group-hover:opacity-100 transition-opacity notranslate" translate="no">open_in_new</span>
                                    </h3>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        Manajemen model machine learning, riwayat komputasi, metrik akurasi (AUC/RMSE), dan trigger job.
                                    </p>
                                    <div class="mt-2 text-[11px] font-mono text-secondary">
                                        /_preview/admin/analisis
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant shrink-0 group-hover:bg-secondary/10 group-hover:text-secondary transition-colors">
                                Buka &rarr;
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Guest / Public Screens Reference -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/20 mb-8">
            <h3 class="text-sm font-bold uppercase tracking-wider text-on-surface mb-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-primary notranslate" translate="no">public</span>
                Layar Publik &amp; Autentikasi (Dapat Diakses Langsung)
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ route('home') }}" target="_blank" class="p-3.5 rounded-xl bg-surface hover:bg-surface-container transition-colors flex items-center justify-between border border-outline-variant/10">
                    <span class="text-xs font-semibold text-on-surface">Landing Page (Beranda)</span>
                    <span class="text-[11px] font-mono text-secondary">/ &rarr;</span>
                </a>
                <a href="{{ route('login') }}" target="_blank" class="p-3.5 rounded-xl bg-surface hover:bg-surface-container transition-colors flex items-center justify-between border border-outline-variant/10">
                    <span class="text-xs font-semibold text-on-surface">Masuk (Login)</span>
                    <span class="text-[11px] font-mono text-secondary">/login &rarr;</span>
                </a>
                <a href="{{ route('register') }}" target="_blank" class="p-3.5 rounded-xl bg-surface hover:bg-surface-container transition-colors flex items-center justify-between border border-outline-variant/10">
                    <span class="text-xs font-semibold text-on-surface">Daftar Akun (Register)</span>
                    <span class="text-[11px] font-mono text-secondary">/register &rarr;</span>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-white py-5 border-t border-outline-variant/10 text-center">
        <p class="text-xs text-on-surface-variant">
            MARISEL Visual Preview Portal • Lingkungan Lokal (<code class="font-mono text-primary font-bold">APP_ENV=local</code>) • Tidak ada perubahan database
        </p>
    </footer>

    <script>
        const userUrls = [
            "{{ route('dashboard') }}",
            "{{ route('preview.user.hotspell') }}",
            "{{ route('preview.user.smart-catch') }}",
            "{{ route('preview.user.peta') }}"
        ];

        const adminUrls = [
            "{{ route('preview.admin.dashboard') }}",
            "{{ route('preview.admin.pengguna') }}",
            "{{ route('preview.admin.dataset') }}",
            "{{ route('preview.admin.iot') }}",
            "{{ route('preview.admin.analisis') }}"
        ];

        function openAllUserTabs() {
            userUrls.forEach(function(url) {
                window.open(url, '_blank');
            });
        }

        function openAllAdminTabs() {
            adminUrls.forEach(function(url) {
                window.open(url, '_blank');
            });
        }

        function openAllTabs() {
            [...userUrls, ...adminUrls].forEach(function(url) {
                window.open(url, '_blank');
            });
        }
    </script>
</body>
</html>
