<?php

namespace App\Support;

class Phone
{
    /**
     * Digits for a wa.me link from however the number was typed: Arabic-Indic
     * digits, spaces, "+", a "00" prefix, or a local Egyptian 01… number.
     */
    public static function whatsapp(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', strtr((string) $phone, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]));

        if (str_starts_with($digits, '00')) {
            return substr($digits, 2);
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            return '2'.$digits;
        }

        return $digits;
    }
}
