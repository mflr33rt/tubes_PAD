<?php
/**
 * File 30 — app/Views/report_view.php
 * Daftar laporan berkala (dibuat lewat ReportFactory), pratinjau, dan unduhan ekspor.
 */
require __DIR__ . '/layout/header.php';
?>
<header class="page-header">
    <div>
        <h1>Laporan Berkala</h1>
        <p>Laporan dibuat terpusat melalui <code>ReportFactory::createReport()</code> dan bisa diunduh atau dicetak.</p>
    </div>
    <button class="btn no-print" type="button" data-print>Cetak pratinjau</button>
</header>

<div class="stack">
<section class="card no-print" aria-labelledby="judul-daftar">
    <header><h2 id="judul-daftar">Daftar Laporan</h2></header>
    <div class="table-wrap">
        <table>
            <caption>Periode <?= $e(reset($reports)['period']) ?></caption>
            <thead>
                <tr><th scope="col">ID</th><th scope="col">Judul</th><th scope="col">Dibuat oleh</th><th scope="col">Waktu</th><th scope="col">Unduh</th><th scope="col"><span class="visually-hidden">Pratinjau</span></th></tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $type => $r): ?>
                    <tr>
                        <td class="mono"><?= $e($r['id_report']) ?></td>
                        <th scope="row"><?= $e($r['title']) ?></th>
                        <td><?= $e($r['generatedBy']) ?></td>
                        <td><time datetime="<?= $e($r['generatedAt']) ?>"><?= $e($r['generatedAt']) ?></time></td>
                        <td>
                            <?php foreach ($formats as $fmt): ?>
                                <a class="btn btn--sm" href="?action=export&amp;type=<?= urlencode($type) ?>&amp;format=<?= $e($fmt) ?>"><?= $e(strtoupper($fmt)) ?></a>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <a href="?action=report&amp;preview=<?= urlencode($type) ?>#pratinjau" <?= $preview['type'] === $type ? 'aria-current="true"' : '' ?>>Pratinjau</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php $summary = $reports[$preview['type']]['data']['summary'] ?? []; ?>
<section class="card" id="pratinjau" aria-labelledby="judul-pratinjau">
    <header>
        <h2 id="judul-pratinjau"><?= $e($preview['title']) ?></h2>
        <p>Ringkasan dan rincian data</p>
    </header>
    <?php if ($summary): ?>
        <dl class="grid">
            <?php foreach ($summary as $label => $value): ?>
                <div class="card metric">
                    <dt class="label"><?= $e(ucwords(str_replace('_', ' ', $label))) ?></dt>
                    <dd class="value mt-0"><?= $e(is_float($value) ? number_format($value, 2, ',', '.') : $value) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    <?php endif; ?>
    <div class="table-wrap">
        <?= $preview['html'] /* sudah di-escape di Report::export('html') */ ?>
    </div>
</section>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
