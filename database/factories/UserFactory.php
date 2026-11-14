<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'role'              => User::ROLE_USER,
            'user_category'     => User::CATEGORY_USER,
            'institution'       => null,
            'status'            => User::STATUS_ACTIVE,
            'remember_token'    => Str::random(10),
        ];
    }

    /**
     * Create a factory state for an AdminMaster account.
     */
    public function adminMaster(): static
    {
        return $this->state(fn (array $attributes) => [
            'role'          => User::ROLE_ADMIN_MASTER,
            'user_category' => User::CATEGORY_ADMINISTRATOR,
            'status'        => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * Create a factory state for an Admin account.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role'          => User::ROLE_ADMIN,
            'user_category' => User::CATEGORY_ADMINISTRATOR,
            'status'        => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * Create a factory state for Nelayan.
     */
    public function nelayan(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_category' => User::CATEGORY_NELAYAN,
        ]);
    }

    /**
     * Create a factory state for Instansi Terkait.
     */
    public function instansi(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_category' => User::CATEGORY_INSTANSI_TERKAIT,
            'institution'   => 'Dinas Kelautan dan Perikanan Banten',
        ]);
    }

    /**
     * Create a factory state for inactive user.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => User::STATUS_INACTIVE,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
