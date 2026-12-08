# AGENTS.md
Agent instructions for this theme live in [`.agents/`](.agents/README.md). Start with
[`.agents/README.md`](.agents/README.md), then read [`.agents/rules/general.md`](.agents/rules/general.md) and the
rules for the area you are changing.

## Quick commands
- Install deps: `npm ci` (and `composer install`)
- Start dev build (once): `npm run watch`
- Start dev build (and watch for changes): `npm run watch`
- Build production assets: `npm run build`
- Build custom blocks: `npm run wp:build`

## Overview
- Type: `hybrid`
- Stack: PHP `8.4+`, WordPress `7.1+`, JavaScript (ES modules), SCSS, Webpack Encore
- Framework: Bootstrap `5.3`
- Languages: `pl_PL|en_GB`. All user-facing strings must be translatable, with English as the source language.
- Accessibility: not required
- Dark mode: not required

## Layout of `.agents/`
| Directory | Contents |
|---|---|
| [`rules/`](.agents/rules) | Mandatory rules: general, PHP, WordPress, security, i18n, JS, SCSS, templating, a11y, performance, git, testing |
| [`workflows/`](.agents/workflows) | Step-by-step procedures (components, blocks, patterns, styles, PHP/JS changes, translations, entry points, verification) |
| [`reference/`](.agents/reference) | Architecture, directory structure, asset pipeline, hooks, translations, commands |
| [`templates/`](.agents/templates) | Starting files for PHP classes and actions, SCSS partials, blocks, patterns |
| [`checklists/`](.agents/checklists) | Implementation, security, accessibility, responsive, pull-request |

## Non-negotiables
- Do not modify `./assets`, `./src/BestProject` or `./.dev/scss/index.scss`.
- Escape on output, sanitize on input, add nonces and capability checks, and never write direct SQL.
- Keep `functions.php` a loader only. New classes go in `./src/` following the PSR-4 rules.
- Ask before you change anything outside the requested scope, and state your assumptions explicitly.
