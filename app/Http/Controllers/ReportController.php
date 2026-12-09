<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Services\WasteMetrics;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Laporan periodik (harian, mingguan, bulanan, kustom) + ekspor CSV. */
class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        [$period, $from, $to] = $this->range($request);
        $metrics = new WasteMetrics($from, $to);

        return view('reports.index', compact('period', 'from', 'to', 'metrics') + [
            'categories' => $metrics->byCategory(),
            'sources' => $metrics->bySource(),
        ]);
    }

    public function export(ReportFilterRequest $request): StreamedResponse
    {
        [$period, $from, $to] = $this->range($request);
        $metrics = new WasteMetrics($from, $to);
        $filename = sprintf('laporan-campus-waste_%s_%s.csv', $from->format('Ymd'), $to->format('Ymd'));

        return response()->streamDownload(function () use ($metrics, $from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['Laporan Campus Waste', $from->format('d/m/Y').' - '.$to->format('d/m/Y')], ';');
            fputcsv($out, [], ';');
            foreach ([
                ['Total terkumpul (kg)', $metrics->totalCollectedKg()],
                ['Recovery Rate (%)', $metrics->recoveryRate()],
                ['Waste Diversion Rate (%)', $metrics->wasteDiversionRate()],
                ['Economic Recovery (Rp)', $metrics->economicRecovery()],
            ] as $row) {
                fputcsv($out, $row, ';');
            }
            fputcsv($out, [], ';');
            fputcsv($out, ['Kategori', 'Terkumpul (kg)', 'Terpilah (kg)', 'Residu (kg)', 'Recovery Rate (%)', 'Terjual (kg)', 'Nilai jual (Rp)'], ';');
            foreach ($metrics->byCategory() as $row) {
                fputcsv($out, [
                    $row['category']->name, $row['collected_kg'], $row['sorted_kg'], $row['rejected_kg'],
                    $row['recovery_rate'] ?? '-', $row['sold_kg'], $row['sold_amount'],
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: string, 1: Carbon, 2: Carbon} */
    private function range(ReportFilterRequest $request): array
    {
        $period = $request->validated('period') ?? 'bulanan';
        $today = Carbon::today();

        return match ($period) {
            'harian' => [$period, $today, $today],
            'mingguan' => [$period, $today->copy()->subDays(6), $today],
            'kustom' => [$period, Carbon::parse($request->validated('from')), Carbon::parse($request->validated('to') ?? $today)],
            default => ['bulanan', $today->copy()->subDays(29), $today],
        };
    }
}
