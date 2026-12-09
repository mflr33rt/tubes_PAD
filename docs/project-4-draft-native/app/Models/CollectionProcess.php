<?php
/**
 * File 6 — app/Models/CollectionProcess.php
 * Aktivitas pengumpulan sampah dari sumber ke TPS.
 * Mengembalikan log status berupa string — TIDAK melakukan echo.
 */

declare(strict_types=1);

class CollectionProcess extends BaseModel
{
    private int $id_collection;
    private int $id_collection_point;
    private int $id_user;
    private int $id_source;
    private DateTimeImmutable $timestamp;
    private float $weightKg;
    private WasteType $wasteType;
    private string $status = 'PENDING';

    public function __construct(
        int $id_collection,
        int $id_collection_point,
        int $id_user,
        int $id_source,
        float $weightKg,
        WasteType $wasteType,
        ?DateTimeImmutable $timestamp = null
    ) {
        $this->id_collection       = $id_collection;
        $this->id_collection_point = $id_collection_point;
        $this->id_user             = $id_user;
        $this->id_source           = $id_source;
        $this->weightKg            = $weightKg;
        $this->wasteType           = $wasteType;
        $this->timestamp           = $timestamp ?? new DateTimeImmutable();
    }

    public function getId(): int                    { return $this->id_collection; }
    public function getCollectionPointId(): int     { return $this->id_collection_point; }
    public function getUserId(): int                { return $this->id_user; }
    public function getSourceId(): int              { return $this->id_source; }
    public function getTimestamp(): DateTimeImmutable { return $this->timestamp; }
    public function getWeightKg(): float            { return $this->weightKg; }
    public function getWasteType(): WasteType       { return $this->wasteType; }
    public function getStatus(): string             { return $this->status; }

    /** Validasi: berat harus positif (> 0 kg). */
    public function validate(): bool
    {
        return $this->weightKg > 0;
    }

    /**
     * Memproses pengumpulan ke TPS tujuan dan mengembalikan log status.
     */
    public function process(CollectionPoint $point): string
    {
        if (!$this->validate()) {
            $this->status = 'DITOLAK';
            return sprintf('[#%d] DITOLAK — berat %.2f kg tidak valid (harus > 0 kg).', $this->id_collection, $this->weightKg);
        }
        if ($point->getId() !== $this->id_collection_point) {
            $this->status = 'DITOLAK';
            return sprintf('[#%d] DITOLAK — TPS tujuan tidak sesuai.', $this->id_collection);
        }
        if (!$point->addLoad($this->weightKg)) {
            $this->status = 'DITOLAK';
            return sprintf('[#%d] DITOLAK — kapasitas %s tidak mencukupi (%.2f kg).', $this->id_collection, $point->getName(), $this->weightKg);
        }
        $this->status = 'BERHASIL';
        return sprintf(
            '[#%d] BERHASIL — %.2f kg %s masuk ke %s (utilisasi %.2f%%).',
            $this->id_collection,
            $this->weightKg,
            $this->wasteType->label(),
            $point->getName(),
            $point->getUtilizationRate()
        );
    }

    public function toArray(): array
    {
        return [
            'id_collection'       => $this->id_collection,
            'id_collection_point' => $this->id_collection_point,
            'id_user'             => $this->id_user,
            'id_source'           => $this->id_source,
            'timestamp'           => $this->timestamp->format('Y-m-d H:i'),
            'weightKg'            => $this->weightKg,
            'wasteType'           => $this->wasteType->value,
            'wasteLabel'          => $this->wasteType->label(),
            'status'              => $this->status,
        ];
    }
}
