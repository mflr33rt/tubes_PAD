<?php
declare(strict_types=1);

/**
 * File 12: app/Services/ReportService.php
 * Service Layer untuk menyusun rekapitulasi laporan berkala dengan memanggil ReportFactory.
 */

class ReportService
{
    /**
     * @param CollectionPoint[] $collectionPoints
     * @param SortingProcess[] $sortingProcesses
     * @param Transaction[] $transactions
     * @param Vendor[] $vendors
     */
    public function __construct(
        private array $collectionPoints = [],
        private array $sortingProcesses = [],
        private array $transactions = [],
        private array $vendors = []
    ) {
    }

    public function averageUtilization(): float
    {
        return $this->utilizationData($this->collectionPoints)['summary']['avg_utilization_rate'];
    }

    public function overallRecoveryRate(): float
    {
        return $this->recoveryData($this->sortingProcesses)['summary']['overall_recovery_rate'];
    }

    public function vendorName(int $vendorId): string
    {
        foreach ($this->vendors as $vendor) {
            if ($vendor instanceof Vendor && $vendor->getId() === $vendorId) {
                return $vendor->getName();
            }
        }

        return "Vendor #$vendorId";
    }

    public function totalEconomicRecovery(): float
    {
        return $this->circularEconomyData($this->transactions)['summary']['total_economic_recovery'];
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
        return ReportFactory::createReport(
            ReportFactory::UTILIZATION,
            $this->utilizationData($collectionPoints),
            $period,
            $generatedBy
        );
    }

    /**
     * Menyusun laporan pemilahan & Recovery Rate.
     */
    public function generateRecoveryReport(array $sortingProcesses, string $period, string $generatedBy = 'M. Rafi Badrani (Manager)'): Report
    {
        return ReportFactory::createReport(
            ReportFactory::RECOVERY,
            $this->recoveryData($sortingProcesses),
            $period,
            $generatedBy
        );
    }

    /**
     * Menyusun laporan ekonomi sirkular & transaksi vendor.
     */
    public function generateCircularEconomyReport(array $transactions, string $period, string $generatedBy = 'Lano Garciana (Auditor)'): Report
    {
        return ReportFactory::createReport(
            ReportFactory::TRANSACTION,
            $this->circularEconomyData($transactions),
            $period,
            $generatedBy
        );
    }

    /**
     * Mengekspor objek Report ke format dokumen yang diminta.
     */
    public function exportReport(Report $report, string $format = 'json'): string
    {
        return $report->export($format);
    }

    private function utilizationData(array $collectionPoints): array
    {
        $items = [];
        $totalCapacity = 0.0;
        $totalLoad = 0.0;

        foreach ($collectionPoints as $point) {
            if ($point instanceof CollectionPoint) {
                $items[] = $point->toArray();
                $totalCapacity += $point->getCapacityKg();
                $totalLoad += $point->getCurrentLoadKg();
            }
        }

        return [
            'summary' => [
                'total_tps' => count($items),
                'total_capacity_kg' => $totalCapacity,
                'total_load_kg' => $totalLoad,
                'avg_utilization_rate' => $totalCapacity > 0 ? round(($totalLoad / $totalCapacity) * 100, 2) : 0.0,
            ],
            'details' => $items,
        ];
    }

    private function recoveryData(array $sortingProcesses): array
    {
        $items = [];
        $totalSorted = 0.0;
        $totalRejected = 0.0;
        $alertsCount = 0;

        foreach ($sortingProcesses as $process) {
            if ($process instanceof SortingProcess) {
                $items[] = $process->toArray();
                $totalSorted += $process->getWeightKg();
                $totalRejected += $process->getRejectedKg();
                if ($process->isResidualAlert()) {
                    $alertsCount++;
                }
            }
        }

        $totalInput = $totalSorted + $totalRejected;
        return [
            'summary' => [
                'total_batches' => count($items),
                'total_sorted_kg' => $totalSorted,
                'total_rejected_kg' => $totalRejected,
                'overall_recovery_rate' => $totalInput > 0 ? round(($totalSorted / $totalInput) * 100, 2) : 0.0,
                'residual_alerts_count' => $alertsCount,
            ],
            'details' => $items,
        ];
    }

    private function circularEconomyData(array $transactions): array
    {
        $items = [];
        $totalRevenue = 0.0;
        $totalWeight = 0.0;

        foreach ($transactions as $transaction) {
            if ($transaction instanceof Transaction && $transaction->validate()) {
                $items[] = $transaction->toArray();
                $totalRevenue += $transaction->getTotalAmount();
                $totalWeight += $transaction->getWeightKg();
            }
        }

        return [
            'summary' => [
                'total_transactions' => count($items),
                'total_recycled_sold_kg' => $totalWeight,
                'total_economic_recovery' => $totalRevenue,
            ],
            'details' => $items,
        ];
    }
}
