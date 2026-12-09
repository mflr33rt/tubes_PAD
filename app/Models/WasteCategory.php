<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Kategori sampah. is_residue dipakai untuk Waste Diversion Rate, is_hazardous untuk aturan B3. */
#[Fillable(['code', 'name', 'is_residue', 'is_hazardous', 'default_price_per_kg'])]
class WasteCategory extends Model
{
    protected function casts(): array
    {
        return [
            'is_residue' => 'boolean',
            'is_hazardous' => 'boolean',
            'default_price_per_kg' => 'float',
        ];
    }

    public function collections(): HasMany
    {
        return $this->hasMany(WasteCollection::class);
    }

    public function sortings(): HasMany
    {
        return $this->hasMany(Sorting::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
