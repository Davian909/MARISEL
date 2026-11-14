<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * Standardized User Account Service for MARISEL.
 *
 * Ensures consistent account creation, validation, password hashing,
 * role assignment, classification, and persistence across both:
 * 1. Public Registration (CreateNewUser action).
 * 2. Admin Dashboard Account Creation (UserController store).
 */
class UserAccountService
{
    /**
     * Common password validation rules across the entire application.
     * Minimum 10 characters as mandated by MARISEL V1 security standards.
     *
     * @return array<int, mixed>
     */
    public static function passwordRules(): array
    {
        return [
            'required',
            'string',
            Password::min(10)->max(255),
            'confirmed',
        ];
    }

    /**
     * Create a new user from public self-registration.
     *
     * Public registration guarantees:
     * - role is always forced to 'user' (cannot be escalated to admin or admin_master).
     * - user_category is always 'user'.
     * - status is always 'active'.
     * - institution is always null.
     * - email is normalized to lowercase and trimmed.
     * - password is securely hashed with Hash::make().
     *
     * @param  array<string, mixed>  $input
     * @throws ValidationException
     */
    public function createPublicUser(array $input): User
    {
        $normalized = [
            'name'                  => isset($input['name']) ? trim((string) $input['name']) : '',
            'email'                 => isset($input['email']) ? strtolower(trim((string) $input['email'])) : '',
            'password'              => $input['password'] ?? '',
            'password_confirmation' => $input['password_confirmation'] ?? '',
        ];

        Validator::make($normalized, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => self::passwordRules(),
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 10 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ])->validate();

