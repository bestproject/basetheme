# Directory structure

| Path | Purpose |
|---|---|
| `./` | Theme root directory |
| `./.agents` | Agent instructions (this documentation) |
| `./.dev` | Theme source assets |
| `./.dev/blocks` | Custom block sources (`@wordpress/scripts`, own `webpack.config.js`) |
| `./.dev/images` | Theme image sources (copied to `assets/build/` with a content hash) |
| `./.dev/images/icons` | Theme icon sources |
| `./.dev/js` | Theme JavaScript sources |
| `./.dev/js/theme.js` | Main theme script entry point |
| `./.dev/js/dev.js` | Development-only script (not present yet; create it if needed and add it to the dev-only list in `webpack.config.js`) |
| `./.dev/js/lightbox.js` | Lightbox entry point (Magnific Popup) |
| `./.dev/js/swiper.js` | Swiper entry point |
| `./.dev/js/backtotop.js` | Back-to-top button entry point |
| `./.dev/js/modules` | Reusable JS modules / jQuery plugins |
| `./.dev/js/build/postinstall.js` | `npm` postinstall: copies Bootstrap variable files and creates `assets/build` |
| `./.dev/scss` | Theme SCSS sources |
| `./.dev/scss/components` | Component styles |
| `./.dev/scss/components/block` | Styles for blocks and block styles |
| `./.dev/scss/extensions` | Plugin / extension styles |
| `./.dev/scss/pages` | Page-specific styles |
| `./.dev/scss/tools` | Layout and text tool styles |
| `./.dev/scss/_variables.scss` | Theme SCSS variables (copied from Bootstrap on first `npm ci`, then project-owned) |
| `./.dev/scss/_variables-dark.scss` | Dark-mode variables (same origin) |
| `./.dev/scss/_bootstrap.scss` | Bootstrap import list (same origin) |
| `./.dev/scss/_mixins.scss` | Theme SCSS mixins |
| `./.dev/scss/_functions.scss` | Theme SCSS functions (`to-rem()`) |
| `./.dev/scss/_theme.scss` | Main theme partial that imports every other partial. Register new stylesheets here. |
| `./.dev/scss/editor-styles.scss` | Block editor stylesheet. Register new stylesheets here if they affect editor content. |
| `./.dev/scss/index.scss` | Main stylesheet entry point. **Do not modify.** |
| `./.dev/scss/fonts.scss` | Fonts / icon-font entry point |
| `./.dev/scss/dev.scss` | Development-only stylesheet (breakpoint indicator) |
| `./.dev/scss/lightbox.scss`, `swiper.scss` | Library stylesheets for their entry points |
| `./.sample-data` | Sample data (including a typography sample page, imported on theme switch) |
| `./.phpcs` | PHP_CodeSniffer rulesets (PHP compatibility) |
| `./assets/build` | **Generated** build output. Do not modify. |
| `./blocks/wp` | **Generated** custom block build (`npm run wp:build`) |
| `./languages` | Translation files (`.pot`, `.po`, `.mo`, `.l10n.php`, JS `.json`) |
| `./parts` | Block template parts |
| `./patterns` | Block patterns (`.php`, and optionally `.json` synced to `.php`) |
| `./src/BestProject` | Framework classes and helpers. **Do not modify.** |
| `./src/Basetheme` | Theme classes and helpers. Add any new classes here. |
| `./template-parts` | Reusable PHP layout parts (navbar, footer, breadcrumbs, pagination) |
| `./functions.php` | Loader holding hook and action assignments |
| `./webpack.config.js` | Webpack Encore config. Register new entry points here. |
| `./composer.json` | PSR-4 autoload, `build` / `make` / `test:compatibility` scripts |
| `./package.json` | npm scripts and dependencies |
| `./style.css` | Theme header (name, `Text Domain`, required WP/PHP versions) |
| `./loco.xml` | Loco Translate bundle config (`basetheme` and `bestproject` domains) |
| `./stylelint.config.js`, `./.prettierrc.json` | Linting and formatting config |
