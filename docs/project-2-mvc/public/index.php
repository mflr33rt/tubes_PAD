<?php
/**
 * File 19 — public/index.php
 * Single Entry Point & Router.
 * Jalankan: php -S localhost:8000 -t public
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

$root = dirname(__DIR__);

// ---- Memuat dependensi (urutan: config → model → service → controller) ----
require_once $root . '/config/Enums.php';

foreach (['BaseModel', 'User', 'Source', 'CollectionPoint', 'CollectionProcess',
          'SortingProcess', 'Vendor', 'Transaction', 'Report'] as $model) {
    require_once $root . "/app/Models/$model.php";
}
foreach (['AuthService', 'ReportFactory', 'ReportService'] as $service) {
    require_once $root . "/app/Services/$service.php";
}
require_once $root . '/app/Controllers/BaseController.php';
require_once $root . '/app/Controllers/WasteController.php';

// ---- Data pengguna demo ----
$users = [
    new User(1, 'Indra Wahyu N.', 'manager@campus.ac.id', AuthService::hashPassword('manager123'), Role::MANAGER),
    new User(2, 'M. Rafi Badrani', 'collector@campus.ac.id', AuthService::hashPassword('collector123'), Role::COLLECTOR),
];

$auth = new AuthService($users);

// Simulasi login otomatis sebagai MANAGER (bisa diganti ?as=collector untuk uji otorisasi).
$token = $_SESSION['auth_token'] ?? null;
$user  = $auth->validateToken($token);
if (isset($_GET['as'])) {
    $auth->logout();
    $user = null;
}
if (!$user) {
    $creds = ($_GET['as'] ?? '') === 'collector'
        ? ['collector@campus.ac.id', 'collector123']
        : ['manager@campus.ac.id', 'manager123'];
    $token = $auth->login(...$creds);
    $user  = $auth->validateToken($token);
} else {
    $auth->refreshToken($token);
}

// ---- Routing ----
$controller = new WasteController($auth, $user);
$action = $_GET['action'] ?? 'dashboard';

try {
    match ($action) {
        'dashboard'         => $controller->dashboard(),
        'report', 'reports' => $controller->reports(),
        default             => (function () {
            http_response_code(404);
            echo '<h1>404</h1><p>Aksi tidak ditemukan. <a href="?action=dashboard">Kembali ke Dashboard</a></p>';
        })(),
    };
} catch (Throwable $ex) {
    http_response_code(500);
    echo '<h1>Terjadi kesalahan</h1><p>' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}
