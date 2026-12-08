# PHP architecture

## Autoloading
Composer PSR-4 with root `""` → `src/`. The namespace is the path under `src/`:
`BaseTheme\Action\init` → `src/BaseTheme/Action/init.php`.

## `functions.php` (loader)
- `use` statements for every class it references
- `require_once vendor/autoload.php` (the theme dies with a message if it is missing)
- `add_action` / `add_filter` assignments grouped by area: theme setup, Customizer, init, theme assets, filters, block
  registration, block styles, feeds, plugins
- feature toggles (`Feature\X::method()`)
- marker comments used by `composer make` (see `../rules/wordpress.md`)

## `src/BaseTheme` (theme code)
| Class | Purpose |
|---|---|
| `Action\after_setup_theme` | Theme supports, **color palette**, **font sizes**, menus, editor styles, image sizes, text domains, sample data on switch |
| `Action\init` | Post-type supports and the theme pattern category |
| `Action\admin_init` | Editor styles |
| `Action\customize_register` | Customizer: logo, copyrights, patterns section, additional code (head/body) |
| `Action\wp_enqueue_scripts` | Front-end entry points (`theme`, `lightbox`, fonts) |
| `Action\enqueue_block_assets` | Editor fonts |
| `Action\wp_head` | Preload / preconnect tags |
| `Action\wp_footer` | Footer actions |
| `Action\wp_default_scripts` | Removes jQuery Migrate |
| `Action\widgets_init` | Sidebars (none active) |
| `Block\Style\Spacer` | `core/spacer` styles `sm` / `md` / `lg` / `xl` |
| `Constants` | Holding constants like URL's that will not change. |

### Conventions
- **Action classes** are named exactly after the hook (lowercase with underscores, for example `wp_enqueue_scripts`),
  declared `final`, with only `public static` methods when the method requires public access. Each method is 
  one callback, hooked in `functions.php` as `[wp_enqueue_scripts::class, 'theme']`.
- **AutoRegister** (`BestProject\AutoRegister`): calling `::register()` runs every other public static method of the
  class. Block-style classes use it, and are hooked as `add_action('init', [X::class, 'register'])`.
- Methods declare parameter and return types. Classes and methods have docblocks.

## `src/BestProject` (framework, read-only)
| Namespace | Notable members |
|---|---|
| `Helper\AssetsHelper` | `addEntryPointAssets($entry, $defer)`, `enqueueDeferredStyle()`, `getAssetUrl($url, $relative)`, `getAssetPath()`, `getAssetVersion()` |
| `Helper\ThemeHelper` | `getTheme()` (the current template slug) |
| `Helper\MediaHelper` | `getImageTag($attachment_id, $attribs, $size)` |
| `Helper\PatternHelper` | `getPatternById($id, $filter, $container_class)` |
| `Helper\CustomizeHelper` | `edit($name)` (prints `data-customize` in the Customizer), `addSelectiveRefresh()` |
| `Helper\TextHelper` | `split()`, `boldFirst()`, `lonelyLetter()`, `getPhoneAttrSafe()` |
| `Helper\ArrayHelper`, `CookieHelper` | Small utilities |
| `Feature\*` | `Security`, `Comments`, `Emoji`, `Updates`, `Gutenberg`, `MenuIcon`, `MenuLinkClass`, `RemoveAsset`, `RemoveJQueryMigrate` |
| `NavWalker\*` | `Bootstrap5NavWalker`, `OffcanvasNavWalker` |
| `Plugin\*` | `ContactForm7` (Bootstrap attributes), `Yoast` (breadcrumbs) |
| `PostType\Post` | Archive title filter, removing posts |
| `Block\BootstrapCollection` | Registers `blocks/wp` through the blocks manifest, plus script translations |
| `Customize\Control\*` | Pattern / post / category pickers |
| `Command\Build`, `Command\Make` | Composer scripts (see `commands.md`) |

If framework behavior needs to change, wrap or extend it from `src/BaseTheme`, or ask first.
