<?php

namespace App\Enums;

enum SourceType: string
{
    case Fakultas = 'FAKULTAS';
    case Asrama = 'ASRAMA';
    case Kantin = 'KANTIN';

    public function label(): string
    {
        return match ($this) {
            self::Fakultas => 'Fakultas',
            self::Asrama => 'Asrama',
            self::Kantin => 'Kantin',
        };
    }
}
