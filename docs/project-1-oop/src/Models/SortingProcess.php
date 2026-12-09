<?php
declare(strict_types=1);

/**
 * Pemilahan di TPS.
 *   weightKg   = berat yang berhasil dipilah / dapat didaur ulang
 *   rejectedKg = berat residu yang ditolak (tidak bisa didaur ulang)
 */
class SortingProcess extends OperationalProcess
{
    private float $rejectedKg;

    public function __construct(
        string $id,
        private CollectionPoint $tps,
        float $weightKg,
        float $rejectedKg,
        ?DateTimeImmutable $date = null
    ) {
        parent::__construct($id, $weightKg, $date);
        $this->setRejectedKg($rejectedKg);
    }

    public function getRejectedKg(): float { return $this->rejectedKg; }

    public function setRejectedKg(float $rejectedKg): void
    {
        if ($rejectedKg < 0) {
            throw new InvalidArgumentException('Berat reject tidak boleh negatif.');
        }
        $this->rejectedKg = $rejectedKg;
    }

    public function getTotalProcessedKg(): float
    {
        return $this->weightKg + $this->rejectedKg;
    }

    /** Recovery Rate (%) = (weightKg / (weightKg + rejectedKg)) x 100 */
    public function getRecoveryRate(): float
    {
        return ($this->weightKg / $this->getTotalProcessedKg()) * 100;
    }

    public function execute(): string
    {
        // Sampah yang diproses keluar dari muatan TPS
        $this->tps->removeLoad($this->getTotalProcessedKg());

        return sprintf(
            '[SORT %s] Lolos pilah %.2f kg, reject %.2f kg | Recovery Rate %.2f%% | Sisa muatan %s: %.2f kg',
            $this->id,
            $this->weightKg,
            $this->rejectedKg,
            $this->getRecoveryRate(),
            $this->tps->getName(),
            $this->tps->getCurrentLoadKg()
        );
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s | %s | recovered %8.2f kg | rejected %8.2f kg | RR %6.2f%%',
            $this->id,
            $this->date->format('Y-m-d'),
            $this->weightKg,
            $this->rejectedKg,
            $this->getRecoveryRate()
        );
    }
}
