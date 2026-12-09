<?php
/**
 * File 18 — app/Views/report_view.php
 * Menampilkan daftar Report dari ReportFactory & ReportService + status ekspor.
 */
require __DIR__ . '/layout/header.php';
?>
<h1>Laporan Berkala</h1>
<p class="sub">Objek laporan dibuat terpusat melalui <code>ReportFactory::createReport()</code>.</p>

<?php if ($forbidden): ?>
    <div class="alert bad">
        <strong>Akses ditolak.</strong> Peran Anda tidak memiliki izin <code>report.view</code>.
    </div>
<?php else: ?>
    <div class="card report-list-card">
        <h2>Daftar Laporan</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Judul</th><th>Periode</th><th>Dibuat oleh</th><th>Waktu</th><th>Status Ekspor</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($reports as $r): ?>
                    <tr>
                        <td><?= $e($r['id_report']) ?></td>
                        <td><?= $e($r['title']) ?></td>
                        <td><?= $e($r['period']) ?></td>
                        <td><?= $e($r['generatedBy']) ?></td>
                        <td><?= $e($r['generatedAt']) ?></td>
                        <td style="white-space:normal; min-width:200px">
                            <?php foreach ($exports[$r['id_report']] ?? [] as $x): ?>
                                <span class="badge <?= $x['success'] ? 'ok' : 'bad' ?>" title="<?= $e($x['message']) ?>">
                                    <?= $e($x['format']) ?> · <?= $e(number_format($x['bytes'])) ?> B
                                </span>
                            <?php endforeach; ?>
                        </td>
                        <td><a class="btn" href="?action=report&amp;preview=<?= urlencode($r['id_report']) ?>">Pratinjau</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($preview): ?>
        <div class="card">

            <h2>Pratinjau: <?= $e($preview['title']) ?> <span class="sub">(<?= $e($preview['id']) ?>)</span></h2>
            <div class="table-wrap">
                <?= $preview['html'] /* sudah di-escape di Report::export('html') */ ?>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
</main>
<footer>PRD Progress II — Arsitektur MVC 19 File PHP · Perancangan Aplikasi Dinamis</footer>
</body>
</html>
