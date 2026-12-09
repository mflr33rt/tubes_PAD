<?php
/**
 * File 9 — app/Models/Transaction.php
 * Transaksi penjualan material daur ulang ke vendor.
 * Rumus TI: Economic Recovery (Rp) = weightKg × unitPrice
 */

declare(strict_types=1);

class Transaction extends BaseModel
{
    private int $id_transaction;
    private int $id_user;
    private int $id_vendor;
    private WasteType $wasteType;
    private float $weightKg;
    private float $unitPrice;
    private TransactionType $type;
    private DateTimeImmutable $createdAt;

    public function __construct(
        int $id_transaction,
        int $id_user,
        int $id_vendor,
        WasteType $wasteType,
        float $weightKg,
        float $unitPrice,
        TransactionType $type = TransactionType::JUAL
    ) {
        $this->id_transaction = $id_transaction;
        $this->id_user        = $id_user;
        $this->id_vendor      = $id_vendor;
        $this->wasteType      = $wasteType;
        $this->weightKg       = $weightKg;
        $this->unitPrice      = $unitPrice;
        $this->type           = $type;
        $this->createdAt      = new DateTimeImmutable();
    }

    public function getId(): int              { return $this->id_transaction; }
    public function getUserId(): int          { return $this->id_user; }
    public function getVendorId(): int        { return $this->id_vendor; }
    public function getWasteType(): WasteType { return $this->wasteType; }
    public function getWeightKg(): float      { return $this->weightKg; }
    public function getUnitPrice(): float     { return $this->unitPrice; }
    public function getType(): TransactionType { return $this->type; }

    public function getTotalAmount(): float
    {
        return round($this->weightKg * $this->unitPrice, 2);
    }

    public function validate(): bool
    {
        // Limbah B3 tidak boleh diperjualbelikan melalui skema ini.
        return $this->weightKg > 0
            && $this->unitPrice >= 0
            && $this->wasteType !== WasteType::HAZARDOUS;
    }

    public function toArray(): array
    {
        return [
            'id_transaction' => $this->id_transaction,
            'id_user'        => $this->id_user,
            'id_vendor'      => $this->id_vendor,
            'wasteType'      => $this->wasteType->value,
            'wasteLabel'     => $this->wasteType->label(),
            'weightKg'       => $this->weightKg,
            'unitPrice'      => $this->unitPrice,
            'type'           => $this->type->value,
            'totalAmount'    => $this->getTotalAmount(),
            'createdAt'      => $this->createdAt->format('Y-m-d H:i'),
            'isValid'        => $this->validate(),
        ];
    }
}
