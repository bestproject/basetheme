# JavaScript architecture

## Module format
- ES modules everywhere (`"type": "module"`), built by Vite.

## Entry points
| File | Content |
|---|---|
| `.dev/js/theme.js` | `contactForm7`, other global theme scripts. |

## Modules (`.dev/js/modules/`)
| Module | API |
|---|---|
| `contactForm7.js` | Pushes Contact Form 7 events (`wpcf7mailsent`, `wpcf7mailfailed`, `wpcf7spam`, ...) to `window.dataLayer` (GTM) |

## Passing data from PHP
Use `wp_localize_script()` / `wp_add_inline_script()` from an action class, or data attributes on the markup.
Avoid using inline `<script>` in templates.
