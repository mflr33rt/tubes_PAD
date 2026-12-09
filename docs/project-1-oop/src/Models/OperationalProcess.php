<?php
declare(strict_types=1);

/**
 * Induk abstrak proses operasional (pengumpulan & pemilahan).
 * POLIMORFISME: execute() dipanggil seragam, perilakunya beda per subclass.
 */
abstract class OperationalProcess implements Reportable
{
    protected float $weightKg;
    protected DateTimeImmutable $date;

    public function __construct(protected string $id, float $weightKg, ?DateTimeImmutable $date = null)
    {
        $this->setWeightKg($weightKg);
        $this->date = $date ?? new DateTimeImmutable();
    }

    public function getId(): string { return $this->id; }
    public function getWeightKg(): float { return $this->weightKg; }
    public function getDate(): DateTimeImmutable { return $this->date; }

    public function setWeightKg(float $weightKg): void
    {
        if ($weightKg <= 0) {
            throw new InvalidArgumentException('Berat harus > 0 kg.');
        }
        $this->weightKg = $weightKg;
    }

    /** Jalankan proses dan kembalikan pesan hasil. */
    abstract public function execute(): string;
}
