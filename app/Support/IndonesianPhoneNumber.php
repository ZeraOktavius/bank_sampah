<?php

namespace App\Support;

/**
 * Menyeragamkan nomor HP Indonesia ke format lokal 08xxxxxxxxxx.
 * Contoh: +62 812-3456-7890 menjadi 081234567890.
 */
class IndonesianPhoneNumber
{
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $digits = preg_replace('/\\D+/', '', $value) ?? '';

        // Jika input berisi huruf atau karakter non-nomor lain, biarkan
        // agar validasi regex dapat menolaknya dengan pesan yang sesuai.
        if ($digits === '') {
            return $value;
        }

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }
}
