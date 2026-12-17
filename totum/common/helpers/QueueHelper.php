<?php

namespace totum\common\helpers;

class QueueHelper
{
    public static function push(array &$queue, $item): void
    {
        array_unshift($queue, $item);
    }

    public static function pop(array &$queue)
    {
        return array_pop($queue);
    }

    public static function enqueue(array &$queue, $item): void
    {
        $queue[] = $item;
    }

    public static function dequeue(array &$queue)
    {
        return array_shift($queue);
    }

    public static function peek(array $queue)
    {
        return $queue[array_key_last($queue)] ?? null;
    }
}
