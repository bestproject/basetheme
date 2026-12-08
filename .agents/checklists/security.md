# Security checklist

## Output
- [ ] All dynamic output is escaped for its context: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
- [ ] Translated strings use `esc_html__()` / `esc_attr__()` where they are output.
- [ ] Customizer values (`get_theme_mod`, `get_option`) are escaped on output. The intentional raw "additional code"
      slots are the only exception.

## Input
- [ ] All request data (`$_GET`, `$_POST`, `$_REQUEST`, `$_COOKIE`, `$_SERVER`) is passed through `wp_unslash()` and
      sanitized (`sanitize_text_field()`, `absint()`, `sanitize_email()`, `sanitize_key()`, and so on).
- [ ] New Customizer settings define a `sanitize_callback`.
- [ ] File paths and URLs are validated. There are no includes built from user input.

## Authorization
- [ ] Every form handler checks a nonce (`wp_verify_nonce()`).
- [ ] Every AJAX action checks a nonce (`check_ajax_referer()`) and a capability (`current_user_can()`).
- [ ] Every REST route has a real `permission_callback` (never `__return_true` for write operations).

## Data access
- [ ] No direct SQL (`$wpdb->query`, raw `$wpdb->prepare` queries). Only WordPress APIs.

## Configuration
- [ ] The hardening in `functions.php` is unchanged (XML-RPC, file editing, users REST endpoints). Except situations 
      where it is explicitly required (user should be notified).
- [ ] No secrets, API keys or `.env` files are committed.
- [ ] No debug output (`var_dump`, `print_r`, `error_log` with sensitive data) is left in the code.