        return DB::transaction(function () use ($normalized) {
            $user = new User();
            $user->name          = $normalized['name'];
            $user->email         = $normalized['email'];
            $user->password      = Hash::make($normalized['password']);
            $user->role          = User::ROLE_USER;
            $user->user_category = User::CATEGORY_USER;
            $user->status        = User::STATUS_ACTIVE;
            $user->institution   = null;
            $user->save();

            return $user;
        });
    }

    /**
     * Create a new account created by an authenticated Administrator or AdminMaster.
     *
     * Enforces:
     * - Only AdminMaster can assign the 'administrator' category / 'admin' role.
     * - Regular Administrator can only create 'nelayan', 'user', or 'instansi_terkait' (role: 'user').
     * - AdminMaster accounts can NEVER be created through normal CRUD.
     * - Email is normalized to lowercase and trimmed.
     * - Password is securely hashed with Hash::make().
     * - Status defaults to 'active'.
     *
     * @param  array<string, mixed>  $input
     * @param  User  $creator
     * @throws ValidationException
     */
    public function createAdminCreatedUser(array $input, User $creator): User
    {
        $normalized = [
            'name'                  => isset($input['name']) ? trim((string) $input['name']) : '',
            'email'                 => isset($input['email']) ? strtolower(trim((string) $input['email'])) : '',
            'password'              => $input['password'] ?? '',
            'password_confirmation' => $input['password_confirmation'] ?? '',
            'user_category'         => (string) ($input['user_category'] ?? ''),
            'institution'           => isset($input['institution']) && trim((string) $input['institution']) !== ''
                ? trim((string) $input['institution'])
                : null,
        ];

        Validator::make($normalized, [
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'              => self::passwordRules(),
            'user_category'         => ['required', 'string', Rule::in([
                User::CATEGORY_ADMINISTRATOR,
                User::CATEGORY_NELAYAN,
                User::CATEGORY_USER,
                User::CATEGORY_INSTANSI_TERKAIT,
            ])],
            'institution'           => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format alamat email tidak valid.',
            'email.unique'           => 'Alamat email ini sudah terdaftar.',
            'password.required'      => 'Kata sandi wajib diisi.',
            'password.min'           => 'Kata sandi minimal 10 karakter.',
            'password.confirmed'     => 'Konfirmasi kata sandi tidak cocok.',
            'user_category.required' => 'Klasifikasi pengguna wajib dipilih.',
            'user_category.in'       => 'Klasifikasi pengguna yang dipilih tidak valid.',
        ])->validate();

        // Authorization check: Only AdminMaster can create Administrator accounts
        if ($normalized['user_category'] === User::CATEGORY_ADMINISTRATOR) {
            if (! $creator->isAdminMaster()) {
                abort(403, 'Akses ditolak. Hanya Admin Master yang dapat membuat akun Administrator.');
            }
            $role = User::ROLE_ADMIN;
        } else {
            $role = User::ROLE_USER;
        }

        return DB::transaction(function () use ($normalized, $role) {
            $user = new User();
            $user->name          = $normalized['name'];
            $user->email         = $normalized['email'];
            $user->password      = Hash::make($normalized['password']);
            $user->role          = $role;
            $user->user_category = $normalized['user_category'];
            $user->institution   = $normalized['institution'];
            $user->status        = User::STATUS_ACTIVE;
            $user->save();

            return $user;
        });
    }

    /**
     * Update an existing user account.
     *
     * Enforces:
     * - AdminMaster immutability: role, category, and status cannot be changed by anyone.
     * - Regular Administrator restriction: can only update ordinary users (role === 'user').
     * - Existing password is preserved unless a new password is explicitly submitted.
     *
     * @param  User  $target
     * @param  array<string, mixed>  $input
     * @param  User  $updater
     * @throws ValidationException
     */
    public function updateUser(User $target, array $input, User $updater): User
    {
        // AdminMaster protection: cannot be edited by other accounts
        if ($target->isAdminMaster() && $updater->id !== $target->id) {
            abort(403, 'Akun Admin Master dilindungi dan tidak dapat diubah oleh akun lain.');
        }

        // Regular Administrator restriction: can only edit ordinary users
        if ($updater->isRegularAdmin() && ! $target->isUser()) {
            abort(403, 'Administrator reguler hanya dapat mengubah informasi Pengguna biasa.');
        }

        $normalized = [
            'name'          => isset($input['name']) ? trim((string) $input['name']) : '',
            'email'         => isset($input['email']) ? strtolower(trim((string) $input['email'])) : '',
            'user_category' => (string) ($input['user_category'] ?? $target->user_category),
            'institution'   => array_key_exists('institution', $input)
                ? (isset($input['institution']) && trim((string) $input['institution']) !== '' ? trim((string) $input['institution']) : null)
                : $target->institution,
            'status'        => (string) ($input['status'] ?? $target->status),
        ];

        Validator::make($normalized, [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', "unique:users,email,{$target->id}"],
            'user_category' => ['required', 'string', Rule::in([
                User::CATEGORY_ADMINISTRATOR,
                User::CATEGORY_NELAYAN,
                User::CATEGORY_USER,
                User::CATEGORY_INSTANSI_TERKAIT,
            ])],
            'institution'   => ['nullable', 'string', 'max:255'],
            'status'        => ['required', 'string', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ], [
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format alamat email tidak valid.',
            'email.unique'           => 'Alamat email ini sudah digunakan oleh akun lain.',
            'user_category.required' => 'Klasifikasi pengguna wajib dipilih.',
            'status.required'        => 'Status akun wajib ditentukan.',
        ])->validate();

        // Regular Administrator cannot promote to administrator
        if ($updater->isRegularAdmin() && $normalized['user_category'] === User::CATEGORY_ADMINISTRATOR) {
            abort(403, 'Administrator reguler tidak memiliki wewenang untuk menetapkan klasifikasi Administrator.');
        }

        return DB::transaction(function () use ($target, $normalized) {
            $target->name        = $normalized['name'];
            $target->email       = $normalized['email'];
            $target->institution = $normalized['institution'];

            // AdminMaster immutable role & status protection
            if (! $target->isAdminMaster()) {
                $target->status = $normalized['status'];

                if ($normalized['user_category'] === User::CATEGORY_ADMINISTRATOR) {
                    $target->role          = User::ROLE_ADMIN;
                    $target->user_category = User::CATEGORY_ADMINISTRATOR;
                } else {
                    $target->role          = User::ROLE_USER;
                    $target->user_category = $normalized['user_category'];
                }
            }

            $target->save();

            return $target;
        });
    }
}
