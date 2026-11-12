<?php

namespace totum\common\helpers;

class SortHelper
{
    public static function byKey(array $rows, string $key, bool $ascending = true): array
    {
        usort($rows, function ($a, $b) use ($key, $ascending) {
            $left = $a[$key] ?? null;
            $right = $b[$key] ?? null;
            $result = $left <=> $right;
            return $ascending ? $result : -$result;
        });
        return $rows;
    }

    public static function byKeys(array $rows, array $keys): array
    {
        usort($rows, function ($a, $b) use ($keys) {
            foreach ($keys as $key => $direction) {
                $result = ($a[$key] ?? null) <=> ($b[$key] ?? null);
                if ($result !== 0) {
                    return $direction === 'desc' ? -$result : $result;
                }
            }
            return 0;
        });
        return $rows;
    }
}
