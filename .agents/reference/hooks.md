# Hooks registered by the theme

`functions.php` is the source of truth. This table is a snapshot, so update it when you add or remove hooks.

## Actions
| Hook | Callback | Notes |
|---|---|---|
| `after_setup_theme` | `after_setup_theme::registerTheme` | supports, palette, font sizes, text domains |
| `after_setup_theme` | `after_setup_theme::registerMenus` | `mainmenu`, `footermenu` |
| `after_setup_theme` | `after_setup_theme::registerEditorStyles` | `editor-styles.css` |
| `after_setup_theme` | `after_setup_theme::registerThumbnailSizes` | image sizes |
| `after_switch_theme` | `after_setup_theme::afterSwitchTheme` | size options + typography sample page |
| `customize_register` | `customize_register::logo` / `::patterns` / `::additionalCode` | Customizer |
| `init` | `init::registerPostSupport` | thumbnails, page excerpt |
| `init` | `init::registerThemePatternsCategory` | pattern category |
| `init` | `BootstrapCollection::register` | custom blocks (`//> Block registration`) |
| `init` | `SpacerStyles::register` | block styles (`//> Block styles registration`) |
| `widgets_init` | `widgets_init::registerSidebars` | none active |
| `admin_init` | `admin_init::registerEditorStyles` | editor styles|
| `wp_head` | `wp_head::preload` | preload / preconnect tags |
| `wp_enqueue_scripts` | `wp_enqueue_scripts::theme` | `theme`, `lightbox`, fonts |
| `wp_default_scripts` | `wp_default_scripts::removeJQueryMigrate` | |
| `enqueue_block_assets` | `enqueue_block_assets::editor` | fonts in the editor (admin only) |
| `do_feed*` (7 hooks) | `wpb_disable_feed` (priority 1) | feeds disabled |

## Filters
| Hook | Callback | Priority / args |
|---|---|---|
| `nav_menu_submenu_css_class` | `OffcanvasNavWalker::nav_menu_submenu_css_class`, `Bootstrap5NavWalker::nav_menu_submenu_css_class` | 10 / 3 |
| `nav_menu_submenu_attributes` | `OffcanvasNavWalker::nav_menu_submenu_attributes`, `Bootstrap5NavWalker::nav_menu_submenu_attributes` | 10 / 3 |
| `get_the_archive_title` | `PostPostType::get_the_archive_title` | 10 / 3 |
| `should_load_separate_core_block_assets` | `__return_true` | 11 |
| `wpcf7_form_tag` | `ContactForm7::addBootstrapAttributes` | 10 / 2 |
| `wpcf7_autop_or_not` | `__return_false` | |
| `wpseo_breadcrumb_separator` | `Yoast::changeBreadcrumbSeparator` | 10 |
| `wpseo_breadcrumb_links` | `Yoast::addParentPages` | 10 |

Feature classes register more filters internally (for example, `xmlrpc_enabled`, `rest_endpoints`, emoji and
comment hooks).

## Adding a hook
1. Add a method to `src/BaseTheme/Action/<hook>.php` (create the class from `../templates/php/action.php` if needed).
2. Add the `use` line and `add_action` / `add_filter` in the matching section of `functions.php`.
3. Update this table.
