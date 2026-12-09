<?php
declare(strict_types=1);

/** TPS: memantau kapasitas dan utilisasi. */
class CollectionPoint
{
    private float $capacityKg;
    private float $currentLoadKg = 0.0;

    public function __construct(private string $name, float $capacityKg)
    {
        $this->setCapacityKg($capacityKg);
    }

    public function getName(): string { return $this->name; }
    public function getCapacityKg(): float { return $this->capacityKg; }
    public function getCurrentLoadKg(): float { return $this->currentLoadKg; }
    public function getRemainingKg(): float { return $this->capacityKg - $this->currentLoadKg; }

    public function setCapacityKg(float $capacityKg): void
    {
        if ($capacityKg <= 0) {
            throw new InvalidArgumentException('Kapasitas TPS harus > 0 kg.');
        }
        $this->capacityKg = $capacityKg;
    }

    /** Tambah muatan; ditolak bila melebihi kapasitas. */
    public function addLoad(float $kg): void
    {
        if ($kg <= 0) {
            throw new InvalidArgumentException('Berat harus > 0 kg.');
        }
        if ($this->currentLoadKg + $kg > $this->capacityKg) {
            throw new OverflowException(sprintf(
                'Muatan %.2f kg melebihi sisa kapasitas TPS (%.2f kg).',
                $kg,
                $this->getRemainingKg()
            ));
        }
        $this->currentLoadKg += $kg;
    }

    /** Kurangi muatan saat sampah diangkut / sudah diproses. */
    public function removeLoad(float $kg): void
    {
        if ($kg <= 0 || $kg > $this->currentLoadKg) {
            throw new InvalidArgumentException('Pengurangan muatan tidak valid.');
        }
        $this->currentLoadKg -= $kg;
    }

    /** Utilization (%) = (currentLoadKg / capacityKg) x 100 */
    public function getUtilization(): float
    {
        return ($this->currentLoadKg / $this->capacityKg) * 100;
    }

    /** Alert aktif jika muatan memenuhi kapasitas. */
    public function isFull(): bool
    {
        return $this->currentLoadKg >= $this->capacityKg;
    }
}
