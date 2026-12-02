<?php

declare(strict_types=1);

namespace Aoc2026\Tests;

use PHPUnit\Framework\TestCase;
use Aoc2026\Day01\Part1;
use Aoc2026\Day01\Part2;

final class Day01Test extends TestCase
{
    public function testPart1ThreeMostCommonIds(): void
    {
        $ids = Part1::getThreeMostCommonIds([0,0,0,0,0,0]);
        $this->assertSame([0], $ids);

        $ids = Part1::getThreeMostCommonIds([0,0,1,0,1,0]);
        $this->assertSame([0, 1], $ids);

        $ids = Part1::getThreeMostCommonIds([1,2,3,1,2]);
        $this->assertSame([1,2,3], $ids);

        $ids = Part1::getThreeMostCommonIds([4, 1, 1, 2, 2, 2, 3, 3, 3, 3]);
        $this->assertSame([3, 2, 1], $ids);

        $ids = Part1::getThreeMostCommonIds([57, 57, 55, 57, 76, 78, 57, 45, 43, 78, 43, 76, 43, 78, 57, 45, 57, 76, 43, 43, 76]);
        $this->assertSame([57, 43, 76], $ids);
    }

    public function testPart2ThreeLeastCommonIds(): void
    {
        $ids = Part2::getThreeLeastCommonIds([0,0,0,0,0,0]);
        $this->assertSame([0], $ids);

        $ids = Part2::getThreeLeastCommonIds([0,0,1,0,1,0]);
        $this->assertSame([1, 0], $ids);

        $ids = Part2::getThreeLeastCommonIds([1,2,3,1,2]);
        $this->assertSame([3, 1, 2], $ids);

        $ids = Part2::getThreeLeastCommonIds([4, 1, 1, 2, 2, 2, 3, 3, 3, 3]);
        $this->assertSame([4, 1, 2], $ids);

        $ids = Part2::getThreeLeastCommonIds([57, 57, 55, 57, 76, 78, 57, 45, 43, 78, 43, 76, 43, 78, 57, 45, 57, 76, 43, 43, 76]);
        $this->assertSame([55, 45, 78], $ids);
    }
}