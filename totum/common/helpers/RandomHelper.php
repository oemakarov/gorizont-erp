<?php

namespace totum\common\helpers;

class RandomHelper
{
    public static function int(int $min, int $max): int
    {
        return random_int($min, $max);
    }

    public static function string(int $length = 16, string $alphabet = 'abcdefghijklmnopqrstuvwxyz0123456789'): string
    {
        $result = '';
        $max = strlen($alphabet) - 1;
        for ($i = 0; $i < $length; $i++) {
            $result .= $alphabet[random_int(0, $max)];
        }
        return $result;
    }

    public static function bool(): bool
    {
        return random_int(0, 1) === 1;
    }
}
