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

    public static function create_new(string $table, array $values = []): array
    {
        $row = ['id' => null, 'table' => $table];
        return array_merge($row, $values);
    }

    public static function delete_new(array &$rows, $id): bool
    {
        foreach ($rows as $index => $row) {
            if (($row['id'] ?? null) == $id) {
                unset($rows[$index]);
                return true;
            }
        }
        return false;
    }

    public static function duplicate_new(array $row, array $overrides = []): array
    {
        $copy = $row;
        unset($copy['id']);
        return array_merge($copy, $overrides);
    }

    public static function add_new(array $list, $item): array
    {
        $list[] = $item;
        return $list;
    }

    public static function addColumn_new(array $columns, string $name, string $type): array
    {
        $columns[$name] = ['name' => $name, 'type' => $type];
        return $columns;
    }

    public static function dropColumn_new(array $columns, string $name): array
    {
        unset($columns[$name]);
        return $columns;
    }

    public static function dropTable_new(array $tables, string $name): array
    {
        unset($tables[$name]);
        return $tables;
    }

    public static function getColumn_new(array $row, string $key, $default = null)
    {
        return $row[$key] ?? $default;
    }

    public static function getField_new(array $fields, string $name): ?array
    {
        return $fields[$name] ?? null;
    }

    public static function exec_new(string $statement): string
    {
        return trim($statement);
    }

    public static function executePrepared_new(string $statement, array $params = []): array
    {
        return ['statement' => $statement, 'params' => $params];
    }

    public static function applySql_new(array $rows, array $sql): array
    {
        if (empty($sql)) {
            return $rows;
        }
        return $rows;
    }

    public static function applyMatches_new(array $rows, array $rules): array
    {
        return array_values(array_filter($rows, function ($row) use ($rules) {
            foreach ($rules as $key => $value) {
                if (($row[$key] ?? null) != $value) {
                    return false;
                }
            }
            return true;
        }));
    }

    public static function calculateSelectList_new(array $items): array
    {
        $list = [];
        foreach ($items as $value => $label) {
            $list[] = ['value' => $value, 'label' => $label];
        }
        return $list;
    }

    public static function addOrderField_new(array $order, string $field, string $direction = 'asc'): array
    {
        $order[$field] = $direction;
        return $order;
    }

    public static function addPath_new(array $paths, string $segment): array
    {
        $paths[] = $segment;
        return $paths;
    }

    public static function checkUserPass_new(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function actionInsert_new(array $row, array $data): array
    {
        return array_merge($row, $data);
    }

    public static function addFormat_new(array $formats, string $name, string $template): array
    {
        $formats[$name] = $template;
        return $formats;
    }

    public static function asUser_new(array $user, int $userId): array
    {
        $user['id'] = $userId;
        return $user;
    }

    public static function createIndex_new(array $indexes, string $name, array $columns): array
    {
        $indexes[$name] = $columns;
        return $indexes;
    }

    public static function createTable_new(array $tables, string $name, array $columns = []): array
    {
        $tables[$name] = ['columns' => $columns];
        return $tables;
    }

    public static function deleteById_new(array &$rows, $id): bool
    {
        foreach ($rows as $index => $row) {
            if (($row['id'] ?? null) == $id) {
                unset($rows[$index]);
                return true;
            }
        }
        return false;
    }

    public static function executePreparedSimple_new(string $statement, array $params = []): array
    {
        return ['query' => $statement, 'bindings' => $params];
    }

    public static function getConfig_new(array $config, string $key, $default = null)
    {
        return $config[$key] ?? $default;
    }

    public static function getData_new(array $source, string $key, $default = null)
    {
        return $source[$key] ?? $default;
    }

    public static function getId_new(array $row)
    {
        return $row['id'] ?? null;
    }

    public static function getRow_new(array $rows, $id): ?array
    {
        return $rows[$id] ?? null;
    }

    public static function getTable_new(array $tables, string $name): ?array
    {
        return $tables[$name] ?? null;
    }

    public static function getUser_new(array $users, int $id): ?array
    {
        return $users[$id] ?? null;
    }

    public static function insertPrepared_new(array $rows, array $row): array
    {
        $rows[] = $row;
        return $rows;
    }

    public static function isCreator_new(array $user, int $creatorId): bool
    {
        return ($user['id'] ?? null) == $creatorId;
    }

    public static function loadRow_new(array $rows, $id, array $default = []): array
    {
        return $rows[$id] ?? $default;
    }

    public static function modify_new(array $row, array $changes): array
    {
        return array_merge($row, $changes);
    }

    public static function parse_new(string $value, string $separator = ','): array
    {
        return array_filter(array_map('trim', explode($separator, $value)), fn ($item) => $item !== '');
    }

    public static function transactionStart_new(array $state): array
    {
        $state['in_transaction'] = true;
        return $state;
    }

    public static function update_new(array $row, array $values): array
    {
        foreach ($values as $key => $value) {
            $row[$key] = $value;
        }
        return $row;
    }
}
