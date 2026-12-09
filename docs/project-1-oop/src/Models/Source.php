<?php
declare(strict_types=1);

/** Unit sumber sampah (Fakultas, Asrama, Kantin, Perpustakaan). */
class Source
{
    private float $totalGeneratedKg = 0.0;

    public function __construct(
        private string $id,
        private string $name,
        private SourceType $type
    ) {}

    public function getId(): string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getType(): SourceType { return $this->type; }
    public function getTotalGeneratedKg(): float { return $this->totalGeneratedKg; }

    public function addGenerated(float $kg): void
    {
        $this->totalGeneratedKg += $kg;
    }
}
