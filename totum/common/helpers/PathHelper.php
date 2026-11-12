<?php

namespace totum\common\helpers;

class PathHelper
{
    public static function join(string ...$parts): string
    {
        return implode(DIRECTORY_SEPARATOR, array_filter($parts, fn ($part) => $part !== ''));
    }

    public static function normalize(string $path): string
    {
        return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }

    public static function extension(string $path): string
    {
        return pathinfo($path, PATHINFO_EXTENSION);
    }

    public static function directory(string $path): string
    {
        return pathinfo($path, PATHINFO_DIRNAME);
    }
}
