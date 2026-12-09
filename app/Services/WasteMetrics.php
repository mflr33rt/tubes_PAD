<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\CollectionPoint;
use App\Models\Sorting;
use App\Models\Source;
use App\Models\Transaction;
use App\Models\WasteCategory;
use App\Models\WasteCollection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan indikator Teknik Industri langsung dari database.
 *
 *  - Utilisasi TPS (%)        = muatan saat ini ÷ kapasitas × 100
 *  - Recovery Rate (%)        = Σ terpilah ÷ Σ (terpilah + residu) × 100
 *  - Waste Diversion Rate (%) = Σ berat kategori non-residu ÷ Σ berat terkumpul × 100
 *  - Economic Recovery (Rp)   = Σ (berat × harga satuan) transaksi JUAL
 *
 * Periode (from/to) berlaku untuk data transaksional; utilisasi TPS selalu kondisi saat ini.
 */
class WasteMetrics
{
    public function __construct(
        private ?CarbonInterface $from = null,
        private ?CarbonInterface $to = null,
    ) {}

    private function period(Builder $query, string $column): Builder
    {
        return $query
            ->when($this->from, fn (Builder $q) => $q->where($column, '>=', $this->from->copy()->startOfDay()))
            ->when($this->to, fn (Builder $q) => $q->where($column, '<=', $this->to->copy()->endOfDay()));
    }

    private function collections(): Builder
    {
        return $this->period(WasteCollection::query(), 'collected_at');
    }

    private function sortings(): Builder
    {
        return $this->period(Sorting::query(), 'sorted_at');
    }

    private function sales(): Builder
    {
        return $this->period(Transaction::query(), 'transacted_at')->where('type', TransactionType::Jual->value);
    }

    public function totalCollectedKg(): float
    {
        return round((float) $this->collections()->sum('weight_kg'), 2);
    }

    public function totalSortedKg(): float
    {
        return round((float) $this->sortings()->sum('sorted_kg'), 2);
    }

    public function totalRejectedKg(): float
    {
        return round((float) $this->sortings()->sum('rejected_kg'), 2);
    }

    public function recoveryRate(): float
    {
        $input = $this->totalSortedKg() + $this->totalRejectedKg();

        return $input > 0 ? round($this->totalSortedKg() / $input * 100, 2) : 0.0;
    }

    public function wasteDiversionRate(): float
    {
        $total = $this->totalCollectedKg();
        if ($total <= 0) {
            return 0.0;
        }
        $nonResidue = (float) $this->collections()
            ->whereHas('category', fn (Builder $q) => $q->where('is_residue', false))
            ->sum('weight_kg');

        return round($nonResidue / $total * 100, 2);
    }

    public function economicRecovery(): float
    {
        return round((float) $this->sales()->sum(DB::raw('weight_kg * unit_price')), 2);
    }

    /** @return Collection<int, CollectionPoint> */
    public function points(): Collection
    {
        return CollectionPoint::withLoad()->orderBy('name')->get();
    }

    public function averageUtilization(): float
    {
        $active = $this->points()->where('active', true);

        return $active->isEmpty() ? 0.0 : round($active->avg(fn (CollectionPoint $p) => $p->utilizationRate()), 2);
    }

    /** @return Collection<int, CollectionPoint> */
    public function fullPoints(): Collection
    {
        return $this->points()->filter(fn (CollectionPoint $p) => $p->active && $p->isFull())->values();
    }

    /** @return Collection<int, Sorting> */
    public function residualAlerts(int $limit = 5): Collection
    {
        return $this->sortings()
            ->with(['collectionPoint', 'category'])
            ->whereRaw('rejected_kg > (sorted_kg + rejected_kg) * ?', [Sorting::RESIDUAL_ALERT_THRESHOLD / 100])
            ->latest('sorted_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Rekap per kategori: terkumpul, terpilah, residu, recovery rate, terjual & nilai jual.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function byCategory(): Collection
    {
        $collected = $this->collections()->groupBy('waste_category_id')
            ->selectRaw('waste_category_id, SUM(weight_kg) AS kg')->pluck('kg', 'waste_category_id');
        $sorted = $this->sortings()->groupBy('waste_category_id')
            ->selectRaw('waste_category_id, SUM(sorted_kg) AS sorted, SUM(rejected_kg) AS rejected')
            ->get()->keyBy('waste_category_id');
        $sold = $this->sales()->groupBy('waste_category_id')
            ->selectRaw('waste_category_id, SUM(weight_kg) AS kg, SUM(weight_kg * unit_price) AS amount')
            ->get()->keyBy('waste_category_id');

        return WasteCategory::orderBy('name')->get()->map(function (WasteCategory $c) use ($collected, $sorted, $sold) {
            $s = (float) ($sorted[$c->id]->sorted ?? 0);
            $r = (float) ($sorted[$c->id]->rejected ?? 0);

            return [
                'category' => $c,
                'collected_kg' => round((float) ($collected[$c->id] ?? 0), 2),
                'sorted_kg' => round($s, 2),
                'rejected_kg' => round($r, 2),
                'recovery_rate' => $s + $r > 0 ? round($s / ($s + $r) * 100, 2) : null,
                'sold_kg' => round((float) ($sold[$c->id]->kg ?? 0), 2),
                'sold_amount' => round((float) ($sold[$c->id]->amount ?? 0), 2),
            ];
        });
    }

    /** @return Collection<int, Source> sumber beserta collected_kg pada periode */
    public function bySource(): Collection
    {
        return Source::query()
            ->withSum(['collections as collected_kg' => fn (Builder $q) => $this->period($q, 'collected_at')], 'weight_kg')
            ->orderByDesc('collected_kg')
            ->get();
    }
}
