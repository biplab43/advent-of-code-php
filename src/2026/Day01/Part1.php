<?php

declare(strict_types=1);

namespace Aoc2026\Day01;

final class Part1
{
    public static function getThreeMostCommonIds(array $ids): array
    {
        $frequencyById = ContainerIds::frequencyById($ids);

        arsort($frequencyById);

        $topThreeFrequencies = array_slice($frequencyById, 0, 3, true);

        return array_keys($topThreeFrequencies);
    }

    public static function solve(?string $input = null): int
    {
        $ids = ContainerIds::parse($input);

        $threeMostCommonIds = self::getThreeMostCommonIds($ids);

        return array_product($threeMostCommonIds);
    }
}