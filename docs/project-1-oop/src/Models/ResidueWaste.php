<?php
declare(strict_types=1);

/** Residu: styrofoam, plastik berlapis, dll. Belum bisa didaur ulang. */
class ResidueWaste extends Waste
{
    public function getCategoryName(): string { return 'Residu'; }
    public function isRecyclable(): bool { return false; }
    public function getTreatment(): string { return 'Dimusnahkan di tungku pembakaran'; }
}
