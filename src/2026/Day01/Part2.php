<?php

declare(strict_types=1);

namespace Aoc2026\Day01;

final class Part2
{
    public static function getThreeLeastCommonIds(array $ids): array
    {
        $frequencyById = ContainerIds::frequencyById($ids);

        asort($frequencyById);

        $bottomThreeFrequencies = array_slice($frequencyById, 0, 3, true);

        return array_keys($bottomThreeFrequencies);
    }

    public static function solve(?string $input = null): int
    {
        $ids = ContainerIds::parse($input);

        $threeLeastCommonIds = self::getThreeLeastCommonIds($ids);

        return array_product($threeLeastCommonIds);
    }
}