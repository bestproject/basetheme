# Performance rules

- Enqueue assets conditionally, only on pages that need them.
- Defer assets wherever possible.
- Do not add heavy code to the global `theme` entry point when only some pages use it. Create a separate entry point
  instead (see `../workflows/add-entrypoint.md`).
- Always set `width` / `height` on images, and use `loading="lazy"` below the fold, prefer `srcset`. 
- Use the registered image sizes (`thumbnail`, `medium`, `large`) instead of full-size originals where you can.
- Inlines small images (< 5 KB) as data URIs. Keep the source images in `./.dev/images` optimized.
- Do not reintroduce assets that the theme disables (jQuery Migrate, emoji, feeds).
- If a php built-in function can be used, prefer it over a PHP library or custom function.
