<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Features;

// ─────────────────────────────────────────────────────────────────────────────
// MARISEL User Management & Authorization System Tests
// ─────────────────────────────────────────────────────────────────────────────

// ── 1. Public Registration Integration ───────────────────────────────────────

test('1-5. public registration creates database record with user role, user category, active status, null institution', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name'                  => 'Nelayan Bahari',
        'email'                 => 'nelayan.bahari@marisel.id',
        'password'              => 'NelayanPassword123!',
        'password_confirmation' => 'NelayanPassword123!',
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'nelayan.bahari@marisel.id')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_USER);
    expect($user->user_category)->toBe(User::CATEGORY_USER);
    expect($user->status)->toBe(User::STATUS_ACTIVE);
    expect($user->institution)->toBeNull();
});

test('6. public registration stores password as secure hash', function () {
    $plainPassword = 'MySecretPassword123!';

    $this->post(route('register.store'), [
        'name'                  => 'Secure User',
        'email'                 => 'secure.user@marisel.id',
        'password'              => $plainPassword,
        'password_confirmation' => $plainPassword,
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'secure.user@marisel.id')->firstOrFail();

    expect($user->password)->not->toBe($plainPassword);
    expect(Hash::check($plainPassword, $user->password))->toBeTrue();
});

test('7. public registration redirects to login without auto-login', function () {
    $response = $this->post(route('register.store'), [
        'name'                  => 'No Auto Login',
        'email'                 => 'noautologin@marisel.id',
        'password'              => 'Password12345!',
        'password_confirmation' => 'Password12345!',
    ]);

    $response->assertRedirect(route('login', absolute: false));
    $this->assertGuest();
});

test('8. public registration cannot create admin or admin_master', function () {
    $this->post(route('register.store'), [
        'name'                  => 'Hacker Account',
        'email'                 => 'hacker@marisel.id',
        'password'              => 'Password12345!',
        'password_confirmation' => 'Password12345!',
        'role'                  => 'admin_master',
        'user_category'         => 'administrator',
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'hacker@marisel.id')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_USER);
    expect($user->user_category)->toBe(User::CATEGORY_USER);
    expect($user->isAdminMaster())->toBeFalse();
    expect($user->isAdmin())->toBeFalse();
});

// ── 2. Five Dynamic Summary Cards ─────────────────────────────────────────────

test('9-13. summary cards accurately calculate category counts', function () {
    $master = User::factory()->adminMaster()->create();
    $admin  = User::factory()->admin()->create();
    $user1  = User::factory()->create(); // user_category = 'user'
    $user2  = User::factory()->nelayan()->create(); // user_category = 'nelayan'
    $user3  = User::factory()->instansi()->create(); // user_category = 'instansi_terkait'

    // Soft-deleted user should be excluded
    $deleted = User::factory()->create();
    $deleted->delete();

    $response = $this->actingAs($master)->get(route('admin.pengguna'));
    $response->assertOk();

    // Verify 5 variables passed to the view
    $response->assertViewHas('totalUsers', 5);
    $response->assertViewHas('totalAdmins', 2); // master + admin
    $response->assertViewHas('totalUmum', 1);
    $response->assertViewHas('totalNelayan', 1);
    $response->assertViewHas('totalInstansi', 1);
});

// ── 3. AdminMaster Permissions & Protection ──────────────────────────────────

test('15. admin_master can access all admin modules', function () {
    $master = User::factory()->adminMaster()->create();

    $routes = [
        route('admin.dashboard', absolute: false),
        route('admin.pengguna', absolute: false),
        route('admin.dataset', absolute: false),
        route('admin.iot', absolute: false),
        route('admin.analisis', absolute: false),
        route('admin.publikasi', absolute: false),
    ];

    foreach ($routes as $url) {
        $this->actingAs($master)->get($url)->assertOk();
    }
});

test('16. admin_master can create regular administrator accounts', function () {
    $master = User::factory()->adminMaster()->create();

    $this->actingAs($master)->post(route('admin.pengguna.store'), [
        'name'                  => 'New Admin Staff',
        'email'                 => 'adminstaff@marisel.id',
        'password'              => 'AdminPassword123!',
        'password_confirmation' => 'AdminPassword123!',
        'user_category'         => User::CATEGORY_ADMINISTRATOR,
        'institution'           => 'MARISEL Core Ops',
    ])->assertRedirect(route('admin.pengguna'));

    $created = User::where('email', 'adminstaff@marisel.id')->firstOrFail();
    expect($created->role)->toBe(User::ROLE_ADMIN);
    expect($created->user_category)->toBe(User::CATEGORY_ADMINISTRATOR);
    expect($created->institution)->toBe('MARISEL Core Ops');
});

test('17. admin_master can modify regular administrator privileges and category', function () {
    $master = User::factory()->adminMaster()->create();
    $admin  = User::factory()->admin()->create();

    // Demote regular admin to user
    $this->actingAs($master)->put(route('admin.pengguna.update', $admin), [
        'name'          => $admin->name,
        'email'         => $admin->email,
        'user_category' => User::CATEGORY_USER,
        'institution'   => 'Ex-Admin',
        'status'        => 'active',
    ])->assertRedirect(route('admin.pengguna'));

    expect($admin->fresh()->role)->toBe(User::ROLE_USER);
    expect($admin->fresh()->user_category)->toBe(User::CATEGORY_USER);
});

test('18. admin_master cannot change its own role through user management', function () {
    $master = User::factory()->adminMaster()->create();

    $this->actingAs($master)->put(route('admin.pengguna.update', $master), [
        'name'          => 'Updated Master Name',
        'email'         => $master->email,
        'user_category' => User::CATEGORY_USER, // Attempt to demote self
        'status'        => 'inactive',          // Attempt to deactivate self
    ])->assertRedirect(route('admin.pengguna'));

    $fresh = $master->fresh();
    // Name is updated, but role, category, and status remain strictly protected
    expect($fresh->name)->toBe('Updated Master Name');
    expect($fresh->role)->toBe(User::ROLE_ADMIN_MASTER);
    expect($fresh->user_category)->toBe(User::CATEGORY_ADMINISTRATOR);
    expect($fresh->status)->toBe(User::STATUS_ACTIVE);
});

test('19. admin_master cannot be deleted', function () {
    $master = User::factory()->adminMaster()->create();
    $admin  = User::factory()->admin()->create();

    // Regular admin attempting to delete master
    $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $master))
        ->assertForbidden();

    // Master attempting to delete self
    $this->actingAs($master)->delete(route('admin.pengguna.destroy', $master))
        ->assertForbidden();

    expect($master->fresh())->not->toBeNull();
});

