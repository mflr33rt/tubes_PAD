<?php
/**
 * File 8 — app/Models/Vendor.php
 * Mitra pengumpul eksternal (mis. Karang Taruna Desa Sukapura).
 */

declare(strict_types=1);

class Vendor extends BaseModel
{
    private int $id_vendor;
    private string $name;
    private string $contactInfo;
    private VendorType $type;
    private bool $isLicensed;

    public function __construct(int $id_vendor, string $name, string $contactInfo, VendorType $type, bool $isLicensed)
    {
        $this->id_vendor   = $id_vendor;
        $this->name        = $name;
        $this->contactInfo = $contactInfo;
        $this->type        = $type;
        $this->isLicensed  = $isLicensed;
    }

    public function getId(): int           { return $this->id_vendor; }
    public function getName(): string      { return $this->name; }
    public function getContactInfo(): string { return $this->contactInfo; }
    public function getType(): VendorType  { return $this->type; }
    public function isLicensed(): bool     { return $this->isLicensed; }

    public function setContactInfo(string $info): void { $this->contactInfo = $info; }
    public function setLicensed(bool $licensed): void  { $this->isLicensed = $licensed; }

    /** Vendor hanya boleh bertransaksi bila memiliki izin. */
    public function canTrade(): bool
    {
        return $this->isLicensed;
    }

    public function validate(): bool
    {
        return $this->id_vendor > 0 && trim($this->name) !== '';
    }

    public function toArray(): array
    {
        return [
            'id_vendor'   => $this->id_vendor,
            'name'        => $this->name,
            'contactInfo' => $this->contactInfo,
            'type'        => $this->type->value,
            'isLicensed'  => $this->isLicensed,
        ];
    }
}
