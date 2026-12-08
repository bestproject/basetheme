# SCSS rules
- If the file `.dev/scss/_variables.scss` doesn't exist, perform `npm ci`.
- Follow the existing structure: `components/`, `components/block/`, `extensions/`, `pages/`, `tools/`
  (see `../reference/scss-architecture.md`).
- Use the project variables and mixins. Do not hardcode colors, spacing or breakpoints.
  - Define variables in `./.dev/scss/_variables.scss`.
  - Reuse the existing variables in `./.dev/scss/_variables.scss` (Bootstrap variables, `$spacers`, `$theme-colors`,
    `$font-sizes`, `$container-max-widths`) where you can.
  - For breakpoints, use the Bootstrap mixins (`media-breakpoint-up/down/only/between`).
- When you create a new stylesheet, register it in `./.dev/scss/_theme.scss`, and also in
  `./.dev/scss/editor-styles.scss` if it affects editor content:
  - New layout tools go between `//> Tools` and `//< Tools`.
  - New components go between `//> Components` and `//< Components`.
  - New blocks and block styles go between `//> Blocks` and `//< Blocks`.
  - Page-specific styles go between `//> Pages` and `//< Pages`.
  - Plugin/extension styles go between `//> Plugins` and `//< Plugins`.
- Class naming follows the project convention: Bootstrap-like, lowercase, hyphenated names (`.navbar-brand-logo`,
  `.footer-pattern`), and the WordPress block classes (`.wp-block-*`, `.is-style-*`) for blocks.
- Create new style files with the generators. Do not create them by hand:
  - Block styles: `composer make block-style <block-name> [<ClassName>]`. This also creates the PHP block-style class
    and hooks it in `functions.php`.
  - Plugin styles: `composer make plugin-style <plugin-name>`
  - Component styles: `composer make component-style <component-name>`
- Prefer existing classes and mixins (Bootstrap utilities, `@extend .btn`, `container-max-width()`, `make-wide()`,
  `theme-dark()` / `theme-light()`, and so on).
- Prefer the `to-rem(<value in pixels>)` function over hardcoded pixel values.
- Use four spaces for indentation. Keep nesting at 5 levels or fewer (stylelint `max-nesting-depth`).
- Do not modify `./.dev/scss/index.scss` (the entry point).
- Lint with `npm run stylelint` and format with `npm run format`.
- If a font needs to be added/changed, use `@fontsource-variable/*` or `@fontsource/*` 
  (e.g. `npm install @fontsource-variable/montserrat` or `npm install @fontsource/montserrat`)
- Custom fonts register in `./.dev/scss/fonts.scss` by including them from the `node_modules` directory.
- Don't use more than 2 fonts (Icons fonts don't count).
- If a default font is to be changed declare it (change it) in `./.dev/scss/_variables.scss` (`$font-family-sans-serif`)
- If a font needs to be added, use  declare it in `./dev/scss/_variables.scss` (`$font-family-serif`)
  - For additional fonts create a proper variable in `./dev/scss/_variables.scss` after `$font-family-serif`
- Use dark theme colors and functionality only when specifically requested by a user in `AGENTS.md`
