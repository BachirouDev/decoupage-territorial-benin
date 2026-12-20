<?php

namespace BachirouDev\DecoupageTerritorial\Tests\Feature;

use BachirouDev\DecoupageTerritorial\Database\Seeders\DecoupageTerritorialSeeder;
use BachirouDev\DecoupageTerritorial\Models\Arrondissement;
use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Models\Departement;
use BachirouDev\DecoupageTerritorial\Models\Quartier;
use BachirouDev\DecoupageTerritorial\Tests\TestCase;
use Illuminate\Database\QueryException;

class RelationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DecoupageTerritorialSeeder::class);
    }

    public function test_a_commune_belongs_to_its_departement(): void
    {
        $cotonou = Commune::query()->where('slug', 'cotonou')->firstOrFail();

        $this->assertSame('Littoral', $cotonou->departement->name);
    }

    public function test_the_full_hierarchy_can_be_walked_both_ways(): void
    {
        $calavi = Commune::query()->where('slug', 'abomey-calavi')->firstOrFail();

        $arrondissement = $calavi->arrondissements()->create(['name' => 'Godomey', 'slug' => 'godomey']);
        $quartier = $arrondissement->quartiers()->create(['name' => 'Togoudo', 'slug' => 'togoudo']);

        $this->assertSame('Atlantique', $quartier->arrondissement->commune->departement->name);
        $this->assertSame(['Togoudo'], $calavi->quartiers->pluck('name')->all());

        $atlantique = Departement::query()->where('slug', 'atlantique')->firstOrFail();
        $this->assertSame(['Godomey'], $atlantique->arrondissements->pluck('name')->all());
    }

    public function test_arrondissement_slugs_are_unique_per_commune_only(): void
    {
        $kandi = Commune::query()->where('slug', 'kandi')->firstOrFail();
        $nikki = Commune::query()->where('slug', 'nikki')->firstOrFail();

        $kandi->arrondissements()->create(['name' => 'Centre', 'slug' => 'centre']);
        $nikki->arrondissements()->create(['name' => 'Centre', 'slug' => 'centre']);

        $this->assertSame(2, Arrondissement::query()->where('slug', 'centre')->count());

        $this->expectException(QueryException::class);
        $kandi->arrondissements()->create(['name' => 'Centre', 'slug' => 'centre']);
    }

    public function test_deleting_a_departement_removes_its_children(): void
    {
        $littoral = Departement::query()->where('slug', 'littoral')->firstOrFail();
        $cotonou = $littoral->communes()->firstOrFail();
        $arrondissement = $cotonou->arrondissements()->create(['name' => '1er arrondissement', 'slug' => '1er-arrondissement']);
        $arrondissement->quartiers()->create(['name' => 'Zongo', 'slug' => 'zongo']);

        $littoral->delete();

        $this->assertSame(76, Commune::query()->count());
        $this->assertSame(0, Arrondissement::query()->count());
        $this->assertSame(0, Quartier::query()->count());
    }
}
