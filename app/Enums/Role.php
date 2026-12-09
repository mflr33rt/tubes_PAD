<?php

namespace App\Enums;

/**
 * Peran pengguna beserta matriks hak aksesnya.
 * Hak akses dicek lewat Gate (lihat AppServiceProvider) dan middleware `can:`.
 */
enum Role: string
{
    case Admin = 'ADMIN';
    case Collector = 'COLLECTOR';
    case Sorter = 'SORTER';
    case Manager = 'MANAGER';
    case Auditor = 'AUDITOR';

    /** Semua hak akses yang dikenal sistem. */
    public const PERMISSIONS = [
        'dashboard.view',
        'collection.view', 'collection.manage',
        'sorting.view', 'sorting.manage',
        'transaction.view', 'transaction.manage',
        'masterdata.view', 'masterdata.manage',
        'report.view',
    ];

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Collector => 'Petugas Pengumpul',
            self::Sorter => 'Petugas Pemilah',
            self::Manager => 'Manajer Lingkungan',
            self::Auditor => 'Auditor',
        };
    }

    /** @return list<string> */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => self::PERMISSIONS,
            self::Collector => ['dashboard.view', 'collection.view', 'collection.manage'],
            self::Sorter => ['dashboard.view', 'sorting.view', 'sorting.manage'],
            self::Manager => ['dashboard.view', 'collection.view', 'sorting.view', 'transaction.view',
                'transaction.manage', 'masterdata.view', 'report.view'],
            self::Auditor => ['dashboard.view', 'collection.view', 'sorting.view', 'transaction.view',
                'masterdata.view', 'report.view'],
        };
    }

    public function can(string $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }
}
