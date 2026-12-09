<?php
/**
 * File 2 — app/Models/BaseModel.php
 * Pilar ABSTRAKSI: kontrak yang wajib dipenuhi seluruh Model.
 * Model tidak boleh melakukan echo / print — hanya mengelola data & aturan bisnis.
 */

declare(strict_types=1);

abstract class BaseModel
{
    /** Memastikan state objek valid sesuai aturan bisnis. */
    abstract public function validate(): bool;

    /** Representasi array untuk dikirim ke View / laporan. */
    abstract public function toArray(): array;

    /** Helper bersama untuk pembulatan persentase. */
    protected function percent(float $part, float $whole): float
    {
        return $whole > 0 ? round(($part / $whole) * 100, 2) : 0.0;
    }
}
