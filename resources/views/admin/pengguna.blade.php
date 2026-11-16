@php
    $isPreview = request()->is('_preview*');
    $totalUsers = $totalUsers ?? 0;
    $totalAdmins = $totalAdmins ?? 0;
    $totalUmum = $totalUmum ?? 0;
    $totalNelayan = $totalNelayan ?? 0;
    $totalInstansi = $totalInstansi ?? 0;
    $q = $q ?? '';
    $category = $category ?? '';
    $status = $status ?? '';
    $users = $users ?? collect();
    $authUser = auth()->user();
    $isMaster = $authUser && $authUser->isAdminMaster();
@endphp

<x-layouts.marisel-admin :title="__('Manajemen Pengguna')" breadcrumb="Manajemen Pengguna">
    <div class="px-4 sm:px-6 py-6 flex flex-col gap-6">

        <!-- Flash Messages & Validation Alerts -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-secondary-container/30 border border-secondary/30 text-on-secondary-container text-xs font-medium flex items-center justify-between animate-in fade-in duration-200">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-lg notranslate" translate="no">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-on-secondary-container/60 hover:text-on-secondary-container">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">close</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-2xl bg-error-container/40 border border-error/30 text-on-error-container text-xs font-medium flex items-center justify-between animate-in fade-in duration-200">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-error text-lg notranslate" translate="no">error</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-on-error-container/60 hover:text-on-error-container">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">close</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-error-container/40 border border-error/30 text-on-error-container text-xs font-medium animate-in fade-in duration-200">
                <div class="flex items-center gap-2 mb-2 font-bold text-error">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">warning</span>
                    <span>Terdapat kesalahan pada input formulir:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-headline font-bold text-on-surface">Manajemen Pengguna</h1>
                <p class="text-xs text-on-surface-variant mt-0.5">Kelola akun, hak akses, klasifikasi, dan status pengguna yang terdaftar di sistem MARISEL.</p>
            </div>
            <button type="button" onclick="openAddModal()" class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer w-fit">
                <span class="material-symbols-outlined text-sm notranslate" translate="no">person_add</span>
                <span>+ Tambah Pengguna</span>
            </button>
        </div>

        <!-- EXACTLY FIVE DYNAMIC SUMMARY CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5">
            <!-- Card 1: Total Pengguna -->
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant font-medium">Total Pengguna</span>
                    <span class="material-symbols-outlined text-secondary text-base notranslate" translate="no">group</span>
                </div>
                <div class="flex items-baseline justify-between mt-3">
                    <span class="text-2xl font-bold font-headline text-on-surface">{{ number_format($totalUsers) }}</span>
                    <span class="text-[11px] text-secondary font-medium">Semua Akun</span>
                </div>
            </div>

            <!-- Card 2: Administrator -->
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant font-medium">Administrator</span>
                    <span class="material-symbols-outlined text-primary text-base notranslate" translate="no">shield_person</span>
                </div>
                <div class="flex items-baseline justify-between mt-3">
                    <span class="text-2xl font-bold font-headline text-on-surface">{{ number_format($totalAdmins) }}</span>
                    <span class="text-[11px] text-primary font-medium">Hak Operasional</span>
                </div>
            </div>

            <!-- Card 3: Umum -->
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant font-medium">Umum</span>
                    <span class="material-symbols-outlined text-secondary text-base notranslate" translate="no">person</span>
                </div>
                <div class="flex items-baseline justify-between mt-3">
                    <span class="text-2xl font-bold font-headline text-on-surface">{{ number_format($totalUmum) }}</span>
                    <span class="text-[11px] text-on-surface-variant font-medium">Akses Publik</span>
                </div>
            </div>

            <!-- Card 4: Nelayan -->
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant font-medium">Nelayan</span>
                    <span class="material-symbols-outlined text-secondary text-base notranslate" translate="no">sailing</span>
                </div>
                <div class="flex items-baseline justify-between mt-3">
                    <span class="text-2xl font-bold font-headline text-on-surface">{{ number_format($totalNelayan) }}</span>
                    <span class="text-[11px] text-secondary font-medium">Mitra Pesisir</span>
                </div>
            </div>

            <!-- Card 5: Instansi Terkait -->
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant font-medium">Instansi Terkait</span>
                    <span class="material-symbols-outlined text-tertiary text-base notranslate" translate="no">apartment</span>
                </div>
                <div class="flex items-baseline justify-between mt-3">
                    <span class="text-2xl font-bold font-headline text-on-surface">{{ number_format($totalInstansi) }}</span>
                    <span class="text-[11px] text-on-tertiary-container font-medium">Mitra Instansi</span>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar Form -->
        <form method="GET" action="{{ route('admin.pengguna') }}" class="bg-surface-container-lowest p-4 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-lg notranslate" translate="no">search</span>
                <input type="text"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Cari nama, email, institusi..."
                       class="w-full pl-10 pr-4 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary transition-colors">
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <!-- User Classification Filter -->
                <select name="category" onchange="this.form.submit()" class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none focus:border-secondary transition-colors">
                    <option value="">Semua Kategori</option>
                    <option value="administrator" {{ $category === 'administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="nelayan" {{ $category === 'nelayan' ? 'selected' : '' }}>Nelayan</option>
                    <option value="user" {{ $category === 'user' ? 'selected' : '' }}>User</option>
                    <option value="instansi_terkait" {{ $category === 'instansi_terkait' ? 'selected' : '' }}>Instansi Terkait</option>
                </select>

                <!-- Status Filter -->
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none focus:border-secondary transition-colors">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>

                <button type="submit" class="px-3.5 py-2 rounded-xl bg-secondary text-on-secondary text-xs font-semibold hover:bg-secondary/90 transition-colors">
                    Filter
                </button>

                @if ($q !== '' || $category !== '' || $status !== '')
                    <a href="{{ route('admin.pengguna') }}" class="px-3 py-2 rounded-xl bg-surface-container text-on-surface-variant text-xs font-semibold hover:text-on-surface transition-colors flex items-center gap-1" title="Reset Filter">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">restart_alt</span>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>

        <!-- Database-Connected Users Directory Table -->
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-semibold border-b border-outline-variant/20">
                            <th class="py-3 px-4">Pengguna</th>
                            <th class="py-3 px-4">Klasifikasi</th>
                            <th class="py-3 px-4">Hak Akses (Role)</th>
                            <th class="py-3 px-4">Institusi / Mitra</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Terdaftar</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                        @forelse ($users as $user)
                            @php
                                $isThisMaster = $user->isAdminMaster();
                                $isThisAdmin = $user->isRegularAdmin();
                                $isCurrentAuth = $authUser && $authUser->id === $user->id;
                            @endphp
                            <tr class="hover:bg-surface-container/30 transition-colors {{ $isThisMaster ? 'bg-amber-50/30' : '' }}">
                                <!-- Pengguna Name & Email -->
                                <td class="py-3 px-4 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full {{ $isThisMaster ? 'bg-amber-500 text-white shadow-sm' : ($isThisAdmin ? 'bg-primary-container text-on-primary-container' : 'bg-surface-container-high text-on-surface') }} font-bold flex items-center justify-center text-[10px] shrink-0">
                                        {{ $user->initials() }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <p class="font-bold text-on-surface truncate">{{ $user->name }}</p>
                                            @if ($isThisMaster)
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                                    👑 Admin Master
                                                </span>
                                            @endif
                                            @if ($isCurrentAuth)
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-semibold bg-secondary/15 text-secondary">
                                                    Anda
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-on-surface-variant truncate">{{ $user->email }}</p>
                                    </div>
                                </td>

                                <!-- Klasifikasi (user_category) -->
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if ($user->user_category === 'administrator')
                                        <span class="px-2.5 py-0.5 rounded-full bg-primary-container/40 text-primary font-bold text-[10px] border border-primary/20">
                                            Administrator
                                        </span>
                                    @elseif ($user->user_category === 'nelayan')
                                        <span class="px-2.5 py-0.5 rounded-full bg-secondary-container/40 text-secondary font-semibold text-[10px]">
                                            Nelayan
                                        </span>
                                    @elseif ($user->user_category === 'instansi_terkait')
                                        <span class="px-2.5 py-0.5 rounded-full bg-tertiary-container/40 text-on-tertiary-container font-semibold text-[10px]">
                                            Instansi Terkait
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-medium text-[10px]">
                                            User
                                        </span>
                                    @endif
                                </td>

                                <!-- Hak Akses (Role) -->
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if ($user->role === 'admin_master')
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-900 font-bold text-[10px] border border-amber-500/30">
                                            admin_master
                                        </span>
                                    @elseif ($user->role === 'admin')
                                        <span class="px-2 py-0.5 rounded-md bg-primary/10 text-primary font-semibold text-[10px]">
                                            admin
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-surface-container text-on-surface-variant text-[10px]">
                                            user
                                        </span>
                                    @endif
                                </td>

                                <!-- Institusi / Mitra -->
                                <td class="py-3 px-4 text-on-surface-variant max-w-[180px] truncate">
                                    {{ $user->institution ?: '—' }}
                                </td>

                                <!-- Status -->
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if ($user->isActive())
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <!-- Terdaftar -->
                                <td class="py-3 px-4 text-on-surface-variant whitespace-nowrap">
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '—' }}
                                </td>

                                <!-- Aksi (Actions) -->
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <!-- Toggle Status (Activate / Deactivate) -->
                                        @if (! $isThisMaster && ! $isCurrentAuth && ($isMaster || $user->isUser()))
                                            <form method="POST" action="{{ route('admin.pengguna.toggle-status', $user) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin {{ $user->isActive() ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors cursor-pointer" title="{{ $user->isActive() ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                    <span class="material-symbols-outlined text-base notranslate" translate="no">
                                                        {{ $user->isActive() ? 'toggle_on' : 'toggle_off' }}
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Edit User -->
                                        @if ($isMaster || ($user->isUser()))
                                            <button type="button"
                                                    onclick="openEditModal({{ json_encode([
                                                        'id' => $user->id,
                                                        'name' => $user->name,
                                                        'email' => $user->email,
                                                        'user_category' => $user->user_category,
                                                        'institution' => $user->institution ?? '',
                                                        'status' => $user->status,
                                                        'role' => $user->role,
                                                        'is_master' => $isThisMaster,
                                                    ]) }})"
                                                    class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-secondary transition-colors cursor-pointer"
                                                    title="Edit Data Pengguna">
                                                <span class="material-symbols-outlined text-base notranslate" translate="no">edit</span>
                                            </button>
                                        @endif

                                        <!-- Delete User (SoftDeletes) -->
                                        @if (! $isThisMaster && ! $isCurrentAuth && ($isMaster || $user->isUser()))
                                            <button type="button"
                                                    onclick="openDeleteModal('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')"
                                                    class="p-1.5 rounded-lg text-on-surface-variant hover:bg-error-container hover:text-error transition-colors cursor-pointer"
                                                    title="Hapus Akun">
                                                <span class="material-symbols-outlined text-base notranslate" translate="no">delete</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-on-surface-variant">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-3xl text-outline/60 notranslate" translate="no">search_off</span>
                                        <p class="font-semibold text-xs text-on-surface">Tidak ada pengguna yang cocok dengan filter pencarian.</p>
                                        @if ($q !== '' || $category !== '' || $status !== '')
                                            <a href="{{ route('admin.pengguna') }}" class="text-xs text-secondary hover:underline font-medium">
                                                Hapus filter pencarian
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if (method_exists($users, 'hasPages') && $users->hasPages())
                <div class="px-4 py-3 border-t border-outline-variant/15 bg-surface-container-low/40">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- ADD USER MODAL                                                          -->
    <!-- ======================================================================= -->
    <div class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6" id="add-modal">
        <div class="bg-surface-container-lowest max-w-md w-full p-6 sm:p-7 rounded-3xl shadow-2xl border border-outline-variant/20 relative animate-in fade-in duration-200">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant/15">
                <div>
                    <h3 class="text-base font-bold font-headline text-on-surface">Tambah Pengguna Baru</h3>
                    <p class="text-[11px] text-on-surface-variant">Buat akun pengguna baru dengan hak akses yang ditentukan.</p>
                </div>
                <button type="button" onclick="closeAddModal()" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined text-lg notranslate" translate="no">close</span>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.pengguna.store') }}" class="space-y-3.5 text-xs">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Nama Lengkap <span class="text-error">*</span></label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Masukkan nama lengkap"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/30 transition-all text-xs">
                </div>

                <!-- Alamat Email -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Alamat Email <span class="text-error">*</span></label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="nama@domain.com"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/30 transition-all text-xs">
                </div>

                <!-- Klasifikasi Pengguna -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Klasifikasi Pengguna <span class="text-error">*</span></label>
                    <select name="user_category" required class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                        <option value="">Pilih Klasifikasi</option>
                        @if ($isMaster)
                            <option value="administrator" {{ old('user_category') === 'administrator' ? 'selected' : '' }}>Administrator (Akses Admin)</option>
                        @endif
                        <option value="nelayan" {{ old('user_category') === 'nelayan' ? 'selected' : '' }}>Nelayan (Akses Publik/Pesisir)</option>
                        <option value="user" {{ old('user_category') === 'user' ? 'selected' : '' }}>User (Pengguna Umum)</option>
                        <option value="instansi_terkait" {{ old('user_category') === 'instansi_terkait' ? 'selected' : '' }}>Instansi Terkait (Mitra Instansi)</option>
                    </select>
                    @if (! $isMaster)
                        <p class="text-[10px] text-on-surface-variant mt-1">
                            * Administrator reguler hanya dapat mendaftarkan akun Nelayan, User, dan Instansi Terkait.
                        </p>
                    @endif
                </div>

                <!-- Institusi / Mitra -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Institusi / Mitra <span class="text-on-surface-variant font-normal">(Opsional)</span></label>
                    <input type="text"
                           name="institution"
                           value="{{ old('institution') }}"
                           placeholder="Contoh: DKP Banten, KUB Nelayan, BRIN"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Kata Sandi <span class="text-error">*</span> <span class="text-on-surface-variant font-normal">(Min. 10 Karakter)</span></label>
                    <input type="password"
                           name="password"
                           required
                           minlength="10"
                           placeholder="Minimal 10 karakter"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Konfirmasi Kata Sandi <span class="text-error">*</span></label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           minlength="10"
                           placeholder="Ulangi kata sandi"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-outline-variant/15 mt-4">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2.5 rounded-xl bg-surface-container text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary transition-all shadow-sm">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- EDIT USER MODAL                                                         -->
    <!-- ======================================================================= -->
    <div class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6" id="edit-modal">
        <div class="bg-surface-container-lowest max-w-md w-full p-6 sm:p-7 rounded-3xl shadow-2xl border border-outline-variant/20 relative animate-in fade-in duration-200">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant/15">
                <div>
                    <h3 class="text-base font-bold font-headline text-on-surface">Edit Data Pengguna</h3>
                    <p class="text-[11px] text-on-surface-variant">Perbarui data profil, klasifikasi, atau status akun.</p>
                </div>
                <button type="button" onclick="closeEditModal()" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined text-lg notranslate" translate="no">close</span>
                </button>
            </div>

            <form id="edit-user-form" method="POST" action="" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Nama Lengkap <span class="text-error">*</span></label>
                    <input type="text"
                           id="edit-name"
                           name="name"
                           required
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <!-- Alamat Email -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Alamat Email <span class="text-error">*</span></label>
                    <input type="email"
                           id="edit-email"
                           name="email"
                           required
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <!-- Klasifikasi Pengguna -->
                <div id="edit-category-group">
                    <label class="block font-semibold text-on-surface mb-1">Klasifikasi Pengguna <span class="text-error">*</span></label>
                    <select id="edit-category" name="user_category" required class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                        @if ($isMaster)
                            <option value="administrator">Administrator (Akses Admin)</option>
                        @endif
                        <option value="nelayan">Nelayan</option>
                        <option value="user">User (Umum)</option>
                        <option value="instansi_terkait">Instansi Terkait</option>
                    </select>
                    <p id="edit-master-note" class="text-[10px] text-amber-700 font-semibold mt-1 hidden">
                        🔒 Akun Admin Master memiliki klasifikasi dan hak akses permanen yang tidak dapat diubah.
                    </p>
                </div>

                <!-- Institusi / Mitra -->
                <div>
                    <label class="block font-semibold text-on-surface mb-1">Institusi / Mitra</label>
                    <input type="text"
                           id="edit-institution"
                           name="institution"
                           placeholder="Contoh: DKP Banten, BRIN, dll"
                           class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                </div>

                <!-- Status Akun -->
                <div id="edit-status-group">
                    <label class="block font-semibold text-on-surface mb-1">Status Akun <span class="text-error">*</span></label>
                    <select id="edit-status" name="status" required class="w-full px-3.5 py-2.5 bg-surface border border-outline-variant/40 rounded-xl outline-none focus:border-secondary transition-all text-xs">
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-outline-variant/15 mt-4">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-xl bg-surface-container text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- DELETE CONFIRMATION MODAL                                               -->
    <!-- ======================================================================= -->
    <div class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6" id="delete-modal">
        <div class="bg-surface-container-lowest max-w-sm w-full p-6 rounded-3xl shadow-2xl border border-outline-variant/20 relative animate-in fade-in duration-200">
            <div class="flex items-center gap-3 mb-3 text-error">
                <div class="w-10 h-10 rounded-2xl bg-error-container/50 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl notranslate" translate="no">delete_forever</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold font-headline text-on-surface">Konfirmasi Hapus Akun</h3>
                    <p class="text-[11px] text-on-surface-variant">Tindakan ini aman dan menggunakan SoftDelete.</p>
                </div>
            </div>

            <p class="text-xs text-on-surface mb-2 leading-relaxed">
                Apakah Anda yakin ingin menghapus akun berikut dari sistem MARISEL?
            </p>

            <div class="p-3 bg-surface-container rounded-xl mb-4 border border-outline-variant/20">
                <p class="text-xs font-bold text-on-surface truncate" id="delete-user-name">-</p>
                <p class="text-[11px] text-on-surface-variant truncate" id="delete-user-email">-</p>
            </div>

            <p class="text-[10px] text-on-surface-variant mb-5">
                Akun akan dihapus dari direktori aktif namun rekam jejak analitik dan riset tetap terjaga di database.
            </p>

            <form id="delete-user-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-2.5">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 rounded-xl bg-surface-container text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-error text-on-error text-xs font-semibold hover:bg-error/90 transition-colors shadow-sm">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts for Modals -->
    <script>
        function openAddModal() {
            const m = document.getElementById('add-modal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }
        function closeAddModal() {
            const m = document.getElementById('add-modal');
            if (m) { m.classList.remove('flex'); m.classList.add('hidden'); }
        }

        function openEditModal(userData) {
            const form = document.getElementById('edit-user-form');
            if (!form) return;

            form.action = "{{ url('admin/pengguna') }}/" + userData.id;
            document.getElementById('edit-name').value = userData.name || '';
            document.getElementById('edit-email').value = userData.email || '';
            document.getElementById('edit-institution').value = userData.institution || '';

            const categorySelect = document.getElementById('edit-category');
            if (categorySelect) categorySelect.value = userData.user_category || 'user';

            const statusSelect = document.getElementById('edit-status');
            if (statusSelect) statusSelect.value = userData.status || 'active';

            const note = document.getElementById('edit-master-note');
            if (userData.is_master) {
                if (categorySelect) categorySelect.disabled = true;
                if (statusSelect) statusSelect.disabled = true;
                if (note) note.classList.remove('hidden');
            } else {
                if (categorySelect) categorySelect.disabled = false;
                if (statusSelect) statusSelect.disabled = false;
                if (note) note.classList.add('hidden');
            }

            const m = document.getElementById('edit-modal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }
        function closeEditModal() {
            const m = document.getElementById('edit-modal');
            if (m) { m.classList.remove('flex'); m.classList.add('hidden'); }
        }

        function openDeleteModal(userId, userName, userEmail) {
            const form = document.getElementById('delete-user-form');
            if (!form) return;

            form.action = "{{ url('admin/pengguna') }}/" + userId;
            document.getElementById('delete-user-name').textContent = userName;
            document.getElementById('delete-user-email').textContent = userEmail;

            const m = document.getElementById('delete-modal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }
        function closeDeleteModal() {
            const m = document.getElementById('delete-modal');
            if (m) { m.classList.remove('flex'); m.classList.add('hidden'); }
        }

        // Close modals on Escape key
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddModal();
                closeEditModal();
                closeDeleteModal();
            }
        });
    </script>
</x-layouts.marisel-admin>
