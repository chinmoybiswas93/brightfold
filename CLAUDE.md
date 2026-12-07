# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

Brightfold — a standalone, independent WordPress block theme (Full Site Editing). No plugin dependency, no CPT coupling. Text domain: `brightfold`. No build step, no package manager — pure PHP/HTML/JSON, edit files directly.

## Commands

- Lint a PHP file: `php -l path/to/file.php`
- No test suite, no bundler/compiler exists in this theme.
- Verify visual changes in the browser with the `playwright-cli` skill against `https://agrotexbd.dev` — not Claude-in-Chrome. See [context/ai-workflow.md](context/ai-workflow.md).

## Read before working

Don't re-derive context that's already written down — read these first:

| File | Read it for |
|---|---|
| [context/architecture.md](context/architecture.md) | How the theme is structured, how templates/parts/patterns fit together |
| [context/coding-standard.md](context/coding-standard.md) | PHP/HTML formatting, naming, i18n conventions actually used in this repo |
| [context/ai-workflow.md](context/ai-workflow.md) | Rules for how an AI agent should make changes here |
| [context/issues.md](context/issues.md) | Known gaps/debt — check before "fixing" something that's already tracked |

## Working agreement

- Update `context/issues.md` when you introduce or resolve a tracked gap.
- Update `context/architecture.md` when you change the structure (new template, new pattern category, new dependency).
- Keep every `context/*.md` file short — these are meant to be read in full, every session, cheaply.
