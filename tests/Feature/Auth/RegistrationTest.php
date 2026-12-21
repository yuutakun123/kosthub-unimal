<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertSee('Daftar Akun Baru');
});

test('users can self-register as pencari or pemilik with syariah gender and personal team', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Siti Mahasiswi',
        'email' => 'siti@unimal.ac.id',
        'role' => 'pencari',
        'gender' => 'putri',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'siti@unimal.ac.id')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('pencari');
    expect($user->gender)->toBe('putri');
    expect($user->currentTeam)->not->toBeNull();
});

test('self-registration rejects admin role escalation', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Hacker Admin',
        'email' => 'hacker@unimal.ac.id',
        'role' => 'admin',
        'gender' => 'putra',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('role');
    $this->assertGuest();
    expect(User::where('email', 'hacker@unimal.ac.id')->exists())->toBeFalse();
});
