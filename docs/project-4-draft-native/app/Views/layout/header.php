<?php
/**
 * File 22 — app/Views/layout/header.php
 * Kepala halaman: stylesheet eksternal, navigasi sesuai hak akses, info pengguna, flash message.
 * Variabel: $pageTitle, $activeMenu, $currentUser, $csrf, $flash, $can, $e
 */
$menu = [
    'dashboard'   => ['Dashboard', 'dashboard.view'],
    'collection'  => ['Pengumpulan', 'collection.view'],
    'sorting'     => ['Pemilahan', 'sorting.view'],
    'transaction' => ['Transaksi', 'transaction.view'],
    'master'      => ['Master Data', 'masterdata.view'],
    'report'      => ['Laporan', 'report.view'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($pageTitle ?? 'Campus Waste') ?> — Campus Waste &amp; Circular Economy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="no-js">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<header class="site-header">
    <div class="container">
        <a class="brand" href="?action=dashboard">
            <strong>Campus Waste &amp; Circular Economy</strong>
            <small>Management System — Kelompok 4, Telkom University</small>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama">Menu</button>

        <nav class="main-nav" id="menu-utama" aria-label="Menu utama">
            <ul>
                <?php foreach ($menu as $key => [$label, $perm]): ?>
                    <?php if ($can($perm)): ?>
                        <li>
                            <a href="?action=<?= $key ?>" <?= ($activeMenu ?? '') === $key ? 'aria-current="page"' : '' ?>><?= $e($label) ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="user-box">
            <span><strong><?= $e($currentUser['name']) ?></strong><br><small><?= $e($currentUser['roleLabel']) ?></small></span>
            <form method="post" action="?action=logout">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <button class="btn btn--ghost btn--sm" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="site-main" id="konten">
<div class="container">
    <?php foreach ($flash as $f): ?>
        <p class="alert alert--<?= $e($f['type']) ?>" role="status"><?= $e($f['message']) ?></p>
    <?php endforeach; ?>
