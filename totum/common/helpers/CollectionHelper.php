<?php

namespace totum\common\helpers;

class CollectionHelper
{
    public static function first(array $items, ?callable $predicate = null)
    {
        foreach ($items as $item) {
            if ($predicate === null || $predicate($item)) {
                return $item;
            }
        }
        return null;
    }

    public static function pluck(array $items, string $key): array
    {
        return array_map(fn ($item) => $item[$key] ?? null, $items);
    }

    public static function groupBy(array $items, string $key): array
    {
        $groups = [];
        foreach ($items as $item) {
            $groups[$item[$key] ?? null][] = $item;
        }
        return $groups;
    }
}
