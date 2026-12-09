<?php
/**
 * File 17 — app/Views/dashboard_view.php
 * Hanya menampilkan data; tidak ada logika bisnis. Seluruh angka sudah dihitung Model/Service.
 * [FITUR BARU] Blok "Residual Waste Alert" memakai flag residualAlert dari SortingProcess.
 */
require __DIR__ . '/layout/header.php';
$rp = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$kg = fn($n) => number_format((float) $n, 1, ',', '.') . ' kg';
$alerts = array_filter($sortings, fn($s) => $s['residualAlert']);
?>
<h1>Dashboard Operasional Harian</h1>
<p class="sub">Simulasi pengumpulan, pemilahan, dan transaksi circular economy kampus.</p>

<div class="card auth">
    <?php if ($user): ?>
        <div>
            <span class="badge ok">Terautentikasi</span>
            <strong><?= $e($user['name']) ?></strong> — <?= $e($user['roleLabel']) ?> (<?= $e($user['email']) ?>)
        </div>
        <div class="sub" style="margin:0">
            Login: <?= $e($user['lastLogin'] ?? '-') ?>
            <?php if ($tokenExpiry): ?> · Token berlaku s.d. <?= $e(date('H:i', $tokenExpiry)) ?><?php endif; ?>
        </div>
    <?php else: ?>
        <div><span class="badge bad">Belum login</span> Sesi tidak valid.</div>
    <?php endif; ?>
</div>

<div class="grid">
    <div class="card metric">
        <div class="label">Rata-rata Utilisasi TPS</div>
        <div class="value"><?= $e(number_format($avgUtilization, 2, ',', '.')) ?>%</div>
    </div>
    <div class="card metric">
        <div class="label">Recovery Rate Keseluruhan</div>
        <div class="value"><?= $e(number_format($overallRecovery, 2, ',', '.')) ?>%</div>
    </div>
    <div class="card metric">
        <div class="label">Economic Recovery</div>
        <div class="value"><?= $e($rp($economicRecovery)) ?></div>
    </div>
</div>

<?php if ($alerts): ?>
    <?php foreach ($alerts as $a): ?>
        <div class="alert warn">
            <strong>Residual Waste Alert:</strong>
            pemilahan #<?= $e($a['id_sorting']) ?> (<?= $e($a['wasteLabel']) ?>, TPS #<?= $e($a['id_collection_point']) ?>)
            memiliki residu <?= $e(number_format($a['residualRate'], 2, ',', '.')) ?>%,
            melebihi ambang <?= $e($residualThreshold) ?>%. Periksa kualitas pemilahan di sumber.
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="card">
    <h2>Utilisasi TPS</h2>
    <div class="grid" style="margin-bottom:0">
        <?php foreach ($points as $p): ?>
            <div class="card metric">
                <div class="label"><?= $e($p['name']) ?> · <?= $e($p['location']) ?></div>
                <div class="value"><?= $e(number_format($p['utilizationRate'], 1, ',', '.')) ?>%</div>
                <div class="bar"><span class="<?= $p['isFull'] ? 'full' : '' ?>" style="width: <?= $e(min(100, $p['utilizationRate'])) ?>%"></span></div>
                <div class="sub" style="margin:8px 0 0">
                    <?= $e($kg($p['currentLoadKg'])) ?> / <?= $e($kg($p['capacityKg'])) ?>
                    <?php if ($p['isFull']): ?><span class="badge bad">Penuh</span><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <h2>Log Proses Pengumpulan</h2>
    <ul class="log">
        <?php foreach ($collectionLogs as $log): ?>
            <li><?= $e($log) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="card">
    <h2>Hasil Pemilahan &amp; Recovery Rate</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>TPS</th><th>Jenis</th><th class="num">Terpilah</th><th class="num">Residu</th><th class="num">Recovery</th><th>Status Residu</th></tr></thead>
            <tbody>
            <?php foreach ($sortings as $s): ?>
                <tr>
                    <td>#<?= $e($s['id_sorting']) ?></td>
                    <td>TPS #<?= $e($s['id_collection_point']) ?></td>
                    <td><?= $e($s['wasteLabel']) ?></td>
                    <td class="num"><?= $e($kg($s['weightKg'])) ?></td>
                    <td class="num"><?= $e($kg($s['rejectedKg'])) ?></td>
                    <td class="num"><?= $e(number_format($s['recoveryRate'], 2, ',', '.')) ?>%</td>
                    <td><span class="badge <?= $s['residualAlert'] ? 'warn' : 'ok' ?>"><?= $s['residualAlert'] ? 'Alert' : 'Normal' ?> (<?= $e(number_format($s['residualRate'], 1, ',', '.')) ?>%)</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>Pengumpulan per Sumber</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Sumber</th><th>Tipe</th><th>Alamat</th><th>Kontak</th><th class="num">Total Sampah</th></tr></thead>
            <tbody>
            <?php foreach ($sourceTotals as $row): ?>
                <tr>
                    <td><?= $e($row['source']['name']) ?></td>
                    <td><?= $e($row['source']['type']) ?></td>
                    <td><?= $e($row['source']['address']) ?></td>
                    <td><?= $e($row['source']['contactPerson']) ?></td>
                    <td class="num"><?= $e($kg($row['totalKg'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card transaction-report-card">
    <h2>Rincian Transaksi Circular Economy</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Vendor</th><th>Material</th><th>Jenis</th><th class="num">Berat</th><th class="num">Harga/kg</th><th class="num">Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td>#<?= $e($t['id_transaction']) ?></td>
                    <td><?= $e($t['vendorName']) ?></td>
                    <td><?= $e($t['wasteLabel']) ?></td>
                    <td><?= $e($t['type']) ?></td>
                    <td class="num"><?= $e($kg($t['weightKg'])) ?></td>
                    <td class="num"><?= $e($rp($t['unitPrice'])) ?></td>
                    <td class="num"><?= $t['isValid'] ? $e($rp($t['totalAmount'])) : '—' ?></td>
                    <td><span class="badge <?= $t['isValid'] ? 'ok' : 'bad' ?>"><?= $t['isValid'] ? 'Valid' : 'Ditolak (B3)' ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="transaction-print"><button class="btn" type="button" onclick="window.print()">Cetak rincian transaksi / Simpan PDF</button></div>
</div>
</main>
<footer>PRD Progress II — Arsitektur MVC 19 File PHP · Perancangan Aplikasi Dinamis</footer>
</body>
</html>
