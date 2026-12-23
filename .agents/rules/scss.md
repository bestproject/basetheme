# SCSS rules
- Follow the existing structure: `components/`, `blocks/`, `extensions/`, `pages/`, `tools/`
  (see `../reference/scss-architecture.md`).
- Use the project variables and mixins. Do not hardcode colors, spacing or breakpoints in SCSS or CSS.
  - Re-use variables created by WordPress for things such, font sizes, colors, spacing.
  - If a new variable is required, define in `./.dev/scss/_variables.scss`.
  - Reuse the existing variables in `./.dev/scss/_variables.scss` where you can.
- When you create a new stylesheet, register it in `./.dev/scss/theme.scss` and in`./.dev/scss/editor-styles.scss` 
  if it affects editor content:
  - New layout tools go between `//> Tools` and `//< Tools`.
  - New components go between `//> Components` and `//< Components`.
  - New blocks and block styles go between `//> Blocks` and `//< Blocks`.
  - Page-specific styles go between `//> Pages` and `//< Pages`.
  - Plugin/extension styles go between `//> Extensions` and `//< Extensions`.
- Use BEM for class naming.
- Prefer existing classes and mixins.
- Use four spaces for indentation. Keep nesting at 5 levels or fewer (stylelint `max-nesting-depth`).
- `./.dev/scss/theme.scss` is a loader only. Do not put CSS code here.
- Lint with `npm run stylelint` and format with `npm run format`.
- If a font needs to be added/changed, use `@fontsource-variable/*` or `@fontsource/*` 
  (e.g. `npm install @fontsource-variable/montserrat` or `npm install @fontsource/montserrat`)
- Don't use more than 2 fonts (Icons fonts don't count).
