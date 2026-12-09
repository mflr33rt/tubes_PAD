<?php
declare(strict_types=1);

/** Menyimpan seluruh data operasional dan menghitung indikator Teknik Industri. */
class WasteManagementService
{
    /** @var Waste[] */ private array $wastes = [];
    /** @var CollectionProcess[] */ private array $collections = [];
    /** @var SortingProcess[]    */ private array $sortings = [];
    /** @var Transaction[]       */ private array $transactions = [];
    /** @var array<string, Source> */ private array $sources = [];

    public function addWaste(Waste $waste): void
    {
        $this->wastes[] = $waste;
    }

    /** @return Waste[] */
    public function getWastes(): array
    {
        return $this->wastes;
    }

    public function addSource(Source $source): void
    {
        $this->sources[$source->getId()] = $source;
    }

    public function getSource(string $id): ?Source { return $this->sources[$id] ?? null; }
    public function getSources(): array { return $this->sources; }

    /** Polimorfisme: semua OperationalProcess dieksekusi lewat execute(). */
    public function run(OperationalProcess $process): string
    {
        $result = $process->execute();
        if ($process instanceof CollectionProcess) {
            $this->collections[] = $process;
        } elseif ($process instanceof SortingProcess) {
            $this->sortings[] = $process;
        }
        return $result;
    }

    public function addTransaction(Transaction $t): void { $this->transactions[] = $t; }

    public function getCollections(): array { return $this->collections; }
    public function getSortings(): array { return $this->sortings; }
    public function getTransactions(): array { return $this->transactions; }

    public function getTotalCollectedKg(): float
    {
        return array_sum(array_map(fn(CollectionProcess $c) => $c->getWeightKg(), $this->collections));
    }

    public function getTotalRecoveredKg(): float
    {
        return array_sum(array_map(fn(SortingProcess $s) => $s->getWeightKg(), $this->sortings));
    }

    public function getTotalRejectedKg(): float
    {
        return array_sum(array_map(fn(SortingProcess $s) => $s->getRejectedKg(), $this->sortings));
    }

    /** Recovery Rate agregat = recovered / (recovered + rejected) x 100 */
    public function getOverallRecoveryRate(): float
    {
        $total = $this->getTotalRecoveredKg() + $this->getTotalRejectedKg();
        return $total > 0 ? ($this->getTotalRecoveredKg() / $total) * 100 : 0.0;
    }

    /**
     * Waste Diversion Rate (%) = sampah yang dialihkan dari pembakaran / total timbulan x 100.
     * Asumsi: sampah yang lolos pilah (recovered) = sampah yang dialihkan.
     */
    public function getWasteDiversionRate(): float
    {
        $collected = $this->getTotalCollectedKg();
        return $collected > 0 ? ($this->getTotalRecoveredKg() / $collected) * 100 : 0.0;
    }

    public function getTotalRevenue(): float
    {
        return array_sum(array_map(fn(Transaction $t) => $t->getTotalRevenue(), $this->transactions));
    }
}
