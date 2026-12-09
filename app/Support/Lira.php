<?php

namespace App\Support;

class Lira
{
    public const AMOUNT_RULE = 'regex:/^(?:[1-9][0-9]{0,6}|0)(?:[.,][0-9]{1,2})?$/D';

    public static function minor(string $amount): int
    {
        [$whole, $fraction] = array_pad(preg_split('/[.,]/', $amount), 2, '0');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function input(int $minor): string
    {
        return intdiv($minor, 100).'.'.str_pad((string) ($minor % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function format(int $minor): string
    {
        $absolute = abs($minor);
        $whole = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', (string) intdiv($absolute, 100));

        return ($minor < 0 ? '−' : '').$whole.','.str_pad((string) ($absolute % 100), 2, '0', STR_PAD_LEFT).' TL';
    }
}
