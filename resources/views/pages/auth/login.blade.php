<x-layouts.marisel-guest :title="__('Login')">
    <div class="w-full max-w-[400px] bg-surface-container-lowest rounded-3xl p-8 shadow-2xl shadow-black/30 transition-all duration-300 relative border border-white/10 backdrop-blur-sm">
        <!-- Logo & Header -->
        <div class="flex flex-col items-center text-center mb-6">
            <div class="mb-3">
                <x-marisel-logo variant="stacked" />
            </div>
            <h1 class="font-headline text-2xl font-bold text-on-background tracking-tight">Login</h1>
            <p class="text-sm text-outline mt-1.5 leading-relaxed">
                Masuk ke akun MARISEL untuk mengakses informasi dan analisis kelautan.
            </p>
        </div>

        <!-- Session Status / Errors -->
        @if (session('status'))
            <div class="mb-4 p-3 bg-secondary-container/30 text-on-secondary-container text-xs rounded-xl font-medium text-center">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-error-container/40 text-on-error-container text-xs rounded-xl font-medium">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div class="space-y-1">
                <label for="email" class="block text-xs font-semibold text-on-background uppercase tracking-wider">
                    Alamat Email
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">mail</span>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="email"
                           placeholder="nama@domain.com"
                           class="w-full pl-11 pr-4 py-3 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-background placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold text-on-background uppercase tracking-wider">
                        Kata Sandi
                    </label>
                    {{-- Forgot Password is excluded from MARISEL V1. --}}
                </div>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none notranslate" translate="no">lock</span>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="w-full pl-11 pr-11 py-3 bg-surface border border-outline-variant/60 rounded-xl text-sm text-on-background placeholder:text-outline/60 focus:outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition-all duration-200" />
                    <button type="button" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')" class="absolute right-3.5 text-outline hover:text-on-background transition-colors focus:outline-none">
                        <span class="material-symbols-outlined text-lg notranslate" id="togglePasswordIcon" translate="no">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-secondary focus:ring-0 border-outline-variant accent-secondary cursor-pointer">
                    <span class="text-xs text-on-surface-variant font-medium">Ingat saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full mt-2 py-3 px-4 bg-secondary hover:bg-on-secondary-fixed-variant active:scale-[0.99] text-on-secondary font-semibold text-sm rounded-xl transition-all duration-200 shadow-md shadow-secondary/20 flex items-center justify-center gap-2 cursor-pointer">
                <span>Masuk</span>
            </button>
        </form>

        <!-- Register Link -->
        <div class="mt-6 text-center pt-2 border-t border-outline-variant/10">
            <p class="text-xs text-outline">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-secondary font-semibold hover:underline">
                    Daftar sekarang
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
