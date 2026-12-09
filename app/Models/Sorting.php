<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Hasil pemilahan di TPS.
 * Rumus TI: Recovery Rate (%) = terpilah ÷ (terpilah + residu) × 100
 * Residual Waste Alert bila residu > 30% dari total input.
 */
#[Fillable(['collection_point_id', 'waste_category_id', 'user_id', 'sorted_kg', 'rejected_kg', 'sorted_at'])]
class Sorting extends Model
{
    public const RESIDUAL_ALERT_THRESHOLD = 30.0;

    protected function casts(): array
    {
        return ['sorted_kg' => 'float', 'rejected_kg' => 'float', 'sorted_at' => 'datetime'];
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

    public function totalInputKg(): float
    {
        return round($this->sorted_kg + $this->rejected_kg, 2);
    }

    public function recoveryRate(): float
    {
        return $this->totalInputKg() > 0 ? round($this->sorted_kg / $this->totalInputKg() * 100, 2) : 0.0;
    }

    public function residualRate(): float
    {
        return $this->totalInputKg() > 0 ? round($this->rejected_kg / $this->totalInputKg() * 100, 2) : 0.0;
    }

    public function isResidualAlert(): bool
    {
        return $this->residualRate() > self::RESIDUAL_ALERT_THRESHOLD;
    }
}
