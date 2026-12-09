<?php
declare(strict_types=1);

/** Application state for the current PHP session (in-memory demo storage). */
final class CampusWasteState
{
    public AuthService $auth;
    public WasteManagementService $service;
    public CollectionPoint $tps;
    public Vendor $vendor;

    /** @var array<string, int> */
    private array $counters = ['C' => 0, 'P' => 0, 'T' => 0];

    public function __construct()
    {
        $this->auth = new AuthService(new InMemoryUserRepository());
        $this->service = new WasteManagementService();
        $this->auth->register('admin', 'admin123', Role::ADMIN);
        $this->auth->register('collector', 'collect123', Role::COLLECTOR);
        $this->auth->register('sorter', 'sort123', Role::SORTER);
        $this->auth->register('manager', 'manager123', Role::MANAGER);
        $this->auth->register('auditor', 'auditor123', Role::AUDITOR);

        $this->service->addSource(new Source('S01', 'Fakultas Teknik Industri', SourceType::FAKULTAS));
        $this->service->addSource(new Source('S02', 'Asrama Putra', SourceType::ASRAMA));
        $this->service->addSource(new Source('S03', 'Kantin Pusat', SourceType::KANTIN));
        $this->service->addSource(new Source('S04', 'Perpustakaan', SourceType::PERPUSTAKAAN));
        $this->tps = new CollectionPoint('TPS Utama', 6000.0);
        $this->vendor = new Vendor('V01', 'Karang Taruna Desa Sukapura');
    }

    /** Weight already classified and waiting for the sorting process. */
    private float $categorizedPendingKg = 0.0;

    public function getUncategorizedWasteKg(): float
    {
        return max(0.0, $this->tps->getCurrentLoadKg() - $this->categorizedPendingKg);
    }

    public function registerWasteCategory(Waste $waste): void
    {
        $weightKg = $waste->getWeightKg();
        $availableKg = $this->getUncategorizedWasteKg();
        if ($weightKg > $availableKg + 1e-9) {
            throw new InvalidArgumentException(sprintf(
                'Berat kategori %.2f kg melebihi sampah yang belum dikategorikan di TPS (tersedia %.2f kg).',
                $weightKg,
                $availableKg
            ));
        }

        $this->service->addWaste($waste);
        $this->categorizedPendingKg += $weightKg;
    }

    public function consumeCategorizedWeight(float $weightKg): void
    {
        $this->categorizedPendingKg = max(0.0, $this->categorizedPendingKg - $weightKg);
    }

    public function nextId(string $prefix): string
    {
        if (!isset($this->counters[$prefix])) {
            throw new InvalidArgumentException('Prefix nomor tidak dikenal.');
        }
        return sprintf('%s%03d', $prefix, ++$this->counters[$prefix]);
    }
}
