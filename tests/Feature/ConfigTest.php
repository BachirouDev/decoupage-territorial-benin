<?php

namespace BachirouDev\DecoupageTerritorial\Tests\Feature;

use BachirouDev\DecoupageTerritorial\Database\Seeders\DecoupageTerritorialSeeder;
use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Tests\TestCase;
use Illuminate\Support\Facades\Schema;

class ConfigTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('decoupage-territorial.tables', [
            'departements' => 'bj_departements',
            'communes' => 'bj_communes',
            'arrondissements' => 'bj_arrondissements',
            'quartiers' => 'bj_quartiers',
        ]);
    }

    public function test_table_names_can_be_customised(): void
    {
        $this->assertTrue(Schema::hasTable('bj_departements'));
        $this->assertTrue(Schema::hasTable('bj_quartiers'));
        $this->assertFalse(Schema::hasTable('communes'));

        $this->seed(DecoupageTerritorialSeeder::class);

        $this->assertSame('bj_communes', (new Commune)->getTable());
        $this->assertSame(77, Commune::query()->count());
    }
}
