<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\UserAccountService;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function __construct(
        protected UserAccountService $userAccountService = new UserAccountService()
    ) {}

    /**
     * Validate and create a newly registered user via standard UserAccountService.
     *
     * Security guarantees:
     * - Passwords are securely hashed by Hash::make().
     * - The role column is strictly set to 'user'.
     * - user_category is set to 'user'.
     * - status is set to 'active'.
     * - institution is set to null.
     * - password_confirmation is validated but never stored.
     *
     * @param array<string, string> $input
     */
    public function create(array $input): User
    {
        return $this->userAccountService->createPublicUser($input);
    }
}
