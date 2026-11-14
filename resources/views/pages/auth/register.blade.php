<x-layouts.marisel-guest :title="__('Daftar Akun')">
    <div class="w-full max-w-[420px] mx-auto bg-surface-container-lowest rounded-[24px] shadow-2xl shadow-black/30 p-7 sm:p-8 relative transition-all duration-300 border border-white/10 backdrop-blur-sm">
        <!-- Logo & Header -->
        <div class="flex flex-col items-center justify-center text-center">
            <div class="mb-3">
                <x-marisel-logo variant="stacked" />
            </div>
            <h1 class="font-headline text-2xl font-bold text-primary tracking-tight">
                Buat Akun MARISEL
            </h1>
            <p class="text-xs text-on-surface-variant mt-1.5 mb-6 text-center leading-relaxed">
                Daftarkan akun untuk mengakses informasi dan analisis kelautan.
            </p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 p-3 bg-error-container/40 text-on-error-container text-xs rounded-xl font-medium">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <!-- Full Name -->
            <div class="space-y-1">
                <label for="name" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    Nama Lengkap
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">person</span>
                    <input id="name"
                           name="name"
                           type="text"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Masukkan nama lengkap"
                           class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                </div>
            </div>

            <!-- Email Address -->
            <div class="space-y-1">
                <label for="email" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    Alamat Email
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">mail</span>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@domain.com"
                           class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <label for="password" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    Kata Sandi
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">lock</span>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           minlength="10"
                           autocomplete="new-password"
                           placeholder="Minimal 10 karakter"
                           class="w-full pl-11 pr-11 py-2.5 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                    <button type="button" onclick="togglePasswordVisibility('password', 'toggleRegisterPasswordIcon')" class="absolute right-3.5 text-outline hover:text-on-surface transition-colors focus:outline-none">
                        <span class="material-symbols-outlined text-lg notranslate" id="toggleRegisterPasswordIcon" translate="no">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1">
                <label for="password_confirmation" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    Konfirmasi Kata Sandi
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">lock_reset</span>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           minlength="10"
                           autocomplete="new-password"
                           placeholder="Ulangi kata sandi"
                           class="w-full pl-11 pr-11 py-2.5 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'toggleConfirmPasswordIcon')" class="absolute right-3.5 text-outline hover:text-on-surface transition-colors focus:outline-none">
                        <span class="material-symbols-outlined text-lg notranslate" id="toggleConfirmPasswordIcon" translate="no">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Agreement Checkbox -->
            <div class="pt-1">
                <label class="flex items-start gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" required name="agreement" id="agreement"
                           class="mt-0.5 h-4 w-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary transition-all">
                    <span class="text-xs text-on-surface-variant leading-tight">
                        Saya menyetujui Syarat Penggunaan dan Kebijakan Privasi MARISEL.
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-secondary hover:bg-on-secondary-container active:scale-[0.99] text-on-secondary font-semibold text-sm py-3 px-4 rounded-xl shadow-md transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Daftar Akun</span>
                </button>
            </div>
        </form>

        <!-- Navigation to Login -->
        <div class="mt-6 pt-3 text-center border-t border-outline-variant/10">
            <p class="text-xs text-on-surface-variant">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-secondary font-semibold hover:underline">
                    Masuk
                </a>
            </p>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(fieldId, iconId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</x-layouts.marisel-guest>
