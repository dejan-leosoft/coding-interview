# Task 7 — Second largest unique number

## Description

Given a list of integers, return the second largest distinct value. Repeated values count once, so in `[4, 4, 3]` the second largest is `3`. If the list has fewer than two distinct values, return `null`. Use plain PHP without Symfony or a database.

Implement [Task\SecondLargest::find()](../src/Domain/Logic/Task/SecondLargest.php) and check it with:

```bash
php logic.php second-largest
```

## Input arguments

```php
public function find(array $nums): ?int
```

| Rule | Detail |
| --- | --- |
| List | May be empty, unsorted, or contain duplicates. Its keys are ignored. |
| Values | Each value is a PHP `int`, including negatives. |

Do not change the caller's array. Sorting a local copy is fine.

## Output

Return the second largest distinct value as an `int`, or `null` if there are fewer than two distinct values.

```php
$finder = new App\Domain\Logic\Task\SecondLargest();
$second = $finder->find([3, 1, 4, 4, 2]);
// 3: the distinct values are 4, 3, 2, 1
```

## Examples and edge cases

| Input | Output | Why |
| --- | --- | --- |
| `[]` | `null` | Empty list |
| `[7]` | `null` | Only one value |
| `[5, 5]` | `null` | Only one distinct value |
| `[1, 2]` | `1` | Two values |
| `[3, 1, 4, 4, 2]` | `3` | Duplicate of the largest value is ignored |
| `[10, 9, 8, 10]` | `9` | Duplicate of the largest value |
| `[-3, -1, -2]` | `-2` | Negative values |
| `[0, 0, 0, -1]` | `-1` | Repeated values count once |

## Expectations

- Aim for `O(n)` time with a single pass, keeping track of the two largest distinct values. Sorting (`O(n log n)`) is acceptable.
- Keep the method free of side effects: no output, no global state.
