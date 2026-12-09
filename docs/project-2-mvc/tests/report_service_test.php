<?php
declare(strict_types=1);

$root = dirname(__DIR__);
require_once $root . '/config/Enums.php';
foreach (['BaseModel', 'CollectionPoint', 'SortingProcess', 'Transaction', 'Vendor', 'Report'] as $model) {
    require_once $root . "/app/Models/$model.php";
}
require_once $root . '/app/Services/ReportFactory.php';
require_once $root . '/app/Services/ReportService.php';

function expectSame(mixed $actual, mixed $expected, string $message): void
{
    if ($actual !== $expected) {
        throw new RuntimeException("$message: expected " . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function expectNear(float $actual, float $expected, string $message): void
{
    if (abs($actual - $expected) > 0.001) {
        throw new RuntimeException("$message: expected $expected, got $actual");
    }
}

$points = [
    new CollectionPoint(1, 'North', 'North campus', 500, 120),
    new CollectionPoint(2, 'South', 'South campus', 400, 250),
];
$sortings = [
    new SortingProcess(1, 1, WasteType::PAPER, 40, 5),
    new SortingProcess(2, 2, WasteType::PLASTIC, 52, 28),
];
$transactions = [
    new Transaction(1, 1, 1, WasteType::PAPER, 40, 2500),
    new Transaction(2, 1, 2, WasteType::HAZARDOUS, 3, 10000),
];
$vendors = [
    new Vendor(1, 'Recycling Partner', 'contact@example.test', VendorType::PENGECER, true),
];
$service = new ReportService($points, $sortings, $transactions, $vendors);

expectNear($service->averageUtilization(), 41.11, 'Dashboard utilization');
expectNear($service->overallRecoveryRate(), 73.6, 'Dashboard recovery rate');
expectNear($service->totalEconomicRecovery(), 100000, 'Valid economic recovery');
expectSame($service->vendorName(1), 'Recycling Partner', 'Known vendor name');
expectSame($service->vendorName(99), 'Vendor #99', 'Unknown vendor label');

$emptyService = new ReportService([], [], [], []);
expectNear($emptyService->averageUtilization(), 0, 'Empty utilization');
expectNear($emptyService->overallRecoveryRate(), 0, 'Empty recovery rate');
expectNear($emptyService->totalEconomicRecovery(), 0, 'Empty economic recovery');

$reports = $service->generatePeriodicReports('November 2026', 'Test User');
expectSame(count($reports), 3, 'Periodic report count');
expectSame(
    array_map(static fn(Report $report): string => $report->getType(), $reports),
    [ReportFactory::UTILIZATION, ReportFactory::RECOVERY, ReportFactory::TRANSACTION],
    'Periodic report types'
);

foreach ($reports as $report) {
    foreach (Report::SUPPORTED_FORMATS as $format) {
        $content = $service->exportReport($report, $format);
        if ($content === '') {
            throw new RuntimeException("$format export must contain report data");
        }
    }
}

try {
    $service->exportReport($reports[0], 'pdf');
    throw new RuntimeException('Unsupported export format must throw');
} catch (InvalidArgumentException) {
}

echo "ReportService regression tests passed.\n";
