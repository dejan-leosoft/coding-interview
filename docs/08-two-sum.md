# Task 8 — Two sum

## Description

Given a list of integers and a target number, return the indices of two different elements whose sum equals the target. Each element can be used at most once. If no such pair exists, return `null`. Use plain PHP without Symfony or a database.

Implement [Task\TwoSum::find()](../src/Domain/Logic/Task/TwoSum.php) and check it with:

```bash
php logic.php two-sum
```

## Input arguments

```php
public function find(array $nums, int $target): ?array
```

| Rule | Detail |
| --- | --- |
| List | May be empty, unsorted, or contain duplicates. Its keys are ignored. |
| Values | Each value is a PHP `int`, including negatives. |
| Target | A PHP `int`. |

Do not change the caller's array.

## Output

Return a list `[$i, $j]` of two indices into the original `$nums`, with `$i < $j`, where `$nums[$i] + $nums[$j] === $target`.

If more than one pair works, return the pair found first when scanning from left to right: the smallest `$j`, and for that `$j` the smallest `$i`. Return `null` if no pair exists.

```php
$finder = new App\Domain\Logic\Task\TwoSum();
$pair = $finder->find([2, 7, 11, 15], 9);
// [0, 1]: 2 + 7 = 9
```

## Examples and edge cases

| Input | Output | Why |
| --- | --- | --- |
| `[2, 7, 11, 15], 9` | `[0, 1]` | Basic case |
| `[3, 2, 4], 6` | `[1, 2]` | Pair not at the start |
| `[3, 3], 6` | `[0, 1]` | Same value twice, at two different indices |
| `[3], 6` | `null` | One element cannot be paired with itself |
| `[1, 2, 3], 10` | `null` | No pair exists |
| `[], 0` | `null` | Empty list |
| `[1, 4, 2, 3, 5], 5` | `[0, 1]` | Several pairs: the one with the smallest second index wins |
| `[-1, -2, 3], 1` | `[1, 2]` | Negative values |

## Expectations

- Aim for `O(n)` time using an associative array that maps each value to the index where it was first seen. A nested loop (`O(n²)`) gives the right answer but should be improved.
- Keep the method free of side effects: no output, no global state.
