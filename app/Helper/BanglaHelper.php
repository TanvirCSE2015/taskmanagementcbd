<?php

namespace App\Helper;

class BanglaHelper
{
    public static function en2bn(int|float|string $number): string
    {
        return strtr((string) $number, [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯',
        ]);
    }
}
