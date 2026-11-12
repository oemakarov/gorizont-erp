<?php

namespace totum\common;

class NewFeat
{
    public static function get_new(array $data, string $key, $default = null)
    {
        return $data[$key] ?? $default;
    }

    public static function getAll_new(array $rows, ?callable $filter = null): array
    {
        if ($filter === null) {
            return $rows;
        }
        return array_values(array_filter($rows, $filter));
    }

    public static function getById_new(array $rows, $id): ?array
    {
        foreach ($rows as $row) {
            if (($row['id'] ?? null) == $id) {
                return $row;
            }
        }
        return null;
    }
}
