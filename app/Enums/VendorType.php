<?php

namespace App\Enums;

enum VendorType: string
{
    case Pengecer = 'PENGECER';
    case PabrikDaurUlang = 'PABRIK_DAUR_ULANG';

    public function label(): string
    {
        return match ($this) {
            self::Pengecer => 'Pengecer / Pengepul',
            self::PabrikDaurUlang => 'Pabrik Daur Ulang',
        };
    }
}