test('20. admin_master cannot be deactivated', function () {
    $master = User::factory()->adminMaster()->create();
    $admin  = User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.pengguna.toggle-status', $master))
        ->assertForbidden();

    $this->actingAs($master)->patch(route('admin.pengguna.toggle-status', $master))
        ->assertForbidden();

    expect($master->fresh()->isActive())->toBeTrue();
});

// ── 4. Regular Administrator Restrictions ─────────────────────────────────────

test('22. regular admin can manage ordinary users', function () {
    $admin = User::factory()->admin()->create();
    $user  = User::factory()->create();

    $this->actingAs($admin)->put(route('admin.pengguna.update', $user), [
        'name'          => 'Updated By Admin',
        'email'         => $user->email,
        'user_category' => User::CATEGORY_NELAYAN,
        'institution'   => 'KUB Nelayan Anyer',
        'status'        => 'active',
    ])->assertRedirect(route('admin.pengguna'));

    expect($user->fresh()->name)->toBe('Updated By Admin');
    expect($user->fresh()->user_category)->toBe(User::CATEGORY_NELAYAN);
});

test('23. regular admin cannot create administrator accounts', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.pengguna.store'), [
        'name'                  => 'Illegal Admin',
        'email'                 => 'illegal@marisel.id',
        'password'              => 'Password12345!',
        'password_confirmation' => 'Password12345!',
        'user_category'         => User::CATEGORY_ADMINISTRATOR,
    ])->assertForbidden();

    $this->assertDatabaseMissing('users', ['email' => 'illegal@marisel.id']);
});

