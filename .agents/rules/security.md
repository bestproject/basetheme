# Security rules

- **Escape on output** with `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()` (or `esc_html__()` /
  `esc_attr__()` for translated strings).
- **Sanitize on input** with `sanitize_text_field()`, `absint()`, `sanitize_email()`, `sanitize_key()`, and so on.
  Give Customizer settings a `sanitize_callback`.
- **Nonces and capability checks** are required on every form handler, AJAX action and REST route
  (`wp_verify_nonce` / `check_ajax_referer`, `current_user_can`, and `permission_callback` on REST routes).
- **Direct SQL queries are strictly forbidden.** Use WordPress APIs instead.
- Never commit secrets, API keys or `.env` files.
- Do not weaken the hardening in `functions.php` (`Feature\Security::*`: XML-RPC disabled, file editing disabled,
  public `/wp/v2/users` REST endpoints removed) unless the task explicitly requires it.
- Treat `$_GET`, `$_POST`, `$_REQUEST`, `$_COOKIE` and `$_SERVER` as untrusted. Use `wp_unslash()` and then sanitize.
- If possible perform a security lookup in known CVE databases on the plugins installed. If a plugin poses a threat, 
  warn the user.
