<?php
declare(strict_types=1);

/** @var User $user */
/** @var ?array{type: string, message: string} $flash */
/** @var string $csrfToken */
/** @var string $activePage */
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$canCollect = in_array($user->getRole(), [Role::ADMIN, Role::COLLECTOR], true);
$canSort = in_array($user->getRole(), [Role::ADMIN, Role::SORTER], true);
$canTransact = in_array($user->getRole(), [Role::ADMIN, Role::MANAGER], true);
$canReport = in_array($user->getRole(), [Role::ADMIN, Role::MANAGER, Role::AUDITOR], true);
$canWaste = in_array($user->getRole(), [Role::ADMIN, Role::COLLECTOR, Role::SORTER], true);
$titles = [
    'dashboard' => 'Dashboard',
    'collections' => 'Pengumpulan Sampah',
    'sorting' => 'Pemilahan Sampah',
    'transactions' => 'Transaksi Daur Ulang',
    'categories' => 'Kategori Sampah',
    'reports' => 'Laporan & Indikator',
];
$nav = [
    ['dashboard', 'Dashboard', '◫', true],
    ['collections', 'Pengumpulan', '↓', $canCollect],
    ['sorting', 'Pemilahan', '⌁', $canSort],
    ['transactions', 'Transaksi', '↗', $canTransact],
    ['categories', 'Kategori Sampah', '＋', $canWaste],
    ['reports', 'Laporan', '▤', $canReport],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($titles[$activePage] ?? 'Dashboard') ?> | Campus Waste</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/dashboard.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="/?page=dashboard"><span class="brand-mark">CW</span><span>Campus<span class="brand-light">Waste</span></span></a>
        <div class="nav-label">MENU UTAMA</div>
        <?php foreach ($nav as [$key, $label, $icon, $visible]): ?>
            <?php if ($visible): ?><a class="nav-item <?= $activePage === $key ? 'active' : '' ?>" href="/?page=<?= $escape($key) ?>"><span class="nav-icon"><?= $escape($icon) ?></span> <?= $escape($label) ?></a><?php endif; ?>
        <?php endforeach; ?>
        <div class="sidebar-note"><span class="status-dot"></span> Sistem operasional<br><small>Pengelolaan sampah kampus</small></div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div><span class="eyebrow">CAMPUS WASTE MANAGEMENT</span><h1><?= $escape($titles[$activePage] ?? 'Dashboard') ?></h1></div>
            <div class="user-chip"><span class="avatar"><?= $escape(strtoupper(substr($user->getUsername(), 0, 1))) ?></span><span><?= $escape($user->getUsername()) ?> · <?= $escape($user->getRole()->value) ?></span><form method="post"><input type="hidden" name="csrf" value="<?= $escape($csrfToken) ?>"><input type="hidden" name="action" value="logout"><button class="logout-button" type="submit">Keluar</button></form></div>
        </header>
        <?php if ($flash !== null): ?><div class="alert <?= $escape($flash['type']) ?>"><?= nl2br($escape($flash['message'])) ?></div><?php endif; ?>
        <?php require __DIR__ . '/pages/' . ($activePage === 'login' ? 'dashboard' : $activePage) . '.php'; ?>
        <footer>Campus Waste Management <span>•</span> Mendukung kampus yang lebih berkelanjutan</footer>
    </main>
</div>
</body>
</html>
