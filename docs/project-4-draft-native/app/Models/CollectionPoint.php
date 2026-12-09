<?php
/**
 * File 5 — app/Models/CollectionPoint.php
 * TPS (Tempat Penampungan Sementara).
 * Rumus TI: Utilization Rate (%) = (currentLoadKg / capacityKg) × 100
 */

declare(strict_types=1);

class CollectionPoint extends BaseModel
{
    private int $id_collection_point;
    private string $name;
    private string $location;
    private float $capacityKg;
    private float $currentLoadKg;
    private bool $isActive;

    public function __construct(
        int $id_collection_point,
        string $name,
        string $location,
        float $capacityKg,
        float $currentLoadKg = 0.0,
        bool $isActive = true
    ) {
        $this->id_collection_point = $id_collection_point;
        $this->name                = $name;
        $this->location            = $location;
        $this->capacityKg          = $capacityKg;
        $this->currentLoadKg       = $currentLoadKg;
        $this->isActive            = $isActive;
    }

    public function getId(): int               { return $this->id_collection_point; }
    public function getName(): string          { return $this->name; }
    public function getLocation(): string      { return $this->location; }
    public function getCapacityKg(): float     { return $this->capacityKg; }
    public function getCurrentLoadKg(): float  { return $this->currentLoadKg; }
    public function isActive(): bool           { return $this->isActive; }

    public function setActive(bool $active): void { $this->isActive = $active; }

    /** Menambah muatan TPS; mengembalikan false bila melebihi kapasitas. */
    public function addLoad(float $kg): bool
    {
        if ($kg <= 0 || !$this->isActive || ($this->currentLoadKg + $kg) > $this->capacityKg) {
            return false;
        }
        $this->currentLoadKg += $kg;
        return true;
    }

    /** Mengurangi muatan (mis. setelah dipilah / dijual). */
    public function removeLoad(float $kg): void
    {
        $this->currentLoadKg = max(0.0, $this->currentLoadKg - $kg);
    }

    public function getUtilizationRate(): float
    {
        return $this->percent($this->currentLoadKg, $this->capacityKg);
    }

    /** TPS dianggap penuh bila utilisasi ≥ ambang (default 90%). */
    public function isFull(float $thresholdPercent = 90.0): bool
    {
        return $this->getUtilizationRate() >= $thresholdPercent;
    }

    public function validate(): bool
    {
        return $this->capacityKg > 0
            && $this->currentLoadKg >= 0
            && $this->currentLoadKg <= $this->capacityKg;
    }

    public function toArray(): array
    {
        return [
            'id_collection_point' => $this->id_collection_point,
            'name'                => $this->name,
            'location'            => $this->location,
            'capacityKg'          => $this->capacityKg,
            'currentLoadKg'       => $this->currentLoadKg,
            'remainingKg'         => max(0.0, $this->capacityKg - $this->currentLoadKg),
            'utilizationRate'     => $this->getUtilizationRate(),
            'isFull'              => $this->isFull(),
            'isActive'            => $this->isActive,
        ];
    }
}
