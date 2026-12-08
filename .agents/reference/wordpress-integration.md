# WordPress integration

## Theme supports (`after_setup_theme::registerTheme`)
`automatic-feed-links`, `title-tag`, `excerpt`, `post-thumbnails`, `block-template-parts`, `editor-styles`.
**Disabled:** `disable-custom-colors`, `disable-custom-gradients`, `disable-custom-font-sizes`, and the
`editor-gradient-presets` and `core-block-patterns` supports are removed.

## Color palette (`editor-color-palette`)
| Slug | Color |
|---|---|
| `primary-subtle` | `#cfe2ff` |
| `primary` | `#0d6efd` |
| `secondary` | `#6c757d` |
| `white` | `#fff` |
| `light` | `#f8f9fa` |
| `dark` | `#212529` |
| `black` | `#000` |

## Font sizes (`editor-font-sizes`)
| Slug | Name | Size |
|---|---|---|
| `1` | H1 | 3.375rem |
| `2` | H2 | 3rem |
| `3` | H3 | 2.25rem |
| `4` | H4 | 1.5rem |
| `5` | H5 | 1.125rem |
| `normal` | Normal | 1rem |
| `sm` | Small | 0.875rem |
| `xs` | Extra Small | 0.75rem |

Keep both tables in sync with `$theme-colors` / `$font-sizes` in `.dev/scss/_variables.scss`.

## Menus
`mainmenu` (Main menu) and `footermenu` (Footer). The navbar renders `mainmenu` twice: a desktop version with
`Bootstrap5NavWalker`, and an offcanvas version with `OffcanvasNavWalker`, depth 2.

## Image sizes
`thumbnail` 150×150 (crop), `medium` 960×540 (crop), `large` 2304×1296 (crop). The `1536x1536` and `2048x2048` sizes
are removed. `afterSwitchTheme()` updates the related options. If benefits performance without lose in quality, 
after user acceptance, change defined image sizes to optimize output. 

## Customizer
- `title_tagline`: `logo` (image, stored as an option) and `copyrights` (textarea)
- `patterns` section (a footer pattern is read from `patterns_footer` in `template-parts/footer.php`)
- `additional-code`: `code_head_top`, `code_head_bottom`, `code_body_top`, `code_body_bottom`, printed in
  `header.php` / `footer.php`
- `CustomizeHelper::edit('<setting>')` adds `data-customize` attributes for edit shortcuts.

## Patterns
- The category is registered in `init::registerThemePatternsCategory()`, labeled with the theme name.
- If a set of blocks will be used in multiple places, create a pattern in `/patterns/` and use it instead.
- Each pattern created should have the category set to the theme name.

## Blocks
- Custom block collection: `BestProject\Block\BootstrapCollection::register` on `init`.
- Block styles: `Basetheme\Block\Style\*::register` on `init`.
- `should_load_separate_core_block_assets` is `true`, so core block CSS loads only when the block is used.

## Templates
| File | Role |
|---|---|
| `header.php` | `<head>`, `body_class()` + `front-page` / `subpage`, the Customizer code slots, `template-parts/navbar` |
| `footer.php` | `template-parts/footer`, `wp_footer()`, the body-bottom code slot |
| `front-page.php`, `singular.php` | Loop rendering `the_content` |
| `index.php` | Fallback (header + footer only) |
| `template-parts/` | `navbar`, `footer`, `breadcrumbs`, `pagination` |

## Features and hardening (`functions.php`)
`Comments::disable()`, `Security::disableXmlrpc()`, `Security::disableFileEditing()`,
`Security::disablePublicUsersRestApiAccess()`, `RemoveJQueryMigrate::register()`, `Emoji::disable()`. All feeds are
disabled.
Available but off: `Updates::disableThemeUpdates()`, `MenuIcon::enable()`, `MenuLinkClass::enable()`,
`Security::disablePublicRestApiAccess()`, `Security::disableRestApiAccess()`, `Gutenberg::disableBlockEditor()`.

## Plugin integrations
- Contact Form 7: `wpcf7_form_tag` adds Bootstrap attributes, `wpcf7_autop_or_not` is false, and styles are in
  `extensions/_contact-form-7.scss`.
- Yoast SEO: a custom breadcrumb separator, and parent pages are added to the breadcrumbs.
