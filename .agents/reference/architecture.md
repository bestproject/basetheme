# Architecture overview

## Theme type
A **hybrid** WordPress theme:
- **Classic PHP templates** for the page shell: `header.php`, `footer.php`, `front-page.php`, `singular.php`,
  `index.php`, and the template parts in `template-parts/`.
- **Block editor content** inside that shell: core blocks, the theme's block styles, custom Bootstrap blocks
  (`bootstrap/container`, `bootstrap/row`, `bootstrap/column`) and patterns. `block-template-parts` support is
  enabled, and `parts/` holds block template parts.

## Stack
| Layer | Technology |
|---|---|
| Server | PHP 8.4+, WordPress 7.1+ |
| CSS framework | Bootstrap 5.3 (SCSS source, compiled with the theme) |
| Styles | SCSS → Webpack Encore (`sass-loader`, autoprefixer, LightningCSS minifier) |
| Scripts | ES modules → Webpack Encore (Babel, Terser), enqueued as WordPress script modules |
| Custom blocks | `@wordpress/scripts` (React/JSX) → `blocks/wp/` + `blocks-manifest.php` |
| Libraries | jQuery (from WordPress), Popper, Swiper, Magnific Popup, Font Awesome, animate.css |
| Tooling | Composer (autoload, build/make scripts, PHPCompatibility), stylelint, Prettier |

## Layers
```
functions.php                 Loader: `use` statements + add_action/add_filter + feature toggles. No logic.
  │
  ├── src/Basetheme/          Theme-specific code (edit here)
  │     ├── Action/<hook>     One final class per WordPress hook, with static callbacks
  │     ├── Block/Style/      Block-style registrations (AutoRegister)
  │     └── Constants.php
  │
  └── src/BestProject/        Reusable framework layer (do not modify)
        ├── Helper/           AssetsHelper, ThemeHelper, MediaHelper, PatternHelper, ...
        ├── Feature/          Toggleable features (Security, Comments, Emoji, ...)
        ├── NavWalker/        Bootstrap 5 and offcanvas menu walkers
        ├── Plugin/           Integrations (ContactForm7, Yoast)
        ├── Block/            Custom block collection registration
        ├── Customize/        Customizer controls
        └── Command/          Composer `build` / `make` scripts

templates (*.php, template-parts/, patterns/)  Render only
.dev/                                          Asset sources -> assets/build/ (generated)
```

## Request flow (front end)
1. WordPress loads `functions.php`. It requires `vendor/autoload.php` and dies if `composer install` has not run.
2. Hooks registered in `functions.php` call static methods in `Basetheme\Action\*`.
3. `wp_enqueue_scripts::theme()` enqueues entry points through `AssetsHelper` from `assets/build/entrypoints.json`.
4. The template (`front-page.php` / `singular.php` / `index.php`) renders `get_header()`, the post content
   (`the_content`) and `get_footer()`.
5. The header and footer render `template-parts/navbar.php` and `template-parts/footer.php`, plus the Customizer
   "additional code" slots.

## The theme is a base template
`basetheme` is meant to be copied and renamed. `composer build` (`BestProject\Command\Build`, run on
`post-autoload-dump`) replaces `Basetheme` / `basetheme` with the new theme's name and renames `src/Basetheme`.
It refuses to run while the directory is still named `basetheme`.
