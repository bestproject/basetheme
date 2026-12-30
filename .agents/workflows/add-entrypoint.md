# Workflow: add a Webpack Encore entry point

Use this for a script or stylesheet that only some pages need (for example a slider, map or gallery).

Rules: `../rules/performance.md`, `../rules/javascript.md`, `../rules/git.md` (registering an entry point is an
allowed build-config change).

## Steps
1. **Create the sources:**
   - JS: `.dev/js/<entry>.js` (import reusable modules from `.dev/js/modules/` or node modules)
   - SCSS (optional): `.dev/scss/<entry>.scss`.
2. **Register the entry** in `vite.config.js` in `build.rolldownOptions.input`:
   ```js
   // JS only
   newentrypoint: path("./.dev/js/newentrypoint.js")
    // CSS only
   "newentrypoint-style": path("./.dev/scss/newentrypoint.scss"),
   ```
   Do not change any other configuration.
3. **Enqueue it conditionally** from a PHP action class  with `wp_enqueue_script()` (JavaScript) or `wp_enqueue_style()` 
   (CSS) in `wp_enqueue_scripts` WordPress hook:
   ```php
   public static function enqueueContactPageStyles(): void
   {
        wp_enqueue_style(
           'theme-name-contact',
            get_theme_file_uri('assets/css/contact.css'),
            [],
            false
        );
   }
   ```
4. **Build:** run `npm run dev`.
5. **Verify** that the asset loads only on the intended pages (Network tab) and that there are no console errors
   (`verify-changes.md`).
