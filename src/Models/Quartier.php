<?php

namespace BachirouDev\DecoupageTerritorial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $arrondissement_id
 * @property string $name
 * @property string $slug
 */
class Quartier extends Model
{
    protected $fillable = ['arrondissement_id', 'name', 'slug'];

    public function getTable(): string
    {
        return config('decoupage-territorial.tables.quartiers', 'quartiers');
    }

    public function arrondissement(): BelongsTo
    {
        return $this->belongsTo(Arrondissement::class);
    }
}
