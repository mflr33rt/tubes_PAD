<?php
declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    foreach (['Enums', 'Contracts', 'Models', 'Factories', 'Services', 'Controllers'] as $dir) {
        $file = dirname(__DIR__) . "/src/$dir/$class.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

session_start();

if (!isset($_SESSION['campus_waste_state']) || !($_SESSION['campus_waste_state'] instanceof CampusWasteState)) {
    $_SESSION['campus_waste_state'] = new CampusWasteState();
}

$controller = new WebWasteController(new WasteFactory());
$page = $controller->handle($_POST, $_SESSION, $_SESSION['campus_waste_state']);

if ($page['redirect']) {
    $destination = $page['redirectTo'] === 'login'
        ? '/'
        : '/?page=' . rawurlencode($page['redirectTo']);
    header('Location: ' . $destination, true, 303);
    exit;
}

$wastes = $page['wastes'];
$flash = $page['flash'];
$csrfToken = $_SESSION['csrf'];
$user = $page['user'];
if ($user === null) {
    require dirname(__DIR__) . '/src/Views/login_page.php';
    exit;
}

$sources = $page['sources'];
$collections = $page['collections'];
$sortings = $page['sortings'];
$transactions = $page['transactions'];
$tps = $page['tps'];
$uncategorizedKg = $page['uncategorizedKg'];
$totalCollected = $page['totalCollected'];
$totalRecovered = $page['totalRecovered'];
$totalRejected = $page['totalRejected'];
$recoveryRate = $page['recoveryRate'];
$diversionRate = $page['diversionRate'];
$revenue = $page['revenue'];
$activePage = $page['activePage'];
require dirname(__DIR__) . '/src/Views/waste_page.php';
