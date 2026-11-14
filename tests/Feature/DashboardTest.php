<?php

use App\Models\User;

test('guests can access the main dashboard (public route)', function () {
    // The main dashboard is now a unified public route for both guests and authenticated users.
    // Guests see Login/Daftar buttons; authenticated users see the profile dropdown.
    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});
