# Internationalization rules

- Supported languages are `pl_PL` and `en_GB`. Write source strings in **English**.
- Wrap every user-facing string with `__()`, `_e()`, `esc_html__()`, `esc_attr__()`, `_n()` or `_x()`, and pass the
  text domain defined in `./style.css` (`Text Domain:`).
- In JS and blocks, use `__()` from `@wordpress/i18n` and set `textdomain` in `block.json`.
- Never concatenate translatable strings. Use `sprintf()` / `printf()` with placeholders, and add a
  `/* translators: */` comment when the meaning of a placeholder is not obvious.
- After you add strings, regenerate the POT: `wp i18n make-pot . languages/<text-domain>.pot`
  (see `../workflows/add-translation.md`).
