# Workflow: create a block pattern

Rules: `../rules/templating.md`, `../rules/internationalization.md`, `../rules/security.md`.

Spec: https://developer.wordpress.org/themes/patterns/registering-patterns/

## Option 1: PHP pattern file (preferred)
1. Create `patterns/<pattern-slug>.php` from `../templates/patterns/pattern.php`.
2. Fill in the header:
   - `Title:` is a human-readable English title.
   - `Slug:` is `basetheme/<pattern-slug>` (the theme slug, then a slash, then the file name).
   - `Categories:` must include the theme category (`Basetheme`), plus any core categories that apply.
   - Optional: `Description`, `Keywords`, `Block Types`, `Viewport Width`, `Inserter`.
3. Build the content from **core blocks** where you can (see `../rules/templating.md`). Use the palette color slugs
   and font-size slugs from `after_setup_theme.php`, not custom values.
4. Make the strings translatable inside the pattern, for example
   `<?php echo esc_html__('Read more', 'basetheme'); ?>`.
5. Escape dynamic URLs (`esc_url()`), for example `get_theme_file_uri('assets/...')`.

## Verify
- The pattern appears in the inserter under the theme category.
- It inserts without block validation errors, and it renders correctly on the front end at all breakpoints.
