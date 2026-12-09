<?php
/**
 * File 14 — app/Services/DataStore.php
 * Penyimpanan data simulasi berbasis session (pengganti database sampai Progress IV).
 * Semua perubahan data lewat kelas ini, sehingga Controller tetap tipis dan
 * di Progress IV cukup kelas ini yang diganti dengan repository PDO + MySQL.
 */

declare(strict_types=1);

class DataStore
{
    private const KEY = 'campus_waste_store';

    public function __construct()
    {
        if (!isset($_SESSION[self::KEY])) {
            $this->reset();
        }
    }

    // ---------- Akses data ----------

    /** @return Source[] */
    public function sources(): array          { return $_SESSION[self::KEY]['sources']; }
    /** @return CollectionPoint[] */
    public function points(): array           { return $_SESSION[self::KEY]['points']; }
    /** @return Vendor[] */
    public function vendors(): array          { return $_SESSION[self::KEY]['vendors']; }
    /** @return CollectionProcess[] hanya yang berhasil */
    public function collections(): array      { return $_SESSION[self::KEY]['collections']; }
    /** @return SortingProcess[] */
    public function sortings(): array         { return $_SESSION[self::KEY]['sortings']; }
    /** @return Transaction[] */
    public function transactions(): array     { return $_SESSION[self::KEY]['transactions']; }
    /** @return string[] log status tiap proses pengumpulan (terbaru di atas) */
    public function collectionLogs(): array   { return array_reverse($_SESSION[self::KEY]['collectionLogs']); }

    public function findSource(int $id): ?Source           { return $this->find($this->sources(), $id); }
    public function findPoint(int $id): ?CollectionPoint    { return $this->find($this->points(), $id); }
    public function findVendor(int $id): ?Vendor            { return $this->find($this->vendors(), $id); }

    private function find(array $list, int $id): ?object
    {
        foreach ($list as $item) {
            if ($item->getId() === $id) {
                return $item;
            }
        }
        return null;
    }

    private function nextId(string $collection, int $start): int
    {
        $ids = array_map(static fn($x) => $x->getId(), $_SESSION[self::KEY][$collection]);
        return $ids ? max($ids) + 1 : $start;
    }

    // ---------- Operasional ----------

    /** Mencatat pengumpulan sampah ke TPS. Mengembalikan [berhasil, pesan]. */
    public function addCollection(int $userId, int $sourceId, int $pointId, WasteType $type, float $weightKg): array
    {
        $point = $this->findPoint($pointId);
        if (!$this->findSource($sourceId) || !$point) {
            return [false, 'Sumber atau TPS tidak ditemukan.'];
        }
        if (!$point->isActive()) {
            return [false, "{$point->getName()} sedang tidak aktif."];
        }

        $process = new CollectionProcess($this->nextCollectionId(), $pointId, $userId, $sourceId, $weightKg, $type);
        $log = $process->process($point);
        $_SESSION[self::KEY]['collectionLogs'][] = $log;
        $_SESSION[self::KEY]['lastCollectionId'] = $process->getId();

        if ($process->getStatus() !== 'BERHASIL') {
            return [false, $log];
        }
        $_SESSION[self::KEY]['collections'][] = $process;
        return [true, $log];
    }

    /** ID pengumpulan ikut menghitung proses yang ditolak agar log tetap unik. */
    private function nextCollectionId(): int
    {
        return ($_SESSION[self::KEY]['lastCollectionId'] ?? 100) + 1;
    }

    /** Mencatat hasil pemilahan; muatan TPS berkurang sebesar total input. */
    public function addSorting(int $pointId, WasteType $type, float $sortedKg, float $rejectedKg): array
    {
        $point = $this->findPoint($pointId);
        if (!$point) {
            return [false, 'TPS tidak ditemukan.'];
        }

        $sorting = new SortingProcess($this->nextId('sortings', 201), $pointId, $type, $sortedKg, $rejectedKg);
        if (!$sorting->validate()) {
            return [false, 'Berat terpilah dan residu tidak boleh negatif, dan totalnya harus lebih dari 0 kg.'];
        }
        if ($sorting->getTotalInputKg() > $point->getCurrentLoadKg()) {
            return [false, sprintf('Total input %.1f kg melebihi muatan %s saat ini (%.1f kg).',
                $sorting->getTotalInputKg(), $point->getName(), $point->getCurrentLoadKg())];
        }

        $point->removeLoad($sorting->getTotalInputKg());
        $_SESSION[self::KEY]['sortings'][] = $sorting;

        $msg = sprintf('Pemilahan #%d tersimpan: recovery rate %.2f%%.', $sorting->getId(), $sorting->getRecoveryRate());
        if ($sorting->isResidualAlert()) {
            $msg .= sprintf(' Peringatan: residu %.2f%% melebihi ambang %.0f%%.', $sorting->getResidualRate(), SortingProcess::RESIDUAL_ALERT_THRESHOLD);
        }
        return [true, $msg];
    }

