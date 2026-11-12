<?php

namespace totum\common;

class NewFeat
{
    public static function get_new(array $data, string $key, $default = null)
    {
        return $data[$key] ?? $default;
    }
}
