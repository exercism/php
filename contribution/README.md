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

## Development

```shell
contribution/> composer test      # PHPUnit
contribution/> composer lint      # mago: format check, lint, static analysis
contribution/> composer lint:fix  # mago: autofix
```

These run in their own [GitHub workflow](../.github/workflows/contribution_ci.yml) and are not part of the root `composer ci`.

Code map: commands are in `src/Command/`, shared services in `src/Service/`, the canonical data model in `src/Model/`, tests in `tests/`.
