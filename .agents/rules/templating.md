# Templating rules

## Templates and parts
- Templates render only. Compute data in `src/Basetheme` classes and pass it with
  `get_template_part($slug, null, $args)`.
- Put any layout fragment that is reused in `./template-parts/`.
- Escape all output (see `security.md`). Use semantic HTML (see `accessibility.md`) if user requires it in `AGENTS.md`.

## Blocks
- Prefer WordPress core blocks over custom ones.
- Create custom blocks only when core blocks plus block styles plus patterns cannot meet the requirement
  (see `../workflows/create-block.md`) and the user allows it.

## Patterns
- For a reusable set of blocks, prefer a custom pattern in `./patterns`.
  - Each pattern defines `Title`, `Slug` and `Categories` according to the WordPress specification:
    https://developer.wordpress.org/themes/patterns/registering-patterns/
  - Each pattern is also added to the `Basetheme` category (the theme-name category).

## Font sizes and colors
- Prefer the existing font sizes in `editor-font-sizes` of `./src/Basetheme/Action/after_setup_theme.php` unless the
  task says otherwise.
- Prefer the existing colors in `editor-color-palette` of `./src/Basetheme/Action/after_setup_theme.php` unless the
  task says otherwise.
- If you need a new font size, add it to `add_theme_support('editor-font-sizes')` in
  `./src/Basetheme/Action/after_setup_theme.php` **and** register it in `$font-sizes` of `.dev/scss/_variables.scss`.
- If you need a new color, add it to `add_theme_support('editor-color-palette')` in
  `./src/Basetheme/Action/after_setup_theme.php` **and** register it in `$theme-colors` of `.dev/scss/_variables.scss`.
- Custom colors, gradients and font sizes are disabled in the editor on purpose (`disable-custom-*`). Do not re-enable
  them.
