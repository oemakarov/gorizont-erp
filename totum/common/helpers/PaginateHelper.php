<?php

namespace totum\common\helpers;

class PaginateHelper
{
    public static function slice(array $items, int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        return array_slice($items, $offset, $perPage);
    }

    public static function pages(int $total, int $perPage): int
    {
        if ($perPage <= 0) {
            return 0;
        }
        return (int)ceil($total / $perPage);
    }

    public static function normalizePage(int $page, int $totalPages): int
    {
        if ($totalPages <= 0) {
            return 1;
        }
        return max(1, min($page, $totalPages));
    }
}
