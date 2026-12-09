<?php
declare(strict_types=1);

/**
 * Campus Waste & Circular Economy Management System (CLI) - Fase 1 OOP
 *
 * Jalankan:
 *   php main.php          -> mode interaktif (login + menu)
 *   php main.php demo     -> demo otomatis semua fitur & rumus
 *
 * Butuh PHP 8.1+
 */

spl_autoload_register(function (string $class): void {
    foreach (['Enums', 'Contracts', 'Models', 'Factories', 'Services', 'Controllers', 'Views'] as $dir) {
        $file = __DIR__ . "/src/$dir/$class.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }

    $file = __DIR__ . "/src/$class.php";
    if (is_file($file)) {
        require_once $file;
    }
});

// Perintah CLI dirutekan lewat Router; demo dan menu interaktif lama tetap tersedia.
if (($argv[1] ?? '') !== '' && ($argv[1] ?? '') !== 'demo') {
    $wasteService = new WasteManagementService();
    $wasteController = new WasteController(
        new WasteFactory(),
        $wasteService,
        new WasteView()
    );

    $router = new Router();
    $router->add('waste:create', [$wasteController, 'create']);
    exit($router->dispatch($argv));
}

// ===================== SEED DATA =====================
$auth    = new AuthService(new InMemoryUserRepository());
$service = new WasteManagementService();

$auth->register('admin',     'admin123',     Role::ADMIN);
$auth->register('collector', 'collect123',   Role::COLLECTOR);
$auth->register('sorter',    'sort123',      Role::SORTER);
$auth->register('manager',   'manager123',   Role::MANAGER);
$auth->register('auditor',   'auditor123',   Role::AUDITOR);

$service->addSource(new Source('S01', 'Fakultas Teknik Industri', SourceType::FAKULTAS));
$service->addSource(new Source('S02', 'Asrama Putra',             SourceType::ASRAMA));
$service->addSource(new Source('S03', 'Kantin Pusat',             SourceType::KANTIN));
$service->addSource(new Source('S04', 'Perpustakaan',             SourceType::PERPUSTAKAAN));

$tps    = new CollectionPoint('TPS Utama', 6000.0);
$vendor = new Vendor('V01', 'Karang Taruna Desa Sukapura');

// ===================== HELPER =====================
function line(string $t = ''): void { echo $t . PHP_EOL; }
function title(string $t): void { line(); line(str_repeat('=', 70)); line(" $t"); line(str_repeat('=', 70)); }

function ask(string $prompt): string
{
    echo $prompt;
    $in = fgets(STDIN);
    return $in === false ? '' : trim($in);
}

function askFloat(string $prompt): float
{
    $v = str_replace(',', '.', ask($prompt));
    if (!is_numeric($v)) {
        throw new InvalidArgumentException('Input harus berupa angka.');
    }
    return (float) $v;
}

function printReport(WasteManagementService $s, CollectionPoint $tps): void
{
    title('LAPORAN');
    line(sprintf('Utilisasi %s     : %.2f%% (%.2f / %.2f kg)%s',
        $tps->getName(), $tps->getUtilization(), $tps->getCurrentLoadKg(), $tps->getCapacityKg(),
        $tps->isFull() ? '  [ALERT: PENUH]' : ''));
    line(sprintf('Total timbulan masuk     : %.2f kg', $s->getTotalCollectedKg()));
    line(sprintf('Total lolos pilah        : %.2f kg', $s->getTotalRecoveredKg()));
    line(sprintf('Total reject (residu)    : %.2f kg', $s->getTotalRejectedKg()));
    line(sprintf('Recovery Rate agregat    : %.2f%%', $s->getOverallRecoveryRate()));
    line(sprintf('Waste Diversion Rate     : %.2f%%', $s->getWasteDiversionRate()));
    line(sprintf('Total Circular Revenue   : Rp%s', number_format($s->getTotalRevenue(), 0, ',', '.')));

    line(); line('-- Timbulan per sumber --');
    foreach ($s->getSources() as $src) {
        line(sprintf('%-4s %-26s (%s): %8.2f kg', $src->getId(), $src->getName(), $src->getType()->value, $src->getTotalGeneratedKg()));
    }
    line(); line('-- Riwayat pengumpulan --');
    foreach ($s->getCollections() as $c) { line($c->getSummary()); }
    line(); line('-- Riwayat pemilahan --');
    foreach ($s->getSortings() as $p) { line($p->getSummary()); }
    line(); line('-- Riwayat transaksi --');
    foreach ($s->getTransactions() as $t) { line($t->getSummary()); }
}

// ===================== MODE DEMO =====================
if (($argv[1] ?? '') === 'demo') {
    title('DEMO: LOGIN & OTORISASI');
    $token = $auth->login('collector', 'collect123');
    line('Login collector berhasil. Token: ' . substr($token, 0, 8) . '...');
    line('Collector boleh mencatat pengumpulan? ' . ($auth->authorize($token, Role::COLLECTOR, Role::ADMIN) ? 'Ya' : 'Tidak'));
    line('Collector boleh melihat transaksi?    ' . ($auth->authorize($token, Role::MANAGER, Role::ADMIN) ? 'Ya' : 'Tidak'));
    try { $auth->login('collector', 'salah'); } catch (RuntimeException $e) { line('Login gagal (expected): ' . $e->getMessage()); }

    title('DEMO: PENGUMPULAN SAMPAH');
    $batches = [['S01', 1200.0], ['S02', 1500.0], ['S03', 2000.0], ['S04', 800.0]];
    foreach ($batches as $i => [$sid, $kg]) {
        $p = new CollectionProcess(sprintf('C%03d', $i + 1), $service->getSource($sid), $tps, $kg);
        line($service->run($p));
    }
    try { new CollectionProcess('CX', $service->getSource('S01'), $tps, -5); }
    catch (InvalidArgumentException $e) { line('Validasi berat (expected): ' . $e->getMessage()); }

    line($service->run(new CollectionProcess('C005', $service->getSource('S03'), $tps, 500.0))); // tepat penuh -> ALERT
    try { $service->run(new CollectionProcess('C006', $service->getSource('S01'), $tps, 100.0)); }
    catch (OverflowException $e) { line('TPS penuh (expected): ' . $e->getMessage()); }

    title('DEMO: PEMILAHAN');
    line($service->run(new SortingProcess('P001', $tps, 4200.0, 800.0)));
    line($service->run(new SortingProcess('P002', $tps, 600.0, 400.0)));

    title('DEMO: POLIMORFISME HIERARKI SAMPAH');
    $wastes = [new OrganicWaste(2500), new PlasticWaste(450), new PaperWaste(300), new ResidueWaste(250)];
    foreach ($wastes as $w) { line($w->getSummary()); } // satu pemanggilan, perilaku beda tiap objek

    title('DEMO: CIRCULAR REVENUE');
    $service->addTransaction(new Transaction('T001', $vendor, 'Plastik', 450.0, 3000.0));
    $service->addTransaction(new Transaction('T002', $vendor, 'Kertas',  300.0, 1500.0));

    printReport($service, $tps);
    exit(0);
}

// ===================== MODE INTERAKTIF =====================
title('CAMPUS WASTE & CIRCULAR ECONOMY MANAGEMENT SYSTEM');
line('Akun demo: admin/admin123, collector/collect123, sorter/sort123, manager/manager123, auditor/auditor123');

$token = null;
for ($try = 0; $try < 3 && $token === null; $try++) {
    try { $token = $auth->login(ask('Username: '), ask('Password: ')); }
    catch (RuntimeException $e) { line('! ' . $e->getMessage()); }
}
if ($token === null) { line('Gagal login 3x. Keluar.'); exit(1); }

$counter = ['C' => 0, 'P' => 0, 'T' => 0];

while (true) {
    $user = $auth->getUserByToken($token);
    title('MENU (login: ' . $user->getUsername() . ' / ' . $user->getRole()->value . ')');
    line('1. Catat pengumpulan sampah      [Admin, Collector]');
    line('2. Catat pemilahan (sorting)     [Admin, Sorter]');
    line('3. Catat transaksi daur ulang    [Admin, Manager]');
    line('4. Lihat laporan & indikator     [Admin, Manager, Auditor]');
    line('0. Keluar');
    $choice = ask('Pilih: ');

    try {
        switch ($choice) {
            case '1':
                if (!$auth->authorize($token, Role::ADMIN, Role::COLLECTOR)) { throw new RuntimeException('Akses ditolak.'); }
                foreach ($service->getSources() as $s) { line("  {$s->getId()} - {$s->getName()}"); }
                $src = $service->getSource(strtoupper(ask('ID sumber: ')));
                if ($src === null) { throw new InvalidArgumentException('Sumber tidak ditemukan.'); }
                $kg = askFloat('Berat (kg): ');
                $id = sprintf('C%03d', ++$counter['C']);
                line($service->run(new CollectionProcess($id, $src, $tps, $kg)));
                break;
            case '2':
                if (!$auth->authorize($token, Role::ADMIN, Role::SORTER)) { throw new RuntimeException('Akses ditolak.'); }
                $ok = askFloat('Berat lolos pilah/daur ulang (kg): ');
                $rej = askFloat('Berat reject/residu (kg): ');
                $id = sprintf('P%03d', ++$counter['P']);
                line($service->run(new SortingProcess($id, $tps, $ok, $rej)));
                break;
            case '3':
                if (!$auth->authorize($token, Role::ADMIN, Role::MANAGER)) { throw new RuntimeException('Akses ditolak.'); }
                $mat = ask('Material (mis. Plastik/Kertas): ');
                $kg = askFloat('Berat (kg): ');
                $price = askFloat('Harga per kg (Rp): ');
                $id = sprintf('T%03d', ++$counter['T']);
                $t = new Transaction($id, $vendor, $mat, $kg, $price);
                $service->addTransaction($t);
                line('Tersimpan: ' . $t->getSummary());
                break;
            case '4':
                if (!$auth->authorize($token, Role::ADMIN, Role::MANAGER, Role::AUDITOR)) { throw new RuntimeException('Akses ditolak.'); }
                printReport($service, $tps);
                break;
            case '0':
                $auth->logout($token);
                line('Sampai jumpa.');
                exit(0);
            default:
                line('Pilihan tidak valid.');
        }
    } catch (Throwable $e) {
        line('! ' . $e->getMessage());
    }
}
