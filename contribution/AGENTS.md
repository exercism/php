# AGENTS.md

This file provides guidance to AI coding agents when working with code in this directory.

## Scope

This applies to `contribution/` only. It's the maintainer tooling for the Exercism PHP track (see the parent [`../AGENTS.md`](../AGENTS.md) for the track itself) — not part of the track content shipped to students and not covered by the root `composer.json`/`phpcs.xml`/`composer ci`.

It is a standalone Symfony console application with its own `composer.json` (PHP >=8.4), its own dependencies, and its own CI (`.github/workflows/contribution_ci.yml`, runs `composer lint` and `composer test` when files here change).

- `main.php` — entry point, wires the commands: `php contribution/main.php <command>`.
- `src/Command/` — one invokable class per command, declared with `#[AsCommand]`:
  - `exercism:deprecated` — asks `exercism/problem-specifications` on GitHub which exercises carry a `.deprecated` marker and lists those not yet `"status": "deprecated"` in the track. Needs network access.
  - `exercism:test:bootstrap <slug>` — writes a `<PascalName>Test.php` skeleton from canonical data; test bodies are `markTestIncomplete` stubs.
  - `exercism:test:generate <slug>` — renders `<PascalName>Test.php` from the exercise's `<PascalName>Test.php.twig` template and canonical data, skipping tests marked `include = false` in `.meta/tests.toml`. `--check` only compares; `--category` selects `practice` (default) or `concept`.
- `src/Service/` — `Configlet` (finds configlet's cached `problem-specifications` and reads canonical data) and `PathResolver` (paths/names).
- `src/Model/CanonicalData/` — typed canonical-data model.
- `tests/` — PHPUnit tests, using in-memory Flysystem filesystems.

Run `php main.php list` for the current command list and `--help` per command; the code is the reference, this file is only a map.

## Commands

```shell
composer install        # install dependencies (run in contribution/, or use `composer -d contribution ...`)
composer test           # phpunit
composer lint           # mago format --check, mago lint, mago analyze
composer lint:fix       # mago fix
```

The `exercism:test:*` commands need `bin/configlet` in the repository root (`composer install` there fetches it) and read canonical data from configlet's cached `problem-specifications` clone.

## Notes

- Generated test files still need the normal track workflow (write/adjust `.meta/example.php`, `.meta/tests.toml`, `composer lint:fix` and `composer tests:run -- <slug>` from the repo root) described in the root `AGENTS.md`.
- Commands read and write exercises through a Flysystem `Filesystem` rooted at `exercises/`, so paths passed around are relative to it (e.g. `practice/<slug>`).
