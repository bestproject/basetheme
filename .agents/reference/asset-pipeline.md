# Asset pipeline

## Webpack Encore (`webpack.config.js`)
- Output goes to `assets/build/`, with the public path `/wp-content/themes/<theme>/assets/build`.
- Production enables versioning (content hashes). Development enables source maps.
- File names are `[name]-[contenthash].css|js`, and images are `[name].[contenthash].[ext]`.
- Sass uses silenced deprecations (`import`, `color-functions`, `global-builtin`, `legacy-js-api`, `if-function`).
- Minification uses Terser (comments removed, `drop_console`) and LightningCSS.
- Images under 5 KB are inlined as data URIs, and `.dev/images` is copied to the build.
- `externals` maps `jquery` → `window jQuery` and `wp` → `window wp`. `autoProvidejQuery()` is enabled.
- A single runtime chunk is used.

### Entries
| Entry | Sources | Loaded by |
|---|---|---|
| `theme` | `.dev/scss/index.scss`, `.dev/js/theme.js` (+ `.dev/scss/dev.scss` in dev) | `wp_enqueue_scripts::theme()` |
| `backtotop` | `.dev/js/backtotop.js` | not enqueued by default |
| `lightbox` | `.dev/js/lightbox.js`, `.dev/scss/lightbox.scss` | `wp_enqueue_scripts::theme()` (deferred) |
| `swiper` | `.dev/js/swiper.js`, `.dev/scss/swiper.scss` | not enqueued by default |
| `editor-styles` (style) | `.dev/scss/editor-styles.scss` | `add_editor_style()` in `after_setup_theme` / `admin_init` |
| `fonts` (style) | `.dev/scss/fonts.scss` | front end (deferred), `enqueue_block_assets::editor()` |

## Enqueuing (`BestProject\Helper\AssetsHelper`)
- `addEntryPointAssets($name, $defer = false)` reads `assets/build/entrypoints.json`. For each JS file it calls
  `wp_enqueue_script('jquery')` and then `wp_enqueue_script_module(...)` (with `strategy: defer` when `$defer`). For
  each CSS file it calls `wp_enqueue_style(...)`, and when `$defer` is set it rewrites the tag to
  `rel="preload" as="style" onload=...` with a `<noscript>` fallback.
- `getAssetUrl($url, $relative = false)` resolves a source path to its hashed path through
  `assets/build/manifest.json`. With `$relative = true`, the URL is treated as relative to `assets/build/`.
- `getAssetVersion()` returns a CRC32 of the resolved URL.
- If `entrypoints.json` or `manifest.json` is missing, it throws `RuntimeException`. In that case, run `npm run build`.

## Custom blocks (`@wordpress/scripts`)
- Built-in blocks are preferred over custom ones. Create custom blocks only when necessary and with prior user acceptance.
- Sources are in `.dev/blocks/<block>/`, configured by `.dev/blocks/webpack.config.js` (IIFE output).
- `npm run wp:build` (or `wp:start`) outputs `blocks/wp/<block>/` plus `blocks/wp/blocks-manifest.php`, and copies
  the PHP.
- They are registered by `BestProject\Block\BootstrapCollection::register()` on `init`, through
  `wp_register_block_types_from_metadata_collection()`.

## Post-install (`.dev/js/build/postinstall.js`)
`npm ci` / `npm install` copies `bootstrap/scss/_variables.scss`, `_variables-dark.scss` and `bootstrap.scss`
(saved as `_bootstrap.scss`, with rewritten imports) into `.dev/scss/`, **but only if they do not exist yet**. It also
creates `assets/build/`.
