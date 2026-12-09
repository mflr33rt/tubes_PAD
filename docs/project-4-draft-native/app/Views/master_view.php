<?php
/**
 * File 29 — app/Views/master_view.php
 * Master data dalam tiga tab: Sumber Sampah, TPS, dan Vendor.
 * Form tambah hanya tampil untuk peran dengan izin masterdata.manage (Admin).
 */
require __DIR__ . '/layout/header.php';
$tabs = ['source' => 'Sumber Sampah', 'point' => 'TPS', 'vendor' => 'Vendor'];
$canManage = $can('masterdata.manage');
?>
<header class="page-header">
    <div>
        <h1>Master Data</h1>
        <p>Data acuan yang dipakai di halaman pengumpulan, pemilahan, dan transaksi.</p>
    </div>
</header>

<nav class="tabs" aria-label="Jenis master data">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="?action=master&amp;tab=<?= $key ?>" <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= $e($label) ?></a>
    <?php endforeach; ?>
</nav>

<div class="split">
    <?php if ($canManage): ?>
        <section class="card" aria-labelledby="judul-form">
            <header><h2 id="judul-form">Tambah <?= $e($tabs[$tab]) ?></h2></header>
            <form class="form" method="post" action="?action=master_save">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <input type="hidden" name="entity" value="<?= $e($tab) ?>">

                <div class="field">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" maxlength="80" required>
                </div>

                <?php if ($tab === 'source'): ?>
                    <div class="field">
                        <label for="type">Tipe sumber</label>
                        <select id="type" name="type" required>
                            <option value="">Pilih…</option>
                            <?php foreach ($sourceTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="address">Lokasi / alamat</label>
                        <input type="text" id="address" name="address" maxlength="120">
                    </div>
                    <div class="field">
                        <label for="contact">Penanggung jawab</label>
                        <input type="text" id="contact" name="contact" maxlength="80">
                    </div>
                <?php elseif ($tab === 'point'): ?>
                    <div class="field">
                        <label for="location">Lokasi</label>
                        <input type="text" id="location" name="location" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="capacity_kg">Kapasitas (kg)</label>
                        <input type="number" id="capacity_kg" name="capacity_kg" min="1" step="1" inputmode="numeric" required>
                    </div>
                <?php else: ?>
                    <div class="field">
                        <label for="type">Tipe vendor</label>
                        <select id="type" name="type" required>
                            <option value="">Pilih…</option>
                            <?php foreach ($vendorTypes as $t): ?>
                                <option value="<?= $e($t->value) ?>"><?= $e($t->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="contact">Kontak</label>
                        <input type="text" id="contact" name="contact" maxlength="80" placeholder="No. HP atau email">
                    </div>
                    <label class="checkbox"><input type="checkbox" name="licensed" value="1"> Vendor sudah memiliki izin</label>
                <?php endif; ?>

                <button class="btn btn--primary" type="submit">Simpan</button>
            </form>
        </section>
    <?php else: ?>
        <aside class="card">
            <h2>Hanya baca</h2>
            <p class="muted">Peran Anda dapat melihat master data. Penambahan data dilakukan oleh Admin.</p>
        </aside>
    <?php endif; ?>

    <section class="card" aria-labelledby="judul-daftar">
        <header><h2 id="judul-daftar">Daftar <?= $e($tabs[$tab]) ?></h2></header>
        <div class="table-wrap">
            <?php if ($tab === 'source'): ?>
                <table>
                    <caption><?= count($sources) ?> sumber sampah</caption>
                    <thead><tr><th scope="col">ID</th><th scope="col">Nama</th><th scope="col">Tipe</th><th scope="col">Lokasi</th><th scope="col">Penanggung Jawab</th></tr></thead>
                    <tbody>
                        <?php foreach ($sources as $s): ?>
                            <tr>
                                <td><?= $e($s['id_source']) ?></td>
                                <th scope="row"><?= $e($s['name']) ?></th>
                                <td><?= $e($s['typeLabel']) ?></td>
                                <td><?= $e($s['address']) ?></td>
                                <td><?= $e($s['contactPerson']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($tab === 'point'): ?>
                <table>
                    <caption><?= count($points) ?> TPS</caption>
                    <thead><tr><th scope="col">ID</th><th scope="col">Nama</th><th scope="col">Lokasi</th><th scope="col" class="num">Muatan / Kapasitas</th><th scope="col">Status</th><?php if ($canManage): ?><th scope="col"><span class="visually-hidden">Aksi</span></th><?php endif; ?></tr></thead>
                    <tbody>
                        <?php foreach ($points as $p): ?>
                            <tr>
                                <td><?= $e($p['id_collection_point']) ?></td>
                                <th scope="row"><?= $e($p['name']) ?></th>
                                <td><?= $e($p['location']) ?></td>
                                <td class="num"><?= $e($kg($p['currentLoadKg'])) ?> / <?= $e($kg($p['capacityKg'])) ?></td>
                                <td><span class="badge <?= $p['isActive'] ? 'badge--ok' : 'badge--bad' ?>"><?= $p['isActive'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                                <?php if ($canManage): ?>
                                    <td>
                                        <form method="post" action="?action=master_save">
                                            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                            <input type="hidden" name="entity" value="toggle_point">
                                            <input type="hidden" name="id_collection_point" value="<?= $e($p['id_collection_point']) ?>">
                                            <button class="btn btn--sm" type="submit"><?= $p['isActive'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <table>
                    <caption><?= count($vendors) ?> vendor</caption>
                    <thead><tr><th scope="col">ID</th><th scope="col">Nama</th><th scope="col">Tipe</th><th scope="col">Kontak</th><th scope="col">Izin</th></tr></thead>
                    <tbody>
                        <?php foreach ($vendors as $v): ?>
                            <tr>
                                <td><?= $e($v['id_vendor']) ?></td>
                                <th scope="row"><?= $e($v['name']) ?></th>
                                <td><?= $e($v['typeLabel']) ?></td>
                                <td><?= $e($v['contactInfo']) ?></td>
                                <td><span class="badge <?= $v['isLicensed'] ? 'badge--ok' : 'badge--warn' ?>"><?= $v['isLicensed'] ? 'Berizin' : 'Belum berizin' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
