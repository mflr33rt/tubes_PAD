<?php
declare(strict_types=1);

/** Bertanggung jawab hanya untuk menampilkan output CLI. */
final class WasteView
{
    public function showCreated(Waste $waste): void
    {
        echo 'Sampah berhasil dicatat:' . PHP_EOL;
        echo $waste->getSummary() . PHP_EOL;
    }
}
