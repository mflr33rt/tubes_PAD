<?php
/**
 * File 32 — app/Views/error_view.php
 * Halaman galat 403 / 404 / 500. Berdiri sendiri agar tetap tampil walau galat terjadi
 * sebelum Controller sempat menyiapkan data layout.
 * Variabel: $code, $message
 */
$h = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$titles = [403 => 'Akses ditolak', 404 => 'Halaman tidak ditemukan', 405 => 'Metode tidak diizinkan', 419 => 'Sesi kedaluwarsa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $h($code) ?> — Campus Waste &amp; Circular Economy</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container">
    <section class="error-page card">
        <p class="code"><?= $h($code) ?></p>
        <h1><?= $h($titles[$code] ?? 'Terjadi kesalahan') ?></h1>
        <p class="muted"><?= $h($message) ?></p>
        <a class="btn btn--primary" href="?action=dashboard">Kembali ke Dashboard</a>
    </section>
</main>
</body>
</html>
