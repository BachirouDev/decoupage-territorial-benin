<?php

namespace BachirouDev\DecoupageTerritorial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property int $id
 * @property int $departement_id
 * @property string $name
 * @property string $slug
 */
class Commune extends Model
{
    protected $fillable = ['departement_id', 'name', 'slug'];

    public function getTable(): string
    {
        return config('decoupage-territorial.tables.communes', 'communes');
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function arrondissements(): HasMany
    {
        return $this->hasMany(Arrondissement::class);
    }

    public function quartiers(): HasManyThrough
    {
        return $this->hasManyThrough(Quartier::class, Arrondissement::class);
    }
}
