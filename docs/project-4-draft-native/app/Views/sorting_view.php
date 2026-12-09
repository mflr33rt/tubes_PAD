<?php
/**
 * File 27 — app/Views/sorting_view.php
 * Form hasil pemilahan di TPS + tabel Recovery Rate & status residu.
 */
require __DIR__ . '/layout/header.php';
?>
<header class="page-header">
    <div>
        <h1>Pemilahan Sampah</h1>
        <p>Catat hasil pemilahan di TPS. Muatan TPS berkurang sebesar total input (terpilah + residu).</p>
    </div>
</header>

<div class="stack">
<div class="split">
    <?php if ($can('sorting.create')): ?>
        <section class="card" aria-labelledby="judul-form">
            <header><h2 id="judul-form">Catat Hasil Pemilahan</h2></header>
            <form class="form" method="post" action="?action=sorting">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <div class="field-row">
                    <div class="field">
                        <label for="id_collection_point">TPS</label>
                        <select id="id_collection_point" name="id_collection_point" required>
                            <option value="">Pilih TPS…</option>
                            <?php foreach ($points as $p): ?>
                                <option value="<?= $e($p['id_collection_point']) ?>"><?= $e($p['name']) ?> — muatan <?= $e($kg($p['currentLoadKg'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="waste_type">Jenis material</label>
                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih…</option>
                            <?php foreach ($wasteTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <fieldset>
                    <legend>Hasil pemilahan</legend>
                    <div class="field-row">
                        <div class="field">
                            <label for="weight_kg">Terpilah (kg)</label>
                            <input type="number" id="weight_kg" name="weight_kg" min="0" step="0.1" inputmode="decimal" required>
                            <span class="hint">Bisa dimanfaatkan / dijual</span>
                        </div>
                        <div class="field">
                            <label for="rejected_kg">Residu (kg)</label>
                            <input type="number" id="rejected_kg" name="rejected_kg" min="0" step="0.1" inputmode="decimal" required>
                            <span class="hint">Alert bila &gt; <?= $e($pct($residualThreshold, 0)) ?> dari input</span>
                        </div>
                    </div>
                </fieldset>
                <button class="btn btn--primary" type="submit">Simpan pemilahan</button>
            </form>
        </section>
    <?php endif; ?>

    <aside class="card" aria-labelledby="judul-rumus">
        <header><h2 id="judul-rumus">Cara Membaca</h2></header>
        <dl>
            <dt><strong>Recovery Rate</strong></dt>
            <dd>Terpilah ÷ (terpilah + residu) × 100%. Makin tinggi makin banyak material yang bisa dimanfaatkan.</dd>
            <dt><strong>Residu</strong></dt>
            <dd>Bagian yang tidak bisa dimanfaatkan. Bila di atas <?= $e($pct($residualThreshold, 0)) ?>, kualitas pemilahan di sumber perlu diperiksa.</dd>
        </dl>
    </aside>
</div>

<section class="card" aria-labelledby="judul-riwayat">
    <header><h2 id="judul-riwayat">Riwayat Pemilahan</h2></header>
    <div class="table-wrap">
        <table>
            <caption><?= count($sortings) ?> batch pemilahan, terbaru di atas</caption>
            <thead>
                <tr>
                    <th scope="col">ID</th><th scope="col">Waktu</th><th scope="col">TPS</th><th scope="col">Material</th>
                    <th scope="col" class="num">Terpilah</th><th scope="col" class="num">Residu</th>
                    <th scope="col" class="num">Recovery</th><th scope="col">Status Residu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sortings as $s): ?>
                    <tr>
                        <th scope="row">#<?= $e($s['id_sorting']) ?></th>
                        <td><time datetime="<?= $e($s['timestamp']) ?>"><?= $e($s['timestamp']) ?></time></td>
                        <td><?= $e($pointNames[$s['id_collection_point']] ?? '-') ?></td>
                        <td><?= $e($s['wasteLabel']) ?></td>
                        <td class="num"><?= $e($kg($s['weightKg'])) ?></td>
                        <td class="num"><?= $e($kg($s['rejectedKg'])) ?></td>
                        <td class="num"><?= $e($pct($s['recoveryRate'], 2)) ?></td>
                        <td>
                            <span class="badge <?= $s['residualAlert'] ? 'badge--warn' : 'badge--ok' ?>">
                                <?= $s['residualAlert'] ? 'Alert' : 'Normal' ?> · <?= $e($pct($s['residualRate'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
