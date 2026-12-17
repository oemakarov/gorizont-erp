<?php

namespace totum\common\helpers;

class TruncateHelper
{
    public static function words(string $text, int $limit, string $suffix = '...'): string
    {
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) <= $limit) {
            return $text;
        }
        return implode(' ', array_slice($words, 0, $limit)) . $suffix;
    }

    public static function characters(string $text, int $limit, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return mb_substr($text, 0, $limit) . $suffix;
    }

    public static function middle(string $text, int $keep = 20): string
    {
        $length = mb_strlen($text);
        if ($length <= $keep * 2) {
            return $text;
        }
        return mb_substr($text, 0, $keep) . '...' . mb_substr($text, -$keep);
    }
}
