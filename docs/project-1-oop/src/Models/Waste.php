<?php
declare(strict_types=1);

/**
 * Kelas induk abstrak hierarki kategori sampah.
 * PEWARISAN : atribut & method umum ada di sini.
 * POLIMORFISME: isRecyclable() & getTreatment() dijawab beda oleh tiap subclass.
 */
abstract class Waste implements Reportable
{
    private float $weightKg; // ENKAPSULASI

    public function __construct(float $weightKg)
    {
        $this->setWeightKg($weightKg);
    }

    public function getWeightKg(): float
    {
        return $this->weightKg;
    }

    public function setWeightKg(float $weightKg): void
    {
        if ($weightKg <= 0) {
            throw new InvalidArgumentException('Berat sampah harus > 0 kg.');
        }
        $this->weightKg = $weightKg;
    }

    abstract public function getCategoryName(): string;
    abstract public function isRecyclable(): bool;
    abstract public function getTreatment(): string;

    public function getSummary(): string
    {
        return sprintf(
            '%-8s | %8.2f kg | Daur ulang: %-5s | %s',
            $this->getCategoryName(),
            $this->weightKg,
            $this->isRecyclable() ? 'Ya' : 'Tidak',
            $this->getTreatment()
        );
    }
}
