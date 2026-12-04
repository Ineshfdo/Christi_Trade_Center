<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('new user defaults to user role on sign up and redirects to home', function () {
    $response = $this->post('/register', [
        'name' => 'Store Customer',
        'email' => 'customer@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertRedirect('/');

    $user = User::where('email', 'customer@example.com')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_USER);
    expect($user->isUser())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
});

test('user and admin roles work and login redirects to home', function () {
    $user = User::factory()->create([
        'role' => User::ROLE_USER,
        'password' => bcrypt('Password123!'),
    ]);

    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'password' => bcrypt('AdminPass123!'),
    ]);

    expect($admin->isAdmin())->toBeTrue();
    expect($admin->isUser())->toBeFalse();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'Password123!',
    ])->assertRedirect('/');

    // Regular user cannot access /admin
    $this->actingAs($user)->get('/admin')->assertForbidden();

    $this->post('/logout');

    // Admin login redirects to /admin and can access it
    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'AdminPass123!',
    ])->assertRedirect('/admin');

    $this->actingAs($admin)->get('/admin')->assertOk();
});
