<?php
declare(strict_types=1);

/**
 * File 12: app/Services/ReportService.php
 * Service Layer untuk menyusun rekapitulasi laporan berkala dengan memanggil ReportFactory.
 */

class ReportService
{
    public function __construct(
        private array $collectionPoints = [],
        private array $sortingProcesses = [],
        private array $transactions = [],
        private array $vendors = []
    ) {
    }

    public function averageUtilization(): float
    {
        if ($this->collectionPoints === []) {
            return 0.0;
        }

        $total = array_sum(array_map(
            static fn(CollectionPoint $point): float => $point->getUtilizationRate(),
            $this->collectionPoints
        ));

        return round($total / count($this->collectionPoints), 2);
    }

    public function overallRecoveryRate(): float
    {
        $totalInput = 0.0;
        $totalRecovered = 0.0;
        foreach ($this->sortingProcesses as $sorting) {
            $totalInput += $sorting->getTotalInputKg();
            $totalRecovered += $sorting->getWeightKg();
        }

        return $totalInput > 0 ? round(($totalRecovered / $totalInput) * 100, 2) : 0.0;
    }

    public function totalEconomicRecovery(): float
    {
        return array_sum(array_map(
            static fn(Transaction $transaction): float => $transaction->validate()
                ? $transaction->getTotalAmount()
                : 0.0,
            $this->transactions
        ));
    }

    /** Total sampah yang berhasil dikumpulkan (kg). */
    public function totalCollectedKg(array $collections): float
    {
        return round(array_sum(array_map(
            static fn(CollectionProcess $c): float => $c->getWeightKg(),
            $collections
        )), 2);
    }

    /** TPS dengan utilisasi ≥ ambang penuh. @return CollectionPoint[] */
    public function fullPoints(): array
    {
        return array_values(array_filter(
            $this->collectionPoints,
            static fn(CollectionPoint $p): bool => $p->isFull()
        ));
    }

    public function vendorName(int $vendorId): string
    {
        foreach ($this->vendors as $vendor) {
            if ($vendor->getId() === $vendorId) {
                return $vendor->getName();
            }
        }

        return 'Vendor tidak ditemukan';
    }

    /** @return Report[] */
    public function generatePeriodicReports(string $period, string $generatedBy): array
    {
        return [
            $this->generateUtilizationReport($this->collectionPoints, $period, $generatedBy),
            $this->generateRecoveryReport($this->sortingProcesses, $period, $generatedBy),
            $this->generateCircularEconomyReport($this->transactions, $period, $generatedBy),
        ];
    }

    /**
     * Menyusun laporan utilisasi TPS.
     */
    public function generateUtilizationReport(array $collectionPoints, string $period, string $generatedBy = 'Indra Wahyu N. (Admin)'): Report
    {
        $items = [];
        $totalCapacity = 0.0;
        $totalLoad     = 0.0;

        foreach ($collectionPoints as $cp) {
            if ($cp instanceof CollectionPoint) {
                $items[]        = $cp->toArray();
                $totalCapacity += $cp->getCapacityKg();
                $totalLoad     += $cp->getCurrentLoadKg();
            }
        }

        $avgUtilization = $totalCapacity > 0 ? round(($totalLoad / $totalCapacity) * 100, 2) : 0.0;

        $data = [
            'summary' => [
                'total_tps'            => count($items),
                'total_capacity_kg'    => $totalCapacity,
                'total_load_kg'        => $totalLoad,
                'avg_utilization_rate' => $avgUtilization,
            ],
            'details' => $items,
            'rows' => $items,
        ];

        return ReportFactory::createReport(ReportFactory::UTILIZATION, $data, $period, $generatedBy);
    }

    /**
     * Menyusun laporan pemilahan & Recovery Rate.
     */
    public function generateRecoveryReport(array $sortingProcesses, string $period, string $generatedBy = 'M. Rafi Badrani (Manager)'): Report
    {
        $items         = [];
        $totalSorted   = 0.0;
        $totalRejected = 0.0;
        $alertsCount   = 0;

        foreach ($sortingProcesses as $sp) {
            if ($sp instanceof SortingProcess) {
                $items[]        = $sp->toArray();
                $totalSorted   += $sp->getWeightKg();
                $totalRejected += $sp->getRejectedKg();
                if ($sp->isResidualAlert()) {
                    $alertsCount++;
                }
            }
        }

        $totalInput      = $totalSorted + $totalRejected;
        $overallRecovery = $totalInput > 0 ? round(($totalSorted / $totalInput) * 100, 2) : 0.0;

        $data = [
            'summary' => [
                'total_batches'         => count($items),
                'total_sorted_kg'       => $totalSorted,
                'total_rejected_kg'     => $totalRejected,
                'overall_recovery_rate' => $overallRecovery,
                'residual_alerts_count' => $alertsCount,
            ],
            'details' => $items,
            'rows' => $items,
        ];

        return ReportFactory::createReport(ReportFactory::RECOVERY, $data, $period, $generatedBy);
    }

    /**
     * Menyusun laporan ekonomi sirkular & transaksi vendor.
     */
    public function generateCircularEconomyReport(array $transactions, string $period, string $generatedBy = 'Lano Garciana (Auditor)'): Report
    {
        $items        = [];
        $totalRevenue = 0.0;
        $totalWeight  = 0.0;

        foreach ($transactions as $trx) {
            if ($trx instanceof Transaction) {
                $items[]       = $trx->toArray();
                if ($trx->validate()) {
                    $totalRevenue += $trx->getTotalAmount();
                    $totalWeight  += $trx->getWeightKg();
                }
            }
        }

        $data = [
            'summary' => [
                'total_transactions'      => count($items),
                'total_recycled_sold_kg'  => $totalWeight,
                'total_economic_recovery' => $totalRevenue,
            ],
            'details' => $items,
            'rows' => $items,
        ];

        return ReportFactory::createReport(ReportFactory::TRANSACTION, $data, $period, $generatedBy);
    }

    /**
     * Mengekspor objek Report ke format dokumen yang diminta.
     */
    public function exportReport(Report $report, string $format = 'html'): string
    {
        return $report->export($format);
    }
}
