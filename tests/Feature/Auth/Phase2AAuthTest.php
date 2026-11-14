<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Features;

// ─────────────────────────────────────────────────────────────────────────────
// MARISEL Phase 2A — Authentication, Registration Flow & Role-Based Access Tests
// ─────────────────────────────────────────────────────────────────────────────

// ── Scenario A: Public User Registration ─────────────────────────────────────

test('public registration creates a database record with role user', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name'                  => 'Ucok Sitorus',
        'email'                 => 'ucok.test@marisel.id',
        'password'              => 'UcokPassword123!',
        'password_confirmation' => 'UcokPassword123!',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('users', [
        'email' => 'ucok.test@marisel.id',
        'role'  => User::ROLE_USER,
    ]);
});

test('public registration redirects to login without auto-login and with status notification', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $response = $this->post(route('register.store'), [
        'name'                  => 'Ucok Sitorus',
        'email'                 => 'ucok.nologin@marisel.id',
        'password'              => 'UcokPassword123!',
        'password_confirmation' => 'UcokPassword123!',
    ]);

    // Must redirect to /login
    $response->assertRedirect(route('login', absolute: false));

    // Must show exact success status notification
    $response->assertSessionHas('status', 'Registrasi berhasil. Silakan masuk menggunakan email dan password yang telah didaftarkan.');

    // Newly registered account must NOT be automatically authenticated
    $this->assertGuest();
});

test('public registration cannot create an admin even if role payload is submitted', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name'                  => 'Fake Admin',
        'email'                 => 'fakeadmin@marisel.id',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
        'role'                  => 'admin', // Attack attempt — must be silently ignored
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'fakeadmin@marisel.id')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_USER);
    expect($user->isAdmin())->toBeFalse();
    expect($user->isUser())->toBeTrue();
});

test('duplicate email is rejected during registration', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    User::factory()->create(['email' => 'existing@marisel.id']);

    $this->post(route('register.store'), [
        'name'                  => 'Duplicate',
        'email'                 => 'existing@marisel.id',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors('email');
});

test('password is saved as bcrypt hash and never plaintext', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $plainPassword = 'SecurePassword99!';

    $this->post(route('register.store'), [
        'name'                  => 'Hash Tester',
        'email'                 => 'hashtester@marisel.id',
        'password'              => $plainPassword,
        'password_confirmation' => $plainPassword,
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'hashtester@marisel.id')->firstOrFail();

    // Stored hash must NOT equal plain password
    expect($user->password)->not->toBe($plainPassword);

    // Hash::check verifies valid password
    expect(Hash::check($plainPassword, $user->password))->toBeTrue();

    // Wrong password rejected
    expect(Hash::check('WrongPassword!', $user->password))->toBeFalse();
});

test('password shorter than 10 characters is rejected', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name'                  => 'Short Pass',
        'email'                 => 'shortpass@marisel.id',
        'password'              => 'pass123',   // 7 chars — must fail
        'password_confirmation' => 'pass123',
    ])->assertSessionHasErrors('password');
});

// ── Scenario B: User Login & Access Control ──────────────────────────────────

test('valid login with user role succeeds and authenticates', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->post(route('login.store'), [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);
});

test('invalid credentials are rejected', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email'    => $user->email,
        'password' => 'totally-wrong-password',
    ])->assertSessionHasErrors();

    $this->assertGuest();
});

test('regular user role redirects to /dashboard after login', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->post(route('login.store'), [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));
});

test('authenticated user can access user dashboard', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();
});

test('authenticated user receives HTTP 403 on admin routes', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('authenticated regular user visiting /login or /register is redirected to /dashboard', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('dashboard', absolute: false));

    $this->actingAs($user)
        ->get(route('register'))
        ->assertRedirect(route('dashboard', absolute: false));
});

// ── Scenario C: Administrator Account & Access ───────────────────────────────

test('admin role redirects to /admin/dashboard after login', function () {
    $admin = User::factory()->admin()->create();

    $this->post(route('login.store'), [
        'email'    => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard', absolute: false));
});

test('admin role can access all six admin modules', function () {
    $admin = User::factory()->admin()->create();

    $adminRoutes = [
        route('admin.dashboard', absolute: false),
        route('admin.pengguna', absolute: false),
        route('admin.dataset', absolute: false),
        route('admin.iot', absolute: false),
        route('admin.analisis', absolute: false),
        route('admin.publikasi', absolute: false),
    ];

    foreach ($adminRoutes as $url) {
        $this->actingAs($admin)
            ->get($url)
            ->assertOk("Admin module route returned non-200: {$url}");
    }
});

test('authenticated admin visiting /login or /register is redirected to /admin/dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('login'))
        ->assertRedirect(route('admin.dashboard', absolute: false));

    $this->actingAs($admin)
        ->get(route('register'))
        ->assertRedirect(route('admin.dashboard', absolute: false));
});

test('navbar renders Admin Panel link for admin but hides it from regular user', function () {
    $user  = User::factory()->create(['role' => User::ROLE_USER]);
    $admin = User::factory()->admin()->create();

    // Regular user: must NOT see Panel Administrator
    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertDontSee('Panel Administrator')
        ->assertSee('Pengguna MARISEL');

    // Admin: must see Panel Administrator and Administrator MARISEL badge
    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertSee('Panel Administrator')
        ->assertSee('Administrator MARISEL');
});

// ── Scenario D: Logout & Guest Route Protection ───────────────────────────────

test('logout as user invalidates the session', function () {
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('logout as admin invalidates the session', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('guest can access user dashboard (public unified dashboard)', function () {
    // Per new design: main dashboard is public — guests see Login/Daftar buttons.
    // Only analytical modules (/hotspell, /smart-catch, /peta) require auth.
    $this->get(route('dashboard'))->assertOk();
});

test('guest cannot access admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

// ── Role Helpers ─────────────────────────────────────────────────────────────

test('isAdmin returns true only for admin role and isUser returns true only for user role', function () {
    $admin = User::factory()->admin()->make();
    $user  = User::factory()->make();

    expect($admin->isAdmin())->toBeTrue();
    expect($admin->isUser())->toBeFalse();
    expect($user->isAdmin())->toBeFalse();
    expect($user->isUser())->toBeTrue();
});
