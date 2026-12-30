# AGENTS.md
Agent instructions for this theme live in [`.agents/`](.agents/README.md). Start with
[`.agents/README.md`](.agents/README.md), then read [`.agents/rules/general.md`](.agents/rules/general.md) and the
rules for the area you are changing.

## Overview
- **Type:** WordPress block theme.
- **Stack:** PHP `8.4+`, WordPress `7.1+`, JavaScript (ES modules), SCSS, Vite.
- **Framework:** None.
- **Languages:** `en_GB` (main), `pl_PL` (translation). Every user-facing string must be translatable, with English as the source language.
- **Accessibility:** No
- **Dark mode:** No

## Layout of `.agents/`
| Directory | Contents |
|---|---|
| [`rules/`](.agents/rules) | Mandatory rules: general, PHP, WordPress, security, i18n, JS, SCSS, templating, a11y, performance, git, testing |
| [`workflows/`](.agents/workflows) | Step-by-step procedures (components, blocks, patterns, styles, PHP/JS changes, translations, entry points, verification) |
| [`reference/`](.agents/reference) | Architecture, directory structure, asset pipeline, hooks, translations, commands |
| [`templates/`](.agents/templates) | Starting files for PHP classes and actions, SCSS partials, blocks, patterns |
| [`checklists/`](.agents/checklists) | Implementation, security, accessibility, responsive, pull-request |
