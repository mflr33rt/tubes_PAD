<?php

namespace App\Models;

use App\Enums\SourceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Sumber sampah kampus (fakultas, asrama, kantin). */
#[Fillable(['name', 'type', 'location', 'contact_person', 'active'])]
class Source extends Model
{
    protected function casts(): array
    {
        return ['type' => SourceType::class, 'active' => 'boolean'];
    }

    public function collections(): HasMany
    {
        return $this->hasMany(WasteCollection::class);
    }
}
