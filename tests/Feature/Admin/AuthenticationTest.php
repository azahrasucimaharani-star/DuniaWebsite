<?php

use App\Models\User;

test('guest is redirected to the login page from the admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('administrator can log in and log out', function () {
    $admin = User::factory()->create(['is_admin' => true, 'password' => 'secret-password']);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'secret-password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);

    $this->post(route('admin.logout'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('non administrator cannot enter the admin dashboard', function () {
    $user = User::factory()->create(['is_admin' => false, 'password' => 'secret-password']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secret-password',
    ])->assertSessionHasErrors(['email' => 'Akun ini tidak memiliki akses administrator.']);

    $this->assertGuest();
});

test('invalid credentials show an Indonesian error', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'wrong-password',
    ])->assertRedirect(route('login'))->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
});
