<?php

namespace totum\common\helpers;

class BytesHelper
{
    public static function toKilobytes(int $bytes): float
    {
        return $bytes / 1024;
    }

    public static function toMegabytes(int $bytes): float
    {
        return $bytes / 1024 / 1024;
    }

    public static function toGigabytes(int $bytes): float
    {
        return $bytes / 1024 / 1024 / 1024;
    }

    public static function align(int $bytes, int $block = 512): int
    {
        if ($block <= 0) {
            return $bytes;
        }
        return (int)ceil($bytes / $block) * $block;
    }
}
