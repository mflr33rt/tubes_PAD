<?php
/**
 * File 26 — app/Views/collection_view.php
 * Form pencatatan pengumpulan sampah dari sumber ke TPS + riwayat & log status.
 */
require __DIR__ . '/layout/header.php';
?>
<header class="page-header">
    <div>
        <h1>Pengumpulan Sampah</h1>
        <p>Catat sampah yang diangkut dari sumber ke TPS. Berat harus &gt; 0 kg dan tidak melebihi sisa kapasitas TPS.</p>
    </div>
</header>

<div class="stack">
<div class="split">
    <?php if ($can('collection.create')): ?>
        <section class="card" aria-labelledby="judul-form">
            <header><h2 id="judul-form">Catat Pengumpulan</h2></header>
            <form class="form" method="post" action="?action=collection">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <div class="field">
                    <label for="id_source">Sumber sampah</label>
                    <select id="id_source" name="id_source" required>
                        <option value="">Pilih sumber…</option>
                        <?php foreach ($sources as $s): ?>
                            <option value="<?= $e($s['id_source']) ?>"><?= $e($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="id_collection_point">TPS tujuan</label>
                    <select id="id_collection_point" name="id_collection_point" required>
                        <option value="">Pilih TPS…</option>
                        <?php foreach ($points as $p): ?>
                            <option value="<?= $e($p['id_collection_point']) ?>" <?= $p['isActive'] ? '' : 'disabled' ?>>
                                <?= $e($p['name']) ?> — sisa <?= $e($kg($p['remainingKg'])) ?><?= $p['isActive'] ? '' : ' (nonaktif)' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="waste_type">Jenis sampah</label>
                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih…</option>
                            <?php foreach ($wasteTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="weight_kg">Berat (kg)</label>
                        <input type="number" id="weight_kg" name="weight_kg" min="0.1" step="0.1" inputmode="decimal" required>
                    </div>
                </div>
                <button class="btn btn--primary" type="submit">Simpan pengumpulan</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="card" aria-labelledby="judul-log">
        <header>
            <h2 id="judul-log">Log Status Proses</h2>
            <p>Termasuk pengumpulan yang ditolak</p>
        </header>
        <ul class="log">
            <?php foreach ($logs as $log): ?>
                <li><?= $e($log) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<section class="card" aria-labelledby="judul-riwayat">
    <header><h2 id="judul-riwayat">Riwayat Pengumpulan Berhasil</h2></header>
    <div class="table-wrap">
        <table>
            <caption><?= count($collections) ?> pengumpulan tercatat, terbaru di atas</caption>
            <thead>
                <tr>
                    <th scope="col">ID</th><th scope="col">Waktu</th><th scope="col">Sumber</th>
                    <th scope="col">TPS</th><th scope="col">Jenis</th><th scope="col" class="num">Berat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($collections as $c): ?>
                    <tr>
                        <th scope="row">#<?= $e($c['id_collection']) ?></th>
                        <td><time datetime="<?= $e($c['timestamp']) ?>"><?= $e($c['timestamp']) ?></time></td>
                        <td><?= $e($sourceNames[$c['id_source']] ?? '-') ?></td>
                        <td><?= $e($pointNames[$c['id_collection_point']] ?? '-') ?></td>
                        <td><?= $e($c['wasteLabel']) ?></td>
                        <td class="num"><?= $e($kg($c['weightKg'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
