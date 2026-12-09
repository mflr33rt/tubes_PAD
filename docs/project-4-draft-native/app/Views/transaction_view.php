<?php
/**
 * File 28 — app/Views/transaction_view.php
 * Form transaksi material daur ulang dengan vendor berizin + riwayat transaksi.
 */
require __DIR__ . '/layout/header.php';
?>
<header class="page-header">
    <div>
        <h1>Transaksi Vendor</h1>
        <p>Jual-beli material daur ulang. Limbah B3 dan vendor tanpa izin otomatis ditolak.</p>
    </div>
</header>

<div class="stack">
<div class="split">
    <?php if ($can('transaction.create')): ?>
        <section class="card" aria-labelledby="judul-form">
            <header><h2 id="judul-form">Catat Transaksi</h2></header>
            <form class="form" method="post" action="?action=transaction">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <div class="field">
                    <label for="id_vendor">Vendor</label>
                    <select id="id_vendor" name="id_vendor" required>
                        <option value="">Pilih vendor…</option>
                        <?php foreach ($vendors as $v): ?>
                            <option value="<?= $e($v['id_vendor']) ?>"><?= $e($v['name']) ?><?= $v['isLicensed'] ? '' : ' (belum berizin)' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="type">Jenis transaksi</label>
                        <select id="type" name="type" required>
                            <?php foreach ($trxTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="waste_type">Material</label>
                        <select id="waste_type" name="waste_type" required>
                            <option value="">Pilih…</option>
                            <?php foreach ($wasteTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="weight_kg">Berat (kg)</label>
                        <input type="number" id="weight_kg" name="weight_kg" min="0.1" step="0.1" inputmode="decimal" required>
                    </div>
                    <div class="field">
                        <label for="unit_price">Harga per kg (Rp)</label>
                        <input type="number" id="unit_price" name="unit_price" min="0" step="100" inputmode="numeric" required>
                    </div>
                </div>
                <button class="btn btn--primary" type="submit">Simpan transaksi</button>
            </form>
        </section>
    <?php endif; ?>

    <aside class="card metric metric--green" aria-labelledby="judul-er">
        <p class="label" id="judul-er">Total Economic Recovery</p>
        <p class="value"><?= $e($rp($economicRecovery)) ?></p>
        <p class="note">Jumlah (berat × harga per kg) dari seluruh transaksi yang valid.</p>
    </aside>
</div>

<section class="card" aria-labelledby="judul-riwayat">
    <header><h2 id="judul-riwayat">Riwayat Transaksi</h2></header>
    <div class="table-wrap">
        <table>
            <caption><?= count($transactions) ?> transaksi, terbaru di atas</caption>
            <thead>
                <tr>
                    <th scope="col">ID</th><th scope="col">Vendor</th><th scope="col">Jenis</th><th scope="col">Material</th>
                    <th scope="col" class="num">Berat</th><th scope="col" class="num">Harga/kg</th>
                    <th scope="col" class="num">Total</th><th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <th scope="row">#<?= $e($t['id_transaction']) ?></th>
                        <td><?= $e($vendorNames[$t['id_vendor']] ?? '-') ?></td>
                        <td><?= $e($t['type']) ?></td>
                        <td><?= $e($t['wasteLabel']) ?></td>
                        <td class="num"><?= $e($kg($t['weightKg'])) ?></td>
                        <td class="num"><?= $e($rp($t['unitPrice'])) ?></td>
                        <td class="num"><?= $t['isValid'] ? $e($rp($t['totalAmount'])) : '—' ?></td>
                        <td><span class="badge <?= $t['isValid'] ? 'badge--ok' : 'badge--bad' ?>"><?= $t['isValid'] ? 'Valid' : 'Ditolak (B3)' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
