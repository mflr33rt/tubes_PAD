<?php
declare(strict_types=1);
/** @var ?array{type: string, message: string} $flash */
/** @var string $csrfToken */
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Campus Waste</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/dashboard.css">
</head>
<body class="login-body">
<div class="login-layout">
    <aside class="login-brand-panel">
        <a class="brand login-brand" href="./"><span class="brand-mark">CW</span><span>Campus<span class="brand-light">Waste</span></span></a>
        <div class="login-brand-copy"><span class="welcome-tag">CAMPUS WASTE MANAGEMENT</span><h2>Operasional kampus yang lebih sirkular.</h2><p>Kelola pengumpulan, pemilahan, dan pemulihan nilai sampah dari satu sistem.</p></div>
        <div class="login-illustration" aria-hidden="true"><div class="login-orbit"><span>&#9851;</span></div><i class="login-leaf leaf-a"></i><i class="login-leaf leaf-b"></i><i class="login-leaf leaf-c"></i></div>
        <div class="login-brand-footer"><span class="status-dot"></span>Satu langkah kecil untuk lingkungan kampus yang lebih baik.</div>
    </aside>

    <main class="login-main">
        <header class="login-topbar"><span>PORTAL OPERASIONAL</span><span class="login-secure"><i></i> Akses aman</span></header>
        <section class="login-content">
            <div class="login-heading"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk ke akun Anda</h1><p>Gunakan akun terdaftar untuk membuka dashboard dan fitur sesuai peran Anda.</p></div>
            <?php if ($flash !== null): ?><div class="alert <?= $escape($flash['type']) ?>"><?= $escape($flash['message']) ?></div><?php endif; ?>
            <form class="login-form" method="post">
                <input type="hidden" name="csrf" value="<?= $escape($csrfToken) ?>">
                <input type="hidden" name="action" value="login">
                <label for="username">Username</label><input id="username" name="username" autocomplete="username" placeholder="Masukkan username" required>
                <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
                <button class="submit-button" type="submit">Masuk ke dashboard <span>→</span></button>
            </form>
            <details class="demo-accounts"><summary>Akun demo untuk mencoba sistem</summary><div class="demo-account-grid"><span><b>Admin</b><code>admin / admin123</code></span><span><b>Collector</b><code>collector / collect123</code></span><span><b>Sorter</b><code>sorter / sort123</code></span><span><b>Manager</b><code>manager / manager123</code></span><span><b>Auditor</b><code>auditor / auditor123</code></span></div></details>
        </section>
        <footer class="login-footer">Campus Waste Management <span>•</span> Sistem pengelolaan sampah kampus</footer>
    </main>
</div>
</body>
</html>
