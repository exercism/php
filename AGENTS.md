# AGENTS.md

This file provides guidance to AI coding agents working in this repository, the Exercism PHP track.
Contribution tooling in `contribution/` follows the same rules, see [`contribution/AGENTS.md`](contribution/AGENTS.md).

## Where information lives

Every piece of information has exactly one home, other places link to it instead of copying it.
Keep this file short.

- **READMEs** (`README.md`, `contribution/README.md`): what humans need to contribute — setup, commands and how to use them, workflows, and a brief layout of the code.
- **Code and configuration** (`phpcs.xml`, `composer.json` scripts, `.github/workflows/`, `bin/` scripts, `--help`, doc blocks): how things work in detail and why.
  READMEs name these files and don't paraphrase them.
- **This file**: this placement rule, pointers to the READMEs, and rules that are only relevant for agents.

When you change a command, script, workflow or the layout, update the README that documents it in the same change.
If README and code disagree, the code is right: fix the README.
If you learn something worth keeping, put it in the place above where it belongs, not into this file.

## Where to start

- Setup, commands, tests, style, CI: [`README.md`](README.md)
- Layout of the repository: [`README.md#repository-layout`](README.md#repository-layout)
- Generated files you must not edit by hand: [`README.md#generated-and-synchronized-files`](README.md#generated-and-synchronized-files)
- Adding an exercise: [`README.md#generating-new-practice-exercises`](README.md#generating-new-practice-exercises)
- Contribution tools: [`contribution/README.md`](contribution/README.md)

## Rules for agents

- Untracked files in the repository root and files named `*.local.*` are personal notes. Don't rely on them or refer to them.
