<?php
/**
 * File 15 — app/Controllers/WasteController.php
 * Thin Controller: hanya mengatur alur — memanggil Service & Model lalu meneruskan
 * hasilnya ke View. Tidak ada perhitungan bisnis maupun HTML di sini.
 */

declare(strict_types=1);

class WasteController extends BaseController
{
    private array $sources = [];
    private array $points = [];
    private array $vendors = [];
    private array $collections = [];
    private array $sortings = [];
    private array $transactions = [];
    private array $collectionLogs = [];

    private ReportService $reportService;

    public function __construct(private AuthService $auth, private ?User $user)
    {
        parent::__construct();
        $this->loadSimulationData();
        $this->reportService = new ReportService($this->points, $this->sortings, $this->transactions, $this->vendors);
    }

    public function dashboard(): void
    {
        $sourceTotals = array_map(fn(Source $s) => [
            'source'  => $s->toArray(),
            'totalKg' => $s->getTotalWaste($this->collections),
        ], $this->sources);

        $this->render('dashboard_view', [
            'pageTitle'       => 'Dashboard Operasional',
            'activeMenu'      => 'dashboard',
            'user'            => $this->user?->toArray(),
            'tokenExpiry'     => $this->auth->getTokenExpiry($_SESSION['auth_token'] ?? null),
            'canViewReport'   => $this->auth->authorize($this->user, 'report.view'),
            'points'          => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->points),
            'avgUtilization'  => $this->reportService->averageUtilization(),
            'sortings'        => array_map(fn(SortingProcess $s) => $s->toArray(), $this->sortings),
            'overallRecovery' => $this->reportService->overallRecoveryRate(),
            'residualThreshold' => SortingProcess::RESIDUAL_ALERT_THRESHOLD,
            'sourceTotals'    => $sourceTotals,
            'collections'     => array_map(fn(CollectionProcess $c) => $c->toArray(), $this->collections),
            'collectionLogs'  => $this->collectionLogs,
            'transactions'    => array_map(fn(Transaction $t) => $t->toArray() + [
                'vendorName' => $this->reportService->vendorName($t->getVendorId()),
            ], $this->transactions),
            'economicRecovery' => $this->reportService->totalEconomicRecovery(),
        ]);
    }

    public function reports(): void
    {
        if (!$this->auth->authorize($this->user, 'report.view')) {
            http_response_code(403);
            $this->render('report_view', [
                'pageTitle' => 'Laporan', 'activeMenu' => 'report',
                'user' => $this->user?->toArray(), 'forbidden' => true,
                'reports' => [], 'exports' => [], 'preview' => null,
            ]);
            return;
        }

        $period  = (new DateTimeImmutable())->format('F Y');
        $reports = $this->reportService->generatePeriodicReports($period, $this->user->getName());

        $exports = [];
        foreach ($reports as $r) {
            foreach (['json', 'csv', 'html'] as $fmt) {
                $content = $this->reportService->exportReport($r, $fmt);
                $exports[$r->getId()][] = [
                    'format' => $fmt,
                    'success' => true,
                    'message' => 'Ekspor berhasil.',
                    'bytes' => strlen($content),
                ];
            }
        }

        $previewId = $_GET['preview'] ?? $reports[0]->getId();
        $preview = null;
        foreach ($reports as $r) {
            if ($r->getId() === $previewId) {
                $preview = ['id' => $r->getId(), 'title' => $r->getTitle(), 'html' => $r->export('html')];
            }
        }

        $this->render('report_view', [
            'pageTitle'  => 'Laporan Berkala',
            'activeMenu' => 'report',
            'user'       => $this->user->toArray(),
            'forbidden'  => false,
            'reports'    => array_map(fn(Report $r) => $r->toArray(), $reports),
            'exports'    => $exports,
            'preview'    => $preview,
        ]);
    }

    /**
     * Data simulasi in-memory (pengganti repository/database pada Progress II).
     */
    private function loadSimulationData(): void
    {
        $this->sources = [
            new Source(1, 'Fakultas Rekayasa Industri', SourceType::FAKULTAS, 'Gedung Karang', 'Bpk. Hendra'),
            new Source(2, 'Asrama Putra Telkom University', SourceType::ASRAMA, 'Komplek Asrama Blok A', 'Ibu Sari'),
            new Source(3, 'Kantin Open Library', SourceType::KANTIN, 'Area Open Library', 'Bpk. Dodi'),
        ];

        $this->points = [
            new CollectionPoint(1, 'TPS Utara', 'Belakang Gedung Karang', 500, 120),
            new CollectionPoint(2, 'TPS Selatan', 'Dekat Asrama', 400, 250),
            new CollectionPoint(3, 'TPS Kantin', 'Samping Open Library', 300, 180),
        ];

        $this->vendors = [
            new Vendor(1, 'Karang Taruna Desa Sukapura', '0812-0000-1111', VendorType::PENGECER, true),
            new Vendor(2, 'PT Daur Ulang Bandung', 'cs@dub.co.id', VendorType::PABRIK_DAUR_ULANG, true),
        ];

        $uid = $this->user?->getId() ?? 0;
        $this->collections = [
            new CollectionProcess(101, 1, $uid, 1, 45.5, WasteType::PAPER),
            new CollectionProcess(102, 2, $uid, 2, 80.0, WasteType::PLASTIC),
            new CollectionProcess(103, 3, $uid, 3, 95.0, WasteType::ORGANIC),
            new CollectionProcess(104, 1, $uid, 1, -5.0, WasteType::METAL),   // akan ditolak (berat ≤ 0)
            new CollectionProcess(105, 3, $uid, 3, 40.0, WasteType::OTHER),   // akan ditolak (kapasitas)
            new CollectionProcess(106, 2, $uid, 2, 22.0, WasteType::GLASS),
        ];
        $pointMap = [];
        foreach ($this->points as $p) {
            $pointMap[$p->getId()] = $p;
        }
        foreach ($this->collections as $c) {
            $this->collectionLogs[] = $c->process($pointMap[$c->getCollectionPointId()]);
        }
        // Hanya pengumpulan yang berhasil dihitung ke total per sumber.
        $this->collections = array_values(array_filter($this->collections, fn(CollectionProcess $c) => $c->getStatus() === 'BERHASIL'));

        $this->sortings = [
            new SortingProcess(201, 1, WasteType::PAPER, 40.0, 5.5),
            new SortingProcess(202, 2, WasteType::PLASTIC, 52.0, 28.0),   // residu 35% → alert
            new SortingProcess(203, 3, WasteType::ORGANIC, 85.0, 10.0),
            new SortingProcess(204, 2, WasteType::GLASS, 20.0, 2.0),
        ];

        $this->transactions = [
            new Transaction(301, $uid, 1, WasteType::PAPER, 40.0, 2500),
            new Transaction(302, $uid, 2, WasteType::PLASTIC, 52.0, 4000),
            new Transaction(303, $uid, 2, WasteType::GLASS, 20.0, 1500),
            new Transaction(304, $uid, 1, WasteType::HAZARDOUS, 3.0, 10000), // tidak valid (B3)
        ];
    }
}
