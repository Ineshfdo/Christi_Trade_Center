<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;

uses(RefreshDatabase::class);

function mockGoogleUser(string $id, string $name, string $email): void
{
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
        'services.google.redirect' => 'http://localhost/auth/google/callback',
    ]);

    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getId')->andReturn($id);
    $socialiteUser->shouldReceive('getName')->andReturn($name);
    $socialiteUser->shouldReceive('getEmail')->andReturn($email);

    $provider = Mockery::mock();
    $provider->shouldReceive('setHttpClient')->andReturnSelf();
    $provider->shouldReceive('user')->andReturn($socialiteUser);

    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
}

test('login and register pages show google auth buttons', function () {
    $this->get('/login')->assertOk()->assertSee('Continue with Google');
    $this->get('/register')->assertOk()->assertSee('Sign Up with Google');
});

test('new google user is created as normal customer not admin', function () {
    mockGoogleUser('google-123', 'Nimal Perera', 'nimal@example.com');

    $response = $this->get('/auth/google/callback');

    $response->assertRedirect('/');

    $user = User::where('email', 'nimal@example.com')->firstOrFail();
    expect($user->google_id)->toBe('google-123');
    expect($user->role)->toBe(User::ROLE_USER);
    expect($user->isAdmin())->toBeFalse();
    expect($user->isUser())->toBeTrue();
    expect($user->email_verified_at)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

test('existing normal customer can sign in via google and links google_id', function () {
    $customer = User::factory()->create([
        'email' => 'customer@example.com',
        'role' => User::ROLE_USER,
        'google_id' => null,
    ]);

    mockGoogleUser('google-456', 'Existing Customer', 'customer@example.com');

    $this->get('/auth/google/callback')->assertRedirect('/');

    expect($customer->fresh()->google_id)->toBe('google-456');
    expect($customer->fresh()->isAdmin())->toBeFalse();
    $this->assertAuthenticatedAs($customer);
});

test('admin accounts cannot sign in via google oauth', function () {
    User::factory()->create([
        'email' => 'admin@example.com',
        'role' => User::ROLE_ADMIN,
    ]);

    mockGoogleUser('google-999', 'Admin User', 'admin@example.com');

    $response = $this->get('/auth/google/callback');

    $response->assertRedirect('/login');
    $response->assertSessionHas('error', 'Admin accounts must sign in with email and password.');
    $this->assertGuest();
});
