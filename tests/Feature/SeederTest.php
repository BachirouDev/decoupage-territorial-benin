<?php

namespace BachirouDev\DecoupageTerritorial\Tests\Feature;

use BachirouDev\DecoupageTerritorial\Database\Seeders\DecoupageTerritorialSeeder;
use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Models\Departement;
use BachirouDev\DecoupageTerritorial\Tests\TestCase;

class SeederTest extends TestCase
{
    public function test_it_seeds_12_departements_and_77_communes(): void
    {
        $this->seed(DecoupageTerritorialSeeder::class);

        $this->assertSame(12, Departement::query()->count());
        $this->assertSame(77, Commune::query()->count());
    }

    public function test_each_departement_has_the_expected_number_of_communes(): void
    {
        $this->seed(DecoupageTerritorialSeeder::class);

        $expected = [
            'alibori' => 6, 'atacora' => 9, 'atlantique' => 8, 'borgou' => 8,
            'collines' => 6, 'couffo' => 6, 'donga' => 4, 'littoral' => 1,
            'mono' => 6, 'oueme' => 9, 'plateau' => 5, 'zou' => 9,
        ];

        foreach ($expected as $slug => $count) {
            $departement = Departement::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame($count, $departement->communes()->count(), "Wrong commune count for {$slug}");
        }
    }

    public function test_seeding_twice_does_not_duplicate_rows(): void
    {
        $this->seed(DecoupageTerritorialSeeder::class);
        $this->seed(DecoupageTerritorialSeeder::class);

        $this->assertSame(12, Departement::query()->count());
        $this->assertSame(77, Commune::query()->count());
    }

    public function test_names_keep_their_accents_and_slugs_are_ascii(): void
    {
        $this->seed(DecoupageTerritorialSeeder::class);

        $oueme = Departement::query()->where('slug', 'oueme')->firstOrFail();
        $this->assertSame('Ouémé', $oueme->name);

        $this->assertTrue(Commune::query()->where('slug', 'seme-kpodji')->where('name', 'Sèmè-Kpodji')->exists());
        $this->assertTrue(Commune::query()->where('slug', 'ndali')->where('name', "N'Dali")->exists());
    }

    public function test_the_seed_command_fills_the_database(): void
    {
        $this->artisan('decoupage:seed')->assertSuccessful();

        $this->assertSame(77, Commune::query()->count());
    }
}
