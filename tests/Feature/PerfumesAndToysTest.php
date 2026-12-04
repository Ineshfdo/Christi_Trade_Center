<?php

use App\Models\Perfume;
use App\Models\Toy;
use Database\Seeders\PerfumeSeeder;
use Database\Seeders\ToySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('perfume and toy seeders create 20 items each and pages load', function () {
    $this->seed(PerfumeSeeder::class);
    $this->seed(ToySeeder::class);

    expect(Perfume::count())->toBe(20);
    expect(Toy::count())->toBe(20);

    $this->get('/perfumes')->assertOk()->assertSee('Our Perfumes');
    $this->get('/toys')->assertOk()->assertSee('Our Toys');

    $perfume = Perfume::first();
    $toy = Toy::first();

    $this->get(route('perfumes.show', $perfume))->assertOk()->assertSee($perfume->name);
    $this->get(route('toys.show', $toy))->assertOk()->assertSee($toy->name);
});
