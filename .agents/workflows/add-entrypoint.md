# Workflow: add a Webpack Encore entry point

Use this for a script or stylesheet that only some pages need (a slider, map or gallery, for example).

Rules: `../rules/performance.md`, `../rules/javascript.md`, `../rules/git.md` (registering an entry point is an
allowed build-config change).

## Steps
1. **Create the sources:**
   - JS: `.dev/js/<entry>.js` (import modules from `.dev/js/modules/`)
   - SCSS (optional): `.dev/scss/<entry>.scss`. If it needs theme variables, import `mixins`, `functions`, the Bootstrap
     functions and `variables` the way `dev.scss` does.
2. **Register the entry** in `webpack.config.js` next to the existing entries:
   ```js
   .addEntry('<entry>', ['./.dev/js/<entry>.js', './.dev/scss/<entry>.scss'])
   // CSS only:
   .addStyleEntry('<entry>', ['./.dev/scss/<entry>.scss'])
   ```
   Do not change any other configuration.
3. **Enqueue it conditionally** from a PHP action class (for example, a new method on
   `BaseTheme\Action\wp_enqueue_scripts`, hooked in `functions.php`):
   ```php
   public static function slider(): void
   {
       if (!is_front_page()) {
           return;
       }

       AssetsHelper::addEntryPointAssets('<entry>', true);
   }
   ```
   `addEntryPointAssets()` reads `assets/build/entrypoints.json`, enqueues the JS as script modules (and enqueues
   `jquery`), and enqueues the CSS. With `$defer = true`, it defers the CSS through `rel="preload"`.
4. **Build:** run `npm run dev`, and also `npm run build`.
5. **Verify** that the asset loads only on the intended pages (Network tab) and that there are no console errors
   (`verify-changes.md`).
