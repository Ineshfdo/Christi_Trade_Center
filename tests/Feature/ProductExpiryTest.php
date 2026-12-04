<?php

use App\Mail\ExpiringProductsMail;
use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function fakeProductImage(string $name = 'item.png'): UploadedFile
{
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent($name, $png);
}

test('admin can create product with manufacture and expire dates, dashboard highlights <=30 days, and email is sent', function () {
    Storage::fake('public');
    Mail::fake();

    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $mfgDate = now()->subMonths(5)->format('Y-m-d');
    $soonExpireDate = now()->addDays(15)->format('Y-m-d');
    $safeExpireDate = now()->addDays(90)->format('Y-m-d');

    $this->actingAs($admin)
        ->post(route('admin.catalog.store', 'foods'), [
            'product_code' => 'EXP-001',
            'category' => 'Dairy',
            'name' => 'Italian Parmigiano',
            'cost_price' => 1000,
            'selling_price' => 1800,
            'quantity' => 5,
            'manufacture_date' => $mfgDate,
            'expire_date' => $soonExpireDate,
            'image_1' => fakeProductImage('cheese.png'),
        ])
        ->assertRedirect(route('admin.dashboard', ['tab' => 'foods']));

    $soonProduct = Product::where('product_code', 'EXP-001')->firstOrFail();
    expect($soonProduct->manufacture_date->format('Y-m-d'))->toBe($mfgDate);
    expect($soonProduct->expire_date->format('Y-m-d'))->toBe($soonExpireDate);

    // Email was sent automatically because expire_date is within 30 days
    Mail::assertSent(ExpiringProductsMail::class, function (ExpiringProductsMail $mail) use ($soonExpireDate) {
        $rendered = $mail->render();

        return $mail->expiringProducts->contains(fn ($i) => $i['name'] === 'Italian Parmigiano')
            && str_contains($rendered, 'Italian Parmigiano')
            && str_contains($rendered, $soonExpireDate);
    });

    // Safe product (> 30 days) should not appear in expiry alert
    $safeProduct = Product::create([
        'product_code' => 'SAFE-001',
        'category' => 'Pasta',
        'name' => 'Dry Penne',
        'cost_price' => 300,
        'selling_price' => 600,
        'quantity' => 20,
        'manufacture_date' => $mfgDate,
        'expire_date' => $safeExpireDate,
        'image_1' => 'products/safe.jpg',
    ]);

    // Admin dashboard highlights the expiring product
    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Expiry Alert: 1 Product(s) Expiring Within 30 Days')
        ->assertSee('Italian Parmigiano')
        ->assertSee($soonExpireDate);

    // Public storefront page does NOT expose manufacture_date or expire_date to users
    $this->get(route('products.show', $soonProduct))
        ->assertOk()
        ->assertDontSee($soonExpireDate)
        ->assertDontSee($mfgDate);
});

test('artisan command and manual admin button send expiry email including custom products', function () {
    Mail::fake();

    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'email' => 'admin@example.com']);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $section = CustomSection::create([
        'name' => 'Supplements',
        'slug' => 'supplements',
        'is_active' => true,
    ]);

    $soonDate = now()->addDays(10)->format('Y-m-d');
    CustomProduct::create([
        'custom_section_id' => $section->id,
        'product_code' => 'SUP-10',
        'category' => 'Vitamins',
        'name' => 'Vitamin C Drops',
        'cost_price' => 800,
        'selling_price' => 1500,
        'quantity' => 4,
        'manufacture_date' => now()->subYear()->format('Y-m-d'),
        'expire_date' => $soonDate,
        'image_1' => 'products/vitc.jpg',
    ]);

    $this->artisan('products:notify-expiring')
        ->assertSuccessful();

    Mail::assertSent(ExpiringProductsMail::class, function (ExpiringProductsMail $mail) use ($soonDate) {
        return $mail->hasTo('admin@example.com')
            && $mail->expiringProducts->contains(fn ($i) => $i['name'] === 'Vitamin C Drops' && $i['expire_date']->format('Y-m-d') === $soonDate);
    });

    // Non-admin cannot trigger manual email
    $this->actingAs($user)
        ->post(route('admin.expiring.email'))
        ->assertForbidden();

    // Admin can trigger manual email
    Mail::fake();
    $this->actingAs($admin)
        ->post(route('admin.expiring.email'))
        ->assertRedirect(route('admin.dashboard', ['tab' => 'overview']));

    Mail::assertSent(ExpiringProductsMail::class);
});
