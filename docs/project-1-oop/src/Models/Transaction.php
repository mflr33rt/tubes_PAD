<?php
declare(strict_types=1);

/** Transaksi penjualan material daur ulang ke Vendor. */
class Transaction implements Reportable
{
    private float $weightKg;
    private float $unitPrice;
    private DateTimeImmutable $date;

    public function __construct(
        private string $id,
        private Vendor $vendor,
        private string $material,
        float $weightKg,
        float $unitPrice,
        ?DateTimeImmutable $date = null
    ) {
        $this->setWeightKg($weightKg);
        $this->setUnitPrice($unitPrice);
        $this->date = $date ?? new DateTimeImmutable();
    }

    public function getId(): string { return $this->id; }
    public function getDate(): DateTimeImmutable { return $this->date; }
    public function getVendor(): Vendor { return $this->vendor; }
    public function getMaterial(): string { return $this->material; }
    public function getWeightKg(): float { return $this->weightKg; }
    public function getUnitPrice(): float { return $this->unitPrice; }

    public function setWeightKg(float $weightKg): void
    {
        if ($weightKg <= 0) {
            throw new InvalidArgumentException('Berat transaksi harus > 0 kg.');
        }
        $this->weightKg = $weightKg;
    }

    public function setUnitPrice(float $unitPrice): void
    {
        if ($unitPrice < 0) {
            throw new InvalidArgumentException('Harga satuan tidak boleh negatif.');
        }
        $this->unitPrice = $unitPrice;
    }

    /** Total Revenue (Rp) = weightKg x unitPrice */
    public function getTotalRevenue(): float
    {
        return $this->weightKg * $this->unitPrice;
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s | %s | %-22s | %-10s | %8.2f kg x Rp%s = Rp%s',
            $this->id,
            $this->date->format('Y-m-d'),
            $this->vendor->getName(),
            $this->material,
            $this->weightKg,
            number_format($this->unitPrice, 0, ',', '.'),
            number_format($this->getTotalRevenue(), 0, ',', '.')
        );
    }
}
