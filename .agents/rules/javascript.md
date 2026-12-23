# JavaScript rules

- Write ES modules (`package.json` has `"type": "module"`). Use `import` / `export`, not CommonJS.
- Put reusable behavior in `./.dev/js/modules/` and import it from an entry point (e.g. `theme.js`).
- The main script is `./.dev/js/theme.js`. Feature-specific scripts belong in their own entry point, which is loaded
  only where it is needed (see `../workflows/add-entrypoint.md`).
- Do not bundle jQuery. Re-use jQuery from WordPress.
- Avoid inline `<script>` in templates. 
- Pass data with `wp_localize_script` / `wp_add_inline_script`.
- Production builds strip `console.*` (`drop_console`), so do not rely on console output for behavior.
- Use passive listeners for scroll and touch handlers (`{ passive: true }`).
- Format with Prettier.
