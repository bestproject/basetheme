# Agent guide — Basetheme

This directory is the source of truth for AI agents working on this theme. `../AGENTS.md` is only a short pointer to it.

## Project at a glance
- **Type:** hybrid WordPress theme (classic PHP templates + block editor: core blocks, custom blocks, patterns).
- **Stack:** PHP `8.4+`, WordPress `7.1+`, JavaScript (ES modules), SCSS, Webpack Encore, `@wordpress/scripts` for custom blocks.
- **Framework:** Bootstrap `5.3`.
- **Languages:** `pl_PL`, `en_GB`. Every user-facing string must be translatable, with English as the source language.
- **Accessibility:** as stated in `AGENTS.md`
- **Dark mode:** as stated in `AGENTS.md`

## Requirements
- **PHP:** `8.4+`
- **WordPress:** `7.1+`
- **Node.js:** `18+`
- **npm:** `9+`
- **WP CLI:** `3+`

## Quick commands
| Task | Command |
|---|---|
| Install JS dependencies | `npm ci` |
| Install PHP dependencies | `composer install` |
| Dev build in watch mode | `npm run watch` |
| Production build | `npm run build` |
| Build custom blocks | `npm run wp:build` |

See [reference/commands.md](reference/commands.md) for the full list.

## How to use this directory
1. **Always read** [rules/general.md](rules/general.md) first, then the rules for the area you are changing.
2. Look for a **workflow** that matches the task and follow it step by step.
3. Use the **reference** files to see how the code is organized, and do not guess.
4. Start new files from **templates**.
5. Before you finish, run the matching **checklists**.

## Index

### rules/ — mandatory constraints
| File | Scope |
|---|---|
| [general.md](rules/general.md) | Agent behavior, scope, communication |
| [php.md](rules/php.md) | PHP code style and structure |
| [wordpress.md](rules/wordpress.md) | WordPress APIs and hook registration |
| [security.md](rules/security.md) | Escaping, sanitizing, nonces, secrets |
| [internationalization.md](rules/internationalization.md) | Translatable strings |
| [javascript.md](rules/javascript.md) | JS modules and entry points |
| [scss.md](rules/scss.md) | SCSS structure, variables, registration |
| [templating.md](rules/templating.md) | Templates, blocks, patterns, palette and font sizes |
| [accessibility.md](rules/accessibility.md) | Semantic HTML, keyboard, focus, alt text |
| [performance.md](rules/performance.md) | Conditional assets, images |
| [git.md](rules/git.md) | Change boundaries and forbidden edits |
| [testing.md](rules/testing.md) | Verification requirements |

### workflows/ — step-by-step procedures
| File | When |
|---|---|
| [create-component.md](workflows/create-component.md) | New UI component styles (and optional template part) |
| [create-block.md](workflows/create-block.md) | New custom block, or new styles for a core block |
| [create-pattern.md](workflows/create-pattern.md) | New block pattern |
| [create-plugin-styles.md](workflows/create-plugin-styles.md) | Styles for a third-party plugin |
| [create-page-styles.md](workflows/create-page-styles.md) | Page-specific styles |
| [modify-php.md](workflows/modify-php.md) | Changing or adding PHP behavior |
| [modify-javascript.md](workflows/modify-javascript.md) | Changing or adding JS |
| [modify-theme-assets.md](workflows/modify-theme-assets.md) | Colors, font sizes, variables, images, fonts |
| [add-translation.md](workflows/add-translation.md) | Adding or updating translations |
| [add-entrypoint.md](workflows/add-entrypoint.md) | New Webpack Encore entry point |
| [verify-changes.md](workflows/verify-changes.md) | Final verification before you report back |

### reference/ — how things work
[architecture](reference/architecture.md) · [directory-structure](reference/directory-structure.md) · [php-architecture](reference/php-architecture.md) · [asset-pipeline](reference/asset-pipeline.md) · [scss-architecture](reference/scss-architecture.md) · [javascript-architecture](reference/javascript-architecture.md) · [wordpress-integration](reference/wordpress-integration.md) · [hooks](reference/hooks.md) · [translations](reference/translations.md) · [commands](reference/commands.md)

### templates/ — starting points for new files
- `php/class.php`: generic class in `src/Basetheme`
- `php/action.php`: hook-named action class in `src/Basetheme/Action`
- `scss/component.scss`: component partial
- `scss/block.scss`: block / block-style partial
- `blocks/README.md`: custom block skeleton (block.json, index/edit/save)
- `patterns/pattern.php`: block pattern file

### checklists/ — before finishing
[implementation](checklists/implementation.md) · [security](checklists/security.md) · [accessibility](checklists/accessibility.md) · [responsive](checklists/responsive.md) · [pull-request](checklists/pull-request.md)

## Naming note
`Basetheme` / `basetheme` is the placeholder name of the theme. `composer build` (run automatically on `post-autoload-dump`) renames it in a derived theme. For example, the `zamek` theme uses `src/Zamek`. In a derived theme, read `Basetheme` in these docs as the theme namespace.
