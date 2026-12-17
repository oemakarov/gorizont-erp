<?php

namespace totum\common\helpers;

class InflectHelper
{
    public static function plural(string $word): string
    {
        if (preg_match('/(s|x|z|ch|sh)$/i', $word)) {
            return $word . 'es';
        }
        if (preg_match('/[^aeiou]y$/i', $word)) {
            return substr($word, 0, -1) . 'ies';
        }
        return $word . 's';
    }

    public static function singular(string $word): string
    {
        if (preg_match('/(ses|xes|zes|ches|shes)$/i', $word)) {
            return substr($word, 0, -2);
        }
        if (preg_match('/ies$/i', $word)) {
            return substr($word, 0, -3) . 'y';
        }
        if (preg_match('/s$/i', $word) && !preg_match('/ss$/i', $word)) {
            return substr($word, 0, -1);
        }
        return $word;
    }

    public static function title(string $word): string
    {
        return ucfirst(mb_strtolower($word));
    }
}
