<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * TPS (Tempat Penampungan Sementara).
 * Rumus TI: Utilisasi (%) = muatan saat ini ÷ kapasitas × 100
 * Muatan saat ini = Σ berat pengumpulan − Σ (terpilah + residu) pemilahan.
 */
#[Fillable(['name', 'location', 'capacity_kg', 'active'])]
class CollectionPoint extends Model
{
    /** TPS dianggap penuh bila utilisasi ≥ ambang ini (%). */
    public const FULL_THRESHOLD = 90.0;

    protected function casts(): array
    {
        return ['capacity_kg' => 'float', 'active' => 'boolean'];
    }

    public function collections(): HasMany
    {
        return $this->hasMany(WasteCollection::class);
    }

    public function sortings(): HasMany
    {
        return $this->hasMany(Sorting::class);
    }

    /** Menambahkan kolom collected_kg & processed_kg lewat subquery (1 query untuk semua TPS). */
    public function scopeWithLoad(Builder $query): void
    {
        $query->select('collection_points.*')->addSelect([
            'collected_kg' => WasteCollection::selectRaw('COALESCE(SUM(weight_kg), 0)')
                ->whereColumn('collection_point_id', 'collection_points.id'),
            'processed_kg' => Sorting::selectRaw('COALESCE(SUM(sorted_kg + rejected_kg), 0)')
                ->whereColumn('collection_point_id', 'collection_points.id'),
        ]);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function currentLoadKg(): float
    {
        $collected = $this->collected_kg ?? $this->collections()->sum('weight_kg');
        $processed = $this->processed_kg ?? $this->sortings()->sum(DB::raw('sorted_kg + rejected_kg'));

        return max(0.0, round((float) $collected - (float) $processed, 2));
    }

    public function remainingKg(): float
    {
        return max(0.0, round($this->capacity_kg - $this->currentLoadKg(), 2));
    }

    public function utilizationRate(): float
    {
        return $this->capacity_kg > 0 ? round($this->currentLoadKg() / $this->capacity_kg * 100, 2) : 0.0;
    }

    public function isFull(): bool
    {
        return $this->utilizationRate() >= self::FULL_THRESHOLD;
    }
}
