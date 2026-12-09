<?php
declare(strict_types=1);

/** Kontrak: objek yang bisa dilaporkan harus punya ringkasan teks. */
interface Reportable
{
    public function getSummary(): string;
}
