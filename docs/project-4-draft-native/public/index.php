<?php
/**
 * File 21 — public/index.php
 * Single Entry Point & Router.
 * Jalankan: php -S localhost:8000 -t public
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

$root = dirname(__DIR__);

// ---- Memuat dependensi (urutan: config → model → service → controller) ----
// Kelas harus dimuat sebelum session dibuka karena DataStore menyimpan objek Model di session.
require_once $root . '/config/Enums.php';

foreach (['BaseModel', 'User', 'Source', 'CollectionPoint', 'CollectionProcess',
          'SortingProcess', 'Vendor', 'Transaction', 'Report'] as $model) {
    require_once $root . "/app/Models/$model.php";
}
foreach (['AuthService', 'ReportFactory', 'ReportService', 'DataStore'] as $service) {
    require_once $root . "/app/Services/$service.php";
}
foreach (['BaseController', 'AuthController', 'WasteController', 'OperationController', 'MasterDataController'] as $controller) {
    require_once $root . "/app/Controllers/$controller.php";
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);

// ---- Akun demo (password di halaman login); hash dibuat sekali dengan password_hash() ----
$auth = new AuthService([
    new User(1, 'Indra Wahyu N.', 'manager@campus.ac.id', '$2y$10$cbgSxknCvLbLxLpzwbjtT.ze7875vkLmuXt3xa.MFac2Tb4WiPAFe', Role::MANAGER),
    new User(2, 'M. Rafi Badrani', 'collector@campus.ac.id', '$2y$10$AtG67Sh9SYBIFqn/QN/LIemKSdyKDqH9UPHXTLMp44uTcUIqKOurG', Role::COLLECTOR),
    new User(3, 'Admin Sistem', 'admin@campus.ac.id', '$2y$10$KDskuQ48FLYo04YOE4Rk2edhSJlJms5E2rVV1yfxOrKNivH/glfxy', Role::ADMIN),
    new User(4, 'Petugas Pemilah', 'sorter@campus.ac.id', '$2y$10$sAdLmZxQ4UkSLN3nEtwzGO/a.fBbRjcOmKPC.lVQb3FmFiYcUmp9q', Role::SORTER),
    new User(5, 'Lano Garciana', 'auditor@campus.ac.id', '$2y$10$xqgTMToJ6uJMUMa9Ikib4OO5bVPIUV25rNPykFyzDWY9msZ/ZwsMq', Role::AUDITOR),
]);

$user   = $auth->currentUser();
$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'dashboard';

try {
    if ($action === 'login' || $action === 'logout') {
        $controller = new AuthController($auth, $user);
        $action === 'login' ? $controller->login() : $controller->logout();
        exit;
    }

    // Semua halaman lain wajib login; token yang masih berlaku diperpanjang.
    if ($user === null) {
        header('Location: ?action=login');
        exit;
    }
    $auth->refreshToken($_SESSION['auth_token']);

    $store = new DataStore();
    $waste = fn() => new WasteController($auth, $user, $store);
    $ops   = fn() => new OperationController($auth, $user, $store);

    match ($action) {
        'dashboard'   => $waste()->dashboard(),
        'report'      => $waste()->reports(),
        'export'      => $waste()->export(),
        'reset'       => $waste()->reset(),
        'collection'  => $ops()->collections(),
        'sorting'     => $ops()->sortings(),
        'transaction' => $ops()->transactions(),
        'master'      => (new MasterDataController($auth, $user, $store))->index(),
        'master_save' => (new MasterDataController($auth, $user, $store))->save(),
        default       => (function () {
            throw new OutOfBoundsException('Halaman tidak ditemukan.');
        })(),
    };
} catch (OutOfBoundsException $ex) {
    http_response_code(404);
    $code = 404;
    $message = $ex->getMessage();
    require $root . '/app/Views/error_view.php';
} catch (Throwable $ex) {
    if (http_response_code() < 400) {
        http_response_code(500);
    }
    $code = http_response_code();
    $message = $ex->getMessage();
    require $root . '/app/Views/error_view.php';
}
