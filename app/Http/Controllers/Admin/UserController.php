<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserAccountService $userAccountService = new UserAccountService()
    ) {}
    /**
     * Display the User Management directory with dynamic statistics.
     */
    public function index(Request $request): View
    {
        // 1. Calculate the five required dynamic summary cards in a single aggregated query
        $stats = User::toBase()
            ->selectRaw('COUNT(*) as total_users')
            ->selectRaw("SUM(CASE WHEN user_category = ? THEN 1 ELSE 0 END) as total_admins", [User::CATEGORY_ADMINISTRATOR])
            ->selectRaw("SUM(CASE WHEN user_category = ? THEN 1 ELSE 0 END) as total_umum", [User::CATEGORY_USER])
            ->selectRaw("SUM(CASE WHEN user_category = ? THEN 1 ELSE 0 END) as total_nelayan", [User::CATEGORY_NELAYAN])
            ->selectRaw("SUM(CASE WHEN user_category = ? THEN 1 ELSE 0 END) as total_instansi", [User::CATEGORY_INSTANSI_TERKAIT])
            ->first();

        $totalUsers    = (int) ($stats->total_users ?? 0);
        $totalAdmins   = (int) ($stats->total_admins ?? 0);
        $totalUmum     = (int) ($stats->total_umum ?? 0);
        $totalNelayan  = (int) ($stats->total_nelayan ?? 0);
        $totalInstansi = (int) ($stats->total_instansi ?? 0);

        // 2. Build the query for search, filters, and pagination
        $query = User::query();

        // Search by name, email, or institution
        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('institution', 'like', "%{$q}%");
            });
        }

        // Filter by user classification
        $category = (string) $request->input('category', '');
        if ($category !== '' && in_array($category, [
            User::CATEGORY_ADMINISTRATOR,
            User::CATEGORY_NELAYAN,
            User::CATEGORY_USER,
            User::CATEGORY_INSTANSI_TERKAIT,
        ], true)) {
            $query->where('user_category', $category);
        }

        // Filter by status (active / inactive)
        $status = (string) $request->input('status', '');
        if ($status !== '' && in_array($status, [User::STATUS_ACTIVE, User::STATUS_INACTIVE], true)) {
            $query->where('status', $status);
        }

        // Order: AdminMaster first, then regular Admins, then users by creation date
        $users = $query->orderByRaw("
            CASE
                WHEN role = 'admin_master' THEN 1
                WHEN role = 'admin' THEN 2
                ELSE 3
            END ASC
        ")->orderBy('created_at', 'desc')
          ->paginate(10)
          ->withQueryString();

        return view('admin.pengguna', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'totalUmum',
            'totalNelayan',
            'totalInstansi',
            'q',
            'category',
            'status'
        ));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $this->userAccountService->createAdminCreatedUser(
            $request->all(),
            $request->user()
        );

        return redirect()->route('admin.pengguna')
            ->with('success', "Pengguna \"{$user->name}\" ({$user->email}) berhasil ditambahkan ke database.");
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $updated = $this->userAccountService->updateUser(
            $user,
            $request->all(),
            $request->user()
        );

        return redirect()->route('admin.pengguna')
            ->with('success', "Data pengguna \"{$updated->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified user from storage (SoftDelete).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $authUser = $request->user();

        // 1. AdminMaster cannot be deleted
        if ($user->isAdminMaster()) {
            abort(403, 'Akun Admin Master dilindungi dan tidak dapat dihapus dalam keadaan apa pun.');
        }

        // 2. Cannot delete oneself
        if ($authUser->id === $user->id) {
            abort(403, 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // 3. Regular admin cannot delete other administrators
        if ($authUser->isRegularAdmin() && ! $user->isUser()) {
            abort(403, 'Administrator reguler tidak memiliki wewenang untuk menghapus akun Administrator.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.pengguna')
            ->with('success', "Akun \"{$userName}\" berhasil dihapus dari sistem.");
    }

    /**
     * Toggle the active/inactive status of the specified user.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $authUser = $request->user();

        // 1. AdminMaster cannot be deactivated
        if ($user->isAdminMaster()) {
            abort(403, 'Status akun Admin Master dilindungi dan tidak dapat dinonaktifkan.');
        }

        // 2. Cannot toggle own status
        if ($authUser->id === $user->id) {
            abort(403, 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        // 3. Regular admin cannot deactivate administrators
        if ($authUser->isRegularAdmin() && ! $user->isUser()) {
            abort(403, 'Administrator reguler tidak dapat mengubah status akun Administrator.');
        }

        $newStatus = ($user->status === User::STATUS_ACTIVE) ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
        $user->status = $newStatus;
        $user->save();

        $statusLabel = ($newStatus === User::STATUS_ACTIVE) ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.pengguna')
            ->with('success', "Akun \"{$user->name}\" berhasil {$statusLabel}.");
    }
}
