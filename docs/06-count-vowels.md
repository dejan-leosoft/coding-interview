# Task 6 — Count vowels

## Description

Given a string, count how many vowels it contains. Vowels are the letters `a`, `e`, `i`, `o` and `u`, in either case. All other characters are ignored. Use plain PHP without Symfony or a database.

Implement [Task\CountVowels::count()](../src/Domain/Logic/Task/CountVowels.php) and check it with:

```bash
php logic.php count-vowels
```

## Input arguments

```php
public function count(string $s): int
```

| Rule | Detail |
| --- | --- |
| Type | `$s` is a PHP `string`, possibly empty. |
| Letters | Only the ASCII letters `a e i o u` (and their uppercase forms) count. Accented letters such as `é` are not vowels. |
| Other characters | Digits, spaces and punctuation are ignored. `y` is not a vowel. |

## Output

Return the number of vowels as an `int`. Return `0` when the string contains none.

```php
$vowels = new App\Domain\Logic\Task\CountVowels();
$count = $vowels->count('Hello World');
// 3: e, o, o
```

## Examples and edge cases

| Input | Output | Why |
| --- | --- | --- |
| `""` | `0` | Empty string |
| `"PHP"` | `0` | No vowels |
| `"Hello World"` | `3` | Mixed case: `e`, `o`, `o` |
| `"AEIOUaeiou"` | `10` | Every vowel in both cases |
| `"Programming in PHP"` | `4` | `o`, `a`, `i`, `i` |
| `"rhythm 2024!"` | `0` | Digits and punctuation ignored, `y` is not a vowel |

## Expectations

- Aim for `O(n)` time, where `n` is the length of the string.
- Keep the method free of side effects: no output, no global state.
