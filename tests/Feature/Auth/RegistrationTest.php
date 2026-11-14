<?php

use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register and are redirected to login without auto-login', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('login', absolute: false))
        ->assertSessionHas('status', 'Registrasi berhasil. Silakan masuk menggunakan email dan password yang telah didaftarkan.');

    $this->assertGuest();
});
