<?php

declare(strict_types=1);
namespace Aoc2026\Day01;

class Part1
{
    public static function getThreeMostCommonIds(array $ids): array
    {
        
        $frequencyById = [];

        foreach ($ids as $id)
        {
            $frequencyById[$id] = ($frequencyById[$id] ?? 0) + 1;
        }

        arsort($frequencyById);
        
        $topThreeFrequencies = array_slice($frequencyById, 0, 3, true);

        $MostThreeCommonIds = array_keys($topThreeFrequencies );
           
        return $MostThreeCommonIds;
    }


    public static function solve(?string $input = null): int
    {
        
        if ($input === null){
            $ids = file(__DIR__ . '/input.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        } 
        else {
        $ids = preg_split('/\R+/', trim($input)) ?: [];
        }

        $ids = array_map(intval(...), $ids);
        
        $mostThreeCommonIds = self::getThreeMostCommonIds($ids);
        
        $gizmos = $mostThreeCommonIds[0] ?? 1;
        $contraptions = $mostThreeCommonIds[1] ?? 1;
        $apparatuses = $mostThreeCommonIds[2] ?? 1;

        return $gizmos * $contraptions * $apparatuses;
    }
}