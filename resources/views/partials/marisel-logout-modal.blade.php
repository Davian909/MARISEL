<div id="logout-modal" class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-6">
    <div class="bg-surface-container-lowest max-w-sm w-full p-6 rounded-2xl shadow-2xl border border-outline-variant/20 relative animate-in fade-in zoom-in duration-200">
        <h3 class="text-headline-sm font-bold text-on-surface mb-2">Konfirmasi Keluar</h3>
        <p class="text-body-sm text-on-surface-variant mb-6">Apakah Anda yakin ingin keluar dari sesi MARISEL?</p>
        <div class="flex justify-end gap-3">
            <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 rounded-lg bg-surface-container text-on-surface font-semibold hover:bg-surface-container-high transition-colors text-sm">
                Batal
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error font-semibold hover:bg-error/90 transition-colors text-sm">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
    function closeLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }
</script>
