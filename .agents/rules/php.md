# PHP rules
- If the file `vendor/autoload.php` doesn't exist, perform `composer install`.
- Write code that is compatible with the PHP version in `composer.json` (`config.platform.php`, currently `8.4`).
  Check it with `composer test:compatibility`.
- Prefer classes and methods in `./src/Basetheme` over plain functions. The exception is when a WordPress built-in
  function does the job (for example, `__return_false`, `__return_true`).
- Register behavior through hooks (`add_action` / `add_filter`). Keep `functions.php` as a loader only: it holds `use`
  statements and hook assignments, with no logic.
- Do not put business logic in template files. Templates render, and classes in `./src/Basetheme` compute.
- Prefer WordPress APIs (`WP_Query`, `get_template_part`, `wp_enqueue_*`) over raw SQL or direct includes.
- Pass data from PHP to JS with `wp_localize_script` or `wp_add_inline_script`. Avoid inline `<script>` tags in
  templates.
- Use four spaces for indentation.
- Declare return types on methods and functions wherever possible, and parameter types too.
- Follow the PSR-4 layout: the namespace matches the directory under `src/` (autoload root `""` maps to `src/`).
- Action classes in `src/Basetheme/Action/` are named after the hook (for example, `wp_enqueue_scripts`), are `final`,
  and expose `public static` methods when the hook requires it, internal methods should stay `private`/`protected`. See `../reference/php-architecture.md`.
- Use `BestProject\AutoRegister` for classes whose public static methods should all run on one hook (for example, block
  styles).
- Do not edit `vendor/`. Do not add Composer dependencies without asking.
