<?php

/*
 * Format angka gaya Indonesia untuk tampilan (dipakai di Blade).
 */

if (! function_exists('kg')) {
    function kg(?float $value, int $decimals = 2): string
    {
        return number_format((float) $value, $decimals, ',', '.').' kg';
    }
}

if (! function_exists('pct')) {
    function pct(?float $value, int $decimals = 1): string
    {
        return $value === null ? '–' : number_format($value, $decimals, ',', '.').'%';
    }
}

if (! function_exists('rp')) {
    function rp(?float $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('num')) {
    /** Angka tanpa satuan, mis. untuk KPI yang satuannya ditulis terpisah. */
    function num(?float $value, int $decimals = 1): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }
}
