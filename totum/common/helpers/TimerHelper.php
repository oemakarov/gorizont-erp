<?php

namespace totum\common\helpers;

class TimerHelper
{
    public static function now(): float
    {
        return microtime(true);
    }

    public static function elapsed(float $start): float
    {
        return microtime(true) - $start;
    }

    public static function format(float $seconds): string
    {
        if ($seconds < 1) {
            return round($seconds * 1000) . 'ms';
        }
        return round($seconds, 3) . 's';
    }
}
