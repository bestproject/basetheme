# Translations

## Languages
`pl_PL` and `en_GB`. Source strings are written in English.

## Text domains
| Domain | Used for | Loaded from |
|---|---|---|
| `basetheme` (the `Text Domain` in `style.css`, renamed in derived themes) | Theme-specific strings | `languages/basetheme-pl_PL.mo` |
| `bestproject` | BestProject framework strings, shared UI strings (menus, palette names, navbar/footer labels), custom blocks (`block.json` `textdomain`) | `languages/bestproject-pl_PL.mo`, `.l10n.php`, JS `.json` |

Both domains are loaded in `after_setup_theme::registerTheme()` through `load_textdomain()`.
Loco Translate is configured for both domains in `loco.xml` (templates in `languages/<domain>.pot`, excluding `vendor` and
`node_modules`).

## Commands
```bash
# Theme POT (PHP + JS)
wp i18n make-pot . languages/<text-domain>.pot

# bestproject POT, JS sources only, merged, .dev excluded (npm script)
npm run wp:translate

# JS translation JSON files from the .po files
npm run wp:translate:json
```

## Block script translations
Each editor script handle needs `wp_set_script_translations('<handle>', '<domain>', get_theme_file_path() . '/languages/')`.
The existing handles are set in `BestProject\Block\BootstrapCollection::register()`:
`bootstrap-container-editor-script`, `bootstrap-row-editor-script`, `bootstrap-column-editor-script`.

## Functions
| PHP | Use |
|---|---|
| `__()`, `_e()` | Basic |
| `esc_html__()`, `esc_html_e()`, `esc_attr__()` | Translate and escape (preferred in templates) |
| `_n()` | Plurals (Polish has 3 plural forms, so always use `_n()` for counts) |
| `_x()` | Disambiguation by context |
| `sprintf()` / `printf()` | Placeholders. Never concatenate. |

JS: `__`, `_n`, `_x`, `sprintf` from `@wordpress/i18n`.
