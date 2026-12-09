<?php
/**
 * File 25 — app/Views/dashboard_view.php
 * Ringkasan operasional. Semua angka sudah dihitung Model/Service; View hanya menampilkan.
 * [Residual Waste Alert] memakai flag residualAlert dari SortingProcess.
 */
require __DIR__ . '/layout/header.php';
?>
<header class="page-header">
    <div>
        <h1>Dashboard Operasional</h1>
        <p>Ringkasan pengumpulan, pemilahan, dan nilai ekonomi sirkular sampah kampus.</p>
    </div>
    <?php if ($can('data.reset')): ?>
        <form method="post" action="?action=reset" data-confirm="Kembalikan semua data simulasi ke kondisi awal?" class="no-print">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <button class="btn" type="submit">Reset data simulasi</button>
        </form>
    <?php endif; ?>
</header>

<div class="stack">
    <section aria-labelledby="judul-kpi">
        <h2 id="judul-kpi" class="visually-hidden">Indikator utama</h2>
        <div class="grid">
            <article class="card metric metric--blue">
                <p class="label">Total Sampah Terkumpul</p>
                <p class="value"><?= $e($kg($totalCollected)) ?></p>
                <p class="note">Hanya pengumpulan yang berhasil</p>
            </article>
            <article class="card metric metric--amber">
                <p class="label">Rata-rata Utilisasi TPS</p>
                <p class="value"><?= $e($pct($avgUtilization, 2)) ?></p>
                <p class="note">Muatan ÷ kapasitas × 100</p>
            </article>
            <article class="card metric metric--green">
                <p class="label">Recovery Rate</p>
                <p class="value"><?= $e($pct($overallRecovery, 2)) ?></p>
                <p class="note">Terpilah ÷ total input pemilahan</p>
            </article>
            <article class="card metric metric--green">
                <p class="label">Economic Recovery</p>
                <p class="value"><?= $e($rp($economicRecovery)) ?></p>
                <p class="note">Berat × harga, transaksi valid</p>
            </article>
        </div>
    </section>

    <?php if ($residualAlerts || $fullPoints): ?>
        <section aria-labelledby="judul-peringatan">
            <h2 id="judul-peringatan">Peringatan</h2>
            <?php foreach ($fullPoints as $p): ?>
                <p class="alert alert--bad">
                    <strong><?= $e($p['name']) ?> hampir penuh:</strong>
                    utilisasi <?= $e($pct($p['utilizationRate'])) ?>. Jadwalkan pengangkutan atau pemilahan.
                </p>
            <?php endforeach; ?>
            <?php foreach ($residualAlerts as $a): ?>
                <p class="alert alert--warn">
                    <strong>Residual Waste Alert:</strong>
                    pemilahan #<?= $e($a['id_sorting']) ?> (<?= $e($a['wasteLabel']) ?>, TPS #<?= $e($a['id_collection_point']) ?>)
                    memiliki residu <?= $e($pct($a['residualRate'], 2)) ?>, melebihi ambang <?= $e($pct($residualThreshold, 0)) ?>.
                </p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="card" aria-labelledby="judul-tps">
        <header>
            <h2 id="judul-tps">Utilisasi TPS</h2>
            <p>Hijau &lt; 70% · kuning 70–90% · merah ≥ 90%</p>
        </header>
        <div class="grid">
            <?php foreach ($points as $p): ?>
                <article class="point-card">
                    <h3><?= $e($p['name']) ?> <?php if (!$p['isActive']): ?><span class="badge badge--bad">Nonaktif</span><?php endif; ?></h3>
                    <p class="loc"><?= $e($p['location']) ?></p>
                    <p class="value"><?= $e($pct($p['utilizationRate'])) ?></p>
                    <meter min="0" max="100" low="70" high="90" optimum="0" value="<?= $e($p['utilizationRate']) ?>">
                        <?= $e($pct($p['utilizationRate'])) ?>
                    </meter>
                    <p class="load"><?= $e($kg($p['currentLoadKg'])) ?> dari <?= $e($kg($p['capacityKg'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="split">
        <section class="card" aria-labelledby="judul-aktivitas">
            <header>
                <h2 id="judul-aktivitas">Aktivitas Pengumpulan Terbaru</h2>
                <?php if ($can('collection.view')): ?><a href="?action=collection">Lihat semua</a><?php endif; ?>
            </header>
            <ul class="log">
                <?php foreach ($recentLogs as $log): ?>
                    <li><?= $e($log) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card" aria-labelledby="judul-sumber">
            <header><h2 id="judul-sumber">Sampah per Sumber</h2></header>
            <div class="table-wrap">
                <table>
                    <caption>Total berat sampah yang berhasil dikumpulkan dari tiap sumber</caption>
                    <thead>
                        <tr><th scope="col">Sumber</th><th scope="col">Tipe</th><th scope="col">Kontak</th><th scope="col" class="num">Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sourceTotals as $row): ?>
                            <tr>
                                <th scope="row"><?= $e($row['source']['name']) ?></th>
                                <td><?= $e($row['source']['type']) ?></td>
                                <td><?= $e($row['source']['contactPerson']) ?></td>
                                <td class="num"><?= $e($kg($row['totalKg'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
