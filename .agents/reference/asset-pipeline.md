# Asset pipeline

## Vite configuration (`vite.config.js`)
- Output goes to `assets/`, with the public path `/wp-content/themes/<theme>/assets`.
- Production enables versioning (content hashes). Development enables source maps.
- File names are `[name]-[contenthash].css|js`, and images are `[name]-[contenthash].[ext]`.
- Minification uses Terser (comments and console.log removed).
- Images under 5 KB are inlined as data URIs in CSS where used, and `.dev/images` is copied to the build.
- If jQuery is used it is reused from WordPress.
- One entry point per page-type where page-specific code is required.
- Do not modify `./assets`.

### Entries
| Entry | Sources | Loaded by |
|---|---|---|
| `theme` | `.dev/scss/theme.scss`, `.dev/js/theme.js` | `ThemeName\Helper\AssetsHelper::wp_enqueue_scripts()` |

## Enqueuing (`BestProject\Helper\AssetsHelper`)
- Theme main assets are enqueued by `ThemeName\Helper\AssetsHelper::wp_enqueue_scripts()`.
- Assets that are not imminently required should be deferred.

## Custom blocks (`@wordpress/scripts`)
- Built-in blocks are preferred over custom ones. Create custom blocks only when necessary and with prior user acceptance.
- Custom blocks should be registered in `ThemeName\Block\<block-class>`
- If multiple custom blocks are registered, they should be registered using block collection.

