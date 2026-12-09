<?php
/**
 * File 7 — app/Models/SortingProcess.php
 * Hasil pemilahan di TPS.
 * Rumus TI: Recovery Rate (%) = (weightKg / (weightKg + rejectedKg)) × 100
 *
 * [FITUR BARU — Residual Waste Alert]
 * Ditambahkan konstanta RESIDUAL_ALERT_THRESHOLD + metode getResidualRate()
 * dan isResidualAlert(). Hanya file ini dan dashboard_view.php yang diubah.
 */

declare(strict_types=1);

class SortingProcess extends BaseModel
{
    /** Ambang batas residu (%) yang memicu peringatan. */
    public const RESIDUAL_ALERT_THRESHOLD = 30.0;

    private int $id_sorting;
    private int $id_collection_point;
    private DateTimeImmutable $timestamp;
    private WasteType $wasteType;
    private float $weightKg;    // berat terpilah (dapat dimanfaatkan)
    private float $rejectedKg;  // residu

    public function __construct(
        int $id_sorting,
        int $id_collection_point,
        WasteType $wasteType,
        float $weightKg,
        float $rejectedKg,
        ?DateTimeImmutable $timestamp = null
    ) {
        $this->id_sorting          = $id_sorting;
        $this->id_collection_point = $id_collection_point;
        $this->wasteType           = $wasteType;
        $this->weightKg            = $weightKg;
        $this->rejectedKg          = $rejectedKg;
        $this->timestamp           = $timestamp ?? new DateTimeImmutable();
    }

    public function getId(): int                      { return $this->id_sorting; }
    public function getCollectionPointId(): int       { return $this->id_collection_point; }
    public function getTimestamp(): DateTimeImmutable { return $this->timestamp; }
    public function getWasteType(): WasteType         { return $this->wasteType; }
    public function getWeightKg(): float              { return $this->weightKg; }
    public function getRejectedKg(): float            { return $this->rejectedKg; }
    public function getTotalInputKg(): float          { return $this->weightKg + $this->rejectedKg; }

    public function getRecoveryRate(): float
    {
        return $this->percent($this->weightKg, $this->getTotalInputKg());
    }

    // ---- Residual Waste Alert ----
    public function getResidualRate(): float
    {
        return $this->percent($this->rejectedKg, $this->getTotalInputKg());
    }

    public function isResidualAlert(): bool
    {
        return $this->getResidualRate() > self::RESIDUAL_ALERT_THRESHOLD;
    }

    public function validate(): bool
    {
        return $this->weightKg >= 0 && $this->rejectedKg >= 0 && $this->getTotalInputKg() > 0;
    }

    public function toArray(): array
    {
        return [
            'id_sorting'          => $this->id_sorting,
            'id_collection_point' => $this->id_collection_point,
            'timestamp'           => $this->timestamp->format('Y-m-d H:i'),
            'wasteType'           => $this->wasteType->value,
            'wasteLabel'          => $this->wasteType->label(),
            'weightKg'            => $this->weightKg,
            'rejectedKg'          => $this->rejectedKg,
            'recoveryRate'        => $this->getRecoveryRate(),
            'residualRate'        => $this->getResidualRate(),
            'residualAlert'       => $this->isResidualAlert(),
        ];
    }
}
