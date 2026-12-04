<?php

use App\Models\HeroBanner;
use App\Models\User;
use Database\Seeders\HeroBannerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('homepage displays 3 active seeded rotating hero banners', function () {
    $this->seed(HeroBannerSeeder::class);

    expect(HeroBanner::count())->toBe(4);
    expect(HeroBanner::where('is_active', true)->count())->toBe(3);

    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee('Authentic Italian & British Fine Foods');
    $response->assertSee('Designer Perfumes & Fragrances');
    $response->assertSee('Extra Virgin Olive Oil & Pantry Essentials');
});

test('admin can update a hero banner slide and non-admin is forbidden', function () {
    Storage::fake('public');
    $this->seed(HeroBannerSeeder::class);

    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($user)
        ->post('/admin/banners/1', ['title' => 'Blocked'])
        ->assertForbidden();

    $upload = new UploadedFile(
        public_path('images/gift-bag.jpg'),
        'gift-bag.jpg',
        'image/jpeg',
        null,
        true
    );

    $this->actingAs($admin)
        ->post('/admin/banners/1', [
            'title' => 'Weekend Mega Offer',
            'link_url' => '/products',
            'is_active' => '1',
            'image' => $upload,
        ])
        ->assertRedirect('/admin');

    $banner = HeroBanner::where('slot', 1)->firstOrFail();
    expect($banner->title)->toBe('Weekend Mega Offer');
    expect($banner->link_url)->toBe('/products');
    Storage::disk('public')->assertExists($banner->image_path);
});
