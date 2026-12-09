<?php
declare(strict_types=1);

/** Peran user sesuai PRD: Admin, Collector, Sorter, Manager, Auditor. */
enum Role: string
{
    case ADMIN     = 'Admin';
    case COLLECTOR = 'Collector';
    case SORTER    = 'Sorter';
    case MANAGER   = 'Manager';
    case AUDITOR   = 'Auditor';
}