test('24. regular admin cannot modify another administrator privileges or role', function () {
    $admin1 = User::factory()->admin()->create();
    $admin2 = User::factory()->admin()->create();

    $this->actingAs($admin1)->put(route('admin.pengguna.update', $admin2), [
        'name'          => 'Tampered Admin',
        'email'         => $admin2->email,
        'user_category' => User::CATEGORY_USER,
        'status'        => 'active',
    ])->assertForbidden();

    expect($admin2->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('25. regular admin cannot delete another administrator', function () {
    $admin1 = User::factory()->admin()->create();
    $admin2 = User::factory()->admin()->create();

    $this->actingAs($admin1)->delete(route('admin.pengguna.destroy', $admin2))
        ->assertForbidden();

    expect($admin2->fresh())->not->toBeNull();
});

// ── 5. CRUD & Status Management ───────────────────────────────────────────────

test('28. delete action uses soft-deletes and preserves database record', function () {
    $admin = User::factory()->admin()->create();
    $user  = User::factory()->create();

    $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $user))
        ->assertRedirect(route('admin.pengguna'));

    // Record still exists in DB with deleted_at timestamp
    $this->assertSoftDeleted('users', ['id' => $user->id]);
});

test('30. toggle status activates and deactivates accounts', function () {
    $admin = User::factory()->admin()->create();
    $user  = User::factory()->create(['status' => User::STATUS_ACTIVE]);

    // Deactivate
    $this->actingAs($admin)->patch(route('admin.pengguna.toggle-status', $user))
        ->assertRedirect(route('admin.pengguna'));
    expect($user->fresh()->isActive())->toBeFalse();

    // Re-activate
    $this->actingAs($admin)->patch(route('admin.pengguna.toggle-status', $user))
        ->assertRedirect(route('admin.pengguna'));
    expect($user->fresh()->isActive())->toBeTrue();
});

test('31. inactive accounts cannot log in', function () {
    $user = User::factory()->inactive()->create([
        'email'    => 'inactive@marisel.id',
        'password' => Hash::make('Password12345!'),
    ]);

    $this->post(route('login.store'), [
        'email'    => 'inactive@marisel.id',
        'password' => 'Password12345!',
    ])->assertSessionHasErrors();

    $this->assertGuest();
});

test('32. active sessions are terminated if user status becomes inactive', function () {
    $user = User::factory()->inactive()->create();

    // Visiting dashboard while inactive must terminate session and redirect to login
    $this->actingAs($user)->get(route('dashboard'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

// ── 6. Search and Filters ─────────────────────────────────────────────────────

test('33-38. search and filters return matching records', function () {
    $master = User::factory()->adminMaster()->create();
    $nelayan = User::factory()->nelayan()->create([
        'name'        => 'Suryadi Kusuma',
        'email'       => 'suryadi@marisel.id',
        'institution' => 'KUB Nelayan Sangiang',
        'status'      => 'active',
    ]);
    $dinas = User::factory()->instansi()->create([
        'name'        => 'Budi Santoso',
        'email'       => 'budi@dkp.banten.go.id',
        'institution' => 'DKP Provinsi Banten',
        'status'      => 'active',
    ]);

    // 1. Search by name
    $res1 = $this->actingAs($master)->get(route('admin.pengguna', ['q' => 'Suryadi']));
    $res1->assertSee('Suryadi Kusuma');
    $res1->assertDontSee('Budi Santoso');

    // 2. Search by institution
    $res2 = $this->actingAs($master)->get(route('admin.pengguna', ['q' => 'DKP Provinsi']));
    $res2->assertSee('Budi Santoso');
    $res2->assertDontSee('Suryadi Kusuma');

    // 3. Filter by category
    $res3 = $this->actingAs($master)->get(route('admin.pengguna', ['category' => 'nelayan']));
    $res3->assertSee('Suryadi Kusuma');
    $res3->assertDontSee('Budi Santoso');
});

// ── 7. Route Security ─────────────────────────────────────────────────────────

test('41. guest cannot access admin pengguna endpoint', function () {
    $this->get(route('admin.pengguna'))->assertRedirect(route('login'));
});

test('42. ordinary user receives 403 on admin pengguna endpoint', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.pengguna'))->assertForbidden();
});

// ── 8. Admin-Created Account Authentication & Dashboard Redirection ───────────

test('43. admin-created user can log in and redirects to user dashboard', function () {
    $admin = User::factory()->admin()->create();

    // 1. Admin creates account
    $plainPassword = 'NelayanPassword123!';
    $this->actingAs($admin)->post(route('admin.pengguna.store'), [
        'name'                  => 'Nelayan Baru Sangiang',
        'email'                 => 'nelayan.baru@marisel.id',
        'password'              => $plainPassword,
        'password_confirmation' => $plainPassword,
        'user_category'         => User::CATEGORY_NELAYAN,
        'institution'           => 'KUB Bahari Mandiri',
    ])->assertRedirect(route('admin.pengguna'));

    // Admin remains logged in
    $this->assertAuthenticatedAs($admin);

    // 2. Admin logs out
    $this->post(route('logout'));
    $this->assertGuest();

    // 3. Newly created user logs in
    $response = $this->post(route('login.store'), [
        'email'    => 'nelayan.baru@marisel.id',
        'password' => $plainPassword,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();
});

test('44. admin_master-created administrator can log in and redirects to admin dashboard', function () {
    $master = User::factory()->adminMaster()->create();

    $plainPassword = 'AdminPassword123!';
    $this->actingAs($master)->post(route('admin.pengguna.store'), [
        'name'                  => 'Operator Baru',
        'email'                 => 'operator.baru@marisel.id',
        'password'              => $plainPassword,
        'password_confirmation' => $plainPassword,
        'user_category'         => User::CATEGORY_ADMINISTRATOR,
        'institution'           => 'MARISEL Command Ops',
    ])->assertRedirect(route('admin.pengguna'));

    $this->post(route('logout'));
    $this->assertGuest();

    // Operator logs in -> redirected to /admin/dashboard
    $response = $this->post(route('login.store'), [
        'email'    => 'operator.baru@marisel.id',
        'password' => $plainPassword,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('admin.dashboard', absolute: false));
    $this->assertAuthenticated();
});

// ── 9. Dashboard Publication Removal & Redesign Verification ──────────────────

test('45. hotspell dashboard has no publication data section or cards', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.hotspell'));
    $response->assertOk();
    $response->assertDontSee('Referensi &amp; Publikasi Terkait Hotspell', false);
    $response->assertDontSee('Transparansi Data &amp; Publikasi', false);
    $response->assertDontSee('Lihat Publikasi Terkait', false);
    $response->assertSee('MARISEL Scientific Engine v4.2');
});

test('46. smart catch forecast dashboard has no publication data and shows AI modeling layout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch'));
    $response->assertOk();
    $response->assertDontSee('Publikasi Terkait &amp; Dokumen Teknis', false);
    $response->assertDontSee('Peta Persebaran &amp; Prediksi CPUE', false);
    $response->assertSee('Smart Catch Forecast');
    $response->assertSee('Belum tersedia data hasil pemodelan.');
    $response->assertSee('Evaluasi &amp; Validasi Metrik Model AI', false);
});

test('47. admin publication module remains intact and accessible', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.publikasi'));
    $response->assertOk();
});
