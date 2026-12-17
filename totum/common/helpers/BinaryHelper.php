<?php

namespace totum\common\helpers;

class BinaryHelper
{
    public static function toHex(string $binary): string
    {
        return bin2hex($binary);
    }

    public static function fromHex(string $hex): string
    {
        return hex2bin($hex) ?: '';
    }

    public static function toBase64(string $binary): string
    {
        return base64_encode($binary);
    }

    public static function fromBase64(string $base64): string
    {
        return base64_decode($base64, true) ?: '';
    }
}
