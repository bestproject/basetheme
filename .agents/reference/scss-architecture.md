# SCSS architecture

## Compilation order (`.dev/scss/index.scss`, do not modify)
1. `mixins`, `functions` (theme)
2. `~bootstrap/scss/functions`
3. `variables`, `variables-dark` (theme overrides)
4. `~bootstrap/scss/variables`, `~bootstrap/scss/variables-dark` (Bootstrap defaults, `!default`)
5. `bootstrap` (`.dev/scss/_bootstrap.scss`, the Bootstrap import list)
6. `theme` (`.dev/scss/_theme.scss`, all theme partials)

`editor-styles.scss` repeats steps 1–5, imports a selected set of partials, and adds editor-only fixes
(`.is-root-container`, `.wp-block`, and so on).

## Partial registration (`_theme.scss`)
| Section markers | Directory | Generator |
|---|---|---|
| `//> Tools` … `//< Tools` | `tools/` | none |
| `//> Components` … `//< Components` | `components/` | `composer make component-style <name>` |
| `//> Blocks` … `//< Blocks` | `components/block/` | `composer make block-style <block> <Class>` |
| `//> Pages` … `//< Pages` | `pages/` | none |
| `//> Plugins` … `//< Plugins` | `extensions/` | `composer make plugin-style <name>` |

The generators insert the import just before the closing `//<` marker. Only `block-style` also updates
`editor-styles.scss`, which has a `//> Blocks` … `//< Blocks` section.

## Existing partials
- **tools:** `_layout.scss` (`.hide-light` / `.hide-dark`, `--container-width`, nested container padding,
  `.clearfix-after`), `_text.scss`
- **components:** `_background`, `_navbar`, `_footer`, `_header`, `_link`, `_icons`
- **components/block:** `_buttons`, `_heading`, `_spacer`, `_separator`, `_columns`, `_gallery`, `_container`,
  `_paragraph`, `_embed`, `_image`, `_list`, `_navigation`, `_query-pagination`
- **pages:** `_all`, `_frontpage`, `_subpage`
- **extensions:** `_contact-form-7`

## Functions and mixins
| Name | File | Use |
|---|---|---|
| `to-rem($px, $base: 16)` | `_functions.scss` | Converts px to rem. Prefer it over hardcoded px. |
| `clr($where: after)` | `_mixins.scss` | Float clearfix |
| `placeholder($color)` | `_mixins.scss` | Placeholder color, cross-browser |
| `anim($time: 0.2s)` | `_mixins.scss` | `transition: all` shortcut |
| `container-max-width()` | `_mixins.scss` | Applies `$container-max-widths` per breakpoint |
| `make-wide()` | `_mixins.scss` | Breaks an element out to the full viewport width |
| `theme-dark()` / `theme-light()` | `_mixins.scss` | Wraps content in a `[data-bs-theme=...]` scope |
| Bootstrap mixins | Bootstrap | `media-breakpoint-up/down/only/between`, `button-variant`, ... |

## Key variables (`_variables.scss`)
- `$theme-colors`: must match the `editor-color-palette` slugs where contents of `_variables.scss` take precedence.
- `$font-sizes`: must match the `editor-font-sizes` slugs
- `$spacers`, `$grid-breakpoints`, `$container-max-widths`, `$font-family-base`, `$body-color`, `$prefix` (`bs`)

## Conventions
- Block styles: `.wp-block-<block>` and `.is-style-<name>`. Editor-only overrides are scoped under
  `.is-root-container`.
- Prefer `@extend` onto Bootstrap classes (`.btn`, `.form-check`, `.alert`) to keep markup and plugins consistent.
- Use CSS custom properties from Bootstrap (`var(--#{$prefix}...)`) for runtime theming.
- Lint config: `stylelint-config-sass-guidelines` + `stylelint-scss`, `max-nesting-depth: 5`, with the class pattern
  not enforced.
