# Directory structure

| Path | Purpose |
|---|---|
| `./` | Theme root directory |
| `./.agents` | Agent instructions (this documentation) |
| `./.dev` | Theme source assets |
| `./.dev/blocks` | Custom block sources|
| `./.dev/images` | Theme image sources (copied to `assets/images/` with a content hash) |
| `./.dev/js` | Theme JavaScript sources |
| `./.dev/js/theme.js` | Main theme script entry point |
| `./.dev/js/modules` | Reusable JS modules or jQuery plugins |
| `./.dev/js/modules/contactForm7.js` | Contact Form 7 events for Google Analytics. |
| `./.dev/scss` | Theme SCSS sources |
| `./.dev/scss/blocks` | Styles for blocks and custom block styles |
| `./.dev/scss/components` | Component styles |
| `./.dev/scss/extensions` | Plugin / extension styles |
| `./.dev/scss/pages` | Page-specific styles |
| `./.dev/scss/tools` | SCSS mixins, tools and CSS helper classes. |
| `./.dev/scss/_variables.scss` | Theme SCSS and SCSS variables |
| `./.dev/scss/theme.scss` | Main theme partial that imports every other partial. Register new stylesheets here. |
| `./.dev/scss/editor-styles.scss` | Block editor stylesheet. Register new stylesheets here if they affect editor content. |
| `./.phpcs` | PHP_CodeSniffer rulesets (PHP compatibility) |
| `./assets` | **Generated** build output. Do not modify. |
| `./languages` | Translation files (`.pot`, `.po`, `.mo`, `.l10n.php`, JS `.json`) |
| `./node_modules` | Cocal copies of dependencies downloaded by the `npm`. |
| `./parts` | Block template parts |
| `./patterns` | Block patterns (`.json`) |
| `./src` | Theme PHP classes namespace root directory. |
| `./styles` | Block theme style definitions. |
| `./templates` | Block theme templates definitions. |
| `./vendor` | Autoloader and third-party PHP dependencies. |
| `./.editorconfig` | IDE editor configuration. |
| `./.gitignore` | Git ignore list. |
| `./.prettierrc.json` | prettierrc configuration file. |
| `./build.properties` | Properties for the Phing package build command.  |
| `./build.properties.dist` | Properties for the Phing package build command (scaffold) |
| `./build.xml` | Phing build config used to build an installable package. |
| `./composer.json` | PSR-4 autoload, `test:compatibility` scripts |
| `./functions.php` | Loader holding hook and action assignments |
| `./package.json` | npm scripts and dependencies |
| `./README.md` | Basic user instructions and documentation. |
| `./screenshot.png` | Theme frontpage screenshot (1200x900 px) |
| `./style.css` | Theme header (name, `Text Domain`, required WP/PHP versions) |
| `./stylelint.config.js`, `./.prettierrc.json` | Linting and formatting config |
| `./theme.json` | WordPress block theme manifest |
| `./vite.config.js` | Vite config. Register new entry points and build config here. |
