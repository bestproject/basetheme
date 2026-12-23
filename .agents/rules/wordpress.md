# WordPress rules

- Prefer WordPress APIs over custom implementations: `WP_Query`, `get_template_part`, `wp_enqueue_*`,
  `register_block_style`, `register_block_pattern_category`, `add_theme_support`, and the Customizer API.
- Register every hook in `functions.php` and point it at a static method in `src/ThemeName`
  (`[ClassName::class, 'method']`).
- Keep the marker comments in `functions.php` intact. Register hooks and filters between proper maker that fits them
  best, if not category can be used, create a new one.
- Prefer WordPress core blocks over custom ones (see `templating.md`).
- Do not use direct SQL queries (see `security.md`).
- If `post` post type is not used, remove it from the menu.
- If comments are not used, remove the comments post type from the menu.
