<?php

namespace App\Enums;

enum TransactionType: string
{
    case Jual = 'JUAL';
    case Beli = 'BELI';

    public function label(): string
    {
        return match ($this) {
            self::Jual => 'Jual ke vendor',
            self::Beli => 'Beli dari vendor',
        };
    }
}
