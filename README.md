# Découpage territorial du Bénin for Laravel

[![tests](https://github.com/BachirouDev/decoupage-territorial-benin/actions/workflows/tests.yml/badge.svg)](https://github.com/BachirouDev/decoupage-territorial-benin/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Benin's administrative divisions as a ready-to-use Laravel package: migrations, Eloquent models and seed data for the **12 departments** and **77 communes**, with tables ready for **arrondissements** and **quartiers**.

Stop copying the same lists into every project. Install the package, run one command, and your forms, APIs and mobile backends can offer departments and communes straight away.

> 🇫🇷 [Lire en français](#en-français)

## Requirements

| Package | PHP | Laravel |
|---------|-----|---------|
| 1.x     | 8.2+ (8.3+ for Laravel 13) | 12, 13 |

## Installation

```bash
composer require bachiroudev/decoupage-territorial-benin
php artisan migrate
php artisan decoupage:seed
```

The service provider is auto-discovered. The seed command can be run again safely: existing rows are matched by slug and kept.

You can also call the seeder from your own `DatabaseSeeder`:

```php
use BachirouDev\DecoupageTerritorial\Database\Seeders\DecoupageTerritorialSeeder;

public function run(): void
{
    $this->call(DecoupageTerritorialSeeder::class);
}
```

## Usage

```php
use BachirouDev\DecoupageTerritorial\Models\Commune;
use BachirouDev\DecoupageTerritorial\Models\Departement;

// All departments with their communes, for a dependent select
$departements = Departement::with('communes')->orderBy('name')->get();

// Communes of one department
$communes = Departement::where('slug', 'atlantique')->firstOrFail()->communes;

// Walk up the hierarchy
Commune::where('slug', 'cotonou')->first()->departement->name; // "Littoral"
```

A simple JSON endpoint for a mobile app:

```php
use BachirouDev\DecoupageTerritorial\Models\Departement;
use Illuminate\Support\Facades\Route;

Route::get('/api/departements', fn () => Departement::orderBy('name')->get(['id', 'name', 'slug']));
Route::get('/api/departements/{departement:slug}/communes', fn (Departement $departement) =>
    $departement->communes()->orderBy('name')->get(['id', 'name', 'slug'])
);
```

### Models and relations

| Model | Relations |
|-------|-----------|
| `Departement` | `communes()`, `arrondissements()` (through communes) |
| `Commune` | `departement()`, `arrondissements()`, `quartiers()` (through arrondissements) |
| `Arrondissement` | `commune()`, `quartiers()` |
| `Quartier` | `arrondissement()` |

Every table has `id`, `name` (official spelling, with accents), `slug` (ASCII, for URLs) and timestamps. Deleting a parent deletes its children.

## Configuration

Publish the config file to change table names, or to stop the package migrations from running automatically:

```bash
php artisan vendor:publish --tag=decoupage-territorial-config
```

```php
// config/decoupage-territorial.php
return [
    'run_migrations' => true,
    'tables' => [
        'departements' => 'departements',
        'communes' => 'communes',
        'arrondissements' => 'arrondissements',
        'quartiers' => 'quartiers',
    ],
];
```

To edit the migrations themselves, set `run_migrations` to `false` and publish them:

```bash
php artisan vendor:publish --tag=decoupage-territorial-migrations
```

## Data

| Level | Count | Bundled |
|-------|-------|---------|
| Departments | 12 | ✅ |
| Communes | 77 | ✅ |
| Arrondissements | 546 | Tables ready, data welcome |
| Quartiers / villages | — | Tables ready, data welcome |

The list of departments and communes follows Law No. 97-028 of 15 January 1999 on the territorial administration of Benin, as amended. It lives in a plain PHP file, [`database/data/benin.php`](database/data/benin.php), so it is easy to read and review.

## Testing

```bash
composer install
composer test
```

## Contributing

Corrections and new data (arrondissements, quartiers) are very welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md): every data change needs an official source.

## License

MIT. See [LICENSE](LICENSE). Made by [Bachirou SARE BONI](https://bachirousareboni.dev) (BachDev), Cotonou.

---

## En français

**Découpage territorial du Bénin** est un paquet Laravel qui ajoute à votre projet les **12 départements** et les **77 communes** du Bénin (migrations, modèles Eloquent et données), avec des tables prêtes pour les **arrondissements** et les **quartiers**.

### Installation

```bash
composer require bachiroudev/decoupage-territorial-benin
php artisan migrate
php artisan decoupage:seed
```

### Exemple

```php
use BachirouDev\DecoupageTerritorial\Models\Departement;

// Liste des départements avec leurs communes (pour un select dépendant)
$departements = Departement::with('communes')->orderBy('name')->get();
```

Les noms gardent l'orthographe officielle avec les accents (`Sèmè-Kpodji`, `Ouémé`) et chaque ligne a aussi un `slug` sans accents pour les URL.

### Contribuer

Les données des arrondissements et des quartiers sont les bienvenues, avec une source officielle pour chaque ajout. Voir [CONTRIBUTING.md](CONTRIBUTING.md).
