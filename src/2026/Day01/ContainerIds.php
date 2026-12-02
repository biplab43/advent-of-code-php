<?php

declare(strict_types=1);

namespace Aoc2026\Day01;

final class ContainerIds
{
    public static function parse(?string $input = null): array
    {
        $input ??= file_get_contents(__DIR__ . '/input.txt');

        $lines = preg_split('/\R/', trim($input));

        return array_map(intval(...), $lines);
    }

    public static function frequencyById(array $ids): array
    {
        $frequencyById = [];

        foreach ($ids as $id) {
            $frequencyById[$id] = ($frequencyById[$id] ?? 0) + 1;
        }

        return $frequencyById;
    }
}