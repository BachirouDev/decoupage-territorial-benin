<?php

namespace BachirouDev\DecoupageTerritorial\Database\Seeders;

use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Models\Departement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the 12 departments and 77 communes of Benin.
 *
 * Safe to run several times: existing rows are matched by slug and kept.
 */
class DecoupageTerritorialSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::data() as $departementName => $communes) {
            $departement = Departement::query()->updateOrCreate(
                ['slug' => Str::slug($departementName)],
                ['name' => $departementName],
            );

            foreach ($communes as $communeName) {
                Commune::query()->updateOrCreate(
                    ['slug' => Str::slug($communeName)],
                    ['name' => $communeName, 'departement_id' => $departement->getKey()],
                );
            }
        }
    }

    /**
     * @return array<string, list<string>>
     */
    public static function data(): array
    {
        return require dirname(__DIR__, 3).'/database/data/benin.php';
    }
}
