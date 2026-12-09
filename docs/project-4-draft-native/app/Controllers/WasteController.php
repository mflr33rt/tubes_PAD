<?php
/**
 * File 18 — app/Controllers/WasteController.php
 * Thin Controller: dashboard, laporan, ekspor laporan, dan reset data simulasi.
 * Hanya mengatur alur — perhitungan ada di Model/Service, HTML ada di View.
 */

declare(strict_types=1);

class WasteController extends BaseController
{
    private ReportService $reportService;

    public function __construct(AuthService $auth, ?User $user, private DataStore $store)
    {
        parent::__construct($auth, $user);
        $this->reportService = new ReportService($store->points(), $store->sortings(), $store->transactions(), $store->vendors());
    }

    public function dashboard(): void
    {
        $this->requirePermission('dashboard.view');

        $sortings = array_map(fn(SortingProcess $s) => $s->toArray(), $this->store->sortings());

        $this->render('dashboard_view', [
            'pageTitle'         => 'Dashboard',
            'activeMenu'        => 'dashboard',
            'avgUtilization'    => $this->reportService->averageUtilization(),
            'overallRecovery'   => $this->reportService->overallRecoveryRate(),
            'economicRecovery'  => $this->reportService->totalEconomicRecovery(),
            'totalCollected'    => $this->reportService->totalCollectedKg($this->store->collections()),
            'points'            => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->store->points()),
            'fullPoints'        => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->reportService->fullPoints()),
            'residualAlerts'    => array_values(array_filter($sortings, fn(array $s) => $s['residualAlert'])),
            'residualThreshold' => SortingProcess::RESIDUAL_ALERT_THRESHOLD,
            'sourceTotals'      => array_map(fn(Source $s) => [
                'source'  => $s->toArray(),
                'totalKg' => $s->getTotalWaste($this->store->collections()),
            ], $this->store->sources()),
            'recentLogs'        => array_slice($this->store->collectionLogs(), 0, 5),
        ]);
    }

    public function reports(): void
    {
        $this->requirePermission('report.view');

        $reports = $this->periodicReports();
        $previewType = $_GET['preview'] ?? ReportFactory::UTILIZATION;
        $preview = $reports[$previewType] ?? reset($reports);

        $this->render('report_view', [
            'pageTitle'  => 'Laporan',
            'activeMenu' => 'report',
            'reports'    => array_map(fn(Report $r) => $r->toArray(), $reports),
            'formats'    => Report::SUPPORTED_FORMATS,
            'preview'    => ['type' => $preview->getType(), 'title' => $preview->getTitle(), 'html' => $preview->export('html')],
        ]);
    }

    /** Mengunduh laporan dalam format json / csv / html. */
    public function export(): void
    {
        $this->requirePermission('report.view');

        $reports = $this->periodicReports();
        $report = $reports[$_GET['type'] ?? ''] ?? null;
        $format = strtolower((string) ($_GET['format'] ?? 'csv'));
        if ($report === null || !in_array($format, Report::SUPPORTED_FORMATS, true)) {
            http_response_code(400);
            throw new InvalidArgumentException('Jenis atau format laporan tidak valid.');
        }

        $mime = ['json' => 'application/json', 'csv' => 'text/csv', 'html' => 'text/html'][$format];
        header("Content-Type: $mime; charset=utf-8");
        header('Content-Disposition: attachment; filename="' . $report->getId() . '.' . $format . '"');
        echo $this->reportService->exportReport($report, $format);
    }

    public function reset(): void
    {
        $this->requirePost();
        $this->requirePermission('data.reset');
        $this->store->reset();
        $this->flash(true, 'Data simulasi dikembalikan ke kondisi awal.');
        $this->redirect('dashboard');
    }

    /** @return array<string, Report> diindeks per jenis laporan */
    private function periodicReports(): array
    {
        $period  = (new DateTimeImmutable())->format('F Y');
        $reports = $this->reportService->generatePeriodicReports($period, $this->user->getName());
        $byType = [];
        foreach ($reports as $r) {
            $byType[$r->getType()] = $r;
        }
        return $byType;
    }
}
