<?php

if (!function_exists('asset_versioned')) {
    function asset_versioned(string $path): string
    {
        $fullPath = public_path($path);

        if (file_exists($fullPath)) {
            $version = filemtime($fullPath);
            return asset($path) . '?v=' . $version;
        }

        return asset($path);
    }
    if (!function_exists('numbersFormat')) {
        function numbersFormat($number): string
        {
            $suffixes = [
                1000000000000 => 'T',
                1000000000    => 'B',
                1000000       => 'M',
                1000          => 'K',
            ];

            foreach ($suffixes as $threshold => $suffix) {
                if ($number >= $threshold) {
                    $formatted = $number / $threshold;
                    return number_format($formatted, 1) . $suffix;
                }
            }

            return (string) $number;
        }
    }
}