    /** Mencatat transaksi material ke vendor berizin. */
    public function addTransaction(int $userId, int $vendorId, WasteType $type, float $weightKg, float $unitPrice, TransactionType $trxType): array
    {
        $vendor = $this->findVendor($vendorId);
        if (!$vendor) {
            return [false, 'Vendor tidak ditemukan.'];
        }
        if (!$vendor->canTrade()) {
            return [false, "{$vendor->getName()} belum memiliki izin, transaksi tidak dapat dicatat."];
        }

        $trx = new Transaction($this->nextId('transactions', 301), $userId, $vendorId, $type, $weightKg, $unitPrice, $trxType);
        if (!$trx->validate()) {
            return [false, $type === WasteType::HAZARDOUS
                ? 'Limbah B3 tidak boleh diperjualbelikan melalui sistem ini.'
                : 'Berat harus lebih dari 0 kg dan harga tidak boleh negatif.'];
        }

        $_SESSION[self::KEY]['transactions'][] = $trx;
        return [true, sprintf('Transaksi #%d tersimpan: Rp %s.', $trx->getId(), number_format($trx->getTotalAmount(), 0, ',', '.'))];
    }

    // ---------- Master data ----------

    public function addSource(string $name, SourceType $type, string $address, string $contact): array
    {
        $source = new Source($this->nextId('sources', 1), $name, $type, $address, $contact);
        if (!$source->validate()) {
            return [false, 'Nama sumber wajib diisi.'];
        }
        $_SESSION[self::KEY]['sources'][] = $source;
        return [true, "Sumber \"{$name}\" ditambahkan."];
    }

    public function addPoint(string $name, string $location, float $capacityKg): array
    {
        $point = new CollectionPoint($this->nextId('points', 1), $name, $location, $capacityKg);
        if (trim($name) === '' || !$point->validate()) {
            return [false, 'Nama TPS wajib diisi dan kapasitas harus lebih dari 0 kg.'];
        }
        $_SESSION[self::KEY]['points'][] = $point;
        return [true, "TPS \"{$name}\" ditambahkan."];
    }

    public function togglePoint(int $pointId): array
    {
        $point = $this->findPoint($pointId);
        if (!$point) {
            return [false, 'TPS tidak ditemukan.'];
        }
        $point->setActive(!$point->isActive());
        return [true, sprintf('%s kini %s.', $point->getName(), $point->isActive() ? 'aktif' : 'nonaktif')];
    }

    public function addVendor(string $name, string $contact, VendorType $type, bool $licensed): array
    {
        $vendor = new Vendor($this->nextId('vendors', 1), $name, $contact, $type, $licensed);
        if (!$vendor->validate()) {
            return [false, 'Nama vendor wajib diisi.'];
        }
        $_SESSION[self::KEY]['vendors'][] = $vendor;
        return [true, "Vendor \"{$name}\" ditambahkan."];
    }

    // ---------- Data awal ----------

    /** Mengisi ulang data simulasi (sama dengan data Progress II). */
    public function reset(): void
    {
        $points = [
            new CollectionPoint(1, 'TPS Utara', 'Belakang Gedung Karang', 500, 120),
            new CollectionPoint(2, 'TPS Selatan', 'Dekat Asrama', 400, 250),
            new CollectionPoint(3, 'TPS Kantin', 'Samping Open Library', 300, 180),
        ];
        $_SESSION[self::KEY] = [
            'sources' => [
                new Source(1, 'Fakultas Rekayasa Industri', SourceType::FAKULTAS, 'Gedung Karang', 'Bpk. Hendra'),
                new Source(2, 'Asrama Putra Telkom University', SourceType::ASRAMA, 'Komplek Asrama Blok A', 'Ibu Sari'),
                new Source(3, 'Kantin Open Library', SourceType::KANTIN, 'Area Open Library', 'Bpk. Dodi'),
            ],
            'points'  => $points,
            'vendors' => [
                new Vendor(1, 'Karang Taruna Desa Sukapura', '0812-0000-1111', VendorType::PENGECER, true),
                new Vendor(2, 'PT Daur Ulang Bandung', 'cs@dub.co.id', VendorType::PABRIK_DAUR_ULANG, true),
            ],
            'collections'    => [],
            'collectionLogs' => [],
            'sortings'       => [],
            'transactions'   => [],
        ];

        // Kasus uji Progress II tetap dipertahankan, termasuk yang sengaja ditolak.
        $uid = 2;
        foreach ([
            [1, 1, WasteType::PAPER, 45.5],
            [2, 2, WasteType::PLASTIC, 80.0],
            [3, 3, WasteType::ORGANIC, 95.0],
            [1, 1, WasteType::METAL, -5.0],   // ditolak: berat ≤ 0
            [3, 3, WasteType::OTHER, 40.0],   // ditolak: kapasitas TPS Kantin tidak cukup
            [2, 2, WasteType::GLASS, 22.0],
        ] as [$source, $point, $type, $kg]) {
            $this->addCollection($uid, $source, $point, $type, $kg);
        }

        $_SESSION[self::KEY]['sortings'] = [
            new SortingProcess(201, 1, WasteType::PAPER, 40.0, 5.5),
            new SortingProcess(202, 2, WasteType::PLASTIC, 52.0, 28.0),   // residu 35% → alert
            new SortingProcess(203, 3, WasteType::ORGANIC, 85.0, 10.0),
            new SortingProcess(204, 2, WasteType::GLASS, 20.0, 2.0),
        ];
        $_SESSION[self::KEY]['transactions'] = [
            new Transaction(301, 1, 1, WasteType::PAPER, 40.0, 2500),
            new Transaction(302, 1, 2, WasteType::PLASTIC, 52.0, 4000),
            new Transaction(303, 1, 2, WasteType::GLASS, 20.0, 1500),
            new Transaction(304, 1, 1, WasteType::HAZARDOUS, 3.0, 10000), // contoh transaksi ditolak (B3)
        ];
    }
}
