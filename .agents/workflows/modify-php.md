# Workflow: modify or add PHP behavior

Rules: `../rules/php.md`, `../rules/wordpress.md`, `../rules/security.md`, `../rules/internationalization.md`.
Reference: `../reference/php-architecture.md`, `../reference/hooks.md`.

## Steps
1. **Locate the existing code.** Start at `functions.php` to see which class and method handle the hook. Do not
   change `src/BestProject`.
2. **Choose where the new code goes:**
   - Hook callback: a method on the action class named after the hook,
     `src/Basetheme/Action/<hook_name>.php`. Create that class from `../templates/php/action.php` if it does not exist.
   - Domain logic or a helper: a class in `src/Basetheme/<Area>/<ClassName>.php` (`../templates/php/class.php`).
   - Block styles: `composer make block-style` (see `create-block.md`).
   - Framework features (comments, emoji, security, and so on): toggle them in the `// Features` section of
     `functions.php`.
3. **Write the code:**
   - Use `public static` methods with typed parameters and return types.
   - Sanitize input, escape output, and add nonces and capability checks to handlers.
   - Make strings translatable.
   - Do not use raw SQL, avoid inline `<script>`.
4. **Register it** in `functions.php`. Add a `use` statement at the top, then
   `add_action('<hook>', [<Class>::class, '<method>'], <priority>, <args>);` in the matching section.
   Keep `functions.php` free of logic.
5. **Check compatibility:**
   ```bash
   composer test:compatibility
   ```
   If you added a new namespace directory, run `composer dump-autoload`.
6. **Verify** (`verify-changes.md`) with `WP_DEBUG` and `WP_DEBUG_LOG` on.
