<?php

if (! function_exists('normalize_phone')) {
    /** 0812-3456-789, +62 812 3456 789, 812... → 628123456789 */
    function normalize_phone(string $raw): string
    {
        $d = preg_replace('/\D+/', '', $raw);
        if ($d === '' || $d === null) {
            return '';
        }
        if (str_starts_with($d, '0')) {
            $d = '62' . substr($d, 1);
        } elseif (str_starts_with($d, '8')) {
            $d = '62' . $d;
        }
        return $d;
    }
}

if (! function_exists('is_valid_phone')) {
    function is_valid_phone(string $normalized): bool
    {
        return (bool) preg_match('/^628\d{8,12}$/', $normalized);
    }
}

if (! function_exists('format_phone')) {
    /** 628123456789 → +62 812-3456-789 */
    function format_phone(string $normalized): string
    {
        $rest = str_starts_with($normalized, '62') ? substr($normalized, 2) : $normalized;
        return '+62 ' . preg_replace('/^(\d{3})(\d{4})(\d*)$/', '$1-$2-$3', $rest);
    }
}

if (! function_exists('wa_link')) {
    function wa_link(string $normalizedPhone, string $message): string
    {
        return 'https://wa.me/' . $normalizedPhone . '?text=' . rawurlencode($message);
    }
}