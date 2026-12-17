<?php

namespace totum\common\helpers;

class TemperatureHelper
{
    public static function cToF(float $celsius): float
    {
        return $celsius * 9 / 5 + 32;
    }

    public static function fToC(float $fahrenheit): float
    {
        return ($fahrenheit - 32) * 5 / 9;
    }

    public static function cToK(float $celsius): float
    {
        return $celsius + 273.15;
    }

    public static function kToC(float $kelvin): float
    {
        return $kelvin - 273.15;
    }
}
