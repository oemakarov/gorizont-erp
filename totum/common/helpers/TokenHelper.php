<?php

namespace totum\common\helpers;

class TokenHelper
{
    public static function generate(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }

    public static function isValid(string $token): bool
    {
        return (bool)preg_match('/^[0-9a-f]{8,}$/i', $token);
    }

    public static function prefix(string $token, string $prefix): string
    {
        return $prefix . '_' . $token;
    }
}
