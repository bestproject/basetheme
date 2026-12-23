# Architecture overview

## Theme type
A **block** WordPress theme:
- **Block editor content** inside that shell: core blocks, the theme's block styles, custom blocks
  if required and patterns.

## Stack
| Layer | Technology |
|---|---|
| Server | PHP 8.4+, WordPress 7.1+ |
| CSS framework | none |
| Styles | SCSS → Vite (autoprefixer, LightningCSS minifier) |
| Scripts | ES modules → Vite, enqueued as WordPress script modules |
| Libraries | jQuery (from WordPress) |
| Tooling | Composer (autoload, PHPCompatibility), stylelint, Prettier |

## Layers
```
functions.php                 Loader: `use` statements + add_action/add_filter + feature toggles. No logic.
  │
  └── src/ThemeName/                        Theme-specific code (edit here)
        ├── Block/<block-name>              One final class per block registering blocks with static callbacks.
        ├── Customize/<class-name>          Holding Customizer controls. One final class per Controll type.
        ├── Feature/<feature-name>          One final class per feature, with static callbacks
        ├── Helper/<class-name>          	Other functions not fitting into other categories. One class per helper category.
        ├── Plugin/<plugin-name>            One final class per plugin. Holding plugins-specific hooks and filters.
        └── Security/<security-feature>     One final class per security feature, with static callbacks.

templates (patterns/, parts/, templates/)   Render only
.dev/                                       Asset sources -> assets/ (generated)
```

## Request flow (front end)
1. WordPress loads `functions.php`. It requires `vendor/autoload.php` and dies if `composer install` has not run.
2. Hooks registered in `functions.php` call static methods in from `src/*`.
3. The header and footer render `parts/header.html` and `parts/foote.html`, plus the Customizer "Additional code" slots.

## The theme is a theme scaffold
`basetheme` and `theme-name` or `ThemeName` is meant to be changed.
