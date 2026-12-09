<?php
/**
 * File 1 — config/Enums.php
 * Enumerasi standar sistem (PHP 8.1+ backed enums).
 */

declare(strict_types=1);

enum Role: string
{
    case ADMIN     = 'ADMIN';
    case COLLECTOR = 'COLLECTOR';
    case SORTER    = 'SORTER';
    case MANAGER   = 'MANAGER';
    case AUDITOR   = 'AUDITOR';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN     => 'Administrator',
            self::COLLECTOR => 'Petugas Pengumpul',
            self::SORTER    => 'Petugas Pemilah',
            self::MANAGER   => 'Manajer Lingkungan',
            self::AUDITOR   => 'Auditor',
        };
    }
}

enum WasteType: string
{
    case ORGANIC   = 'ORGANIC';
    case PLASTIC   = 'PLASTIC';
    case PAPER     = 'PAPER';
    case GLASS     = 'GLASS';
    case METAL     = 'METAL';
    case HAZARDOUS = 'HAZARDOUS';
    case OTHER     = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::ORGANIC   => 'Organik',
            self::PLASTIC   => 'Plastik',
            self::PAPER     => 'Kertas',
            self::GLASS     => 'Kaca',
            self::METAL     => 'Logam',
            self::HAZARDOUS => 'B3 (Berbahaya)',
            self::OTHER     => 'Lainnya',
        };
    }
}

enum SourceType: string
{
    case FAKULTAS = 'FAKULTAS';
    case ASRAMA   = 'ASRAMA';
    case KANTIN   = 'KANTIN';

    public function label(): string
    {
        return match ($this) {
            self::FAKULTAS => 'Fakultas',
            self::ASRAMA   => 'Asrama',
            self::KANTIN   => 'Kantin',
        };
    }
}

enum VendorType: string
{
    case PENGECER          = 'PENGECER';
    case PABRIK_DAUR_ULANG = 'PABRIK_DAUR_ULANG';

    public function label(): string
    {
        return match ($this) {
            self::PENGECER          => 'Pengecer / Pengepul',
            self::PABRIK_DAUR_ULANG => 'Pabrik Daur Ulang',
        };
    }
}

enum TransactionType: string
{
    case JUAL = 'JUAL';
    case BELI = 'BELI';

    public function label(): string
    {
        return match ($this) {
            self::JUAL => 'Jual',
            self::BELI => 'Beli',
        };
    }
}
