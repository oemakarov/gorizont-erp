<?php

namespace totum\common\helpers;

class SanitizeHelper
{
    public static function digits(string $value): string
    {
        return preg_replace('/\D/', '', $value) ?? '';
    }

    public static function alnum(string $value, string $extra = ''): string
    {
        return preg_replace('/[^a-zA-Z0-9' . preg_quote($extra, '/') . ']/', '', $value) ?? '';
    }

    public static function printable(string $value): string
    {
        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';
    }
}
