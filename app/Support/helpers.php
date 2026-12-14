<?php

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi mata uang Rupiah. Contoh: rupiah(20000000) -> "Rp20.000.000".
     */
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp'.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('percent')) {
    /**
     * Persentase capaian (dibatasi 0-100) untuk progress bar.
     */
    function percent(int|float|string|null $value, int|float|string|null $target): int
    {
        $target = (float) $target;

        if ($target <= 0) {
            return 0;
        }

        return (int) max(0, min(100, floor(((float) $value / $target) * 100)));
    }
}
