<?php
declare(strict_types=1);

/** Jenis unit sumber sampah di kampus. */
enum SourceType: string
{
    case FAKULTAS     = 'Fakultas';
    case ASRAMA       = 'Asrama';
    case KANTIN       = 'Kantin';
    case PERPUSTAKAAN = 'Perpustakaan';
}
