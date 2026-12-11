<?php

declare(strict_types=1);

namespace App\Domain\Logic\Task;

final class TwoSum
{
    /**
     * Task 8: Return the indices [$i, $j] (i < j) of two different elements whose sum is $target.
     * Each element is used at most once. Return the pair with the smallest $j, then the smallest $i.
     * Returns null if no pair exists. The caller's input is not modified.
     * Example: [2, 7, 11, 15] with target 9 returns [0, 1].
     *
     * @param list<int> $nums
     * @return list<int>|null
     */
    public function find(array $nums, int $target): ?array
    {
        // TODO: edit return and write here your implementation
        return [-1, -1];
    }
}
