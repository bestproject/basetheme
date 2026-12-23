# PHP architecture

## Autoloading
Composer PSR-4 with root `""` → `src/`. The namespace is the path under `src/`:
`ThemeName\Feature\Comments` → `src/ThemeName/Feature/Comments.php`.

## `functions.php` (loader)
- `use` statements for every class it references
- `require_once vendor/autoload.php` (the theme dies with a message if it is missing)
- `add_action` / `add_filter` assignments grouped by area: theme setup, Customizer, init, theme assets, filters, block
  registration, block styles, feeds, plugins etc.

## `src/ThemeName` (theme code)
`ThemeName` should be changed to the name of the theme. 
| Namespace | Purpose |
|---|---|
| `ThemeName\Block` | Custom WordPress block classes. |
| `ThemeName\Customize` | Custom Customizer controls and theme customizer configuration. |
| `ThemeName\Feature` | Custom features like disabling comments.  |
| `ThemeName\Helper` | Other helper methods that don't feet other namespaces (e.g. `ArrayHelper` or `StringHelper`). |
| `ThemeName\Plugin` | Plugin specific methods. |
| `ThemeName\Security` | Security hardening specific methods. |

### Conventions
- **Action classes** are named exactly after the feature, block or plugin, declared `final`, with only `public static` 
  methods when the method requires public access. Each public method is one callback, hooked in `functions.php`.
- Methods declare parameter and return types. Classes and methods have docblocks if the name isn't descriptive enough.
