<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Pengumpulan sampah dari sumber ke TPS (tabel `collections`). */
#[Table('collections')]
#[Fillable(['source_id', 'collection_point_id', 'waste_category_id', 'user_id', 'weight_kg', 'collected_at', 'note'])]
class WasteCollection extends Model
{
    protected function casts(): array
    {
        return ['weight_kg' => 'float', 'collected_at' => 'datetime'];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function collectionPoint(): BelongsTo
    {
        return $this->belongsTo(CollectionPoint::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
