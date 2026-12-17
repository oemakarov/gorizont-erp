<?php

namespace totum\common\helpers;

class TernaryHelper
{
    public static function firstTruthy($value, $fallback)
    {
        return $value ?: $fallback;
    }

    public static function firstNotNull($value, $fallback)
    {
        return $value ?? $fallback;
    }

    public static function coalesce(array $values, $default = null)
    {
        foreach ($values as $value) {
            if ($value !== null && $value !== '') {
                return $value;
            }
        }
        return $default;
    }
}
