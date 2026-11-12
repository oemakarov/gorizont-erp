<?php

namespace totum\common\helpers;

class DateRangeHelper
{
    public static function contains(string $rangeStart, string $rangeEnd, string $date): bool
    {
        $timestamp = strtotime($date);
        return $timestamp >= strtotime($rangeStart) && $timestamp <= strtotime($rangeEnd);
    }

    public static function overlap(string $startA, string $endA, string $startB, string $endB): bool
    {
        return strtotime($startA) <= strtotime($endB) && strtotime($endA) >= strtotime($startB);
    }

    public static function lengthInDays(string $start, string $end): int
    {
        return (int)floor((strtotime($end) - strtotime($start)) / 86400);
    }
}
