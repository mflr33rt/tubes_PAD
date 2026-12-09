<?php
declare(strict_types=1);

/** Membuat subtype Waste berdasarkan tipe yang diminta pengguna. */
final class WasteFactory
{
    public function create(string $type, float $weightKg): Waste
    {
        return match (strtolower(trim($type))) {
            'organic', 'organik' => new OrganicWaste($weightKg),
            'plastic', 'plastik' => new PlasticWaste($weightKg),
            'paper', 'kertas' => new PaperWaste($weightKg),
            'residue', 'residu' => new ResidueWaste($weightKg),
            default => throw new InvalidArgumentException("Tipe sampah tidak dikenal: {$type}"),
        };
    }
}
