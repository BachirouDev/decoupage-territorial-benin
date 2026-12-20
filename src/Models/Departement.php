<?php

namespace BachirouDev\DecoupageTerritorial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 */
class Departement extends Model
{
    protected $fillable = ['name', 'slug'];

    public function getTable(): string
    {
        return config('decoupage-territorial.tables.departements', 'departements');
    }

    public function communes(): HasMany
    {
        return $this->hasMany(Commune::class);
    }

    public function arrondissements(): HasManyThrough
    {
        return $this->hasManyThrough(Arrondissement::class, Commune::class);
    }
}
