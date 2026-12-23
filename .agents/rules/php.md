# PHP rules
- Write code that is compatible with the PHP version in `composer.json` (`config.platform.php`, currently `8.4`).
  Check it with `composer test:compatibility`.
- Prefer classes and methods in `./src/ThemeName` over plain functions. The exception is when a WordPress built-in
  function does the job (for example, `__return_false`, `__return_true`).
- Register behavior through hooks (`add_action` / `add_filter`). Keep `functions.php` as a loader only: it holds `use`
  statements and hook assignments, with no logic.
- Do not put business logic in template files. Templates render, and classes in `./src/ThemeName` compute.
- Prefer WordPress APIs (`WP_Query`, `get_template_part`, `wp_enqueue_*`) over raw SQL or direct includes.
- Pass data from PHP to JS with `wp_localize_script` or `wp_add_inline_script`. Avoid inline `<script>` tags in
  templates.
- Declare return types on methods and functions and parameters wherever possible.
- Follow the PSR-4 layout: the namespace matches the directory under `src/` (autoload root `""` maps to `src/`).
- Do not edit `vendor/`. Do not add Composer dependencies without asking.
- Escape on output, sanitize on input, add nonces and capability checks, and never write direct SQL.
- Keep `functions.php` a loader only. New classes go in `./src/` following the PSR-4 rules.
- Each PHP class file should include `defined('ABSPATH') || exit;` after namespace/use declaration.
- Each PHP class file should include `declare(strict_types=1);` before namespace declaration.
