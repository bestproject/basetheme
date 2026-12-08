# JavaScript rules

- Write ES modules (`package.json` has `"type": "module"`). Use `import` / `export`, not CommonJS.
  - The exception is `.dev/blocks/webpack.config.js`, which is CommonJS because `@wordpress/scripts` requires it.
- Put reusable behavior in `./.dev/js/modules/` and import it from an entry point (`theme.js`, `lightbox.js`, and so on).
- The main script is `./.dev/js/theme.js`. Feature-specific scripts belong in their own entry point, which is loaded
  only where it is needed (see `../workflows/add-entrypoint.md`).
- WordPress provides jQuery (`externals: jquery -> window jQuery`). Use `import $ from 'jquery'`, and do not bundle
  jQuery.
- Get Bootstrap JS with `import * as bootstrap from 'bootstrap'` or named imports (for example,
  `import { Offcanvas } from 'bootstrap'`).
- Do not inline `<script>` in PHP templates. Pass data with `wp_localize_script` / `wp_add_inline_script`.
- Production builds strip `console.*` (`drop_console`), so do not rely on console output for behavior.
- Use passive listeners for scroll and touch handlers (`{ passive: true }`).
- `./.dev/js/dev.js` and `./.dev/scss/dev.scss` are development-only. Never put production behavior there.
- Format with Prettier (`.prettierrc.json`: 4 spaces, single quotes, semicolons, width 100).
