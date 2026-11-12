<?php

namespace totum\common\helpers;

class MathHelper
{
    public static function average(array $values): float
    {
        if (empty($values)) {
            return 0.0;
        }
        return array_sum($values) / count($values);
    }

    public static function min(array $values): float
    {
        return empty($values) ? 0.0 : (float)min($values);
    }

    public static function max(array $values): float
    {
        return empty($values) ? 0.0 : (float)max($values);
    }
}
