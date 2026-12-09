<?php
declare(strict_types=1);

class PlasticWaste extends Waste
{
    public function getCategoryName(): string { return 'Plastik'; }
    public function isRecyclable(): bool { return true; }
    public function getTreatment(): string { return 'Dijual ke pengepul'; }
}
