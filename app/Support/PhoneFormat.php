<?php

namespace App\Support;

class PhoneFormat
{
    /** Yalnızca rakamlar. */
    public static function digits(mixed $phone): string
    {
        return preg_replace('/[^0-9]/', '', (string) $phone);
    }

    /** tel: ve wa.me için 90 ile başlayan uluslararası rakamlar. */
    public static function intl(mixed $phone): string
    {
        $d = static::digits($phone);

        return str_starts_with($d, '0') ? '9'.$d : (strlen($d) === 10 ? '90'.$d : $d);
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
