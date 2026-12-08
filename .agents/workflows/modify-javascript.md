# Workflow: modify or add JavaScript

Rules: `../rules/javascript.md`, `../rules/performance.md`, `../rules/accessibility.md` (if required in `AGENTS.md`).
Reference: `../reference/javascript-architecture.md`, `../reference/asset-pipeline.md`.

## Steps
1. **Find the entry point** that loads the behavior (`webpack.config.js` → `addEntry(...)`):
   - `theme` → `.dev/js/theme.js` (global)
   - `lightbox` → `.dev/js/lightbox.js`
   - `swiper` → `.dev/js/swiper.js`
   - `backtotop` → `.dev/js/backtotop.js`
2. **Choose where the code goes:**
   - Reusable behavior goes in a new module, `.dev/js/modules/<name>.js`, as an ES module or a jQuery plugin
     (`$.fn.<name>`), following the existing modules.
   - Imports and wiring go in the entry point.
   - Behavior used only on some pages needs a new entry point (`add-entrypoint.md`).
3. **Pass server data** with `wp_localize_script` / `wp_add_inline_script` from a PHP action class. Avoid inline
   `<script>` in templates.
4. **Build:**
   ```bash
   npm run dev     # or: npm run watch
   ```
5. **Verify** (`verify-changes.md`): no console errors, works with the keyboard, and works at every breakpoint. Also
   confirm that `npm run build` (production) succeeds.
