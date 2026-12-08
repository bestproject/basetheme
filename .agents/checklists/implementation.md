# Implementation checklist

## Scope
- [ ] The change does what was asked, and nothing outside that scope.
- [ ] Ambiguities are resolved, with any assumptions stated.
- [ ] Nothing changed in `./assets`, `./src/BestProject`, `./vendor`, `./node_modules` or `.dev/scss/index.scss`.
- [ ] No dependency upgrades, build-config changes or renamed files or hooks (other than a required new entry point). If a change it requires an explicit user confirmation.

## PHP
- [ ] New code is in `src/BaseTheme`. `functions.php` only has `use` lines and hook assignments added.
- [ ] Methods have parameter and return types, and the code is PHP 8.4 compatible (`composer test:compatibility`).
- [ ] Templates only render. The logic is in classes.
- [ ] Only WordPress APIs are used: no raw SQL, and no inline `<script>` except when it is explicitly required.
- [ ] The `functions.php` markers (`//>` / `//<`) are intact.

## SCSS
- [ ] New partials were created with `composer make ...` where a generator exists.
- [ ] They are registered in `_theme.scss` (and `editor-styles.scss` if needed) in the right section.
- [ ] There are no hardcoded colors, spacing or breakpoints. Variables, mixins and `to-rem()` are used.
- [ ] Dimensions are written with `to-rem()`.
- [ ] `npm run stylelint` passes.

## JS
- [ ] The code is an ES module, in `.dev/js/modules/` and imported from the right entry point.
- [ ] Page-specific code is in its own entry point and enqueued conditionally.
- [ ] There are no console errors. `npm run build` passes.

## Templating and content
- [ ] Core blocks are preferred. Patterns have `Title`, `Slug` and `Categories` (including the theme category).
- [ ] Only existing palette colors and font sizes are used, or new ones are added in **both** PHP and SCSS.

## i18n
- [ ] Every user-facing string is translatable with the correct text domain.
- [ ] No string concatenation. Placeholders go through `sprintf()`.
- [ ] The POT and translations are regenerated.

## Done
- [ ] `../workflows/verify-changes.md` is complete.
- [ ] The summary lists the changes, the files touched and how they were verified.
