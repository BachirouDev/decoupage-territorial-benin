<?php

namespace BachirouDev\DecoupageTerritorial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $commune_id
 * @property string $name
 * @property string $slug
 */
class Arrondissement extends Model
{
    protected $fillable = ['commune_id', 'name', 'slug'];

    public function getTable(): string
    {
        return config('decoupage-territorial.tables.arrondissements', 'arrondissements');
    }

    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }

    public function quartiers(): HasMany
    {
        return $this->hasMany(Quartier::class);
    }
}
