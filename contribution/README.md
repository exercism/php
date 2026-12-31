# Contribution tools

Commands to automate some contribution parts of `exercism/php`.
They are a standalone Symfony console application, independent of the track's own `composer.json`.

## Setup

Requires PHP 8.4.

```shell
contribution/> composer install
```

The `exercism:test:*` commands read canonical data from the cache of `problem-specifications` that `bin/configlet` maintains.
Run `composer install` in the repository root to fetch `bin/configlet`.

## Usage

All commands are invokable with `php main.php <command> <arguments>` in this folder, or `php contribution/main.php …` from the repository root.
`php main.php list` shows all commands, `php main.php <command> --help` their arguments and options.

### `exercism:deprecated`

Lists upstream-deprecated exercises that are not track-deprecated yet.
It queries GitHub, so it needs network access.

Those exercises should be flagged with `"status": "deprecated"` in the PHP track.

### `exercism:test:bootstrap`

Bootstrap an `<ExerciseSlug>Test.php` file for argument `<exercise-slug>`.

Tests functions have to be implemented manually afterward.

### `exercism:test:generate`

Generate `<ExerciseSlug>Test.php` files from `<ExerciseSlug>Test.php.twig` files for argument `<exercise-slug>`.

Test cases marked with `include = false` in `.meta/tests.toml` are left out.
Use `--check` to only compare the existing files with the generated ones.
See `exercises/practice/list-ops/ListOpsTest.php.twig` for an example template.
Templates can use the Twig functions registered in `src/Command/TestGenerate.php`.
`export`, `export_wrapped`, `export_filled` and `export_int` are documented in `src/Service/Exporter.php`, and `testdox` in `src/Service/TemplateFunctions.php`.

#### Rules for new templates

When you add a template for an exercise that already has tests, follow these rules:

- Keep the test cases of the current test file.
  If the current file tests a case marked `include = false` in `tests.toml`, include that case again.
- If the current PHP tests check the exact canonical error message, keep that message check, as in `exercises/practice/hamming/HammingTest.php.twig`.
  Otherwise, check only the exception class, and give the canonical message in a comment after `expectException()`, such as `// Reason: {{ export(case.expected.error) }}`.
  Never add a message check where the current tests have none.
  See `exercises/practice/phone-number/PhoneNumberTest.php.twig` for an example.
- If a canonical case would break existing student solutions, set `include = false` for it in `tests.toml` and add the comment `backward compatibility`.
  Write the PHP track's own version of that case as a fixed test after the loop.
- Put tests that exist only in the PHP track after the loop, under a `/* PHP track addons */` comment, as in `exercises/practice/square-root/SquareRootTest.php.twig`.
- If a method returns a simple value, call it inside the assertion.
  If it returns another object of the same class, as the `Clock` methods do, assign the result to a variable first, so students can see each step.
  See `exercises/practice/clock/ClockTest.php.twig` for an example.
- When the input or the expected value is a grid of rows, write one row per line in every test, including tests with a single row.
  See `exercises/practice/flower-field/FlowerFieldTest.php.twig` for an example.
- Write values so that students can read them easily.
  Use `export_filled` for long lists of numbers, and `export_int` for integer literals, such as `1_000_000` in the say exercise or the hex bytes in variable-length-quantity.
- Ask a maintainer before you change an `example.php` file.

## Development

```shell
contribution/> composer test      # PHPUnit
contribution/> composer lint      # mago: format check, lint, static analysis
contribution/> composer lint:fix  # mago: autofix
```

These run in their own [GitHub workflow](../.github/workflows/contribution_ci.yml) and are not part of the root `composer ci`.

Code map: commands are in `src/Command/`, shared services in `src/Service/`, the canonical data model in `src/Model/`, tests in `tests/`.
