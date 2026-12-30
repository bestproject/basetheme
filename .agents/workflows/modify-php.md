# Workflow: modify or add PHP behavior

Rules: `../rules/php.md`, `../rules/wordpress.md`, `../rules/security.md`, `../rules/internationalization.md`.
Reference: `../reference/php-architecture.md`, `../reference/hooks.md`.
Placeholders:
- `ThemeNamespace` - the theme PHP namespace
- `<Fature-Name>` - Name of a feature in a camel-case
- `<Area>` - Area that it changes (e.g. `PostType` or `Helper`)

## Steps

1. **Locate the existing code.** Start at `functions.php` to see which class and method handle the hook.
2. **Choose where the new code goes:**
    - Hook callback: a method on the feature class named after the feature,
      `src/ThemeNamespace/Feature/<Fature-Name>.php`. Create that class from `../templates/php/class.php` if it does
      not exist.
    - Domain logic or a helper: a class in `src/ThemeNamespace/<Area>/<ClassName>.php` (`../templates/php/class.php`).
    - Custom Block: a class in `src/ThemeNamespace/Block/<ClassName>.php` (`../templates/php/class.php`).
3. **Write the code:**
    - Use `public static` methods with typed parameters and return types.
    - Sanitize input, escape output, and add nonces and capability checks to handlers.
    - Make strings translatable.
    - Do not use raw SQL, avoid inline `<script>`.
    - Make sure class definition includes `declare(strict_types=1);`
4. **Register it** in `functions.php`. Add a `use` statement at the top, then
   `add_action('<hook>', [<Class>::class, '<method>'], <priority>, <args>);` in the matching section.
   Keep `functions.php` free of logic.
5. **Check compatibility:**
   ```bash
   composer test:compatibility
   ```
   If you added a new namespace directory, run `composer dump-autoload`.
6. **Verify** (`verify-changes.md`) with `WP_DEBUG` and `WP_DEBUG_LOG` on.
