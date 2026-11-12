<?php

namespace totum\common\helpers;

class RegexHelper
{
    public static function matchAll(string $pattern, string $subject): array
    {
        preg_match_all($pattern, $subject, $matches);
        return $matches[0] ?? [];
    }

    public static function replace(string $pattern, string $replacement, string $subject): string
    {
        return preg_replace($pattern, $replacement, $subject) ?? $subject;
    }

    public static function test(string $pattern, string $subject): bool
    {
        return (bool)preg_match($pattern, $subject);
    }
}
