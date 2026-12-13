<?php

namespace App\Support;

class PhoneFormat
{
    /** Yalnızca rakamlar. */
    public static function digits(mixed $phone): string
    {
        return preg_replace('/[^0-9]/', '', (string) $phone);
    }

    /** Türkiye numaralarını 0XXX XXX XX XX biçiminde gösterir; diğerlerini +rakam olarak. */
    public static function display(mixed $phone): string
    {
        $digits = self::digits($phone);
        if (preg_match('/^90(\d{3})(\d{3})(\d{2})(\d{2})$/', $digits, $m)) {
            return "0{$m[1]} {$m[2]} {$m[3]} {$m[4]}";
        }

        return $digits === '' ? '' : '+'.$digits;
    }
}
