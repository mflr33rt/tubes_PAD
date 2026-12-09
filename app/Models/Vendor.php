<?php

namespace App\Models;

use App\Enums\VendorType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Mitra ekonomi sirkular. Hanya vendor berizin yang boleh bertransaksi. */
#[Fillable(['name', 'type', 'licensed', 'phone'])]
class Vendor extends Model
{
    protected function casts(): array
    {
        return ['type' => VendorType::class, 'licensed' => 'boolean'];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
