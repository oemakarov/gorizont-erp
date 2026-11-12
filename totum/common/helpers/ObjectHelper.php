<?php

namespace totum\common\helpers;

class ObjectHelper
{
    public static function toArray(object $object): array
    {
        return get_object_vars($object);
    }

    public static function fromArray(array $data, object $object): object
    {
        foreach ($data as $key => $value) {
            $object->{$key} = $value;
        }
        return $object;
    }

    public static function hasProperty(object $object, string $name): bool
    {
        return property_exists($object, $name);
    }
}
