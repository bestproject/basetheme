# Workflow: modify theme assets (colors, font sizes, variables, images, fonts)

Rules: `../rules/templating.md`, `../rules/scss.md`, `../rules/performance.md`.

## Add or change a color
1. Add or update the entry in `add_theme_support('editor-color-palette', [...])` in
   `src/Basetheme/Action/after_setup_theme.php`, with `name` (translatable), `slug` and `color`.
2. Register the same slug and value in `$theme-colors` in `.dev/scss/_variables.scss`.
3. Rebuild (`npm run dev`), then check the editor palette, the front end and the `.has-<slug>-color` /
   `.has-<slug>-background-color` output.

## Add or change a font size
1. Add or update the entry in `add_theme_support('editor-font-sizes', [...])` in
   `src/Basetheme/Action/after_setup_theme.php`, with `name`, `size` (in rem) and `slug`.
2. Register the same slug in `$font-sizes` in `.dev/scss/_variables.scss`.
3. Rebuild and check it in the editor and on the front end.

## Change SCSS variables
- Edit `.dev/scss/_variables.scss` (and `_variables-dark.scss` for dark mode). `npm ci` copies these files from
  Bootstrap through `.dev/js/build/postinstall.js` only if they do not exist yet, so local edits are kept.
- Reuse existing variables. Do not introduce duplicates.

## Images and icons
- Put source images in `.dev/images/` and icons in `.dev/images/icons/`. They are copied to `assets/build/` with a
  content hash.
- Reference them through `AssetsHelper::getAssetUrl('<file>', true)`. Never use a hardcoded hashed file name.
- Optimize images before you add them. Always output `width` / `height`.

## Fonts
- Webfont imports go in `.dev/scss/fonts.scss` (the `fonts` entry, which is loaded deferred on the front end and in
  the block editor).
- Add preload or preconnect tags in `Basetheme\Action\wp_head::preload()` if advisable.

## Verify
Rebuild (`npm run dev`), then run `verify-changes.md`.
