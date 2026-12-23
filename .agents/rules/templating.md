# Templating rules

## Templates and parts
- Templates render only. Compute data in `src/ThemeName`.
- Put any layout fragment that is reused in `./patterns/`.
- Escape all output (see `security.md`). Use semantic HTML wherever possible.

## Blocks
- Prefer WordPress core blocks over custom ones.
- Create custom blocks only when core blocks plus block styles plus patterns cannot meet the requirement.

## Patterns
- For a reusable set of blocks, prefer a custom pattern in `./patterns`.
  - Each pattern defines `Title`, `Slug` and `Categories` according to the WordPress specification:
    https://developer.wordpress.org/themes/patterns/registering-patterns/
  - Each pattern is also added to the `ThemeName` category.

## Font sizes and colors
- Prefer the existing font sizes declared `theme.json`.
- Prefer the existing colors declared `theme.json`.
- If you need a new font size, add it to `theme.json`.
- If you need a new color, add it to `theme.json`.
- Prefer using 1-2 primary colors, white as a background and black or dark gray as a text color.
- Custom colors, gradients and font sizes are disabled in the editor on purpose (`disable-custom-*`). Do not re-enable
  them.
