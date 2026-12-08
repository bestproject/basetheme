# Commands

## Setup
| Command | Description |
|---|---|
| `composer install` | Installs PHP dev tools and the autoloader. Triggers `composer build`. |
| `npm ci` | Installs JS dependencies. `postinstall` copies the Bootstrap variables and creates `assets/build`. |

## Assets (Webpack Encore)
| Command | Description |
|---|---|
| `npm run dev` | Development build, single run|
| `npm run watch` | Development build, watch mode |
| `npm run build` / `npm run prod` | Production build (versioned, minified) |
| `npm run watch-prod` | Production build, watch mode |

## Custom blocks (`@wordpress/scripts`)
| Command | Description |
|---|---|
| `npm run wp:build` | Builds `.dev/blocks` into `blocks/wp` (+ `blocks-manifest.php`) |
| `npm run wp:start` | The same build, in watch mode |
| `npm run wp:format` | Formats the block sources |

## Code quality
| Command | Description |
|---|---|
| `npm run stylelint` | Lints SCSS |
| `npm run stylelint-fix` | Lints SCSS and auto-fixes |
| `npm run format` | Prettier on SCSS |
| `composer test:compatibility` | PHPCompatibility check (PHP 8.4+) on `*.php`, `src`, `template-parts`, `patterns`, `blocks`, `.dev/blocks` |

## Translations
| Command | Description |
|---|---|
| `wp i18n make-pot . languages/<text-domain>.pot` | Regenerates the theme POT. Where `<text-domain>` is the theme translation domain |
| `npm run wp:translate` | Regenerates `languages/bestproject.pot` (JS, merged) |
| `npm run wp:translate:json` | Generates the JS translation JSON files |

## Generators (`composer make`, `BestProject\Command\Make`)
| Command | Creates |
|---|---|
| `composer make block-style <ns/block> [<ClassName>]` | `.dev/scss/components/block/_<block>.scss` (imported in `_theme.scss` + `editor-styles.scss`), `src/<Theme>/Block/Style/<ClassName>.php`, and the `use` + `add_action('init', ...)` lines in `functions.php` |
| `composer make plugin-style <name>` (alias `extension-style`) | `.dev/scss/extensions/_<name>.scss`, imported in `_theme.scss` |
| `composer make component-style <name>` | `.dev/scss/components/_<name>.scss`, imported in `_theme.scss` |

The generators insert lines before the `//<` markers. If a marker is missing, they throw a `RuntimeException`.

## Theme build (`composer build`, `BestProject\Command\Build`)
Renames `Basetheme` / `basetheme` to the directory name in the root files, `src/Basetheme` and `template-parts`, then
renames `src/Basetheme`. It runs automatically on `post-autoload-dump`, and does nothing while the directory is still
named `basetheme`.

> Always use `npm run <script>`. `npm watch` / `npm build` are not valid npm commands.
