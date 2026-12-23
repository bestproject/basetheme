# Implementation checklist

## Scope
- [ ] The change does what was asked, and nothing outside that scope.
- [ ] Ambiguities are resolved, with any assumptions stated.
- [ ] Nothing changed in `./assets`

## PHP
- [ ] New code is in `src/`. `functions.php` only has `use` lines and hook assignments added.
- [ ] Methods have parameter and return types, and the code is PHP 8.4 compatible (`composer test:compatibility`).
- [ ] Templates only render. The logic is in classes.
- [ ] Only WordPress APIs are used: no raw SQL, and no inline `<script>` except when it is explicitly required.
- [ ] The `functions.php` markers (`//>` / `//<`) are intact.

## SCSS
- [ ] Components, Blocks, Mixins and Functions are registered in `theme.scss` and `editor-styles.scss`in the right section.
- [ ] There are no hardcoded colors, spacing or breakpoints.

## JS
- [ ] The code is an ES module.
- [ ] Page-specific code is in its own entry point and enqueued conditionally.
- [ ] There are no console errors. `npm run dev` passes.

## Templating and content
- [ ] Core blocks are preferred. Patterns have `Title`, `Slug` and `Categories` (including the theme category).
- [ ] Only existing palette colors and font sizes are used.
- [ ] No `style` attribute is used except for situation where `mask-image` or `background-image` is provided.

## i18n
- [ ] Every user-facing string is translatable with the correct text domain.
- [ ] No string concatenation. Placeholders go through `sprintf()`.
- [ ] The POT and translations are regenerated.

## Done
- [ ] `../workflows/verify-changes.md` is complete.
- [ ] The summary lists the changes, the files touched and how they were verified.
