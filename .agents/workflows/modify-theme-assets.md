# Workflow: modify theme assets (colors, font sizes, variables, images, fonts)

Rules: `../rules/templating.md`, `../rules/scss.md`, `../rules/performance.md`.

## Add or change a color

1. Add or update the entry in `../../theme.json` in `settings.color.palette`

## Add or change a font size

1. Add or update the entry in `../../theme.json` in `settings.typography.fontSizes`

## Add or change a spacing value

1. Add or update the entry in `../../theme.json` in `settings.spacing.spacingSizes`

## Change SCSS variables

- Edit `.dev/scss/_variables.scss`.
- Rebuild assets with `npm run dev`
- Reuse existing variables. Do not introduce duplicates.

## Images and icons

- Put source images in `.dev/images/` and icons in `.dev/images/icons/`. They are copied to `assets/build/` with a
  content hash.
- Optimize images before you add them. Always output `width` / `height`.

## Fonts

- Webfont imports go in `.dev/scss/tools/_fonts.scss`
- Fonts stylesheet (`.dev/scss/tools/_fonts.scss`) should be imported in `.dev/scss/theme.scss` and
  `.dev/scss/editor-styles.scss`

## Verify

Rebuild (`npm run dev`), then run `verify-changes.md`.
