<?php
/**
 * File 13 — app/Services/ReportFactory.php
 * POLA DESAIN: FACTORY PATTERN
 *
 * Alasan: sistem membutuhkan banyak variasi laporan (utilisasi TPS, recovery rate,
 * transaksi vendor, ringkasan). Semua pembuatan objek Report dipusatkan di sini
 * sehingga penambahan jenis laporan baru cukup menambah satu entri pada REGISTRY
 * tanpa menyentuh Controller maupun View.
 */

declare(strict_types=1);

class ReportFactory
{
    public const UTILIZATION  = 'utilization';
    public const RECOVERY     = 'recovery';
    public const TRANSACTION  = 'transaction';
    public const SUMMARY      = 'summary';

    /** Peta jenis laporan → judul. */
    private const REGISTRY = [
        self::UTILIZATION => 'Laporan Utilisasi TPS',
        self::RECOVERY    => 'Laporan Pemilahan & Recovery Rate',
        self::TRANSACTION => 'Laporan Transaksi Circular Economy',
        self::SUMMARY     => 'Ringkasan Operasional Pengelolaan Sampah',
    ];

    private static int $counter = 0;

    public static function createReport(string $type, array $data, string $period, string $generatedBy = 'System'): Report
    {
        if (!isset(self::REGISTRY[$type])) {
            throw new InvalidArgumentException("Jenis laporan '$type' tidak dikenal.");
        }

        self::$counter++;
        $id = sprintf('RPT-%s-%03d', strtoupper(substr($type, 0, 3)), self::$counter);

        $report = new Report($id, $type, self::REGISTRY[$type], $generatedBy, $period, $data);
        if (!$report->validate()) {
            throw new RuntimeException("Laporan '$type' tidak valid.");
        }
        return $report;
    }

    /** @return string[] */
    public static function availableTypes(): array
    {
        return array_keys(self::REGISTRY);
    }
}
