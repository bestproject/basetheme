# WordPress rules

- Prefer WordPress APIs over custom implementations: `WP_Query`, `get_template_part`, `wp_enqueue_*`,
  `register_block_style`, `register_block_pattern_category`, `add_theme_support`, and the Customizer API.
- Register every hook in `functions.php` and point it at a static method in `src/Basetheme`
  (`[ClassName::class, 'method']`).
- Keep the marker comments in `functions.php` intact. The `composer make` tooling inserts code before them:
  - `//> Block styles use` / `//< Block styles use`
  - `//> Blocks use` / `//< Blocks use`
  - `//> Block registration` / `//< Block registration`
  - `//> Block styles registration` / `//< Block styles registration`
- Enqueue theme assets only through `\BestProject\Helper\AssetsHelper::addEntryPointAssets()` (see
  `../reference/asset-pipeline.md`). Do not hardcode build file names, because they are content-hashed.
- Prefer WordPress core blocks over custom ones (see `templating.md`).
- Do not use direct SQL queries (see `security.md`).
- Enable or disable framework features in the `// Features` section of `functions.php` (`BestProject\Feature\*`).
  Do not reimplement them.
