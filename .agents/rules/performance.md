# Performance rules

- Enqueue assets conditionally, only on pages that need them, with
  `\BestProject\Helper\AssetsHelper::addEntryPointAssets('<entry>', $defer)`.
  - Use `$defer = true` for non-critical assets. It loads the CSS through `rel="preload"` and defers the JS module.
- Do not add heavy code to the global `theme` entry point when only some pages use it. Create a separate entry point
  instead (see `../workflows/add-entrypoint.md`).
- Always set `width` / `height` on images, and use `loading="lazy"` below the fold. Prefer
  `wp_get_attachment_image()` or `BestProject\Helper\MediaHelper::getImageTag()`, which output dimensions.
- Use the registered image sizes (`thumbnail`, `medium`, `large`) instead of full-size originals where you can.
- Webpack inlines small images (< 5 KB) as data URIs. Keep the source images in `./.dev/images` optimized.
- Do not reintroduce assets that the theme disables (jQuery Migrate, emoji, feeds).
- If a php built-in function can be used, prefer it over a PHP library or custom function.
