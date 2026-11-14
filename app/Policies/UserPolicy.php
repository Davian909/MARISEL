<?php

namespace App\Policies;

use App\Models\User;

/**
 * Authorization Policy for User Management in MARISEL.
 *
 * Implements strict three-level access control:
 * - AdminMaster: Super Administrator, permanent system owner.
 * - Regular Admin: Operational Administrator (manages ordinary users only).
 * - Regular User: Access to user analytical modules only.
 */
class UserPolicy
{
    /**
     * Determine whether the user can view the user management directory.
     */
    public function viewAny(User $authUser): bool
    {
        return $authUser->isAdmin();
    }

    /**
     * Determine whether the user can view a specific user's details.
     */
    public function view(User $authUser, User $target): bool
    {
        return $authUser->isAdmin();
    }

    /**
     * Determine whether the user can create new users.
     */
    public function create(User $authUser): bool
    {
        return $authUser->isAdmin();
    }

    /**
     * Determine whether the user can update the given target account.
     */
    public function update(User $authUser, User $target): bool
    {
        // AdminMaster can edit ordinary users and regular admins.
        // AdminMaster cannot change its own immutable role or deactivate itself.
        if ($authUser->isAdminMaster()) {
            return true;
        }

        // Regular Administrator can ONLY edit ordinary users (role === 'user').
        // They CANNOT edit AdminMaster or other regular Administrators.
        if ($authUser->isRegularAdmin()) {
            return $target->isUser();
        }

        return false;
    }

    /**
     * Determine whether the user can delete the given target account.
     */
    public function delete(User $authUser, User $target): bool
    {
        // 1. AdminMaster CAN NEVER BE DELETED under any circumstance.
        if ($target->isAdminMaster()) {
            return false;
        }

        // 2. An authenticated user CANNOT delete their own currently active account.
        if ($authUser->id === $target->id) {
            return false;
        }

        // 3. AdminMaster can delete regular admins and ordinary users.
        if ($authUser->isAdminMaster()) {
            return true;
        }

        // 4. Regular Administrator can ONLY delete ordinary users (role === 'user').
        // They CANNOT delete other Administrators.
        if ($authUser->isRegularAdmin()) {
            return $target->isUser();
        }

        return false;
    }

    /**
     * Determine whether the user can toggle the account status (active/inactive).
     */
    public function toggleStatus(User $authUser, User $target): bool
    {
        // 1. AdminMaster CAN NEVER BE DEACTIVATED.
        if ($target->isAdminMaster()) {
            return false;
        }

        // 2. Cannot deactivate oneself.
        if ($authUser->id === $target->id) {
            return false;
        }

        // 3. AdminMaster can toggle status of regular admins and ordinary users.
        if ($authUser->isAdminMaster()) {
            return true;
        }

        // 4. Regular Administrator can ONLY toggle status of ordinary users.
        if ($authUser->isRegularAdmin()) {
            return $target->isUser();
        }

        return false;
    }

    /**
     * Determine whether the user can assign the 'administrator' classification / 'admin' role.
     */
    public function assignAdminRole(User $authUser): bool
    {
        // Only AdminMaster can create or promote an account to Administrator.
        return $authUser->isAdminMaster();
    }
}
