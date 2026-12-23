# Commands

## Setup
| Command | Description |
|---|---|
| `composer install` | Installs PHP dev tools and the autoloader. |
| `npm ci` | Installs CSS and JS dependencies.  |

## Assets (Webpack Encore)
| Command | Description |
|---|---|
| `npm run dev` | Development build, single run|
| `npm run watch` | Development build, watch mode |
| `npm run build` / `npm run prod` | Production build (versioned, minified) |

## Code quality
| Command | Description |
|---|---|
| `npm run stylelint` | Lints SCSS |
| `npm run stylelint-fix` | Lints SCSS and auto-fixes |
| `npm run format` | Prettier on SCSS |
| `composer test:compatibility` | PHPCompatibility check (PHP 8.4+) on `*.php`, `src` |
