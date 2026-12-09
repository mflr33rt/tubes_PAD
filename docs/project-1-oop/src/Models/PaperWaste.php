<?php
declare(strict_types=1);

class PaperWaste extends Waste
{
    public function getCategoryName(): string { return 'Kertas'; }
    public function isRecyclable(): bool { return true; }
    public function getTreatment(): string { return 'Dijual ke pengepul'; }
}
