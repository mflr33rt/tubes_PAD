<?php
declare(strict_types=1);

class OrganicWaste extends Waste
{
    public function getCategoryName(): string { return 'Organik'; }
    public function isRecyclable(): bool { return true; }
    public function getTreatment(): string { return 'Dikomposkan / diolah maggot BSF'; }
}
