# Translations

## Languages
`pl_PL` and `en_GB`. Source strings are written in English.

## Text domains
| Domain | Used for | Loaded from |
|---|---|---|
| `themename` (the `Text Domain` in `style.css`, renamed in derived theme) | Theme-specific strings | `languages/themename-pl_PL.mo` |

Domain should be loaded in a proper theme PHP class.

## Functions
| PHP | Use |
|---|---|
| `__()`, `_e()` | Basic |
| `esc_html__()`, `esc_html_e()`, `esc_attr__()` | Translate and escape (preferred in templates) |
| `_n()` | Plurals (Polish has 3 plural forms, so always use `_n()` for counts) |
| `_x()` | Disambiguation by context |
| `sprintf()` / `printf()` | Placeholders. Never concatenate. |

JS: `__`, `_n`, `_x`, `sprintf` from `@wordpress/i18n`.
