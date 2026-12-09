<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Transaksi ekonomi sirkular.
 * Rumus TI: Economic Recovery (Rp) = Σ (berat × harga satuan) untuk transaksi JUAL.
 */
#[Fillable(['vendor_id', 'waste_category_id', 'user_id', 'type', 'weight_kg', 'unit_price', 'transacted_at'])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'weight_kg' => 'float',
            'unit_price' => 'float',
            'transacted_at' => 'datetime',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function totalAmount(): float
    {
        return round($this->weight_kg * $this->unit_price, 2);
    }
}
