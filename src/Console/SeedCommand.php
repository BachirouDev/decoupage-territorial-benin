<?php

namespace BachirouDev\DecoupageTerritorial\Console;

use BachirouDev\DecoupageTerritorial\Database\Seeders\DecoupageTerritorialSeeder;
use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Models\Departement;
use Illuminate\Console\Command;

class SeedCommand extends Command
{
    protected $signature = 'decoupage:seed';

    protected $description = 'Seed the departments and communes of Benin';

    public function handle(): int
    {
        $this->laravel->make(DecoupageTerritorialSeeder::class)->run();

        $this->components->info(sprintf(
            '%d departements and %d communes are in the database.',
            Departement::query()->count(),
            Commune::query()->count(),
        ));

        return self::SUCCESS;
    }
}
